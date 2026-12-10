<?php

namespace Tests\Feature;

use App\Http\Controllers\CustomerPortalController;
use App\Models\Customer;
use App\Models\LoanApplication;
use App\Models\LoanCategory;
use App\Models\Partner;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Otp\OtpPurpose;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerPortalCleanupTest extends TestCase
{
    use RefreshDatabase;

    private function createCustomer(string $phone = '9876591001'): array
    {
        $user = User::create([
            'name' => 'Customer Cleanup',
            'email' => "cust_{$phone}@example.com",
            'phone' => $phone,
            'role' => 'customer',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);
        $customer = Customer::create(['user_id' => $user->id, 'status' => 'active']);
        return [$user, $customer];
    }

    private function seedCategories(): array
    {
        $all = [
            ['name' => 'Salaried Personal Loan', 'slug' => 'personal-loan'],
            ['name' => 'Business Loan', 'slug' => 'business-loan'],
            ['name' => 'Commercial Loan', 'slug' => 'commercial-loan'],
            ['name' => 'MSME Loan', 'slug' => 'msme-loan'],
            ['name' => 'Working Capital Loan', 'slug' => 'working-capital-loan'],
            ['name' => 'Professional Loan', 'slug' => 'professional-loan'],
            ['name' => 'Doctor Loan', 'slug' => 'doctor-loan'],
            ['name' => 'Home Loan', 'slug' => 'home-loan'],
            ['name' => 'Loan Against Property', 'slug' => 'loan-against-property'],
            ['name' => 'Mortgage Loan', 'slug' => 'mortgage-loan'],
            ['name' => 'Loan Against Securities', 'slug' => 'loan-against-securities'],
            ['name' => 'Car Loan', 'slug' => 'car-loan'],
            ['name' => 'Used Car Loan', 'slug' => 'used-car-loan'],
            ['name' => 'Commercial Vehicle Loan', 'slug' => 'commercial-vehicle-loan'],
            // Disallowed for customer apply
            ['name' => 'Gold Loan', 'slug' => 'gold-loan'],
            ['name' => 'Two-Wheeler Loan', 'slug' => 'two-wheeler-loan'],
            ['name' => 'Education Loan', 'slug' => 'education-loan'],
        ];

        $models = [];
        foreach ($all as $item) {
            $models[$item['slug']] = LoanCategory::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'is_active' => true,
            ]);
        }
        return $models;
    }

    public function test_customer_registration_current_city_has_no_optional_label_and_works_empty_or_filled(): void
    {
        $page = $this->get(route('register.customer'));
        $page->assertStatus(200);
        $page->assertSee('Current City');
        $page->assertDontSee('Current City <span class="text-slate-400 font-semibold normal-case">(Optional)</span>', false);

        // Empty city succeeds
        $this->postJson(route('otp.send'), ['phone' => '9876591011', 'purpose' => OtpPurpose::CUSTOMER_REGISTRATION])->assertStatus(200);
        $this->postJson(route('register.customer.verify-otp'), ['name' => 'No City', 'phone' => '9876591011', 'otp_code' => '862486'])->assertStatus(200);
        $this->post(route('register.customer.store'), [
            'city' => '',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertRedirect(route('customer.dashboard'));
        $this->assertDatabaseHas('users', ['phone' => '9876591011']);

        // Filled city succeeds
        auth()->logout();
        $this->flushSession();
        $this->postJson(route('otp.send'), ['phone' => '9876591012', 'purpose' => OtpPurpose::CUSTOMER_REGISTRATION])->assertStatus(200);
        $this->postJson(route('register.customer.verify-otp'), ['name' => 'With City', 'phone' => '9876591012', 'otp_code' => '862486'])->assertStatus(200);
        $this->post(route('register.customer.store'), [
            'city' => 'Siliguri',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertRedirect(route('customer.dashboard'));
        $this->assertDatabaseHas('customers', ['city' => 'Siliguri']);
    }

    public function test_apply_for_loan_restricts_to_14_categories_and_rejects_disallowed_categories(): void
    {
        [$user] = $this->createCustomer('9876591002');
        $cats = $this->seedCategories();

        $res = $this->actingAs($user)->get(route('customer.apply'));
        $res->assertStatus(200);

        $viewCats = $res->viewData('categories');
        $this->assertCount(14, $viewCats);
        $this->assertSame(CustomerPortalController::ALLOWED_CUSTOMER_CATEGORY_SLUGS, $viewCats->pluck('slug')->all());
        $this->assertFalse($viewCats->contains('slug', 'gold-loan'));
        $this->assertFalse($viewCats->contains('slug', 'two-wheeler-loan'));

        // Backend rejects non-permitted category ID
        $badSubmit = $this->actingAs($user)->post(route('customer.apply.store'), [
            'category_id' => $cats['gold-loan']->id,
            'requested_amount' => 100000,
            'tenure_months' => 12,
        ]);
        $badSubmit->assertSessionHasErrors('category_id');

        // Permitted category succeeds
        $goodSubmit = $this->actingAs($user)->post(route('customer.apply.store'), [
            'category_id' => $cats['personal-loan']->id,
            'requested_amount' => 500000,
            'tenure_months' => 36,
            'action' => 'draft',
        ]);
        $goodSubmit->assertSessionHasNoErrors();
        $this->assertDatabaseHas('loan_applications', ['category_id' => $cats['personal-loan']->id]);
    }

    public function test_customer_dashboard_cleanup_removes_repayments_system_online_and_core_footer_and_updates_mobile_nav(): void
    {
        [$user, $customer] = $this->createCustomer('9876591003');
        $cats = $this->seedCategories();

        LoanApplication::create([
            'application_no' => 'APP-2026-TRACK1',
            'customer_id' => $customer->id,
            'category_id' => $cats['home-loan']->id,
            'requested_amount' => 2500000,
            'tenure_months' => 240,
            'status' => 'Under Review',
        ]);

        $dash = $this->actingAs($user)->get(route('customer.dashboard'));
        $dash->assertStatus(200);
        // Removed elements in Customer Portal
        $dash->assertDontSee('Repayment Schedule');
        $dash->assertDontSee('Upcoming EMI Repayment');
        $dash->assertDontSee('System Online');
        $dash->assertDontSee('FINDEAL Core v2.6');
        $dash->assertDontSee(route('customer.repayments'));

        // Official logo in mobile header & 4-item mobile bottom nav without Payments
        $dash->assertSee('findeal_logo.png');
        $dash->assertSeeInOrder(['Home', 'Apply', 'My Loans', 'Profile']);
        $dash->assertDontSee('Payments');

        // My Applications tracks real status
        $apps = $this->actingAs($user)->get(route('customer.applications.index'));
        $apps->assertStatus(200);
        $apps->assertSee('APP-2026-TRACK1');
        $apps->assertSee('Under Review');
        $apps->assertSee('Home Loan');
    }

    public function test_partner_and_admin_dashboards_remain_unaffected(): void
    {
        $partnerUser = User::create([
            'name' => 'Partner Unaffected',
            'email' => 'prt.unaffected@example.com',
            'phone' => '9876591004',
            'role' => 'partner',
            'code' => 'PRT-91004',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);
        Partner::create([
            'user_id' => $partnerUser->id,
            'partner_code' => 'PRT-91004',
            'company_name' => 'Partner Co',
            'business_type' => 'Financial Advisory',
            'status' => 'active',
        ]);

        $prtDash = $this->actingAs($partnerUser)->get(route('partner.dashboard'));
        $prtDash->assertStatus(200);
        $prtDash->assertSee('System Online');
        $prtDash->assertSee('FINDEAL Core v2.6');

        $perm = Permission::firstOrCreate(['name' => 'dashboard.view'], ['display_name' => 'Dashboard', 'module' => 'dashboard']);
        $role = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Admin']);
        $role->permissions()->syncWithoutDetaching([$perm->id]);

        $adminUser = User::create([
            'name' => 'Admin Unaffected',
            'email' => 'adm.unaffected@example.com',
            'phone' => '9876591005',
            'role' => 'admin',
            'role_id' => $role->id,
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);

        $admProfile = $this->actingAs($adminUser)->get(route('admin.profile'));
        $admProfile->assertStatus(200);
        $admProfile->assertSee('System Online');
        $admProfile->assertSee('FINDEAL Core v2.6');
    }
}
