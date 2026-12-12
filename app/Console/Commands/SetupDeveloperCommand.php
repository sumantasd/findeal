<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SetupDeveloperCommand extends Command
{
    protected $signature = 'findeal:setup-developer';

    protected $description = 'One-time secure local setup for the dedicated FINDEAL Developer account and non-guessable Admin/Developer access URLs.';

    public function handle(): int
    {
        $lockFile = storage_path('app/private/developer_setup.lock');
        if (file_exists($lockFile)) {
            $this->error('One-time Developer setup has already been completed and is locked.');
            $this->line('Lock file: ' . $lockFile);
            return self::FAILURE;
        }

        $this->info('=== FINDEAL Secure One-Time Developer & Access Path Setup ===');

        $email = strtolower(trim((string) $this->ask('Enter the project owner email address for Developer access')));
        $validator = Validator::make(['email' => $email], ['email' => ['required', 'email', 'max:150']]);
        if ($validator->fails()) {
            $this->error('Invalid email address.');
            return self::FAILURE;
        }

        $existing = User::withTrashed()->whereRaw('LOWER(email) = ?', [$email])->first();
        $user = null;

        if ($existing) {
            $this->warn("Existing account found: ID #{$existing->id} | Name: {$existing->name} | Role: {$existing->role} | Status: {$existing->status}");
            if (!$this->confirm('Confirm you want to designate this exact existing user ID as the FINDEAL Developer (without changing its role/password)?', false)) {
                $this->info('Setup cancelled. No changes were made.');
                return self::FAILURE;
            }
            if ($existing->trashed() || $existing->status !== 'active') {
                $this->error('The selected account is trashed or inactive. Please resolve its status first.');
                return self::FAILURE;
            }
            $user = $existing;
        } else {
            $name = trim((string) $this->ask('Enter Developer display name', 'FINDEAL Developer'));
            $password = (string) $this->secret('Enter a strong Developer password (input hidden)');
            $confirm = (string) $this->secret('Confirm Developer password (input hidden)');

            if (strlen($password) < 10 || $password !== $confirm) {
                $this->error('Password must be at least 10 characters and match confirmation.');
                return self::FAILURE;
            }

            if (!$this->confirm("Create dedicated Developer account for {$email}?", false)) {
                $this->info('Setup cancelled.');
                return self::FAILURE;
            }

            $user = User::create([
                'name' => $name ?: 'FINDEAL Developer',
                'email' => $email,
                'role' => 'super_admin',
                'status' => 'active',
                'password' => Hash::make($password),
            ]);
        }

        $adminSlug = trim((string) env('ADMIN_ACCESS_PATH', ''), '/');
        if ($adminSlug === '') {
            $adminSlug = 'adm-' . bin2hex(random_bytes(16));
        }

        $devSlug = trim((string) env('DEVELOPER_ACCESS_PATH', ''), '/');
        if ($devSlug === '') {
            $devSlug = 'dev-' . bin2hex(random_bytes(16));
        }

        $envPath = base_path('.env');
        if (!file_exists($envPath)) {
            $this->error('.env file not found.');
            return self::FAILURE;
        }

        $envContent = (string) file_get_contents($envPath);
        $envContent = $this->upsertEnvValue($envContent, 'DEVELOPER_USER_IDS', (string) $user->id);
        $envContent = $this->upsertEnvValue($envContent, 'ADMIN_ACCESS_PATH', $adminSlug);
        $envContent = $this->upsertEnvValue($envContent, 'DEVELOPER_ACCESS_PATH', $devSlug);
        file_put_contents($envPath, $envContent);

        config([
            'developer.user_ids' => [(int) $user->id],
            'developer.admin_access_path' => $adminSlug,
            'developer.developer_access_path' => $devSlug,
        ]);

        if (!$user->fresh()->isDeveloper()) {
            $this->error('Verification failed: User is not recognized as Developer.');
            return self::FAILURE;
        }

        if (!is_dir(dirname($lockFile))) {
            @mkdir(dirname($lockFile), 0755, true);
        }
        file_put_contents($lockFile, json_encode([
            'configured_user_id' => $user->id,
            'locked_at' => now()->toIso8601String(),
        ], JSON_PRETTY_PRINT));

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'developer_one_time_setup_completed',
            'description' => "Completed one-time Developer setup for User #{$user->id}.",
        ]);

        Artisan::call('config:clear');
        Artisan::call('route:clear');

        $this->info('Developer setup completed and one-time setup is now locked.');
        $this->line("Configured DEVELOPER_USER_IDS={$user->id}");
        $this->line('Admin URL: ' . url('/' . $adminSlug));
        $this->line('Developer URL: ' . url('/' . $devSlug));

        return self::SUCCESS;
    }

    protected function upsertEnvValue(string $content, string $key, string $value): string
    {
        $pattern = "/^{$key}=.*$/m";
        $line = "{$key}={$value}";
        if (preg_match($pattern, $content)) {
            return (string) preg_replace($pattern, $line, $content, 1);
        }

        return rtrim($content, "\r\n") . PHP_EOL . $line . PHP_EOL;
    }
}
