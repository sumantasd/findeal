<?php

namespace App\Services\Otp;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;

class OtpConfigurationService
{
    public const MODE_MSG91_LIVE = 'msg91_live';
    public const MODE_DEVELOPMENT_TEST = 'development_test';
    public const MODE_UNAVAILABLE = 'unavailable';

    private const OTP_SETTING_KEYS = [
        'msg91_enabled',
        'otp_test_mode_enabled',
        'msg91_auth_key_encrypted',
        'msg91_sender_id',
        'msg91_template_customer_registration',
        'msg91_template_customer_login',
        'msg91_template_partner_registration',
        'msg91_template_partner_login',
        'msg91_template_partner_agreement',
        'otp_expiry_minutes',
        'otp_resend_cooldown_seconds',
        'otp_max_attempts',
        'otp_max_resend_attempts',
        'otp_last_test_status',
        'otp_last_test_message',
        'otp_last_tested_at',
        'otp_config_updated_at',
    ];

    /** @var array<string, mixed>|null */
    protected ?array $otpSettingsCache = null;

    public function clearCache(): void
    {
        $this->otpSettingsCache = null;
    }

    protected function getOtpSetting(string $key, mixed $default = null): mixed
    {
        if ($this->otpSettingsCache === null) {
            $this->otpSettingsCache = Setting::whereIn('key', self::OTP_SETTING_KEYS)
                ->pluck('value', 'key')
                ->all();
        }

        return array_key_exists($key, $this->otpSettingsCache)
            ? ($this->otpSettingsCache[$key] ?? $default)
            : $default;
    }

    public function isLocalOrTestingEnvironment(): bool
    {
        return app()->environment(['local', 'development', 'testing']);
    }

    public function isGatewayEnabled(): bool
    {
        $val = $this->getOtpSetting('msg91_enabled');
        if ($val !== null) {
            return filter_var($val, FILTER_VALIDATE_BOOLEAN);
        }

        return (bool) config('sms.msg91.enabled', false);
    }

    public function isTestModeEnabled(): bool
    {
        if (!$this->isLocalOrTestingEnvironment()) {
            return false;
        }

        $val = $this->getOtpSetting('otp_test_mode_enabled');
        if ($val !== null) {
            return filter_var($val, FILTER_VALIDATE_BOOLEAN);
        }

        return (bool) config('sms.test_mode.enabled', true);
    }

    public function getActiveMode(): string
    {
        if ($this->isGatewayEnabled()) {
            return self::MODE_MSG91_LIVE;
        }

        if ($this->isLocalOrTestingEnvironment() && $this->isTestModeEnabled()) {
            return self::MODE_DEVELOPMENT_TEST;
        }

        return self::MODE_UNAVAILABLE;
    }

    public function getTestOtp(): ?string
    {
        if ($this->getActiveMode() !== self::MODE_DEVELOPMENT_TEST) {
            return null;
        }

        return (string) config('sms.test_mode.fixed_otp', '862486');
    }

    public function getAuthKey(): string
    {
        $encrypted = $this->getOtpSetting('msg91_auth_key_encrypted');
        if (!empty($encrypted)) {
            try {
                return Crypt::decryptString($encrypted);
            } catch (\Throwable $e) {
                return '';
            }
        }

        return (string) config('sms.msg91.auth_key', '');
    }

    public function getMaskedAuthKey(): string
    {
        $key = $this->getAuthKey();
        if ($key === '') {
            return '';
        }

        $len = strlen($key);
        if ($len <= 4) {
            return str_repeat('•', $len);
        }

        return str_repeat('•', max(8, $len - 4)) . substr($key, -4);
    }

    public function hasAuthKey(): bool
    {
        return $this->getAuthKey() !== '';
    }

    public function getSenderId(): string
    {
        return (string) ($this->getOtpSetting('msg91_sender_id') ?? config('sms.msg91.sender_id', 'FNDEAL'));
    }

    public function getBaseUrl(): string
    {
        return rtrim((string) config('sms.msg91.base_url', 'https://control.msg91.com/api/v5'), '/');
    }

    public function getTemplateId(string $purpose): string
    {
        if (!OtpPurpose::isValid($purpose)) {
            return '';
        }

        return (string) ($this->getOtpSetting("msg91_template_{$purpose}") ?? config("sms.msg91.templates.{$purpose}", ''));
    }

    public function getAllTemplates(): array
    {
        $result = [];
        foreach (OtpPurpose::ALL as $purpose) {
            $result[$purpose] = $this->getTemplateId($purpose);
        }
        return $result;
    }

