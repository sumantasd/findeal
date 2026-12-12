<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\SystemBackup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BackupDiagnosticsDeletionTest extends TestCase
{
    use RefreshDatabase;

    protected array $createdFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $f) {
            if (is_string($f) && file_exists($f)) {
                @unlink($f);
            }
        }
        parent::tearDown();
    }

    protected function createSnapshotFile(string $filename): string
    {
        $dir = storage_path('app/backups');
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $path = $dir . DIRECTORY_SEPARATOR . $filename;
        file_put_contents($path, json_encode(['test_snapshot' => $filename]));
        $this->createdFiles[] = $path;
        return $path;
    }

    public function test_core_table_stats_removed_and_missing_password_disables_deletion(): void
    {
        Config::set('backup.delete_password_hash', '');

        $admin = User::factory()->create(['role' => 'super_admin', 'status' => 'active']);
        $this->actingAs($admin);

        $path = $this->createSnapshotFile('test_snap_unconfigured.json');
        $backup = SystemBackup::create([
            'backup_name' => 'Snapshot Unconfigured',
            'backup_type' => 'database',
            'file_path'   => $path,
            'file_size_bytes' => filesize($path),
            'status'      => 'completed',
            'is_verified' => true,
            'created_by'  => $admin->id,
        ]);

        $res = $this->get(route('admin.settings.backup-status'));
        $res->assertStatus(200)
            ->assertSee('Generate Backup Snapshot')
            ->assertSee('Backup Deletion Disabled:')
            ->assertDontSee('Core Database Table Statistics')
            ->assertDontSee('Database Status');

        // POST delete rejected when password hash is not configured
        $this->delete(route('admin.settings.backup.delete', $backup->id), ['password' => 'anything'])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertFileExists($path);
        $this->assertDatabaseHas('system_backups', ['id' => $backup->id]);
    }

    public function test_password_protected_backup_deletion_security_and_activity_log(): void
    {
        $secretPass = 'TestBackupDelete#2026';
        Config::set('backup.delete_password_hash', Hash::make($secretPass));

        $admin = User::factory()->create(['role' => 'super_admin', 'status' => 'active']);

        $path1 = $this->createSnapshotFile('test_snap_delete_target.json');
        $path2 = $this->createSnapshotFile('test_snap_keep_intact.json');

        $b1 = SystemBackup::create([
            'backup_name'     => 'Target Snapshot',
            'backup_type'     => 'database',
            'file_path'       => $path1,
            'file_size_bytes' => filesize($path1),
            'status'          => 'completed',
            'is_verified'     => true,
            'created_by'      => $admin->id,
        ]);
        $b2 = SystemBackup::create([
            'backup_name'     => 'Keep Snapshot',
            'backup_type'     => 'database',
            'file_path'       => $path2,
            'file_size_bytes' => filesize($path2),
            'status'          => 'completed',
            'is_verified'     => true,
            'created_by'      => $admin->id,
        ]);

        // Unauthenticated blocked with generic 404 (no redirect to /login or secret admin URL)
        $this->delete(route('admin.settings.backup.delete', $b1->id), ['password' => $secretPass])
            ->assertStatus(404);

        // Unauthorized admin without settings.edit blocked
        $viewPerm = Permission::firstOrCreate(['name' => 'settings.view'], ['display_name' => 'View Settings']);
        $role = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Admin']);
        $role->permissions()->sync([$viewPerm->id]);
        $limitedAdmin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->actingAs($limitedAdmin)
            ->delete(route('admin.settings.backup.delete', $b1->id), ['password' => $secretPass])
            ->assertStatus(403);

        // Authorized super_admin
        $this->actingAs($admin);

        // Download still works
        $this->get(route('admin.settings.backup.download', $b2->id))->assertStatus(200);

        // Empty password rejected
        $this->delete(route('admin.settings.backup.delete', $b1->id), ['password' => ''])
            ->assertSessionHasErrors('password');
        $this->assertFileExists($path1);

        // Wrong password rejected & logged without password
        $this->delete(route('admin.settings.backup.delete', $b1->id), ['password' => 'WrongPass123'])
            ->assertSessionHasErrors('password');
        $this->assertFileExists($path1);
        $this->assertDatabaseHas('activity_logs', [
            'action'    => 'backup_delete_failed',
            'entity_id' => $b1->id,
        ]);

        // Path traversal rejected
        $traversalBackup = SystemBackup::create([
            'backup_name'     => 'Traversal Test',
            'backup_type'     => 'database',
            'file_path'       => storage_path('app/backups/../../.env'),
            'file_size_bytes' => 100,
            'status'          => 'completed',
            'is_verified'     => true,
            'created_by'      => $admin->id,
        ]);
        $this->delete(route('admin.settings.backup.delete', $traversalBackup->id), ['password' => $secretPass])
            ->assertSessionHasErrors('backup');

        // Correct password deletes ONLY b1, keeps b2 untouched, and logs without password
        $this->delete(route('admin.settings.backup.delete', $b1->id), ['password' => $secretPass])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertFileDoesNotExist($path1);
        $this->assertDatabaseMissing('system_backups', ['id' => $b1->id]);

        $this->assertFileExists($path2);
        $this->assertDatabaseHas('system_backups', ['id' => $b2->id]);

        $log = ActivityLog::where('action', 'backup_deleted')->where('entity_id', $b1->id)->first();
        $this->assertNotNull($log);
        $this->assertStringNotContainsString($secretPass, $log->description);
    }
}
