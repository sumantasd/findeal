<?php

namespace Tests\Feature;

use App\Mail\FranchiseAgreementMail;
use App\Mail\FranchiseSubmissionConfirmationMail;
use App\Models\Partner;
use App\Models\PartnerFranchiseApplication;
use App\Models\PartnerFranchisePayment;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\Franchise\FranchiseConfigurationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PartnerFranchisePortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Mail::fake();

        Setting::set('razorpay_key_id', 'rzp_test_findeal123', 'franchise');
        Setting::set('razorpay_key_secret_encrypted', Crypt::encryptString('rzp_secret_findeal123'), 'franchise');
        Setting::set('razorpay_webhook_secret_encrypted', Crypt::encryptString('whsec_findeal123'), 'franchise');

        config(['otp.msg91.enabled' => false, 'otp.test_mode.enabled' => true, 'otp.test_mode.code' => '862486']);
    }

    protected function createAdminUser(): User
    {
        return User::factory()->create([
            'role'   => 'super_admin',
            'status' => 'active',
        ]);
    }

    protected function validStep1Payload(string $mobile = '9876501234'): array
    {
        return [
            'full_name'           => 'Ramesh Kumar',
            'father_name'         => 'Suresh Kumar',
            'dob'                 => '1992-05-14',
            'gender'              => 'Male',
            'phone'               => $mobile,
            'alternate_phone'     => '9876509999',
            'email'               => 'ramesh.franchise.' . $mobile . '@example.com',
            'residential_address' => '12 Station Road, Ward 4',
            'state'               => 'West Bengal',
            'district'            => 'Darjeeling',
            'block'               => 'Matigara',
            'gram_panchayat'      => 'Patharghata',
            'village_town'        => 'Siliguri',
            'pincode'             => '734001',
            'business_name'       => 'Ramesh Digital Seva Kendra',
            'business_address'    => 'Shop 3, Spencer Plaza, Burdwan Road, Siliguri',
            'pan_number'          => 'ABCDE1234F',
            'aadhaar_number'      => '987654321098',
        ];
    }

    protected function advanceThroughOtp(string $category = 'CSC Centre Owner', string $mobile = '9876501234'): PartnerFranchiseApplication
    {
        $this->post(route('partner.franchise.details.save'), $this->validStep1Payload($mobile))
            ->assertRedirect(route('register.partner', ['step' => 2]));

        $this->post(route('partner.franchise.category.save'), ['applicant_category' => $category])
            ->assertRedirect(route('register.partner', ['step' => 3]));

        $this->postJson(route('partner.franchise.registration-otp.send'))
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->post(route('partner.franchise.registration-otp.verify'), ['otp_code' => '862486'])
            ->assertRedirect(route('register.partner', ['step' => 4]));

        return PartnerFranchiseApplication::where('phone', $mobile)->firstOrFail();
    }

    public function test_landing_and_existing_register_partner_render_unified_franchise_workflow(): void
    {
        $this->get(route('partner.franchise.landing'))
            ->assertStatus(200)
            ->assertSee('Become an Authorized FINDEAL Franchise Partner')
            ->assertSee('Franchise Fee: ₹8,449 + Applicable GST')
            ->assertSee(route('login'));

        $this->get(route('register.partner'))
            ->assertStatus(200)
            ->assertSee('Partner Franchise Application')
            ->assertSee('Step 1: Applicant &amp; Business Information', false);
    }

    public function test_step1_step2_categories_step3_registration_otp_and_duplicate_mobile(): void
    {
        $categories = [
            'CSC Centre Owner',
            'Cyber Cafe Owner',
            'Online Service Centre Owner',
            'Existing Business Owner',
            'Fresher',
            'Other',
        ];

        foreach ($categories as $idx => $category) {
            $mobile = '987651110' . $idx;
            $app = $this->advanceThroughOtp($category, $mobile);
            $this->assertSame($category, $app->applicant_category);
            $this->assertNotNull($app->registration_otp_verified_at);
            $this->flushSession();
        }

        User::factory()->create(['phone' => '9988776655']);
        $this->post(route('partner.franchise.details.save'), $this->validStep1Payload('9988776655'))
            ->assertSessionHasErrors('phone');
    }

    public function test_kyc_upload_preview_replace_delete_and_security(): void
    {
        $app = $this->advanceThroughOtp('CSC Centre Owner', '9876501234');

        // Direct URL access to step 6 must clamp back to current_step (4)
        $this->get(route('register.partner', ['step' => 6]))
            ->assertStatus(200)
            ->assertSee('step: 4');

        $this->post(route('partner.franchise.kyc.upload'), [
            'pan_doc' => UploadedFile::fake()->image('pan.jpg'),
        ])->assertSessionHasErrors(['aadhaar_doc', 'selfie_doc', 'bank_proof_doc']);

        $this->post(route('partner.franchise.kyc.upload'), [
            'pan_doc'             => UploadedFile::fake()->image('pan.jpg'),
            'aadhaar_doc'         => UploadedFile::fake()->create('aadhaar.pdf', 120, 'application/pdf'),
            'selfie_doc'          => UploadedFile::fake()->image('selfie.png'),
            'bank_proof_doc'      => UploadedFile::fake()->image('cheque.jpg'),
            'gst_certificate_doc' => UploadedFile::fake()->create('gst.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('register.partner', ['step' => 5]));

        $app->refresh();
        $this->assertTrue($app->hasAllMandatoryKycDocs());
        $this->assertNotNull($app->gst_certificate_doc_path);
        $this->assertSame('XXXX-XXXX-1098', $app->masked_aadhaar);

        $this->get(route('partner.franchise.kyc.preview', 'pan_doc'))->assertStatus(200);

        $this->delete(route('partner.franchise.kyc.delete', 'selfie_doc'))->assertRedirect();
        $app->refresh();
        $this->assertNull($app->selfie_doc_path);
        $this->get(route('partner.franchise.kyc.preview', 'selfie_doc'))->assertStatus(404);

        $this->flushSession();
        $this->get(route('partner.franchise.kyc.preview', 'pan_doc'))->assertStatus(403);
    }

    public function test_complete_end_to_end_7_step_franchise_registration_email_payment_and_admin_activation(): void
    {
        $app = $this->advanceThroughOtp('CSC Centre Owner', '9800210599');

        // Step 4: KYC
        $this->post(route('partner.franchise.kyc.upload'), [
            'pan_doc'        => UploadedFile::fake()->image('pan.jpg'),
            'aadhaar_doc'    => UploadedFile::fake()->image('aadhaar.jpg'),
            'selfie_doc'     => UploadedFile::fake()->image('selfie.jpg'),
            'bank_proof_doc' => UploadedFile::fake()->image('cheque.jpg'),
        ])->assertRedirect(route('register.partner', ['step' => 5]));

        // Step 5: Agreement OTP + immediate Agreement Email dispatch
        $this->postJson(route('partner.franchise.agreement.send-otp'))
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->post(route('partner.franchise.agreement.verify'), [
            'accept_terms' => '1',
            'otp_code'     => '000000',
        ])->assertSessionHasErrors('otp_code');

        $this->post(route('partner.franchise.agreement.verify'), [
            'accept_terms' => '1',
            'otp_code'     => '862486',
        ])->assertRedirect(route('register.partner', ['step' => 6]));

        $app->refresh();
        $this->assertSame('Accepted', $app->agreement_status);
        $this->assertSame('sent', $app->agreement_email_status);
        Mail::assertSent(FranchiseAgreementMail::class, fn ($m) => $m->hasTo($app->email));

        $this->get(route('partner.franchise.agreement.download'))
            ->assertStatus(200)
            ->assertSee('Ramesh Kumar');

        // Step 6: Razorpay Checkout & Webhook
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response([
                'id'       => 'order_test_9969',
                'amount'   => 996982,
                'currency' => 'INR',
                'status'   => 'created',
            ], 200),
        ]);

        $this->postJson(route('partner.franchise.payment.order'))
            ->assertStatus(200)
            ->assertJson(['success' => true, 'order_id' => 'order_test_9969', 'amount_paise' => 996982]);

        $this->postJson(route('partner.franchise.payment.verify'), [
            'razorpay_order_id'   => 'order_test_9969',
            'razorpay_payment_id' => 'pay_test_1234',
            'razorpay_signature'  => 'tampered_signature',
        ])->assertStatus(422);

        $validSignature = hash_hmac('sha256', 'order_test_9969|pay_test_1234', 'rzp_secret_findeal123');
        $this->postJson(route('partner.franchise.payment.verify'), [
            'razorpay_order_id'   => 'order_test_9969',
            'razorpay_payment_id' => 'pay_test_1234',
            'razorpay_signature'  => $validSignature,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $webhookPayload = json_encode([
            'event'   => 'payment.captured',
            'payload' => ['payment' => ['entity' => ['id' => 'pay_test_1234', 'order_id' => 'order_test_9969']]],
        ]);
        $whSig = hash_hmac('sha256', $webhookPayload, 'whsec_findeal123');
        $this->call('POST', route('partner.franchise.webhook'), [], [], [], [
            'HTTP_X_RAZORPAY_SIGNATURE' => $whSig,
            'CONTENT_TYPE'              => 'application/json',
        ], $webhookPayload)->assertStatus(200)->assertJson(['status' => 'ok']);
        $this->assertSame(1, PartnerFranchisePayment::where('razorpay_order_id', 'order_test_9969')->count());

        // Step 7: Final submission
        $this->post(route('partner.franchise.submit'), [
            'password'              => 'StrongPass@123',
            'password_confirmation' => 'StrongPass@123',
        ])->assertRedirect(route('partner.franchise.success', $app->application_no));

        Mail::assertSent(FranchiseSubmissionConfirmationMail::class, fn ($m) => $m->hasTo($app->email));

        $app->refresh();
        $this->assertSame('Under Verification', $app->application_status);
        $this->assertSame(7, $app->current_step);
        $this->assertStringStartsWith('FININD', $app->application_no);
        $this->assertMatchesRegularExpression('/^FININD\d{4,}$/', $app->application_no);

        // Step 7 Finish confirmation renders 7-step progress and Track Application Status
        $this->get(route('partner.franchise.success', $app->application_no))
            ->assertStatus(200)
            ->assertSee('Step 7 of 7')
            ->assertSee('Application ID')
            ->assertSee($app->application_no)
            ->assertSee('Track Application Status');

        $partner = Partner::findOrFail($app->partner_id);
        $this->assertSame('pending_verification', $partner->franchise_status);
        $this->assertNull($partner->partner_code);
        $this->assertFalse($partner->isOperationalApproved());

        // Pending Partner CANNOT access operational dashboard or leads — redirected to application-status
        $partnerUser = User::findOrFail($app->user_id);
        $this->actingAs($partnerUser);
        $this->get(route('partner.dashboard'))->assertRedirect(route('partner.application-status'));
        $this->get(route('partner.leads'))->assertRedirect(route('partner.application-status'));
        $this->get(route('partner.application-status'))
            ->assertStatus(200)
            ->assertSee($app->application_no)
            ->assertSee('Pending Activation');

        // Admin reviews & approves + activates Partner Code
        $admin = $this->createAdminUser();
        $this->actingAs($admin);

        $this->get(route('admin.franchise.index'))
            ->assertStatus(200)
            ->assertSee($app->application_no)
            ->assertSee('XXXX-XXXX-1098')
            ->assertDontSee('987654321098');

        $this->post(route('admin.franchise.approve', $app->id), ['remarks' => 'All KYC verified'])
            ->assertRedirect();

        $partner->refresh();
        $this->assertSame('approved', $partner->franchise_status);
        $this->assertStringStartsWith('PRT-', $partner->partner_code);
        $this->assertTrue($partner->isOperationalApproved());

        // Partner operational Dashboard & Leads now unlocked!
        $this->actingAs($partnerUser->fresh());
        $this->get(route('partner.dashboard'))->assertStatus(200);
        $this->get(route('partner.leads'))->assertStatus(200);
    }

    public function test_failed_payment_can_be_retried_and_admin_can_refund_and_save_settings(): void
    {
        $app = $this->advanceThroughOtp('Fresher', '9800210666');

        $this->post(route('partner.franchise.kyc.upload'), [
            'pan_doc'        => UploadedFile::fake()->image('pan.jpg'),
            'aadhaar_doc'    => UploadedFile::fake()->image('aadhaar.jpg'),
            'selfie_doc'     => UploadedFile::fake()->image('selfie.jpg'),
            'bank_proof_doc' => UploadedFile::fake()->image('cheque.jpg'),
        ]);
        $this->postJson(route('partner.franchise.agreement.send-otp'));
        $this->post(route('partner.franchise.agreement.verify'), [
            'accept_terms' => '1',
            'otp_code'     => '862486',
        ]);

        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::sequence()
                ->push(['id' => 'order_fail_1', 'amount' => 996982, 'currency' => 'INR'], 200)
                ->push(['id' => 'order_retry_2', 'amount' => 996982, 'currency' => 'INR'], 200),
            'https://api.razorpay.com/v1/payments/pay_ok_2/refund' => Http::response([
                'id'     => 'rfnd_ok_2',
                'status' => 'processed',
            ], 200),
        ]);

        $this->postJson(route('partner.franchise.payment.order'))->assertStatus(200);
        $failPayload = json_encode([
            'event'   => 'payment.failed',
            'payload' => ['payment' => ['entity' => ['id' => 'pay_fail_1', 'order_id' => 'order_fail_1', 'error_description' => 'Insufficient balance']]],
        ]);
        $whSig = hash_hmac('sha256', $failPayload, 'whsec_findeal123');
        $this->call('POST', route('partner.franchise.webhook'), [], [], [], [
            'HTTP_X_RAZORPAY_SIGNATURE' => $whSig,
            'CONTENT_TYPE'              => 'application/json',
        ], $failPayload)->assertStatus(200);

        $this->postJson(route('partner.franchise.payment.order'))
            ->assertStatus(200)
            ->assertJson(['order_id' => 'order_retry_2']);
        $this->assertSame(1, PartnerFranchiseApplication::where('phone', '9800210666')->count());

        $sig2 = hash_hmac('sha256', 'order_retry_2|pay_ok_2', 'rzp_secret_findeal123');
        $this->postJson(route('partner.franchise.payment.verify'), [
            'razorpay_order_id'   => 'order_retry_2',
            'razorpay_payment_id' => 'pay_ok_2',
            'razorpay_signature'  => $sig2,
        ])->assertStatus(200);

        $payment = PartnerFranchisePayment::where('razorpay_payment_id', 'pay_ok_2')->firstOrFail();

        $admin = $this->createAdminUser();
        $this->actingAs($admin);

        $this->post(route('admin.franchise.refund', $payment->id), ['reason' => 'Duplicate payment'])->assertRedirect();
        $payment->refresh();
        $this->assertSame('refunded', $payment->status);
        $this->assertSame('rfnd_ok_2', $payment->refund_reference);

        $this->post(route('admin.settings.franchise.save'), [
            'franchise_fee_base'             => 9000,
            'franchise_gst_rate'             => 18,
            'franchise_agreement_version'    => '2.0',
            'franchise_agreement_content'    => str_repeat('Updated Franchise Agreement Terms for {{applicant_name}}. ', 3),
            'franchise_applicant_categories' => "CSC Centre Owner\nFresher",
            'partner_code_prefix'            => 'FDP',
        ])->assertRedirect();

        $fee = app(FranchiseConfigurationService::class)->getFeeBreakdown();
        $this->assertSame(9000.0, $fee['base_amount']);
        $this->assertSame(10620.0, $fee['total_amount']);
    }

    public function test_rbac_permissions_10mb_kyc_limit_and_admin_kpis(): void
    {
        $app = $this->advanceThroughOtp('CSC Centre Owner', '9800210777');

        $this->post(route('partner.franchise.kyc.upload'), [
            'pan_doc'        => UploadedFile::fake()->create('pan.pdf', 11000, 'application/pdf'),
            'aadhaar_doc'    => UploadedFile::fake()->create('aadhaar.pdf', 100, 'application/pdf'),
            'selfie_doc'     => UploadedFile::fake()->image('selfie.jpg'),
            'bank_proof_doc' => UploadedFile::fake()->image('cheque.jpg'),
        ])->assertSessionHasErrors('pan_doc');

        $this->post(route('partner.franchise.kyc.upload'), [
            'pan_doc'        => UploadedFile::fake()->create('pan.pdf', 9500, 'application/pdf'),
            'aadhaar_doc'    => UploadedFile::fake()->create('aadhaar.pdf', 100, 'application/pdf'),
            'selfie_doc'     => UploadedFile::fake()->image('selfie.jpg'),
            'bank_proof_doc' => UploadedFile::fake()->image('cheque.jpg'),
        ])->assertRedirect(route('register.partner', ['step' => 5]));

        $this->get(route('register.partner', ['step' => 4]))
            ->assertStatus(200)
            ->assertSee('delete-kyc-pan_doc');

        $viewPerm = Permission::firstOrCreate(['name' => 'agents.view'], ['display_name' => 'View Agents']);
        $role = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Admin']);
        $role->permissions()->syncWithoutDetaching([$viewPerm->id]);

        $viewerAdmin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->actingAs($viewerAdmin);

        $this->get(route('admin.franchise.index'))
            ->assertStatus(200)
            ->assertSee('Agreement Completed')
            ->assertSee('Payment Failed')
            ->assertSee('District &amp; Block-wise Franchise Partner Coverage', false);

        $this->get(route('admin.franchise.document', [$app->id, 'aadhaar_doc']))->assertStatus(403);
        $this->post(route('admin.franchise.approve', $app->id))->assertStatus(403);
    }

    public function test_razorpay_cancellation_reconciliation_and_cross_applicant_protection(): void
    {
        $app = $this->advanceThroughOtp('CSC Centre Owner', '9800210888');

        $this->post(route('partner.franchise.kyc.upload'), [
            'pan_doc'        => UploadedFile::fake()->image('pan.jpg'),
            'aadhaar_doc'    => UploadedFile::fake()->image('aadhaar.jpg'),
            'selfie_doc'     => UploadedFile::fake()->image('selfie.jpg'),
            'bank_proof_doc' => UploadedFile::fake()->image('cheque.jpg'),
        ]);
        $this->postJson(route('partner.franchise.agreement.send-otp'));
        $this->post(route('partner.franchise.agreement.verify'), [
            'accept_terms' => '1',
            'otp_code'     => '862486',
        ]);

        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response([
                'id'       => 'order_recon_1',
                'amount'   => 996982,
                'currency' => 'INR',
                'status'   => 'created',
            ], 200),
            'https://api.razorpay.com/v1/orders/order_recon_1/payments' => Http::response([
                'items' => [[
                    'id'       => 'pay_recon_captured_1',
                    'status'   => 'captured',
                    'currency' => 'INR',
                    'amount'   => 996982,
                ]],
            ], 200),
        ]);

        $this->postJson(route('partner.franchise.payment.order'))->assertStatus(200);

        // Cancel checkout preserves draft & sets Cancelled status
        $this->postJson(route('partner.franchise.payment.cancel'), ['razorpay_order_id' => 'order_recon_1'])
            ->assertStatus(200)
            ->assertJson(['success' => true, 'payment_status' => 'Cancelled']);

        // Refreshing Step 6 reconciles captured payment from Razorpay orders/{id}/payments
        $this->get(route('register.partner', ['step' => 6]))
            ->assertStatus(200)
            ->assertSee('✓ Successful')
            ->assertSee('Submit Application');

        $app->refresh();
        $this->assertSame('Successful', $app->payment_status);

        // Duplicate verify callback is idempotent
        $sig = hash_hmac('sha256', 'order_recon_1|pay_recon_captured_1', 'rzp_secret_findeal123');
        $this->postJson(route('partner.franchise.payment.verify'), [
            'razorpay_order_id'   => 'order_recon_1',
            'razorpay_payment_id' => 'pay_recon_captured_1',
            'razorpay_signature'  => $sig,
        ])->assertStatus(200)->assertJson(['success' => true]);

        // Cross-applicant verify attempt (different session) is rejected
        $this->flushSession();
        $this->postJson(route('partner.franchise.payment.verify'), [
            'razorpay_order_id'   => 'order_recon_1',
            'razorpay_payment_id' => 'pay_recon_captured_1',
            'razorpay_signature'  => $sig,
        ])->assertStatus(404);
    }

    public function test_admin_ui_cleanup_franchise_settings_backup_diagnostics_and_super_config(): void
    {
        $admin = $this->createAdminUser();
        $this->actingAs($admin);

        // Franchise Settings hides raw Location Master JSON textarea
        $this->get(route('admin.settings.franchise'))
            ->assertStatus(200)
            ->assertDontSee('Location Master JSON');

        // Backup Diagnostics removes the 4 top summary cards while keeping snapshot generation & table
        $this->get(route('admin.settings.backup-status'))
            ->assertStatus(200)
            ->assertSee('Generate Backup Snapshot')
            ->assertDontSee('Database Status')
            ->assertDontSee('Storage Disk Usage')
            ->assertDontSee('Latest Backup')
            ->assertDontSee('Directory Permissions');

        // Super Config removes Server & Runtime Environment Diagnostics
        $this->get(route('admin.super-config'))
            ->assertStatus(200)
            ->assertDontSee('Server &amp; Runtime Environment Diagnostics', false)
            ->assertDontSee('Cache Driver')
            ->assertDontSee('Memory Limit');
    }

    public function test_admin_sidebar_reorganization_and_dashboard_submenu_removal(): void
    {
        $superAdmin = $this->createAdminUser();
        $nav = app(\App\Services\Navigation\NavigationService::class)->getNavigationForUser($superAdmin);

        $ids = array_column($nav, 'id');
        $this->assertSame([
            'dashboard',
            'partner_status',
            'agents', 'leads', 'loans', 'lenders',
            'operations', 'finance', 'staff', 'reports', 'support',
            'website',
            'users', 'audit',
            'settings',
            'super_config',
        ], $ids);

        $this->assertSame([], $nav[0]['children']);
        $this->assertSame('ROOT', $nav[count($nav) - 1]['badge']);

        $standardAdmin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $adminNav = app(\App\Services\Navigation\NavigationService::class)->getNavigationForUser($standardAdmin);
        $this->assertNotContains('super_config', array_column($adminNav, 'id'));

        $this->actingAs($superAdmin)
            ->get(route('admin.settings.franchise'))
            ->assertStatus(200)
            ->assertSeeInOrder([
                'Dashboard',
                'Partner Status',
                'Partners &amp; Lenders',
                'Operations &amp; Finance',
                'Content &amp; Website',
                'Security &amp; System',
                'System Settings',
                'Super Config',
            ], false)
            ->assertDontSee('KPIs &amp; Metrics', false);
    }

    public function test_dob_ddmmyyyy_optional_block_ist_timezone_hidden_company_address_and_strict_partner_lock(): void
    {
        // 1. India Timezone
        $this->assertSame('Asia/Kolkata', config('app.timezone'));

        // 2. Public pages hide company office address while keeping phone & email
        $this->get(route('home'))->assertStatus(200)->assertDontSee('Spencer Plaza');
        $this->get(route('public.contact'))->assertStatus(200)->assertDontSee('Spencer Plaza')->assertSee('info@findeal.in');
        $this->get(route('public.about-us'))->assertStatus(200)->assertDontSee('Spencer Plaza');

        // 3. +91 fixed prefix on auth forms & registration
        $this->get(route('login'))->assertStatus(200)->assertSee('+91');
        $this->get(route('register.customer'))->assertStatus(200)->assertSee('+91');
        $this->get(route('register.partner'))
            ->assertStatus(200)
            ->assertSee('+91')
            ->assertSee('DD/MM/YYYY')
            ->assertSee('Gram Panchayat / Municipality');

        // 4. Invalid calendar DOB and future DOB rejected
        $badCalendar = $this->validStep1Payload('9800210991');
        $badCalendar['dob'] = '31/02/1998';
        $this->post(route('partner.franchise.details.save'), $badCalendar)->assertSessionHasErrors('dob');

        $futureDob = $this->validStep1Payload('9800210991');
        $futureDob['dob'] = '27/01/2099';
        $this->post(route('partner.franchise.details.save'), $futureDob)->assertSessionHasErrors('dob');

        // 5. Valid DD/MM/YYYY DOB + empty optional Block + +91+91 normalization
        $validPayload = $this->validStep1Payload('9800210991');
        $validPayload['dob'] = '27/01/1998';
        $validPayload['block'] = '';
        $validPayload['phone'] = '+919800210991';
        $this->post(route('partner.franchise.details.save'), $validPayload)
            ->assertRedirect(route('register.partner', ['step' => 2]));

        $app = PartnerFranchiseApplication::where('phone', '9800210991')->firstOrFail();
        $this->assertSame('1998-01-27', $app->dob->format('Y-m-d'));
        $this->assertNull($app->block);

        // Editing Step 1 displays DD/MM/YYYY format
        $this->get(route('register.partner', ['step' => 1]))
            ->assertStatus(200)
            ->assertSee('27/01/1998');

        // 6. Strict Partner Portal Access Lock for Pending & Rejected Partners
        $pendingUser = User::factory()->create(['role' => 'partner', 'status' => 'active', 'code' => null]);
        $pendingPartner = Partner::create([
            'user_id'          => $pendingUser->id,
            'partner_code'     => null,
            'company_name'     => 'Pending Centre',
            'business_type'    => 'Fresher',
            'status'           => 'pending',
            'franchise_status' => 'pending_verification',
        ]);

        $this->actingAs($pendingUser);
        foreach ([
            'partner.dashboard',
            'partner.leads',
            'partner.applications',
            'partner.applications.apply',
            'partner.followups',
            'partner.commissions',
            'partner.payouts',
            'partner.kyc',
        ] as $lockedRoute) {
            $this->get(route($lockedRoute))->assertRedirect(route('partner.application-status'));
            $this->getJson(route($lockedRoute))->assertStatus(403);
        }

        // Pending partner CAN access application-status and sees locked sidebar
        $this->get(route('partner.application-status'))
            ->assertStatus(200)
            ->assertSee('Your Partner Application Is Under Review')
            ->assertDontSee('Commission Ledger')
            ->assertDontSee('Payout Requests');

        // Rejected partner remains locked out
        $pendingPartner->update(['franchise_status' => 'rejected', 'status' => 'Rejected']);
        $this->actingAs($pendingUser->fresh())
            ->get(route('partner.dashboard'))
            ->assertRedirect(route('partner.application-status'));

        // Admin approval + Partner Code activation restores operational access
        $pendingPartner->update([
            'franchise_status' => 'approved',
            'status'           => 'Approved',
            'partner_code'     => 'PRT-99001',
        ]);
        $this->actingAs($pendingUser->fresh())
            ->get(route('partner.dashboard'))
            ->assertStatus(200);
        $this->actingAs($pendingUser->fresh())
            ->get(route('partner.leads'))
            ->assertStatus(200);
    }

    public function test_five_pending_improvements_agreement_profile_contact_success_and_partner_status_dashboard(): void
    {
        // Setup Partner & approved Franchise Application with registration-time agreement acceptance
        $partnerUser = User::factory()->create([
            'name'     => 'Arjun Sen',
            'email'    => 'arjun.partner@example.com',
            'phone'    => '9830011223',
            'role'     => 'partner',
            'status'   => 'active',
            'password' => bcrypt('OldPass@123'),
        ]);

        $partner = Partner::create([
            'user_id'          => $partnerUser->id,
            'partner_code'     => 'PRT-88001',
            'company_name'     => 'Sen Financial Services',
            'contact_person'   => 'Arjun Sen',
            'phone'            => '9830011223',
            'email'            => 'arjun.partner@example.com',
            'city'             => 'Siliguri',
            'state'            => 'West Bengal',
            'status'           => 'Approved',
            'franchise_status' => 'approved',
            'kyc_status'       => 'Verified',
        ]);

        $app = PartnerFranchiseApplication::create([
            'application_no'            => 'FIN-FRAN-2026-0001',
            'user_id'                   => $partnerUser->id,
            'partner_id'                => $partner->id,
            'applicant_category'        => 'CSC Centre Owner',
            'full_name'                 => 'Arjun Sen',
            'father_name'               => 'Subhash Sen',
            'dob'                       => '1994-05-12',
            'gender'                    => 'Male',
            'phone'                     => '9830011223',
            'email'                     => 'arjun.partner@example.com',
            'residential_address'       => 'Hill Cart Road, Siliguri',
            'state'                     => 'West Bengal',
            'district'                  => 'Darjeeling',
            'block'                     => 'Matigara',
            'gram_panchayat'            => 'Atharakhai',
            'village_town'              => 'Siliguri',
            'pin_code'                  => '734010',
            'business_name'             => 'Sen Financial Services',
            'business_address'          => 'Hill Cart Road, Siliguri',
            'kyc_status'                => 'Verified',
            'agreement_status'          => 'Accepted',
            'agreement_version'         => 'v3.2',
            'agreement_accepted_at'     => now()->subMinutes(15),
            'agreement_snapshot'        => 'FINDEAL Official Partner Agreement Snapshot v3.2',
            'agreement_verified_mobile' => '9830011223',
            'agreement_ip_address'      => '127.0.0.1',
            'payment_status'            => 'Successful',
            'application_status'        => 'Approved',
            'submitted_at'              => now()->subMinutes(10),
        ]);

        // Task 1: Partner Agreement page must NOT request duplicate OTP
        $this->actingAs($partnerUser)
            ->get(route('partner.agreement'))
            ->assertStatus(200)
            ->assertSee('Agreement Accepted')
            ->assertSee('v3.2')
            ->assertSee('FINDEAL Official Partner Agreement Snapshot v3.2')
            ->assertSee('Download Accepted Agreement')
            ->assertDontSee('Send Agreement OTP');

        $this->actingAs($partnerUser)
            ->postJson(route('partner.agreement.send-otp'))
            ->assertStatus(422);

        // Task 2: Partner Profile restricts personal/business edits; pending partner gets 403 on bank submit; approved partner submits bank once then locked
        $pendingUser = User::factory()->create([
            'name'   => 'Pending Partner',
            'email'  => 'pending.p@example.com',
            'phone'  => '9830099887',
            'role'   => 'partner',
            'status' => 'active',
        ]);
        $pendingPartner = Partner::create([
            'user_id'          => $pendingUser->id,
            'company_name'     => 'Pending Co',
            'contact_person'   => 'Pending Partner',
            'phone'            => '9830099887',
            'email'            => 'pending.p@example.com',
            'status'           => 'Pending',
            'franchise_status' => 'submitted',
        ]);

        $this->actingAs($pendingUser)
            ->post(route('partner.profile.update'), [
                'bank_name'      => 'State Bank of India',
                'account_number' => '123456789012',
                'ifsc_code'      => 'SBIN0001234',
            ])
            ->assertStatus(403);

        // Approved partner submits bank details once (attempting to alter company_name/phone must be ignored)
        $this->actingAs($partnerUser)
            ->post(route('partner.profile.update'), [
                'company_name'   => 'Hacked Name',
                'phone'          => '9999999999',
                'bank_name'      => 'HDFC Bank',
                'account_number' => '50100234567890',
                'ifsc_code'      => 'HDFC0001234',
            ])
            ->assertRedirect();

        $partner->refresh();
        $this->assertSame('Sen Financial Services', $partner->company_name);
        $this->assertSame('9830011223', $partnerUser->fresh()->phone);
        $this->assertSame('HDFC Bank', $partner->bank_name);
        $this->assertSame('50100234567890', $partner->account_number);
        $this->assertSame('HDFC0001234', $partner->ifsc_code);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $partnerUser->id,
            'action'  => 'partner_bank_details_submitted',
        ]);

        // Second bank submission is blocked (403)
        $this->actingAs($partnerUser)
            ->post(route('partner.profile.update'), [
                'bank_name'      => 'ICICI Bank',
                'account_number' => '999988887777',
                'ifsc_code'      => 'ICIC0001234',
            ])
            ->assertStatus(403);

        // Password change still works
        $this->actingAs($partnerUser)
            ->post(route('partner.profile.password'), [
                'current_password'      => 'OldPass@123',
                'password'              => 'NewPass@123',
                'password_confirmation' => 'NewPass@123',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        // Task 3: Contact Us page renders visible Submit button, India coverage map, and saves Lead
        $this->get(route('public.contact'))
            ->assertStatus(200)
            ->assertSee('FINDEAL &ndash; Pan-India Digital Service Coverage', false)
            ->assertSee('bg-[#F4511E]', false);

        $this->post(route('public.contact.submit'), [
            'full_name' => 'Rohan Das',
            'phone'     => '9876543210',
            'email'     => 'rohan.das@example.com',
            'message'   => 'Need assistance with a Home Loan application.',
        ])->assertRedirect(route('public.contact'))
          ->assertSessionHas('success');

        $this->assertDatabaseHas('leads', [
            'full_name' => 'Rohan Das',
            'phone'     => '9876543210',
            'source'    => 'Contact Page',
            'status'    => 'New',
        ]);

        // Task 4: Final Partner Application Success screen displays Congratulations & real DB fields
        $this->actingAs($partnerUser)
            ->get(route('partner.franchise.success', $app->application_no))
            ->assertStatus(200)
            ->assertSee('Congratulations!')
            ->assertSee('Application Submitted Successfully')
            ->assertSee('FIN-FRAN-2026-0001')
            ->assertSee('Documents / KYC Status')
            ->assertSee('Agreement Status')
            ->assertSee('Payment Status')
            ->assertSee('Application Status');

        // Task 5: Admin Partner Status Dashboard & sidebar placement + RBAC
        $superAdmin = $this->createAdminUser();
        $this->actingAs($superAdmin)
            ->get(route('admin.franchise.index'))
            ->assertStatus(200)
            ->assertSee('Partner Status')
            ->assertSee('Total Applications')
            ->assertSee('Partner Code Activated')
            ->assertSee('Pending Activation')
            ->assertSee('District &amp; Block-wise Franchise Partner Coverage', false)
            ->assertSee('Darjeeling')
            ->assertSee('Matigara');

        // Admin without agents.view permission must NOT see Partner Status in sidebar
        $noPermAdmin = User::factory()->create(['role' => 'limited_ops', 'status' => 'active']);
        $limitedRole = Role::create(['name' => 'limited_ops', 'display_name' => 'Limited Ops']);
        $otherPerm = Permission::firstOrCreate(['name' => 'dashboard.view'], ['display_name' => 'Dashboard View', 'module' => 'dashboard']);
        $limitedRole->permissions()->attach($otherPerm->id);

        $limitedNav = app(\App\Services\Navigation\NavigationService::class)->getNavigationForUser($noPermAdmin);
        $this->assertNotContains('partner_status', array_column($limitedNav, 'id'));
    }

    public function test_sequential_finind_application_number_and_leegality_esign_with_separate_submit_and_admin_approval(): void
    {
        Mail::fake();
        Storage::fake('local');

        $admin = $this->createAdminUser();
        $this->actingAs($admin)->post(route('admin.settings.franchise.save'), [
            'franchise_fee_base'             => 8449,
            'franchise_gst_rate'             => 18,
            'franchise_agreement_version'    => '3.0',
            'franchise_agreement_content'    => str_repeat('FINDEAL Franchise Agreement {{application_no}} {{applicant_name}} ', 3),
            'franchise_applicant_categories' => "CSC Centre Owner\nOther",
            'partner_code_prefix'            => 'FND',
            'razorpay_key_id'                => 'rzp_test_leegality1',
            'razorpay_key_secret'            => 'rzp_secret_leegality1',
            'razorpay_webhook_secret'        => 'rzp_wh_leegality1',
            'leegality_enabled'              => '1',
            'leegality_base_url'             => 'https://app1.leegality.com/api/v3.0',
            'leegality_workflow_id'          => 'wkf_findeal_01',
            'leegality_auth_token'           => 'leegality_token_secret_123',
            'leegality_webhook_secret'       => 'leegality_wh_secret_123',
        ])->assertRedirect();

        auth()->logout();
        $this->flushSession();

        // Pre-existing legacy FND-FRN record must not break FININD1001 sequence
        PartnerFranchiseApplication::create([
            'application_no'     => 'FND-FRN-2026-LEGACY',
            'full_name'          => 'Legacy Partner',
            'phone'              => '9800000001',
            'email'              => 'legacy@example.com',
            'application_status' => 'Approved',
        ]);

        Http::fake([
            'https://app1.leegality.com/api/v3.0/sign/request' => Http::response([
                'status' => 1,
                'data'   => [
                    'documentId' => 'doc_lee_1001',
                    'invitees'   => [
                        ['signUrl' => 'https://app1.leegality.com/sign/doc_lee_1001'],
                    ],
                ],
            ], 200),
            'https://app1.leegality.com/api/v3.0/sign/request/details*' => Http::response([
                'status' => 1,
                'data'   => [
                    'documentId' => 'doc_lee_1001',
                    'status'     => 'COMPLETED',
                ],
            ], 200),
            'https://api.razorpay.com/v1/orders' => Http::response([
                'id'     => 'order_lee_1001',
                'amount' => 996982,
            ], 200),
        ]);

        // Step 1: Details -> generates FININD1001
        $this->post(route('partner.franchise.details.save'), [
            'full_name'           => 'Aarav Sen',
            'father_name'         => 'Bikash Sen',
            'dob'                 => '15/08/1995',
            'gender'              => 'Male',
            'phone'               => '9831122334',
            'email'               => 'aarav@example.com',
            'residential_address' => '12 Hill Cart Road',
            'state'               => 'West Bengal',
            'district'            => 'Darjeeling',
            'block'               => 'Matigara',
            'gram_panchayat'      => 'Matigara-I',
            'village_town'        => 'Matigara',
            'pincode'             => '734010',
            'business_name'       => 'Sen Digital Seva',
            'business_address'    => '12 Hill Cart Road',
            'pan_number'          => 'ABCDE1234F',
            'aadhaar_number'      => '123456789012',
        ])->assertRedirect(route('register.partner', ['step' => 2]));

        $app1 = PartnerFranchiseApplication::where('phone', '9831122334')->firstOrFail();
        $this->assertSame('FININD1001', $app1->application_no);

        // Step 2: Category & Step 3: Mobile OTP
        $this->post(route('partner.franchise.category.save'), ['applicant_category' => 'CSC Centre Owner'])
            ->assertRedirect(route('register.partner', ['step' => 3]));
        $app1->update(['registration_otp_verified_at' => now(), 'current_step' => 4]);

        // Step 4: Upload mandatory KYC docs
        $this->post(route('partner.franchise.kyc.upload'), [
            'pan_doc'        => UploadedFile::fake()->image('pan.jpg'),
            'aadhaar_doc'    => UploadedFile::fake()->image('aadhaar.jpg'),
            'selfie_doc'     => UploadedFile::fake()->image('selfie.jpg'),
            'bank_proof_doc' => UploadedFile::fake()->image('bank.jpg'),
        ])->assertRedirect(route('register.partner', ['step' => 5]));

        // Step 5: Initiate Leegality Aadhaar OTP eSign (must accept terms)
        $this->postJson(route('partner.franchise.agreement.leegality.initiate'), [])
            ->assertStatus(422);

        $this->postJson(route('partner.franchise.agreement.leegality.initiate'), ['terms_accepted' => 1])
            ->assertStatus(200)
            ->assertJson([
                'success'     => true,
                'document_id' => 'doc_lee_1001',
                'sign_url'    => 'https://app1.leegality.com/sign/doc_lee_1001',
            ]);

        // Complete Leegality eSign verification
        $this->postJson(route('partner.franchise.agreement.leegality.verify'))
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'signed'  => true,
            ]);

        $app1->refresh();
        $this->assertSame('Signed', $app1->agreement_status);
        $this->assertSame('leegality', $app1->esign_provider);
        $this->assertSame('doc_lee_1001', $app1->esign_document_id);

        // Step 6: Razorpay payment succeeds -> must NOT auto-submit application!
        $this->postJson(route('partner.franchise.payment.order'))
            ->assertStatus(200)
            ->assertJson(['success' => true, 'order_id' => 'order_lee_1001']);

        $sig = hash_hmac('sha256', 'order_lee_1001|pay_lee_1001', 'rzp_secret_leegality1');
        $this->postJson(route('partner.franchise.payment.verify'), [
            'razorpay_order_id'   => 'order_lee_1001',
            'razorpay_payment_id' => 'pay_lee_1001',
            'razorpay_signature'  => $sig,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $app1->refresh();
        $this->assertSame('Successful', $app1->payment_status);
        $this->assertNull($app1->submitted_at);
        $this->assertNotSame('Under Verification', $app1->application_status);

        // Separate Final Submission by applicant
        $this->post(route('partner.franchise.submit'), [
            'password'              => 'StrongPass@123',
            'password_confirmation' => 'StrongPass@123',
        ])->assertRedirect(route('partner.franchise.success', 'FININD1001'));

        $app1->refresh();
        $this->assertSame('Under Verification', $app1->application_status);
        $this->assertNotNull($app1->submitted_at);

        // Duplicate submit attempt redirects cleanly without creating duplicate partner/records
        $this->post(route('partner.franchise.submit'), [
            'password'              => 'StrongPass@123',
            'password_confirmation' => 'StrongPass@123',
        ])->assertRedirect(route('partner.franchise.success', 'FININD1001'));

        // Confirmation screen renders required 1 working day message & statuses
        $this->get(route('partner.franchise.success', 'FININD1001'))
            ->assertStatus(200)
            ->assertSee('Application Submitted Successfully')
            ->assertSee('1 working day')
            ->assertSee('FININD1001')
            ->assertSee('Under Verification')
            ->assertSee('Signed');

        // Admin can approve Signed + Under Verification application
        $this->actingAs($admin)
            ->post(route('admin.franchise.approve', $app1->id))
            ->assertRedirect();

        $app1->refresh();
        $this->assertSame('Approved', $app1->application_status);
        $this->assertNotNull($app1->partner_code);

        // Second applicant gets sequential FININD1002
        auth()->logout();
        $this->flushSession();

        $this->post(route('partner.franchise.details.save'), [
            'full_name'           => 'Priya Das',
            'father_name'         => 'Ratan Das',
            'dob'                 => '20/05/1994',
            'gender'              => 'Female',
            'phone'               => '9831122335',
            'email'               => 'priya@example.com',
            'residential_address' => '45 Sevoke Road',
            'state'               => 'West Bengal',
            'district'            => 'Darjeeling',
            'block'               => 'Matigara',
            'gram_panchayat'      => 'Matigara-II',
            'village_town'        => 'Siliguri',
            'pincode'             => '734001',
            'business_name'       => 'Das Services',
            'business_address'    => '45 Sevoke Road',
            'pan_number'          => 'BCDEF1234G',
            'aadhaar_number'      => '234567890123',
        ])->assertRedirect(route('register.partner', ['step' => 2]));

        $app2 = PartnerFranchiseApplication::where('phone', '9831122335')->firstOrFail();
        $this->assertSame('FININD1002', $app2->application_no);
    }
}
