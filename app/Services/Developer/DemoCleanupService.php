<?php

namespace App\Services\Developer;

use App\Models\ActivityLog;
use App\Models\Commission;
use App\Models\Customer;
use App\Models\CustomerDocument;
use App\Models\Disbursement;
use App\Models\Lead;
use App\Models\LoanApplication;
use App\Models\Partner;
use App\Models\PartnerAgreementConfirmation;
use App\Models\PartnerFranchiseApplication;
use App\Models\PartnerFranchisePayment;
use App\Models\PartnerKyc;
use App\Models\Payout;
use App\Models\SystemBackup;
use App\Models\User;
use App\Services\Backup\BackupArchiveService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoCleanupService
{
    public function __construct(protected BackupArchiveService $backupService)
    {
    }

    public function preview(?int $actorId = null): array
    {
        $demoCustomers = Customer::withTrashed()->with('user')->where('is_demo', true)->get();
        $realCustomersCount = Customer::withTrashed()->where('is_demo', false)->count();
        $unclassifiedCustomersCount = Customer::withTrashed()->whereNull('is_demo')->count();

        $demoPartners = Partner::withTrashed()->with('user')->where('is_demo', true)->get();
        $realPartnersCount = Partner::withTrashed()->where('is_demo', false)->count();
        $unclassifiedPartnersCount = Partner::withTrashed()->whereNull('is_demo')->count();

        $demoCustomerIds = $demoCustomers->pluck('id')->all();
        $demoPartnerIds = $demoPartners->pluck('id')->all();

        $demoLeadsCount = Lead::withTrashed()
            ->where(function ($q) use ($demoPartnerIds) {
                $q->where('is_demo', true);
                if (!empty($demoPartnerIds)) {
                    $q->orWhereIn('partner_id', $demoPartnerIds);
                }
            })->count();

        $demoLoansQuery = LoanApplication::withTrashed()
            ->where(function ($q) use ($demoCustomerIds, $demoPartnerIds) {
                $q->where('is_demo', true);
                if (!empty($demoCustomerIds)) {
                    $q->orWhereIn('customer_id', $demoCustomerIds);
                }
                if (!empty($demoPartnerIds)) {
                    $q->orWhereIn('partner_id', $demoPartnerIds);
                }
            });
        $demoLoanIds = (clone $demoLoansQuery)->pluck('id')->all();
        $demoLoansCount = count($demoLoanIds);

        $demoFranchiseApps = PartnerFranchiseApplication::withTrashed()
            ->where(function ($q) use ($demoPartnerIds) {
                $q->where('is_demo', true);
                if (!empty($demoPartnerIds)) {
                    $q->orWhereIn('partner_id', $demoPartnerIds);
                }
            })->get();

        // Financial & legal records that must be retained for accounting/compliance
        $retainedFinancialCount = 0;
        if (Schema::hasTable('disbursements') && !empty($demoLoanIds)) {
            $retainedFinancialCount += Disbursement::whereIn('application_id', $demoLoanIds)->count();
        }
        if (Schema::hasTable('commissions') && !empty($demoPartnerIds)) {
            $retainedFinancialCount += Commission::whereIn('partner_id', $demoPartnerIds)->count();
        }
        if (Schema::hasTable('payouts') && !empty($demoPartnerIds)) {
            $retainedFinancialCount += Payout::whereIn('partner_id', $demoPartnerIds)->count();
        }
        if (Schema::hasTable('partner_franchise_payments') && $demoFranchiseApps->isNotEmpty()) {
            $retainedFinancialCount += PartnerFranchisePayment::whereIn('franchise_application_id', $demoFranchiseApps->pluck('id'))->count();
        }
        if (Schema::hasTable('partner_agreement_confirmations') && !empty($demoPartnerIds)) {
            $retainedFinancialCount += PartnerAgreementConfirmation::whereIn('partner_id', $demoPartnerIds)->count();
        }

        $exclusiveFiles = $this->collectExclusiveDemoFiles($demoCustomerIds, $demoPartnerIds, $demoFranchiseApps->pluck('id')->all());

        if ($actorId) {
            ActivityLog::create([
                'user_id' => $actorId,
                'action' => 'demo_cleanup_preview_generated',
                'description' => "Generated Demo Cleanup preview: {$demoCustomers->count()} demo customers, {$demoPartners->count()} demo partners.",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }

        return [
            'demo_customers' => $demoCustomers,
            'demo_partners' => $demoPartners,
            'counts' => [
                'demo_customers' => $demoCustomers->count(),
                'real_customers' => $realCustomersCount,
                'unclassified_customers' => $unclassifiedCustomersCount,
                'demo_partners' => $demoPartners->count(),
                'real_partners' => $realPartnersCount,
                'unclassified_partners' => $unclassifiedPartnersCount,
                'demo_leads' => $demoLeadsCount,
                'demo_loans' => $demoLoansCount,
                'demo_franchise_apps' => $demoFranchiseApps->count(),
                'exclusive_files' => count($exclusiveFiles),
                'retained_financial_records' => $retainedFinancialCount,
            ],
            'exclusive_files' => $exclusiveFiles,
        ];
    }

    public function execute(User $developer, int $dbBackupId, int $filesBackupId): array
    {
        if (!$developer->isDeveloper()) {
            throw new RuntimeException('Only an authorized Developer can execute Demo Data Cleanup.');
        }

        $dbBackup = SystemBackup::find($dbBackupId);
        $filesBackup = SystemBackup::find($filesBackupId);

        if (!$dbBackup || !in_array($dbBackup->backup_type, ['database', 'full'], true)) {
            throw new RuntimeException('A verified Database (or Full) backup is required before Demo Cleanup.');
        }
        if (!$filesBackup || !in_array($filesBackup->backup_type, ['files', 'full'], true)) {
            throw new RuntimeException('A verified Files (or Full) backup is required before Demo Cleanup.');
        }

        $dbCheck = $this->backupService->verifyBackupIntegrity($dbBackup);
        if (!$dbCheck['valid']) {
            throw new RuntimeException('Database backup verification failed: ' . $dbCheck['reason']);
        }
        $filesCheck = $this->backupService->verifyBackupIntegrity($filesBackup);
        if (!$filesCheck['valid']) {
            throw new RuntimeException('Files backup verification failed: ' . $filesCheck['reason']);
        }

        $preview = $this->preview();
        $removedCustomers = 0;
        $removedPartners = 0;
        $removedLoans = 0;
        $removedLeads = 0;
        $retainedSkipped = 0;
        $deletedFiles = 0;

        DB::transaction(function () use (
            $preview,
            &$removedCustomers,
            &$removedPartners,
            &$removedLoans,
            &$removedLeads,
            &$retainedSkipped,
            &$deletedFiles
        ) {
            foreach ($preview['demo_customers'] as $customer) {
                $hasFinancial = LoanApplication::withTrashed()
                    ->where('customer_id', $customer->id)
                    ->whereHas('disbursements')
                    ->exists();

                if ($hasFinancial) {
                    $retainedSkipped++;
                    continue;
                }

                $loanIds = LoanApplication::withTrashed()->where('customer_id', $customer->id)->pluck('id');
                if ($loanIds->isNotEmpty()) {
                    LoanApplication::withTrashed()->whereIn('id', $loanIds)->forceDelete();
                    $removedLoans += $loanIds->count();
                }

                CustomerDocument::where('customer_id', $customer->id)->delete();
                $user = $customer->user()->withTrashed()->first();
                $customer->forceDelete();
                if ($user && $user->is_demo === true) {
                    $user->forceDelete();
                }
                $removedCustomers++;
            }

            foreach ($preview['demo_partners'] as $partner) {
                $hasFinancial = Commission::where('partner_id', $partner->id)->exists()
                    || Payout::where('partner_id', $partner->id)->exists()
                    || PartnerAgreementConfirmation::where('partner_id', $partner->id)->exists()
                    || PartnerFranchisePayment::where('partner_id', $partner->id)->where('status', 'successful')->exists();

                if ($hasFinancial) {
                    $retainedSkipped++;
                    continue;
                }

                $removedLeads += Lead::withTrashed()->where('partner_id', $partner->id)->forceDelete();
                PartnerFranchiseApplication::withTrashed()->where('partner_id', $partner->id)->forceDelete();
                PartnerKyc::where('partner_id', $partner->id)->delete();

                $user = $partner->user()->withTrashed()->first();
                $partner->forceDelete();
                if ($user && $user->is_demo === true) {
                    $user->forceDelete();
                }
                $removedPartners++;
            }

            // Standalone demo leads/applications without partner/customer
            $removedLeads += Lead::withTrashed()->where('is_demo', true)->whereNull('partner_id')->forceDelete();
            $removedLoans += LoanApplication::withTrashed()
                ->where('is_demo', true)
                ->whereNull('customer_id')
                ->whereDoesntHave('disbursements')
                ->forceDelete();

            foreach ($preview['exclusive_files'] as $path) {
                if (Storage::disk('local')->exists($path)) {
                    Storage::disk('local')->delete($path);
                    $deletedFiles++;
                } elseif (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                    $deletedFiles++;
                }
            }
        });

        ActivityLog::create([
            'user_id' => $developer->id,
            'action' => 'demo_cleanup_executed',
            'description' => "Executed Demo Cleanup (DB Backup #{$dbBackup->id}, Files Backup #{$filesBackup->id}): removed {$removedCustomers} demo customers, {$removedPartners} demo partners, {$removedLoans} loans, {$removedLeads} leads, {$deletedFiles} exclusive files. Retained {$retainedSkipped} with financial/legal records.",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return [
            'removed_customers' => $removedCustomers,
            'removed_partners' => $removedPartners,
            'removed_loans' => $removedLoans,
            'removed_leads' => $removedLeads,
            'deleted_files' => $deletedFiles,
            'retained_skipped' => $retainedSkipped,
        ];
    }

    protected function collectExclusiveDemoFiles(array $demoCustomerIds, array $demoPartnerIds, array $demoFranchiseAppIds): array
    {
        $candidatePaths = [];

        if (!empty($demoCustomerIds) && Schema::hasTable('customer_documents')) {
            $candidatePaths = array_merge(
                $candidatePaths,
                CustomerDocument::whereIn('customer_id', $demoCustomerIds)->pluck('file_path')->filter()->all()
            );
        }

        if (!empty($demoPartnerIds) && Schema::hasTable('partner_kycs')) {
            $kycs = PartnerKyc::whereIn('partner_id', $demoPartnerIds)->get();
            foreach ($kycs as $kyc) {
                foreach (['pan_file', 'aadhaar_front', 'aadhaar_back', 'cancelled_cheque', 'gst_certificate'] as $col) {
                    if (!empty($kyc->{$col})) {
                        $candidatePaths[] = $kyc->{$col};
                    }
                }
            }
        }

        if (!empty($demoFranchiseAppIds)) {
            $apps = PartnerFranchiseApplication::withTrashed()->whereIn('id', $demoFranchiseAppIds)->get();
            foreach ($apps as $app) {
                foreach (['pan_doc_path', 'aadhaar_doc_path', 'selfie_doc_path', 'bank_proof_doc_path', 'trade_license_doc_path', 'gst_certificate_doc_path'] as $col) {
                    if (!empty($app->{$col})) {
                        $candidatePaths[] = $app->{$col};
                    }
                }
            }
        }

        $candidatePaths = array_values(array_unique(array_filter($candidatePaths)));
        if (empty($candidatePaths)) {
            return [];
        }

        // Exclude any path referenced by a non-demo record
        $sharedWithReal = [];
        if (Schema::hasTable('customer_documents')) {
            $sharedWithReal = array_merge(
                $sharedWithReal,
                CustomerDocument::whereNotIn('customer_id', $demoCustomerIds ?: [0])
                    ->whereIn('file_path', $candidatePaths)
                    ->pluck('file_path')
                    ->all()
            );
        }

        return array_values(array_diff($candidatePaths, $sharedWithReal));
    }
}
