<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Explicitly Designated Developer User IDs (Sole Source of Identity)
    |--------------------------------------------------------------------------
    |
    | Only users whose IDs are explicitly listed in DEVELOPER_USER_IDS are
    | authorized to access the Developer Control Center, Demo Data Cleanup,
    | Trash / Recycle Bin, Restore, Full Website Data Reset, and Permanent Deletion.
    |
    | Email, Admin, Super Admin, and Staff roles NEVER grant Developer access.
    |
    */
    'user_ids' => array_values(array_filter(array_map(
        static fn ($v) => is_numeric(trim((string) $v)) ? (int) trim((string) $v) : null,
        explode(',', (string) env('DEVELOPER_USER_IDS', ''))
    ))),

    /*
    |--------------------------------------------------------------------------
    | Non-Guessable Access Slugs (Configured via .env)
    |--------------------------------------------------------------------------
    |
    | Never hardcode generated route secrets in source code.
    | Generate securely via: php artisan findeal:setup-developer
    |
    */
    'admin_access_path' => trim((string) env('ADMIN_ACCESS_PATH', ''), '/'),

    'developer_access_path' => trim((string) env('DEVELOPER_ACCESS_PATH', ''), '/'),

    'force_https_in_production' => (bool) env('FORCE_HTTPS', true),
];
