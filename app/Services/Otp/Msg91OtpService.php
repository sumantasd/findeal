<?php

namespace App\Services\Otp;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Msg91OtpService
{
    public function __construct(protected OtpConfigurationService $configService)
    {
    }

    public function sendOtp(string $tenDigitPhone, string $templateId, int $expiryMinutes, ?string $senderId = null): array
    {
        $authKey = $this->configService->getAuthKey();
        if ($authKey === '' || $templateId === '') {
            return [
                'success' => false,
                'message' => 'MSG91 credentials or template ID are not configured.',
                'raw_response' => ['error' => 'missing_credentials_or_template'],
            ];
        }

        $mobile = '91' . $tenDigitPhone;
        $url = $this->configService->getBaseUrl() . '/otp';

        $payload = [
            'template_id' => $templateId,
            'mobile' => $mobile,
            'otp_expiry' => $expiryMinutes,
            'otp_length' => 6,
        ];

        if (!empty($senderId)) {
            $payload['sender'] = $senderId;
        }

        try {
            $response = Http::withHeaders([
                'authkey' => $authKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->timeout(12)->post($url, $payload);

            $body = $response->json() ?? [];
            $isSuccess = $response->successful() && (($body['type'] ?? '') === 'success');

            if (!$isSuccess) {
                Log::warning('MSG91 Send OTP returned non-success response.', [
                    'status' => $response->status(),
                    'type' => $body['type'] ?? null,
                    'message' => $body['message'] ?? null,
                ]);
            }

            return [
                'success' => $isSuccess,
                'request_id' => $body['request_id'] ?? null,
                'message' => $body['message'] ?? ($isSuccess ? 'OTP dispatched via MSG91.' : 'MSG91 failed to send OTP.'),
                'raw_response' => $this->sanitizeResponse($body),
            ];
        } catch (\Throwable $e) {
            Log::error('MSG91 Send OTP HTTP exception.', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'Unable to reach MSG91 OTP gateway. Please try again later.',
                'raw_response' => ['exception' => 'http_error'],
            ];
        }
    }

    public function verifyOtp(string $tenDigitPhone, string $otp): array
    {
        $authKey = $this->configService->getAuthKey();
        if ($authKey === '') {
            return [
                'success' => false,
                'message' => 'MSG91 Auth Key is not configured.',
                'raw_response' => ['error' => 'missing_auth_key'],
            ];
        }

        $mobile = '91' . $tenDigitPhone;
        $url = $this->configService->getBaseUrl() . '/otp/verify';

        try {
            $response = Http::withHeaders([
                'authkey' => $authKey,
                'Accept' => 'application/json',
            ])->timeout(12)->get($url, [
                'mobile' => $mobile,
                'otp' => $otp,
            ]);

            $body = $response->json() ?? [];
            $isSuccess = $response->successful() && (($body['type'] ?? '') === 'success');

            return [
                'success' => $isSuccess,
                'message' => $body['message'] ?? ($isSuccess ? 'OTP verified via MSG91.' : 'Invalid or expired OTP.'),
                'raw_response' => $this->sanitizeResponse($body),
            ];
        } catch (\Throwable $e) {
            Log::error('MSG91 Verify OTP HTTP exception.', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'Unable to verify OTP with MSG91 gateway right now.',
                'raw_response' => ['exception' => 'http_error'],
            ];
        }
    }

    public function testConnection(): array
    {
        $authKey = $this->configService->getAuthKey();
        if ($authKey === '') {
            $this->configService->recordGatewayTestResult(false, 'MSG91 Auth Key is missing.');
            return [
                'success' => false,
                'message' => 'Please enter and save a valid MSG91 Auth Key before testing connection.',
            ];
        }

        $url = $this->configService->getBaseUrl() . '/user/getDetails';

        try {
            $response = Http::withHeaders([
                'authkey' => $authKey,
                'Accept' => 'application/json',
            ])->timeout(10)->get($url);

            $body = $response->json() ?? [];
            $ok = $response->successful() && (($body['type'] ?? 'success') !== 'error');
            $msg = $ok
                ? 'MSG91 API connection succeeded.'
                : ($body['message'] ?? 'MSG91 rejected the configured Auth Key.');

            $this->configService->recordGatewayTestResult($ok, $msg);

            return [
                'success' => $ok,
                'message' => $msg,
            ];
        } catch (\Throwable $e) {
            $msg = 'Unable to connect to MSG91 API: ' . $e->getMessage();
            $this->configService->recordGatewayTestResult(false, $msg);

            return [
                'success' => false,
                'message' => $msg,
            ];
        }
    }

    protected function sanitizeResponse(array $body): array
    {
        unset($body['authkey'], $body['otp']);
        return $body;
    }
}
