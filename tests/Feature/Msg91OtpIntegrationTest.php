<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\OtpVerification;
use App\Models\Partner;
use App\Models\PartnerAgreementConfirmation;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\Otp\OtpManagerService;
use App\Services\Otp\OtpPurpose;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class Msg91OtpIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::clearCache();
    }

    private function createCustomer(string $phone = '9876543210'): User
    {
        $user = User::create([
            'name' => 'Test Customer',
            'email' => "cust_{$phone}@example.com",
            'phone' => $phone,
            'role' => 'customer',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);
        Customer::create(['user_id' => $user->id, 'status' => 'active']);
        return $user;
    }

    private function createPartner(string $phone = '9876543220'): User
    {
        $user = User::create([
            'name' => 'Test Partner',
            'email' => "prt_{$phone}@example.com",
            'phone' => $phone,
            'role' => 'partner',
            'code' => 'PRT-10001',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);
        Partner::create([
            'user_id' => $user->id,
            'partner_code' => 'PRT-10001',
            'company_name' => 'Partner Corp',
            'business_type' => 'Financial Advisory',
            'status' => 'active',
        ]);
        return $user;
    }

    private function configureLiveMsg91(): void
    {
        Setting::set('msg91_enabled', '1', 'otp_gateway');
        Setting::set('msg91_auth_key_encrypted', \Illuminate\Support\Facades\Crypt::encryptString('secret_msg91_auth_key_9988'), 'otp_gateway');
        Setting::set('msg91_sender_id', 'FNDEAL', 'otp_gateway');
        Setting::set('msg91_template_customer_registration', 'TPL_CUST_REG', 'otp_gateway');
        Setting::set('msg91_template_customer_login', 'TPL_CUST_LOGIN', 'otp_gateway');
        Setting::set('msg91_template_partner_registration', 'TPL_PRT_REG', 'otp_gateway');
        Setting::set('msg91_template_partner_login', 'TPL_PRT_LOGIN', 'otp_gateway');
        Setting::set('msg91_template_partner_agreement', 'TPL_PRT_AGR', 'otp_gateway');
    }

    public function test_1_customer_registration_otp_and_development_otp_862486(): void
    {
        $sendRes = $this->postJson(route('otp.send'), [
            'phone' => '9876543210',
            'purpose' => OtpPurpose::CUSTOMER_REGISTRATION,
        ]);
        $sendRes->assertStatus(200)->assertJson(['success' => true]);
        // Never expose fixed OTP in response
        $this->assertStringNotContainsString('862486', $sendRes->getContent());

        $this->postJson(route('register.customer.verify-otp'), [
            'name' => 'Asha Roy',
            'phone' => '9876543210',
            'otp_code' => '862486',
        ])->assertStatus(200);

        $regRes = $this->post(route('register.customer.store'), [
            'name' => 'Asha Roy',
            'email' => 'asha@example.com',
            'phone' => '9876543210',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $regRes->assertRedirect(route('customer.dashboard'));
        $this->assertDatabaseHas('users', ['email' => 'asha@example.com', 'role' => 'customer']);
        $this->assertDatabaseHas('otp_verifications', [
            'phone' => '9876543210',
            'purpose' => OtpPurpose::CUSTOMER_REGISTRATION,
            'status' => 'verified',
        ]);
    }

    public function test_2_customer_login_otp(): void
    {
        $customer = $this->createCustomer('9876543211');

        $this->postJson(route('otp.send'), [
            'phone' => '9876543211',
            'purpose' => OtpPurpose::CUSTOMER_LOGIN,
        ])->assertStatus(200);

        $res = $this->post(route('login.otp'), [
            'portal' => 'customer',
            'phone' => '9876543211',
            'otp_code' => '862486',
        ]);

        $res->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($customer);
    }

    public function test_3_partner_registration_otp(): void
    {
        $this->postJson(route('otp.send'), [
            'phone' => '9876543221',
            'purpose' => OtpPurpose::PARTNER_REGISTRATION,
        ])->assertStatus(200);

        $res = $this->post(route('register.partner.store'), [
            'name' => 'Vikram Das',
            'company_name' => 'Das FinServe',
            'business_type' => 'Financial Advisory',
            'city' => 'Siliguri',
            'email' => 'vikram.prt@example.com',
            'phone' => '9876543221',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'otp_code' => '862486',
        ]);

        $res->assertRedirect(route('register.partner', ['step' => 4]));
        $this->assertDatabaseHas('users', ['email' => 'vikram.prt@example.com', 'role' => 'partner', 'code' => null]);
        $this->assertDatabaseHas('partners', ['company_name' => 'Das FinServe', 'franchise_status' => 'pending_verification']);
    }

    public function test_4_partner_login_otp_and_cross_role_isolation(): void
    {
        $partner = $this->createPartner('9876543222');

        $this->postJson(route('otp.send'), [
            'phone' => '9876543222',
            'purpose' => OtpPurpose::PARTNER_LOGIN,
        ])->assertStatus(200);

        // Partner cannot use customer login portal with partner phone
        $this->post(route('login.otp'), [
            'portal' => 'customer',
            'phone' => '9876543222',
            'otp_code' => '862486',
        ])->assertSessionHasErrors('phone');
        $this->assertGuest();

        $res = $this->post(route('login.otp'), [
            'portal' => 'partner',
            'phone' => '9876543222',
            'otp_code' => '862486',
        ]);
        $res->assertRedirect(route('partner.dashboard'));
        $this->assertAuthenticatedAs($partner);
    }

    public function test_5_partner_agreement_verification_otp_records_audit_metadata(): void
    {
        $partnerUser = $this->createPartner('9876543223');

        $this->actingAs($partnerUser)
            ->postJson(route('partner.agreement.send-otp'))
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $res = $this->actingAs($partnerUser)->post(route('partner.agreement.confirm'), [
            'accept_terms' => '1',
            'otp_code' => '862486',
        ]);

        $res->assertSessionHasNoErrors();
        $this->assertDatabaseCount('partner_agreement_confirmations', 1);
        $conf = PartnerAgreementConfirmation::first();
        $this->assertSame('9876543223', $conf->verified_phone);
        $this->assertSame('v2.0', $conf->agreement_version);
        $this->assertNotNull($conf->confirmed_at);
    }

    public function test_6_purpose_specific_template_selection_and_cross_purpose_rejection(): void
    {
        $this->configureLiveMsg91();

        Http::fake([
            'https://control.msg91.com/api/v5/otp*' => Http::response(['type' => 'success', 'request_id' => 'REQ-1'], 200),
            'https://control.msg91.com/api/v5/otp/verify*' => Http::response(['type' => 'success', 'message' => 'OTP verified success'], 200),
        ]);

        $manager = app(OtpManagerService::class);
        $manager->send('9876543230', OtpPurpose::CUSTOMER_REGISTRATION);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/otp')
                && $request['template_id'] === 'TPL_CUST_REG'
                && $request->hasHeader('authkey', 'secret_msg91_auth_key_9988');
        });

        // Customer Registration OTP must NEVER verify Partner Login
        $crossVerify = $manager->verify('9876543230', OtpPurpose::PARTNER_LOGIN, '123456');
        $this->assertFalse($crossVerify['success']);
        $this->assertSame('OTP_NOT_FOUND', $crossVerify['error_code']);
    }

    public function test_8_test_otp_is_rejected_in_production_when_gateway_disabled(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        Setting::set('msg91_enabled', '0', 'otp_gateway');
        Setting::set('otp_test_mode_enabled', '1', 'otp_gateway');

        $manager = app(OtpManagerService::class);
        $send = $manager->send('9876543240', OtpPurpose::CUSTOMER_LOGIN);
        $this->assertFalse($send['success']);
        $this->assertSame('SERVICE_UNAVAILABLE', $send['error_code']);

        // Even if a pending record somehow existed, verify must still reject 862486 in production
        $verify = $manager->verify('9876543240', OtpPurpose::CUSTOMER_LOGIN, '862486');
        $this->assertFalse($verify['success']);
        $this->assertSame('SERVICE_UNAVAILABLE', $verify['error_code']);
    }

    public function test_9_msg91_live_mode_success(): void
    {
        $this->configureLiveMsg91();

        Http::fake([
            'https://control.msg91.com/api/v5/otp' => Http::response(['type' => 'success', 'request_id' => 'REQ-LIVE'], 200),
            'https://control.msg91.com/api/v5/otp/verify*' => Http::response(['type' => 'success', 'message' => 'OTP verified'], 200),
        ]);

        $manager = app(OtpManagerService::class);
        $send = $manager->send('9876543250', OtpPurpose::PARTNER_LOGIN);
        $this->assertTrue($send['success']);
        $this->assertSame('msg91_live', $send['mode']);

        $verify = $manager->verify('9876543250', OtpPurpose::PARTNER_LOGIN, '654321');
        $this->assertTrue($verify['success']);
    }

    public function test_10_msg91_api_failure_does_not_fallback_to_test_otp(): void
    {
        $this->configureLiveMsg91();

        Http::fake([
            'https://control.msg91.com/api/v5/otp*' => Http::response(['type' => 'error', 'message' => 'Invalid authkey'], 401),
        ]);

        $manager = app(OtpManagerService::class);
        $failSend = $manager->send('9876543251', OtpPurpose::CUSTOMER_LOGIN);
        $this->assertFalse($failSend['success']);
        $this->assertSame('GATEWAY_ERROR', $failSend['error_code']);

        // Must never accept 862486 when MSG91 failed
        $failVerify = $manager->verify('9876543251', OtpPurpose::CUSTOMER_LOGIN, '862486');
        $this->assertFalse($failVerify['success']);
    }

    public function test_11_12_13_15_expiry_cooldown_max_attempts_and_reuse_prevention(): void
    {
        Setting::set('otp_max_attempts', '2', 'otp_gateway');
        $manager = app(OtpManagerService::class);

        // Resend Cooldown
        $this->assertTrue($manager->send('9876543260', OtpPurpose::CUSTOMER_LOGIN)['success']);
        $cooldownRes = $manager->send('9876543260', OtpPurpose::CUSTOMER_LOGIN);
        $this->assertFalse($cooldownRes['success']);
        $this->assertSame('COOLDOWN_ACTIVE', $cooldownRes['error_code']);

        // Max verification attempts
        $this->assertFalse($manager->verify('9876543260', OtpPurpose::CUSTOMER_LOGIN, '000000')['success']);
        $this->assertFalse($manager->verify('9876543260', OtpPurpose::CUSTOMER_LOGIN, '000000')['success']);
        $lockedRes = $manager->verify('9876543260', OtpPurpose::CUSTOMER_LOGIN, '862486');
        $this->assertFalse($lockedRes['success']);

        // Expiry enforcement
        OtpVerification::where('phone', '9876543260')->update([
            'status' => 'pending',
            'attempts' => 0,
            'expires_at' => now()->subMinute(),
        ]);
        $expRes = $manager->verify('9876543260', OtpPurpose::CUSTOMER_LOGIN, '862486');
        $this->assertFalse($expRes['success']);
        $this->assertSame('OTP_EXPIRED', $expRes['error_code']);

        // OTP reuse prevention
        OtpVerification::where('phone', '9876543260')->update([
            'status' => 'pending',
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
        ]);
        $this->assertTrue($manager->verify('9876543260', OtpPurpose::CUSTOMER_LOGIN, '862486')['success']);
        $reuseRes = $manager->verify('9876543260', OtpPurpose::CUSTOMER_LOGIN, '862486');
        $this->assertFalse($reuseRes['success']);
        $this->assertSame('OTP_NOT_FOUND', $reuseRes['error_code']);
    }

    public function test_14_admin_otp_settings_authorization_and_secret_masking(): void
    {
        $customer = $this->createCustomer('9876543270');
        $partner = $this->createPartner('9876543271');

        $this->actingAs($customer)->get(route('admin.settings.otp-gateway'))->assertStatus(403);
        $this->actingAs($partner)->post(route('admin.settings.otp-gateway.save'), [])->assertStatus(403);

        $perm = Permission::firstOrCreate(['name' => 'settings.view'], ['display_name' => 'View Settings', 'module' => 'settings']);
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Admin']);
        $adminRole->permissions()->syncWithoutDetaching([$perm->id]);

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin.otp@example.com',
            'phone' => '9876543272',
            'role' => 'admin',
            'role_id' => $adminRole->id,
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);

        $this->actingAs($admin)->post(route('admin.settings.otp-gateway.save'), [
            'msg91_enabled' => '1',
            'msg91_auth_key' => 'real_secret_key_5678',
            'msg91_sender_id' => 'FNDEAL',
            'msg91_template_customer_registration' => 'TPL1',
            'msg91_template_customer_login' => 'TPL2',
            'msg91_template_partner_registration' => 'TPL3',
            'msg91_template_partner_login' => 'TPL4',
            'msg91_template_partner_agreement' => 'TPL5',
            'otp_expiry_minutes' => 5,
            'otp_resend_cooldown_seconds' => 60,
            'otp_max_attempts' => 5,
            'otp_max_resend_attempts' => 3,
        ])->assertRedirect();

        $page = $this->actingAs($admin)->get(route('admin.settings.otp-gateway'));
        $page->assertStatus(200);
        // Secret Auth Key must NEVER appear in plain text in HTML; masked tail must appear
        $page->assertDontSee('real_secret_key_5678');
        $page->assertSee('5678');
    }
}
