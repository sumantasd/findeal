<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Customer;
use App\Models\Partner;
use App\Models\Employee;
use App\Models\CustomerDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalAuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /** @test */
    public function public_pages_load_successfully()
    {
        $routes = [
            '/',
            '/loans/personal-loan',
            '/compare-loans',
            '/calculators',
            '/resources',
            '/partner-with-us',
            '/contact',
            '/login',
            '/register',
        ];

        foreach ($routes as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }
    }

    /** @test */
    public function customer_is_redirected_to_customer_dashboard()
    {
        $user = User::where('role', 'customer')->first();
        $response = $this->actingAs($user)->get('/login');
        $response->assertRedirect('/customer/dashboard');
    }

    /** @test */
    public function dsa_partner_is_redirected_to_partner_dashboard()
    {
        $user = User::where('role', 'partner')->first();
        $response = $this->actingAs($user)->get('/login');
        $response->assertRedirect('/partner/dashboard');
    }

    /** @test */
    public function employee_is_redirected_to_employee_dashboard()
    {
        $user = User::where('role', 'employee')->first();
        $response = $this->actingAs($user)->get('/login');
        $response->assertRedirect('/employee/dashboard');
    }

    /** @test */
    public function admin_is_redirected_to_admin_dashboard()
    {
        $user = User::where('role', 'admin')->first();
        $response = $this->actingAs($user)->get('/login');
        $response->assertRedirect('/admin/dashboard');
    }

    /** @test */
    public function customer_cannot_access_admin_panel()
    {
        $user = User::where('role', 'customer')->first();
        $response = $this->actingAs($user)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    /** @test */
    public function partner_cannot_access_customer_portal()
    {
        $user = User::where('role', 'partner')->first();
        $response = $this->actingAs($user)->get('/customer/dashboard');
        $response->assertStatus(403);
    }

    /** @test */
    public function employee_cannot_access_admin_users_page()
    {
        $user = User::where('role', 'employee')->first();
        $response = $this->actingAs($user)->get('/admin/users');
        $response->assertStatus(403);
    }

    /** @test */
    public function unauthorized_customer_cannot_download_other_customer_documents()
    {
        $customer1User = User::where('role', 'customer')->first();
        
        $customer2User = User::create([
            'name' => 'Other Customer',
            'email' => 'other@customer.com',
            'phone' => '9998887770',
            'role' => 'customer',
            'password' => bcrypt('password'),
        ]);
        $customer2 = Customer::create(['user_id' => $customer2User->id]);

        $doc = CustomerDocument::create([
            'customer_id' => $customer2->id,
            'document_type' => 'PAN Card',
            'document_name' => 'pan.pdf',
            'file_path' => 'private/customer_docs/test.pdf',
        ]);

        $response = $this->actingAs($customer1User)->get(route('documents.customer.download', $doc->id));
        $response->assertStatus(403);
    }
}
