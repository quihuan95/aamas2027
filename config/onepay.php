<?php

return [
    'endpoint' => rtrim(env('ONEPAY_USD_VPC_URL') ?: env('ONEPAY_VND_VPC_URL', 'https://mtf.onepay.vn/paygate/vpcpay.op'), '?'),
    'merchant' => env('ONEPAY_VND_MERCHANT'),
    'access_code' => env('ONEPAY_VND_ACCESS_CODE'),
    'secret' => env('ONEPAY_VND_SECURE_SECRET'),
];
