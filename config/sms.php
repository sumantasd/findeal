<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default SMS Driver
    |--------------------------------------------------------------------------
    |
    | Supported: "test", "smartping", "log"
    | Default is "test" so production SMS stays safely dormant until valid
    | carrier credentials (DLT, sender ID, API token) are configured.
    |
    */
    'default' => env('SMS_DRIVER', 'test'),

    /*
    |--------------------------------------------------------------------------
    | SmartPing Gateway Configuration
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
    | OTP Security Policy
    |--------------------------------------------------------------------------
    */
    'otp' => [
        'length' => (int) env('OTP_LENGTH', 6),
        'expiry_minutes' => (int) env('OTP_EXPIRY_MINUTES', 10),
        'max_attempts' => (int) env('OTP_MAX_ATTEMPTS', 5),
        'resend_cooldown_seconds' => (int) env('OTP_RESEND_COOLDOWN', 60),
        'max_otps_per_hour' => (int) env('OTP_MAX_PER_HOUR', 5),
    ],
];

