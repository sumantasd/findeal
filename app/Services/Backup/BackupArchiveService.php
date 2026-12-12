<?php

namespace App\Services\Backup;

use App\Models\ActivityLog;
use App\Models\BackupRestoreLog;
use App\Models\SystemBackup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use ZipArchive;

class BackupArchiveService
{
    public const EXCLUDED_TABLES = [
        'sessions',
        'cache',
        'cache_locks',
        'jobs',
        'job_batches',
        'failed_jobs',
        'password_reset_tokens',
        'personal_access_tokens',
    ];

    public const EXCLUDED_SETTING_PATTERNS = [
        'secret',
        'auth_key',
        'auth_token',
        'password',
        'api_key',
    ];

    public function getBackupRoot(): string
    {
        $root = storage_path('app/backups');
        foreach (['database', 'files', 'full'] as $sub) {
            $dir = $root . DIRECTORY_SEPARATOR . $sub;
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
        }
        return $root;
    }

    public function createDatabaseBackup(int $actorId, string $notes = ''): SystemBackup
    {
        $root = $this->getBackupRoot();
        $timestamp = now()->format('Ymd_His_u');
        $filename = "findeal_db_{$timestamp}.zip";
        $finalPath = $root . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . $filename;
        $tmpPath = $finalPath . '.tmp';

        $tables = $this->getDatabaseTables();
        $tableCounts = [];
        $excludedSettings = 0;

        $zip = new ZipArchive();
        if ($zip->open($tmpPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Unable to initialize database backup archive.');
        }

        try {
            $dbPayload = [
                'meta' => [
                    'app' => 'FINDEAL',
                    'backup_type' => 'database',
                    'driver' => DB::getDriverName(),
                    'created_at' => now()->toIso8601String(),
                    'created_by' => $actorId,
                ],
                'tables' => [],
            ];

            foreach ($tables as $table) {
                if (in_array($table, self::EXCLUDED_TABLES, true) || !Schema::hasTable($table)) {
                    continue;
                }

                $rows = [];
                foreach (DB::table($table)->cursor() as $row) {
                    $rowArr = (array) $row;
                    if ($table === 'settings' && $this->isSensitiveSettingKey((string) ($rowArr['key'] ?? ''))) {
                        $excludedSettings++;
                        continue;
                    }
                    $rows[] = $rowArr;
                }

                $dbPayload['tables'][$table] = $rows;
                $tableCounts[$table] = count($rows);
            }

            $jsonContent = json_encode($dbPayload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            if ($jsonContent === false) {
                throw new RuntimeException('Failed to serialize database backup payload.');
            }

            $manifest = [
                'type' => 'database',
                'created_at' => now()->toIso8601String(),
                'table_counts' => $tableCounts,
                'database_json_sha256' => hash('sha256', $jsonContent),
                'excluded_tables' => self::EXCLUDED_TABLES,
                'excluded_sensitive_settings_count' => $excludedSettings,
            ];

            $zip->addFromString('database.json', $jsonContent);
            $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $zip->close();

            if (!$this->verifyZipFile($tmpPath)) {
                throw new RuntimeException('Database backup archive failed integrity check.');
            }

            if (!@rename($tmpPath, $finalPath)) {
                throw new RuntimeException('Failed to finalize database backup archive.');
            }

            $size = (int) filesize($finalPath);
            $checksum = hash_file('sha256', $finalPath);

            $backup = SystemBackup::create([
                'backup_name' => 'FINDEAL Database Backup (' . now()->format('Y-m-d H:i:s') . ')',
                'backup_type' => 'database',
                'file_path' => $finalPath,
                'file_size_bytes' => $size,
                'checksum_sha256' => $checksum,
                'status' => 'completed',
                'is_verified' => true,
                'verification_notes' => 'Verified ZIP & SHA-256 (' . count($tableCounts) . ' tables).',
                'manifest_json' => $manifest,
                'excluded_items_json' => [
                    'tables' => self::EXCLUDED_TABLES,
                    'sensitive_settings_excluded' => $excludedSettings,
                    'env_excluded' => true,
                ],
                'notes' => $notes ?: null,
                'created_by' => $actorId,
            ]);

            $this->logActivity($actorId, 'database_backup_created', "Created verified database backup {$filename}", $backup->id);

            return $backup;
        } catch (\Throwable $e) {
            if (isset($zip) && $zip instanceof ZipArchive) {
                @$zip->close();
            }
            if (file_exists($tmpPath)) {
                @unlink($tmpPath);
            }
            Log::error('Database backup creation failed.', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function createFilesBackup(int $actorId, string $notes = ''): SystemBackup
    {
        $root = $this->getBackupRoot();
        $timestamp = now()->format('Ymd_His_u');
        $filename = "findeal_files_{$timestamp}.zip";
        $finalPath = $root . DIRECTORY_SEPARATOR . 'files' . DIRECTORY_SEPARATOR . $filename;
        $tmpPath = $finalPath . '.tmp';

        $zip = new ZipArchive();
        if ($zip->open($tmpPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Unable to initialize files backup archive.');
        }

        try {
            $fileChecksums = [];
            $sources = [
                'private' => storage_path('app/private'),
                'public' => storage_path('app/public'),
            ];

            foreach ($sources as $prefix => $dirPath) {
                if (!is_dir($dirPath)) {
                    continue;
                }
                $this->addDirectoryToZip($zip, $dirPath, 'files/' . $prefix, $fileChecksums);
            }

            $manifest = [
                'type' => 'files',
                'created_at' => now()->toIso8601String(),
                'file_count' => count($fileChecksums),
                'files_sha256' => $fileChecksums,
                'excluded' => ['.env', 'storage/app/backups', 'storage/logs', 'storage/framework'],
            ];

            $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $zip->close();

            if (!$this->verifyZipFile($tmpPath)) {
                throw new RuntimeException('Files backup archive failed integrity check.');
            }

            if (!@rename($tmpPath, $finalPath)) {
                throw new RuntimeException('Failed to finalize files backup archive.');
            }

            $size = (int) filesize($finalPath);
            $checksum = hash_file('sha256', $finalPath);

            $backup = SystemBackup::create([
                'backup_name' => 'FINDEAL Files Backup (' . now()->format('Y-m-d H:i:s') . ')',
                'backup_type' => 'files',
                'file_path' => $finalPath,
                'file_size_bytes' => $size,
                'checksum_sha256' => $checksum,
                'status' => 'completed',
                'is_verified' => true,
                'verification_notes' => 'Verified ZIP & SHA-256 (' . count($fileChecksums) . ' files archived).',
                'manifest_json' => [
                    'type' => 'files',
                    'created_at' => $manifest['created_at'],
                    'file_count' => count($fileChecksums),
                ],
                'excluded_items_json' => $manifest['excluded'],
                'notes' => $notes ?: null,
                'created_by' => $actorId,
            ]);

            $this->logActivity($actorId, 'files_backup_created', "Created verified files backup {$filename} (" . count($fileChecksums) . ' files)', $backup->id);

            return $backup;
        } catch (\Throwable $e) {
            if (isset($zip) && $zip instanceof ZipArchive) {
                @$zip->close();
            }
            if (file_exists($tmpPath)) {
                @unlink($tmpPath);
            }
            Log::error('Files backup creation failed.', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function createFullBackup(int $actorId, string $notes = ''): SystemBackup
    {
        $dbBackup = $this->createDatabaseBackup($actorId, 'Part of Full Backup');
        $filesBackup = $this->createFilesBackup($actorId, 'Part of Full Backup');

        $root = $this->getBackupRoot();
        $timestamp = now()->format('Ymd_His_u');
        $filename = "findeal_full_{$timestamp}.zip";
        $finalPath = $root . DIRECTORY_SEPARATOR . 'full' . DIRECTORY_SEPARATOR . $filename;
        $tmpPath = $finalPath . '.tmp';

        $zip = new ZipArchive();
        if ($zip->open($tmpPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Unable to initialize full backup archive.');
        }

        try {
            $dbZip = new ZipArchive();
            if ($dbZip->open($dbBackup->file_path) === true) {
                $dbJson = $dbZip->getFromName('database.json');
                if ($dbJson !== false) {
                    $zip->addFromString('database.json', $dbJson);
                }
                $dbZip->close();
            }

            $filesZip = new ZipArchive();
            if ($filesZip->open($filesBackup->file_path) === true) {
                for ($i = 0; $i < $filesZip->numFiles; $i++) {
                    $entry = $filesZip->getNameIndex($i);
                    if ($entry && str_starts_with($entry, 'files/')) {
                        $content = $filesZip->getFromIndex($i);
                        if ($content !== false) {
                            $zip->addFromString($entry, $content);
                        }
                    }
                }
                $filesZip->close();
            }

            $manifest = [
                'type' => 'full',
                'created_at' => now()->toIso8601String(),
                'database_backup_id' => $dbBackup->id,
                'files_backup_id' => $filesBackup->id,
                'table_counts' => $dbBackup->manifest_json['table_counts'] ?? [],
                'file_count' => $filesBackup->manifest_json['file_count'] ?? 0,
            ];

            $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $zip->close();

            if (!$this->verifyZipFile($tmpPath)) {
                throw new RuntimeException('Full backup archive failed integrity check.');
            }

            if (!@rename($tmpPath, $finalPath)) {
                throw new RuntimeException('Failed to finalize full backup archive.');
            }

            $size = (int) filesize($finalPath);
            $checksum = hash_file('sha256', $finalPath);

            $backup = SystemBackup::create([
                'backup_name' => 'FINDEAL Full Backup (' . now()->format('Y-m-d H:i:s') . ')',
                'backup_type' => 'full',
                'file_path' => $finalPath,
                'file_size_bytes' => $size,
                'checksum_sha256' => $checksum,
                'status' => 'completed',
                'is_verified' => true,
                'verification_notes' => 'Verified Full DB + Files ZIP & SHA-256.',
                'manifest_json' => $manifest,
                'excluded_items_json' => ['.env', 'secrets', 'sessions', 'cache', 'logs'],
                'notes' => $notes ?: null,
                'created_by' => $actorId,
            ]);

            $this->logActivity($actorId, 'full_backup_created', "Created verified full backup {$filename}", $backup->id);

            return $backup;
        } catch (\Throwable $e) {
            if (isset($zip) && $zip instanceof ZipArchive) {
                @$zip->close();
            }
            if (file_exists($tmpPath)) {
                @unlink($tmpPath);
            }
            throw $e;
        }
    }

    public function verifyBackupIntegrity(SystemBackup $backup): array
    {
        if (empty($backup->file_path) || !file_exists($backup->file_path) || !is_readable($backup->file_path)) {
            return ['valid' => false, 'reason' => 'Backup file is missing or unreadable on disk.'];
        }

        if ((int) filesize($backup->file_path) <= 0) {
            return ['valid' => false, 'reason' => 'Backup file is empty.'];
        }

        if (!empty($backup->checksum_sha256)) {
            $actual = hash_file('sha256', $backup->file_path);
            if (!hash_equals($backup->checksum_sha256, (string) $actual)) {
                return ['valid' => false, 'reason' => 'Backup SHA-256 checksum mismatch (possible tampering or corruption).'];
            }
        }

        $ext = strtolower(pathinfo($backup->file_path, PATHINFO_EXTENSION));
        if ($ext === 'zip') {
            $zip = new ZipArchive();
            if ($zip->open($backup->file_path, ZipArchive::CHECKCONS) !== true) {
                return ['valid' => false, 'reason' => 'Backup ZIP archive failed consistency check.'];
            }
            $hasManifest = $zip->locateName('manifest.json') !== false;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = (string) $zip->getNameIndex($i);
                if (!$this->isSafeArchivePath($name)) {
                    $zip->close();
                    return ['valid' => false, 'reason' => "Unsafe path detected in archive: {$name}"];
                }
            }
            $zip->close();

            if (!$hasManifest) {
                return ['valid' => false, 'reason' => 'Backup archive is missing manifest.json.'];
            }
        } elseif ($ext === 'json') {
            $decoded = json_decode((string) file_get_contents($backup->file_path), true);
            if (!is_array($decoded) || !isset($decoded['tables'])) {
                return ['valid' => false, 'reason' => 'Legacy JSON backup is malformed.'];
            }
        } else {
            return ['valid' => false, 'reason' => 'Unsupported backup archive format.'];
        }

        return ['valid' => true, 'reason' => 'Verified intact.'];
    }

    public function restoreBackup(SystemBackup $backup, int $actorId): BackupRestoreLog
    {
        $verification = $this->verifyBackupIntegrity($backup);
        if (!$verification['valid']) {
            throw new RuntimeException('Cannot restore unverified backup: ' . $verification['reason']);
        }

        $restoreType = in_array($backup->backup_type, ['database', 'files', 'full'], true)
            ? $backup->backup_type
            : 'database';

        $log = BackupRestoreLog::create([
            'backup_id' => $backup->id,
            'restore_type' => $restoreType,
            'status' => 'started',
            'performed_by' => $actorId,
            'started_at' => now(),
        ]);

        $this->logActivity($actorId, 'restore_started', "Started {$restoreType} restore from backup #{$backup->id} ({$backup->backup_name})", $backup->id);

        try {
            // Mandatory fresh pre-restore backup before any overwrite
            $preBackup = match ($restoreType) {
                'files' => $this->createFilesBackup($actorId, "Pre-restore safety backup before restoring #{$backup->id}"),
                'full' => $this->createFullBackup($actorId, "Pre-restore safety backup before restoring #{$backup->id}"),
                default => $this->createDatabaseBackup($actorId, "Pre-restore safety backup before restoring #{$backup->id}"),
            };

            $preCheck = $this->verifyBackupIntegrity($preBackup);
            if (!$preCheck['valid']) {
                throw new RuntimeException('Pre-restore safety backup failed verification; aborting restore.');
            }

            $log->update(['pre_restore_backup_id' => $preBackup->id]);

            $summaryParts = [];
            $ext = strtolower(pathinfo($backup->file_path, PATHINFO_EXTENSION));

            if ($ext === 'json') {
                $decoded = json_decode((string) file_get_contents($backup->file_path), true);
                $restoredTables = $this->restoreDatabaseTables($decoded['tables'] ?? []);
                $summaryParts[] = "{$restoredTables} tables restored";
            } else {
                $zip = new ZipArchive();
                if ($zip->open($backup->file_path, ZipArchive::CHECKCONS) !== true) {
                    throw new RuntimeException('Failed to open verified backup archive.');
                }

                try {
                    if (in_array($restoreType, ['database', 'full'], true)) {
                        $dbJson = $zip->getFromName('database.json');
                        if ($dbJson === false) {
                            throw new RuntimeException('Archive does not contain database.json.');
                        }
                        $decoded = json_decode($dbJson, true);
                        if (!is_array($decoded) || !isset($decoded['tables'])) {
                            throw new RuntimeException('Corrupted database.json inside archive.');
                        }
                        $restoredTables = $this->restoreDatabaseTables($decoded['tables']);
                        $summaryParts[] = "{$restoredTables} tables restored";
                    }

                    if (in_array($restoreType, ['files', 'full'], true)) {
                        $restoredFiles = $this->restoreFilesFromZip($zip);
                        $summaryParts[] = "{$restoredFiles} files restored";
                    }
                } finally {
                    $zip->close();
                }
            }

            $summary = implode(', ', $summaryParts) . ". Pre-restore backup #{$preBackup->id} saved.";
            $log->update([
                'status' => 'completed',
                'summary' => $summary,
                'completed_at' => now(),
            ]);

            $this->logActivity($actorId, 'restore_completed', "Completed {$restoreType} restore from backup #{$backup->id}: {$summary}", $backup->id);

            return $log->fresh();
        } catch (\Throwable $e) {
            $log->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'completed_at' => now(),
            ]);

            $this->logActivity($actorId, 'restore_failed', "Failed {$restoreType} restore from backup #{$backup->id}: {$e->getMessage()}", $backup->id);

            throw $e;
        }
    }

    public function isSafeArchivePath(string $path): bool
    {
        if ($path === '' || str_contains($path, "\0")) {
            return false;
        }
        $normalized = str_replace('\\', '/', $path);
        if (str_starts_with($normalized, '/') || preg_match('/^[A-Za-z]:/', $normalized)) {
            return false;
        }
        foreach (explode('/', $normalized) as $segment) {
            if ($segment === '..') {
                return false;
            }
        }
        return true;
    }

    protected function restoreDatabaseTables(array $tablesData): int
    {
        $driver = DB::getDriverName();
        $restoredCount = 0;

        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');
        } elseif ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        }

        $priorityOrder = [
            'settings', 'roles', 'permissions', 'users', 'role_user', 'permission_role',
            'departments', 'employees', 'lenders', 'loan_categories', 'loan_products', 'loan_schemes',
            'partners', 'partner_kycs', 'customers', 'customer_documents', 'kyc_records',
            'leads', 'loan_applications', 'application_documents', 'application_status_history',
            'sanctions', 'disbursements', 'commissions', 'payouts',
            'partner_agreement_confirmations', 'partner_franchise_applications', 'partner_franchise_payments',
            'support_tickets', 'ticket_messages', 'pages', 'cms_pages', 'cms_media',
        ];

        $skip = ['migrations', 'system_backups', 'backup_restore_logs', 'full_data_reset_logs', 'activity_logs'];
        $orderedTables = [];
        foreach ($priorityOrder as $t) {
            if (array_key_exists($t, $tablesData) && !in_array($t, self::EXCLUDED_TABLES, true) && !in_array($t, $skip, true) && Schema::hasTable($t)) {
                $orderedTables[] = $t;
            }
        }
        foreach (array_keys($tablesData) as $t) {
            if (!in_array($t, $orderedTables, true) && !in_array($t, self::EXCLUDED_TABLES, true) && !in_array($t, $skip, true) && Schema::hasTable($t)) {
                $orderedTables[] = $t;
            }
        }

        DB::beginTransaction();
        try {
            // Delete child tables first
            foreach (array_reverse($orderedTables) as $table) {
                if (!is_array($tablesData[$table])) {
                    continue;
                }
                DB::table($table)->delete();
            }

            // Insert parent tables first
            foreach ($orderedTables as $table) {
                $rows = $tablesData[$table];
                if (!is_array($rows)) {
                    continue;
                }
                if (!empty($rows)) {
                    $chunks = array_chunk(array_map(static fn ($r) => (array) $r, $rows), 200);
                    foreach ($chunks as $chunk) {
                        DB::table($table)->insert($chunk);
                    }
                }
                $restoredCount++;
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        } finally {
            if ($driver === 'sqlite') {
                @DB::statement('PRAGMA foreign_keys = ON');
            } elseif ($driver === 'mysql') {
                @DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }
        }

        return $restoredCount;
    }

    protected function restoreFilesFromZip(ZipArchive $zip): int
    {
        $restored = 0;
        $targets = [
            'files/private/' => storage_path('app/private'),
            'files/public/' => storage_path('app/public'),
        ];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = (string) $zip->getNameIndex($i);
            if (!$this->isSafeArchivePath($entry) || str_ends_with($entry, '/')) {
                continue;
            }

            foreach ($targets as $prefix => $targetRoot) {
                if (str_starts_with($entry, $prefix)) {
                    $rel = substr($entry, strlen($prefix));
                    if ($rel === '' || !$this->isSafeArchivePath($rel)) {
                        continue;
                    }
                    $destPath = $targetRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
                    $destDir = dirname($destPath);
                    if (!is_dir($destDir)) {
                        @mkdir($destDir, 0755, true);
                    }
                    $content = $zip->getFromIndex($i);
                    if ($content !== false) {
                        file_put_contents($destPath, $content);
                        $restored++;
                    }
                }
            }
        }

        return $restored;
    }

    protected function addDirectoryToZip(ZipArchive $zip, string $dirPath, string $zipPrefix, array &$fileChecksums): void
    {
        $realBase = realpath($dirPath);
        if ($realBase === false) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($realBase, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (!$file->isFile()) {
                continue;
            }
            $fullPath = $file->getRealPath();
            if ($fullPath === false) {
                continue;
            }
            $relative = ltrim(str_replace('\\', '/', substr($fullPath, strlen($realBase))), '/');
            if ($this->shouldExcludeRelativeFile($relative)) {
                continue;
            }

            $archiveName = $zipPrefix . '/' . $relative;
            if ($zip->addFile($fullPath, $archiveName)) {
                $fileChecksums[$archiveName] = hash_file('sha256', $fullPath);
            }
        }
    }

    protected function shouldExcludeRelativeFile(string $relative): bool
    {
        $lower = strtolower($relative);
        foreach (['.env', 'backups/', 'logs/', 'tmp/', '.git/'] as $blocked) {
            if (str_contains($lower, $blocked)) {
                return true;
            }
        }
        return str_ends_with($lower, '.log');
    }

    protected function verifyZipFile(string $path): bool
    {
        if (!file_exists($path) || (int) filesize($path) <= 0) {
            return false;
        }
        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CHECKCONS) !== true) {
            return false;
        }
        $zip->close();
        return true;
    }

    protected function getDatabaseTables(): array
    {
        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            return array_map(
                static fn ($r) => $r->name,
                DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name")
            );
        }

        return Schema::getTableListing();
    }

    protected function isSensitiveSettingKey(string $key): bool
    {
        $lower = strtolower($key);
        foreach (self::EXCLUDED_SETTING_PATTERNS as $pattern) {
            if (str_contains($lower, $pattern)) {
                return true;
            }
        }
        return false;
    }

    protected function logActivity(int $actorId, string $action, string $description, int $backupId): void
    {
        ActivityLog::create([
            'user_id' => $actorId,
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => SystemBackup::class,
            'entity_id' => $backupId,
        ]);
    }
}
