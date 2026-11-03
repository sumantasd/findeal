<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Customer;
use App\Models\Partner;
use App\Models\Employee;
use App\Models\Lead;
use App\Models\LoanApplication;
use App\Models\Lender;
use App\Models\LoanProduct;
use App\Models\LoanCategory;
use App\Models\Commission;
use App\Models\Payout;
use App\Models\Faq;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Media;
use App\Models\Setting;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\Permission;
use App\Models\LoanScheme;
use App\Models\ApplicationDocument;
use App\Models\Sanction;
use App\Models\Disbursement;
use App\Models\CommissionRule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;

class AdminPortalController extends Controller
{
    public function dashboard()
    {
        $totalCustomers = Customer::count();
        $totalPartners = Partner::count();
        $pendingKyc = Partner::where('status', 'Pending')->count();
        $totalEmployees = Employee::count();
        $totalLeads = Lead::count();
        $totalApplications = LoanApplication::count();
        $approvedApps = LoanApplication::whereIn('status', ['Approved', 'Sanctioned', 'Disbursed'])->count();
        $pendingOperationsTasks = Lead::whereNull('employee_id')->count() + LoanApplication::where('status', 'Submitted')->count();
        $totalDisbursed = LoanApplication::where('status', 'Disbursed')->sum('disbursed_amount');
        $totalCommission = Commission::sum('gross_commission');
        $pendingCommissions = Commission::where('status', 'Pending')->count();

        // Application status breakdown for visual charts
        $statusDistribution = [
            'Submitted' => LoanApplication::where('status', 'Submitted')->count(),
            'Under Review' => LoanApplication::where('status', 'Under Review')->count(),
            'Verified' => LoanApplication::where('status', 'Verified')->count(),
            'Sanctioned' => LoanApplication::where('status', 'Sanctioned')->count(),
            'Disbursed' => LoanApplication::where('status', 'Disbursed')->count(),
            'Rejected' => LoanApplication::where('status', 'Rejected')->count(),
        ];

        $recentApplications = LoanApplication::with(['customer.user', 'product', 'lender'])->latest()->take(6)->get();
        $recentLeads = Lead::with('category')->latest()->take(6)->get();
        $recentAgents = Partner::with('user')->latest()->take(5)->get();
        $recentActivities = ActivityLog::with('user')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalCustomers', 'totalPartners', 'pendingKyc', 'totalEmployees',
            'totalLeads', 'totalApplications', 'approvedApps', 'pendingOperationsTasks',
            'totalDisbursed', 'totalCommission', 'pendingCommissions',
            'statusDistribution', 'recentApplications', 'recentLeads',
            'recentAgents', 'recentActivities'
        ));
    }

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('email', 'LIKE', "%{$s}%")
                  ->orWhere('phone', 'LIKE', "%{$s}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        return view('admin.users', compact('users'));
    }

    public function leads(Request $request)
    {
        $query = Lead::with(['category', 'partner', 'employee.user']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('lead_code', 'LIKE', "%{$s}%")
                  ->orWhere('full_name', 'LIKE', "%{$s}%")
                  ->orWhere('email', 'LIKE', "%{$s}%")
                  ->orWhere('phone', 'LIKE', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('loan_category_id', $request->category_id);
        }

        $leads = $query->latest()->paginate(15)->withQueryString();
        $employees = Employee::with('user')->get();
        $categories = LoanCategory::all();
        return view('admin.leads', compact('leads', 'employees', 'categories'));
    }

    public function assignLead(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);
        $request->validate(['employee_id' => 'required|exists:employees,id']);

        $lead->update(['employee_id' => $request->employee_id]);
        return back()->with('success', 'Lead assigned to employee successfully!');
    }

    public function applications(Request $request)
    {
        $query = LoanApplication::with(['customer.user', 'product', 'lender', 'partner', 'employee.user']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('application_no', 'LIKE', "%{$s}%")
                  ->orWhereHas('customer.user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('lender_id')) {
            $query->where('lender_id', $request->lender_id);
        }

        $applications = $query->latest()->paginate(15)->withQueryString();
        $products = LoanProduct::all();
        $lenders = Lender::all();
        $customers = Customer::with('user')->get();
        return view('admin.applications', compact('applications', 'products', 'lenders', 'customers'));
    }

    public function lenders()
    {
        $lenders = Lender::withCount('schemes')->latest()->get();
        return view('admin.lenders', compact('lenders'));
    }

    public function storeLender(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'min_interest_rate' => 'required|numeric',
            'max_interest_rate' => 'required|numeric',
            'processing_fee_pct' => 'required|numeric',
        ]);

        Lender::create(array_merge($validated, [
            'slug' => \Illuminate\Support\Str::slug($validated['name']),
            'is_active' => true,
        ]));

        return back()->with('success', 'Lender added successfully!');
    }

    public function products()
    {
        $products = LoanProduct::with('category')->latest()->get();
        $categories = LoanCategory::all();

        return view('admin.products', compact('products', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:loan_categories,id',
            'name' => 'required|string|max:255',
            'short_description' => 'required|string',
            'min_amount' => 'required|numeric',
            'max_amount' => 'required|numeric',
            'min_rate' => 'required|numeric',
            'max_rate' => 'required|numeric',
        ]);

        LoanProduct::create(array_merge($validated, [
            'slug' => \Illuminate\Support\Str::slug($validated['name']),
            'is_active' => true,
        ]));

        return back()->with('success', 'Loan product added successfully!');
    }

    public function commissions(Request $request)
    {
        $query = Commission::with(['application.customer.user', 'partner', 'employee.user']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->whereHas('partner.user', function ($qp) use ($s) {
                    $qp->where('name', 'LIKE', "%{$s}%")->orWhere('email', 'LIKE', "%{$s}%");
                })->orWhereHas('application', function ($qa) use ($s) {
                    $qa->where('application_no', 'LIKE', "%{$s}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $commissions = $query->latest()->paginate(15)->withQueryString();
        return view('admin.commissions', compact('commissions'));
    }

    public function approveCommission($id)
    {
        $commission = Commission::findOrFail($id);
        $commission->update(['status' => 'Approved', 'approved_at' => now()]);

        if ($commission->partner) {
            $commission->partner->increment('total_earnings', $commission->partner_commission);
        }

        return back()->with('success', 'Commission approved and credited to partner ledger!');
    }

    private function seedDefaultPages()
    {
        $defaultPages = [
            ['title' => 'Homepage', 'slug' => 'home', 'meta_title' => 'FINDEAL - Compare & Apply for Personal, Business & Home Loans', 'meta_description' => 'Compare low interest rates from top banks & NBFCs with instant approval on FINDEAL.'],
            ['title' => 'About Us', 'slug' => 'about-us', 'meta_title' => 'About FINDEAL - India\'s Trusted Financial Marketplace', 'meta_description' => 'Learn about FINDEAL mission to revolutionize loan accessibility across India.'],
            ['title' => 'Mission & Vision', 'slug' => 'mission-vision', 'meta_title' => 'Mission & Vision - FINDEAL', 'meta_description' => 'Our purpose, long-term vision, and core financial commitments.'],
            ['title' => 'Our Team', 'slug' => 'team', 'meta_title' => 'Leadership & Team - FINDEAL', 'meta_description' => 'Meet the financial experts and tech leaders behind FINDEAL.'],
            ['title' => 'Why Choose Us', 'slug' => 'why-choose-us', 'meta_title' => 'Why Choose FINDEAL - Speed, Trust & Choice', 'meta_description' => 'Discover why over 1,00,000+ borrowers choose FINDEAL for quick loan approvals.'],
            ['title' => 'Partner With Us', 'slug' => 'partner-with-us', 'meta_title' => 'Partner With Us - FINDEAL DSA Network', 'meta_description' => 'Join FINDEAL partner ecosystem as a loan DSA or referral partner.'],
            ['title' => 'Careers', 'slug' => 'careers', 'meta_title' => 'Careers at FINDEAL - Join Our Team', 'meta_description' => 'Explore job openings and build your fintech career at FINDEAL.'],
            ['title' => 'Become a Loan DSA', 'slug' => 'become-loan-dsa', 'meta_title' => 'Become a Loan DSA - High Commissions & Fast Payouts', 'meta_description' => 'Register as an official Loan Direct Selling Agent with FINDEAL.'],
            ['title' => 'Become a Loan Agent', 'slug' => 'become-loan-agent', 'meta_title' => 'Become a Loan Agent - Earn Lifetime Commissions', 'meta_description' => 'Earn top payouts by connecting borrowers with top Indian banks.'],
            ['title' => 'News & Updates', 'slug' => 'news-updates', 'meta_title' => 'Fintech News & Financial Updates - FINDEAL', 'meta_description' => 'Latest news, RBI policy updates, interest rate trends and market insights.'],
            ['title' => 'Media & Press', 'slug' => 'media-press', 'meta_title' => 'Media & Press Releases - FINDEAL', 'meta_description' => 'Official press releases, media coverage and corporate announcements.'],
            ['title' => 'Lending Partners', 'slug' => 'lending-partners', 'meta_title' => 'Bank & NBFC Partners - FINDEAL', 'meta_description' => 'FINDEAL is proud to partner with 50+ leading banks and financial institutions.'],
            ['title' => 'Business Enquiry', 'slug' => 'business-enquiry', 'meta_title' => 'Corporate & Business Enquiries - FINDEAL', 'meta_description' => 'Get in touch for institutional partnerships and business tie-ups.'],
            ['title' => 'Contact Us', 'slug' => 'contact', 'meta_title' => 'Contact FINDEAL - 24/7 Customer Support', 'meta_description' => 'Reach out to FINDEAL support team via phone, email or visit our corporate office.'],
            ['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'meta_title' => 'Privacy Policy - FINDEAL', 'meta_description' => 'Read how FINDEAL protects your personal and financial information.'],
            ['title' => 'Terms & Conditions', 'slug' => 'terms-conditions', 'meta_title' => 'Terms & Conditions - FINDEAL', 'meta_description' => 'Terms of service and user agreements for FINDEAL platform.'],
            ['title' => 'Disclaimer', 'slug' => 'disclaimer', 'meta_title' => 'Disclaimer - FINDEAL', 'meta_description' => 'Important disclosures regarding loan comparisons and partner relationships.'],
            ['title' => 'Compare Loans', 'slug' => 'compare-loans', 'meta_title' => 'Compare Loan Rates Across 50+ Lenders - FINDEAL', 'meta_description' => 'Compare interest rates, tenure, processing fees and EMIs side-by-side.'],
            ['title' => 'Credit Cards', 'slug' => 'credit-cards', 'meta_title' => 'Compare & Apply for Top Credit Cards - FINDEAL', 'meta_description' => 'Browse cashback, travel, shopping and lifetime free credit cards.'],
            ['title' => 'Insurance', 'slug' => 'insurance', 'meta_title' => 'Insurance Products & Coverage - FINDEAL', 'meta_description' => 'Protect what matters most with customized term, health and asset insurance.'],
            ['title' => 'Calculators', 'slug' => 'calculators', 'meta_title' => 'Financial Calculators - EMI, Eligibility & Balance Transfer', 'meta_description' => 'Use free interactive calculators to compute loan EMIs and savings.'],
            ['title' => 'Resources', 'slug' => 'resources', 'meta_title' => 'Financial Knowledge Hub & Guides - FINDEAL', 'meta_description' => 'Free guides, articles, and calculators to make smarter financial decisions.'],
        ];

        foreach ($defaultPages as $p) {
            Page::firstOrCreate(
                ['slug' => $p['slug']],
                [
                    'title' => $p['title'],
                    'meta_title' => $p['meta_title'],
                    'meta_description' => $p['meta_description'],
                    'is_published' => true,
                    'content' => json_encode([
                        'main_heading' => $p['title'],
                        'subtitle' => $p['meta_description'],
                    ]),
                ]
            );
        }
    }

    public function cms()
    {
        $this->seedDefaultPages();
        $totalPages = Page::count();
        $totalMedia = Media::count();
        $totalFaqs = Faq::count();
        $totalBlogs = Blog::count();
        
        $recentPages = Page::latest()->take(5)->get();
        $recentMedia = Media::latest()->take(6)->get();
        $faqs = Faq::latest()->get();
        $blogs = Blog::with('category')->latest()->get();

        return view('admin.cms', compact('totalPages', 'totalMedia', 'totalFaqs', 'totalBlogs', 'recentPages', 'recentMedia', 'faqs', 'blogs'));
    }

    public function pagesIndex()
    {
        $this->seedDefaultPages();
        $pages = Page::orderBy('title')->get();
        return view('admin.cms.pages.index', compact('pages'));
    }

    public function editPage($id)
    {
        $page = Page::findOrFail($id);
        return view('admin.cms.pages.edit', compact('page'));
    }

    public function updatePage(Request $request, $id)
    {
        $page = Page::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        $sectionData = $request->input('sections', []);
        
        $page->update([
            'title' => $validated['title'],
            'meta_title' => $validated['meta_title'] ?? $validated['title'],
            'meta_description' => $validated['meta_description'] ?? null,
            'meta_keywords' => $validated['meta_keywords'] ?? null,
            'is_published' => $request->has('is_published'),
            'content' => json_encode($sectionData),
        ]);

        return redirect()->route('admin.cms.pages')->with('success', 'Page "' . $page->title . '" updated successfully!');
    }

    public function navigationIndex()
    {
        $headerLogo = Setting::get('site_logo', '/assets/images/findeal-logo.png');
        $siteName = Setting::get('site_name', 'FINDEAL');
        $topbarText = Setting::get('topbar_announcement', 'Compare 50+ Banks & NBFCs for Instant Approvals with Zero Hidden Fees');
        $headerPhone = Setting::get('header_phone', '+91 1800-123-4567');
        $headerEmail = Setting::get('header_email', 'support@findeal.in');
        $navMenuJson = Setting::get('main_nav_menu', null);

        return view('admin.cms.navigation', compact('headerLogo', 'siteName', 'topbarText', 'headerPhone', 'headerEmail', 'navMenuJson'));
    }

    public function updateNavigation(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'topbar_announcement' => 'nullable|string',
            'header_phone' => 'nullable|string',
            'header_email' => 'nullable|string',
        ]);

        Setting::set('site_name', $request->site_name, 'header', 'Website Name');
        Setting::set('topbar_announcement', $request->topbar_announcement, 'header', 'Topbar Announcement');
        Setting::set('header_phone', $request->header_phone, 'header', 'Header Phone');
        Setting::set('header_email', $request->header_email, 'header', 'Header Email');

        if ($request->hasFile('site_logo')) {
            $file = $request->file('site_logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            if (!file_exists(public_path('uploads/cms'))) {
                mkdir(public_path('uploads/cms'), 0777, true);
            }
            $file->move(public_path('uploads/cms'), $filename);
            Setting::set('site_logo', '/uploads/cms/' . $filename, 'header', 'Header Logo');
        }

        if ($request->has('nav_items')) {
            Setting::set('main_nav_menu', json_encode($request->nav_items), 'header', 'Main Navigation Menu');
        }

        return back()->with('success', 'Header and Navigation updated successfully!');
    }

    public function homepageIndex()
    {
        $this->seedDefaultPages();
        $page = Page::where('slug', 'home')->first();
        $sections = $page ? ($page->section_data ?? []) : [];

        return view('admin.cms.homepage', compact('page', 'sections'));
    }

    public function updateHomepage(Request $request)
    {
        $page = Page::where('slug', 'home')->first();
        if (!$page) {
            $this->seedDefaultPages();
            $page = Page::where('slug', 'home')->first();
        }

        $sections = $request->input('sections', []);

        if ($request->hasFile('hero_image')) {
            $file = $request->file('hero_image');
            $filename = 'hero_' . time() . '.' . $file->getClientOriginalExtension();
            if (!file_exists(public_path('uploads/cms'))) {
                mkdir(public_path('uploads/cms'), 0777, true);
            }
            $file->move(public_path('uploads/cms'), $filename);
            $sections['hero_image'] = '/uploads/cms/' . $filename;
        }

        $page->update([
            'title' => $request->input('title', 'Homepage'),
            'meta_title' => $request->input('meta_title', $page->meta_title),
            'meta_description' => $request->input('meta_description', $page->meta_description),
            'content' => json_encode($sections),
        ]);

        return back()->with('success', 'Homepage content updated successfully!');
    }

    public function mediaIndex()
    {
        $mediaFiles = Media::latest()->paginate(24);
        return view('admin.cms.media', compact('mediaFiles'));
    }

    public function storeMedia(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'alt_text' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            if (!file_exists(public_path('uploads/cms'))) {
                mkdir(public_path('uploads/cms'), 0777, true);
            }
            $file->move(public_path('uploads/cms'), $filename);

            Media::create([
                'name' => $file->getClientOriginalName(),
                'file_path' => '/uploads/cms/' . $filename,
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'alt_text' => $request->input('alt_text', $file->getClientOriginalName()),
            ]);

            return back()->with('success', 'Image uploaded to Media Library!');
        }

        return back()->with('error', 'No valid image file uploaded.');
    }

    public function destroyMedia($id)
    {
        $media = Media::findOrFail($id);
        $filePath = public_path($media->file_path);
        if (file_exists($filePath) && is_file($filePath)) {
            @unlink($filePath);
        }
        $media->delete();

        return back()->with('success', 'Media file deleted successfully.');
    }

    public function footerIndex()
    {
        $footerDesc = Setting::get('footer_description', 'FINDEAL is India\'s premier financial services marketplace connecting borrowers with top banks and NBFCs for seamless loan processing.');
        $footerAddress = Setting::get('footer_address', 'FINDEAL Tower, Floor 8, Bandra Kurla Complex, Mumbai, Maharashtra - 400051');
        $footerPhone = Setting::get('footer_phone', '+91 1800-123-4567');
        $footerEmail = Setting::get('footer_email', 'support@findeal.in');
        $socialFb = Setting::get('social_facebook', 'https://facebook.com/findeal');
        $socialTw = Setting::get('social_twitter', 'https://twitter.com/findeal');
        $socialIg = Setting::get('social_instagram', 'https://instagram.com/findeal');
        $socialLi = Setting::get('social_linkedin', 'https://linkedin.com/company/findeal');
        $socialYt = Setting::get('social_youtube', 'https://youtube.com/findeal');
        $copyrightText = Setting::get('copyright_text', '© ' . date('Y') . ' FINDEAL Financial Services Ltd. All Rights Reserved.');

        return view('admin.cms.footer', compact(
            'footerDesc', 'footerAddress', 'footerPhone', 'footerEmail',
            'socialFb', 'socialTw', 'socialIg', 'socialLi', 'socialYt', 'copyrightText'
        ));
    }

    public function updateFooter(Request $request)
    {
        $request->validate([
            'footer_description' => 'required|string',
            'footer_address' => 'required|string',
            'footer_phone' => 'required|string',
            'footer_email' => 'required|string|email',
            'copyright_text' => 'required|string',
        ]);

        Setting::set('footer_description', $request->footer_description, 'footer', 'Footer Description');
        Setting::set('footer_address', $request->footer_address, 'footer', 'Footer Address');
        Setting::set('footer_phone', $request->footer_phone, 'footer', 'Footer Phone');
        Setting::set('footer_email', $request->footer_email, 'footer', 'Footer Email');
        Setting::set('social_facebook', $request->social_facebook, 'footer', 'Facebook URL');
        Setting::set('social_twitter', $request->social_twitter, 'footer', 'Twitter URL');
        Setting::set('social_instagram', $request->social_instagram, 'footer', 'Instagram URL');
        Setting::set('social_linkedin', $request->social_linkedin, 'footer', 'LinkedIn URL');
        Setting::set('social_youtube', $request->social_youtube, 'footer', 'YouTube URL');
        Setting::set('copyright_text', $request->copyright_text, 'footer', 'Copyright Notice');

        return back()->with('success', 'Footer settings saved successfully!');
    }

    public function settingsIndex()
    {
        $siteName = Setting::get('site_name', 'FINDEAL');
        $siteTagline = Setting::get('site_tagline', 'Smart Loan Marketplace');
        $siteLogo = Setting::get('site_logo', '/images/findeal_logo.png');
        $footerLogo = Setting::get('footer_logo');
        $adminLogo = Setting::get('admin_logo');
        $logoAltText = Setting::get('logo_alt_text', 'FINDEAL - Smart Financial Marketplace');
        $siteFavicon = Setting::get('site_favicon', '/favicon.ico');
        
        $headerPhone = Setting::get('header_phone', '+91 96476 80707');
        $headerPhoneSecondary = Setting::get('header_phone_secondary', '');
        $headerEmail = Setting::get('header_email', 'support@findeal.in');
        $headerContactLabel = Setting::get('header_contact_label', 'Toll-Free Customer Support');

        $defaultMetaTitle = Setting::get('default_meta_title', 'FINDEAL - India\'s Premier Loan & Financial Marketplace');
        $defaultMetaDesc = Setting::get('default_meta_description', 'Compare interest rates and apply online for Personal, Business, Home, and Car loans with 50+ partner banks.');

        $topHeaderMenuJson = Setting::get('top_header_menu');
        $topHeaderMenu = $topHeaderMenuJson ? json_decode($topHeaderMenuJson, true) : [
            ['label' => 'About Us', 'url' => '/about-us', 'target' => '_self', 'is_active' => true, 'order' => 1],
            ['label' => 'Careers', 'url' => '/careers', 'target' => '_self', 'is_active' => true, 'order' => 2],
            ['label' => 'Contact Us', 'url' => '/contact', 'target' => '_self', 'is_active' => true, 'order' => 3],
            ['label' => 'Support', 'url' => '/contact', 'target' => '_self', 'is_active' => true, 'order' => 4],
        ];

        return view('admin.cms.settings', compact(
            'siteName', 'siteTagline', 'siteLogo', 'footerLogo', 'adminLogo', 'logoAltText',
            'siteFavicon', 'headerPhone', 'headerPhoneSecondary', 'headerEmail',
            'headerContactLabel', 'defaultMetaTitle', 'defaultMetaDesc', 'topHeaderMenu'
        ));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'site_name' => 'nullable|string|max:255',
            'site_tagline' => 'nullable|string|max:255',
            'logo_alt_text' => 'nullable|string|max:255',
            'site_logo' => 'nullable|file|mimes:jpeg,png,jpg,svg,webp|max:4096',
            'footer_logo' => 'nullable|file|mimes:jpeg,png,jpg,svg,webp|max:4096',
            'admin_logo' => 'nullable|file|mimes:jpeg,png,jpg,svg,webp|max:4096',
            'site_favicon' => 'nullable|file|mimes:ico,png,svg,jpg,jpeg,webp|max:2048',
            'header_phone' => 'nullable|string|max:50',
            'header_phone_secondary' => 'nullable|string|max:50',
            'header_email' => 'nullable|email|max:255',
            'header_contact_label' => 'nullable|string|max:255',
        ]);

        if ($request->filled('site_name')) {
            Setting::set('site_name', $request->site_name, 'branding', 'Platform Name');
        }
        if ($request->filled('site_tagline')) {
            Setting::set('site_tagline', $request->site_tagline, 'branding', 'Platform Tagline');
        }
        if ($request->has('logo_alt_text')) {
            Setting::set('logo_alt_text', $request->logo_alt_text ?: 'FINDEAL Logo', 'branding', 'Logo Alt Text');
        }

        // Removal checkboxes
        if ($request->has('remove_footer_logo')) {
            $oldFooter = Setting::get('footer_logo');
            if ($oldFooter && file_exists(public_path($oldFooter))) {
                @unlink(public_path($oldFooter));
            }
            Setting::set('footer_logo', null, 'branding', 'Footer Logo');
        }
        if ($request->has('remove_admin_logo')) {
            $oldAdmin = Setting::get('admin_logo');
            if ($oldAdmin && file_exists(public_path($oldAdmin))) {
                @unlink(public_path($oldAdmin));
            }
            Setting::set('admin_logo', null, 'branding', 'Admin Logo');
        }
        if ($request->has('remove_favicon')) {
            $oldFav = Setting::get('site_favicon');
            if ($oldFav && $oldFav !== '/favicon.ico' && file_exists(public_path($oldFav))) {
                @unlink(public_path($oldFav));
            }
            Setting::set('site_favicon', null, 'branding', 'Favicon');
        }

        $uploadDir = public_path('uploads/cms');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // 1. Site Logo Upload
        if ($request->hasFile('site_logo') && $request->file('site_logo')->isValid()) {
            $file = $request->file('site_logo');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = 'site_logo_' . time() . '_' . \Illuminate\Support\Str::random(6) . '.' . $ext;
            $file->move($uploadDir, $filename);
            Setting::set('site_logo', '/uploads/cms/' . $filename, 'branding', 'Main Website Logo');
        }

        // 2. Footer Logo Upload
        if ($request->hasFile('footer_logo') && $request->file('footer_logo')->isValid()) {
            $file = $request->file('footer_logo');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = 'footer_logo_' . time() . '_' . \Illuminate\Support\Str::random(6) . '.' . $ext;
            $file->move($uploadDir, $filename);
            Setting::set('footer_logo', '/uploads/cms/' . $filename, 'branding', 'Footer Logo');
        }

        // 3. Admin Logo Upload
        if ($request->hasFile('admin_logo') && $request->file('admin_logo')->isValid()) {
            $file = $request->file('admin_logo');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = 'admin_logo_' . time() . '_' . \Illuminate\Support\Str::random(6) . '.' . $ext;
            $file->move($uploadDir, $filename);
            Setting::set('admin_logo', '/uploads/cms/' . $filename, 'branding', 'Admin Logo');
        }

        // 4. Favicon Upload
        if ($request->hasFile('site_favicon') && $request->file('site_favicon')->isValid()) {
            $file = $request->file('site_favicon');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = 'favicon_' . time() . '_' . \Illuminate\Support\Str::random(6) . '.' . $ext;
            $file->move($uploadDir, $filename);
            Setting::set('site_favicon', '/uploads/cms/' . $filename, 'branding', 'Website Favicon');
        }

        if ($request->has('header_phone')) {
            Setting::set('header_phone', $request->header_phone, 'contact', 'Primary Phone');
        }
        if ($request->has('header_phone_secondary')) {
            Setting::set('header_phone_secondary', $request->header_phone_secondary, 'contact', 'Secondary Phone');
        }
        if ($request->has('header_email')) {
            Setting::set('header_email', $request->header_email, 'contact', 'Contact Email');
        }
        if ($request->has('header_contact_label')) {
            Setting::set('header_contact_label', $request->header_contact_label, 'contact', 'Header Contact Label');
        }

        if ($request->has('menu_labels')) {
            $labels = $request->input('menu_labels', []);
            $urls = $request->input('menu_urls', []);
            $targets = $request->input('menu_targets', []);
            $actives = $request->input('menu_actives', []);

            $menuItems = [];
            foreach ($labels as $index => $label) {
                if (empty(trim($label))) continue;
                $url = trim($urls[$index] ?? '#');
                if (preg_match('/^\s*javascript:/i', $url)) {
                    $url = '#';
                }
                $menuItems[] = [
                    'label' => strip_tags($label),
                    'url' => $url,
                    'target' => ($targets[$index] ?? '_self') === '_blank' ? '_blank' : '_self',
                    'is_active' => isset($actives[$index]) && $actives[$index] == '1',
                    'order' => $index + 1,
                ];
            }
            Setting::set('top_header_menu', json_encode($menuItems), 'navigation', 'Top Header Menu Items');
        }

        Setting::clearCache();

        return back()->with('success', 'Central Website Branding & Header Settings updated successfully!');
    }

    public function seoIndex()
    {
        $this->seedDefaultPages();
        $pages = Page::orderBy('title')->get();
        return view('admin.cms.seo', compact('pages'));
    }

    public function updateSeo(Request $request)
    {
        $seoData = $request->input('seo', []);
        foreach ($seoData as $pageId => $data) {
            $page = Page::find($pageId);
            if ($page) {
                $page->update([
                    'meta_title' => $data['meta_title'] ?? $page->title,
                    'meta_description' => $data['meta_description'] ?? null,
                    'meta_keywords' => $data['meta_keywords'] ?? null,
                ]);
            }
        }

        return back()->with('success', 'SEO Metadata updated for selected pages!');
    }

    public function storeFaq(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        Faq::create(array_merge($validated, ['is_active' => true]));
        return back()->with('success', 'FAQ added!');
    }

    public function updateFaq(Request $request, $id)
    {
        $faq = Faq::findOrFail($id);
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);
        $faq->update($validated);
        return back()->with('success', 'FAQ updated successfully!');
    }

    public function destroyFaq($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();
        return back()->with('success', 'FAQ deleted successfully!');
    }

    public function storeBlog(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
        ]);

        Blog::create(array_merge($validated, [
            'slug' => \Illuminate\Support\Str::slug($validated['title']),
            'is_published' => true,
            'published_at' => now(),
        ]));

        return back()->with('success', 'Blog post published!');
    }

    public function updateBlog(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
        ]);
        $blog->update($validated);
        return back()->with('success', 'Blog article updated successfully!');
    }

    public function destroyBlog($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();
        return back()->with('success', 'Blog article deleted!');
    }

    public function superAdminConfig()
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized access: Super Admin Configuration requires Super Admin privileges.');
        }
        $logs = ActivityLog::with('user')->latest()->take(20)->get();
        return view('admin.super-config', compact('logs'));
    }

    // 1. DASHBOARD SUBPAGES
    public function dashboardKpis()
    {
        $totalCustomers = Customer::count();
        $totalPartners = Partner::count();
        $totalEmployees = Employee::count();
        $totalLeads = Lead::count();
        $totalApplications = LoanApplication::count();
        $totalDisbursed = LoanApplication::where('status', 'Disbursed')->sum('disbursed_amount');
        $totalCommission = Commission::sum('gross_commission');
        $pendingKyc = Partner::where('status', 'Pending')->count();

        return view('admin.dashboard-kpis', compact(
            'totalCustomers', 'totalPartners', 'totalEmployees', 'totalLeads',
            'totalApplications', 'totalDisbursed', 'totalCommission', 'pendingKyc'
        ));
    }

    public function dashboardActivities()
    {
        $activities = ActivityLog::with('user')->latest()->paginate(25);
        return view('admin.dashboard-activities', compact('activities'));
    }

    public function dashboardTasks()
    {
        $pendingLeads = Lead::whereNull('employee_id')->latest()->get();
        $pendingApplications = LoanApplication::where('status', 'Submitted')->with(['customer.user', 'product'])->latest()->get();
        $pendingKyc = Partner::where('status', 'Pending')->with('user')->get();
        $pendingCommissions = Commission::where('status', 'Pending')->with(['application.customer.user', 'partner'])->get();

        return view('admin.dashboard-tasks', compact('pendingLeads', 'pendingApplications', 'pendingKyc', 'pendingCommissions'));
    }

    // 3. USER & ACCESS MANAGEMENT
    public function userRoles()
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized access: Roles & Permissions management requires Super Admin privileges.');
        }
        $roles = \App\Models\Role::withCount('users')->with('permissions')->get();
        $permissions = \App\Models\Permission::all();
        return view('admin.users-roles', compact('roles', 'permissions'));
    }

    public function storeRole(Request $request)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized access: Role creation requires Super Admin privileges.');
        }
        $request->validate(['name' => 'required|string|max:255']);
        \App\Models\Role::create([
            'name' => Str::slug($request->name, '_'),
            'display_name' => $request->name,
            'description' => $request->input('description', 'Custom admin role'),
        ]);
        return back()->with('success', 'Role created successfully!');
    }

    public function userActivity()
    {
        $activities = ActivityLog::with('user')->latest()->paginate(25);
        return view('admin.users-activity', compact('activities'));
    }

    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        $newStatus = ($user->status === 'active') ? 'suspended' : 'active';
        $user->update(['status' => $newStatus]);

        if ($user->partner) {
            $user->partner->update(['status' => ($newStatus === 'active' ? 'Approved' : 'Suspended')]);
        }

        return back()->with('success', "User account status updated to {$newStatus}!");
    }

    // 4. AGENT / DSA MANAGEMENT
    public function agentRegistrations(Request $request)
    {
        $query = Partner::with(['user', 'kyc']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('partner_code', 'LIKE', "%{$s}%")
                  ->orWhere('company_name', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $agents = $query->latest()->paginate(15)->withQueryString();
        return view('admin.agents-registrations', compact('agents'));
    }

    public function agentKyc(Request $request)
    {
        $query = \App\Models\PartnerKyc::with('partner.user');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('pan_number', 'LIKE', "%{$s}%")
                  ->orWhere('aadhaar_number', 'LIKE', "%{$s}%")
                  ->orWhereHas('partner.user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }

        $kycRecords = $query->latest()->paginate(15)->withQueryString();
        return view('admin.agents-kyc', compact('kycRecords'));
    }

    public function approveAgentKyc($id)
    {
        $kyc = \App\Models\PartnerKyc::findOrFail($id);
        $kyc->update([
            'verification_status' => 'verified',
            'verified_at' => now(),
            'verified_by' => Auth::id(),
        ]);
        if ($kyc->partner) {
            $kyc->partner->update(['status' => 'Approved']);
        }
        return back()->with('success', 'Agent KYC approved successfully!');
    }

    public function rejectAgentKyc(Request $request, $id)
    {
        $kyc = \App\Models\PartnerKyc::findOrFail($id);
        $kyc->update([
            'verification_status' => 'rejected',
            'remarks' => $request->input('remarks', 'KYC Verification Failed'),
            'verified_at' => now(),
            'verified_by' => Auth::id(),
        ]);
        if ($kyc->partner) {
            $kyc->partner->update(['status' => 'Suspended']);
        }
        return back()->with('success', 'Agent KYC rejected.');
    }

    public function agentVerification()
    {
        $pendingAgents = Partner::with(['user', 'kyc'])->where('status', 'Pending')->latest()->paginate(15);
        return view('admin.agents-verification', compact('pendingAgents'));
    }

    public function agentActive(Request $request)
    {
        $query = Partner::with('user')->where('status', 'Approved');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('partner_code', 'LIKE', "%{$s}%")
                  ->orWhere('company_name', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        $activeAgents = $query->latest()->paginate(15)->withQueryString();
        return view('admin.agents-active', compact('activeAgents'));
    }

    public function agentSuspended(Request $request)
    {
        $query = Partner::with('user')->where('status', 'Suspended');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('partner_code', 'LIKE', "%{$s}%")
                  ->orWhere('company_name', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        $suspendedAgents = $query->latest()->paginate(15)->withQueryString();
        return view('admin.agents-suspended', compact('suspendedAgents'));
    }

    public function updateAgentStatus(Request $request, $id)
    {
        $agent = Partner::findOrFail($id);
        $agent->update(['status' => $request->input('status', 'Approved')]);
        return back()->with('success', 'Agent status updated successfully!');
    }

    // 5. LEADS & CUSTOMERS
    public function websiteLeads()
    {
        $leads = Lead::with('category')->whereNull('partner_id')->latest()->paginate(15);
        $employees = Employee::with('user')->get();
        return view('admin.leads-website', compact('leads', 'employees'));
    }

    public function agentLeads()
    {
        $leads = Lead::with(['category', 'partner.user'])->whereNotNull('partner_id')->latest()->paginate(15);
        return view('admin.leads-agent', compact('leads'));
    }

    public function customersIndex()
    {
        $customers = Customer::with('user')->latest()->paginate(15);
        return view('admin.leads-customers', compact('customers'));
    }

    public function leadAssignment()
    {
        $unassignedLeads = Lead::whereNull('employee_id')->latest()->paginate(15);
        $employees = Employee::with('user')->get();
        return view('admin.leads-assignment', compact('unassignedLeads', 'employees'));
    }

    public function leadFollowups()
    {
        $followups = \App\Models\FollowUp::with(['lead', 'employee.user'])->latest()->paginate(15);
        return view('admin.leads-followups', compact('followups'));
    }

    public function storeFollowup(Request $request)
    {
        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'notes' => 'nullable|string',
            'remarks' => 'nullable|string',
            'scheduled_at' => 'nullable|date',
            'follow_up_date' => 'nullable|date',
            'follow_up_type' => 'nullable|string',
        ]);

        $remarks = $request->input('remarks') ?? $request->input('notes') ?? 'Follow-up task scheduled by Admin';
        $followUpDate = $request->input('follow_up_date') ?? $request->input('scheduled_at') ?? now()->addDay();
        $followUpType = $request->input('follow_up_type', 'Call');

        \App\Models\FollowUp::create([
            'lead_id' => $validated['lead_id'],
            'user_id' => Auth::id() ?? 1,
            'follow_up_date' => $followUpDate,
            'follow_up_type' => $followUpType,
            'remarks' => $remarks,
            'status' => 'Pending',
        ]);

        return back()->with('success', 'Follow-up task scheduled successfully!');
    }

    // 6. LOAN MANAGEMENT
    public function loanDocuments(Request $request)
    {
        $query = \App\Models\ApplicationDocument::with(['application.customer.user', 'verifier']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('document_type', 'LIKE', "%{$s}%")
                  ->orWhere('document_name', 'LIKE', "%{$s}%")
                  ->orWhereHas('application', function ($qa) use ($s) {
                      $qa->where('application_no', 'LIKE', "%{$s}%");
                  })->orWhereHas('application.customer.user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }

        $documents = $query->latest()->paginate(15)->withQueryString();
        return view('admin.loans-documents', compact('documents'));
    }

    public function verifyLoanDocument(Request $request, $id)
    {
        $doc = \App\Models\ApplicationDocument::findOrFail($id);
        $isApproved = $request->boolean('approve') || $request->input('status') === 'Approved';
        $status = $isApproved ? 'Approved' : ($request->input('status', 'Rejected'));

        $doc->update([
            'verification_status' => $status,
            'rejection_reason' => $request->input('remarks') ?? $request->input('rejection_reason'),
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);
        return back()->with('success', 'Document verification status updated!');
    }

    public function loanVerification()
    {
        $unverifiedApps = LoanApplication::with(['customer.user', 'product', 'documents'])->where('status', 'Under Review')->latest()->paginate(15);
        return view('admin.loans-verification', compact('unverifiedApps'));
    }

    public function loanQueries()
    {
        $queries = \App\Models\SupportTicket::with('user')->where('category', 'Loan Query')->latest()->paginate(15);
        return view('admin.loans-queries', compact('queries'));
    }

    public function loanTimeline()
    {
        $timelines = \App\Models\ApplicationStatusHistory::with(['application.customer.user', 'user'])->latest()->paginate(20);
        return view('admin.loans-timeline', compact('timelines'));
    }

    public function updateApplicationStatus(Request $request, $id)
    {
        $app = LoanApplication::findOrFail($id);
        $oldStatus = $app->status;
        $newStatus = $request->input('status', 'Under Review');

        $updates = ['status' => $newStatus];
        if ($request->filled('lender_id')) {
            $updates['lender_id'] = $request->input('lender_id');
        }

        if ($newStatus === 'Sanctioned') {
            if (!$app->sanctioned_at) $updates['sanctioned_at'] = now();
            if ($request->filled('sanctioned_amount')) {
                $updates['sanctioned_amount'] = $request->input('sanctioned_amount');
            }
        } elseif ($newStatus === 'Disbursed') {
            if (!$app->disbursed_at) $updates['disbursed_at'] = now();
            $disbursedAmt = $request->input('disbursed_amount', $app->disbursed_amount ?? $app->requested_amount);
            $updates['disbursed_amount'] = $disbursedAmt;

            // Automatically generate partner commission if sourced by a DSA partner
            if ($app->partner_id && !\App\Models\Commission::where('application_id', $app->id)->exists()) {
                $grossCommission = $disbursedAmt * 0.02; // 2% Gross Commission
                $partnerShare = $grossCommission * 0.70; // 70% Partner Share
                $companyShare = $grossCommission * 0.30; // 30% Findeal Share

                \App\Models\Commission::create([
                    'application_id' => $app->id,
                    'partner_id' => $app->partner_id,
                    'employee_id' => $app->employee_id ?? null,
                    'loan_amount' => $disbursedAmt,
                    'gross_commission' => $grossCommission,
                    'partner_commission' => $partnerShare,
                    'company_commission' => $companyShare,
                    'status' => 'Pending',
                    'calculated_at' => now(),
                ]);
            }
        }

        $app->update($updates);

        \App\Models\ApplicationStatusHistory::create([
            'application_id' => $app->id,
            'updated_by' => Auth::id(),
            'from_status' => $oldStatus,
            'to_status' => $newStatus,
            'remarks' => $request->input('remarks', 'Status updated by Admin'),
        ]);
        return back()->with('success', "Loan Application status changed to {$newStatus}!");
    }

    // 7. BANK & NBFC MANAGEMENT
    public function lenderSchemes()
    {
        $schemes = \App\Models\LoanScheme::with(['lender', 'product'])->latest()->get();
        $lenders = Lender::all();
        $products = LoanProduct::all();
        return view('admin.lenders-schemes', compact('schemes', 'lenders', 'products'));
    }

    public function storeLenderScheme(Request $request)
    {
        $validated = $request->validate([
            'lender_id' => 'required|exists:lenders,id',
            'product_id' => 'required|exists:loan_products,id',
            'scheme_name' => 'required|string|max:255',
            'min_rate' => 'nullable|numeric',
            'max_rate' => 'nullable|numeric',
            'interest_rate' => 'nullable|numeric',
            'processing_fee_text' => 'nullable|string',
            'tenure_options' => 'nullable|string',
        ]);

        $interestRate = $request->input('interest_rate') ?? $request->input('min_rate') ?? 10.50;

        \App\Models\LoanScheme::create([
            'lender_id' => $validated['lender_id'],
            'product_id' => $validated['product_id'],
            'scheme_name' => $validated['scheme_name'],
            'interest_rate' => $interestRate,
            'processing_fee_text' => $request->input('processing_fee_text', '1.0% to 2.0% + GST'),
            'tenure_options' => $request->input('tenure_options', '12 to 84 Months'),
            'is_active' => true,
        ]);

        return back()->with('success', 'Loan Scheme added successfully!');
    }

    public function lenderMapping()
    {
        $products = LoanProduct::with('category')->get();
        $lenders = Lender::withCount('schemes')->get();
        return view('admin.lenders-mapping', compact('products', 'lenders'));
    }

    public function lenderProcessing()
    {
        $processing = LoanApplication::with(['lender', 'customer.user', 'product'])->whereIn('status', ['Under Review', 'Verified', 'Sanctioned'])->paginate(15);
        return view('admin.lenders-processing', compact('processing'));
    }

    // 8. OPERATIONS MANAGEMENT
    public function operationsAssignment()
    {
        $staff = Employee::with('user')->get();
        $unassignedLeads = Lead::whereNull('employee_id')->count();
        $unassignedApps = LoanApplication::whereNull('employee_id')->count();

        return view('admin.operations-assignment', compact('staff', 'unassignedLeads', 'unassignedApps'));
    }

    public function operationsTasks()
    {
        $tasks = \App\Models\FollowUp::with(['lead', 'employee.user'])->latest()->paginate(15);
        return view('admin.operations-tasks', compact('tasks'));
    }

    public function operationsPriorities()
    {
        $highPriorityLeads = Lead::where('requested_amount', '>=', 1000000)->latest()->paginate(15);
        return view('admin.operations-priorities', compact('highPriorityLeads'));
    }

    public function operationsWorkflow()
    {
        $stages = [
            'Submitted' => LoanApplication::where('status', 'Submitted')->count(),
            'Under Review' => LoanApplication::where('status', 'Under Review')->count(),
            'Verified' => LoanApplication::where('status', 'Verified')->count(),
            'Sanctioned' => LoanApplication::where('status', 'Sanctioned')->count(),
            'Disbursed' => LoanApplication::where('status', 'Disbursed')->count(),
            'Rejected' => LoanApplication::where('status', 'Rejected')->count(),
        ];
        return view('admin.operations-workflow', compact('stages'));
    }

    // 9. DISBURSEMENT & FINANCE
    public function financeSanctions()
    {
        $sanctions = \App\Models\Sanction::with(['application.customer.user', 'application.lender'])->latest()->paginate(15);
        return view('admin.finance-sanctions', compact('sanctions'));
    }

    public function financeDisbursements()
    {
        $disbursements = \App\Models\Disbursement::with(['application.customer.user', 'application.lender'])->latest()->paginate(15);
        return view('admin.finance-disbursements', compact('disbursements'));
    }

    public function financeCommissionRules()
    {
        $rules = \App\Models\CommissionRule::with('product')->get();
        $products = LoanProduct::all();
        return view('admin.finance-commission-rules', compact('rules', 'products'));
    }

    public function storeCommissionRule(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:loan_products,id',
            'commission_pct' => 'required|numeric',
            'partner_share_pct' => 'required|numeric',
        ]);
        \App\Models\CommissionRule::create($validated);
        return back()->with('success', 'Commission rule created!');
    }

    public function financeCommissionApproval()
    {
        $pendingCommissions = Commission::with(['application.customer.user', 'partner'])->where('status', 'Pending')->paginate(15);
        return view('admin.finance-commission-approval', compact('pendingCommissions'));
    }

    public function financePayouts(Request $request)
    {
        $query = Payout::with('partner.user');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('payout_no', 'LIKE', "%{$s}%")
                  ->orWhere('reference_no', 'LIKE', "%{$s}%")
                  ->orWhereHas('partner.user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payouts = $query->latest()->paginate(15)->withQueryString();
        return view('admin.finance-payouts', compact('payouts'));
    }

    public function processPayout($id)
    {
        $payout = Payout::findOrFail($id);
        $txnRef = 'TXN-' . date('Ymd') . '-' . rand(100000, 999999);
        $payout->update([
            'status' => 'Paid',
            'payout_date' => now()->toDateString(),
            'reference_no' => $txnRef,
            'approved_by' => Auth::id(),
        ]);
        return back()->with('success', "Payout processed and transaction reference {$txnRef} generated!");
    }

    // 10. STAFF MANAGEMENT
    public function staffAccounts(Request $request)
    {
        $query = Employee::with(['user']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('employee_code', 'LIKE', "%{$s}%")
                  ->orWhere('department', 'LIKE', "%{$s}%")
                  ->orWhere('designation', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%");
                  });
            });
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        $staff = $query->latest()->paginate(15)->withQueryString();
        return view('admin.staff-accounts', compact('staff'));
    }

    public function storeStaffAccount(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'department' => 'required|string',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'employee',
            'is_active' => true,
        ]);

        Employee::create([
            'user_id' => $user->id,
            'employee_code' => 'EMP-' . rand(1000, 9999),
            'department' => $validated['department'],
            'designation' => 'Loan Officer',
        ]);

        return back()->with('success', 'Staff account created successfully!');
    }

    public function staffDepartments()
    {
        $departments = [
            ['name' => 'Loan Processing', 'count' => Employee::where('department', 'Loan Processing')->count()],
            ['name' => 'Verification & KYC', 'count' => Employee::where('department', 'Verification & KYC')->count()],
            ['name' => 'Customer Support', 'count' => Employee::where('department', 'Customer Support')->count()],
            ['name' => 'Finance & Payouts', 'count' => Employee::where('department', 'Finance & Payouts')->count()],
        ];
        return view('admin.staff-departments', compact('departments'));
    }

    public function staffWorkload()
    {
        $staff = Employee::with(['user'])->withCount(['leads', 'applications'])->get();
        return view('admin.staff-workload', compact('staff'));
    }

    public function staffPerformance()
    {
        $staff = Employee::with(['user'])->withCount(['applications' => function ($q) {
            $q->where('status', 'Disbursed');
        }])->get();
        return view('admin.staff-performance', compact('staff'));
    }

    // 11. REPORTS & ANALYTICS
    public function reportsLoans()
    {
        $totalApps = LoanApplication::count();
        $disbursedAmt = LoanApplication::where('status', 'Disbursed')->sum('disbursed_amount');
        $appsByStatus = LoanApplication::selectRaw('status, count(*) as count')->groupBy('status')->get();
        return view('admin.reports-loans', compact('totalApps', 'disbursedAmt', 'appsByStatus'));
    }

    public function reportsAgents()
    {
        $totalAgents = Partner::count();
        $approvedAgents = Partner::where('status', 'Approved')->count();
        $topAgents = Partner::with('user')->orderBy('total_earnings', 'desc')->take(10)->get();
        return view('admin.reports-agents', compact('totalAgents', 'approvedAgents', 'topAgents'));
    }

    public function reportsStaff()
    {
        $staffStats = Employee::with('user')->withCount('applications')->get();
        return view('admin.reports-staff', compact('staffStats'));
    }

    public function reportsFinancial()
    {
        $totalCommission = Commission::sum('gross_commission');
        $partnerPayouts = Commission::sum('partner_commission');
        $netEarnings = Commission::sum('company_commission');
        return view('admin.reports-financial', compact('totalCommission', 'partnerPayouts', 'netEarnings'));
    }

    public function reportsExports()
    {
        return view('admin.reports-exports');
    }

    // 12. NOTIFICATIONS & SUPPORT
    public function supportNotifications()
    {
        $notifications = ActivityLog::latest()->take(20)->get();
        return view('admin.support-notifications', compact('notifications'));
    }

    public function supportMessagingStatus()
    {
        return view('admin.support-messaging-status');
    }

    public function supportTickets(Request $request)
    {
        $query = \App\Models\SupportTicket::with(['user', 'messages']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('subject', 'LIKE', "%{$s}%")
                  ->orWhere('ticket_number', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")->orWhere('email', 'LIKE', "%{$s}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tickets = $query->latest()->paginate(15)->withQueryString();
        return view('admin.support-tickets', compact('tickets'));
    }

    public function replySupportTicket(Request $request, $id)
    {
        $ticket = \App\Models\SupportTicket::findOrFail($id);
        $request->validate(['message' => 'required|string']);

        \App\Models\TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);
        $ticket->update(['status' => 'In Progress']);

        return back()->with('success', 'Ticket response posted!');
    }

    // 13. AUDIT LOGS
    public function auditAdminActions()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(25);
        return view('admin.audit-admin-actions', compact('logs'));
    }

    public function auditStatusChanges()
    {
        $changes = \App\Models\ApplicationStatusHistory::with(['application.customer.user', 'user'])->latest()->paginate(25);
        return view('admin.audit-status-changes', compact('changes'));
    }

    public function auditDocumentAccess()
    {
        $accessLogs = ActivityLog::where('description', 'LIKE', '%document%')->with('user')->latest()->paginate(25);
        return view('admin.audit-document-access', compact('accessLogs'));
    }

    public function auditFinanceActivity()
    {
        $financeLogs = ActivityLog::where('description', 'LIKE', '%commission%')->orWhere('description', 'LIKE', '%payout%')->orWhere('description', 'LIKE', '%sanction%')->with('user')->latest()->paginate(25);
        return view('admin.audit-finance-activity', compact('financeLogs'));
    }

    // 14. SYSTEM SETTINGS
    public function settingsSecurity()
    {
        return view('admin.settings-security');
    }

    public function settingsAuthentication()
    {
        return view('admin.settings-authentication');
    }

    public function settingsUploadRules()
    {
        return view('admin.settings-upload-rules');
    }

    public function settingsBackupStatus()
    {
        return view('admin.settings-backup-status');
    }

    public function settingsConfiguration()
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized access: System Configuration requires Super Admin privileges.');
        }
        return view('admin.settings-configuration');
    }

    public function updateSettingsGroup(Request $request)
    {
        foreach ($request->except(['_token']) as $key => $value) {
            Setting::set($key, $value, 'system', Str::title(str_replace('_', ' ', $key)));
        }
        return back()->with('success', 'System settings saved successfully!');
    }

    // ==========================================
    // EXTENDED CRUD & MANAGEMENT OPERATIONS
    // ==========================================

    // USER MANAGEMENT CRUD
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|string|in:super_admin,admin,employee,partner,customer',
            'password' => 'required|string|min:6',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'role' => $validated['role'],
                'status' => 'active',
                'password' => Hash::make($validated['password']),
                'email_verified_at' => now(),
            ]);

            $roleRecord = Role::where('name', $validated['role'])->first();
            if ($roleRecord) {
                $user->roles()->syncWithoutDetaching([$roleRecord->id]);
            }

            if ($validated['role'] === 'employee') {
                Employee::create([
                    'user_id' => $user->id,
                    'employee_code' => 'EMP-' . rand(1000, 9999),
                    'department' => $request->input('department', 'Operations'),
                    'designation' => $request->input('designation', 'Loan Officer'),
                    'status' => 'Active',
                ]);
            } elseif ($validated['role'] === 'partner') {
                Partner::create([
                    'user_id' => $user->id,
                    'partner_code' => 'AG-' . rand(1000, 9999),
                    'company_name' => $request->input('company_name', $user->name),
                    'business_type' => 'Individual',
                    'status' => 'Approved',
                ]);
            } elseif ($validated['role'] === 'customer') {
                Customer::create([
                    'user_id' => $user->id,
                    'status' => 'Active',
                ]);
            }

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'user_create',
                'description' => "Created new user {$user->name} ({$user->email}) with role {$user->role}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => User::class,
                'entity_id' => $user->id,
            ]);

            return back()->with('success', "User {$user->name} created successfully!");
        });
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'nullable|string|in:super_admin,admin,employee,partner,customer',
            'status' => 'nullable|string|in:active,suspended',
            'password' => 'nullable|string|min:6',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? $user->phone,
        ];

        if (!empty($validated['status'])) {
            $updateData['status'] = $validated['status'];
        }

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        if (!empty($validated['role']) && Auth::user()->isSuperAdmin()) {
            $updateData['role'] = $validated['role'];
            $roleRecord = Role::where('name', $validated['role'])->first();
            if ($roleRecord) {
                $user->roles()->sync([$roleRecord->id]);
            }
        }

        $user->update($updateData);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'user_update',
            'description' => "Updated user profile for {$user->name} ({$user->email})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => User::class,
            'entity_id' => $user->id,
        ]);

        return back()->with('success', "User {$user->name} updated successfully!");
    }

    public function destroyUser($id)
    {
        if ($id == Auth::id()) {
            return back()->with('error', 'Security constraint: You cannot delete your own logged-in administrator account.');
        }

        $user = User::findOrFail($id);

        if ($user->role === 'super_admin' && User::where('role', 'super_admin')->count() <= 1) {
            return back()->with('error', 'Cannot delete the only Super Admin account in the system.');
        }

        $userName = $user->name;
        $userEmail = $user->email;
        $user->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'user_delete',
            'description' => "Soft deleted user {$userName} ({$userEmail})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => User::class,
            'entity_id' => $id,
        ]);

        return back()->with('success', "User account {$userName} has been safely removed.");
    }

    // ROLE & PERMISSION MANAGEMENT CRUD
    public function updateRole(Request $request, $id)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized access: Role management requires Super Admin privileges.');
        }

        $role = Role::findOrFail($id);
        $validated = $request->validate([
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $role->update($validated);
        return back()->with('success', "Role {$role->display_name} updated successfully!");
    }

    public function updateRolePermissions(Request $request, $id)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized access: Permission configuration requires Super Admin privileges.');
        }

        $role = Role::findOrFail($id);
        $permissionIds = $request->input('permissions', []);
        $role->permissions()->sync($permissionIds);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'role_permissions_update',
            'description' => "Updated permissions for role {$role->name} (" . count($permissionIds) . " permissions assigned)",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Role::class,
            'entity_id' => $role->id,
        ]);

        return back()->with('success', "Permissions updated for role {$role->display_name}!");
    }

    public function destroyRole($id)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized access: Role management requires Super Admin privileges.');
        }

        $role = Role::findOrFail($id);
        $coreRoles = ['super_admin', 'admin', 'employee', 'partner', 'customer'];
        if (in_array(strtolower($role->name), $coreRoles)) {
            return back()->with('error', "System Protection: Core system role '{$role->name}' cannot be deleted.");
        }

        $roleName = $role->display_name ?? $role->name;
        $role->permissions()->detach();
        $role->delete();

        return back()->with('success', "Role {$roleName} deleted successfully!");
    }

    // STAFF / EMPLOYEE MANAGEMENT
    public function updateStaffAccount(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->user_id,
            'phone' => 'nullable|string|max:20',
            'department' => 'required|string',
            'designation' => 'required|string',
            'status' => 'nullable|string|in:Active,Inactive,Suspended',
        ]);

        if ($employee->user) {
            $employee->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? $employee->user->phone,
            ]);
        }

        $employee->update([
            'department' => $validated['department'],
            'designation' => $validated['designation'],
            'status' => $validated['status'] ?? $employee->status,
        ]);

        return back()->with('success', "Staff account for {$employee->user?->name} updated successfully!");
    }

    public function destroyStaffAccount($id)
    {
        $employee = Employee::findOrFail($id);
        $userName = $employee->user?->name ?? 'Staff';
        $employee->delete();

        return back()->with('success', "Staff record for {$userName} deleted successfully!");
    }

    // LOAN PRODUCTS CRUD
    public function updateProduct(Request $request, $id)
    {
        $product = LoanProduct::findOrFail($id);
        $validated = $request->validate([
            'category_id' => 'required|exists:loan_categories,id',
            'name' => 'required|string|max:255',
            'short_description' => 'required|string',
            'min_amount' => 'required|numeric',
            'max_amount' => 'required|numeric',
            'min_rate' => 'required|numeric',
            'max_rate' => 'required|numeric',
        ]);

        $product->update(array_merge($validated, [
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]));

        return back()->with('success', "Loan product {$product->name} updated successfully!");
    }

    public function destroyProduct($id)
    {
        $product = LoanProduct::findOrFail($id);
        $name = $product->name;
        $product->delete();

        return back()->with('success', "Loan product {$name} deleted successfully!");
    }

    // LENDER CRUD
    public function updateLender(Request $request, $id)
    {
        $lender = Lender::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'min_interest_rate' => 'required|numeric',
            'max_interest_rate' => 'required|numeric',
            'min_loan_amount' => 'required|numeric',
            'max_loan_amount' => 'required|numeric',
            'processing_fee_pct' => 'required|numeric',
        ]);

        $lender->update(array_merge($validated, [
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]));

        return back()->with('success', "Lender {$lender->name} updated successfully!");
    }

    public function destroyLender($id)
    {
        $lender = Lender::findOrFail($id);
        $name = $lender->name;
        $lender->delete();

        return back()->with('success', "Lender {$name} deleted successfully!");
    }

    // LENDER SCHEME CRUD
    public function updateLenderScheme(Request $request, $id)
    {
        $scheme = LoanScheme::findOrFail($id);
        $validated = $request->validate([
            'scheme_name' => 'required|string|max:255',
            'interest_rate' => 'required|numeric',
            'processing_fee_text' => 'nullable|string',
            'tenure_options' => 'nullable|string',
        ]);

        $scheme->update(array_merge($validated, [
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]));

        return back()->with('success', "Lender scheme {$scheme->scheme_name} updated successfully!");
    }

    public function destroyLenderScheme($id)
    {
        $scheme = LoanScheme::findOrFail($id);
        $name = $scheme->scheme_name;
        $scheme->delete();

        return back()->with('success', "Scheme {$name} deleted successfully!");
    }

    // LEADS CRUD
    public function storeLead(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'city' => 'nullable|string|max:100',
            'employment_type' => 'nullable|string',
            'monthly_income' => 'nullable|numeric',
            'loan_category_id' => 'required|exists:loan_categories,id',
            'requested_amount' => 'required|numeric',
            'remarks' => 'nullable|string',
        ]);

        $lead = Lead::create(array_merge($validated, [
            'lead_code' => 'LD-' . strtoupper(Str::random(6)),
            'source' => 'Admin Direct',
            'status' => 'New',
        ]));

        return back()->with('success', "Lead {$lead->lead_code} created successfully!");
    }

    public function updateLead(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'city' => 'nullable|string|max:100',
            'requested_amount' => 'required|numeric',
            'status' => 'required|string',
            'employee_id' => 'nullable|exists:employees,id',
            'remarks' => 'nullable|string',
        ]);

        $lead->update($validated);

        return back()->with('success', "Lead {$lead->lead_code} updated successfully!");
    }

    // DOCUMENT VERIFICATION & REJECTION
    public function rejectLoanDocument(Request $request, $id)
    {
        $doc = ApplicationDocument::findOrFail($id);
        $reason = $request->input('remarks') ?? $request->input('rejection_reason', 'Document verification failed. Please re-upload.');

        $doc->update([
            'verification_status' => 'Rejected',
            'rejection_reason' => $reason,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Document marked as rejected: {$reason}");
    }

    // PAYOUT REJECTION
    public function rejectPayout(Request $request, $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $payout = Payout::findOrFail($id);
            $reason = $request->input('remarks', 'Payout rejected by administrator');

            $payout->update([
                'status' => 'Rejected',
                'remarks' => $reason,
                'approved_by' => Auth::id(),
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'payout_rejected',
                'description' => "Payout request #{$payout->id} of ₹" . number_format($payout->amount, 2) . " rejected: {$reason}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Payout::class,
                'entity_id' => $payout->id,
            ]);

            return back()->with('success', "Payout #{$payout->id} has been marked as Rejected.");
        });
    }

    // REAL CSV EXPORT STREAMING
    public function exportApplicationsCsv()
    {
        $filename = 'applications_report_' . date('Y_m_d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Application No', 'Customer Name', 'Customer Email', 'Customer Phone', 'Product', 'Lender', 'Requested Amount', 'Disbursed Amount', 'Status', 'Date']);

            LoanApplication::with(['customer.user', 'product', 'lender'])
                ->chunk(200, function ($apps) use ($handle) {
                    foreach ($apps as $app) {
                        fputcsv($handle, [
                            $app->application_no ?? ('APP-' . $app->id),
                            $app->customer?->user?->name ?? 'N/A',
                            $app->customer?->user?->email ?? 'N/A',
                            $app->customer?->user?->phone ?? 'N/A',
                            $app->product?->name ?? 'N/A',
                            $app->lender?->name ?? 'N/A',
                            $app->requested_amount ?? 0,
                            $app->disbursed_amount ?? 0,
                            $app->status ?? 'Submitted',
                            $app->created_at?->format('Y-m-d H:i') ?? 'N/A',
                        ]);
                    }
                });

            fclose($handle);
        }, 200, $headers);
    }

    public function exportAgentsCsv()
    {
        $filename = 'dsa_partners_report_' . date('Y_m_d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Agent Code', 'Name', 'Email', 'Phone', 'Company', 'Status', 'Total Earnings', 'Joined Date']);

            Partner::with('user')
                ->chunk(200, function ($partners) use ($handle) {
                    foreach ($partners as $partner) {
                        fputcsv($handle, [
                            $partner->partner_code ?? ('AG-' . $partner->id),
                            $partner->user?->name ?? 'N/A',
                            $partner->user?->email ?? 'N/A',
                            $partner->user?->phone ?? 'N/A',
                            $partner->company_name ?? 'Individual',
                            $partner->status ?? 'Pending',
                            $partner->total_earnings ?? 0,
                            $partner->created_at?->format('Y-m-d') ?? 'N/A',
                        ]);
                    }
                });

            fclose($handle);
        }, 200, $headers);
    }

    public function exportAuditLogsCsv()
    {
        $filename = 'audit_logs_report_' . date('Y_m_d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Log ID', 'User Name', 'Action', 'Description', 'IP Address', 'Timestamp']);

            ActivityLog::with('user')
                ->chunk(200, function ($logs) use ($handle) {
                    foreach ($logs as $log) {
                        fputcsv($handle, [
                            $log->id,
                            $log->user?->name ?? 'System',
                            $log->action ?? 'N/A',
                            $log->description ?? '',
                            $log->ip_address ?? '',
                            $log->created_at?->format('Y-m-d H:i:s') ?? '',
                        ]);
                    }
                });

            fclose($handle);
        }, 200, $headers);
    }

    public function exportFinancialsCsv()
    {
        $filename = 'financials_report_' . date('Y_m_d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Payout ID', 'Payout No', 'Partner Name', 'Amount', 'Net Amount', 'Status', 'Reference No', 'Date']);

            Payout::with('partner.user')
                ->chunk(200, function ($payouts) use ($handle) {
                    foreach ($payouts as $p) {
                        fputcsv($handle, [
                            $p->id,
                            $p->payout_no ?? ('PAY-' . $p->id),
                            $p->partner?->user?->name ?? 'N/A',
                            $p->amount ?? 0,
                            $p->net_amount ?? $p->amount ?? 0,
                            $p->status ?? 'Pending',
                            $p->reference_no ?? 'N/A',
                            $p->payout_date ?? $p->created_at?->format('Y-m-d') ?? 'N/A',
                        ]);
                    }
                });

            fclose($handle);
        }, 200, $headers);
    }

    // SYSTEM NOTIFICATIONS
    public function storeNotification(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'target_audience' => 'nullable|string',
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'broadcast_notification',
            'description' => "[{$validated['title']}] " . $validated['message'] . " (Audience: " . ($validated['target_audience'] ?? 'All Users') . ")",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', 'System broadcast notification dispatched successfully!');
    }

    // WORKFLOW OPERATIONS: LOAN APPLICATION, LEAD CONVERSION & PARTNER CREATION
    public function storeApplication(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id' => 'required|exists:loan_products,id',
            'requested_amount' => 'required|numeric|min:1000',
            'lender_id' => 'nullable|exists:lenders,id',
            'partner_id' => 'nullable|exists:partners,id',
            'employee_id' => 'nullable|exists:employees,id',
            'remarks' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $product = LoanProduct::findOrFail($validated['product_id']);
            $appNo = 'APP-' . date('Ymd') . '-' . rand(1000, 9999);

            $application = LoanApplication::create([
                'application_no' => $appNo,
                'customer_id' => $validated['customer_id'],
                'partner_id' => $validated['partner_id'] ?? null,
                'employee_id' => $validated['employee_id'] ?? null,
                'category_id' => $product->category_id,
                'product_id' => $product->id,
                'lender_id' => $validated['lender_id'] ?? null,
                'requested_amount' => $validated['requested_amount'],
                'interest_rate' => $product->min_rate,
                'tenure_months' => $product->min_tenure ?? 12,
                'status' => 'Submitted',
                'remarks' => $validated['remarks'] ?? 'Application created via Admin Management',
                'submitted_at' => now(),
            ]);

            \App\Models\ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'updated_by' => Auth::id(),
                'from_status' => 'New',
                'to_status' => 'Submitted',
                'remarks' => 'Application registered in Admin Master',
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'application_create',
                'description' => "Created loan application #{$application->application_no} for Customer #{$application->customer_id}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => LoanApplication::class,
                'entity_id' => $application->id,
            ]);

            return back()->with('success', "Loan Application #{$application->application_no} created successfully!");
        });
    }

    public function convertLeadToApplication(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        return DB::transaction(function () use ($lead, $request) {
            // Find or create customer account
            $user = User::where('email', $lead->email)->orWhere('phone', $lead->phone)->first();
            if (!$user) {
                $user = User::create([
                    'name' => $lead->full_name,
                    'email' => $lead->email,
                    'phone' => $lead->phone,
                    'role' => 'customer',
                    'status' => 'active',
                    'password' => Hash::make('Findeal@' . rand(1000, 9999) . '!'),
                    'email_verified_at' => now(),
                ]);
                $role = Role::where('name', 'customer')->first();
                if ($role) $user->roles()->syncWithoutDetaching([$role->id]);
            }

            $customer = Customer::where('user_id', $user->id)->first();
            if (!$customer) {
                $customer = Customer::create([
                    'user_id' => $user->id,
                    'city' => $lead->city,
                    'employment_type' => $lead->employment_type,
                    'monthly_income' => $lead->monthly_income,
                    'status' => 'Active',
                ]);
            }

            // Find matching product
            $product = LoanProduct::where('category_id', $lead->loan_category_id)->first() ?? LoanProduct::first();
            $appNo = 'APP-' . date('Ymd') . '-' . rand(1000, 9999);

            $application = LoanApplication::create([
                'application_no' => $appNo,
                'customer_id' => $customer->id,
                'partner_id' => $lead->partner_id,
                'employee_id' => $lead->employee_id ?? Auth::id(),
                'category_id' => $lead->loan_category_id,
                'product_id' => $product?->id ?? 1,
                'requested_amount' => $lead->requested_amount,
                'interest_rate' => $product?->min_rate ?? 10.5,
                'status' => 'Submitted',
                'remarks' => "Converted from Inbound Lead #{$lead->lead_code}",
                'submitted_at' => now(),
            ]);

            $lead->update(['status' => 'Converted']);

            \App\Models\ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'updated_by' => Auth::id(),
                'from_status' => 'Lead Converted',
                'to_status' => 'Submitted',
                'remarks' => "Created via lead conversion #{$lead->lead_code}",
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'lead_converted',
                'description' => "Converted lead #{$lead->lead_code} into application #{$application->application_no}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => LoanApplication::class,
                'entity_id' => $application->id,
            ]);

            return back()->with('success', "Lead #{$lead->lead_code} converted to Loan Application #{$application->application_no} successfully!");
        });
    }

    public function storePartner(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'company_name' => 'nullable|string|max:255',
            'business_type' => 'nullable|string|max:100',
            'password' => 'required|string|min:6',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'role' => 'partner',
                'status' => 'active',
                'password' => Hash::make($validated['password']),
                'email_verified_at' => now(),
            ]);

            $role = Role::where('name', 'partner')->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }

            $partner = Partner::create([
                'user_id' => $user->id,
                'partner_code' => 'AG-' . rand(1000, 9999),
                'company_name' => $validated['company_name'] ?? $user->name,
                'business_type' => $validated['business_type'] ?? 'Individual',
                'status' => 'Approved',
            ]);

            \App\Models\PartnerKyc::create([
                'partner_id' => $partner->id,
                'verification_status' => 'verified',
                'verified_at' => now(),
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'partner_created',
                'description' => "Created and onboarded partner {$partner->partner_code} ({$user->name})",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Partner::class,
                'entity_id' => $partner->id,
            ]);

            return back()->with('success', "Partner {$user->name} ({$partner->partner_code}) onboarded successfully!");
        });
    }
}

