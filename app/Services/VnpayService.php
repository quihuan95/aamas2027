<?php

namespace App\Services;

use App\Models\Registration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class VnpayService
{
    public function calculateAmountVnd(string $category, string $participantType): array
    {
        $fee = config("registration.fees.{$category}.{$participantType}");

        if (! is_array($fee)) {
            throw new \InvalidArgumentException('Invalid registration category or participant type.');
        }

        return [
            'usd' => (int) $fee['usd'],
            'vnd' => (int) $fee['vnd'],
        ];
    }

    public function generateTxnRef(): string
    {
        return 'ICDSAIA'.now()->timezone('Asia/Ho_Chi_Minh')->format('ymdHis').Str::upper(Str::random(4));
    }

    public function buildPaymentUrl(Registration $registration, string $locale = 'en', ?string $bankCode = null): string
    {
        $startTime = now()->timezone('Asia/Ho_Chi_Minh');
        $expire = $startTime->copy()->addMinutes(config('vnpay.expire_minutes'));

        $inputData = [
            'vnp_Version' => '2.1.0',
            'vnp_TmnCode' => config('vnpay.tmn_code'),
            'vnp_Amount' => $registration->amount_vnd * 100,
            'vnp_Command' => 'pay',
            'vnp_CreateDate' => $startTime->format('YmdHis'),
            'vnp_CurrCode' => 'VND',
            'vnp_IpAddr' => request()->ip() ?? '127.0.0.1',
            'vnp_Locale' => $locale,
            'vnp_OrderInfo' => 'ICDSAIA2026 registration '.$registration->txn_ref,
            'vnp_OrderType' => 'other',
            'vnp_ReturnUrl' => $this->returnUrl(),
            'vnp_TxnRef' => $registration->txn_ref,
            'vnp_ExpireDate' => $expire->format('YmdHis'),
        ];

        if ($bankCode !== null && $bankCode !== '') {
            $vnpBankCode = $this->resolveVnpBankCode($bankCode);

            if ($vnpBankCode !== null && $vnpBankCode !== '') {
                $inputData['vnp_BankCode'] = $vnpBankCode;
            }
        }

        return $this->appendSecureHash(config('vnpay.payment_url'), $inputData);
    }

    public function returnUrl(): string
    {
        return config('vnpay.return_url') ?: route('payment.vnpay.return');
    }

    /**
     * @param  array<string, string>  $params
     * @return array<string, string>
     */
    public function extractVnpParams(array $params): array
    {
        $inputData = [];
        foreach ($params as $key => $value) {
            if (str_starts_with($key, 'vnp_')) {
                $inputData[$key] = $value;
            }
        }

        return $inputData;
    }

    /**
     * @param  array<string, string>  $inputData  Must include vnp_SecureHash
     */
    public function isValidSignature(array $inputData): bool
    {
        if (! isset($inputData['vnp_SecureHash'])) {
            return false;
        }

        $receivedHash = $inputData['vnp_SecureHash'];
        unset($inputData['vnp_SecureHash']);
        // VNPAY may send this field, but it must not be included in hash data.
        unset($inputData['vnp_SecureHashType']);
        ksort($inputData);

        return hash_equals($receivedHash, $this->hashData($inputData));
    }

    /**
     * @param  array<string, string>  $inputData
     */
    public function hashData(array $inputData): string
    {
        $hashData = '';
        $i = 0;
        foreach ($inputData as $key => $value) {
            if ($i === 1) {
                $hashData .= '&'.urlencode($key).'='.urlencode($value);
            } else {
                $hashData .= urlencode($key).'='.urlencode($value);
                $i = 1;
            }
        }

        return hash_hmac('sha512', $hashData, config('vnpay.hash_secret'));
    }

    /**
     * @param  array<string, mixed>  $inputData
     */
    public function applyPaymentResult(Registration $registration, array $inputData, bool $fromIpn = false): Registration
    {
        $registration->vnp_response_code = $inputData['vnp_ResponseCode'] ?? null;
        $registration->vnp_transaction_status = $inputData['vnp_TransactionStatus'] ?? null;
        $registration->vnp_transaction_no = $inputData['vnp_TransactionNo'] ?? null;
        $registration->vnp_bank_code = $inputData['vnp_BankCode'] ?? null;
        $registration->vnp_pay_date = $inputData['vnp_PayDate'] ?? null;
        $registration->vnp_order_info = $inputData['vnp_OrderInfo'] ?? $registration->vnp_order_info;

        $responseCode = $inputData['vnp_ResponseCode'] ?? '';
        $transactionStatus = $inputData['vnp_TransactionStatus'] ?? '';
        $isSuccess = $responseCode === '00' && ($transactionStatus === '' || $transactionStatus === '00');
        $isCancelled = $responseCode === '24';

        if ($isSuccess) {
            if ($registration->isPending() || $fromIpn) {
                $registration->status = \App\Enums\RegistrationStatus::Paid;
                $registration->paid_at = $registration->paid_at ?? now();
            }
            if ($fromIpn) {
                $registration->ipn_confirmed_at = now();
            }
        } elseif ($isCancelled && $registration->isPending()) {
            $registration->status = \App\Enums\RegistrationStatus::Cancelled;
        } elseif ($registration->isPending()) {
            $registration->status = \App\Enums\RegistrationStatus::Failed;
        }

        $registration->save();

        return $registration->fresh();
    }

    /**
     * @return array<string, mixed>
     */
    public function queryTransaction(Registration $registration): array
    {
        $requestId = (string) random_int(1, 9999999);
        $createDate = now()->timezone('Asia/Ho_Chi_Minh')->format('YmdHis');

        $payload = [
            'vnp_RequestId' => $requestId,
            'vnp_Version' => '2.1.0',
            'vnp_Command' => 'querydr',
            'vnp_TmnCode' => config('vnpay.tmn_code'),
            'vnp_TxnRef' => $registration->txn_ref,
            'vnp_OrderInfo' => 'Query ICDSAIA registration',
            'vnp_TransactionDate' => $registration->vnpTransactionDate(),
            'vnp_CreateDate' => $createDate,
            'vnp_IpAddr' => request()->ip() ?? '127.0.0.1',
        ];

        $dataHash = sprintf(
            '%s|%s|%s|%s|%s|%s|%s|%s|%s',
            $payload['vnp_RequestId'],
            $payload['vnp_Version'],
            $payload['vnp_Command'],
            $payload['vnp_TmnCode'],
            $payload['vnp_TxnRef'],
            $payload['vnp_TransactionDate'],
            $payload['vnp_CreateDate'],
            $payload['vnp_IpAddr'],
            $payload['vnp_OrderInfo'],
        );

        $payload['vnp_SecureHash'] = hash_hmac('SHA512', $dataHash, config('vnpay.hash_secret'));

        $response = Http::timeout(30)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post(config('vnpay.api_url'), $payload);

        $body = $response->json() ?? [];

        return [
            'http_status' => $response->status(),
            'raw' => $response->body(),
            'data' => is_array($body) ? $body : [],
        ];
    }

    /**
     * @param  array<string, string|int>  $inputData
     */
    private function appendSecureHash(string $baseUrl, array $inputData): string
    {
        ksort($inputData);
        $query = '';
        $hashData = '';
        $i = 0;

        foreach ($inputData as $key => $value) {
            if ($i === 1) {
                $hashData .= '&'.urlencode($key).'='.urlencode((string) $value);
            } else {
                $hashData .= urlencode($key).'='.urlencode((string) $value);
                $i = 1;
            }
            $query .= urlencode($key).'='.urlencode((string) $value).'&';
        }

        $secureHash = hash_hmac('sha512', $hashData, config('vnpay.hash_secret'));

        return rtrim($baseUrl, '?').'?'.$query.'vnp_SecureHash='.$secureHash;
    }

    private function resolveVnpBankCode(string $bankCode): ?string
    {
        $mapped = config('vnpay.payment_type_bank_codes.'.$bankCode);

        if (array_key_exists($bankCode, config('vnpay.payment_type_bank_codes', []))) {
            return $mapped;
        }

        return $bankCode;
    }
}
