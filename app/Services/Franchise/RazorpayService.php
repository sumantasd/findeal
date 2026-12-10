<?php

namespace App\Services\Franchise;

use App\Models\ActivityLog;
use App\Models\PartnerFranchiseApplication;
use App\Models\PartnerFranchisePayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RazorpayService
{
    public function __construct(protected FranchiseConfigurationService $configService)
    {
    }

    public function createFranchiseFeeOrder(PartnerFranchiseApplication $application): array
    {
        $keyId = $this->configService->getRazorpayKeyId();
        $keySecret = $this->configService->getRazorpayKeySecret();

        if ($keyId === '' || $keySecret === '') {
            return [
                'success' => false,
                'message' => 'Razorpay payment gateway credentials are not configured yet. Please contact Admin.',
            ];
        }

        // Prevent duplicate payment if already paid
        if ($application->payment_status === 'Successful' && $application->successfulPayment) {
            return [
                'success' => false,
                'message' => 'Franchise Fee has already been paid for this application.',
            ];
        }

        $fee = $this->configService->getFeeBreakdown();
        $amountPaise = (int) round($fee['total_amount'] * 100);
        $receiptNo = 'FRN-RCPT-' . strtoupper(Str::random(8));

        try {
            $response = Http::withBasicAuth($keyId, $keySecret)
                ->timeout(15)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount' => $amountPaise,
                    'currency' => 'INR',
                    'receipt' => $receiptNo,
                    'notes' => [
                        'purpose' => 'Franchise Fee',
                        'application_no' => $application->application_no,
                        'applicant_phone' => $application->phone,
                    ],
                ]);

            $body = $response->json() ?? [];
            if (!$response->successful() || empty($body['id'])) {
                Log::warning('Razorpay order creation failed.', [
                    'status' => $response->status(),
                    'error' => $body['error']['description'] ?? null,
                ]);
                return [
                    'success' => false,
                    'message' => $body['error']['description'] ?? 'Unable to initialize Razorpay payment order.',
                ];
            }

            $payment = PartnerFranchisePayment::create([
                'franchise_application_id' => $application->id,
                'partner_id' => $application->partner_id,
                'user_id' => $application->user_id,
                'purpose' => 'Franchise Fee',
                'receipt_no' => $receiptNo,
                'razorpay_order_id' => $body['id'],
                'base_amount' => $fee['base_amount'],
                'gst_rate' => $fee['gst_rate'],
                'gst_amount' => $fee['gst_amount'],
                'total_amount' => $fee['total_amount'],
                'currency' => 'INR',
                'status' => 'created',
                'gateway_payload' => ['order_status' => $body['status'] ?? 'created'],
            ]);

            return [
                'success' => true,
                'order_id' => $body['id'],
                'amount_paise' => $amountPaise,
                'currency' => 'INR',
                'key_id' => $keyId,
                'payment' => $payment,
                'fee' => $fee,
            ];
        } catch (\Throwable $e) {
            Log::error('Razorpay order HTTP exception.', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'Payment gateway connection error. Please try again.',
            ];
        }
    }

    public function verifyPaymentSignature(string $orderId, string $paymentId, string $signature): bool
    {
        $keySecret = $this->configService->getRazorpayKeySecret();
        if ($keySecret === '' || $orderId === '' || $paymentId === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $keySecret);
        return hash_equals($expected, $signature);
    }

    public function verifyWebhookSignature(string $rawBody, string $signature): bool
    {
        $webhookSecret = $this->configService->getRazorpayWebhookSecret();
        if ($webhookSecret === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $webhookSecret);
        return hash_equals($expected, $signature);
    }

    public function markPaymentSuccessful(
        PartnerFranchisePayment $payment,
        string $razorpayPaymentId,
        ?string $signature = null,
        ?string $webhookEventId = null,
        array $payload = []
    ): PartnerFranchisePayment {
        return DB::transaction(function () use ($payment, $razorpayPaymentId, $signature, $webhookEventId, $payload) {
            $lockedPayment = PartnerFranchisePayment::where('id', $payment->id)->lockForUpdate()->firstOrFail();

            // Idempotent guard: already marked successful with same payment ID
            if ($lockedPayment->status === 'successful' && $lockedPayment->razorpay_payment_id === $razorpayPaymentId) {
                return $lockedPayment;
            }

            $lockedPayment->update([
                'razorpay_payment_id' => $razorpayPaymentId,
                'razorpay_signature' => $signature ?? $lockedPayment->razorpay_signature,
                'status' => 'successful',
                'webhook_event_id' => $webhookEventId ?? $lockedPayment->webhook_event_id,
                'gateway_payload' => array_merge($lockedPayment->gateway_payload ?? [], $payload),
                'paid_at' => $lockedPayment->paid_at ?? now(),
            ]);

            $app = $lockedPayment->franchiseApplication;
            if ($app) {
                $app->update([
                    'payment_status' => 'Successful',
                    'application_status' => $app->application_status === 'Draft' ? 'Payment Verified' : $app->application_status,
                ]);
            }

            return $lockedPayment->fresh();
        });
    }

    public function markPaymentFailed(PartnerFranchisePayment $payment, ?string $reason = null, ?string $webhookEventId = null): void
    {
        DB::transaction(function () use ($payment, $reason, $webhookEventId) {
            $locked = PartnerFranchisePayment::where('id', $payment->id)->lockForUpdate()->first();
            if (!$locked || $locked->status === 'successful') {
                return;
            }

            $locked->update([
                'status' => 'failed',
                'webhook_event_id' => $webhookEventId ?? $locked->webhook_event_id,
                'gateway_payload' => array_merge($locked->gateway_payload ?? [], ['failure_reason' => $reason]),
            ]);

            $app = $locked->franchiseApplication;
            if ($app && $app->payment_status !== 'Successful') {
                $app->update(['payment_status' => 'Failed']);
            }
        });
    }

    public function markPaymentCancelled(PartnerFranchisePayment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $locked = PartnerFranchisePayment::where('id', $payment->id)->lockForUpdate()->first();
            if (!$locked || $locked->status === 'successful') {
                return;
            }

            if ($locked->status === 'created') {
                $locked->update(['status' => 'cancelled']);
            }

            $app = $locked->franchiseApplication;
            if ($app && $app->payment_status !== 'Successful') {
                $app->update(['payment_status' => 'Cancelled']);
            }
        });
    }

    public function reconcilePendingOrder(PartnerFranchiseApplication $application): bool
    {
        if ($application->payment_status === 'Successful') {
            return true;
        }

        $keyId = $this->configService->getRazorpayKeyId();
        $keySecret = $this->configService->getRazorpayKeySecret();
        if ($keyId === '' || $keySecret === '') {
            return false;
        }

        $latestOrder = $application->payments()
            ->whereIn('status', ['created', 'cancelled', 'failed'])
            ->latest('id')
            ->first();

        if (!$latestOrder || empty($latestOrder->razorpay_order_id)) {
            return false;
        }

        try {
            $res = Http::withBasicAuth($keyId, $keySecret)
                ->timeout(8)
                ->get("https://api.razorpay.com/v1/orders/{$latestOrder->razorpay_order_id}/payments");

            if (!$res->successful()) {
                return false;
            }

            $items = $res->json('items') ?? [];
            $expectedPaise = (int) round(((float) $latestOrder->total_amount) * 100);

            foreach ($items as $item) {
                if (
                    ($item['status'] ?? '') === 'captured'
                    && strtoupper((string) ($item['currency'] ?? '')) === 'INR'
                    && (int) ($item['amount'] ?? 0) === $expectedPaise
                    && !empty($item['id'])
                ) {
                    $this->markPaymentSuccessful(
                        $latestOrder,
                        (string) $item['id'],
                        null,
                        null,
                        ['reconciled_via' => 'orders_payments_lookup']
                    );
                    return true;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Razorpay order reconciliation failed.', ['error' => $e->getMessage()]);
        }

        return false;
    }

    public function initiateRefund(PartnerFranchisePayment $payment, int $adminUserId, ?string $reason = null): array
    {
        if ($payment->status !== 'successful' || empty($payment->razorpay_payment_id)) {
            return ['success' => false, 'message' => 'Only verified successful payments can be refunded.'];
        }

        if ($payment->refund_status === 'processed') {
            return ['success' => false, 'message' => 'This payment has already been refunded.'];
        }

        $keyId = $this->configService->getRazorpayKeyId();
        $keySecret = $this->configService->getRazorpayKeySecret();
        if ($keyId === '' || $keySecret === '') {
            return ['success' => false, 'message' => 'Razorpay API credentials are not configured.'];
        }

        $amountPaise = (int) round(((float) $payment->total_amount) * 100);

        try {
            $response = Http::withBasicAuth($keyId, $keySecret)
                ->timeout(15)
                ->post("https://api.razorpay.com/v1/payments/{$payment->razorpay_payment_id}/refund", [
                    'amount' => $amountPaise,
                    'notes' => [
                        'purpose' => 'Franchise Fee Refund',
                        'reason' => $reason ?? 'Admin authorized refund',
                    ],
                ]);

            $body = $response->json() ?? [];
            if (!$response->successful() || empty($body['id'])) {
                return [
                    'success' => false,
                    'message' => $body['error']['description'] ?? 'Razorpay refund API failed.',
                ];
            }

            DB::transaction(function () use ($payment, $body, $adminUserId, $reason) {
                $payment->update([
                    'status' => 'refunded',
                    'refund_status' => 'processed',
                    'refund_reference' => $body['id'],
                    'refund_amount' => $payment->total_amount,
                    'refunded_by' => $adminUserId,
                    'refunded_at' => now(),
                ]);

                $app = $payment->franchiseApplication;
                if ($app) {
                    $app->update(['payment_status' => 'Refunded']);
                }

                ActivityLog::create([
                    'user_id' => $adminUserId,
                    'action' => 'franchise_fee_refunded',
                    'description' => "Initiated Franchise Fee refund ({$body['id']}) for Receipt #{$payment->receipt_no}. Reason: " . ($reason ?? 'Admin action'),
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'entity_type' => PartnerFranchisePayment::class,
                    'entity_id' => $payment->id,
                ]);
            });

            return [
                'success' => true,
                'refund_reference' => $body['id'],
                'message' => "Refund #{$body['id']} processed successfully.",
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Razorpay refund request failed: ' . $e->getMessage()];
        }
    }
}
