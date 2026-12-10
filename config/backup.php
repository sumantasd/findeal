<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Backup Snapshot Deletion Password Hash
    |--------------------------------------------------------------------------
    |
    | Bcrypt/Argon2 hash of the authorized password required to delete
    | generated backup snapshot files from Admin -> Backup Diagnostics.
    | Generate via: php artisan tinker --execute="echo Hash::make('your-password');"
    |
    */
    'delete_password_hash' => env('BACKUP_DELETE_PASSWORD_HASH', ''),
];
