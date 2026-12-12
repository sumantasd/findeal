<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Commission;
use App\Models\Customer;
use App\Models\CustomerDocument;
use App\Models\Disbursement;
use App\Models\FullDataResetLog;
use App\Models\Lead;
use App\Models\LoanApplication;
use App\Models\Page;
use App\Models\Partner;
use App\Models\PartnerAgreementConfirmation;
use App\Models\PartnerFranchiseApplication;
use App\Models\PartnerFranchisePayment;
use App\Models\PartnerKyc;
use App\Models\Setting;
use App\Models\SystemBackup;
use App\Models\User;
use App\Services\Backup\BackupArchiveService;
use App\Services\Developer\FullDataResetService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FullWebsiteDataResetTest extends TestCase
{
    use RefreshDatabase;

    protected function createDeveloperUser(): User
    {
        $dev = User::factory()->create([
            'role' => 'super_admin',
            'email' => 'dev.reset@findeal.test',
            'phone' => '9800000910',
            'status' => 'active',
            'password' => Hash::make('DevReset@2026'),
        ]);
        config(['developer.user_ids' => [$dev->id]]);
        return $dev;
    }

    public function test_developer_only_access_blocks_admin_super_admin_and_staff(): void
    {
        $dev = $this->createDeveloperUser();
        $superAdmin = User::factory()->create(['role' => 'super_admin', 'email' => 'sa@findeal.test', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $staff = User::factory()->create(['role' => 'employee', 'status' => 'active']);

        foreach ([$superAdmin, $admin, $staff] as $actor) {
            $this->actingAs($actor)->get(route('admin.developer.full-reset'))->assertStatus(403);
            $this->actingAs($actor)->post(route('admin.developer.full-reset.execute'))->assertStatus(403);
        }

        $this->actingAs($dev)
            ->get(route('admin.developer.full-reset'))
            ->assertStatus(200)
            ->assertSee('Full Website Business Data Reset');
    }

    public function test_full_data_reset_requires_verified_backups_password_and_exact_phrase_and_blocks_corrupt_backup(): void
    {
        $dev = $this->createDeveloperUser();
        $service = app(BackupArchiveService::class);
        $dbBackup = $service->createDatabaseBackup($dev->id);
        $filesBackup = $service->createFilesBackup($dev->id);

        // Wrong password rejected
        $this->actingAs($dev)
            ->post(route('admin.developer.full-reset.execute'), [
                'categories' => ['other_business'],
                'db_backup_id' => $dbBackup->id,
                'files_backup_id' => $filesBackup->id,
                'password' => 'WrongPassword',
                'confirmation_phrase' => FullDataResetService::CONFIRMATION_PHRASE,
            ])
            ->assertSessionHas('error');

        // Wrong confirmation phrase rejected
        $this->actingAs($dev)
            ->post(route('admin.developer.full-reset.execute'), [
                'categories' => ['other_business'],
                'db_backup_id' => $dbBackup->id,
                'files_backup_id' => $filesBackup->id,
                'password' => 'DevReset@2026',
                'confirmation_phrase' => 'WRONG PHRASE',
            ])
            ->assertSessionHas('error');

        // Corrupt/missing backup blocks reset
        @unlink($dbBackup->file_path);
        $this->actingAs($dev)
            ->post(route('admin.developer.full-reset.execute'), [
                'categories' => ['other_business'],
                'db_backup_id' => $dbBackup->id,
                'files_backup_id' => $filesBackup->id,
                'password' => 'DevReset@2026',
                'confirmation_phrase' => FullDataResetService::CONFIRMATION_PHRASE,
            ])
            ->assertSessionHas('error');

        foreach (SystemBackup::all() as $b) {
            if ($b->file_path && file_exists($b->file_path)) {
                @unlink($b->file_path);
            }
        }
    }

    public function test_full_reset_selective_and_full_execution_preserves_config_cms_admins_and_financial_ledgers(): void
    {
        $dev = $this->createDeveloperUser();
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'admin.keep@findeal.test', 'status' => 'active']);
        Setting::set('company_email', 'info@findeal.in', 'contact', 'Email');
        $cmsPage = Page::create(['title' => 'About FINDEAL', 'slug' => 'about-us', 'is_published' => true]);

        // Shared CMS file must never be deleted
        Storage::disk('public')->put('uploads/cms/logo.png', 'CMS_LOGO');

        $catId = DB::table('loan_categories')->insertGetId(['name' => 'Home Loan', 'slug' => 'home-loan', 'created_at' => now(), 'updated_at' => now()]);

        // 1. Clean Customer (no disbursed loan) -> should be fully deleted along with exclusive doc
        $custUser1 = User::factory()->create(['role' => 'customer', 'phone' => '9840000001']);
        $cust1 = Customer::create(['user_id' => $custUser1->id, 'status' => 'active']);
        Storage::disk('local')->put('private/cust1/pan.pdf', 'CUST1_PAN');
        CustomerDocument::create(['customer_id' => $cust1->id, 'document_type' => 'pan', 'document_name' => 'pan.pdf', 'file_path' => 'private/cust1/pan.pdf', 'mime_type' => 'application/pdf', 'file_size' => 9]);
        LoanApplication::create(['application_no' => 'LN-CLEAN-1', 'customer_id' => $cust1->id, 'category_id' => $catId, 'requested_amount' => 100000, 'status' => 'pending']);

        // 2. Customer + Partner WITH Disbursed Loan & Commission -> financial ledger retained & PII anonymized
        $custUser2 = User::factory()->create(['role' => 'customer', 'phone' => '9840000002', 'email' => 'cust2@findeal.test']);
        $cust2 = Customer::create(['user_id' => $custUser2->id, 'pan_number' => 'ABCDE1234F', 'status' => 'active']);
        $partUser = User::factory()->create(['role' => 'partner', 'phone' => '9840000003']);
        $partner = Partner::create(['user_id' => $partUser->id, 'partner_code' => 'FND-RET-1', 'company_name' => 'Retained Partner', 'status' => 'approved', 'franchise_status' => 'approved']);
        $disbLoan = LoanApplication::create(['application_no' => 'LN-DISB-1', 'customer_id' => $cust2->id, 'partner_id' => $partner->id, 'category_id' => $catId, 'requested_amount' => 500000, 'status' => 'disbursed']);
        Disbursement::create(['application_id' => $disbLoan->id, 'disbursement_no' => 'DISB-1001', 'tranche_no' => 1, 'disbursed_amount' => 500000, 'net_disbursed_amount' => 500000, 'deduction_amount' => 0, 'disbursement_date' => now()->toDateString(), 'status' => 'verified']);
        Commission::create(['partner_id' => $partner->id, 'application_id' => $disbLoan->id, 'loan_amount' => 500000, 'commission_rate' => 1.0, 'gross_commission' => 5000, 'partner_commission' => 5000, 'company_commission' => 0, 'tds_amount' => 250, 'net_payable' => 4750, 'status' => 'approved']);

        // 3. Draft unpaid franchise application & lead -> should be deleted
        Lead::create(['lead_code' => 'LD-TEST-1', 'full_name' => 'Test Lead', 'phone' => '9840000004', 'partner_id' => $partner->id, 'status' => 'new']);
        $draftApp = PartnerFranchiseApplication::create(['application_no' => 'FININD1001', 'full_name' => 'Draft App', 'phone' => '9840000005', 'applicant_category' => 'Fresher', 'application_status' => 'Draft']);

        // Create fresh verified backups
        $this->actingAs($dev)->post(route('admin.developer.full-reset.backups'))->assertRedirect();
        $dbBackup = SystemBackup::where('backup_type', 'database')->latest('id')->firstOrFail();
        $filesBackup = SystemBackup::where('backup_type', 'files')->latest('id')->firstOrFail();

        // Preview all eligible categories
        $allCats = array_keys(FullDataResetService::CATEGORIES);
        $this->actingAs($dev)
            ->post(route('admin.developer.full-reset.preview'), ['categories' => $allCats])
            ->assertRedirect(route('admin.developer.full-reset'));

        // Execute Full Reset
        $this->actingAs($dev)
            ->post(route('admin.developer.full-reset.execute'), [
                'categories' => $allCats,
                'db_backup_id' => $dbBackup->id,
                'files_backup_id' => $filesBackup->id,
                'password' => 'DevReset@2026',
                'confirmation_phrase' => FullDataResetService::CONFIRMATION_PHRASE,
            ])
            ->assertRedirect(route('admin.developer.full-reset'));

        // Clean customer, its doc, clean loan, lead, and draft franchise app deleted
        $this->assertNull(Customer::withTrashed()->find($cust1->id));
        $this->assertFalse(Storage::disk('local')->exists('private/cust1/pan.pdf'));
        $this->assertNull(LoanApplication::withTrashed()->where('application_no', 'LN-CLEAN-1')->first());
        $this->assertSame(0, Lead::withTrashed()->count());
        $this->assertNull(PartnerFranchiseApplication::withTrashed()->find($draftApp->id));

        // Financial ledger & disbursed loan & partner retained + anonymized
        $this->assertNotNull(LoanApplication::withTrashed()->find($disbLoan->id));
        $this->assertSame(1, Disbursement::count());
        $this->assertSame(1, Commission::count());
        $this->assertNotNull($cust2->fresh()->anonymized_at);
        $this->assertNotNull($partner->fresh()->anonymized_at);

        // Developer, Admin, Settings, CMS Page, CMS file, Backups, and Reset Logs preserved
        $this->assertNotNull(User::find($dev->id));
        $this->assertNotNull(User::find($admin->id));
        $this->assertSame('info@findeal.in', Setting::get('company_email'));
        $this->assertNotNull(Page::find($cmsPage->id));
        $this->assertTrue(Storage::disk('public')->exists('uploads/cms/logo.png'));
        $this->assertDatabaseHas('full_data_reset_logs', ['status' => 'completed', 'db_backup_id' => $dbBackup->id]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'full_data_reset_completed']);

        foreach (SystemBackup::all() as $b) {
            if ($b->file_path && file_exists($b->file_path)) {
                @unlink($b->file_path);
            }
        }
    }

    public function test_audit_fixes_preserve_retained_kyc_docs_franchise_agreements_protect_files_on_tx_failure_and_preserve_logs_on_restore(): void
    {
        $dev = $this->createDeveloperUser();
        $catId = DB::table('loan_categories')->insertGetId(['name' => 'Business Loan', 'slug' => 'biz-loan', 'created_at' => now(), 'updated_at' => now()]);

        // Retained Customer (disbursed loan) + KYC document + disbursed application_documents (MUST be preserved)
        $retCustUser = User::factory()->create(['role' => 'customer', 'phone' => '9850000001']);
        $retCust = Customer::create(['user_id' => $retCustUser->id, 'status' => 'active']);
        Storage::disk('local')->put('private/ret_cust/kyc.pdf', 'RET_CUST_KYC');
        $retCustDoc = CustomerDocument::create(['customer_id' => $retCust->id, 'document_type' => 'pan', 'document_name' => 'kyc.pdf', 'file_path' => 'private/ret_cust/kyc.pdf', 'mime_type' => 'application/pdf', 'file_size' => 12]);
        $retLoan = LoanApplication::create(['application_no' => 'LN-RET-DOC', 'customer_id' => $retCust->id, 'category_id' => $catId, 'requested_amount' => 400000, 'status' => 'disbursed']);
        Disbursement::create(['application_id' => $retLoan->id, 'disbursement_no' => 'DISB-2001', 'tranche_no' => 1, 'disbursed_amount' => 400000, 'net_disbursed_amount' => 400000, 'deduction_amount' => 0, 'disbursement_date' => now()->toDateString(), 'status' => 'verified']);
        Storage::disk('local')->put('private/ret_loan/sanction.pdf', 'RET_LOAN_DOC');
        DB::table('application_documents')->insert(['application_id' => $retLoan->id, 'customer_id' => $retCust->id, 'document_type' => 'sanction', 'document_name' => 'sanction.pdf', 'file_path' => 'private/ret_loan/sanction.pdf', 'mime_type' => 'application/pdf', 'file_size' => 12, 'created_at' => now(), 'updated_at' => now()]);

        // Deletable Loan (no disbursement) + application_documents (MUST be deleted post-commit)
        $delCustUser = User::factory()->create(['role' => 'customer', 'phone' => '9850000002']);
        $delCust = Customer::create(['user_id' => $delCustUser->id, 'status' => 'active']);
        $delLoan = LoanApplication::create(['application_no' => 'LN-DEL-DOC', 'customer_id' => $delCust->id, 'category_id' => $catId, 'requested_amount' => 100000, 'status' => 'pending']);
        Storage::disk('local')->put('private/del_loan/temp.pdf', 'DEL_LOAN_DOC');
        DB::table('application_documents')->insert(['application_id' => $delLoan->id, 'customer_id' => $delCust->id, 'document_type' => 'income', 'document_name' => 'temp.pdf', 'file_path' => 'private/del_loan/temp.pdf', 'mime_type' => 'application/pdf', 'file_size' => 12, 'created_at' => now(), 'updated_at' => now()]);

        // Retained Partner with signed agreement & successful payment + PartnerKyc + franchise doc (MUST preserve KYC & agreement/payment, anonymize PII)
        $retPartUser = User::factory()->create(['role' => 'partner', 'phone' => '9850000003']);
        $retPartner = Partner::create(['user_id' => $retPartUser->id, 'partner_code' => 'FND-AGREE-1', 'company_name' => 'Legal Partner', 'status' => 'approved', 'franchise_status' => 'approved']);
        Storage::disk('local')->put('private/ret_part/pan.pdf', 'RET_PART_PAN');
        $retPartnerKyc = PartnerKyc::create(['partner_id' => $retPartner->id, 'pan_file' => 'private/ret_part/pan.pdf', 'verification_status' => 'verified']);
        $agreement = PartnerAgreementConfirmation::create(['partner_id' => $retPartner->id, 'user_id' => $retPartUser->id, 'agreement_code' => 'FININD1001', 'agreement_version' => '3.0', 'verified_phone' => '9850000003', 'confirmed_at' => now()]);
        Storage::disk('local')->put('private/ret_part/franchise_pan.pdf', 'RET_FRAN_PAN');
        $retFranchiseApp = PartnerFranchiseApplication::create([
            'application_no' => 'FININD1001',
            'user_id' => $retPartUser->id,
            'partner_id' => $retPartner->id,
            'applicant_category' => 'Fresher',
            'full_name' => 'Legal Partner',
            'phone' => '9850000003',
            'email' => 'legal.partner@findeal.test',
            'residential_address' => 'Sensitive Street 99',
            'pan_number' => 'ABCDE9999K',
            'aadhaar_number' => '999988887777',
            'pan_doc_path' => 'private/ret_part/franchise_pan.pdf',
            'agreement_confirmation_id' => $agreement->id,
            'agreement_status' => 'Signed',
            'agreement_snapshot' => 'SIGNED_AGREEMENT_SNAPSHOT',
            'payment_status' => 'Successful',
            'application_status' => 'Approved',
        ]);
        PartnerFranchisePayment::create(['franchise_application_id' => $retFranchiseApp->id, 'partner_id' => $retPartner->id, 'user_id' => $retPartUser->id, 'purpose' => 'Franchise Fee', 'receipt_no' => 'RCPT-1', 'razorpay_order_id' => 'ord_1', 'base_amount' => 8449, 'gst_rate' => 18, 'gst_amount' => 1520.82, 'total_amount' => 9969.82, 'currency' => 'INR', 'status' => 'successful']);

        $backupService = app(BackupArchiveService::class);
        $dbBackup = $backupService->createDatabaseBackup($dev->id, 'Pre-reset DB');
        $filesBackup = $backupService->createFilesBackup($dev->id, 'Pre-reset Files');

        // Simulated failure before commit (wrong phrase) leaves physical files untouched
        try {
            app(FullDataResetService::class)->execute($dev, array_keys(FullDataResetService::CATEGORIES), 'DevReset@2026', 'BAD', $dbBackup->id, $filesBackup->id);
        } catch (\Throwable $e) {
        }
        $this->assertTrue(Storage::disk('local')->exists('private/del_loan/temp.pdf'));

        // Execute full reset
        $log = app(FullDataResetService::class)->execute(
            $dev,
            array_keys(FullDataResetService::CATEGORIES),
            'DevReset@2026',
            FullDataResetService::CONFIRMATION_PHRASE,
            $dbBackup->id,
            $filesBackup->id
        );
        $this->assertSame('completed', $log->status);

        // Deletable loan & its doc removed; retained customer/partner KYC & files intact!
        $this->assertFalse(Storage::disk('local')->exists('private/del_loan/temp.pdf'));
        $this->assertNotNull(CustomerDocument::find($retCustDoc->id));
        $this->assertTrue(Storage::disk('local')->exists('private/ret_cust/kyc.pdf'));
        $this->assertTrue(Storage::disk('local')->exists('private/ret_loan/sanction.pdf'));
        $this->assertNotNull(PartnerKyc::find($retPartnerKyc->id));
        $this->assertTrue(Storage::disk('local')->exists('private/ret_part/pan.pdf'));
        $this->assertTrue(Storage::disk('local')->exists('private/ret_part/franchise_pan.pdf'));

        // Retained franchise application PII anonymized while preserving agreement & payment links
        $retFranchiseApp->refresh();
        $this->assertSame('FININD1001', $retFranchiseApp->application_no);
        $this->assertSame($agreement->id, $retFranchiseApp->agreement_confirmation_id);
        $this->assertSame('SIGNED_AGREEMENT_SNAPSHOT', $retFranchiseApp->agreement_snapshot);
        $this->assertNull($retFranchiseApp->pan_number);
        $this->assertNull($retFranchiseApp->aadhaar_number);
        $this->assertNull($retFranchiseApp->email);
        $this->assertSame('[REDACTED]', $retFranchiseApp->residential_address);
        $this->assertStringStartsWith('ANON-', $retFranchiseApp->phone);

        // Restoring older DB backup preserves newer FullDataResetLog & ActivityLog
        $backupService->restoreBackup($dbBackup, $dev->id);
        $this->assertNotNull(FullDataResetLog::find($log->id));
        $this->assertDatabaseHas('activity_logs', ['action' => 'full_data_reset_completed']);

        foreach (SystemBackup::all() as $b) {
            if ($b->file_path && file_exists($b->file_path)) {
                @unlink($b->file_path);
            }
        }
    }
}
