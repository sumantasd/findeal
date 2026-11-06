<?php

namespace App\Services\Finance;

use App\Models\LoanApplication;
use App\Models\Disbursement;
use App\Models\Commission;
use App\Models\CommissionRule;
use App\Models\Payout;
use App\Models\Partner;
use App\Models\User;
use App\Models\TdsSetting;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Exception;

class FinancialRemediationService
{
    /**
     * Check if a loan application is eligible for DSA commission
     * RULE: Commission is earned ONLY after the loan has been completely disbursed and verified.
     */
    public function checkDisbursementEligibility(LoanApplication $app): array
    {
        if (!$app->partner_id) {
            return [
                'is_eligible' => false,
                'status' => 'Ineligible',
                'reason' => 'No DSA Partner associated with this application.',
                'verified_amount' => 0.0,
                'sanctioned_amount' => (float) $app->sanctioned_amount,
            ];
        }

        $sanctioned = (float) ($app->sanctioned_amount ?: $app->requested_amount);
        if ($sanctioned <= 0) {
            return [
                'is_eligible' => false,
                'status' => 'Not Disbursed',
                'reason' => 'Application has no recorded sanctioned loan amount.',
                'verified_amount' => 0.0,
                'sanctioned_amount' => 0.0,
            ];
        }

        $disbursements = $app->disbursements()->get();
        $activeDisbursements = $disbursements->filter(function ($d) {
            return $d->status !== 'Reversed';
        });

        if ($activeDisbursements->isEmpty()) {
            return [
                'is_eligible' => false,
                'status' => 'Not Disbursed',
                'reason' => 'No active disbursement transactions recorded yet.',
                'verified_amount' => 0.0,
                'sanctioned_amount' => $sanctioned,
            ];
        }

        // Check for any unresolved failed disbursements
        $failedCount = $activeDisbursements->where('status', 'Failed')->count();
        if ($failedCount > 0) {
            return [
                'is_eligible' => false,
                'status' => 'Disbursement Failed',
                'reason' => "Application has {$failedCount} failed disbursement record(s).",
                'verified_amount' => 0.0,
                'sanctioned_amount' => $sanctioned,
            ];
        }

        // Check for unverified disbursements
        $unverified = $activeDisbursements->filter(function ($d) {
            return is_null($d->verified_at) || $d->status !== 'Completed';
        });

        if ($unverified->isNotEmpty()) {
            $unverifiedCount = $unverified->count();
            return [
                'is_eligible' => false,
                'status' => 'Pending Verification',
                'reason' => "Pending verification for {$unverifiedCount} disbursement tranche(s).",
                'verified_amount' => (float) $activeDisbursements->where('status', 'Completed')->whereNotNull('verified_at')->sum('disbursed_amount'),
                'sanctioned_amount' => $sanctioned,
            ];
        }

        $verifiedAmount = (float) $activeDisbursements->where('status', 'Completed')->whereNotNull('verified_at')->sum('disbursed_amount');

        // Check if fully disbursed (tolerance of 1% or ₹100 for roundings)
        if ($verifiedAmount < ($sanctioned * 0.99)) {
            return [
                'is_eligible' => false,
                'status' => 'Partially Disbursed',
                'reason' => "Partially disbursed: ₹" . number_format($verifiedAmount, 2) . " of sanctioned ₹" . number_format($sanctioned, 2),
                'verified_amount' => $verifiedAmount,
                'sanctioned_amount' => $sanctioned,
            ];
        }

        return [
            'is_eligible' => true,
            'status' => 'Fully Disbursed',
            'reason' => null,
            'verified_amount' => $verifiedAmount,
            'sanctioned_amount' => $sanctioned,
        ];
    }

