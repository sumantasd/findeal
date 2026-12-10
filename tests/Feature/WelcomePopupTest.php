<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WelcomePopupTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_popup_renders_for_guest_on_homepage_with_separate_routes(): void
    {
        $res = $this->get(route('home'));
        $res->assertStatus(200);
        $res->assertSee('id="findeal-welcome-popup-root"', false);
        $res->assertSee('Welcome to FINDEAL');
        $res->assertSee('How would you like to join us?');
        $res->assertSee(route('register.customer'));
        $res->assertSee(route('register.partner'));
        $res->assertSee(route('login'));
    }

    public function test_welcome_popup_is_hidden_on_auth_pages_and_for_authenticated_users_and_pending_leads(): void
    {
        $this->get(route('login'))->assertDontSee('id="findeal-welcome-popup-root"', false);
        $this->get(route('register.customer'))->assertDontSee('id="findeal-welcome-popup-root"', false);
        $this->get(route('register.partner'))->assertDontSee('id="findeal-welcome-popup-root"', false);

        // Active pending eligibility lead continuation must not be interrupted
        $this->withSession(['pending_eligibility_lead_id' => 999])
            ->get(route('home'))
            ->assertDontSee('id="findeal-welcome-popup-root"', false);

        // Authenticated customer must not see popup
        $customer = User::create([
            'name' => 'Cust',
            'email' => 'cust.pop@example.com',
            'phone' => '9876540001',
            'role' => 'customer',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);
        $this->actingAs($customer)
            ->get(route('home'))
            ->assertDontSee('id="findeal-welcome-popup-root"', false);

        // Authenticated partner must not see popup
        $partner = User::create([
            'name' => 'Prt',
            'email' => 'prt.pop@example.com',
            'phone' => '9876540002',
            'role' => 'partner',
            'status' => 'active',
            'password' => Hash::make('Password@123'),
        ]);
        $this->actingAs($partner)
            ->get(route('home'))
            ->assertDontSee('id="findeal-welcome-popup-root"', false);
    }
}
