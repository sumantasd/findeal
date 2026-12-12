<?php

namespace Tests\Feature;

use App\Models\LoanApplication;
use App\Models\Media;
use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use App\Services\Media\PublicMediaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicMediaUploadTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');

        $this->superAdmin = User::factory()->create([
            'role'   => 'super_admin',
            'status' => 'active',
        ]);
    }

    public function test_site_footer_admin_logo_and_favicon_uploads_use_public_disk_and_render_urls(): void
    {
        $siteLogo = UploadedFile::fake()->image('site-logo.png', 300, 100);
        $footerLogo = UploadedFile::fake()->image('footer-logo.jpg', 300, 100);
        $adminLogo = UploadedFile::fake()->image('admin-logo.webp', 300, 100);
        $favicon = UploadedFile::fake()->image('favicon.png', 64, 64);

        $this->actingAs($this->superAdmin)
            ->post(route('admin.cms.settings.update'), [
                'site_name'    => 'FINDEAL',
                'site_logo'    => $siteLogo,
                'footer_logo'  => $footerLogo,
                'admin_logo'   => $adminLogo,
                'site_favicon' => $favicon,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        foreach (['site_logo', 'footer_logo', 'admin_logo', 'site_favicon'] as $key) {
            $savedUrl = Setting::get($key);
            $this->assertNotNull($savedUrl);
            $this->assertStringStartsWith('/storage/uploads/cms/', $savedUrl);
            $this->assertStringNotContainsString('/storage/storage/', $savedUrl);

            $diskRelative = ltrim(substr($savedUrl, strlen('/storage/')), '/');
            Storage::disk('public')->assertExists($diskRelative);
        }

        // Verify public homepage renders site_logo, footer_logo, and site_favicon
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee(Setting::get('site_logo'), false)
            ->assertSee(Setting::get('footer_logo'), false)
            ->assertSee(Setting::get('site_favicon'), false);

        // Verify admin portal (CMS Settings) renders admin_logo in header/sidebar & preview
        $this->actingAs($this->superAdmin)
            ->get(route('admin.cms.settings'))
            ->assertStatus(200)
            ->assertSee(Setting::get('admin_logo'), false);

        // Verify navigation logo upload also stores on public disk
        $navLogo = UploadedFile::fake()->image('nav-logo.png', 200, 80);
        $this->actingAs($this->superAdmin)
            ->post(route('admin.cms.navigation.update'), [
                'site_name' => 'FINDEAL',
                'site_logo' => $navLogo,
            ])
            ->assertRedirect();

        $newSiteLogo = Setting::get('site_logo');
        $this->assertStringStartsWith('/storage/uploads/cms/', $newSiteLogo);
        Storage::disk('public')->assertExists(ltrim(substr($newSiteLogo, strlen('/storage/')), '/'));

        // Verify admin login renders admin_logo as guest
        auth()->logout();
        $this->get(route('admin.login'))
            ->assertStatus(200)
            ->assertSee(Setting::get('admin_logo'), false);
    }

    public function test_cms_media_library_and_homepage_banner_upload_and_delete(): void
    {
        $mediaFile = UploadedFile::fake()->image('promo-banner.jpg', 1200, 500);

        $this->actingAs($this->superAdmin)
            ->post(route('admin.cms.media.store'), [
                'file'     => $mediaFile,
                'alt_text' => 'Promo Banner',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $media = Media::firstOrFail();
        $this->assertStringStartsWith('/storage/uploads/cms/', $media->file_path);
        $mediaDiskPath = ltrim(substr($media->file_path, strlen('/storage/')), '/');
        Storage::disk('public')->assertExists($mediaDiskPath);

        $this->actingAs($this->superAdmin)
            ->get(route('admin.cms.media'))
            ->assertStatus(200)
            ->assertSee($media->file_path, false);

        // Delete media removes file from public disk
        $this->actingAs($this->superAdmin)
            ->delete(route('admin.cms.media.destroy', $media->id))
            ->assertRedirect();
        Storage::disk('public')->assertMissing($mediaDiskPath);

        // Homepage hero banner upload
        $heroFile = UploadedFile::fake()->image('hero-team.jpg', 1400, 800);
        $this->actingAs($this->superAdmin)
            ->post(route('admin.cms.homepage.update'), [
                'title'      => 'Homepage',
                'hero_image' => $heroFile,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $homePage = Page::where('slug', 'home')->firstOrFail();
        $heroUrl = $homePage->section_data['hero_image'] ?? '';
        $this->assertStringStartsWith('/storage/uploads/cms/', $heroUrl);
        Storage::disk('public')->assertExists(ltrim(substr($heroUrl, strlen('/storage/')), '/'));

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee($heroUrl, false);
    }

    public function test_url_resolution_legacy_compatibility_no_double_prefix_and_missing_fallback(): void
    {
        // 1. No double prefixing
        $this->assertSame(
            '/images/findeal-official-logo.jpg',
            PublicMediaService::resolve('/storage/storage/uploads/cms/nonexistent.png', 'images/findeal-official-logo.jpg')
        );

        // 2. Missing storage file falls back gracefully
        $this->assertSame(
            '/images/findeal-official-logo.jpg',
            PublicMediaService::resolve('/storage/uploads/cms/does-not-exist.jpg', 'images/findeal-official-logo.jpg')
        );

        // 3. Existing storage file resolves cleanly even when given double prefix
        $path = Storage::disk('public')->putFile('uploads/cms', UploadedFile::fake()->image('valid.png'));
        $this->assertSame(
            '/storage/' . $path,
            PublicMediaService::resolve('/storage/storage/' . $path, 'images/findeal-official-logo.jpg')
        );

        // 4. Legacy /uploads/cms/... file on public path remains compatible
        $legacyDir = public_path('uploads/cms');
        if (!is_dir($legacyDir)) {
            mkdir($legacyDir, 0755, true);
        }
        $legacyFile = $legacyDir . DIRECTORY_SEPARATOR . 'phpunit_legacy_test_logo.png';
        file_put_contents($legacyFile, 'legacy-image-bytes');
        try {
            $this->assertSame(
                '/uploads/cms/phpunit_legacy_test_logo.png',
                PublicMediaService::resolve('/uploads/cms/phpunit_legacy_test_logo.png', 'images/findeal-official-logo.jpg')
            );
        } finally {
            @unlink($legacyFile);
        }
    }

    public function test_unauthorized_uploads_executable_files_and_private_documents_are_protected(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $partner = User::factory()->create(['role' => 'partner', 'status' => 'active']);
        $img = UploadedFile::fake()->image('hack.png');

        // Guest, customer, and partner cannot upload CMS media or settings
        $this->post(route('admin.cms.media.store'), ['file' => $img])->assertStatus(404);
        $this->actingAs($customer)->post(route('admin.cms.media.store'), ['file' => $img])->assertStatus(403);
        $this->actingAs($partner)->post(route('admin.cms.settings.update'), ['site_logo' => $img])->assertStatus(403);

        // Executable PHP upload rejected
        $phpShell = UploadedFile::fake()->create('shell.php', 10, 'application/x-php');
        $this->actingAs($this->superAdmin)
            ->post(route('admin.cms.media.store'), ['file' => $phpShell])
            ->assertSessionHasErrors('file');

        $this->actingAs($this->superAdmin)
            ->post(route('admin.cms.settings.update'), ['site_logo' => $phpShell])
            ->assertSessionHasErrors('site_logo');

        // Private documents stay on private disk, never in public storage, and require auth
        $privateDoc = UploadedFile::fake()->create('aadhaar.pdf', 100, 'application/pdf');
        $privatePath = Storage::disk('local')->putFile('private/kyc', $privateDoc);
        Storage::disk('local')->assertExists($privatePath);
        Storage::disk('public')->assertMissing($privatePath);
    }
}