    public function getExpiryMinutes(): int
    {
        return max(1, (int) ($this->getOtpSetting('otp_expiry_minutes') ?? config('sms.otp.expiry_minutes', 5)));
    }

    public function getResendCooldownSeconds(): int
    {
        return max(10, (int) ($this->getOtpSetting('otp_resend_cooldown_seconds') ?? config('sms.otp.resend_cooldown_seconds', 60)));
    }

    public function getMaxVerificationAttempts(): int
    {
        return max(1, (int) ($this->getOtpSetting('otp_max_attempts') ?? config('sms.otp.max_attempts', 5)));
    }

    public function getMaxResendAttempts(): int
    {
        return max(1, (int) ($this->getOtpSetting('otp_max_resend_attempts') ?? config('sms.otp.max_resend_attempts', 3)));
    }

    public function getMaxOtpsPerHour(): int
    {
        return max(1, (int) config('sms.otp.max_otps_per_hour', 5));
    }

    public function saveSettings(array $data): void
    {
        Setting::set('msg91_enabled', !empty($data['msg91_enabled']) ? '1' : '0', 'otp_gateway', 'MSG91 Gateway Enabled');
        Setting::set('otp_test_mode_enabled', !empty($data['otp_test_mode_enabled']) ? '1' : '0', 'otp_gateway', 'Development Test OTP Enabled');

        if (!empty($data['msg91_auth_key'])) {
            Setting::set(
                'msg91_auth_key_encrypted',
                Crypt::encryptString(trim($data['msg91_auth_key'])),
                'otp_gateway',
                'MSG91 Auth Key (Encrypted)'
            );
        }

        Setting::set('msg91_sender_id', trim((string) ($data['msg91_sender_id'] ?? '')), 'otp_gateway', 'MSG91 Sender ID');

        foreach (OtpPurpose::ALL as $purpose) {
            $key = "msg91_template_{$purpose}";
            Setting::set($key, trim((string) ($data[$key] ?? '')), 'otp_gateway', "MSG91 Template ({$purpose})");
        }

        Setting::set('otp_expiry_minutes', (string) ($data['otp_expiry_minutes'] ?? 5), 'otp_gateway', 'OTP Expiry Minutes');
        Setting::set('otp_resend_cooldown_seconds', (string) ($data['otp_resend_cooldown_seconds'] ?? 60), 'otp_gateway', 'OTP Resend Cooldown Seconds');
        Setting::set('otp_max_attempts', (string) ($data['otp_max_attempts'] ?? 5), 'otp_gateway', 'OTP Max Verification Attempts');
        Setting::set('otp_max_resend_attempts', (string) ($data['otp_max_resend_attempts'] ?? 3), 'otp_gateway', 'OTP Max Resend Attempts');
        Setting::set('otp_config_updated_at', now()->toDateTimeString(), 'otp_gateway', 'Last OTP Config Update');
        $this->clearCache();
    }

    public function recordGatewayTestResult(bool $success, string $message): void
    {
        Setting::set('otp_last_test_status', $success ? 'Passed' : 'Failed', 'otp_gateway', 'Last Gateway Test Status');
        Setting::set('otp_last_test_message', $message, 'otp_gateway', 'Last Gateway Test Message');
        Setting::set('otp_last_tested_at', now()->toDateTimeString(), 'otp_gateway', 'Last Gateway Tested At');
        $this->clearCache();
    }

    public function getStatusSummary(): array
    {
        return [
            'gateway_enabled' => $this->isGatewayEnabled(),
            'test_mode_enabled' => $this->isTestModeEnabled(),
            'is_local_env' => $this->isLocalOrTestingEnvironment(),
            'active_mode' => $this->getActiveMode(),
            'has_auth_key' => $this->hasAuthKey(),
            'masked_auth_key' => $this->getMaskedAuthKey(),
            'sender_id' => $this->getSenderId(),
            'templates' => $this->getAllTemplates(),
            'expiry_minutes' => $this->getExpiryMinutes(),
            'resend_cooldown_seconds' => $this->getResendCooldownSeconds(),
            'max_attempts' => $this->getMaxVerificationAttempts(),
            'max_resend_attempts' => $this->getMaxResendAttempts(),
            'last_test_status' => $this->getOtpSetting('otp_last_test_status', 'Not Tested'),
            'last_test_message' => $this->getOtpSetting('otp_last_test_message', 'No gateway connection test recorded yet.'),
            'last_tested_at' => $this->getOtpSetting('otp_last_tested_at'),
            'last_updated_at' => $this->getOtpSetting('otp_config_updated_at'),
        ];
    }
}
