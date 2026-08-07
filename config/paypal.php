<?php

$appUrl = rtrim((string) env('APP_URL', 'http://localhost'), '/');

$absolute = static function (?string $value, string $fallbackPath) use ($appUrl): string {
    $value = trim((string) $value);

    if ($value === '') {
        return $appUrl.$fallbackPath;
    }

    if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
        return $value;
    }

    return $appUrl.'/'.ltrim($value, '/');
};

return [
    'mode' => env('PAYPAL_MODE', 'sandbox'),
    // Local-only fake checkout (no real PayPal API). Never enable in production.
    'mock' => filter_var(env('PAYPAL_MOCK', false), FILTER_VALIDATE_BOOLEAN),
    'client_id' => env('PAYPAL_CLIENT_ID'),
    'client_secret' => env('PAYPAL_CLIENT_SECRET'),
    'return_url' => $absolute(env('PAYPAL_RETURN_URL'), '/payment/paypal/return'),
    'cancel_url' => $absolute(env('PAYPAL_CANCEL_URL'), '/payment/paypal/cancel'),
    'business_name' => env('PAYPAL_BUSINESS_NAME', 'East Asia University of Technology'),
    'currency' => 'USD',
    'base_url' => env('PAYPAL_MODE', 'sandbox') === 'live'
        ? 'https://api-m.paypal.com'
        : 'https://api-m.sandbox.paypal.com',
];
