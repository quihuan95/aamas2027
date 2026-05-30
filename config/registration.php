<?php

return [
    'support_email' => env('REGISTRATION_SUPPORT_EMAIL', 'ICDSAIA2026-registration@eaut.edu.vn'),

    'titles' => ['Prof.', 'Dr.', 'MSc.', 'BSc.', 'Mr.', 'Ms.', 'Other'],

    'dietary_requirements' => ['None', 'Halal', 'Vegetarian', 'Other'],

    'vnpay_bank_codes' => [
        'VNPAYQR' => 'VNPAY QR — on the next page, choose “Payment app supporting VNPAY-QR”',
        'VNBANK' => 'Domestic ATM / bank account',
        'INTCARD' => 'International credit / debit card',
    ],

    'categories' => [
        'early_bird' => [
            'label' => 'Early Bird Registration',
            'dates' => '15/09 – 22/09/2026',
            'start' => '2026-05-15',
            'end' => '2026-09-21',
        ],
        'regular' => [
            'label' => 'Regular Registration',
            'dates' => '22/09 – 30/09/2026',
            'start' => '2026-09-22',
            'end' => '2026-09-30',
        ],
        'late' => [
            'label' => 'Late Registration',
            'dates' => '01/10 – 10/10/2026',
            'start' => '2026-10-01',
            'end' => '2026-10-10',
        ],
    ],

    'participant_types' => [
        'delegate' => ['label' => 'Delegates'],
        'industry' => ['label' => 'Industry participants'],
        'student' => ['label' => 'Student participants'],
    ],

    'fees' => [
        'early_bird' => [
            'delegate' => ['usd' => 230, 'vnd' => 6095000],
            'industry' => ['usd' => 280, 'vnd' => 7420000],
            'student' => ['usd' => 180, 'vnd' => 4770000],
        ],
        'regular' => [
            'delegate' => ['usd' => 250, 'vnd' => 6625000],
            'industry' => ['usd' => 300, 'vnd' => 7950000],
            'student' => ['usd' => 200, 'vnd' => 5300000],
        ],
        'late' => [
            'delegate' => ['usd' => 270, 'vnd' => 7115000],
            'industry' => ['usd' => 320, 'vnd' => 8840000],
            'student' => ['usd' => 220, 'vnd' => 5830000],
        ],
    ],
];
