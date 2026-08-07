<?php

namespace App\Services;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PaypalService
{
    public function isMock(): bool
    {
        return (bool) config('paypal.mock') && ! app()->environment('production');
    }

    public function isConfigured(): bool
    {
        if ($this->isMock()) {
            return true;
        }

        return filled(config('paypal.client_id')) && filled(config('paypal.client_secret'));
    }

    public function createOrder(Registration $registration): array
    {
        if ($this->isMock()) {
            $orderId = 'MOCK-'.$registration->txn_ref;

            return [
                'id' => $orderId,
                'approve_url' => route('payment.paypal.mock', [
                    'token' => $orderId,
                    'registration_id' => $registration->registration_id,
                ]),
                'raw' => ['mock' => true],
            ];
        }

        $accessToken = $this->accessToken();
        $currency = $this->currency();
        $itemValue = $this->formatMoney($this->itemAmount($registration), $currency);
        $handlingValue = $this->formatMoney((float) $registration->processing_fee_usd, $currency);
        $totalValue = $this->formatMoney($this->totalAmount($registration), $currency);
        $includeHandling = (float) $registration->processing_fee_usd > 0 && $currency === 'USD';
        $paypalRef = $this->paypalReference($registration);

        $breakdown = [
            'item_total' => [
                'currency_code' => $currency,
                'value' => $itemValue,
            ],
        ];

        if ($includeHandling) {
            $breakdown['handling'] = [
                'currency_code' => $currency,
                'value' => $handlingValue,
            ];
        }

        $purchaseUnit = [
            'reference_id' => $paypalRef,
            'description' => 'ICDSAIA 2026 Registration - '.$registration->registration_id,
            'custom_id' => $paypalRef,
            'invoice_id' => $paypalRef,
            'amount' => [
                'currency_code' => $currency,
                'value' => $totalValue,
                'breakdown' => $breakdown,
            ],
            'items' => [[
                'name' => 'Conference Registration Fee',
                'quantity' => '1',
                'unit_amount' => [
                    'currency_code' => $currency,
                    'value' => $itemValue,
                ],
                'category' => 'DIGITAL_GOODS',
            ]],
        ];

        $response = Http::withToken($accessToken)
            ->acceptJson()
            ->post(config('paypal.base_url').'/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [$purchaseUnit],
                'application_context' => [
                    'brand_name' => config('paypal.business_name'),
                    'landing_page' => 'LOGIN',
                    'user_action' => 'PAY_NOW',
                    'return_url' => config('paypal.return_url'),
                    'cancel_url' => config('paypal.cancel_url').'?registration_id='.urlencode((string) $registration->registration_id),
                ],
            ]);

        if (! $response->successful()) {
            $body = $response->json() ?? $response->body();

            Log::error('PayPal create order failed', [
                'status' => $response->status(),
                'body' => $body,
            ]);

            $issue = is_array($body)
                ? ($body['details'][0]['issue'] ?? $body['name'] ?? 'UNKNOWN')
                : 'UNKNOWN';

            throw new RuntimeException('Unable to create PayPal order ('.$issue.').');
        }

        $data = $response->json();
        $approveUrl = collect($data['links'] ?? [])
            ->firstWhere('rel', 'approve')['href'] ?? null;

        if (! $approveUrl) {
            throw new RuntimeException('PayPal approve URL missing.');
        }

