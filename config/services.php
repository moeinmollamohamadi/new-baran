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
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'avanak' => [
        'username' => env('AVANAK_USERNAME'),
        'password' => env('AVANAK_PASSWORD'),
    ],

    'kavenegar' => [

        'key' => env('KAVENEGAR_API_KEY'),
        'insecure' => true,
    ],

    'ayantech' => [

        'token' => env('AYANTECH_TOKEN', '')
    ],

    'hesabfa' => [

        'api_key' => env('HESABFA_API_KEY', ''),
        'username' => env('HESABFA_USERNAME', ''),
        'password' => env('HESABFA_PASSWORD', ''),
        'login_token' => env('HESABFA_LOGIN_TOKEN', ''),
    ],

    'melipayamak' => [

        'password' => env('SMS_PASSWORD'),
        'username' => env('SMS_USERNAME'),
        'from' => env('SMS_FROM'),
    ],

    'satplat' => [
        'static_token' => env('SATPLAT_STATIC_TOKEN'),
    ],

    'google' => [
        'fcm' => [
            'legacy' => [
                'key' => 'AAAA7mHvVRA:APA91bFBbPNXv7Hn7M1wJA_yvQEp1R33fFCc91OGpx1HdxDaYtgWZ2nBV-HvxsxGPUk-Sl01xAn2ugUifkGqpoCUEIQNTVFwyKva6aHPNqgRfvWjqrygjwte_SNLYf9cmjm1o0GJprVK',
            ],
            'httpv1' => [
                'key' => ''
            ]
        ]
    ],

    'openweathermap' => [
        'app_id' => env('OPEN_WEATHER_MAP_APP_ID'),
    ],


    'accuweather' => [
        'api_key' => env('ACCUWEATHER_API_KEY'),
        'details' => 'true',
        'metric' => 'true',
    ],

    'weatherapi' => [
        'api_key' => env('WEATHER_API_API_KEY'),
    ],

    'meteomatics' => [
        'username' => env('METEOMATICS_USERNAME'),
        'password' => env('METEOMATICS_PASSWORD'),
    ],
    'ghabzino' => [
        'key' => env('GHABZINO_KEY'),
    ],


];
