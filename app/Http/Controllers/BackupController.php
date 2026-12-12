<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BackupRestoreLog;
use App\Models\SystemBackup;
use App\Services\Backup\BackupArchiveService;
use App\Services\Settings\SystemSettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BackupController extends Controller
{
    public function __construct(
        protected BackupArchiveService $archiveService,
        protected SystemSettingsService $settingsService
    ) {
    }

    public function index(Request $request)
    {
        $tab = $request->query('tab', 'overview');
        $backups = SystemBackup::with('creator')->latest('id')->get()->map(function ($b) {
            $check = $this->archiveService->verifyBackupIntegrity($b);
            $b->file_exists_on_disk = file_exists((string) $b->file_path);
            $b->is_readable = $b->file_exists_on_disk && is_readable((string) $b->file_path);
            $b->integrity_ok = $check['valid'];
            $b->integrity_reason = $check['reason'];
            return $b;
        });

        $restoreLogs = BackupRestoreLog::with(['backup', 'preRestoreBackup', 'performer'])
            ->latest('id')
            ->limit(25)
            ->get();

        $stats = [
            'total' => $backups->count(),
            'database' => $backups->where('backup_type', 'database')->count(),
            'files' => $backups->where('backup_type', 'files')->count(),
            'full' => $backups->where('backup_type', 'full')->count(),
            'verified' => $backups->where('integrity_ok', true)->count(),
        ];

        return view('admin.backup.index', compact('tab', 'backups', 'restoreLogs', 'stats'));
    }

    public function create(Request $request)
    {
        $type = $request->input('backup_type', 'database');
        $notes = trim((string) $request->input('notes', ''));

        $backup = match ($type) {
            'files' => $this->archiveService->createFilesBackup((int) Auth::id(), $notes),
            'full' => $this->archiveService->createFullBackup((int) Auth::id(), $notes),
            default => $this->archiveService->createDatabaseBackup((int) Auth::id(), $notes),
        };

        return back()->with('success', "Verified {$backup->backup_type} backup '{$backup->backup_name}' created ({$backup->formatted_size}).");
    }

    public function verify(int $id)
    {
        $backup = SystemBackup::findOrFail($id);
        $result = $this->archiveService->verifyBackupIntegrity($backup);

        return back()->with($result['valid'] ? 'success' : 'error', "Integrity Check ({$backup->backup_name}): {$result['reason']}");
    }

    public function download(int $id)
    {
        $backup = SystemBackup::findOrFail($id);
        $check = $this->archiveService->verifyBackupIntegrity($backup);
        if (!$check['valid']) {
            abort(404, 'Backup file missing or failed integrity check: ' . $check['reason']);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'backup_downloaded',
            'description' => "Downloaded {$backup->backup_type} backup #{$backup->id} ({$backup->backup_name}).",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => SystemBackup::class,
            'entity_id' => $backup->id,
        ]);

        return response()->download($backup->file_path, basename($backup->file_path));
    }

    public function restore(Request $request, int $id)
    {
        $request->validate([
            'confirm_restore' => ['accepted'],
        ], [
            'confirm_restore.accepted' => 'You must explicitly confirm that restoring can overwrite current data.',
        ]);

        $backup = SystemBackup::findOrFail($id);

        try {
            $log = $this->archiveService->restoreBackup($backup, (int) Auth::id());
            return back()->with('success', "Restore completed safely: {$log->summary}");
        } catch (\Throwable $e) {
            return back()->with('error', 'Restore aborted: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, int $id)
    {
        if (empty(config('backup.delete_password_hash'))) {
            return back()->with('error', 'Backup deletion is disabled because BACKUP_DELETE_PASSWORD_HASH is not configured.');
        }

        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $deleted = $this->settingsService->deleteBackup($id, (string) $request->input('password'), (int) Auth::id());

        return back()->with('success', "Backup snapshot '{$deleted->backup_name}' deleted successfully.");
    }
}