        return [
            'id' => $data['id'],
            'approve_url' => $approveUrl,
            'raw' => $data,
        ];
    }

    public function captureOrder(string $orderId): array
    {
        if ($this->isMock() || str_starts_with($orderId, 'MOCK-')) {
            return [
                'id' => $orderId,
                'status' => 'COMPLETED',
                'purchase_units' => [[
                    'payments' => [
                        'captures' => [[
                            'id' => 'MOCK-CAPTURE-'.now()->format('YmdHis'),
                            'status' => 'COMPLETED',
                        ]],
                    ],
                ]],
            ];
        }

        $accessToken = $this->accessToken();

        $response = Http::withToken($accessToken)
            ->acceptJson()
            ->withBody('{}', 'application/json')
            ->post(config('paypal.base_url')."/v2/checkout/orders/{$orderId}/capture");

        if (! $response->successful()) {
            $body = $response->json() ?? [];
            $issue = is_array($body)
                ? (string) ($body['details'][0]['issue'] ?? $body['name'] ?? '')
                : '';

            // Buyer paid / order already captured — sync from GET order instead.
            if (in_array($issue, ['ORDER_ALREADY_CAPTURED', 'ORDER_ALREADY_COMPLETED'], true)) {
                return $this->getOrder($orderId);
            }

            Log::error('PayPal capture failed', [
                'order_id' => $orderId,
                'status' => $response->status(),
                'body' => $body ?: $response->body(),
            ]);

            throw new RuntimeException('Unable to capture PayPal payment ('.$issue.').');
        }

        return $response->json();
    }

    public function getOrder(string $orderId): array
    {
        $accessToken = $this->accessToken();

        $response = Http::withToken($accessToken)
            ->acceptJson()
            ->get(config('paypal.base_url')."/v2/checkout/orders/{$orderId}");

        if (! $response->successful()) {
            throw new RuntimeException('Unable to fetch PayPal order.');
        }

        return $response->json();
    }

    /**
     * Sync registration status from a PayPal order payload (capture or GET order).
     */
    public function applyCaptureResult(Registration $registration, array $capture): Registration
    {
        $status = strtoupper((string) ($capture['status'] ?? ''));
        $captureUnit = $capture['purchase_units'][0]['payments']['captures'][0] ?? null;
        $captureStatus = strtoupper((string) ($captureUnit['status'] ?? ''));

        if (
            $status === 'COMPLETED'
            || in_array($captureStatus, ['COMPLETED', 'PENDING'], true)
        ) {
            // PENDING capture can still mean money authorized; treat COMPLETED capture/order as paid.
            if ($status === 'COMPLETED' || $captureStatus === 'COMPLETED') {
                $registration->status = RegistrationStatus::Paid;
                $registration->paid_at = $registration->paid_at ?? now();
                $registration->vnp_transaction_no = $captureUnit['id'] ?? $capture['id'] ?? $registration->vnp_transaction_no;
                $registration->vnp_transaction_status = $captureStatus ?: $status;
                $registration->vnp_response_code = '00';
                $registration->ipn_confirmed_at = $registration->ipn_confirmed_at ?? now();
            } else {
                // Order/capture still pending confirmation — keep registration pending.
                $registration->vnp_transaction_status = $captureStatus ?: $status;
            }
        } elseif (in_array($status, ['VOIDED', 'CANCELLED'], true)) {
            $registration->status = RegistrationStatus::Cancelled;
            $registration->vnp_response_code = '24';
            $registration->vnp_transaction_status = $status;
        } elseif (in_array($status, ['APPROVED', 'CREATED', 'PAYER_ACTION_REQUIRED', 'SAVED'], true)) {
            // Buyer returned but capture did not complete — keep pending for retry/admin review.
            $registration->vnp_transaction_status = $status;
        } else {
            $registration->status = RegistrationStatus::Failed;
            $registration->vnp_response_code = '99';
            $registration->vnp_transaction_status = $status ?: 'FAILED';
        }

        $registration->save();

        return $registration->fresh();
    }

    public function syncRegistrationFromPaypal(Registration $registration, string $orderId): Registration
    {
        return $this->applyCaptureResult($registration, $this->getOrder($orderId));
    }

    public function markCancelled(Registration $registration): Registration
    {
        if ($registration->isPending()) {
            $registration->status = RegistrationStatus::Cancelled;
            $registration->vnp_response_code = '24';
            $registration->save();
        }

        return $registration->fresh();
    }

    private function currency(): string
    {
        if (config('registration.test_fees.enabled')) {
            return strtoupper((string) config('registration.test_fees.paypal_currency', 'USD'));
        }

        return strtoupper((string) config('paypal.currency', 'USD'));
    }

    private function itemAmount(Registration $registration): float
    {
        return $this->currency() === 'VND'
            ? (float) $registration->amount_vnd
            : (float) $registration->amount_usd;
    }

    private function totalAmount(Registration $registration): float
    {
        if ($this->currency() === 'VND') {
            return (float) $registration->amount_vnd;
        }

        return (float) $registration->payableUsd();
    }

    private function paypalReference(Registration $registration): string
    {
        // PayPal invoice/custom IDs are safer without spaces.
        return 'ICDSAIA-'.str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT);
    }

    private function formatMoney(float $amount, string $currency): string
    {
        if ($currency === 'VND') {
            return (string) (int) round($amount);
        }

        return number_format($amount, 2, '.', '');
    }

    private function accessToken(): string
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('PayPal is not configured.');
        }

        $response = Http::asForm()
            ->withBasicAuth(
                (string) config('paypal.client_id'),
                (string) config('paypal.client_secret'),
            )
            ->post(config('paypal.base_url').'/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        if (! $response->successful() || blank($response->json('access_token'))) {
            Log::error('PayPal auth failed', [
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new RuntimeException('Unable to authenticate with PayPal.');
        }

        return (string) $response->json('access_token');
    }
}
