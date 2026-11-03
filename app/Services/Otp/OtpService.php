<?php

namespace App\Services\Otp;

use App\Models\OtpVerification;
use App\Services\Otp\Contracts\SmsGatewayInterface;
use App\Services\Otp\Gateways\SmartPingGateway;
use App\Services\Otp\Gateways\TestSmsGateway;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class OtpService
{
    protected SmsGatewayInterface $gateway;
    protected array $config;

    public function __construct(?SmsGatewayInterface $gateway = null)
    {
        $this->config = config('sms', []);
        
        if ($gateway) {
            $this->gateway = $gateway;
        } else {
            $driver = $this->config['default'] ?? 'test';
            $this->gateway = match ($driver) {
                'smartping' => new SmartPingGateway($this->config['smartping'] ?? []),
                default => new TestSmsGateway(),
            };
        }
    }

    /**
     * Send new OTP to recipient.
     */
    public function sendOtp(string $phone, string $purpose = 'login', ?int $userId = null, ?string $ip = null, ?string $userAgent = null): array
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($cleanPhone) < 10) {
            return [
                'success' => false,
                'message' => 'Please provide a valid 10-digit mobile number.',
                'error_code' => 'INVALID_PHONE',
            ];
        }

        $otpConfig = $this->config['otp'] ?? [];
        $cooldownSeconds = $otpConfig['resend_cooldown_seconds'] ?? 60;
        $maxPerHour = $otpConfig['max_otps_per_hour'] ?? 5;
        $expiryMinutes = $otpConfig['expiry_minutes'] ?? 10;
        $length = $otpConfig['length'] ?? 6;
        $maxAttempts = $otpConfig['max_attempts'] ?? 5;

        // 1. Rate Limiting Check: Max per hour
        $oneHourAgo = Carbon::now()->subHour();
        $recentCount = OtpVerification::where('phone', $cleanPhone)
            ->where('created_at', '>=', $oneHourAgo)
            ->count();

        if ($recentCount >= $maxPerHour) {
            return [
                'success' => false,
                'message' => 'Maximum OTP hourly request threshold exceeded. Please try again after 60 minutes.',
                'error_code' => 'RATE_LIMIT_EXCEEDED',
            ];
        }

        // 2. Cooldown Check: Minimum seconds between requests
        $lastOtp = OtpVerification::where('phone', $cleanPhone)
            ->where('purpose', $purpose)
            ->latest('id')
            ->first();

        if ($lastOtp && $lastOtp->created_at->diffInSeconds(Carbon::now()) < $cooldownSeconds) {
            $remainingSeconds = $cooldownSeconds - $lastOtp->created_at->diffInSeconds(Carbon::now());
            return [
                'success' => false,
                'message' => "Please wait {$remainingSeconds} seconds before requesting a new OTP.",
                'error_code' => 'COOLDOWN_ACTIVE',
                'retry_after' => $remainingSeconds,
            ];
        }

        // 3. Invalidate any existing active OTPs for this phone & purpose
        OtpVerification::where('phone', $cleanPhone)
            ->where('purpose', $purpose)
            ->where('status', 'pending')
            ->update(['status' => 'expired']);

        // 4. Generate cryptographically secure random OTP
        $min = (int) ('1' . str_repeat('0', $length - 1));
        $max = (int) str_repeat('9', $length);
        $plainOtp = (string) random_int($min, $max);

        // 5. Build SMS message
        $appName = config('app.name', 'FINDEAL');
        $message = "Your {$appName} verification code is {$plainOtp}. Valid for {$expiryMinutes} minutes. Please do not share this code with anyone.";

        // 6. Dispatch through configured gateway
        $gatewayResult = $this->gateway->send($cleanPhone, $message, [
            'purpose' => $purpose,
            'template_id' => $this->config['smartping']['template_id'] ?? null,
            'entity_id' => $this->config['smartping']['entity_id'] ?? null,
        ]);

        // 7. Store securely with bcrypt hash
        $otpRecord = OtpVerification::create([
            'user_id' => $userId,
            'phone' => $cleanPhone,
            'otp_hash' => Hash::make($plainOtp),
            'purpose' => $purpose,
            'attempts' => 0,
            'max_attempts' => $maxAttempts,
            'status' => 'pending',
            'gateway' => $gatewayResult['gateway'] ?? 'test',
            'gateway_response' => json_encode($gatewayResult),
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'expires_at' => Carbon::now()->addMinutes($expiryMinutes),
        ]);

        return [
            'success' => true,
            'message' => 'OTP dispatched successfully.',
            'phone' => substr($cleanPhone, 0, 2) . '******' . substr($cleanPhone, -2),
            'expires_in' => $expiryMinutes * 60,
            'cooldown' => $cooldownSeconds,
            'gateway' => $gatewayResult['gateway'],
            'is_simulation' => $gatewayResult['is_simulation'] ?? false,
            // In test mode only, surface plain OTP for testing/verification harness
            'test_code' => ($gatewayResult['is_simulation'] ?? false) ? $plainOtp : null,
        ];
    }

    /**
     * Verify submitted OTP.
     */
    public function verifyOtp(string $phone, string $inputCode, string $purpose = 'login'): array
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);

        $otpRecord = OtpVerification::where('phone', $cleanPhone)
            ->where('purpose', $purpose)
            ->where('status', 'pending')
            ->latest('id')
            ->first();

        if (!$otpRecord) {
            return [
                'success' => false,
                'message' => 'No active OTP verification session found. Please request a new code.',
                'error_code' => 'NO_ACTIVE_SESSION',
            ];
        }

        // Check Expiry
        if ($otpRecord->isExpired()) {
            $otpRecord->update(['status' => 'expired']);
            return [
                'success' => false,
                'message' => 'Your OTP has expired. Please request a new verification code.',
                'error_code' => 'EXPIRED',
            ];
        }

        // Check Attempt Limits
        if ($otpRecord->isMaxAttemptsReached()) {
            $otpRecord->update(['status' => 'failed']);
            return [
                'success' => false,
                'message' => 'Maximum verification attempts exceeded. For security, this OTP is now invalid.',
                'error_code' => 'MAX_ATTEMPTS_EXCEEDED',
            ];
        }

        // Increment attempts count
        $otpRecord->increment('attempts');

        // Check OTP Hash
        if (!Hash::check(trim($inputCode), $otpRecord->otp_hash)) {
            $remaining = $otpRecord->max_attempts - $otpRecord->attempts;
            if ($remaining <= 0) {
                $otpRecord->update(['status' => 'failed']);
                return [
                    'success' => false,
                    'message' => 'Invalid verification code. Maximum attempts reached.',
                    'error_code' => 'LOCKED',
                ];
            }

            return [
                'success' => false,
                'message' => "Invalid verification code. {$remaining} attempt(s) remaining.",
                'error_code' => 'INVALID_CODE',
                'remaining_attempts' => $remaining,
            ];
        }

        // Verified Successfully!
        $otpRecord->update([
            'status' => 'verified',
            'verified_at' => Carbon::now(),
        ]);

        return [
            'success' => true,
            'message' => 'OTP verified successfully.',
            'phone' => $cleanPhone,
            'user_id' => $otpRecord->user_id,
        ];
    }

    /**
     * Resend OTP.
     */
    public function resendOtp(string $phone, string $purpose = 'login', ?string $ip = null, ?string $userAgent = null): array
    {
        return $this->sendOtp($phone, $purpose, null, $ip, $userAgent);
    }
}

