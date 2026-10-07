<?php

namespace App\Services;

use App\Models\Registration;
use Illuminate\Support\Facades\Log;

/**
 * OnePay VPC payment service (VND).
 *
 * Follows ONEPAY-GUIDE-GENERIC.md & official OnePay VPC specification:
 * - Processes transactions in VND (+ 6% platform fee).
 * - All credentials from config (env), never hardcoded.
 * - Exact OnePay HMAC-SHA256 Secure Hash with pack('H*', secret).
 * - Required vpc_TicketNo (client IP address).
 * - Strict parameter filtering (only non-empty vpc_* and user_* fields).
 * - Clean Return URL (vpc_MerchTxnRef returned by OnePay).
 * - Secure callback signature verification and idempotency.
 */
class OnepayService
{
    /**
     * Build and return the full OnePay VPC payment URL (in VND).
     */
    public function createPaymentUrl(Registration $registration): string
    {
        $params = $this->buildParameters($registration);

        ksort($params);

        $secureHash = $this->generateSecureHash($params, (string) config('onepay.secure_secret'));

        $queryString = http_build_query($params);

        $vpcUrl = rtrim((string) config('onepay.vpc_url'), '?');

        return $vpcUrl
            . '?' . $queryString
            . '&vpc_SecureHash=' . $secureHash
            . '&vpc_SecureHashType=SHA256';
    }

    /**
     * Verify the vpc_SecureHash returned in the OnePay callback.
     *
     * @param  array<string, string>  $params  Raw query params from OnePay callback.
     */
    public function verifyCallback(array $params): bool
    {
        if (! isset($params['vpc_SecureHash'])) {
            return false;
        }

        $receivedHash = strtoupper((string) $params['vpc_SecureHash']);

        $expectedHash = $this->generateSecureHash($params, (string) config('onepay.secure_secret'));

        return hash_equals($expectedHash, $receivedHash);
    }

    /**
     * Map vpc_TxnResponseCode to a human-readable status.
     */
    public function mapResponseCode(string $code): string
    {
        return match ($code) {
            '0'  => 'Success',
            '99' => 'Cancelled by user',
            '1'  => 'Bank declined transaction',
            '2'  => 'Bank declined transaction',
            '3'  => 'No reply from Bank',
            '4'  => 'Expired card',
            '5'  => 'Insufficient funds',
            '6'  => 'Error communicating with Bank',
            '7'  => 'Payment server system error',
            '8'  => 'Transaction type not supported',
            default => 'Payment failed (code: ' . $code . ')',
        };
    }

    /**
     * Build the VPC parameter array in VND (without the secure hash).
     *
     * @return array<string, string>
     */
    public function buildParameters(Registration $registration): array
    {
        $amountVnd = $registration->payableVnd();
        $vpcAmount = $amountVnd * 100;
        $ip = request()?->ip() ?: '127.0.0.1';
        $orderInfo = (string) ($registration->registration_id ?: ('ICDSAIA2026-' . $registration->txn_ref));

        $params = [
            'vpc_Version'        => '2',
            'vpc_Command'        => 'pay',
            'vpc_AccessCode'     => (string) config('onepay.access_code'),
            'vpc_Merchant'       => (string) config('onepay.merchant'),
            'vpc_Locale'         => (string) config('onepay.locale', 'vn'),
            'vpc_ReturnURL'      => $this->returnUrl($registration),
            'vpc_MerchTxnRef'    => (string) $registration->txn_ref,
            'vpc_OrderInfo'      => $orderInfo,
            'vpc_Amount'         => (string) $vpcAmount,
            'vpc_TicketNo'       => $ip,
        ];

        if (filled($registration->registration_id)) {
            $params['vpc_Customer_Id'] = (string) $registration->registration_id;
        }

        if (filled($registration->email)) {
            $params['vpc_Customer_Email'] = (string) $registration->email;
        }

        if (filled($registration->phone)) {
            $params['vpc_Customer_Phone'] = (string) $registration->phone;
        }

        return $params;
    }

    /**
     * Generate an HMAC-SHA256 secure hash.
     * Follows OnePay VPC rules:
     * - Keys sorted alphabetically by ASCII order.
     * - Only includes non-empty parameters starting with "vpc_" or "user_".
     * - Excludes "vpc_SecureHash" and "vpc_SecureHashType".
     *
     * @param  array<string, string|int>  $params
     */
    public function generateSecureHash(array $params, string $secureSecret): string
    {
        ksort($params);

        $hashData = '';
        $i = 0;
        foreach ($params as $key => $value) {
            if ($key === 'vpc_SecureHash' || $key === 'vpc_SecureHashType') {
                continue;
            }

            $val = (string) $value;
            if ($val !== '' && (str_starts_with($key, 'vpc_') || str_starts_with($key, 'user_'))) {
                if ($i === 1) {
                    $hashData .= '&' . $key . '=' . $val;
                } else {
                    $hashData .= $key . '=' . $val;
                    $i = 1;
                }
            }
        }

        return strtoupper(
            hash_hmac('SHA256', $hashData, pack('H*', $secureSecret))
        );
    }

    /**
     * Return URL for OnePay callback.
     */
    public function returnUrl(Registration $registration): string
    {
        return (string) (config('onepay.return_url') ?: route('payment.onepay.return'));
    }

    /**
     * Log relevant callback fields for audit / reconciliation.
     * Never logs Secure Secret or sensitive card data.
     *
     * @param  array<string, string>  $params
     */
    public function logCallback(array $params, bool $signatureValid): void
    {
        Log::info('OnePay callback received', [
            'vpc_Merchant'        => $params['vpc_Merchant'] ?? null,
            'vpc_MerchTxnRef'     => $params['vpc_MerchTxnRef'] ?? null,
            'vpc_OrderInfo'       => $params['vpc_OrderInfo'] ?? null,
            'vpc_TxnResponseCode' => $params['vpc_TxnResponseCode'] ?? null,
            'signature_valid'     => $signatureValid,
            'timestamp'           => now()->toIso8601String(),
        ]);
    }
}
