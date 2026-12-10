<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default SMS Driver
    |--------------------------------------------------------------------------
    */
    'default' => env('SMS_DRIVER', 'test'),

    /*
    |--------------------------------------------------------------------------
    | MSG91 OTP Gateway Configuration
    |--------------------------------------------------------------------------
    */
    'msg91' => [
        'enabled' => filter_var(env('MSG91_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'auth_key' => env('MSG91_AUTH_KEY', ''),
        'sender_id' => env('MSG91_SENDER_ID', 'FNDEAL'),
        'base_url' => env('MSG91_BASE_URL', 'https://control.msg91.com/api/v5'),
        'templates' => [
            'customer_registration' => env('MSG91_TEMPLATE_CUSTOMER_REGISTRATION', ''),
            'customer_login' => env('MSG91_TEMPLATE_CUSTOMER_LOGIN', ''),
            'partner_registration' => env('MSG91_TEMPLATE_PARTNER_REGISTRATION', ''),
            'partner_login' => env('MSG91_TEMPLATE_PARTNER_LOGIN', ''),
            'partner_agreement' => env('MSG91_TEMPLATE_PARTNER_AGREEMENT', ''),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | SmartPing Legacy Configuration
    |--------------------------------------------------------------------------
    */
    'smartping' => [
        'api_url' => env('SMARTPING_API_URL', 'https://smartping.live/api/v1/sms/send'),
        'username' => env('SMARTPING_USERNAME', ''),
        'password' => env('SMARTPING_PASSWORD', ''),
        'sender_id' => env('SMARTPING_SENDER_ID', 'FNDEAL'),
        'entity_id' => env('SMARTPING_ENTITY_ID', ''),
        'template_id' => env('SMARTPING_TEMPLATE_ID', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | OTP Security Policy & Local Testing Mode
    |--------------------------------------------------------------------------
    */
    'otp' => [
        'length' => (int) env('OTP_LENGTH', 6),
        'expiry_minutes' => (int) env('OTP_EXPIRY_MINUTES', 5),
        'max_attempts' => (int) env('OTP_MAX_ATTEMPTS', 5),
        'resend_cooldown_seconds' => (int) env('OTP_RESEND_COOLDOWN', 60),
        'max_resend_attempts' => (int) env('OTP_MAX_RESEND_ATTEMPTS', 3),
        'max_otps_per_hour' => (int) env('OTP_MAX_PER_HOUR', 5),
    ],

    'test_mode' => [
        'enabled' => filter_var(env('OTP_TEST_MODE_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'fixed_otp' => (string) env('OTP_TEST_FIXED_CODE', '862486'),
    ],
];
