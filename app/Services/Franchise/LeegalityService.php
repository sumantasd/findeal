<?php

namespace App\Services\Franchise;

use App\Models\ActivityLog;
use App\Models\PartnerFranchiseApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LeegalityService
{
    public function __construct(protected FranchiseConfigurationService $configService)
    {
    }

    public function isConfigured(): bool
    {
        return $this->configService->isLeegalityEnabled()
            && $this->configService->getLeegalityAuthToken() !== ''
            && $this->configService->getLeegalityWorkflowId() !== '';
    }

    public function initiateEsign(PartnerFranchiseApplication $application, string $agreementText, string $redirectUrl): array
    {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Leegality Aadhaar OTP eSign is not configured yet. Please contact Admin.',
            ];
        }

        if (in_array($application->agreement_status, ['Signed', 'Accepted'], true)) {
            return [
                'success' => true,
                'already_signed' => true,
                'sign_url' => $application->esign_sign_url,
                'document_id' => $application->esign_document_id,
                'message' => 'Agreement is already signed.',
            ];
        }

        $baseUrl = rtrim($this->configService->getLeegalityBaseUrl(), '/');
        $authToken = $this->configService->getLeegalityAuthToken();
        $workflowId = $this->configService->getLeegalityWorkflowId();
        $version = $this->configService->getAgreementVersion();

        $documentHtml = view('public.partner-franchise-agreement-download', [
            'application' => $application,
            'content'     => $agreementText,
        ])->render();

        $payload = [
            'profileId' => $workflowId,
            'file'      => [
                'name' => "FINDEAL_Franchise_Agreement_{$application->application_no}",
                'file' => base64_encode($documentHtml),
            ],
            'invitees'  => [
                [
                    'name'     => $application->full_name,
                    'email'    => $application->email,
                    'phone'    => $application->phone,
                    'signType' => 'AADHAAR_OTP',
                ],
            ],
            'irn'         => $application->application_no,
            'redirectUrl' => $redirectUrl,
        ];

        try {
            $response = Http::withHeaders([
                'X-Auth-Token' => $authToken,
                'Accept'       => 'application/json',
                'Content-Type' => 'application/json',
            ])->connectTimeout(5)->timeout(20)->post($baseUrl . '/sign/request', $payload);

            $body = $response->json() ?? [];
            $data = $body['data'] ?? $body;
            $documentId = $data['documentId'] ?? ($data['id'] ?? null);
            $signUrl = $data['invitees'][0]['signUrl'] ?? ($data['signUrl'] ?? null);

            if (!$response->successful() || empty($documentId) || empty($signUrl)) {
                Log::warning('Leegality eSign initiation failed.', [
                    'application_no' => $application->application_no,
                    'status'         => $response->status(),
                ]);

                return [
                    'success' => false,
                    'message' => $body['messages'][0]['message'] ?? ($body['message'] ?? 'Unable to initiate Leegality Aadhaar OTP eSign.'),
                ];
            }

            $application->update([
                'agreement_version'  => $version,
                'agreement_snapshot' => $agreementText,
                'esign_provider'     => 'leegality',
                'esign_document_id'  => $documentId,
                'esign_sign_url'     => $signUrl,
                'esign_status'       => 'Initiated',
                'esign_audit_payload' => [
                    'document_id' => $documentId,
                    'initiated_at' => now()->toIso8601String(),
                ],
            ]);

            return [
                'success'     => true,
                'document_id' => $documentId,
                'sign_url'    => $signUrl,
                'message'     => 'Leegality Aadhaar OTP eSign session created.',
            ];
        } catch (\Throwable $e) {
            Log::error('Leegality eSign HTTP exception.', [
                'application_no' => $application->application_no,
            ]);

            return [
                'success' => false,
                'message' => 'Unable to reach Leegality eSign service right now. Please try again.',
            ];
        }
    }

    public function verifyAndCompleteEsign(PartnerFranchiseApplication $application): array
    {
        if ($application->agreement_status === 'Signed') {
            return ['success' => true, 'signed' => true, 'message' => 'Agreement already signed via Leegality.'];
        }

        if (!$this->isConfigured() || empty($application->esign_document_id)) {
            return ['success' => false, 'signed' => false, 'message' => 'No active Leegality signing session found.'];
        }

        $baseUrl = rtrim($this->configService->getLeegalityBaseUrl(), '/');
        $authToken = $this->configService->getLeegalityAuthToken();

        try {
            $response = Http::withHeaders([
                'X-Auth-Token' => $authToken,
                'Accept'       => 'application/json',
            ])->connectTimeout(5)->timeout(18)->get($baseUrl . '/sign/request/details', [
                'documentId' => $application->esign_document_id,
            ]);

            $body = $response->json() ?? [];
            $data = $body['data'] ?? $body;
            $status = strtoupper((string) ($data['status'] ?? ($data['requests'][0]['status'] ?? '')));
            $isSigned = ($data['signed'] ?? false) === true
                || in_array($status, ['COMPLETED', 'SIGNED', 'SUCCESS'], true)
                || (($data['requests'][0]['signed'] ?? false) === true);

            if (!$response->successful() || !$isSigned) {
                return [
                    'success' => false,
                    'signed'  => false,
                    'message' => 'Leegality Aadhaar OTP eSign is not completed yet. Please complete signing in the Leegality window and verify again.',
                ];
            }

            $this->markApplicationSigned($application, [
                'document_id' => $application->esign_document_id,
                'status'      => $status ?: 'SIGNED',
                'verified_at' => now()->toIso8601String(),
            ]);

            return [
                'success' => true,
                'signed'  => true,
                'message' => 'Agreement signed successfully via Leegality Aadhaar OTP eSign.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'signed'  => false,
                'message' => 'Unable to verify Leegality eSign status right now. Please try again.',
            ];
        }
    }

    public function markApplicationSigned(PartnerFranchiseApplication $application, array $sanitizedAudit = []): void
    {
        if ($application->agreement_status === 'Signed') {
            return;
        }

        $application->update([
            'agreement_status'    => 'Signed',
            'esign_provider'      => 'leegality',
            'esign_status'        => 'Signed',
            'esign_signed_at'     => now(),
            'esign_audit_payload' => array_merge($application->esign_audit_payload ?? [], $sanitizedAudit),
            'current_step'        => max((int) $application->current_step, 6),
        ]);

        ActivityLog::create([
            'user_id'     => Auth::id() ?? $application->user_id,
            'action'      => 'franchise_agreement_esign_completed',
            'description' => "Franchise Application #{$application->application_no} signed Agreement {$application->agreement_version} via Leegality Aadhaar OTP eSign.",
            'ip_address'  => request()->ip(),
            'user_agent'  => request()->userAgent(),
            'entity_type' => PartnerFranchiseApplication::class,
            'entity_id'   => $application->id,
        ]);
    }

    public function verifyWebhookSignature(string $rawBody, string $signature): bool
    {
        $secret = $this->configService->getLeegalityWebhookSecret();
        if ($secret === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $secret);
        return hash_equals($expected, $signature);
    }
}
