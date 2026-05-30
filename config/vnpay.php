<?php

return [
    'tmn_code' => env('VNPAY_TMN_CODE', ''),
    'hash_secret' => env('VNPAY_HASH_SECRET', ''),
    'payment_url' => env('VNPAY_PAYMENT_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),
    'api_url' => env('VNPAY_API_URL', 'https://sandbox.vnpayment.vn/merchant_webapi/api/transaction'),
    'return_url' => env('VNPAY_RETURN_URL'),
    'ipn_url' => env('VNPAY_IPN_URL'),
    'usd_vnd_rate' => (int) env('VNPAY_USD_VND_RATE', 25000),
    'expire_minutes' => (int) env('VNPAY_EXPIRE_MINUTES', 15),

    /*
    | Maps form payment type to vnp_BankCode sent to VNPAY.
    | VNPAYQR => null: omit vnp_BankCode so the user picks QR on VNPAY's page.
    | Many merchant TMN codes reject direct VNPAYQR routing ("bank not supported").
    */
    'payment_type_bank_codes' => [
        'VNPAYQR' => null,
        'VNBANK' => 'VNBANK',
        'INTCARD' => 'INTCARD',
    ],
];