    /**
     * Recalculate and update the application's disbursement status
     */
    public function updateApplicationDisbursementStatus(LoanApplication $app): string
    {
        $eligibility = $this->checkDisbursementEligibility($app);
        $status = $eligibility['status'];

        $app->update([
            'disbursement_status' => $status,
            'disbursed_amount' => $eligibility['verified_amount'],
        ]);

        if ($status === 'Fully Disbursed' && $app->status !== 'Disbursed') {
            $app->update([
                'status' => 'Disbursed',
                'disbursed_at' => now(),
            ]);
        }

        return $status;
    }

    /**
     * Lender-aware Commission Rule Matching Engine
     * Conditions:
     * 1. Product ID
     * 2. Lender ID
     * 3. DSA Category where applicable
     * 4. Active Rule Status
     * 5. Effective Date Window
     * Priority:
     * 1. Exact Product + Lender
     * 2. Product Default Rule (is_default = 1 or lender_id IS NULL)
     * Stop and report configuration error if neither exists or if conflicting rules match.
     */
    public function findApplicableCommissionRule(LoanApplication $app, ?string $date = null): array
    {
        $dateStr = $date ? Carbon::parse($date)->toDateString() : Carbon::now()->toDateString();

        // 1. Check Exact Product + Lender matches
        $exactRulesQuery = CommissionRule::query()
            ->where('product_id', $app->product_id)
            ->where('lender_id', $app->lender_id)
            ->where('status', 1)
            ->where(function ($q) use ($dateStr) {
                $q->whereNull('effective_from')->orWhere('effective_from', '<=', $dateStr);
            })
            ->where(function ($q) use ($dateStr) {
                $q->whereNull('effective_to')->orWhere('effective_to', '>=', $dateStr);
            });

        $exactRules = $exactRulesQuery->get();

        if ($exactRules->count() > 1) {
            // Check if one has higher priority
            $highestPriority = $exactRules->max('priority');
            $topPriorityRules = $exactRules->where('priority', $highestPriority);

            if ($topPriorityRules->count() === 1) {
                return [
                    'rule' => $topPriorityRules->first(),
                    'status' => 'exact_match',
                    'error_message' => null,
                ];
            }

            // Conflict detected!
            $ruleIds = $exactRules->pluck('id')->implode(', #');
            return [
                'rule' => null,
                'status' => 'conflict_error',
                'error_message' => "Conflicting commission rules found for Product #{$app->product_id} and Lender #{$app->lender_id} (Rules: #{$ruleIds}). Please resolve priorities.",
            ];
        }

        if ($exactRules->count() === 1) {
            return [
                'rule' => $exactRules->first(),
                'status' => 'exact_match',
                'error_message' => null,
            ];
        }

        // 2. Check Explicit Product Default Rule
        $defaultRuleQuery = CommissionRule::query()
            ->where('product_id', $app->product_id)
            ->where(function ($q) {
                $q->where('is_default', 1)->orWhereNull('lender_id');
            })
            ->where('status', 1)
            ->where(function ($q) use ($dateStr) {
                $q->whereNull('effective_from')->orWhere('effective_from', '<=', $dateStr);
            })
            ->where(function ($q) use ($dateStr) {
                $q->whereNull('effective_to')->orWhere('effective_to', '>=', $dateStr);
            });

        $defaultRules = $defaultRuleQuery->get();

        if ($defaultRules->count() > 1) {
            $ruleIds = $defaultRules->pluck('id')->implode(', #');
            return [
                'rule' => null,
                'status' => 'conflict_error',
                'error_message' => "Multiple default rules configured for Product #{$app->product_id} (Rules: #{$ruleIds}). Please designate a single default.",
            ];
        }

        if ($defaultRules->count() === 1) {
            return [
                'rule' => $defaultRules->first(),
                'status' => 'product_default',
                'error_message' => null,
            ];
        }

        // No rule found!
        $productName = $app->product?->name ?? "Product #{$app->product_id}";
        $lenderName = $app->lender?->name ?? "Lender #{$app->lender_id}";
        return [
            'rule' => null,
            'status' => 'missing_rule_error',
            'error_message' => "No valid active commission rule found for {$productName} and {$lenderName}. Commission cannot be calculated.",
        ];
    }

