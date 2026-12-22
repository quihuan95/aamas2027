<?php

return [
    'registration_open' => env('AAMAS_REGISTRATION_OPEN', in_array(env('APP_ENV'), ['local', 'testing'], true)),
    'payments_enabled' => env('AAMAS_PAYMENTS_ENABLED', false)
        && (!env('AAMAS_PAYMENT_TEST_USD') || in_array(env('APP_ENV'), ['local', 'testing'], true)),
    'payment_test_usd' => in_array(env('APP_ENV'), ['local', 'testing'], true) ? env('AAMAS_PAYMENT_TEST_USD') : null,
    'change_types' => [
        'upgrade' => ['Upgrade or add days or tickets', 'Nâng gói hoặc thêm ngày, vé'],
        'add_paper' => ['Add a paper within the allowance', 'Thêm bài trong số suất còn lại'],
        'downgrade' => ['Downgrade the package', 'Hạ gói'],
        'downgrade_student' => ['Change to Student', 'Chuyển xuống hạng Student'],
        'cancel' => ['Cancel the registration', 'Hủy đăng ký'],
        'visa_denial' => ['Request a refund after visa denial', 'Xin hoàn tiền do bị từ chối visa'],
        'transfer' => ['Transfer within the same category', 'Chuyển nhượng cùng hạng'],
        'hotel_change' => ['Change room or stay dates', 'Đổi phòng hoặc ngày ở'],
        'hotel_cancel' => ['Cancel the room', 'Hủy phòng'],
    ],
    // Set the approved final Early date in AoE (YYYY-MM-DD).
    'early_date' => env('AAMAS_EARLY_DATE'),
    'transfer_types' => array_values(array_filter(array_map('trim', explode(',', (string) env('AAMAS_TRANSFER_TYPES', ''))))),
    'countries' => explode(' ', 'AD AE AF AG AI AL AM AO AQ AR AS AT AU AW AX AZ BA BB BD BE BF BG BH BI BJ BL BM BN BO BQ BR BS BT BV BW BY BZ CA CC CD CF CG CH CI CK CL CM CN CO CR CU CV CW CX CY CZ DE DJ DK DM DO DZ EC EE EG EH ER ES ET FI FJ FK FM FO FR GA GB GD GE GF GG GH GI GL GM GN GP GQ GR GS GT GU GW GY HK HM HN HR HT HU ID IE IL IM IN IO IQ IR IS IT JE JM JO JP KE KG KH KI KM KN KP KR KW KY KZ LA LB LC LI LK LR LS LT LU LV LY MA MC MD ME MF MG MH MK ML MM MN MO MP MQ MR MS MT MU MV MW MX MY MZ NA NC NE NF NG NI NL NO NP NR NU NZ OM PA PE PF PG PH PK PL PM PN PR PS PT PW PY QA RE RO RS RU RW SA SB SC SD SE SG SH SI SJ SK SL SM SN SO SR SS ST SV SX SY SZ TC TD TF TG TH TJ TK TL TM TN TO TR TT TV TW TZ UA UG UM US UY UZ VA VC VE VG VI VN VU WF WS YE YT ZA ZM ZW'),
];
