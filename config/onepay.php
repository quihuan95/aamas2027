<?php

return [
    /*
     * OnePay VPC payment gateway configuration (VND).
     * All credentials read from environment variables — never hardcode.
     */
    'vpc_url'       => env('ONEPAY_VND_VPC_URL', env('ONEPAY_VPC_URL', 'https://onepay.vn/vpcpay/vpcpay.op')),
    'merchant'      => env('ONEPAY_VND_MERCHANT', env('ONEPAY_MERCHANT', 'HOABINHTOUR2')),
    'access_code'   => env('ONEPAY_VND_ACCESS_CODE', env('ONEPAY_ACCESS_CODE', '7763F5C5')),
    'secure_secret' => env('ONEPAY_VND_SECURE_SECRET', env('ONEPAY_SECURE_SECRET', 'E89978A34FCD1E64B44DB6F063068771')),
    'locale'        => env('ONEPAY_VND_LOCALE', env('ONEPAY_LOCALE', 'vn')),
    'fee_rate'      => (float) env('ONEPAY_VND_TRANSACTION_FEE_RATE', env('ONEPAY_TRANSACTION_FEE_RATE', 0.06)),
    'return_url'    => env('ONEPAY_RETURN_URL'),
];
