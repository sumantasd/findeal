<?php

namespace App\Services\SuperConfig;

use App\Models\Setting;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SuperConfigService
{
    /**
     * Get complete Super Config dashboard data.
     */
    public function getSuperConfigData(): array
    {
        // 1. Feature flags & platform controls from settings table
        $superKeys = [
            'maintenance_mode' => '0',
            'maintenance_message' => 'FINDEAL platform is undergoing scheduled maintenance.',
            'dsa_registration_enabled' => '1',
            'customer_applications_enabled' => '1',
            'auto_commission_calculation' => '1',
            'instant_kyc_verification' => '0',
            'public_website_enabled' => '1',
            'debug_diagnostics_enabled' => '0',
            'sms_simulation_mode' => '1',
        ];

        $platformFlags = [];
        foreach ($superKeys as $k => $default) {
            $platformFlags[$k] = Setting::get($k, $default);
        }

        // 2. Super Administrators
        $superAdmins = User::where('role', 'super_admin')->get();

        // 3. System Environment & Diagnostics
        $diagnostics = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'app_env' => config('app.env', 'local'),
            'app_debug' => config('app.debug') ? 'Enabled (Development)' : 'Disabled (Production)',
            'app_url' => config('app.url'),
            'db_connection' => config('database.default'),
            'db_name' => config('database.connections.mysql.database'),
            'db_host' => config('database.connections.mysql.host'),
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'queue_connection' => config('queue.default'),
            'storage_writable' => is_writable(storage_path()),
            'bootstrap_cache_writable' => is_writable(base_path('bootstrap/cache')),
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time') . 's',
            'server_os' => PHP_OS_FAMILY . ' (' . php_uname('s') . ')',
        ];

        // 4. Failed Jobs count
        $failedJobsCount = Schema::hasTable('failed_jobs') ? DB::table('failed_jobs')->count() : 0;

        // 5. Recent Super Admin Activity Logs
        $recentLogs = ActivityLog::with('user')->latest('id')->take(20)->get();

        return [
            'platformFlags' => $platformFlags,
            'superAdmins' => $superAdmins,
            'diagnostics' => $diagnostics,
            'failedJobsCount' => $failedJobsCount,
            'recentLogs' => $recentLogs,
        ];
    }

    /**
     * Update Super Config feature flags and platform controls.
     */
    public function updateSuperConfig(array $data, int $superAdminId): void
    {
        $allowedKeys = [
            'maintenance_mode',
            'maintenance_message',
            'dsa_registration_enabled',
            'customer_applications_enabled',
            'auto_commission_calculation',
            'instant_kyc_verification',
            'public_website_enabled',
            'debug_diagnostics_enabled',
            'sms_simulation_mode',
        ];

        foreach ($allowedKeys as $key) {
            // Checkbox inputs send '1' when checked, or may be missing when unchecked
            $val = array_key_exists($key, $data) ? $data[$key] : '0';
            Setting::set($key, (string)$val, 'super_config');
        }

        Setting::clearCache();

        ActivityLog::create([
            'user_id' => $superAdminId,
            'action' => 'super_config_updated',
            'description' => "Super Admin updated root platform feature flags and maintenance settings.",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Setting::class,
            'entity_id' => null,
            'properties' => $data,
        ]);
    }

    /**
     * Clear application cache, views, and settings cache.
     */
    public function clearPlatformCache(int $superAdminId): string
    {
        Setting::clearCache();
        Artisan::call('cache:clear');
        Artisan::call('view:clear');

        ActivityLog::create([
            'user_id' => $superAdminId,
            'action' => 'platform_cache_cleared',
            'description' => "Super Admin manually flushed application and settings cache.",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return "Application, view templates, and settings cache successfully flushed.";
    }

    /**
     * Purge all failed queue jobs.
     */
    public function purgeFailedJobs(int $superAdminId): int
    {
        $count = 0;
        if (Schema::hasTable('failed_jobs')) {
            $count = DB::table('failed_jobs')->count();
            DB::table('failed_jobs')->truncate();
        }

        ActivityLog::create([
            'user_id' => $superAdminId,
            'action' => 'failed_jobs_purged',
            'description' => "Super Admin purged {$count} failed background jobs.",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return $count;
    }
}

