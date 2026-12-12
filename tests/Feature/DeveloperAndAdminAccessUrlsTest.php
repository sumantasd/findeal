<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DeveloperAndAdminAccessUrlsTest extends TestCase
{
    use RefreshDatabase;

    protected function createDeveloperUser(): User
    {
        $dev = User::factory()->create([
            'role' => 'super_admin',
            'email' => 'owner.dev@findeal.test',
            'phone' => '9800000950',
            'status' => 'active',
            'password' => Hash::make('OwnerStrongPass@2026'),
        ]);
        config(['developer.user_ids' => [$dev->id]]);
        return $dev;
    }

    public function test_old_predictable_admin_and_developer_urls_are_closed(): void
    {
        foreach (['/admin/login', '/admin/developer', '/developer', '/dev', '/developer/login'] as $path) {
            $this->get($path)->assertStatus(404);
        }
    }

    public function test_developer_login_and_authorization_work_only_for_configured_user_id(): void
    {
        $dev = $this->createDeveloperUser();
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'email' => 'sa.other@findeal.test',
            'status' => 'active',
            'password' => Hash::make('AdminPass@2026'),
        ]);
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin.other@findeal.test',
            'status' => 'active',
            'password' => Hash::make('AdminPass@2026'),
        ]);
        $staff = User::factory()->create([
            'role' => 'employee',
            'email' => 'staff.other@findeal.test',
            'status' => 'active',
            'password' => Hash::make('StaffPass@2026'),
        ]);

        // Developer login page renders without public registration link
        $this->get(route('developer.login'))
            ->assertStatus(200)
            ->assertSee('Restricted Developer Sign In')
            ->assertDontSee(route('register.customer'));

        // Non-developers cannot log in via Developer URL even with valid passwords
        foreach ([$superAdmin, $admin, $staff] as $nonDev) {
            $this->post(route('developer.login'), [
                'email' => $nonDev->email,
                'password' => $nonDev->role === 'employee' ? 'StaffPass@2026' : 'AdminPass@2026',
            ])->assertSessionHasErrors('email');
            $this->assertGuest();

            // Even when authenticated, they cannot access Developer routes via the secret URL
            $this->actingAs($nonDev)
                ->get(route('admin.developer.dashboard'))
                ->assertStatus(403);
        }

        // Configured Developer can log in through the unique Developer URL
        $this->post(route('developer.login'), [
            'email' => $dev->email,
            'password' => 'OwnerStrongPass@2026',
        ])->assertRedirect(route('admin.developer.dashboard'));

        $this->assertAuthenticatedAs($dev);
        $this->get(route('admin.developer.dashboard'))
            ->assertStatus(200)
            ->assertSee('Developer Data Management');
    }

    public function test_admin_and_super_admin_login_via_unique_admin_url_and_no_secret_paths_exposed(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'email' => 'sa.portal@findeal.test',
            'status' => 'active',
            'password' => Hash::make('AdminPass@2026'),
        ]);

        $adminPath = config('developer.admin_access_path');
        $devPath = config('developer.developer_access_path');
        $this->assertNotEmpty($adminPath);
        $this->assertNotEmpty($devPath);

        // Public homepage does not expose secret Admin or Developer paths
        $homeHtml = $this->get(route('home'))->assertStatus(200)->getContent();
        $this->assertStringNotContainsString($adminPath, (string) $homeHtml);
        $this->assertStringNotContainsString($devPath, (string) $homeHtml);

        // Admin login page renders without Developer links
        $this->get(route('admin.login'))
            ->assertStatus(200)
            ->assertDontSee($devPath);

        $this->post(route('admin.login'), [
            'email' => $superAdmin->email,
            'password' => 'AdminPass@2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($superAdmin);
    }

    public function test_developer_login_rate_limiting_blocks_brute_force(): void
    {
        $dev = $this->createDeveloperUser();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('developer.login'), [
                'email' => $dev->email,
                'password' => 'WrongPassword' . $i,
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('developer.login'), [
            'email' => $dev->email,
            'password' => 'OwnerStrongPass@2026',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_id_only_developer_authorization_invariants(): void
    {
        $dev = $this->createDeveloperUser();

        // 5. User with matching/similar email or different ID is denied even if super_admin
        $otherUser = User::factory()->create([
            'role' => 'super_admin',
            'email' => 'impostor@findeal.test',
            'status' => 'active',
        ]);
        $this->assertFalse($otherUser->isDeveloper());
        $this->actingAs($otherUser)->get(route('admin.developer.dashboard'))->assertStatus(403);

        // 6. Changing configured Developer user's email does NOT revoke Developer access
        $dev->update(['email' => 'new.owner.email@findeal.test']);
        $this->assertTrue($dev->fresh()->isDeveloper());
        $this->actingAs($dev->fresh())->get(route('admin.developer.dashboard'))->assertStatus(200);

        // 7a. Inactive Developer account is denied
        $dev->update(['status' => 'suspended']);
        $this->assertFalse($dev->fresh()->isDeveloper());
        $this->actingAs($dev->fresh())->get(route('admin.developer.dashboard'))->assertStatus(302);

        // 7b. Trashed Developer account is denied
        $dev->update(['status' => 'active']);
        $dev->delete();
        $this->assertFalse($dev->fresh()->isDeveloper());

        // 8. Route caching compiles cleanly with config-driven Admin & Developer paths
        $this->artisan('route:cache')->assertExitCode(0);
        $this->artisan('route:clear')->assertExitCode(0);
    }

    public function test_unauthenticated_guests_receive_404_on_admin_routes_without_exposing_login_url(): void
    {
        $adminPath = config('developer.admin_access_path');

        // Guest requests to /admin/dashboard and other protected /admin/* routes return 404
        foreach ([
            '/admin/dashboard',
            '/admin/users',
            '/admin/settings/backup-status',
            '/admin/franchise',
            '/admin/backup',
            '/admin/login',
        ] as $path) {
            $response = $this->get($path);
            $response->assertStatus(404);
            $this->assertStringNotContainsString($adminPath, (string) $response->getContent());
        }

        // Authenticated Admin & Super Admin access succeeds
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $superAdmin = User::factory()->create(['role' => 'super_admin', 'status' => 'active']);

        $this->actingAs($admin)->get('/admin/profile')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/admin/profile')->assertStatus(200);
        $this->actingAs($superAdmin)->get(route('admin.franchise.index'))->assertStatus(200);

        // Customer, Partner, and Staff are denied
        $customer = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $partner = User::factory()->create(['role' => 'partner', 'status' => 'active']);
        $staff = User::factory()->create(['role' => 'employee', 'status' => 'active']);

        foreach ([$customer, $partner, $staff] as $nonAdmin) {
            $status = $this->actingAs($nonAdmin)->get('/admin/dashboard')->status();
            $this->assertTrue(in_array($status, [302, 403], true));
        }

        // Unique Admin login route still works
        auth()->logout();
        $this->get(route('admin.login'))->assertStatus(200);
    }
}