    /**
     * Calculate and snapshot DSA Commission for a fully verified loan application
     */
    public function calculateCommission(LoanApplication $app, ?int $userId = null): Commission
    {
        return DB::transaction(function () use ($app, $userId) {
            // 1. Verify Eligibility
            $eligibility = $this->checkDisbursementEligibility($app);
            if (!$eligibility['is_eligible']) {
                throw new Exception("Application is not eligible for commission: " . $eligibility['reason']);
            }

            // 2. Prevent Duplicate Commission
            $existing = Commission::where('application_id', $app->id)
                ->whereIn('status', ['Pending', 'Approved', 'Partially Paid', 'Paid'])
                ->first();

            if ($existing) {
                throw new Exception("Commission has already been calculated (#{$existing->id}) for Application {$app->application_no}.");
            }

            // 3. Find Applicable Rule
            $ruleMatch = $this->findApplicableCommissionRule($app);
            if (!$ruleMatch['rule']) {
                throw new Exception($ruleMatch['error_message']);
            }

            $rule = $ruleMatch['rule'];
            $loanAmount = $eligibility['verified_amount'];

            // 4. Calculate Gross and Splits
            $rate = (float) $rule->commission_value;
            $sharePct = (float) $rule->partner_share_pct;

            if ($rule->commission_type === 'Fixed') {
                $grossCommission = round($rate, 2);
            } else {
                $grossCommission = round($loanAmount * ($rate / 100), 2);
            }

            $partnerCommission = round($grossCommission * ($sharePct / 100), 2);
            $companyCommission = round($grossCommission - $partnerCommission, 2);

            // 5. Determine Active TDS Rate Snapshot
            $activeTds = TdsSetting::getActiveSetting();
            $partner = $app->partner;
            $hasPan = !empty($partner?->pan_number);

            if ($activeTds) {
                $tdsRate = $hasPan ? (float) $activeTds->rate_pan_available : (float) $activeTds->rate_pan_unavailable;
            } else {
                // Production default preserves 5.00%
                $tdsRate = 5.00;
            }

            $tdsAmount = round($partnerCommission * ($tdsRate / 100), 2);
            $netPayable = round($partnerCommission - $tdsAmount, 2);

            $disbursement = $app->disbursements()->where('status', 'Completed')->latest()->first();

            // 6. Create Snapshot Record
            $commission = Commission::create([
                'application_id' => $app->id,
                'disbursement_id' => $disbursement?->id,
                'partner_id' => $app->partner_id,
                'employee_id' => $app->employee_id,
                'rule_id' => $rule->id,
                'lender_id' => $app->lender_id,
                'product_id' => $app->product_id,
                'loan_amount' => $loanAmount,
                'commission_rate' => $rate,
                'calculation_basis' => 'verified_disbursed_amount',
                'gross_commission' => $grossCommission,
                'partner_commission' => $partnerCommission,
                'company_commission' => $companyCommission,
                'tds_rate' => $tdsRate,
                'tds_amount' => $tdsAmount,
                'net_payable' => $netPayable,
                'paid_amount' => 0.00,
                'status' => 'Pending',
                'calculated_by' => $userId ?: Auth::id(),
                'calculated_at' => now(),
            ]);

            ActivityLog::create([
                'user_id' => $userId ?: Auth::id(),
                'action' => 'commission_calculated',
                'description' => "Calculated DSA commission #{$commission->id} (Gross: ₹{$grossCommission}, Partner: ₹{$partnerCommission}, Net: ₹{$netPayable}) for App {$app->application_no}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Commission::class,
                'entity_id' => $commission->id,
            ]);

            return $commission;
        });
    }

