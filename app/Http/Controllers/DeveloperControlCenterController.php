<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\FullDataResetLog;
use App\Models\Partner;
use App\Models\SystemBackup;
use App\Services\Backup\BackupArchiveService;
use App\Services\Developer\DemoCleanupService;
use App\Services\Developer\DeveloperTrashService;
use App\Services\Developer\FullDataResetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeveloperControlCenterController extends Controller
{
    public function __construct(
        protected BackupArchiveService $backupService,
        protected DemoCleanupService $demoService,
        protected DeveloperTrashService $trashService,
        protected FullDataResetService $fullResetService
    ) {
    }

    public function dashboard()
    {
        $preview = $this->demoService->preview();
        $trashedCustomers = Customer::onlyTrashed()->count();
        $trashedPartners = Partner::onlyTrashed()->count();
        $recentBackups = SystemBackup::latest('id')->limit(5)->get();
        $recentAuditLogs = ActivityLog::with('user')
            ->where(function ($q) {
                $q->where('action', 'like', '%backup%')
                  ->orWhere('action', 'like', '%restore%')
                  ->orWhere('action', 'like', '%trash%')
                  ->orWhere('action', 'like', '%demo%')
                  ->orWhere('action', 'like', '%permanent_delete%')
                  ->orWhere('action', 'like', '%unauthorized_developer%');
            })
            ->latest('id')
            ->limit(15)
            ->get();

        return view('admin.developer.dashboard', compact(
            'preview',
            'trashedCustomers',
            'trashedPartners',
            'recentBackups',
            'recentAuditLogs'
        ));
    }

    public function demoCleanupIndex()
    {
        $preview = $this->demoService->preview((int) Auth::id());
        $dbBackups = SystemBackup::whereIn('backup_type', ['database', 'full'])->where('is_verified', true)->latest('id')->get();
        $filesBackups = SystemBackup::whereIn('backup_type', ['files', 'full'])->where('is_verified', true)->latest('id')->get();

        return view('admin.developer.demo-cleanup', compact('preview', 'dbBackups', 'filesBackups'));
    }

    public function executeDemoCleanup(Request $request)
    {
        $validated = $request->validate([
            'db_backup_id' => ['required', 'integer', 'exists:system_backups,id'],
            'files_backup_id' => ['required', 'integer', 'exists:system_backups,id'],
            'confirm_cleanup' => ['accepted'],
        ]);

        try {
            $result = $this->demoService->execute(
                Auth::user(),
                (int) $validated['db_backup_id'],
                (int) $validated['files_backup_id']
            );

            return back()->with(
                'success',
                "Demo Cleanup completed: removed {$result['removed_customers']} demo customers, {$result['removed_partners']} demo partners, {$result['removed_loans']} loans, {$result['removed_leads']} leads, {$result['deleted_files']} exclusive files."
            );
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function customersIndex(Request $request)
    {
        $query = Customer::with('user')->withCount('applications');
        if ($search = trim((string) $request->input('search', ''))) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        $customers = $query->latest('id')->paginate(20)->withQueryString();

        return view('admin.developer.customers', compact('customers'));
    }

    public function showCustomer(int $id)
    {
        $customer = Customer::withTrashed()->with(['user' => fn ($q) => $q->withTrashed(), 'applications', 'documents'])->findOrFail($id);
        return view('admin.developer.customer-show', compact('customer'));
    }

    public function trashCustomer(Request $request, int $id)
    {
        $request->validate(['reason' => ['nullable', 'string', 'max:500']]);
        $customer = Customer::findOrFail($id);
        $this->trashService->moveCustomerToTrash($customer, Auth::user(), $request->input('reason'));

        return back()->with('success', "Customer #{$customer->id} moved to Developer Trash. Login blocked and original ID preserved.");
    }

    public function partnersIndex(Request $request)
    {
        $query = Partner::with('user')->withCount(['applications', 'leads']);
        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('partner_code', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }
        $partners = $query->latest('id')->paginate(20)->withQueryString();

        return view('admin.developer.partners', compact('partners'));
    }

    public function showPartner(int $id)
    {
        $partner = Partner::withTrashed()->with(['user' => fn ($q) => $q->withTrashed(), 'kyc', 'franchiseApplication'])->findOrFail($id);
        return view('admin.developer.partner-show', compact('partner'));
    }

    public function trashPartner(Request $request, int $id)
    {
        $request->validate(['reason' => ['nullable', 'string', 'max:500']]);
        $partner = Partner::findOrFail($id);
        $this->trashService->movePartnerToTrash($partner, Auth::user(), $request->input('reason'));

        return back()->with('success', "Partner #{$partner->id} moved to Developer Trash. Original Partner Code and status preserved.");
    }

    public function trashIndex(Request $request)
    {
        $tab = $request->query('tab', 'customers');
        $deletedCustomers = Customer::onlyTrashed()
            ->with(['user' => fn ($q) => $q->withTrashed()])
            ->withCount('applications')
            ->latest('trashed_at')
            ->get();

        $deletedPartners = Partner::onlyTrashed()
            ->with(['user' => fn ($q) => $q->withTrashed()])
            ->withCount(['applications', 'leads'])
            ->latest('trashed_at')
            ->get();

        return view('admin.developer.trash', compact('tab', 'deletedCustomers', 'deletedPartners'));
    }

    public function restoreCustomer(int $id)
    {
        try {
            $customer = $this->trashService->restoreCustomer($id, Auth::user());
            return back()->with('success', "Customer #{$customer->id} restored with original ID and relationships.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function restorePartner(int $id)
    {
        try {
            $partner = $this->trashService->restorePartner($id, Auth::user());
            return back()->with('success', "Partner #{$partner->id} ({$partner->partner_code}) restored with original status '{$partner->status}'.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function permanentDeletePreview(string $type, int $id)
    {
        if (!in_array($type, ['customer', 'partner'], true)) {
            abort(404);
        }

        $summary = $this->trashService->getPermanentDeleteSummary($type, $id);
        $dbBackups = SystemBackup::whereIn('backup_type', ['database', 'full'])->where('is_verified', true)->latest('id')->get();
        $filesBackups = SystemBackup::whereIn('backup_type', ['files', 'full'])->where('is_verified', true)->latest('id')->get();
        $expectedPhrase = $type === 'customer'
            ? DeveloperTrashService::CUSTOMER_DELETE_PHRASE
            : DeveloperTrashService::PARTNER_DELETE_PHRASE;

        return view('admin.developer.permanent-delete', compact('summary', 'dbBackups', 'filesBackups', 'expectedPhrase'));
    }

    public function executePermanentDelete(Request $request, string $type, int $id)
    {
        if (!in_array($type, ['customer', 'partner'], true)) {
            abort(404);
        }

        $validated = $request->validate([
            'password' => ['required', 'string'],
            'confirmation_phrase' => ['required', 'string'],
            'db_backup_id' => ['required', 'integer', 'exists:system_backups,id'],
            'files_backup_id' => ['required', 'integer', 'exists:system_backups,id'],
        ]);

        try {
            if ($type === 'customer') {
                $result = $this->trashService->permanentDeleteCustomer(
                    $id,
                    Auth::user(),
                    $validated['password'],
                    $validated['confirmation_phrase'],
                    (int) $validated['db_backup_id'],
                    (int) $validated['files_backup_id']
                );
            } else {
                $result = $this->trashService->permanentDeletePartner(
                    $id,
                    Auth::user(),
                    $validated['password'],
                    $validated['confirmation_phrase'],
                    (int) $validated['db_backup_id'],
                    (int) $validated['files_backup_id']
                );
            }

            return redirect()->route('admin.developer.trash', ['tab' => $type === 'customer' ? 'customers' : 'partners'])
                ->with('success', "Permanent deletion completed ({$result['mode']}). {$result['deleted_files']} exclusive files removed.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function fullResetIndex(Request $request)
    {
        $overview = $this->fullResetService->getOverview();
        $categories = FullDataResetService::CATEGORIES;
        $protectedTables = FullDataResetService::PROTECTED_TABLES;
        $selectedCategories = (array) $request->session()->get('full_reset_selected_categories', []);
        $preview = !empty($selectedCategories) ? $this->fullResetService->preview($selectedCategories) : null;
        $dbBackups = SystemBackup::whereIn('backup_type', ['database', 'full'])->where('is_verified', true)->latest('id')->get();
        $filesBackups = SystemBackup::whereIn('backup_type', ['files', 'full'])->where('is_verified', true)->latest('id')->get();
        $resetLogs = FullDataResetLog::with(['performer', 'dbBackup', 'filesBackup'])->latest('id')->limit(20)->get();
        $expectedPhrase = FullDataResetService::CONFIRMATION_PHRASE;

        return view('admin.developer.full-reset', compact(
            'overview',
            'categories',
            'protectedTables',
            'selectedCategories',
            'preview',
            'dbBackups',
            'filesBackups',
            'resetLogs',
            'expectedPhrase'
        ));
    }

    public function fullResetPreview(Request $request)
    {
        $selected = array_values((array) $request->input('categories', []));
        if (empty($selected)) {
            return back()->with('error', 'Please select at least one business data category to preview.');
        }

        $request->session()->put('full_reset_selected_categories', $selected);

        return redirect()->route('admin.developer.full-reset')
            ->with('success', 'Full Website Data Reset preview generated. Review the affected and retained counts below before proceeding.');
    }

    public function fullResetCreateBackups()
    {
        $dbBackup = $this->backupService->createDatabaseBackup((int) Auth::id(), 'Mandatory pre-reset full DB backup');
        $filesBackup = $this->backupService->createFilesBackup((int) Auth::id(), 'Mandatory pre-reset full Files backup');

        return redirect()->route('admin.developer.full-reset')
            ->with('success', "Created & verified DB Backup #{$dbBackup->id} ({$dbBackup->formatted_size}) and Files Backup #{$filesBackup->id} ({$filesBackup->formatted_size}).");
    }

    public function fullResetExecute(Request $request)
    {
        $validated = $request->validate([
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['string'],
            'db_backup_id' => ['required', 'integer', 'exists:system_backups,id'],
            'files_backup_id' => ['required', 'integer', 'exists:system_backups,id'],
            'password' => ['required', 'string'],
            'confirmation_phrase' => ['required', 'string'],
        ]);

        try {
            $log = $this->fullResetService->execute(
                Auth::user(),
                $validated['categories'],
                $validated['password'],
                $validated['confirmation_phrase'],
                (int) $validated['db_backup_id'],
                (int) $validated['files_backup_id']
            );

            $request->session()->forget('full_reset_selected_categories');

            if ($log->status === 'partial') {
                return redirect()->route('admin.developer.full-reset')
                    ->with('error', "Full Website Data Reset {$log->operation_uid} completed with PARTIAL file cleanup: {$log->error_message}");
            }

            return redirect()->route('admin.developer.full-reset')
                ->with('success', "Full Website Data Reset {$log->operation_uid} completed safely. {$log->deleted_files_count} exclusive files removed; recovery backups DB #{$log->db_backup_id} & Files #{$log->files_backup_id} preserved.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function auditLogs()
    {
        $logs = ActivityLog::with('user')
            ->where(function ($q) {
                $q->where('action', 'like', '%backup%')
                  ->orWhere('action', 'like', '%restore%')
                  ->orWhere('action', 'like', '%trash%')
                  ->orWhere('action', 'like', '%demo%')
                  ->orWhere('action', 'like', '%permanent_delete%')
                  ->orWhere('action', 'like', '%unauthorized_developer%');
            })
            ->latest('id')
            ->paginate(30);

        return view('admin.developer.audit-logs', compact('logs'));
    }
}
