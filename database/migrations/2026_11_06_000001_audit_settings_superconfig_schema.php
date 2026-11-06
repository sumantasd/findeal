<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. STATUS CHANGE HISTORIES TABLE (Unified Record Status History)
        if (!Schema::hasTable('status_change_histories')) {
            Schema::create('status_change_histories', function (Blueprint $table) {
                $table->id();
                $table->string('record_type'); // LoanApplication, Partner, Employee, Customer, SupportTicket, Commission, Payout, Disbursement, etc.
                $table->unsignedBigInteger('record_id');
                $table->string('reference_no')->nullable(); // e.g. APP-..., DSA-..., TKT-...
                $table->string('module')->default('loans'); // loans, agents, staff, customers, support, finance
                $table->string('previous_status')->nullable();
                $table->string('new_status');
                $table->unsignedBigInteger('changed_by')->nullable();
                $table->string('user_role')->nullable();
                $table->text('change_reason')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['record_type', 'record_id']);
                $table->index('reference_no');
                $table->index('module');
                $table->index('created_at');
            });

            // Backfill from application_status_history
            if (Schema::hasTable('application_status_history')) {
                $histories = DB::table('application_status_history')->get();
                foreach ($histories as $h) {
                    $app = DB::table('loan_applications')->where('id', $h->application_id)->first();
                    $user = $h->updated_by ? DB::table('users')->where('id', $h->updated_by)->first() : null;

                    DB::table('status_change_histories')->insert([
                        'record_type' => 'LoanApplication',
                        'record_id' => $h->application_id,
                        'reference_no' => $app?->application_no ?? ('APP-' . $h->application_id),
                        'module' => 'loans',
                        'previous_status' => $h->from_status,
                        'new_status' => $h->to_status,
                        'changed_by' => $h->updated_by,
                        'user_role' => $user?->role ?? 'admin',
                        'change_reason' => $h->remarks ?? 'Application status transition',
                        'created_at' => $h->created_at ?? now(),
                        'updated_at' => $h->updated_at ?? now(),
                    ]);
                }
            }
        }

        // 2. SYSTEM BACKUPS TABLE
        if (!Schema::hasTable('system_backups')) {
            Schema::create('system_backups', function (Blueprint $table) {
                $table->id();
                $table->string('backup_name');
                $table->string('backup_type')->default('database'); // database, full, system
                $table->string('file_path');
                $table->bigInteger('file_size_bytes')->default(0);
                $table->string('status')->default('completed'); // completed, verified, failed
                $table->boolean('is_verified')->default(true);
                $table->text('verification_notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->index('status');
                $table->index('created_at');
            });
        }

        // 3. PRE-SEED ESSENTIAL SYSTEM SETTINGS IF MISSING
        if (Schema::hasTable('settings')) {
            $defaultSettings = [
                // General
                ['key' => 'site_url', 'value' => 'http://127.0.0.1:8000', 'group' => 'general', 'label' => 'Website URL'],
                ['key' => 'default_timezone', 'value' => 'Asia/Kolkata', 'group' => 'general', 'label' => 'Default Timezone'],
                ['key' => 'date_format', 'value' => 'd M, Y', 'group' => 'general', 'label' => 'System Date Format'],
                ['key' => 'currency_symbol', 'value' => '₹', 'group' => 'general', 'label' => 'Currency Symbol'],
                ['key' => 'currency_code', 'value' => 'INR', 'group' => 'general', 'label' => 'Currency Code'],
                ['key' => 'maintenance_mode', 'value' => '0', 'group' => 'general', 'label' => 'Maintenance Mode'],
                ['key' => 'maintenance_message', 'value' => 'FINDEAL platform is undergoing scheduled maintenance. Please check back shortly.', 'group' => 'general', 'label' => 'Maintenance Message'],
                ['key' => 'company_cin', 'value' => 'U65999WB2026PTC123456', 'group' => 'general', 'label' => 'Company CIN / Registration No'],

                // Email / SMTP
                ['key' => 'mail_mailer', 'value' => 'smtp', 'group' => 'email', 'label' => 'Mail Driver'],
                ['key' => 'mail_host', 'value' => 'smtp.mailtrap.io', 'group' => 'email', 'label' => 'SMTP Host'],
                ['key' => 'mail_port', 'value' => '2525', 'group' => 'email', 'label' => 'SMTP Port'],
                ['key' => 'mail_username', 'value' => 'findeal_smtp_user', 'group' => 'email', 'label' => 'SMTP Username'],
                ['key' => 'mail_password', 'value' => '••••••••••••••••', 'group' => 'email', 'label' => 'SMTP Password'],
                ['key' => 'mail_encryption', 'value' => 'tls', 'group' => 'email', 'label' => 'SMTP Encryption'],
                ['key' => 'mail_from_address', 'value' => 'notifications@findeal.in', 'group' => 'email', 'label' => 'Sender Email Address'],
                ['key' => 'mail_from_name', 'value' => 'FINDEAL Platform', 'group' => 'email', 'label' => 'Sender Display Name'],

                // Security & Session
                ['key' => 'session_lifetime_minutes', 'value' => '120', 'group' => 'security', 'label' => 'Session Lifetime (Minutes)'],
                ['key' => 'session_inactivity_timeout', 'value' => '30', 'group' => 'security', 'label' => 'Inactivity Timeout (Minutes)'],
                ['key' => 'concurrent_sessions_allowed', 'value' => '1', 'group' => 'security', 'label' => 'Allow Concurrent Sessions'],
                ['key' => 'max_login_attempts', 'value' => '5', 'group' => 'security', 'label' => 'Max Login Attempts Before Lockout'],
                ['key' => 'lockout_duration_minutes', 'value' => '15', 'group' => 'security', 'label' => 'Lockout Duration (Minutes)'],
                ['key' => 'min_password_length', 'value' => '8', 'group' => 'security', 'label' => 'Minimum Password Length'],
                ['key' => 'require_numeric_password', 'value' => '1', 'group' => 'security', 'label' => 'Require Numbers in Password'],
                ['key' => 'require_special_char_password', 'value' => '1', 'group' => 'security', 'label' => 'Require Special Characters in Password'],
                ['key' => 'password_expiry_days', 'value' => '90', 'group' => 'security', 'label' => 'Password Expiry Period (Days)'],
                ['key' => 'ip_whitelist', 'value' => '', 'group' => 'security', 'label' => 'Whitelisted IP Addresses'],

                // Authentication Rules
                ['key' => 'password_login_enabled', 'value' => '1', 'group' => 'authentication', 'label' => 'Password Login Enabled'],
                ['key' => 'otp_login_enabled', 'value' => '1', 'group' => 'authentication', 'label' => 'OTP Login Enabled'],
                ['key' => 'mobile_verification_required', 'value' => '1', 'group' => 'authentication', 'label' => 'Mandatory Mobile Verification'],
                ['key' => 'email_verification_required', 'value' => '1', 'group' => 'authentication', 'label' => 'Mandatory Email Verification'],
                ['key' => 'two_factor_auth_policy', 'value' => 'optional', 'group' => 'authentication', 'label' => 'Two-Factor Authentication Policy'],
                ['key' => 'otp_expiry_seconds', 'value' => '300', 'group' => 'authentication', 'label' => 'OTP Expiry Duration (Seconds)'],
                ['key' => 'otp_resend_cooldown_seconds', 'value' => '60', 'group' => 'authentication', 'label' => 'OTP Resend Cooldown (Seconds)'],
                ['key' => 'max_otp_retry_attempts', 'value' => '3', 'group' => 'authentication', 'label' => 'Maximum OTP Validation Retries'],
                ['key' => 'sms_provider', 'value' => 'smartping', 'group' => 'authentication', 'label' => 'SMS Gateway Provider'],
                ['key' => 'sms_simulation_mode', 'value' => '1', 'group' => 'authentication', 'label' => 'SMS Simulation Mode (No Real SMS Sent)'],

                // Document Rules
                ['key' => 'allowed_file_extensions', 'value' => 'pdf,jpg,jpeg,png,webp', 'group' => 'documents', 'label' => 'Allowed Upload Extensions'],
                ['key' => 'max_upload_size_mb', 'value' => '10', 'group' => 'documents', 'label' => 'Maximum File Upload Size (MB)'],
                ['key' => 'max_files_per_upload', 'value' => '10', 'group' => 'documents', 'label' => 'Maximum Files per Batch Upload'],
                ['key' => 'document_retention_years', 'value' => '7', 'group' => 'documents', 'label' => 'Statutory Document Retention (Years)'],
                ['key' => 'watermark_enabled', 'value' => '1', 'group' => 'documents', 'label' => 'Watermark Previews for Confidential Docs'],

                // Super Config / Root Flags
                ['key' => 'dsa_registration_enabled', 'value' => '1', 'group' => 'super_config', 'label' => 'DSA Partner Registration Active'],
                ['key' => 'customer_applications_enabled', 'value' => '1', 'group' => 'super_config', 'label' => 'Customer Loan Applications Open'],
                ['key' => 'auto_commission_calculation', 'value' => '1', 'group' => 'super_config', 'label' => 'Automated Commission Calculation Engine'],
                ['key' => 'instant_kyc_verification', 'value' => '0', 'group' => 'super_config', 'label' => 'Instant Automated KYC Verification'],
                ['key' => 'public_website_enabled', 'value' => '1', 'group' => 'super_config', 'label' => 'Public Website Live'],
                ['key' => 'debug_diagnostics_enabled', 'value' => '0', 'group' => 'super_config', 'label' => 'Verbose Diagnostic Logging'],
            ];

            foreach ($defaultSettings as $s) {
                if (!DB::table('settings')->where('key', $s['key'])->exists()) {
                    DB::table('settings')->insert([
                        'key' => $s['key'],
                        'value' => $s['value'],
                        'group' => $s['group'],
                        'label' => $s['label'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('status_change_histories');
        Schema::dropIfExists('system_backups');
    }
};

