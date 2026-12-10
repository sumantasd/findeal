<?php

namespace Tests\Feature;

use App\Models\OtpVerification;
use App\Models\User;
use App\Services\Otp\OtpPurpose;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TwoStepCustomerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_two_step_customer_registration_without_email_succeeds_and_redirects_to_dashboard(): void
    {
        $this->postJson(route('otp.send'), [
            'phone' => '9876511111',
            'purpose' => OtpPurpose::CUSTOMER_REGISTRATION,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->postJson(route('register.customer.verify-otp'), [
            'name' => 'Mobile Only User',
            'phone' => '9876511111',
            'otp_code' => '862486',
        ])->assertStatus(200)->assertJson(['success' => true, 'verified_phone' => '9876511111']);

        $res = $this->post(route('register.customer.store'), [
            'email' => '',
            'city' => 'Siliguri',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $res->assertRedirect(route('customer.dashboard'));
        $user = User::where('phone', '9876511111')->first();
        $this->assertNotNull($user);
        $this->assertNull($user->email);
        $this->assertSame('customer', $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_two_step_customer_registration_with_email_and_multiple_null_emails_allowed(): void
    {
        // First user with no email
        User::create([
            'name' => 'No Email 1',
            'email' => null,
            'phone' => '9876511101',
            'role' => 'customer',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);

        // Second user with valid email
        $this->postJson(route('otp.send'), [
            'phone' => '9876511122',
            'purpose' => OtpPurpose::CUSTOMER_REGISTRATION,
        ])->assertStatus(200);

        $this->postJson(route('register.customer.verify-otp'), [
            'name' => 'Email User',
            'phone' => '9876511122',
            'otp_code' => '862486',
        ])->assertStatus(200);

        $this->post(route('register.customer.store'), [
            'email' => 'email.user@example.com',
            'city' => 'Kolkata',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertRedirect(route('customer.dashboard'));

        $this->assertDatabaseHas('users', ['phone' => '9876511122', 'email' => 'email.user@example.com']);
    }

    public function test_step_two_cannot_be_accessed_without_verified_otp(): void
    {
        $res = $this->post(route('register.customer.store'), [
            'name' => 'Bypass Attempt',
            'phone' => '9876511133',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $res->assertRedirect(route('register.customer'));
        $res->assertSessionHasErrors('otp_code');
        $this->assertDatabaseMissing('users', ['phone' => '9876511133']);
    }

    public function test_invalid_mobile_invalid_otp_expired_otp_and_cooldown_are_enforced(): void
    {
        // Invalid mobile
        $this->postJson(route('otp.send'), [
            'phone' => '12345',
            'purpose' => OtpPurpose::CUSTOMER_REGISTRATION,
        ])->assertStatus(422);

        // Send valid OTP
        $this->postJson(route('otp.send'), [
            'phone' => '9876511144',
            'purpose' => OtpPurpose::CUSTOMER_REGISTRATION,
        ])->assertStatus(200);

        // Cooldown enforced
        $this->postJson(route('otp.send'), [
            'phone' => '9876511144',
            'purpose' => OtpPurpose::CUSTOMER_REGISTRATION,
        ])->assertStatus(422)->assertJson(['error_code' => 'COOLDOWN_ACTIVE']);

        // Invalid OTP
        $this->postJson(route('register.customer.verify-otp'), [
            'name' => 'Test User',
            'phone' => '9876511144',
            'otp_code' => '000000',
        ])->assertStatus(422);

        // Expired OTP
        OtpVerification::where('phone', '9876511144')->update(['expires_at' => now()->subMinute()]);
        $this->postJson(route('register.customer.verify-otp'), [
            'name' => 'Test User',
            'phone' => '9876511144',
            'otp_code' => '862486',
        ])->assertStatus(422);
    }

    public function test_verified_mobile_tampering_and_password_confirmation_and_duplicate_mobile(): void
    {
        // Duplicate mobile already registered
        User::create([
            'name' => 'Existing User',
            'email' => null,
            'phone' => '9876511155',
            'role' => 'customer',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);

        $this->postJson(route('otp.send'), [
            'phone' => '9876511155',
            'purpose' => OtpPurpose::CUSTOMER_REGISTRATION,
        ])->assertStatus(422);

        // Verify a fresh number
        $this->postJson(route('otp.send'), [
            'phone' => '9876511166',
            'purpose' => OtpPurpose::CUSTOMER_REGISTRATION,
        ])->assertStatus(200);

        $this->postJson(route('register.customer.verify-otp'), [
            'name' => 'Tamper Check',
            'phone' => '9876511166',
            'otp_code' => '862486',
        ])->assertStatus(200);

        // Password confirmation mismatch
        $this->post(route('register.customer.store'), [
            'password' => 'Password@123',
            'password_confirmation' => 'WrongPassword@123',
        ])->assertSessionHasErrors('password');

        // Tampered phone in Step 2 invalidates verified session and rejects
        $tamperRes = $this->post(route('register.customer.store'), [
            'phone' => '9876599999',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);
        $tamperRes->assertRedirect(route('register.customer'));
        $tamperRes->assertSessionHasErrors('phone');
        $this->assertDatabaseMissing('users', ['phone' => '9876599999']);
        $this->assertDatabaseMissing('users', ['phone' => '9876511166']);
    }
}
