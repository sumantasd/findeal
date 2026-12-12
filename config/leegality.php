<?php

return [
    'enabled'        => filter_var(env('LEEGALITY_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
    'base_url'       => env('LEEGALITY_BASE_URL', 'https://app1.leegality.com/api/v3.0'),
    'auth_token'     => env('LEEGALITY_AUTH_TOKEN', ''),
    'workflow_id'    => env('LEEGALITY_WORKFLOW_ID', ''),
    'webhook_secret' => env('LEEGALITY_WEBHOOK_SECRET', ''),
];
