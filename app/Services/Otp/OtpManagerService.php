<?php

namespace App\Services\Otp;

use App\Models\ActivityLog;
use App\Models\OtpVerification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OtpManagerService
{
    public function __construct(
        protected OtpConfigurationService $configService,
        protected Msg91OtpService $msg91Service
    ) {
    }

    public function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        }
        return $digits;
    }

    public function isValidIndianMobile(string $cleanPhone): bool
    {
        return (bool) preg_match('/^[6-9]\d{9}$/', $cleanPhone);
    }

    public function send(
        string $phone,
        string $purpose,
        ?int $userId = null,
        ?string $ip = null,
        ?string $userAgent = null
    ): array {
        if (!OtpPurpose::isValid($purpose)) {
            return [
                'success' => false,
                'error_code' => 'INVALID_PURPOSE',
                'message' => 'Invalid OTP verification purpose.',
            ];
        }

        $cleanPhone = $this->normalizePhone($phone);
        if (!$this->isValidIndianMobile($cleanPhone)) {
            return [
                'success' => false,
                'error_code' => 'INVALID_PHONE',
                'message' => 'Please enter a valid 10-digit Indian mobile number.',
            ];
        }

        $mode = $this->configService->getActiveMode();
        if ($mode === OtpConfigurationService::MODE_UNAVAILABLE) {
            return [
                'success' => false,
                'error_code' => 'SERVICE_UNAVAILABLE',
                'message' => 'OTP verification service is currently unavailable. Please contact support.',
            ];
        }

        $cooldown = $this->configService->getResendCooldownSeconds();
        $maxResends = $this->configService->getMaxResendAttempts();
        $maxPerHour = $this->configService->getMaxOtpsPerHour();
        $expiryMinutes = $this->configService->getExpiryMinutes();
        $maxAttempts = $this->configService->getMaxVerificationAttempts();

        $oneHourAgo = Carbon::now()->subHour();
        $recentTotal = OtpVerification::where('phone', $cleanPhone)
            ->where('created_at', '>=', $oneHourAgo)
            ->count();

        if ($recentTotal >= max($maxPerHour, $maxResends + 1)) {
            return [
                'success' => false,
                'error_code' => 'RATE_LIMIT_EXCEEDED',
                'message' => 'Maximum hourly OTP limit reached. Please try again later.',
            ];
        }

        $purposeRecentCount = OtpVerification::where('phone', $cleanPhone)
            ->where('purpose', $purpose)
            ->where('created_at', '>=', $oneHourAgo)
            ->count();

        if ($purposeRecentCount >= ($maxResends + 1)) {
            return [
                'success' => false,
                'error_code' => 'MAX_RESENDS_EXCEEDED',
                'message' => 'Maximum OTP resend limit reached for this request. Please try again later.',
            ];
        }

        $lastOtp = OtpVerification::where('phone', $cleanPhone)
            ->where('purpose', $purpose)
            ->latest('id')
            ->first();

        if ($lastOtp) {
            $elapsed = $lastOtp->created_at->diffInSeconds(Carbon::now());
            if ($elapsed < $cooldown) {
                $remaining = $cooldown - $elapsed;
                return [
                    'success' => false,
                    'error_code' => 'COOLDOWN_ACTIVE',
                    'retry_after' => $remaining,
                    'message' => "Please wait {$remaining} seconds before requesting another OTP.",
                ];
            }
        }

        // Expire any previous pending OTPs for the same phone & purpose
        OtpVerification::where('phone', $cleanPhone)
            ->where('purpose', $purpose)
            ->where('status', 'pending')
            ->update(['status' => 'expired']);

        $templateId = null;
        $gatewayName = 'development_test';
        $gatewayResponse = ['mode' => 'development_test'];
        $otpHashPayload = '';

        if ($mode === OtpConfigurationService::MODE_MSG91_LIVE) {
            $templateId = $this->configService->getTemplateId($purpose);
            if ($templateId === '') {
                return [
                    'success' => false,
                    'error_code' => 'TEMPLATE_NOT_CONFIGURED',
                    'message' => 'OTP template is not configured for this action.',
                ];
            }

            $dispatch = $this->msg91Service->sendOtp(
                $cleanPhone,
                $templateId,
                $expiryMinutes,
                $this->configService->getSenderId()
            );

            if (!$dispatch['success']) {
                $this->logAudit($userId, 'otp_send_failed', "OTP dispatch failed for purpose {$purpose}", $ip, $userAgent);
                return [
                    'success' => false,
                    'error_code' => 'GATEWAY_ERROR',
                    'message' => $dispatch['message'] ?? 'Unable to send OTP via gateway.',
                ];
            }

            $gatewayName = 'msg91';
            $gatewayResponse = $dispatch['raw_response'] ?? [];
            // Live OTP is verified remotely by MSG91; avoid ~200ms bcrypt overhead while keeping a non-hashable sentinel.
            $otpHashPayload = 'MSG91_REMOTE_' . Str::random(24);
        } else {
            $testOtp = $this->configService->getTestOtp();
            if ($testOtp === null) {
                return [
                    'success' => false,
                    'error_code' => 'SERVICE_UNAVAILABLE',
                    'message' => 'OTP service is unavailable.',
                ];
            }

            $otpHashPayload = Hash::make($testOtp);
        }

        $record = OtpVerification::create([
            'user_id' => $userId,
            'phone' => $cleanPhone,
            'otp_hash' => $otpHashPayload,
            'purpose' => $purpose,
            'attempts' => 0,
            'max_attempts' => $maxAttempts,
            'resend_count' => $purposeRecentCount,
            'status' => 'pending',
            'gateway' => $gatewayName,
            'template_id' => $templateId,
            'gateway_response' => json_encode($gatewayResponse),
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'expires_at' => Carbon::now()->addMinutes($expiryMinutes),
        ]);

        $this->logAudit($userId, 'otp_sent', "OTP sent for {$purpose} via {$gatewayName}", $ip, $userAgent, $record->id);

        return [
            'success' => true,
            'mode' => $mode,
            'purpose' => $purpose,
            'expires_in_minutes' => $expiryMinutes,
            'cooldown_seconds' => $cooldown,
            'message' => $mode === OtpConfigurationService::MODE_MSG91_LIVE
                ? "A 6-digit OTP has been sent to +91 {$cleanPhone}."
                : "OTP prepared in local development test mode for +91 {$cleanPhone}.",
        ];
    }

    public function verify(
        string $phone,
        string $purpose,
        string $otp,
        ?int $userId = null,
        ?string $ip = null,
        ?string $userAgent = null
    ): array {
        if (!OtpPurpose::isValid($purpose)) {
            return [
                'success' => false,
                'error_code' => 'INVALID_PURPOSE',
                'message' => 'Invalid OTP verification purpose.',
            ];
        }

        $cleanPhone = $this->normalizePhone($phone);
        $cleanOtp = trim($otp);

        if (!$this->isValidIndianMobile($cleanPhone) || !preg_match('/^\d{4,8}$/', $cleanOtp)) {
            return [
                'success' => false,
                'error_code' => 'INVALID_INPUT',
                'message' => 'Please provide a valid mobile number and OTP.',
            ];
        }

        $mode = $this->configService->getActiveMode();
        if ($mode === OtpConfigurationService::MODE_UNAVAILABLE) {
            return [
                'success' => false,
                'error_code' => 'SERVICE_UNAVAILABLE',
                'message' => 'OTP verification service is currently unavailable.',
            ];
        }

        return DB::transaction(function () use ($cleanPhone, $purpose, $cleanOtp, $mode, $userId, $ip, $userAgent) {
            $record = OtpVerification::where('phone', $cleanPhone)
                ->where('purpose', $purpose)
                ->where('status', 'pending')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$record) {
                return [
                    'success' => false,
                    'error_code' => 'OTP_NOT_FOUND',
                    'message' => 'No active OTP found. Please request a new OTP.',
                ];
            }

            if ($record->isExpired()) {
                $record->update(['status' => 'expired']);
                return [
                    'success' => false,
                    'error_code' => 'OTP_EXPIRED',
                    'message' => 'Your OTP has expired. Please request a new OTP.',
                ];
            }

            if ($record->isMaxAttemptsReached()) {
                $record->update(['status' => 'failed']);
                return [
                    'success' => false,
                    'error_code' => 'MAX_ATTEMPTS_EXCEEDED',
                    'message' => 'Maximum OTP verification attempts exceeded. Please request a new OTP.',
                ];
            }

            $verified = false;

            if ($record->gateway === 'msg91' && $mode === OtpConfigurationService::MODE_MSG91_LIVE) {
                $gatewayCheck = $this->msg91Service->verifyOtp($cleanPhone, $cleanOtp);
                $verified = (bool) ($gatewayCheck['success'] ?? false);
            } elseif ($record->gateway === 'development_test' && $mode === OtpConfigurationService::MODE_DEVELOPMENT_TEST) {
                $expectedTestOtp = $this->configService->getTestOtp();
                $verified = $expectedTestOtp !== null
                    && hash_equals($expectedTestOtp, $cleanOtp)
                    && Hash::check($cleanOtp, $record->otp_hash);
            } else {
                $record->update(['status' => 'failed']);
                return [
                    'success' => false,
                    'error_code' => 'MODE_MISMATCH',
                    'message' => 'OTP session is no longer valid under the current gateway configuration. Please request a new OTP.',
                ];
            }

            if (!$verified) {
                $newAttempts = $record->attempts + 1;
                $newStatus = $newAttempts >= $record->max_attempts ? 'failed' : 'pending';
                $record->update([
                    'attempts' => $newAttempts,
                    'status' => $newStatus,
                ]);

                $this->logAudit($userId, 'otp_verify_failed', "Failed OTP attempt for {$purpose}", $ip, $userAgent, $record->id);

                $remaining = max(0, $record->max_attempts - $newAttempts);
                return [
                    'success' => false,
                    'error_code' => $remaining === 0 ? 'MAX_ATTEMPTS_EXCEEDED' : 'INVALID_OTP',
                    'remaining_attempts' => $remaining,
                    'message' => $remaining === 0
                        ? 'Maximum OTP verification attempts exceeded. Please request a new OTP.'
                        : "Invalid OTP. {$remaining} attempt(s) remaining.",
                ];
            }

            $record->update([
                'status' => 'verified',
                'verified_at' => Carbon::now(),
                'user_id' => $record->user_id ?? $userId,
            ]);

            $this->logAudit($userId, 'otp_verified', "OTP verified for {$purpose} via {$record->gateway}", $ip, $userAgent, $record->id);

            return [
                'success' => true,
                'verification_id' => $record->id,
                'phone' => $cleanPhone,
                'purpose' => $purpose,
                'gateway' => $record->gateway,
                'message' => 'Mobile number verified successfully.',
            ];
        });
    }

    protected function logAudit(
        ?int $userId,
        string $action,
        string $description,
        ?string $ip = null,
        ?string $userAgent = null,
        ?int $entityId = null
    ): void {
        try {
            ActivityLog::create([
                'user_id' => $userId,
                'action' => $action,
                'description' => $description,
                'ip_address' => $ip,
                'user_agent' => $userAgent,
                'entity_type' => OtpVerification::class,
                'entity_id' => $entityId,
            ]);
        } catch (\Throwable $e) {
            // Do not fail OTP flow if audit logging hits a non-critical error
        }
    }
}
