<?php

namespace Tests\Feature;

use App\Models\ApplicationDocument;
use App\Models\Customer;
use App\Models\LoanApplication;
use App\Models\LoanCategory;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerLoanApplicationCorrectionsTest extends TestCase
{
    use RefreshDatabase;

    private function createCustomerAndCategory(): array
    {
        $user = User::create([
            'name' => 'Verified Applicant',
            'email' => 'verified.app@example.com',
            'phone' => '9876588001',
            'role' => 'customer',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);
        $customer = Customer::create(['user_id' => $user->id, 'status' => 'active']);
        $category = LoanCategory::create([
            'name' => 'Salaried Personal Loan',
            'slug' => 'personal-loan',
            'is_active' => true,
        ]);

        return [$user, $customer, $category];
    }

    public function test_step_2_shows_readonly_identity_and_editable_pan_city_state_and_no_optional_emi_label(): void
    {
        [$user] = $this->createCustomerAndCategory();

        $res = $this->actingAs($user)->get(route('customer.apply'));
        $res->assertStatus(200);
        $res->assertDontSee('Pending KYC');
        $res->assertSee('name="pan_number"', false);
        $res->assertSee('name="city"', false);
        $res->assertSee('name="state"', false);
        $res->assertDontSee('Existing Monthly EMI Obligations (₹) (Optional)');
        $res->assertDontSee('(0 if none)');
    }

    public function test_validation_rejects_invalid_pan_missing_company_below_min_income_and_missing_documents(): void
    {
        [$user, , $category] = $this->createCustomerAndCategory();

        $res = $this->actingAs($user)->post(route('customer.apply.store'), [
            'category_id' => $category->id,
            'requested_amount' => 500000,
            'tenure_months' => 36,
            'pan_number' => 'INVALIDPAN',
            'city' => '',
            'state' => '',
            'employment_type' => '',
            'company_name' => '',
            'monthly_income' => 14999,
            'action' => 'submit',
        ]);

        $res->assertSessionHasErrors([
            'pan_number',
            'city',
            'state',
            'employment_type',
            'company_name',
            'monthly_income',
            'pan_file',
            'aadhaar_file',
            'income_proof',
            'bank_statement',
        ]);
        $this->assertDatabaseCount('loan_applications', 0);
    }

    public function test_valid_submission_with_15000_income_blank_emi_and_all_4_documents_succeeds(): void
    {
        Storage::fake('local');
        [$user, $customer, $category] = $this->createCustomerAndCategory();

        $res = $this->actingAs($user)->post(route('customer.apply.store'), [
            'category_id' => $category->id,
            'requested_amount' => 500000,
            'tenure_months' => 36,
            'pan_number' => 'abcde1234f',
            'city' => 'Siliguri',
            'state' => 'West Bengal',
            'employment_type' => 'Salaried',
            'company_name' => 'Tech Corp India',
            'monthly_income' => 15000,
            'existing_emi' => '',
            'pan_file' => UploadedFile::fake()->create('pan.pdf', 100, 'application/pdf'),
            'aadhaar_file' => UploadedFile::fake()->create('aadhaar.pdf', 100, 'application/pdf'),
            'income_proof' => UploadedFile::fake()->create('salary.pdf', 100, 'application/pdf'),
            'bank_statement' => UploadedFile::fake()->create('bank.pdf', 100, 'application/pdf'),
            'action' => 'submit',
        ]);

        $res->assertSessionHasNoErrors();
        $app = LoanApplication::first();
        $this->assertNotNull($app);
        $this->assertSame('Submitted', $app->status);
        $this->assertSame('ABCDE1234F', $app->loan_details['pan_number']);
        $this->assertSame('Siliguri', $app->loan_details['city']);
        $this->assertSame('West Bengal', $app->loan_details['state']);
        $this->assertSame('Tech Corp India', $app->loan_details['company_name']);
        $this->assertEquals(0, $app->loan_details['existing_emi']);

        $customer->refresh();
        $this->assertSame('ABCDE1234F', $customer->pan_number);
        $this->assertSame('Siliguri', $customer->city);
        $this->assertSame('West Bengal', $customer->state);

        $this->assertSame(4, ApplicationDocument::where('application_id', $app->id)->count());
    }

    public function test_admin_can_update_minimum_income_threshold_and_employment_types(): void
    {
        Setting::clearCache();
        $perm = Permission::firstOrCreate(['name' => 'settings.view'], ['display_name' => 'View Settings', 'module' => 'settings']);
        $role = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Admin']);
        $role->permissions()->syncWithoutDetaching([$perm->id]);

        $admin = User::create([
            'name' => 'Admin Config',
            'email' => 'adm.policy@example.com',
            'phone' => '9876588002',
            'role' => 'admin',
            'role_id' => $role->id,
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);

        $this->actingAs($admin)->post(route('admin.settings.configuration.save'), [
            '_group' => 'general',
            'customer_min_monthly_income' => '25000',
            'customer_employment_types' => "Salaried\nFreelancer",
        ])->assertRedirect();

        [$user, , $category] = $this->createCustomerAndCategory();

        // ₹20,000 is now rejected because admin raised threshold to ₹25,000
        $res = $this->actingAs($user)->post(route('customer.apply.store'), [
            'category_id' => $category->id,
            'requested_amount' => 300000,
            'tenure_months' => 24,
            'pan_number' => 'ABCDE1234F',
            'city' => 'Siliguri',
            'state' => 'West Bengal',
            'employment_type' => 'Freelancer',
            'company_name' => 'Independent Studio',
            'monthly_income' => 20000,
            'action' => 'submit',
        ]);

        $res->assertSessionHasErrors('monthly_income');
        $res->assertSessionDoesntHaveErrors('employment_type');
    }
}
