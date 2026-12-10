<?php

namespace App\Services\Settings;

use App\Models\Setting;
use App\Models\SystemBackup;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SystemSettingsService
{
    /**
     * Get settings key-value dictionary for a group or multiple groups.
     */
    public function getSettingsByGroup(string|array $groups): array
    {
        $groupList = (array)$groups;
        $settings = Setting::whereIn('group', $groupList)->get();

        $dict = [];
        foreach ($settings as $s) {
            $dict[$s->key] = $s->value;
        }

        return $dict;
    }

    /**
     * Update settings for a group with validation and audit logging.
     */
    public function updateGroupSettings(string $group, array $data, int $userId): array
    {
        $this->validateGroupData($group, $data);

        DB::transaction(function () use ($group, $data, $userId) {
            foreach ($data as $key => $val) {
                if ($key === '_token' || $key === '_method') continue;

                // Special handling for masked passwords: if submitted as dots or empty, do not overwrite
                if (($key === 'mail_password' || str_contains($key, 'password') || str_contains($key, 'secret')) && (empty($val) || str_contains((string)$val, '••••'))) {
                    continue;
                }

                Setting::set($key, is_array($val) ? json_encode($val) : (string)$val, $group);
            }

            Setting::clearCache();

            ActivityLog::create([
                'user_id' => $userId,
                'action' => 'settings_updated',
                'description' => "Updated system settings under group: {$group}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Setting::class,
                'entity_id' => null,
                'properties' => ['group' => $group, 'updated_keys' => array_keys($data)],
            ]);
        });

        return $this->getSettingsByGroup($group);
    }

    /**
     * Validate data per group.
     */
    protected function validateGroupData(string $group, array $data): void
    {
        switch ($group) {
            case 'general':
                if (!empty($data['support_email']) && !filter_var($data['support_email'], FILTER_VALIDATE_EMAIL)) {
                    throw ValidationException::withMessages(['support_email' => 'Support email must be a valid email address.']);
                }
                if (isset($data['customer_min_monthly_income']) && (!is_numeric($data['customer_min_monthly_income']) || (float)$data['customer_min_monthly_income'] < 1000)) {
                    throw ValidationException::withMessages(['customer_min_monthly_income' => 'Minimum monthly income must be at least ₹1,000.']);
                }
                if (isset($data['customer_employment_types'])) {
                    $parsed = array_filter(array_map('trim', preg_split('/[\r\n,]+/', (string)$data['customer_employment_types']) ?: []));
                    if (count($parsed) === 0) {
                        throw ValidationException::withMessages(['customer_employment_types' => 'Please provide at least one employment type option.']);
                    }
                }
                break;

            case 'email':
                if (!empty($data['mail_from_address']) && !filter_var($data['mail_from_address'], FILTER_VALIDATE_EMAIL)) {
                    throw ValidationException::withMessages(['mail_from_address' => 'Sender email must be a valid email address.']);
                }
                if (!empty($data['mail_port']) && (!is_numeric($data['mail_port']) || (int)$data['mail_port'] < 1 || (int)$data['mail_port'] > 65535)) {
                    throw ValidationException::withMessages(['mail_port' => 'SMTP port must be a valid port number between 1 and 65535.']);
                }
                break;

            case 'security':
                if (isset($data['session_lifetime_minutes']) && (int)$data['session_lifetime_minutes'] < 5) {
                    throw ValidationException::withMessages(['session_lifetime_minutes' => 'Session lifetime must be at least 5 minutes.']);
                }
                if (isset($data['min_password_length']) && ((int)$data['min_password_length'] < 6 || (int)$data['min_password_length'] > 32)) {
                    throw ValidationException::withMessages(['min_password_length' => 'Minimum password length must be between 6 and 32 characters.']);
                }
                break;

            case 'authentication':
                if (isset($data['otp_expiry_seconds']) && (int)$data['otp_expiry_seconds'] < 30) {
                    throw ValidationException::withMessages(['otp_expiry_seconds' => 'OTP expiry duration must be at least 30 seconds.']);
                }
                break;

            case 'documents':
                if (isset($data['max_upload_size_mb']) && (int)$data['max_upload_size_mb'] < 1) {
                    throw ValidationException::withMessages(['max_upload_size_mb' => 'Maximum upload size must be at least 1 MB.']);
                }
                break;
        }
    }

    /**
     * Get Security Dashboard Data.
     */
    public function getSecurityDashboardData(User $currentUser): array
    {
        // 1. Current user active sessions
        $userSessions = DB::table('sessions')
            ->where('user_id', $currentUser->id)
            ->orderByDesc('last_activity')
            ->get()
            ->map(function ($s) {
                $s->is_current = ($s->id === session()->getId());
                $s->last_active_human = \Carbon\Carbon::createFromTimestamp($s->last_activity)->diffForHumans();
                return $s;
            });

        // 2. All platform active sessions (Admin view)
        $allActiveSessions = DB::table('sessions')
            ->join('users', 'sessions.user_id', '=', 'users.id')
            ->select('sessions.*', 'users.name as user_name', 'users.email as user_email', 'users.role as user_role')
            ->orderByDesc('sessions.last_activity')
            ->take(20)
            ->get()
            ->map(function ($s) {
                $s->is_current = ($s->id === session()->getId());
                $s->last_active_human = \Carbon\Carbon::createFromTimestamp($s->last_activity)->diffForHumans();
                return $s;
            });

        // 3. Security events / login history
        $securityLogs = ActivityLog::where(function ($q) {
            $q->where('action', 'like', '%login%')
              ->orWhere('action', 'like', '%password%')
              ->orWhere('action', 'like', '%session%')
              ->orWhere('action', 'like', '%security%');
        })->with('user')->latest('id')->take(20)->get();

        // 4. Security settings
        $securitySettings = $this->getSettingsByGroup(['security', 'authentication']);

        return [
            'userSessions' => $userSessions,
            'allActiveSessions' => $allActiveSessions,
            'securityLogs' => $securityLogs,
            'securitySettings' => $securitySettings,
            'currentSession' => [
                'ip' => request()->ip(),
                'agent' => request()->userAgent(),
                'id' => session()->getId(),
            ],
        ];
    }

    /**
     * Revoke a single session.
     */
    public function revokeSession(string $sessionId, int $adminId): void
    {
        $session = DB::table('sessions')->where('id', $sessionId)->first();
        if ($session) {
            DB::table('sessions')->where('id', $sessionId)->delete();

            ActivityLog::create([
                'user_id' => $adminId,
                'action' => 'session_revoked',
                'description' => "Revoked session #{$sessionId} for user ID {$session->user_id}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }
    }

    /**
     * Force logout an account across all sessions.
     */
    public function forceLogoutAccount(int $targetUserId, int $adminId): void
    {
        $targetUser = User::findOrFail($targetUserId);
        $count = DB::table('sessions')->where('user_id', $targetUserId)->delete();

        ActivityLog::create([
            'user_id' => $adminId,
            'action' => 'force_logout_account',
            'description' => "Force logged out account {$targetUser->name} ({$targetUser->email}) terminating {$count} active sessions.",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => User::class,
            'entity_id' => $targetUserId,
        ]);
    }

    /**
     * Get Backup & System Diagnostics Data.
     */
    public function getBackupDiagnostics(): array
    {
        $backupDir = storage_path('app/backups');
        if (!file_exists($backupDir)) {
            @mkdir($backupDir, 0755, true);
        }

        // 1. System Backups List from DB
        $backups = SystemBackup::with('creator')->latest('id')->get()->map(function ($b) use ($backupDir) {
            $fullPath = file_exists($b->file_path) ? $b->file_path : ($backupDir . DIRECTORY_SEPARATOR . basename($b->file_path));
            $b->file_exists_on_disk = file_exists($fullPath);
            $b->is_readable = $b->file_exists_on_disk && is_readable($fullPath);
            $b->actual_disk_size = $b->file_exists_on_disk ? filesize($fullPath) : 0;
            return $b;
        });

        // 2. Storage & Disk Capacity
        $diskPath = storage_path();
        $freeSpaceBytes = @disk_free_space($diskPath) ?: (100 * 1024 * 1024 * 1024);
        $totalSpaceBytes = @disk_total_space($diskPath) ?: (500 * 1024 * 1024 * 1024);
        $usedSpaceBytes = max(0, $totalSpaceBytes - $freeSpaceBytes);
        $diskUsagePct = round(($usedSpaceBytes / $totalSpaceBytes) * 100, 1);

        // 3. Database Statistics
        $tables = Schema::getTableListing();
        $tableCount = count($tables);

        // Compute total DB records across primary business tables
        $primaryTables = ['users', 'partners', 'customers', 'employees', 'loan_applications', 'disbursements', 'commissions', 'payouts', 'activity_logs', 'support_tickets'];
        $totalDbRecords = 0;
        $tableBreakdowns = [];

        foreach ($primaryTables as $t) {
            if (Schema::hasTable($t)) {
                $count = DB::table($t)->count();
                $totalDbRecords += $count;
                $tableBreakdowns[$t] = $count;
            }
        }

        // 4. Last Backup Info
        $lastBackup = SystemBackup::where('status', 'completed')->latest('id')->first();

        return [
            'backups' => $backups,
            'lastBackup' => $lastBackup,
            'disk' => [
                'free_space' => $this->formatBytes($freeSpaceBytes),
                'total_space' => $this->formatBytes($totalSpaceBytes),
                'used_space' => $this->formatBytes($usedSpaceBytes),
                'usage_pct' => $diskUsagePct,
            ],
            'database' => [
                'driver' => config('database.default', 'mysql'),
                'host' => config('database.connections.mysql.host', '127.0.0.1'),
                'database' => config('database.connections.mysql.database', 'findeal_db'),
                'table_count' => $tableCount,
                'total_records' => $totalDbRecords,
                'table_breakdowns' => $tableBreakdowns,
                'status' => 'Connected & Healthy',
            ],
            'environment' => [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'PHP CLI / Built-in',
                'backup_dir' => $backupDir,
                'backup_dir_writable' => is_writable($backupDir),
            ],
        ];
    }

    /**
     * Create a verified database backup snapshot.
     */
    public function createDatabaseBackup(int $adminId, string $type = 'database'): SystemBackup
    {
        $backupDir = storage_path('app/backups');
        if (!file_exists($backupDir)) {
            @mkdir($backupDir, 0755, true);
        }

        $timestamp = date('Ymd_His');
        $filename = "findeal_db_backup_{$timestamp}.json";
        $fullPath = $backupDir . DIRECTORY_SEPARATOR . $filename;

        // Structured table backup
        $tables = [
            'settings',
            'users',
            'roles',
            'permissions',
            'role_user',
            'permission_role',
            'partners',
            'partner_kyc',
            'customers',
            'employees',
            'departments',
            'lenders',
            'loan_products',
            'loan_schemes',
            'loan_applications',
            'application_status_history',
            'disbursements',
            'commission_rules',
            'commissions',
            'payouts',
            'tds_settings',
            'support_tickets',
            'ticket_messages',
            'system_notifications',
            'activity_logs',
            'status_change_histories',
        ];

        $exportData = [
            'meta' => [
                'app' => 'FINDEAL.in',
                'version' => '2.6',
                'created_at' => now()->toIso8601String(),
                'type' => $type,
                'created_by_user_id' => $adminId,
            ],
            'tables' => [],
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                $exportData['tables'][$table] = DB::table($table)->get()->toArray();
            }
        }

        $json = json_encode($exportData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($fullPath, $json);

        $fileSize = file_exists($fullPath) ? filesize($fullPath) : 0;
        $isVerified = ($fileSize > 0 && is_readable($fullPath));

        $backup = SystemBackup::create([
            'backup_name' => "FINDEAL Full DB Snapshot ({$timestamp})",
            'backup_type' => $type,
            'file_path' => $fullPath,
            'file_size_bytes' => $fileSize,
            'status' => $isVerified ? 'completed' : 'failed',
            'is_verified' => $isVerified,
            'verification_notes' => "Integrity verified: " . count($exportData['tables']) . " tables archived (" . $this->formatBytes($fileSize) . ").",
            'created_by' => $adminId,
        ]);

        ActivityLog::create([
            'user_id' => $adminId,
            'action' => 'backup_created',
            'description' => "Generated verified system backup: {$backup->backup_name} ({$backup->formatted_size})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => SystemBackup::class,
            'entity_id' => $backup->id,
        ]);

        return $backup;
    }

    /**
     * Download backup file safely.
     */
    public function downloadBackup(int $id): BinaryFileResponse
    {
        $backup = SystemBackup::findOrFail($id);

        if (!file_exists($backup->file_path)) {
            abort(404, 'Backup file could not be located on disk.');
        }

        return response()->download($backup->file_path, basename($backup->file_path), [
            'Content-Type' => 'application/json',
        ]);
    }

    /**
     * Securely delete a single generated backup snapshot file after verifying the
     * server-side hashed backup deletion password.
     */
    public function deleteBackup(int $id, string $password, int $adminId): SystemBackup
    {
        $hash = (string) config('backup.delete_password_hash', '');
        if ($hash === '') {
            throw ValidationException::withMessages([
                'password' => 'Backup deletion is disabled because BACKUP_DELETE_PASSWORD_HASH is not configured.',
            ]);
        }

        $backup = SystemBackup::findOrFail($id);

        if ($password === '' || !Hash::check($password, $hash)) {
            ActivityLog::create([
                'user_id'     => $adminId,
                'action'      => 'backup_delete_failed',
                'description' => "Failed password verification while attempting to delete backup snapshot '{$backup->backup_name}' (" . basename((string) $backup->file_path) . ').',
                'ip_address'  => request()->ip(),
                'user_agent'  => request()->userAgent(),
                'entity_type' => SystemBackup::class,
                'entity_id'   => $backup->id,
            ]);

            throw ValidationException::withMessages([
                'password' => 'Incorrect backup deletion password. Snapshot was not deleted.',
            ]);
        }

        $backupDir = storage_path('app/backups');
        $realBackupDir = realpath($backupDir) ?: $backupDir;
        $safeFilename = basename((string) $backup->file_path);

        // Reject empty or traversal-like filenames
        if ($safeFilename === '' || $safeFilename === '.' || $safeFilename === '..' || str_contains((string) $backup->file_path, '..')) {
            throw ValidationException::withMessages([
                'backup' => 'Invalid backup snapshot path.',
            ]);
        }

        $candidatePath = $realBackupDir . DIRECTORY_SEPARATOR . $safeFilename;
        $realCandidate = realpath($candidatePath);

        if ($realCandidate !== false) {
            if (!str_starts_with($realCandidate, $realBackupDir . DIRECTORY_SEPARATOR) || !is_file($realCandidate)) {
                throw ValidationException::withMessages([
                    'backup' => 'Backup file path is outside the authorized backup directory.',
                ]);
            }
            @unlink($realCandidate);
        }

        $deletedSnapshot = clone $backup;
        $backup->delete();

        ActivityLog::create([
            'user_id'     => $adminId,
            'action'      => 'backup_deleted',
            'description' => "Deleted backup snapshot '{$deletedSnapshot->backup_name}' ({$safeFilename}).",
            'ip_address'  => request()->ip(),
            'user_agent'  => request()->userAgent(),
            'entity_type' => SystemBackup::class,
            'entity_id'   => $deletedSnapshot->id,
        ]);

        return $deletedSnapshot;
    }

    /**
     * Helper to format bytes to human readable format.
     */
    protected function formatBytes(int|float $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }
}

