<?php

$useTestFees = filter_var(env('REGISTRATION_TEST_FEES', false), FILTER_VALIDATE_BOOLEAN);
$testFeeUsd = round((float) env('REGISTRATION_TEST_FEE_USD', 0.01), 2);
$testFeeVnd = (int) env('REGISTRATION_TEST_FEE_VND', 100);
$testPaypalFee = (float) env('REGISTRATION_TEST_PAYPAL_FEE', 0);

$fees = [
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
];

$paypalFees = [
    'early_bird' => [
        'delegate' => 10.59,
        'industry' => 12.88,
        'student' => 8.68,
    ],
    'regular' => [
        'delegate' => 11.50,
        'industry' => 13.80,
        'student' => 9.60,
    ],
    'late' => [
        'delegate' => 12.42,
        'industry' => 14.71,
        'student' => 10.52,
    ],
];

if ($useTestFees) {
    foreach ($fees as $category => $types) {
        foreach ($types as $type => $amount) {
            $fees[$category][$type] = [
                'usd' => $testFeeUsd,
                'vnd' => $testFeeVnd,
            ];
            $paypalFees[$category][$type] = $testPaypalFee;
        }
    }
}

return [
    'support_email' => env('REGISTRATION_SUPPORT_EMAIL', 'ICDSAIA2026-registration@eaut.edu.vn'),

    'test_fees' => [
        'enabled' => $useTestFees,
        'paypal_currency' => env('REGISTRATION_TEST_PAYPAL_CURRENCY', 'USD'),
    ],

    'titles' => ['Prof.', 'Dr.', 'MSc.', 'BSc.', 'Mr.', 'Ms.', 'Other'],

    'dietary_requirements' => ['None', 'Halal', 'Vegetarian', 'Other'],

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
        'student' => ['label' => 'Student participants (need to submit Student ID)'],
    ],

    'fees' => $fees,

    /*
     * PayPal processing fee (USD) by category + participant type.
     * Total PayPal = Conference Registration Fee + Online Payment Processing Fee
     */
    'paypal_fees' => $paypalFees,

    'wire_transfer' => [
        'account_holder' => 'TRUONG DAI HOC CONG NGHE DONG A',
        'account_number' => '2600815102',
        'bank' => 'Bank for Investment and Development of Vietnam (BIDV) – My Dinh Branch',
        'bank_address' => 'BIDV My Dinh Branch, Hanoi City, Vietnam',
        'bank_code' => 'BIDVVNVX',
        'swift_code' => 'BIDVVNVX',
        'reference_hint' => 'Full name – Registration ID - paid for ICDSAIA 2026',
    ],
];
