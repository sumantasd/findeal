<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileDropdownMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_partner_dashboard_dropdown_has_exact_items_and_no_public_website_link(): void
    {
        $user = User::create([
            'name' => 'Partner Dropdown User',
            'email' => 'partner.dd@example.com',
            'phone' => '9876548001',
            'role' => 'partner',
            'code' => 'PRT-80001',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);
        Partner::create([
            'user_id' => $user->id,
            'partner_code' => 'PRT-80001',
            'company_name' => 'Test Partner Co',
            'business_type' => 'Financial Advisory',
            'status' => 'active',
        ]);

        $res = $this->actingAs($user)->get(route('partner.dashboard'));
        $res->assertStatus(200);
        $res->assertSeeInOrder([
            'My Partner Profile',
            'KYC Verification',
            'Commission Ledger',
            'Helpdesk &amp; Support',
            'Sign Out',
        ], false);
        $res->assertDontSee('View Public Website');
    }

    public function test_customer_dashboard_dropdown_has_customer_items_and_no_public_website_link(): void
    {
        $user = User::create([
            'name' => 'Customer Dropdown User',
            'email' => 'customer.dd@example.com',
            'phone' => '9876548002',
            'role' => 'customer',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);
        Customer::create([
            'user_id' => $user->id,
            'status' => 'active',
        ]);

        $res = $this->actingAs($user)->get(route('customer.dashboard'));
        $res->assertStatus(200);
        $res->assertSeeInOrder([
            'My Customer Profile',
            'KYC Verification',
            'My Applications',
            'Security Settings',
            'Helpdesk &amp; Support',
            'Sign Out',
        ], false);
        $res->assertDontSee('View Public Website');
        $res->assertDontSee('My Partner Profile');
        $res->assertDontSee('Commission Ledger');
    }
}
