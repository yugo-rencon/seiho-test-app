<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'price_premium' => env('STRIPE_PRICE_PREMIUM'),
        'price_seiho_premium' => env('STRIPE_PRICE_SEIHO_PREMIUM'),
        'price_daigaku_premium' => env('STRIPE_PRICE_DAIGAKU_PREMIUM'),
        'price_ippan_premium' => env('STRIPE_PRICE_IPPAN_PREMIUM'),
        'price_senmon_premium' => env('STRIPE_PRICE_SENMON_PREMIUM'),
        'price_ouyou_premium' => env('STRIPE_PRICE_OUYOU_PREMIUM'),
        'price_hengaku_premium' => env('STRIPE_PRICE_HENGAKU_PREMIUM'),
        'price_basic_premium' => env('STRIPE_PRICE_BASIC_PREMIUM'),
        // 円建ての設定額。価格変更時は対応する Stripe Price ID も切り替える。
        'purchase_amounts' => [
            'seiho' => 2980,
            'daigaku' => 1980,
            'ippan' => 1280,
            'senmon' => 1280,
            'ouyou' => 1280,
            'hengaku' => 1280,
            'basic' => 1980,
        ],
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        'purchase_enabled' => env('STRIPE_PURCHASE_ENABLED', false),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

];
