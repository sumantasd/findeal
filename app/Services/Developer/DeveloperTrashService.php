<?php

namespace App\Services\Developer;

use App\Models\ActivityLog;
use App\Models\Commission;
use App\Models\Customer;
use App\Models\CustomerDocument;
use App\Models\Disbursement;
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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DeveloperTrashService
{
    public const CUSTOMER_DELETE_PHRASE = 'DELETE CUSTOMER PERMANENTLY';
    public const PARTNER_DELETE_PHRASE = 'DELETE PARTNER PERMANENTLY';

    public function __construct(protected BackupArchiveService $backupService)
    {
    }

    public function moveCustomerToTrash(Customer $customer, User $developer, ?string $reason = null): void
    {
        if (!$developer->isDeveloper()) {
            throw new RuntimeException('Unauthorized: Developer access required.');
        }

        DB::transaction(function () use ($customer, $developer, $reason) {
            $now = now();
            $user = $customer->user()->withTrashed()->first();

            $customer->update([
                'previous_status' => $customer->status ?? 'active',
                'status' => 'trashed',
                'trashed_by' => $developer->id,
                'trashed_at' => $now,
                'trash_reason' => $reason,
            ]);
            $customer->delete();

            if ($user) {
                $user->update([
                    'previous_status' => $user->status ?? 'active',
                    'status' => 'trashed',
                    'trashed_by' => $developer->id,
                    'trashed_at' => $now,
                    'trash_reason' => $reason,
                ]);
                $user->delete();
            }

            ActivityLog::create([
                'user_id' => $developer->id,
                'action' => 'customer_moved_to_trash',
                'description' => "Developer moved Customer #{$customer->id} to Trash." . ($reason ? " Reason: {$reason}" : ''),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Customer::class,
                'entity_id' => $customer->id,
            ]);
        });
    }

    public function movePartnerToTrash(Partner $partner, User $developer, ?string $reason = null): void
    {
        if (!$developer->isDeveloper()) {
            throw new RuntimeException('Unauthorized: Developer access required.');
        }

        DB::transaction(function () use ($partner, $developer, $reason) {
            $now = now();
            $user = $partner->user()->withTrashed()->first();

            // Preserve original approval/pending/rejected/suspended status without modifying it
            $partner->update([
                'previous_status' => $partner->status ?? 'pending',
                'trashed_by' => $developer->id,
                'trashed_at' => $now,
                'trash_reason' => $reason,
            ]);
            $partner->delete();

            if ($user) {
                $user->update([
                    'previous_status' => $user->status ?? 'active',
                    'status' => 'trashed',
                    'trashed_by' => $developer->id,
                    'trashed_at' => $now,
                    'trash_reason' => $reason,
                ]);
                $user->delete();
            }

            ActivityLog::create([
                'user_id' => $developer->id,
                'action' => 'partner_moved_to_trash',
                'description' => "Developer moved Partner #{$partner->id} ({$partner->partner_code}) to Trash." . ($reason ? " Reason: {$reason}" : ''),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Partner::class,
                'entity_id' => $partner->id,
            ]);
        });
    }

    public function restoreCustomer(int $customerId, User $developer): Customer
    {
        if (!$developer->isDeveloper()) {
            throw new RuntimeException('Unauthorized: Developer access required.');
        }

        return DB::transaction(function () use ($customerId, $developer) {
            $customer = Customer::onlyTrashed()->findOrFail($customerId);
            $user = User::withTrashed()->find($customer->user_id);

            if ($user) {
                $this->assertNoUserIdentifierConflict($user);
                $user->restore();
                $user->update([
                    'status' => $user->previous_status ?: 'active',
                    'trashed_by' => null,
                    'trashed_at' => null,
                    'trash_reason' => null,
                ]);
            }

            $customer->restore();
            $customer->update([
                'status' => $customer->previous_status ?: 'active',
                'trashed_by' => null,
                'trashed_at' => null,
                'trash_reason' => null,
            ]);

            ActivityLog::create([
                'user_id' => $developer->id,
                'action' => 'customer_restored_from_trash',
                'description' => "Developer restored Customer #{$customer->id} from Trash (original ID preserved).",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Customer::class,
                'entity_id' => $customer->id,
            ]);

            return $customer->fresh();
        });
    }

    public function restorePartner(int $partnerId, User $developer): Partner
    {
        if (!$developer->isDeveloper()) {
            throw new RuntimeException('Unauthorized: Developer access required.');
        }

        return DB::transaction(function () use ($partnerId, $developer) {
            $partner = Partner::onlyTrashed()->findOrFail($partnerId);
            $user = User::withTrashed()->find($partner->user_id);

            if ($user) {
                $this->assertNoUserIdentifierConflict($user);
                $user->restore();
                $user->update([
                    'status' => $user->previous_status ?: 'active',
                    'trashed_by' => null,
                    'trashed_at' => null,
                    'trash_reason' => null,
                ]);
            }

            if (!empty($partner->partner_code)) {
                $codeConflict = Partner::withTrashed()
                    ->where('id', '!=', $partner->id)
                    ->where('partner_code', $partner->partner_code)
                    ->exists();
                if ($codeConflict) {
                    throw new RuntimeException("Partner Code {$partner->partner_code} is already assigned to another partner.");
                }
            }

            // Preserve original approval/pending/rejected/suspended state!
            $partner->restore();
            $partner->update([
                'status' => $partner->previous_status ?: $partner->status,
                'trashed_by' => null,
                'trashed_at' => null,
                'trash_reason' => null,
            ]);

            ActivityLog::create([
                'user_id' => $developer->id,
                'action' => 'partner_restored_from_trash',
                'description' => "Developer restored Partner #{$partner->id} ({$partner->partner_code}) from Trash preserving status '{$partner->status}' / '{$partner->franchise_status}'.",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Partner::class,
                'entity_id' => $partner->id,
            ]);

            return $partner->fresh();
        });
    }

    public function getPermanentDeleteSummary(string $type, int $id): array
    {
        if ($type === 'customer') {
            $customer = Customer::onlyTrashed()->with('user')->findOrFail($id);
            $loanIds = LoanApplication::withTrashed()->where('customer_id', $customer->id)->pluck('id')->all();
            $disbursements = Schema::hasTable('disbursements') && !empty($loanIds)
                ? Disbursement::whereIn('loan_application_id', $loanIds)->count()
                : 0;
            $docs = Schema::hasTable('customer_documents')
                ? CustomerDocument::where('customer_id', $customer->id)->pluck('file_path')->filter()->all()
                : [];

            return [
                'type' => 'customer',
                'record' => $customer,
                'user' => User::withTrashed()->find($customer->user_id),
                'loan_applications_count' => count($loanIds),
                'retained_financial_count' => $disbursements,
                'exclusive_files' => $docs,
                'must_retain_history' => (count($loanIds) > 0 || $disbursements > 0),
            ];
        }

        $partner = Partner::onlyTrashed()->with('user')->findOrFail($id);
        $commissions = Schema::hasTable('commissions') ? Commission::where('partner_id', $partner->id)->count() : 0;
        $payouts = Schema::hasTable('payouts') ? Payout::where('partner_id', $partner->id)->count() : 0;
        $agreements = Schema::hasTable('partner_agreement_confirmations') ? PartnerAgreementConfirmation::where('partner_id', $partner->id)->count() : 0;
        $payments = Schema::hasTable('partner_franchise_payments') ? PartnerFranchisePayment::where('partner_id', $partner->id)->where('status', 'successful')->count() : 0;
        $franchiseApps = PartnerFranchiseApplication::withTrashed()->where('partner_id', $partner->id)->count();

        $files = [];
        if (Schema::hasTable('partner_kycs')) {
            $kyc = PartnerKyc::where('partner_id', $partner->id)->first();
            if ($kyc) {
                foreach (['pan_file', 'aadhaar_front', 'aadhaar_back', 'cancelled_cheque', 'gst_certificate'] as $col) {
                    if (!empty($kyc->{$col})) {
                        $files[] = $kyc->{$col};
                    }
                }
            }
        }

        return [
            'type' => 'partner',
            'record' => $partner,
            'user' => User::withTrashed()->find($partner->user_id),
            'franchise_apps_count' => $franchiseApps,
            'retained_financial_count' => $commissions + $payouts + $payments,
            'retained_agreements_count' => $agreements,
            'exclusive_files' => array_values(array_unique($files)),
            'must_retain_history' => ($commissions + $payouts + $payments + $agreements) > 0,
        ];
    }

    public function permanentDeleteCustomer(
        int $customerId,
        User $developer,
        string $password,
        string $phrase,
        int $dbBackupId,
        int $filesBackupId
    ): array {
        $this->guardPermanentDelete($developer, $password, $phrase, self::CUSTOMER_DELETE_PHRASE, $dbBackupId, $filesBackupId, 'customer', $customerId);

        $summary = $this->getPermanentDeleteSummary('customer', $customerId);
        $customer = $summary['record'];
        $user = $summary['user'];

        return DB::transaction(function () use ($customer, $user, $summary, $developer, $dbBackupId, $filesBackupId) {
            $deletedFiles = $this->deleteExclusiveLocalFiles($summary['exclusive_files']);
            CustomerDocument::where('customer_id', $customer->id)->delete();

            if ($summary['must_retain_history']) {
                // Retain loan & financial reconciliation history; anonymize PII on account
                $anonTag = 'ANON-CUST-' . $customer->id;
                $customer->update([
                    'pan_number' => null,
                    'aadhaar_number' => null,
                    'address' => '[REDACTED]',
                    'bank_name' => null,
                    'anonymized_at' => now(),
                ]);
                if ($user) {
                    $user->update([
                        'name' => $anonTag,
                        'email' => null,
                        'phone' => null,
                        'avatar' => null,
                        'anonymized_at' => now(),
                    ]);
                }
                $mode = 'anonymized_with_retained_ledger';
            } else {
                $customer->forceDelete();
                if ($user) {
                    $user->forceDelete();
                }
                $mode = 'permanently_deleted';
            }

            ActivityLog::create([
                'user_id' => $developer->id,
                'action' => 'customer_permanent_delete_completed',
                'description' => "Completed permanent delete ({$mode}) for Customer #{$customer->id} (DB Backup #{$dbBackupId}, Files Backup #{$filesBackupId}, {$deletedFiles} files removed).",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Customer::class,
                'entity_id' => $customer->id,
            ]);

            return ['mode' => $mode, 'deleted_files' => $deletedFiles];
        });
    }

    public function permanentDeletePartner(
        int $partnerId,
        User $developer,
        string $password,
        string $phrase,
        int $dbBackupId,
        int $filesBackupId
    ): array {
        $this->guardPermanentDelete($developer, $password, $phrase, self::PARTNER_DELETE_PHRASE, $dbBackupId, $filesBackupId, 'partner', $partnerId);

        $summary = $this->getPermanentDeleteSummary('partner', $partnerId);
        $partner = $summary['record'];
        $user = $summary['user'];

        return DB::transaction(function () use ($partner, $user, $summary, $developer, $dbBackupId, $filesBackupId) {
            $deletedFiles = $this->deleteExclusiveLocalFiles($summary['exclusive_files']);
            PartnerKyc::where('partner_id', $partner->id)->delete();

            if ($summary['must_retain_history']) {
                $anonTag = 'ANON-PARTNER-' . $partner->id;
                $partner->update([
                    'pan_number' => null,
                    'gst_number' => null,
                    'bank_name' => null,
                    'account_number' => null,
                    'ifsc_code' => null,
                    'company_name' => $anonTag,
                    'anonymized_at' => now(),
                ]);
                if ($user) {
                    $user->update([
                        'name' => $anonTag,
                        'email' => null,
                        'phone' => null,
                        'avatar' => null,
                        'anonymized_at' => now(),
                    ]);
                }
                $mode = 'anonymized_with_retained_ledger';
            } else {
                PartnerFranchiseApplication::withTrashed()->where('partner_id', $partner->id)->forceDelete();
                $partner->forceDelete();
                if ($user) {
                    $user->forceDelete();
                }
                $mode = 'permanently_deleted';
            }

            ActivityLog::create([
                'user_id' => $developer->id,
                'action' => 'partner_permanent_delete_completed',
                'description' => "Completed permanent delete ({$mode}) for Partner #{$partner->id} (DB Backup #{$dbBackupId}, Files Backup #{$filesBackupId}, {$deletedFiles} files removed).",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Partner::class,
                'entity_id' => $partner->id,
            ]);

            return ['mode' => $mode, 'deleted_files' => $deletedFiles];
        });
    }

    protected function guardPermanentDelete(
        User $developer,
        string $password,
        string $phrase,
        string $expectedPhrase,
        int $dbBackupId,
        int $filesBackupId,
        string $type,
        int $targetId
    ): void {
        ActivityLog::create([
            'user_id' => $developer->id,
            'action' => "{$type}_permanent_delete_attempted",
            'description' => "Attempted permanent delete for {$type} #{$targetId}.",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        if (!$developer->isDeveloper()) {
            throw new RuntimeException('Unauthorized: Developer access required.');
        }
        if ($password === '' || !Hash::check($password, $developer->password)) {
            throw new RuntimeException('Password re-authentication failed.');
        }
        if (trim($phrase) !== $expectedPhrase) {
            throw new RuntimeException("Exact confirmation phrase '{$expectedPhrase}' is required.");
        }

        $dbBackup = SystemBackup::find($dbBackupId);
        $filesBackup = SystemBackup::find($filesBackupId);

        if (!$dbBackup || !in_array($dbBackup->backup_type, ['database', 'full'], true) || !$this->backupService->verifyBackupIntegrity($dbBackup)['valid']) {
            throw new RuntimeException('A verified Database backup is required before permanent deletion.');
        }
        if (!$filesBackup || !in_array($filesBackup->backup_type, ['files', 'full'], true) || !$this->backupService->verifyBackupIntegrity($filesBackup)['valid']) {
            throw new RuntimeException('A verified Files backup is required before permanent deletion.');
        }
    }

    protected function assertNoUserIdentifierConflict(User $user): void
    {
        if (!empty($user->phone)) {
            $phoneConflict = User::where('id', '!=', $user->id)
                ->where('phone', $user->phone)
                ->exists();
            if ($phoneConflict) {
                throw new RuntimeException("Cannot restore: mobile number {$user->phone} is already assigned to another active account.");
            }
        }
        if (!empty($user->email)) {
            $emailConflict = User::where('id', '!=', $user->id)
                ->where('email', $user->email)
                ->exists();
            if ($emailConflict) {
                throw new RuntimeException("Cannot restore: email {$user->email} is already assigned to another active account.");
            }
        }
    }

    protected function deleteExclusiveLocalFiles(array $paths): int
    {
        $count = 0;
        foreach ($paths as $path) {
            if (Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
                $count++;
            }
        }
        return $count;
    }
}
