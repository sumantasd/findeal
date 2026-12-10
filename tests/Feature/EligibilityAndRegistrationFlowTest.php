<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\LoanApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EligibilityAndRegistrationFlowTest extends TestCase
{
    use RefreshDatabase;

    private function validPayloads(): array
    {
        return [
            'salaried-personal-loan' => [
                'category_key' => 'salaried-personal-loan',
                'requested_amount' => '500000',
                'tenure_years' => '5',
                'phone' => '9876543210',
            ],
            'home-loan' => [
                'category_key' => 'home-loan',
                'requested_amount' => '2500000',
                'tenure_years' => '20',
                'phone' => '9876543211',
            ],
            'professional-loan' => [
                'category_key' => 'professional-loan',
                'requested_amount' => '1000000',
                'tenure_years' => '5',
                'phone' => '9876543212',
            ],
            'business-loan' => [
                'category_key' => 'business-loan',
                'requested_amount' => '1000000',
                'tenure_years' => '3',
                'phone' => '9876543213',
            ],
            'new-car-loan' => [
                'category_key' => 'new-car-loan',
                'requested_amount' => '800000',
                'tenure_years' => '5',
                'phone' => '9876543214',
            ],
            'used-car-loan' => [
                'category_key' => 'used-car-loan',
                'requested_amount' => '400000',
                'tenure_years' => '4',
                'phone' => '9876543215',
            ],
        ];
    }

    public function test_guest_submits_salaried_personal_loan_saves_lead_first_then_registers_and_sees_optional_continue(): void
    {
        $payload = $this->validPayloads()['salaried-personal-loan'];

        $response = $this->post(route('public.eligibility.submit'), $payload);
        $response->assertRedirect(route('register.customer'));

        $this->assertDatabaseCount('leads', 1);
        $lead = Lead::first();
        $this->assertSame('Homepage Eligibility Form', $lead->source);
        $this->assertSame('pending_auth', $lead->auth_status);
        $this->assertNull($lead->customer_id);
        $this->assertSame('Salaried Personal Loan', $lead->form_payload['category_label']);
        $this->assertNotNull($lead->claim_token);

        $this->postJson(route('otp.send'), [
            'phone' => '9876543210',
            'purpose' => 'customer_registration',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->postJson(route('register.customer.verify-otp'), [
            'name' => 'Rahul Sharma',
            'phone' => '9876543210',
            'otp_code' => '862486',
        ])->assertStatus(200);

        // Register on dedicated customer registration route -> lands on Customer Dashboard (application optional)
        $regResponse = $this->post(route('register.customer.store'), [
            'name' => 'Rahul Sharma',
            'email' => 'rahul@example.com',
            'phone' => '9876543210',
            'city' => 'Siliguri',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $lead->refresh();
        $this->assertNotNull($lead->customer_id);
        $this->assertNotNull($lead->loan_application_id);
        $this->assertSame('registered', $lead->auth_status);
        $this->assertNull($lead->claim_token);

        $regResponse->assertRedirect(route('customer.dashboard'));

        $dashRes = $this->get(route('customer.dashboard'));
        $dashRes->assertStatus(200);
        $dashRes->assertSee($lead->lead_code);
        $dashRes->assertSee('Continue Loan Application');
        $dashRes->assertSee(route('customer.apply', ['draft_id' => $lead->loan_application_id]));

        $draft = LoanApplication::find($lead->loan_application_id);
        $this->assertNotNull($draft);
        $this->assertSame('Draft', $draft->status);
    }

    public function test_guest_submits_lead_then_logs_in_as_existing_customer_and_preserves_lead(): void
    {
        $user = User::create([
            'name' => 'Existing Customer',
            'email' => 'existing.login@example.com',
            'phone' => '9876501111',
            'role' => 'customer',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);
        $customer = Customer::create(['user_id' => $user->id, 'status' => 'active']);

        $this->post(route('public.eligibility.submit'), $this->validPayloads()['used-car-loan'])
            ->assertRedirect(route('register.customer'));

        $lead = Lead::first();
        $this->assertSame('Used Car Loan', $lead->form_payload['category_label']);

        $loginRes = $this->post(route('login'), [
            'email' => 'existing.login@example.com',
            'password' => 'Password@123',
        ]);

        $lead->refresh();
        $this->assertSame($customer->id, $lead->customer_id);
        $this->assertSame('authenticated', $lead->auth_status);
        $loginRes->assertRedirect(route('customer.dashboard'));
    }

    public function test_all_six_loan_categories_validate_and_persist_correctly(): void
    {
        foreach ($this->validPayloads() as $categoryKey => $payload) {
            $this->flushSession();
            $res = $this->post(route('public.eligibility.submit'), $payload);
            $res->assertRedirect(route('register.customer'));

            $lead = Lead::where('phone', $payload['phone'])->first();
            $this->assertNotNull($lead, "Lead not saved for {$categoryKey}");
            $this->assertSame($categoryKey, $lead->form_payload['category_key']);
            $this->assertSame((float) $payload['requested_amount'], (float) $lead->requested_amount);
            $this->assertSame((int) $payload['tenure_years'], (int) $lead->tenure_years);
        }

        $this->assertDatabaseCount('leads', 6);
    }

    public function test_authenticated_customer_submits_eligibility_and_skips_registration(): void
    {
        $user = User::create([
            'name' => 'Existing Customer',
            'email' => 'existing@example.com',
            'phone' => '9876500001',
            'role' => 'customer',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);
        $customer = Customer::create(['user_id' => $user->id, 'status' => 'active']);

        $res = $this->actingAs($user)->post(route('public.eligibility.submit'), $this->validPayloads()['home-loan']);

        $lead = Lead::first();
        $this->assertNotNull($lead);
        $this->assertSame($customer->id, $lead->customer_id);
        $this->assertSame('authenticated', $lead->auth_status);
        $this->assertNotNull($lead->loan_application_id);

        $res->assertRedirect(route('customer.dashboard'));
    }

    public function test_separate_partner_and_customer_registration_enforce_strict_role_separation(): void
    {
        $this->postJson(route('otp.send'), [
            'phone' => '9876500002',
            'purpose' => 'partner_registration',
        ])->assertStatus(200);

        $partnerRes = $this->post(route('register.partner.store'), [
            'name' => 'Ankit Verma',
            'company_name' => 'Verma Advisory',
            'business_type' => 'Financial Advisory',
            'city' => 'Kolkata',
            'email' => 'ankit.partner@example.com',
            'phone' => '9876500002',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'otp_code' => '862486',
        ]);
        $partnerRes->assertRedirect(route('register.partner', ['step' => 4]));
        $partnerUser = User::where('email', 'ankit.partner@example.com')->first();
        $this->assertSame('partner', $partnerUser->role);
        $this->assertDatabaseHas('partners', [
            'user_id' => $partnerUser->id,
            'company_name' => 'Verma Advisory',
            'franchise_status' => 'pending_verification',
            'partner_code' => null,
        ]);
        $this->assertDatabaseMissing('customers', ['user_id' => $partnerUser->id]);
        $this->actingAs($partnerUser)->get(route('partner.dashboard'))->assertRedirect(route('partner.application-status'));

        $this->actingAs($partnerUser)->get(route('customer.apply'))->assertStatus(403);

        auth()->logout();
        $this->postJson(route('otp.send'), [
            'phone' => '9876500003',
            'purpose' => 'customer_registration',
        ])->assertStatus(200);

        $this->postJson(route('register.customer.verify-otp'), [
            'name' => 'Priya Sen',
            'phone' => '9876500003',
            'otp_code' => '862486',
        ])->assertStatus(200);

        $custRes = $this->post(route('register.customer.store'), [
            'role' => 'partner',
            'name' => 'Priya Sen',
            'email' => 'priya.cust@example.com',
            'phone' => '9876500003',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);
        $custRes->assertRedirect(route('customer.dashboard'));
        $custUser = User::where('email', 'priya.cust@example.com')->first();
        $this->assertSame('customer', $custUser->role);
        $this->assertDatabaseHas('customers', ['user_id' => $custUser->id]);
        $this->assertDatabaseMissing('partners', ['user_id' => $custUser->id]);
    }

    public function test_security_prevents_cross_session_lead_claim_duplicate_submit_and_invalid_lead_creation(): void
    {
        $badRes = $this->post(route('public.eligibility.submit'), [
            'category_key' => 'salaried-personal-loan',
            'phone' => '12345',
        ]);
        $badRes->assertSessionHasErrors(['phone', 'requested_amount']);
        $this->assertDatabaseCount('leads', 0);

        $payload = $this->validPayloads()['business-loan'];
        $this->post(route('public.eligibility.submit'), $payload)->assertRedirect(route('register.customer'));
        $this->post(route('public.eligibility.submit'), $payload)->assertRedirect(route('register.customer'));
        $this->assertDatabaseCount('leads', 1);

        $lead = Lead::first();

        $this->flushSession();
        $this->postJson(route('otp.send'), [
            'phone' => '9876500099',
            'purpose' => 'customer_registration',
        ])->assertStatus(200);

        $this->postJson(route('register.customer.verify-otp'), [
            'name' => 'Attacker User',
            'phone' => '9876500099',
            'otp_code' => '862486',
        ])->assertStatus(200);

        $this->post(route('register.customer.store'), [
            'name' => 'Attacker User',
            'email' => 'attacker@example.com',
            'phone' => '9876500099',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertRedirect(route('customer.dashboard'));

        $lead->refresh();
        $this->assertNull($lead->customer_id);
        $this->assertSame('pending_auth', $lead->auth_status);
    }
}
