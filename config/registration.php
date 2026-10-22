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
        'eaut_staff' => ['usd' => 0, 'vnd' => 0],
        'one_day' => ['usd' => 30, 'vnd' => 795000],
    ],
    'regular' => [
        'delegate' => ['usd' => 250, 'vnd' => 6625000],
        'industry' => ['usd' => 300, 'vnd' => 7950000],
        'student' => ['usd' => 200, 'vnd' => 5300000],
        'eaut_staff' => ['usd' => 0, 'vnd' => 0],
        'one_day' => ['usd' => 30, 'vnd' => 795000],
    ],
    'late' => [
        'delegate' => ['usd' => 270, 'vnd' => 7115000],
        'industry' => ['usd' => 320, 'vnd' => 8840000],
        'student' => ['usd' => 220, 'vnd' => 5830000],
        'eaut_staff' => ['usd' => 0, 'vnd' => 0],
        'one_day' => ['usd' => 30, 'vnd' => 795000],
    ],
];

$paypalFees = [
    'early_bird' => [
        'delegate' => 10.59,
        'industry' => 12.88,
        'student' => 8.68,
        'eaut_staff' => 0,
        'one_day' => 1.38,
    ],
    'regular' => [
        'delegate' => 11.50,
        'industry' => 13.80,
        'student' => 9.60,
        'eaut_staff' => 0,
        'one_day' => 1.38,
    ],
    'late' => [
        'delegate' => 12.42,
        'industry' => 14.71,
        'student' => 10.52,
        'eaut_staff' => 0,
        'one_day' => 1.38,
    ],
];

if ($useTestFees) {
    foreach ($fees as $category => $types) {
        foreach ($types as $type => $amount) {
            if ((float) $amount['usd'] <= 0) {
                continue;
            }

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
            'dates' => '24/09 – 26/09/2026',
            'start' => '2026-09-24',
            'end' => '2026-09-26',
        ],
        'regular' => [
            'label' => 'Regular Registration',
            'dates' => '27/09 – 10/10/2026',
            'start' => '2026-09-27',
            'end' => '2026-10-10',
        ],
        'late' => [
            'label' => 'Late Registration',
            'dates' => env('REGISTRATION_LATE_DATES_LABEL', '11/10 – 09/12/2026'),
            'start' => env('REGISTRATION_LATE_START', '2026-10-11'),
            'end' => env('REGISTRATION_LATE_END', '2026-12-09'),
        ],
    ],

    'participant_types' => [
        'delegate' => ['label' => 'Delegates'],
        'industry' => ['label' => 'Industry Participants'],
        'student' => ['label' => 'Student Participants (Valid Student ID required)'],
        'eaut_staff' => ['label' => 'EAUT Staffs (Staff code required)'],
        'one_day' => ['label' => 'One-Day Participants (USD 30 per day)'],
    ],

    'eaut_staff_code' => env('REGISTRATION_EAUT_STAFF_CODE', 'ICDSAIA2026 - EAUT - 2026'),
    'special_code' => env('REGISTRATION_SPECIAL_CODE', 'ICDSAIA2026 - SPECIAL - 2026'),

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
        'reference_hint' => 'Full Name – Paper ID – ICDSAIA 2026',
    ],
];
