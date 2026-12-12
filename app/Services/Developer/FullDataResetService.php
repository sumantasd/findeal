<?php

namespace App\Services\Developer;

use App\Models\ActivityLog;
use App\Models\Commission;
use App\Models\Customer;
use App\Models\CustomerDocument;
use App\Models\Disbursement;
use App\Models\FullDataResetLog;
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
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class FullDataResetService
{
    public const CONFIRMATION_PHRASE = 'RESET ALL FINDEAL BUSINESS DATA';

    public const CATEGORIES = [
        'customer_data' => [
            'label' => 'Customer Data',
            'description' => 'Customer accounts, profiles, customer KYC records, and customer-uploaded documents (retaining accounts and KYC tied to disbursed loans).',
        ],
        'partner_data' => [
            'label' => 'Partner / DSA Data',
            'description' => 'Partner accounts, profiles, partner KYC, and non-contractual partner records (retaining KYC/ledgers and anonymizing PII for partners with agreements, commissions, payouts, or payments).',
        ],
        'loan_lead_data' => [
            'label' => 'Loan & Lead Data',
            'description' => 'Leads, loan applications, application documents, and status history without disbursements (disbursed loans and their documents are retained for financial reconciliation).',
        ],
        'partner_operations' => [
            'label' => 'Partner Operations',
            'description' => 'Draft and unpaid partner franchise applications without signed agreements or successful payments.',
        ],
        'other_business' => [
            'label' => 'Other Business Data',
            'description' => 'Support tickets, ticket messages, system notifications, and OTP verification logs.',
        ],
    ];

    public const PROTECTED_TABLES = [
        'users (admin / super_admin / employee / developer)',
        'roles & permissions',
        'settings (gateway, branding, contact, SMS/OTP, Razorpay, Leegality)',
        'pages / cms_pages / cms_media (Website CMS)',
        'migrations',
        'system_backups & backup_restore_logs',
        'activity_logs & full_data_reset_logs',
        'disbursements, commissions, payouts, partner_franchise_payments, partner_agreement_confirmations',
    ];

    public function __construct(protected BackupArchiveService $backupService)
    {
    }

    public function getOverview(): array
    {
        $customersTotal = Customer::withTrashed()->count();
        $partnersTotal = Partner::withTrashed()->count();
        $leadsTotal = Lead::withTrashed()->count();
        $loansTotal = LoanApplication::withTrashed()->count();
        $franchiseAppsTotal = PartnerFranchiseApplication::withTrashed()->count();

        $kycTotal = (Schema::hasTable('partner_kycs') ? PartnerKyc::count() : 0)
            + (Schema::hasTable('kyc_records') ? DB::table('kyc_records')->count() : 0);
        $docsTotal = (Schema::hasTable('customer_documents') ? CustomerDocument::count() : 0)
            + (Schema::hasTable('application_documents') ? DB::table('application_documents')->count() : 0);
        $agreementsTotal = Schema::hasTable('partner_agreement_confirmations') ? PartnerAgreementConfirmation::count() : 0;
        $paymentsTotal = Schema::hasTable('partner_franchise_payments') ? PartnerFranchisePayment::count() : 0;
        $commissionsTotal = Schema::hasTable('commissions') ? Commission::count() : 0;
        $disbursementsTotal = Schema::hasTable('disbursements') ? Disbursement::count() : 0;
        $payoutsTotal = Schema::hasTable('payouts') ? Payout::count() : 0;
        $ticketsTotal = Schema::hasTable('support_tickets') ? DB::table('support_tickets')->count() : 0;

        $retainedLoans = LoanApplication::withTrashed()->whereHas('disbursements')->count();
        $retainedPayments = Schema::hasTable('partner_franchise_payments') ? PartnerFranchisePayment::where('status', 'successful')->count() : 0;

        return [
            'customers' => $customersTotal,
            'partners' => $partnersTotal,
            'leads' => $leadsTotal,
            'loan_applications' => $loansTotal,
            'partner_applications' => $franchiseAppsTotal,
            'kyc_records' => $kycTotal,
            'uploaded_documents' => $docsTotal,
            'agreements' => $agreementsTotal,
            'payments' => $paymentsTotal,
            'commissions' => $commissionsTotal,
            'disbursements' => $disbursementsTotal,
            'payouts' => $payoutsTotal,
            'support_tickets' => $ticketsTotal,
            'eligible_summary' => [
                'deletable_loans' => max(0, $loansTotal - $retainedLoans),
                'retained_financial_loans' => $retainedLoans,
                'retained_compliance_records' => $agreementsTotal + $retainedPayments + $commissionsTotal + $disbursementsTotal + $payoutsTotal,
            ],
        ];
    }

    public function preview(array $selectedCategories): array
    {
        $selected = array_values(array_intersect(array_keys(self::CATEGORIES), $selectedCategories));
        if (empty($selected)) {
            throw new RuntimeException('Please select at least one business data category to preview.');
        }

        $tables = [];
        $deletableCounts = [];
        $retainedCounts = [];
        $exclusiveFiles = [];
        $affectedCustomers = 0;
        $affectedPartners = 0;

        $deletableLoanIds = [];
        $deletableAppIds = [];
        $deletablePartnerIds = [];
        $retainedPartnerIds = [];
        $deletableCustomerIds = [];
        $retainedCustomerIds = [];

        if (in_array('other_business', $selected, true)) {
            if (Schema::hasTable('ticket_messages')) {
                $tables[] = 'ticket_messages';
                $deletableCounts['ticket_messages'] = DB::table('ticket_messages')->count();
            }
            if (Schema::hasTable('support_tickets')) {
                $tables[] = 'support_tickets';
                $deletableCounts['support_tickets'] = DB::table('support_tickets')->count();
            }
            if (Schema::hasTable('system_notifications')) {
                $tables[] = 'system_notifications';
                $deletableCounts['system_notifications'] = DB::table('system_notifications')->count();
            }
            if (Schema::hasTable('otp_verifications')) {
                $tables[] = 'otp_verifications';
                $deletableCounts['otp_verifications'] = DB::table('otp_verifications')->count();
            }
        }

        if (in_array('loan_lead_data', $selected, true)) {
            $tables[] = 'leads';
            $deletableCounts['leads'] = Lead::withTrashed()->count();

            $deletableLoanIds = LoanApplication::withTrashed()->whereDoesntHave('disbursements')->pluck('id')->all();
            $retainedLoans = LoanApplication::withTrashed()->whereHas('disbursements')->count();

            $tables[] = 'loan_applications';
            $deletableCounts['loan_applications'] = count($deletableLoanIds);
            $retainedCounts['disbursed_loan_applications'] = $retainedLoans;

            if (Schema::hasTable('application_documents') && !empty($deletableLoanIds)) {
                $appDocFiles = DB::table('application_documents')
                    ->whereIn('application_id', $deletableLoanIds)
                    ->pluck('file_path')
                    ->filter()
                    ->all();
                $deletableCounts['application_documents'] = count($appDocFiles);
                $exclusiveFiles = array_merge($exclusiveFiles, $appDocFiles);
            }

            if (Schema::hasTable('disbursements')) {
                $retainedCounts['disbursements'] = Disbursement::count();
            }
        }

        if (in_array('partner_operations', $selected, true)) {
            $deletableApps = PartnerFranchiseApplication::withTrashed()
                ->whereNull('agreement_confirmation_id')
                ->whereDoesntHave('payments', fn ($q) => $q->where('status', 'successful'))
                ->get();
            $deletableAppIds = $deletableApps->pluck('id')->all();
            $retainedApps = PartnerFranchiseApplication::withTrashed()->count() - count($deletableAppIds);

            $tables[] = 'partner_franchise_applications';
            $deletableCounts['partner_franchise_applications'] = count($deletableAppIds);
            $retainedCounts['partner_franchise_applications_with_legal_or_payment'] = max(0, $retainedApps);

            foreach ($deletableApps as $app) {
                $exclusiveFiles = array_merge($exclusiveFiles, $this->extractFranchiseDocPaths($app));
            }
        }

        if (in_array('partner_data', $selected, true)) {
            $tables[] = 'partners';
            $tables[] = 'partner_kycs';

            $partners = Partner::withTrashed()->get();
            foreach ($partners as $p) {
                if ($this->partnerHasProtectedHistory($p->id)) {
                    $retainedPartnerIds[] = $p->id;
                } else {
                    $deletablePartnerIds[] = $p->id;
                }
            }
            $affectedPartners = $partners->count();
            $deletableCounts['partners'] = count($deletablePartnerIds);
            $retainedCounts['partners_anonymized_for_ledger'] = count($retainedPartnerIds);
            $deletableCounts['partner_kycs'] = (Schema::hasTable('partner_kycs') && !empty($deletablePartnerIds))
                ? PartnerKyc::whereIn('partner_id', $deletablePartnerIds)->count()
                : 0;

            if (Schema::hasTable('commissions')) {
                $retainedCounts['commissions'] = Commission::count();
            }
            if (Schema::hasTable('payouts')) {
                $retainedCounts['payouts'] = Payout::count();
            }
            if (Schema::hasTable('partner_agreement_confirmations')) {
                $retainedCounts['partner_agreement_confirmations'] = PartnerAgreementConfirmation::count();
            }

            if (Schema::hasTable('partner_kycs') && !empty($deletablePartnerIds)) {
                foreach (PartnerKyc::whereIn('partner_id', $deletablePartnerIds)->get() as $kyc) {
                    foreach (['pan_file', 'aadhaar_front', 'aadhaar_back', 'cancelled_cheque', 'gst_certificate'] as $col) {
                        if (!empty($kyc->{$col})) {
                            $exclusiveFiles[] = $kyc->{$col};
                        }
                    }
                }
            }

            if (!empty($deletablePartnerIds)) {
                $partnerDraftApps = PartnerFranchiseApplication::withTrashed()
                    ->whereIn('partner_id', $deletablePartnerIds)
                    ->whereNull('agreement_confirmation_id')
                    ->whereDoesntHave('payments', fn ($q) => $q->where('status', 'successful'))
                    ->get();
                foreach ($partnerDraftApps as $app) {
                    $exclusiveFiles = array_merge($exclusiveFiles, $this->extractFranchiseDocPaths($app));
                }
            }
        }

        if (in_array('customer_data', $selected, true)) {
            $tables[] = 'customers';
            $tables[] = 'customer_documents';

            $customers = Customer::withTrashed()->get();
            $loanDataSelected = in_array('loan_lead_data', $selected, true);

            foreach ($customers as $c) {
                $hasProtectedLoan = $loanDataSelected
                    ? LoanApplication::withTrashed()->where('customer_id', $c->id)->whereHas('disbursements')->exists()
                    : LoanApplication::withTrashed()->where('customer_id', $c->id)->exists();

                if ($hasProtectedLoan) {
                    $retainedCustomerIds[] = $c->id;
                } else {
                    $deletableCustomerIds[] = $c->id;
                }
            }

            $affectedCustomers = $customers->count();
            $deletableCounts['customers'] = count($deletableCustomerIds);
            $retainedCounts['customers_anonymized_for_loan_ledger'] = count($retainedCustomerIds);
            $deletableCounts['customer_documents'] = (Schema::hasTable('customer_documents') && !empty($deletableCustomerIds))
                ? CustomerDocument::whereIn('customer_id', $deletableCustomerIds)->count()
                : 0;

            if (Schema::hasTable('customer_documents') && !empty($deletableCustomerIds)) {
                $exclusiveFiles = array_merge(
                    $exclusiveFiles,
                    CustomerDocument::whereIn('customer_id', $deletableCustomerIds)->pluck('file_path')->filter()->all()
                );
            }
        }

        $exclusiveFiles = array_values(array_unique(array_filter($exclusiveFiles)));

        return [
            'selected_categories' => $selected,
            'tables' => array_values(array_unique($tables)),
            'deletable_counts' => $deletableCounts,
            'retained_counts' => $retainedCounts,
            'affected_customers' => $affectedCustomers,
            'affected_partners' => $affectedPartners,
            'exclusive_files' => $exclusiveFiles,
            'deletable_loan_ids' => $deletableLoanIds,
            'deletable_app_ids' => $deletableAppIds,
            'deletable_partner_ids' => $deletablePartnerIds,
            'retained_partner_ids' => $retainedPartnerIds,
            'deletable_customer_ids' => $deletableCustomerIds,
            'retained_customer_ids' => $retainedCustomerIds,
            'protected_tables' => self::PROTECTED_TABLES,
        ];
    }

    public function execute(
        User $developer,
        array $selectedCategories,
        string $password,
        string $phrase,
        int $dbBackupId,
        int $filesBackupId
    ): FullDataResetLog {
        if (!$developer->isDeveloper()) {
            throw new RuntimeException('Forbidden: Explicit Developer authorization is required.');
        }

        if ($password === '' || !Hash::check($password, $developer->password)) {
            ActivityLog::create([
                'user_id' => $developer->id,
                'action' => 'full_data_reset_auth_failed',
                'description' => 'Failed password re-authentication during Full Website Data Reset.',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
            throw new RuntimeException('Developer password re-authentication failed.');
        }

        if (trim($phrase) !== self::CONFIRMATION_PHRASE) {
            throw new RuntimeException('Exact confirmation phrase "' . self::CONFIRMATION_PHRASE . '" is required.');
        }

        $dbBackup = SystemBackup::find($dbBackupId);
        $filesBackup = SystemBackup::find($filesBackupId);

        if (!$dbBackup || !in_array($dbBackup->backup_type, ['database', 'full'], true)) {
            throw new RuntimeException('A verified fresh Database (or Full) backup is mandatory before Full Data Reset.');
        }
        if (!$filesBackup || !in_array($filesBackup->backup_type, ['files', 'full'], true)) {
            throw new RuntimeException('A verified fresh Files (or Full) backup is mandatory before Full Data Reset.');
        }

        $dbCheck = $this->backupService->verifyBackupIntegrity($dbBackup);
        if (!$dbCheck['valid']) {
            throw new RuntimeException('Database backup verification failed: ' . $dbCheck['reason']);
        }
        $filesCheck = $this->backupService->verifyBackupIntegrity($filesBackup);
        if (!$filesCheck['valid']) {
            throw new RuntimeException('Files backup verification failed: ' . $filesCheck['reason']);
        }

        $preview = $this->preview($selectedCategories);
        $lock = Cache::lock('findeal_full_data_reset', 120);
        if (!$lock->get()) {
            throw new RuntimeException('Another Full Data Reset operation is currently in progress.');
        }

        $resetLog = FullDataResetLog::create([
            'operation_uid' => 'RST-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5)),
            'performed_by' => $developer->id,
            'selected_categories_json' => $preview['selected_categories'],
            'affected_tables_json' => $preview['tables'],
            'db_backup_id' => $dbBackup->id,
            'files_backup_id' => $filesBackup->id,
            'status' => 'started',
            'started_at' => now(),
        ]);

        try {
            $deletedCounts = [];
            $retainedCounts = $preview['retained_counts'];

            // Phase A: Execute all database changes atomically inside DB::transaction()
            // Never delete physical files inside the DB transaction!
            DB::transaction(function () use ($preview, &$deletedCounts) {
                $selected = $preview['selected_categories'];

                if (in_array('other_business', $selected, true)) {
                    if (Schema::hasTable('ticket_messages')) {
                        $deletedCounts['ticket_messages'] = DB::table('ticket_messages')->delete();
                    }
                    if (Schema::hasTable('support_tickets')) {
                        $deletedCounts['support_tickets'] = DB::table('support_tickets')->delete();
                    }
                    if (Schema::hasTable('system_notifications')) {
                        $deletedCounts['system_notifications'] = DB::table('system_notifications')->delete();
                    }
                    if (Schema::hasTable('otp_verifications')) {
                        $deletedCounts['otp_verifications'] = DB::table('otp_verifications')->delete();
                    }
                }

                if (in_array('loan_lead_data', $selected, true)) {
                    $deletedCounts['leads'] = Lead::withTrashed()->forceDelete();
                    $deletableLoanIds = $preview['deletable_loan_ids'];
                    if (!empty($deletableLoanIds)) {
                        if (Schema::hasTable('application_status_history')) {
                            DB::table('application_status_history')->whereIn('application_id', $deletableLoanIds)->delete();
                        }
                        if (Schema::hasTable('application_documents')) {
                            $deletedCounts['application_documents'] = DB::table('application_documents')->whereIn('application_id', $deletableLoanIds)->delete();
                        }
                        $deletedCounts['loan_applications'] = LoanApplication::withTrashed()->whereIn('id', $deletableLoanIds)->forceDelete();
                    } else {
                        $deletedCounts['loan_applications'] = 0;
                    }
                }

                if (in_array('partner_operations', $selected, true)) {
                    $deletableAppIds = $preview['deletable_app_ids'];
                    if (!empty($deletableAppIds)) {
                        PartnerFranchisePayment::whereIn('franchise_application_id', $deletableAppIds)->delete();
                        $deletedCounts['partner_franchise_applications'] = PartnerFranchiseApplication::withTrashed()->whereIn('id', $deletableAppIds)->forceDelete();
                    } else {
                        $deletedCounts['partner_franchise_applications'] = 0;
                    }
                }

                if (in_array('partner_data', $selected, true)) {
                    $deletablePartnerIds = $preview['deletable_partner_ids'];
                    $retainedPartnerIds = $preview['retained_partner_ids'];

                    // Delete partner_kycs strictly for eligible partners (preserve for retained partners)
                    if (Schema::hasTable('partner_kycs')) {
                        $deletedCounts['partner_kycs'] = !empty($deletablePartnerIds)
                            ? PartnerKyc::whereIn('partner_id', $deletablePartnerIds)->delete()
                            : 0;
                    }

                    // Anonymize PII on retained partners & their retained franchise applications
                    foreach ($retainedPartnerIds as $retainedId) {
                        $partner = Partner::withTrashed()->find($retainedId);
                        if (!$partner) {
                            continue;
                        }
                        $user = User::withTrashed()->where('id', $partner->user_id)->where('role', 'partner')->first();
                        $partner->update([
                            'company_name' => 'ANON-PARTNER-' . $partner->id,
                            'pan_number' => null,
                            'gst_number' => null,
                            'bank_name' => null,
                            'account_number' => null,
                            'ifsc_code' => null,
                            'anonymized_at' => now(),
                        ]);
                        if ($user && !$user->isDeveloper()) {
                            $user->update([
                                'name' => 'ANON-PARTNER-' . $partner->id,
                                'email' => null,
                                'phone' => null,
                                'status' => 'anonymized',
                                'anonymized_at' => now(),
                            ]);
                            $user->delete();
                        }

                        foreach (PartnerFranchiseApplication::withTrashed()
                            ->where('partner_id', $partner->id)
                            ->where(function ($q) {
                                $q->whereNotNull('agreement_confirmation_id')
                                  ->orWhereHas('payments', fn ($pq) => $pq->where('status', 'successful'));
                            })->get() as $retApp) {
                            $retApp->update([
                                'pan_number' => null,
                                'aadhaar_number' => null,
                                'email' => null,
                                'residential_address' => '[REDACTED]',
                                'phone' => 'ANON-' . $retApp->id,
                            ]);
                        }
                    }

                    // Force-delete only partners with zero protected history
                    $deletedPartners = 0;
                    if (!empty($deletablePartnerIds)) {
                        foreach (Partner::withTrashed()->whereIn('id', $deletablePartnerIds)->get() as $partner) {
                            $user = User::withTrashed()->where('id', $partner->user_id)->where('role', 'partner')->first();
                            Lead::withTrashed()->where('partner_id', $partner->id)->forceDelete();
                            PartnerFranchiseApplication::withTrashed()
                                ->where('partner_id', $partner->id)
                                ->whereNull('agreement_confirmation_id')
                                ->whereDoesntHave('payments', fn ($q) => $q->where('status', 'successful'))
                                ->forceDelete();
                            $partner->forceDelete();
                            if ($user && !$user->isDeveloper()) {
                                $user->forceDelete();
                            }
                            $deletedPartners++;
                        }
                    }
                    $deletedCounts['partners'] = $deletedPartners;
                }

                if (in_array('customer_data', $selected, true)) {
                    $deletableCustomerIds = $preview['deletable_customer_ids'];
                    $retainedCustomerIds = $preview['retained_customer_ids'];

                    // Delete customer_documents & kyc_records strictly for eligible customers
                    if (Schema::hasTable('customer_documents')) {
                        $deletedCounts['customer_documents'] = !empty($deletableCustomerIds)
                            ? CustomerDocument::whereIn('customer_id', $deletableCustomerIds)->delete()
                            : 0;
                    }
                    if (Schema::hasTable('kyc_records')) {
                        $deletedCounts['kyc_records'] = !empty($deletableCustomerIds)
                            ? DB::table('kyc_records')->whereIn('customer_id', $deletableCustomerIds)->delete()
                            : 0;
                    }

                    // Anonymize PII on retained customers while preserving KYC & loan history
                    foreach ($retainedCustomerIds as $retainedId) {
                        $customer = Customer::withTrashed()->find($retainedId);
                        if (!$customer) {
                            continue;
                        }
                        $user = User::withTrashed()->where('id', $customer->user_id)->where('role', 'customer')->first();
                        $customer->update([
                            'pan_number' => null,
                            'aadhaar_number' => null,
                            'address' => '[REDACTED]',
                            'bank_name' => null,
                            'anonymized_at' => now(),
                        ]);
                        if ($user && !$user->isDeveloper()) {
                            $user->update([
                                'name' => 'ANON-CUST-' . $customer->id,
                                'email' => null,
                                'phone' => null,
                                'status' => 'anonymized',
                                'anonymized_at' => now(),
                            ]);
                            $user->delete();
                        }
                    }

                    // Force-delete only eligible customers without retained loan history
                    $deletedCustomers = 0;
                    if (!empty($deletableCustomerIds)) {
                        foreach (Customer::withTrashed()->whereIn('id', $deletableCustomerIds)->get() as $customer) {
                            $user = User::withTrashed()->where('id', $customer->user_id)->where('role', 'customer')->first();
                            $customer->forceDelete();
                            if ($user && !$user->isDeveloper()) {
                                $user->forceDelete();
                            }
                            $deletedCustomers++;
                        }
                    }
                    $deletedCounts['customers'] = $deletedCustomers;
                }
            });

            // Phase B: Post-commit filesystem cleanup (never runs if DB transaction rolls back)
            $deletedFiles = 0;
            $failedFiles = [];

            foreach ($preview['exclusive_files'] as $path) {
                if ($this->isPathStillReferenced($path)) {
                    continue;
                }
                if (Storage::disk('local')->exists($path)) {
                    try {
                        if (Storage::disk('local')->delete($path)) {
                            $deletedFiles++;
                        } else {
                            $failedFiles[] = $path;
                        }
                    } catch (\Throwable $fe) {
                        $failedFiles[] = $path;
                    }
                }
            }

            if (!empty($failedFiles)) {
                $resetLog->update([
                    'deleted_counts_json' => $deletedCounts,
                    'retained_counts_json' => $retainedCounts,
                    'deleted_files_count' => $deletedFiles,
                    'status' => 'partial',
                    'error_message' => 'Database reset committed, but ' . count($failedFiles) . ' file(s) could not be deleted. Recovery: verify permissions or restore from Files Backup #' . $filesBackup->id . '.',
                    'completed_at' => now(),
                ]);

                ActivityLog::create([
                    'user_id' => $developer->id,
                    'action' => 'full_data_reset_partial',
                    'description' => "Full Website Data Reset {$resetLog->operation_uid} committed DB changes, but " . count($failedFiles) . " file(s) failed deletion (Files Backup #{$filesBackup->id}).",
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'entity_type' => FullDataResetLog::class,
                    'entity_id' => $resetLog->id,
                ]);

                return $resetLog->fresh();
            }

            $resetLog->update([
                'deleted_counts_json' => $deletedCounts,
                'retained_counts_json' => $retainedCounts,
                'deleted_files_count' => $deletedFiles,
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            ActivityLog::create([
                'user_id' => $developer->id,
                'action' => 'full_data_reset_completed',
                'description' => "Completed Full Website Data Reset {$resetLog->operation_uid} (DB Backup #{$dbBackup->id}, Files Backup #{$filesBackup->id}).",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => FullDataResetLog::class,
                'entity_id' => $resetLog->id,
            ]);

            return $resetLog->fresh();
        } catch (\Throwable $e) {
            $resetLog->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'completed_at' => now(),
            ]);

            ActivityLog::create([
                'user_id' => $developer->id,
                'action' => 'full_data_reset_failed',
                'description' => "Full Website Data Reset {$resetLog->operation_uid} failed safely; recovery backups DB #{$dbBackup->id} and Files #{$filesBackup->id} preserved.",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => FullDataResetLog::class,
                'entity_id' => $resetLog->id,
            ]);

            throw $e;
        } finally {
            optional($lock)->release();
        }
    }

    protected function partnerHasProtectedHistory(int $partnerId): bool
    {
        return (Schema::hasTable('commissions') && Commission::where('partner_id', $partnerId)->exists())
            || (Schema::hasTable('payouts') && Payout::where('partner_id', $partnerId)->exists())
            || (Schema::hasTable('partner_agreement_confirmations') && PartnerAgreementConfirmation::where('partner_id', $partnerId)->exists())
            || (Schema::hasTable('partner_franchise_payments') && PartnerFranchisePayment::where('partner_id', $partnerId)->where('status', 'successful')->exists())
            || LoanApplication::withTrashed()->where('partner_id', $partnerId)->whereHas('disbursements')->exists();
    }

    protected function extractFranchiseDocPaths(PartnerFranchiseApplication $app): array
    {
        $paths = [];
        foreach (['pan_doc_path', 'aadhaar_doc_path', 'selfie_doc_path', 'bank_proof_doc_path', 'trade_license_doc_path', 'gst_certificate_doc_path'] as $col) {
            if (!empty($app->{$col})) {
                $paths[] = $app->{$col};
            }
        }
        return $paths;
    }

    protected function isPathStillReferenced(string $path): bool
    {
        if (Schema::hasTable('customer_documents') && CustomerDocument::where('file_path', $path)->exists()) {
            return true;
        }
        if (Schema::hasTable('application_documents') && DB::table('application_documents')->where('file_path', $path)->exists()) {
            return true;
        }
        if (Schema::hasTable('partner_kycs') && PartnerKyc::where(function ($q) use ($path) {
            $q->where('pan_file', $path)
              ->orWhere('aadhaar_front', $path)
              ->orWhere('aadhaar_back', $path)
              ->orWhere('cancelled_cheque', $path)
              ->orWhere('gst_certificate', $path);
        })->exists()) {
            return true;
        }
        if (Schema::hasTable('partner_franchise_applications') && PartnerFranchiseApplication::withTrashed()->where(function ($q) use ($path) {
            $q->where('pan_doc_path', $path)
              ->orWhere('aadhaar_doc_path', $path)
              ->orWhere('selfie_doc_path', $path)
              ->orWhere('bank_proof_doc_path', $path)
              ->orWhere('trade_license_doc_path', $path)
              ->orWhere('gst_certificate_doc_path', $path);
        })->exists()) {
            return true;
        }
        return false;
    }
}
