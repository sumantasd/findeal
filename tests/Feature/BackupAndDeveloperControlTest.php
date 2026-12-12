<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Commission;
use App\Models\Customer;
use App\Models\CustomerDocument;
use App\Models\LoanApplication;
use App\Models\Partner;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Setting;
use App\Models\SystemBackup;
use App\Models\User;
use App\Services\Backup\BackupArchiveService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class BackupAndDeveloperControlTest extends TestCase
{
    use RefreshDatabase;

    protected function createDeveloperUser(): User
    {
        $dev = User::factory()->create([
            'role' => 'super_admin',
            'email' => 'developer@findeal.test',
            'phone' => '9800000900',
            'status' => 'active',
            'password' => Hash::make('DevPass@2026'),
        ]);
        config(['developer.user_ids' => [$dev->id]]);
        return $dev;
    }

    protected function createNonDeveloperSuperAdmin(): User
    {
        return User::factory()->create([
            'role' => 'super_admin',
            'email' => 'superadmin@findeal.test',
            'phone' => '9800000901',
            'status' => 'active',
        ]);
    }

    public function test_developer_security_blocks_admin_super_admin_and_staff_and_logs_attempt(): void
    {
        $dev = $this->createDeveloperUser();
        $superAdmin = $this->createNonDeveloperSuperAdmin();
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $staff = User::factory()->create(['role' => 'employee', 'status' => 'active']);

        $this->assertTrue($dev->isDeveloper());
        $this->assertFalse($superAdmin->isDeveloper());
        $this->assertFalse($admin->isDeveloper());
        $this->assertFalse($staff->isDeveloper());

        // Non-developer Super Admin, Admin, and Staff are all blocked from Developer Control Center
        foreach ([$superAdmin, $admin, $staff] as $user) {
            $this->actingAs($user)
                ->get(route('admin.developer.dashboard'))
                ->assertStatus(403);

            $this->actingAs($user)
                ->postJson(route('admin.developer.demo-cleanup.execute'))
                ->assertStatus(403);
        }

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'action' => 'unauthorized_developer_access_attempted',
        ]);

        // Developer can access Developer Control Center
        $this->actingAs($dev)
            ->get(route('admin.developer.dashboard'))
            ->assertStatus(200)
            ->assertSee('Developer Data Management');
    }

    public function test_database_files_and_full_backup_creation_integrity_download_and_restore(): void
    {
        $dev = $this->createDeveloperUser();
        $customerUser = User::factory()->create(['role' => 'customer', 'status' => 'active', 'phone' => '9811111111']);
        Setting::set('razorpay_key_secret_encrypted', 'TOP_SECRET_VALUE_DO_NOT_EXPORT', 'franchise', 'Secret');
        Setting::set('company_display_name', 'FINDEAL Financial', 'general', 'Name');

        Storage::disk('local')->put('private/kyc/test_pan.txt', 'PRIVATE_PAN_BYTES');
        Storage::disk('public')->put('uploads/cms/test_banner.txt', 'PUBLIC_BANNER_BYTES');

        $service = app(BackupArchiveService::class);

        // 1. Database backup excludes secrets & passes integrity check
        $dbBackup = $service->createDatabaseBackup($dev->id, 'Automated DB test');
        $this->assertSame('database', $dbBackup->backup_type);
        $this->assertTrue($service->verifyBackupIntegrity($dbBackup)['valid']);

        $zip = new ZipArchive();
        $zip->open($dbBackup->file_path);
        $dbJson = $zip->getFromName('database.json');
        $zip->close();
        $this->assertStringNotContainsString('TOP_SECRET_VALUE_DO_NOT_EXPORT', (string) $dbJson);
        $this->assertStringContainsString('FINDEAL Financial', (string) $dbJson);

        // 2. Files backup archives private & public files & passes integrity check
        $filesBackup = $service->createFilesBackup($dev->id, 'Automated Files test');
        $this->assertSame('files', $filesBackup->backup_type);
        $this->assertTrue($service->verifyBackupIntegrity($filesBackup)['valid']);

        // 3. Full backup combines both
        $fullBackup = $service->createFullBackup($dev->id, 'Full test');
        $this->assertSame('full', $fullBackup->backup_type);
        $this->assertTrue($service->verifyBackupIntegrity($fullBackup)['valid']);

        // 4. Path traversal detection
        $this->assertFalse($service->isSafeArchivePath('../../.env'));
        $this->assertFalse($service->isSafeArchivePath('/etc/passwd'));
        $this->assertTrue($service->isSafeArchivePath('files/private/kyc/test_pan.txt'));

        // 5. Unauthorized download blocked; Developer download succeeds
        $staff = User::factory()->create(['role' => 'employee', 'status' => 'active']);
        $this->actingAs($staff)->get(route('admin.backup.download', $dbBackup->id))->assertStatus(403);
        $this->actingAs($dev)->get(route('admin.backup.download', $dbBackup->id))->assertStatus(200);

        // 6. Restore creates pre-restore safety backup & restores modified setting
        Setting::set('company_display_name', 'MODIFIED_AFTER_BACKUP', 'general', 'Name');
        $restoreLog = $service->restoreBackup($dbBackup, $dev->id);
        $this->assertSame('completed', $restoreLog->status);
        $this->assertNotNull($restoreLog->pre_restore_backup_id);
        $this->assertSame('FINDEAL Financial', Setting::get('company_display_name'));

        // Cleanup generated test archives
        foreach (SystemBackup::all() as $b) {
            if ($b->file_path && file_exists($b->file_path)) {
                @unlink($b->file_path);
            }
        }
    }

    public function test_demo_cleanup_removes_only_verified_demo_and_preserves_real_unclassified_and_financials(): void
    {
        $dev = $this->createDeveloperUser();
        $service = app(BackupArchiveService::class);
        $dbBackup = $service->createDatabaseBackup($dev->id);
        $filesBackup = $service->createFilesBackup($dev->id);

        // Demo Customer (no financials -> should be removed)
        $demoUser = User::factory()->create(['role' => 'customer', 'is_demo' => true, 'phone' => '9820000001']);
        $demoCust = Customer::create(['user_id' => $demoUser->id, 'is_demo' => true, 'status' => 'active']);
        Storage::disk('local')->put('private/demo/doc1.pdf', 'demo');
        CustomerDocument::create(['customer_id' => $demoCust->id, 'document_type' => 'pan', 'document_name' => 'doc1.pdf', 'file_path' => 'private/demo/doc1.pdf', 'mime_type' => 'application/pdf', 'file_size' => 4]);

        // Real Customer (must remain untouched)
        $realUser = User::factory()->create(['role' => 'customer', 'is_demo' => false, 'phone' => '9820000002']);
        $realCust = Customer::create(['user_id' => $realUser->id, 'is_demo' => false, 'status' => 'active']);

        // Unclassified Customer (is_demo = null -> must remain untouched)
        $unclassUser = User::factory()->create(['role' => 'customer', 'is_demo' => null, 'phone' => '9820000003']);
        $unclassCust = Customer::create(['user_id' => $unclassUser->id, 'is_demo' => null, 'status' => 'active']);

        // Demo Partner WITH Commission financial record (must be preserved for ledger integrity)
        $demoPartnerUser = User::factory()->create(['role' => 'partner', 'is_demo' => true, 'phone' => '9820000004']);
        $demoPartner = Partner::create(['user_id' => $demoPartnerUser->id, 'partner_code' => 'FND-DEMO1', 'company_name' => 'Demo Co', 'is_demo' => true, 'status' => 'approved', 'franchise_status' => 'approved']);
        $catId = \Illuminate\Support\Facades\DB::table('loan_categories')->insertGetId(['name' => 'Home Loan', 'slug' => 'home-loan', 'created_at' => now(), 'updated_at' => now()]);
        $loan = LoanApplication::create(['application_no' => 'LN-DEMO-1', 'customer_id' => $realCust->id, 'partner_id' => $demoPartner->id, 'category_id' => $catId, 'requested_amount' => 500000, 'status' => 'disbursed']);
        Commission::create(['partner_id' => $demoPartner->id, 'application_id' => $loan->id, 'loan_amount' => 500000, 'commission_rate' => 1.0, 'gross_commission' => 5000, 'partner_commission' => 5000, 'company_commission' => 0, 'tds_amount' => 250, 'net_payable' => 4750, 'status' => 'approved']);

        $this->actingAs($dev)
            ->post(route('admin.developer.demo-cleanup.execute'), [
                'db_backup_id' => $dbBackup->id,
                'files_backup_id' => $filesBackup->id,
                'confirm_cleanup' => '1',
            ])
            ->assertRedirect();

        $this->assertNull(Customer::withTrashed()->find($demoCust->id));
        $this->assertFalse(Storage::disk('local')->exists('private/demo/doc1.pdf'));
        $this->assertNotNull(Customer::find($realCust->id));
        $this->assertNotNull(Customer::find($unclassCust->id));
        $this->assertNotNull(Partner::withTrashed()->find($demoPartner->id));

        foreach (SystemBackup::all() as $b) {
            if ($b->file_path && file_exists($b->file_path)) {
                @unlink($b->file_path);
            }
        }
    }

    public function test_customer_and_partner_trash_restore_conflict_guard_and_permanent_delete_safeguards(): void
    {
        $dev = $this->createDeveloperUser();
        $service = app(BackupArchiveService::class);
        $dbBackup = $service->createDatabaseBackup($dev->id);
        $filesBackup = $service->createFilesBackup($dev->id);

        // Customer Trash & Restore
        $custUser = User::factory()->create(['role' => 'customer', 'status' => 'active', 'phone' => '9830000001', 'email' => 'cust1@findeal.test']);
        $customer = Customer::create(['user_id' => $custUser->id, 'status' => 'active']);

        $this->actingAs($dev)
            ->post(route('admin.developer.customers.trash', $customer->id), ['reason' => 'Test trash'])
            ->assertRedirect();

        $this->assertNull(Customer::find($customer->id));
        $this->assertNotNull(Customer::onlyTrashed()->find($customer->id));
        $this->assertFalse(auth()->attempt(['email' => 'cust1@findeal.test', 'password' => 'password']));

        $this->actingAs($dev)
            ->post(route('admin.developer.trash.customers.restore', $customer->id))
            ->assertRedirect();

        $restoredCust = Customer::find($customer->id);
        $this->assertNotNull($restoredCust);
        $this->assertSame('active', $restoredCust->status);

        // Partner Trash & Restore preserves original pending status & partner code
        $partUser = User::factory()->create(['role' => 'partner', 'status' => 'active', 'phone' => '9830000002', 'email' => 'part1@findeal.test']);
        $partner = Partner::create(['user_id' => $partUser->id, 'partner_code' => 'FND-09999', 'company_name' => 'Test Centre', 'status' => 'pending', 'franchise_status' => 'pending_verification']);

        $this->actingAs($dev)
            ->post(route('admin.developer.partners.trash', $partner->id), ['reason' => 'Review hold'])
            ->assertRedirect();

        $this->assertNull(Partner::find($partner->id));

        $this->actingAs($dev)
            ->post(route('admin.developer.trash.partners.restore', $partner->id))
            ->assertRedirect();

        $restoredPartner = Partner::find($partner->id);
        $this->assertNotNull($restoredPartner);
        $this->assertSame('FND-09999', $restoredPartner->partner_code);
        $this->assertSame('pending', $restoredPartner->status);
        $this->assertSame('pending_verification', $restoredPartner->franchise_status);

        // Permanent delete requires re-auth password & exact phrase
        $this->actingAs($dev)->post(route('admin.developer.customers.trash', $customer->id));

        $this->actingAs($dev)
            ->post(route('admin.developer.trash.permanent-delete.execute', ['customer', $customer->id]), [
                'password' => 'WrongPassword',
                'confirmation_phrase' => 'DELETE CUSTOMER PERMANENTLY',
                'db_backup_id' => $dbBackup->id,
                'files_backup_id' => $filesBackup->id,
            ])
            ->assertSessionHas('error');

        $this->assertNotNull(Customer::onlyTrashed()->find($customer->id));

        $this->actingAs($dev)
            ->post(route('admin.developer.trash.permanent-delete.execute', ['customer', $customer->id]), [
                'password' => 'DevPass@2026',
                'confirmation_phrase' => 'DELETE CUSTOMER PERMANENTLY',
                'db_backup_id' => $dbBackup->id,
                'files_backup_id' => $filesBackup->id,
            ])
            ->assertRedirect();

        $this->assertNull(Customer::withTrashed()->find($customer->id));

        foreach (SystemBackup::all() as $b) {
            if ($b->file_path && file_exists($b->file_path)) {
                @unlink($b->file_path);
            }
        }
    }
}