    /**
     * Approve Commission and generate pending Payout Instruction
     */
    public function approveCommission(Commission $commission, int $userId): Payout
    {
        return DB::transaction(function () use ($commission, $userId) {
            if ($commission->status === 'Approved' || $commission->status === 'Paid') {
                throw new Exception("Commission #{$commission->id} is already approved or settled.");
            }

            // Maker-Checker: Prevent author from approving their own calculation
            if ($commission->calculated_by && (int) $commission->calculated_by === (int) $userId) {
                throw new Exception("Dual control (Maker-Checker) violation: You cannot approve your own calculated commission submission.");
            }

            $commission->update([
                'status' => 'Approved',
                'approved_at' => now(),
                'approved_by' => $userId,
            ]);

            // Increment partner total earnings
            if ($commission->partner) {
                $commission->partner->increment('total_earnings', $commission->partner_commission);
            }

            // Generate Payout record
            $payoutNo = 'PO-' . date('Ymd') . '-' . str_pad($commission->id, 5, '0', STR_PAD_LEFT);

            // Prevent duplicate payout
            $existingPayout = Payout::where('commission_id', $commission->id)
                ->whereIn('status', ['Pending', 'Approved', 'Paid'])
                ->first();

            if ($existingPayout) {
                return $existingPayout;
            }

            $payout = Payout::create([
                'payout_no' => $payoutNo,
                'commission_id' => $commission->id,
                'partner_id' => $commission->partner_id,
                'amount' => $commission->partner_commission,
                'tds_amount' => $commission->tds_amount,
                'net_amount' => $commission->net_payable,
                'payment_mode' => 'NEFT',
                'reference_no' => null,
                'status' => 'Pending',
                'remarks' => "Commission payout for Application " . ($commission->application?->application_no ?? 'Loan'),
                'approved_by' => $userId,
            ]);

            ActivityLog::create([
                'user_id' => $userId,
                'action' => 'commission_approved',
                'description' => "Approved commission #{$commission->id} and created payout #{$payout->payout_no}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Commission::class,
                'entity_id' => $commission->id,
            ]);

            return $payout;
        });
    }

    /**
     * Process Payout payment and synchronize Commission status
     */
    public function processPayout(Payout $payout, string $referenceNo, string $paymentMode, int $userId, ?float $amountPaid = null): Payout
    {
        return DB::transaction(function () use ($payout, $referenceNo, $paymentMode, $userId, $amountPaid) {
            if ($payout->status === 'Paid') {
                throw new Exception("Payout #{$payout->payout_no} has already been paid.");
            }

            $paymentAmount = $amountPaid ?: (float) $payout->net_amount;

            if ($paymentAmount <= 0) {
                throw new Exception("Payment amount must be greater than zero.");
            }

            if ($paymentAmount > (float) $payout->net_amount) {
                throw new Exception("Payment amount (₹{$paymentAmount}) cannot exceed payout net amount (₹{$payout->net_amount}).");
            }

            $isFullSettlement = ($paymentAmount >= (float) $payout->net_amount);

            $payout->update([
                'status' => 'Paid',
                'payout_date' => now()->toDateString(),
                'reference_no' => $referenceNo,
                'payment_mode' => $paymentMode ?: ($payout->payment_mode ?: 'NEFT'),
                'processed_by' => $userId,
            ]);

            // Synchronize Linked Commission
            $commission = $payout->commission ?: Commission::find($payout->commission_id);
            if (!$commission && preg_match('/PO-\d+-(\d+)/', $payout->payout_no, $matches)) {
                $commission = Commission::find((int) $matches[1]);
            }

            if ($commission) {
                $newPaid = round((float) $commission->paid_amount + $paymentAmount, 2);
                $netPayable = (float) ($commission->net_payable ?: $commission->partner_commission);

                $newStatus = ($newPaid >= $netPayable) ? 'Paid' : 'Partially Paid';

                $commission->update([
                    'paid_amount' => $newPaid,
                    'status' => $newStatus,
                ]);
            }

            ActivityLog::create([
                'user_id' => $userId,
                'action' => 'payout_processed',
                'description' => "Processed payout #{$payout->payout_no} for ₹" . number_format($paymentAmount, 2) . " (Ref: {$referenceNo})",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Payout::class,
                'entity_id' => $payout->id,
            ]);

            return $payout->fresh();
        });
    }

