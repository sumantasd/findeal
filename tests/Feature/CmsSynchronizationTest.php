<?php

namespace Tests\Feature;

use App\Models\LoanCategory;
use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsSynchronizationTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->superAdmin = User::factory()->create([
            'role'   => 'super_admin',
            'status' => 'active',
        ]);
    }

    public function test_homepage_cms_fields_and_seo_metadata_synchronize_to_public_home(): void
    {
        $this->actingAs($this->superAdmin)
            ->post(route('admin.cms.homepage.update'), [
                'title'            => 'Homepage',
                'meta_title'       => 'Custom FINDEAL Home SEO Title',
                'meta_description' => 'Custom FINDEAL Home SEO Description for borrowers.',
                'sections'         => [
                    'hero_eyebrow'     => 'CUSTOM EYEBROW',
                    'main_heading_l1'  => 'Custom Heading Line 1',
                    'main_heading_l2'  => 'Custom Heading Line 2',
                    'subtitle'         => 'Custom dynamic homepage subtitle synced from CMS.',
                    'hero_card2_sub'   => 'Custom 24-hour workflow',
                    'hero_card3_sub'   => 'Custom advisor desk',
                    'hero_card4_sub'   => 'Custom encrypted vault',
                    'hero_badge_title' => 'Trusted by 50,000+ Indians',
                    'hero_badge_sub'   => 'Across 28 states & UTs',
                ],
            ])
            ->assertRedirect();

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('<title>Custom FINDEAL Home SEO Title</title>', false)
            ->assertSee('Custom FINDEAL Home SEO Description for borrowers.')
            ->assertSee('Custom dynamic homepage subtitle synced from CMS.')
            ->assertSee('Custom 24-hour workflow')
            ->assertSee('Custom advisor desk')
            ->assertSee('Custom encrypted vault')
            ->assertSee('Trusted by 50,000+ Indians')
            ->assertSee('Across 28 states &amp; UTs', false);
    }

    public function test_about_contact_legal_pages_banner_image_and_unpublished_behaviour(): void
    {
        $bannerFile = Storage::disk('public')->putFile('uploads/cms', UploadedFile::fake()->image('cms-banner.jpg', 1200, 400));
        $bannerUrl = '/storage/' . $bannerFile;

        $about = Page::create([
            'title'            => 'About Us',
            'slug'             => 'about-us',
            'meta_title'       => 'About CMS Title',
            'meta_description' => 'About CMS Meta Desc',
            'meta_keywords'    => 'findeal, about, loans',
            'is_published'     => true,
            'content'          => json_encode([
                'main_heading' => 'Dynamic About Heading',
                'subtitle'     => 'Dynamic About Subtitle from CMS.',
                'banner_image' => $bannerUrl,
                'body_text'    => 'Dynamic About body paragraph synchronized from Admin.',
            ]),
        ]);

        $this->get(route('public.about-us'))
            ->assertStatus(200)
            ->assertSee('<title>About CMS Title</title>', false)
            ->assertSee('About CMS Meta Desc')
            ->assertSee('findeal, about, loans')
            ->assertSee('Dynamic About Heading')
            ->assertSee('Dynamic About Subtitle from CMS.')
            ->assertSee($bannerUrl, false)
            ->assertSee('Dynamic About body paragraph synchronized from Admin.');

        // Contact page sync
        $contact = Page::create([
            'title'        => 'Contact Us',
            'slug'         => 'contact',
            'is_published' => true,
            'content'      => json_encode([
                'main_heading' => 'Reach FINDEAL Support',
                'subtitle'     => 'Dynamic Contact Subtitle.',
                'body_text'    => 'Dynamic Contact guidance text.',
            ]),
        ]);
        $this->get(route('public.contact'))
            ->assertStatus(200)
            ->assertSee('Reach FINDEAL Support')
            ->assertSee('Dynamic Contact Subtitle.')
            ->assertSee('Dynamic Contact guidance text.');

        // Legal page sync
        Page::create([
            'title'        => 'Privacy Policy',
            'slug'         => 'privacy-policy',
            'meta_title'   => 'Privacy CMS Title',
            'is_published' => true,
            'content'      => json_encode([
                'main_heading' => 'Updated Privacy Policy Heading',
                'subtitle'     => 'Updated Feb 2026',
                'body_text'    => 'Updated Privacy Policy CMS clause.',
            ]),
        ]);
        $this->get(route('public.privacy-policy'))
            ->assertStatus(200)
            ->assertSee('<title>Privacy CMS Title</title>', false)
            ->assertSee('Updated Privacy Policy Heading')
            ->assertSee('Updated Feb 2026')
            ->assertSee('Updated Privacy Policy CMS clause.');

        // Unpublished page returns 404
        $about->update(['is_published' => false]);
        $this->get(route('public.about-us'))->assertStatus(404);
    }

    public function test_header_footer_settings_missing_content_fallback_and_dynamic_pages(): void
    {
        // Missing CMS Page rows use safe frontend defaults
        $this->get(route('public.disclaimer'))
            ->assertStatus(200)
            ->assertSee('Disclaimer');

        $this->get(route('public.lending-partners'))
            ->assertStatus(200)
            ->assertSee('Network');

        LoanCategory::create(['name' => 'Salaried Personal Loan', 'slug' => 'personal-loan', 'is_active' => true]);
        $this->get(route('public.calculators'))->assertStatus(200);
        $this->get(route('public.resources'))->assertStatus(200);
        $this->get(route('public.compare'))->assertStatus(200);

        // Header & Footer CMS settings synchronize
        $this->actingAs($this->superAdmin)
            ->post(route('admin.cms.navigation.update'), [
                'site_name'           => 'FINDEAL',
                'topbar_announcement' => 'Live CMS Topbar Notice 2026',
                'header_phone'        => '+91 98002 10503',
                'header_email'        => 'info@findeal.in',
                'nav_items'           => [
                    ['label' => 'Franchise', 'url' => '/partner/franchise', 'target' => '_self', 'is_active' => true],
                ],
            ])
            ->assertRedirect();

        $this->actingAs($this->superAdmin)
            ->post(route('admin.cms.footer.update'), [
                'footer_description' => 'Updated CMS Footer Description.',
                'footer_address'     => 'Siliguri, West Bengal',
                'footer_phone'       => '+91 98002 10503',
                'footer_email'       => 'info@findeal.in',
                'copyright_text'     => '© 2026 FINDEAL Custom Copyright',
            ])
            ->assertRedirect();

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Live CMS Topbar Notice 2026')
            ->assertSee('Franchise')
            ->assertSee('Updated CMS Footer Description.')
            ->assertSee('© 2026 FINDEAL Custom Copyright');
    }
}
