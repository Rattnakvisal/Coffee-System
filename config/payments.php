<?php

return [
    // The shop's selling rate, not a live rate from the National Bank of Cambodia.
    'khr_per_usd' => (int) env('POS_KHR_PER_USD', 4000),

    'card_enabled' => (bool) env('POS_CARD_ENABLED', false),

    'bakong' => [
        'enabled' => filled(env('BAKONG_API_TOKEN')) || filled(env('BAKONG_ACCOUNT_ID')),
        'environment' => strtolower(trim((string) env('BAKONG_ENVIRONMENT', 'production'))),
        'token' => trim((string) env('BAKONG_API_TOKEN')),
        'account_id' => trim((string) env('BAKONG_ACCOUNT_ID')),
        'merchant_name' => trim((string) env('BAKONG_MERCHANT_NAME')),
        'merchant_city' => trim((string) env('BAKONG_MERCHANT_CITY', 'Phnom Penh')),
        'currency' => strtoupper(trim((string) env('BAKONG_CURRENCY', 'USD'))),
        'merchant_id' => trim((string) env('BAKONG_MERCHANT_ID')),
        'acquiring_bank' => trim((string) env('BAKONG_ACQUIRING_BANK')),
    ],

    // Use the shop's real, bank-issued KHQR images. Leave blank to use a counter stand.
    'khqr' => [
        'merchant_name' => env('POS_KHQR_MERCHANT_NAME', "Purr's Coffee"),
        'usd_image' => env('POS_KHQR_USD_IMAGE'),
        'khr_image' => env('POS_KHQR_KHR_IMAGE'),
    ],
];