    /**
     * Reject Payout without blindly decrementing earned partner total_earnings
     */
    public function rejectPayout(Payout $payout, string $reason, int $userId): Payout
    {
        return DB::transaction(function () use ($payout, $reason, $userId) {
            if ($payout->status === 'Paid') {
                throw new Exception("Paid payouts cannot be rejected. Use the auditable reversal workflow instead.");
            }

            $payout->update([
                'status' => 'Rejected',
                'rejection_reason' => $reason,
                'remarks' => "Rejected: {$reason}",
                'processed_by' => $userId,
            ]);

            // Note: We do NOT decrement partner->total_earnings because gross commission was legitimately earned.
            // Payout rejection simply marks the payment attempt failed/rejected for review or rescheduling.
            $commission = $payout->commission ?: Commission::find($payout->commission_id);
            if ($commission && $commission->status !== 'Paid') {
                $commission->update([
                    'rejection_reason' => "Payout #{$payout->payout_no} rejected: {$reason}",
                ]);
            }

            ActivityLog::create([
                'user_id' => $userId,
                'action' => 'payout_rejected',
                'description' => "Payout request #{$payout->payout_no} of ₹" . number_format($payout->amount, 2) . " rejected: {$reason}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Payout::class,
                'entity_id' => $payout->id,
            ]);

            return $payout->fresh();
        });
    }

    /**
     * Verify a disbursement tranche
     */
    public function verifyDisbursement(Disbursement $disbursement, int $userId): void
    {
        DB::transaction(function () use ($disbursement, $userId) {
            if ($disbursement->verified_at) {
                return; // Idempotent
            }

            $disbursement->update([
                'status' => 'Completed',
                'verified_at' => now(),
                'verified_by' => $userId,
            ]);

            $app = $disbursement->application;
            if ($app) {
                $this->updateApplicationDisbursementStatus($app);
            }

            ActivityLog::create([
                'user_id' => $userId,
                'action' => 'disbursement_verified',
                'description' => "Verified disbursement tranche #{$disbursement->tranche_no} ({$disbursement->disbursement_no}) for ₹" . number_format($disbursement->disbursed_amount),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Disbursement::class,
                'entity_id' => $disbursement->id,
            ]);
        });
    }

    /**
     * Reverse or adjust a disbursement record
     */
    public function reverseDisbursement(Disbursement $disbursement, string $reason, int $userId): void
    {
        DB::transaction(function () use ($disbursement, $reason, $userId) {
            if ($disbursement->status === 'Reversed') {
                throw new Exception("Disbursement {$disbursement->disbursement_no} is already reversed.");
            }

            $disbursement->update([
                'status' => 'Reversed',
                'reversal_reason' => $reason,
                'reversed_at' => now(),
                'reversed_by' => $userId,
            ]);

            $app = $disbursement->application;
            if ($app) {
                $this->updateApplicationDisbursementStatus($app);

                // Check if commission was generated
                $commission = Commission::where('application_id', $app->id)
                    ->whereIn('status', ['Pending', 'Approved'])
                    ->first();

                if ($commission) {
                    $commission->update([
                        'adjustment_reason' => "Under Review: Disbursement {$disbursement->disbursement_no} was reversed ({$reason})",
                    ]);
                }
            }

            ActivityLog::create([
                'user_id' => $userId,
                'action' => 'disbursement_reversed',
                'description' => "Reversed disbursement {$disbursement->disbursement_no}: {$reason}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Disbursement::class,
                'entity_id' => $disbursement->id,
            ]);
        });
    }
}
