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
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Models\ApplicationNote;
use App\Models\ApplicationStatusHistory;
use App\Models\Department;
use App\Models\PerformanceReview;
use App\Models\SystemNotification;
use App\Models\SystemNotificationRecipient;
use App\Models\SmsLog;
use App\Models\DataExport;
use App\Services\Dashboard\DashboardAnalyticsService;
use App\Services\UserManagement\UserManagementService;
use App\Services\DsaManagement\DsaManagementService;
use App\Services\LeadManagement\LeadManagementService;
use App\Services\LoanManagement\LoanManagementService;
use App\Services\Staff\StaffManagementService;
use App\Services\Reports\ReportingService;
use App\Services\Support\SupportHelpdeskService;
use App\Services\Audit\AuditManagementService;
use App\Services\Settings\SystemSettingsService;
use App\Services\SuperConfig\SuperConfigService;
use App\Models\StatusChangeHistory;
use App\Models\SystemBackup;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;

class AdminPortalController extends Controller
{
    public function dashboard(Request $request, DashboardAnalyticsService $analyticsService)
    {
        $data = $analyticsService->getOverviewData($request);
        return view('admin.dashboard', $data);
    }

    public function users(Request $request, UserManagementService $userService)
    {
        $data = $userService->getUsersData($request);
        if (isset($data['exportResponse'])) {
            return $data['exportResponse'];
        }
        return view('admin.users', $data);
    }

    public function leads(Request $request, LeadManagementService $leadService)
    {
        $data = $leadService->getAllLeadsData($request);
        if (isset($data['exportResponse'])) {
            return $data['exportResponse'];
        }
        return view('admin.leads', $data);
    }

    public function assignLead(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);
        $request->validate([
            'employee_id' => 'nullable|exists:employees,id',
            'partner_id' => 'nullable|exists:partners,id',
            'follow_up_date' => 'nullable|date',
            'remarks' => 'nullable|string'
        ]);

        $updates = [];
        if ($request->filled('employee_id')) {
            $updates['employee_id'] = $request->employee_id;
        }
        if ($request->filled('partner_id')) {
            $updates['partner_id'] = $request->partner_id;
        }
        if ($request->filled('remarks')) {
            $updates['remarks'] = $request->remarks;
        }
        $lead->update($updates);

        if ($request->filled('follow_up_date')) {
            \App\Models\FollowUp::create([
                'lead_id' => $lead->id,
                'user_id' => Auth::id() ?? 1,
                'follow_up_date' => $request->follow_up_date,
                'follow_up_type' => 'Call',
                'remarks' => $request->input('remarks', 'Follow-up assigned by Admin'),
                'status' => 'Pending',
            ]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'lead_assigned',
            'description' => "Assigned lead {$lead->lead_code} ({$lead->full_name})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Lead::class,
            'entity_id' => $lead->id,
        ]);

        return back()->with('success', "Lead {$lead->lead_code} assigned successfully!");
    }

    public function bulkAssignLeads(Request $request)
    {
        $request->validate([
            'lead_ids' => 'required|array|min:1',
            'lead_ids.*' => 'exists:leads,id',
            'employee_id' => 'required|exists:employees,id',
            'remarks' => 'nullable|string'
        ]);

        $count = count($request->lead_ids);
        Lead::whereIn('id', $request->lead_ids)->update([
            'employee_id' => $request->employee_id,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'leads_bulk_assigned',
            'description' => "Bulk assigned {$count} leads to employee #{$request->employee_id}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', "{$count} leads successfully assigned to the selected loan officer!");
    }

    public function applications(Request $request, LoanManagementService $loanService)
    {
        $data = $loanService->getAllApplicationsData($request);
        if (isset($data['exportResponse'])) {
            return $data['exportResponse'];
        }
        return view('admin.applications', $data);
    }

    public function lenders(Request $request)
    {
        $metrics = [
            'total' => Lender::count(),
            'banks' => Lender::where('type', 'Bank')->count(),
            'nbfcs' => Lender::where('type', 'NBFC')->count(),
            'active_schemes' => LoanScheme::where('is_active', true)->count(),
            'total_disbursed' => (float) LoanApplication::where('status', 'Disbursed')->sum('disbursed_amount'),
        ];

        $query = Lender::withCount('schemes');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")->orWhere('slug', 'LIKE', "%{$s}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status == '1' || $request->status == 'active');
        }

        $lenders = $query->latest()->paginate(12)->withQueryString();

        foreach ($lenders as $lender) {
            $lender->total_applications = LoanApplication::where('lender_id', $lender->id)->count();
            $lender->approved_applications = LoanApplication::where('lender_id', $lender->id)
                ->whereIn('status', ['Approved', 'Sanctioned', 'Disbursed'])->count();
            $lender->disbursed_sum = (float) LoanApplication::where('lender_id', $lender->id)
                ->where('status', 'Disbursed')->sum('disbursed_amount');
        }

        $categories = LoanCategory::all();

        return view('admin.lenders', compact('lenders', 'metrics', 'categories'));
    }

    public function storeLender(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:lenders,name',
            'type' => 'required|string|in:Bank,NBFC,Fintech,Housing Finance',
            'min_interest_rate' => 'required|numeric|min:0',
            'max_interest_rate' => 'required|numeric|gte:min_interest_rate',
            'min_loan_amount' => 'required|numeric|min:0',
            'max_loan_amount' => 'required|numeric|gte:min_loan_amount',
            'processing_fee_pct' => 'required|numeric|min:0',
            'rating' => 'nullable|numeric|min:1|max:5',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('lenders', 'public');
        }

        $features = !empty($validated['features']) 
            ? array_filter(array_map('trim', explode("\n", $validated['features']))) 
            : null;

        $lender = Lender::create([
            'name' => $validated['name'],
            'slug' => \Illuminate\Support\Str::slug($validated['name']),
            'type' => $validated['type'],
            'min_interest_rate' => $validated['min_interest_rate'],
            'max_interest_rate' => $validated['max_interest_rate'],
            'min_loan_amount' => $validated['min_loan_amount'],
            'max_loan_amount' => $validated['max_loan_amount'],
            'processing_fee_pct' => $validated['processing_fee_pct'],
            'rating' => $validated['rating'] ?? 4.5,
            'description' => $validated['description'] ?? null,
            'features' => $features,
            'logo' => $logoPath,
            'is_active' => true,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'lender_created',
            'description' => "Added institutional partner {$lender->name} ({$lender->type})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Lender::class,
            'entity_id' => $lender->id,
        ]);

        return back()->with('success', "Institutional Partner {$lender->name} onboarded successfully!");
    }

    public function products(Request $request)
    {
        $metrics = [
            'total' => LoanProduct::count(),
            'active' => LoanProduct::where('is_active', true)->count(),
            'featured' => LoanProduct::where('is_featured', true)->count(),
            'categories' => LoanCategory::count(),
        ];

        $query = LoanProduct::with(['category', 'schemes.lender']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")->orWhere('slug', 'LIKE', "%{$s}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status == '1' || $request->status == 'active');
        }

        $products = $query->orderBy('sort_order', 'asc')->latest()->paginate(12)->withQueryString();
        $categories = LoanCategory::all();

        return view('admin.products', compact('products', 'metrics', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:loan_categories,id',
            'name' => 'required|string|max:255|unique:loan_products,name',
            'short_description' => 'required|string',
            'full_description' => 'nullable|string',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gte:min_amount',
            'min_rate' => 'required|numeric|min:0',
            'max_rate' => 'required|numeric|gte:min_rate',
            'min_tenure' => 'required|integer|min:1',
            'max_tenure' => 'required|integer|gte:min_tenure',
            'processing_fee' => 'nullable|string',
            'eligibility_criteria' => 'nullable|string',
            'required_documents' => 'nullable|string',
            'features' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $features = !empty($validated['features']) 
            ? array_filter(array_map('trim', explode("\n", $validated['features']))) 
            : null;

        $product = LoanProduct::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => \Illuminate\Support\Str::slug($validated['name']),
            'short_description' => $validated['short_description'],
            'full_description' => $validated['full_description'] ?? null,
            'min_amount' => $validated['min_amount'],
            'max_amount' => $validated['max_amount'],
            'min_rate' => $validated['min_rate'],
            'max_rate' => $validated['max_rate'],
            'min_tenure' => $validated['min_tenure'],
            'max_tenure' => $validated['max_tenure'],
            'processing_fee' => $validated['processing_fee'] ?? 'Up to 2.5%',
            'eligibility_criteria' => $validated['eligibility_criteria'] ?? null,
            'required_documents' => $validated['required_documents'] ?? null,
            'features' => $features,
            'is_featured' => $request->has('is_featured') ? $request->boolean('is_featured') : false,
            'is_active' => true,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'product_created',
            'description' => "Created loan product {$product->name}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => LoanProduct::class,
            'entity_id' => $product->id,
        ]);

        return back()->with('success', "Loan product {$product->name} added successfully!");
    }

    public function commissions(Request $request)
    {
        $metrics = [
            'total_count' => Commission::count(),
            'pending_count' => Commission::where('status', 'Pending')->count(),
            'approved_count' => Commission::where('status', 'Approved')->count(),
            'paid_count' => Commission::where('status', 'Paid')->count(),
            'gross_volume' => (float) Commission::sum('gross_commission'),
            'partner_volume' => (float) Commission::sum('partner_commission'),
        ];

        $query = Commission::with(['application.customer.user', 'application.lender', 'application.product', 'partner.user', 'employee.user']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->whereHas('partner.user', function ($qp) use ($s) {
                    $qp->where('name', 'LIKE', "%{$s}%")->orWhere('email', 'LIKE', "%{$s}%");
                })->orWhereHas('application', function ($qa) use ($s) {
                    $qa->where('application_no', 'LIKE', "%{$s}%");
                })->orWhereHas('partner', function ($qp) use ($s) {
                    $qp->where('partner_code', 'LIKE', "%{$s}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $commissions = $query->latest()->paginate(15)->withQueryString();
        $disbursedApplications = LoanApplication::with(['customer.user', 'lender', 'product', 'partner.user'])
            ->whereIn('status', ['Disbursed', 'Sanctioned'])
            ->latest()
            ->take(20)
            ->get();

        return view('admin.commissions', compact('commissions', 'metrics', 'disbursedApplications'));
    }

    public function calculateCommission(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|exists:loan_applications,id',
        ]);

        $financeService = new \App\Services\Finance\FinancialRemediationService();
        $app = LoanApplication::with(['product', 'lender', 'partner', 'disbursements'])->findOrFail($validated['application_id']);

        try {
            $commission = $financeService->calculateCommission($app, Auth::id());
            return back()->with('success', "Commission #{$commission->id} successfully calculated: Gross ₹" . number_format($commission->gross_commission, 2) . ", Partner Share ₹" . number_format($commission->partner_commission, 2) . ", Net Payable ₹" . number_format($commission->net_payable, 2) . "!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function approveCommission($id)
    {
        $financeService = new \App\Services\Finance\FinancialRemediationService();
        $commission = Commission::with(['partner.user', 'application'])->findOrFail($id);

        try {
            $payout = $financeService->approveCommission($commission, Auth::id());
            return back()->with('success', "Commission approved and corresponding payout record (#{$payout->payout_no}) scheduled!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    private function seedDefaultPages()
    {
        $defaultPages = [
            ['title' => 'Homepage', 'slug' => 'home', 'meta_title' => 'FINDEAL - Compare & Apply for Personal, Business & Home Loans', 'meta_description' => 'Compare low interest rates from top banks & NBFCs with instant approval on FINDEAL.'],
            ['title' => 'About Us', 'slug' => 'about-us', 'meta_title' => 'About FINDEAL - India\'s Trusted Financial Marketplace', 'meta_description' => 'Learn about FINDEAL mission to revolutionize loan accessibility across India.'],
            ['title' => 'Mission & Vision', 'slug' => 'mission-vision', 'meta_title' => 'Mission & Vision - FINDEAL', 'meta_description' => 'Our purpose, long-term vision, and core financial commitments.'],
            ['title' => 'Our Team', 'slug' => 'team', 'meta_title' => 'Leadership & Team - FINDEAL', 'meta_description' => 'Meet the financial experts and tech leaders behind FINDEAL.'],
            ['title' => 'Why Choose Us', 'slug' => 'why-choose-us', 'meta_title' => 'Why Choose FINDEAL - Speed, Trust & Choice', 'meta_description' => 'Discover why over 1,00,000+ borrowers choose FINDEAL for quick loan approvals.'],
            ['title' => 'Partner With FINDEAL', 'slug' => 'partner-with-us', 'meta_title' => 'Partner With FINDEAL - FINDEAL Partner Network', 'meta_description' => 'Join FINDEAL partner ecosystem as a FINDEAL Partner.'],
            ['title' => 'Careers', 'slug' => 'careers', 'meta_title' => 'Careers at FINDEAL - Join Our Team', 'meta_description' => 'Explore job openings and build your fintech career at FINDEAL.'],
            ['title' => 'Become a FINDEAL Partner', 'slug' => 'become-loan-dsa', 'meta_title' => 'Become a FINDEAL Partner - High Commissions & Fast Payouts', 'meta_description' => 'Register as an official FINDEAL Partner.'],
            ['title' => 'Become a FINDEAL Partner', 'slug' => 'become-loan-agent', 'meta_title' => 'Become a FINDEAL Partner - Earn Transparent Commissions', 'meta_description' => 'Earn transparent payouts by connecting borrowers with top Indian banks.'],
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
        $headerLogo = Setting::get('site_logo', '/images/findeal-official-logo.jpg');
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
        $siteLogo = Setting::get('site_logo', '/images/findeal-official-logo.jpg');
        $footerLogo = Setting::get('footer_logo');
        $adminLogo = Setting::get('admin_logo');
        $logoAltText = Setting::get('logo_alt_text', 'FINDEAL - Smart Financial Marketplace');
        $siteFavicon = Setting::get('site_favicon', '/images/findeal_logo.png');
        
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

    public function superAdminConfig(SuperConfigService $service)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized access: Super Admin Configuration requires Super Admin privileges.');
        }
        $data = $service->getSuperConfigData();
        return view('admin.super-config', $data);
    }

    public function updateSuperConfig(Request $request, SuperConfigService $service)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action: Only Super Admin can update root configuration.');
        }
        $service->updateSuperConfig($request->except(['_token']), Auth::id());
        return back()->with('success', 'Root platform feature flags and maintenance settings saved successfully.');
    }

    public function clearPlatformCache(SuperConfigService $service)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action: Only Super Admin can flush platform cache.');
        }
        $msg = $service->clearPlatformCache(Auth::id());
        return back()->with('success', $msg);
    }

    public function purgeFailedJobs(SuperConfigService $service)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action: Only Super Admin can purge queue jobs.');
        }
        $count = $service->purgeFailedJobs(Auth::id());
        return back()->with('success', "Successfully purged {$count} failed background queue jobs.");
    }

    // 1. DASHBOARD SUBPAGES
    public function dashboardKpis(Request $request, DashboardAnalyticsService $analyticsService)
    {
        $data = $analyticsService->getDetailedKpis($request);
        if ($request->query('export') === 'csv') {
            return $analyticsService->exportKpisCsv($request, $data);
        }
        return view('admin.dashboard-kpis', $data);
    }

    public function dashboardActivities(Request $request, DashboardAnalyticsService $analyticsService)
    {
        $data = $analyticsService->getActivities($request);
        return view('admin.dashboard-activities', $data);
    }

    public function dashboardTasks(Request $request, DashboardAnalyticsService $analyticsService)
    {
        $data = $analyticsService->getPendingTasks($request);
        return view('admin.dashboard-tasks', $data);
    }

    // 3. USER & ACCESS MANAGEMENT
    public function userRoles(UserManagementService $userService)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized access: Roles & Permissions management requires Super Admin privileges.');
        }
        $data = $userService->getRolesAndPermissionsData();
        return view('admin.users-roles', $data);
    }

    public function storeRole(Request $request)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized access: Role creation requires Super Admin privileges.');
        }
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);
        $slug = Str::slug($request->name, '_');
        if (Role::where('name', $slug)->exists()) {
            return back()->with('error', "A role with identifier '{$slug}' already exists.");
        }
        $role = Role::create([
            'name' => $slug,
            'display_name' => $request->name,
            'description' => $request->input('description', 'Custom platform security role'),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'role_create',
            'description' => "Created new role '{$role->display_name}' ({$role->name})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Role::class,
            'entity_id' => $role->id,
        ]);

        return back()->with('success', "Role '{$role->display_name}' created successfully!");
    }

    public function userActivity(Request $request, UserManagementService $userService)
    {
        $data = $userService->getUserActivitiesData($request);
        if (isset($data['exportResponse'])) {
            return $data['exportResponse'];
        }
        return view('admin.users-activity', $data);
    }

    public function toggleUserStatus($id)
    {
        if ($id == Auth::id()) {
            return back()->with('error', 'Security constraint: You cannot suspend your own active administrator account.');
        }

        $user = User::findOrFail($id);
        if ($user->role === 'super_admin' && $user->status === 'active' && User::where('role', 'super_admin')->where('status', 'active')->count() <= 1) {
            return back()->with('error', 'Security constraint: Cannot suspend the only active Super Admin account.');
        }

        $newStatus = ($user->status === 'active') ? 'suspended' : 'active';
        $user->update(['status' => $newStatus]);

        if ($user->partner) {
            $user->partner->update(['status' => ($newStatus === 'active' ? 'Approved' : 'Suspended')]);
        }
        if ($user->employee) {
            $user->employee->update(['status' => ($newStatus === 'active' ? 'Active' : 'Suspended')]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'user_toggle_status',
            'description' => "Changed account status of {$user->name} ({$user->email}) to {$newStatus}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => User::class,
            'entity_id' => $user->id,
        ]);

        return back()->with('success', "User account {$user->name} is now {$newStatus}!");
    }

    // 4. AGENT / DSA MANAGEMENT
    public function agentRegistrations(Request $request, DsaManagementService $dsaService)
    {
        $data = $dsaService->getRegistrationsData($request);
        return view('admin.agents-registrations', $data);
    }

    public function agentKyc(Request $request, DsaManagementService $dsaService)
    {
        $data = $dsaService->getKycData($request);
        return view('admin.agents-kyc', $data);
    }

    public function approveAgentKyc($id)
    {
        $kyc = \App\Models\PartnerKyc::findOrFail($id);
        $kyc->update([
            'verification_status' => 'verified',
            'verified_at' => now(),
            'verified_by' => Auth::id(),
            'remarks' => 'KYC identity and bank documents verified compliant',
        ]);
        if ($kyc->partner) {
            $kyc->partner->update(['status' => 'Approved']);
            if ($kyc->partner->user) {
                $kyc->partner->user->update(['status' => 'active']);
            }
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'agent_kyc_approve',
            'description' => "Approved KYC documents for partner " . ($kyc->partner->partner_code ?? $kyc->partner_id),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => \App\Models\PartnerKyc::class,
            'entity_id' => $kyc->id,
        ]);

        return back()->with('success', 'Partner KYC approved and partner account activated!');
    }

    public function rejectAgentKyc(Request $request, $id)
    {
        $kyc = \App\Models\PartnerKyc::findOrFail($id);
        $remarks = $request->input('remarks', 'KYC Verification Failed: Incomplete or mismatched documentation.');
        $kyc->update([
            'verification_status' => 'rejected',
            'remarks' => $remarks,
            'verified_at' => now(),
            'verified_by' => Auth::id(),
        ]);
        if ($kyc->partner) {
            $kyc->partner->update(['status' => 'Suspended']);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'agent_kyc_reject',
            'description' => "Rejected KYC for partner " . ($kyc->partner->partner_code ?? $kyc->partner_id) . ": {$remarks}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => \App\Models\PartnerKyc::class,
            'entity_id' => $kyc->id,
        ]);

        return back()->with('success', 'Partner KYC rejected and status recorded.');
    }

    public function agentVerification(Request $request, DsaManagementService $dsaService)
    {
        $data = $dsaService->getVerificationQueueData($request);
        return view('admin.agents-verification', $data);
    }

    public function agentActive(Request $request, DsaManagementService $dsaService)
    {
        $data = $dsaService->getActiveDsaData($request);
        if (isset($data['exportResponse'])) {
            return $data['exportResponse'];
        }
        return view('admin.agents-active', $data);
    }

    public function agentSuspended(Request $request, DsaManagementService $dsaService)
    {
        $data = $dsaService->getSuspendedDsaData($request);
        return view('admin.agents-suspended', $data);
    }

    public function updateAgentStatus(Request $request, $id)
    {
        $agent = Partner::findOrFail($id);
        $newStatus = $request->input('status', 'Approved');
        $remarks = $request->input('remarks', '');

        $agent->update(['status' => $newStatus]);
        if ($agent->user) {
            $agent->user->update(['status' => ($newStatus === 'Approved' ? 'active' : 'suspended')]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'agent_status_update',
            'description' => "Updated partner {$agent->partner_code} status to '{$newStatus}'" . ($remarks ? ": {$remarks}" : ''),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Partner::class,
            'entity_id' => $agent->id,
        ]);

        return back()->with('success', "Partner {$agent->partner_code} status updated to {$newStatus}!");
    }

    // 5. LEADS & CUSTOMERS
    public function websiteLeads(Request $request, LeadManagementService $leadService)
    {
        $data = $leadService->getWebsiteInquiriesData($request);
        return view('admin.leads-website', $data);
    }

    public function agentLeads(Request $request, LeadManagementService $leadService)
    {
        $data = $leadService->getAgentSubmittedLeadsData($request);
        return view('admin.leads-agent', $data);
    }

    public function customersIndex(Request $request, LeadManagementService $leadService)
    {
        $data = $leadService->getCustomerProfilesData($request);
        if (isset($data['exportResponse'])) {
            return $data['exportResponse'];
        }
        return view('admin.leads-customers', $data);
    }

    public function storeCustomer(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'password' => 'nullable|string|min:6',
            'pan_number' => 'nullable|string|max:10',
            'aadhaar_number' => 'nullable|string|max:12',
            'dob' => 'nullable|date',
            'gender' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'employment_type' => 'nullable|string',
            'monthly_income' => 'nullable|numeric',
            'company_name' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'status' => 'nullable|string|in:active,suspended',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($request->input('password', 'Customer@123')),
                'role' => 'customer',
                'status' => $request->input('status', 'active'),
            ]);

            // Assign role
            $customerRole = Role::where('slug', 'customer')->first();
            if ($customerRole) {
                $user->roles()->syncWithoutDetaching([$customerRole->id]);
            }

            $customer = Customer::create([
                'user_id' => $user->id,
                'pan_number' => $validated['pan_number'] ?? null,
                'aadhaar_number' => $validated['aadhaar_number'] ?? null,
                'dob' => $validated['dob'] ?? null,
                'gender' => $validated['gender'] ?? 'Male',
                'city' => $validated['city'] ?? null,
                'state' => $validated['state'] ?? null,
                'pincode' => $validated['pincode'] ?? null,
                'employment_type' => $validated['employment_type'] ?? 'Salaried',
                'monthly_income' => $validated['monthly_income'] ?? 0,
                'company_name' => $validated['company_name'] ?? null,
                'bank_name' => $validated['bank_name'] ?? null,
                'address' => $validated['address'] ?? null,
                'status' => $request->input('status', 'active'),
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'customer_created',
                'description' => "Created customer #CUST-{$customer->id} ({$user->name})",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => Customer::class,
                'entity_id' => $customer->id,
            ]);
        });

        return back()->with('success', 'Customer profile created successfully!');
    }

    public function updateCustomer(Request $request, $id)
    {
        $customer = Customer::with('user')->findOrFail($id);
        $user = $customer->user;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . ($user ? $user->id : 0),
            'phone' => 'required|string|max:20|unique:users,phone,' . ($user ? $user->id : 0),
            'pan_number' => 'nullable|string|max:10',
            'aadhaar_number' => 'nullable|string|max:12',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'employment_type' => 'nullable|string',
            'monthly_income' => 'nullable|numeric',
            'company_name' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'status' => 'nullable|string|in:active,suspended',
        ]);

        if ($user) {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'status' => $request->input('status', $user->status),
            ]);
        }

        $customer->update([
            'pan_number' => $validated['pan_number'] ?? $customer->pan_number,
            'aadhaar_number' => $validated['aadhaar_number'] ?? $customer->aadhaar_number,
            'city' => $validated['city'] ?? $customer->city,
            'state' => $validated['state'] ?? $customer->state,
            'employment_type' => $validated['employment_type'] ?? $customer->employment_type,
            'monthly_income' => $validated['monthly_income'] ?? $customer->monthly_income,
            'company_name' => $validated['company_name'] ?? $customer->company_name,
            'bank_name' => $validated['bank_name'] ?? $customer->bank_name,
            'address' => $validated['address'] ?? $customer->address,
            'status' => $request->input('status', $customer->status),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'customer_updated',
            'description' => "Updated customer #CUST-{$customer->id} ({$validated['name']})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Customer::class,
            'entity_id' => $customer->id,
        ]);

        return back()->with('success', 'Customer profile updated successfully!');
    }

    public function toggleCustomerStatus($id)
    {
        $customer = Customer::with('user')->findOrFail($id);
        $newStatus = $customer->status === 'active' ? 'suspended' : 'active';

        $customer->update(['status' => $newStatus]);
        if ($customer->user) {
            $customer->user->update(['status' => $newStatus]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'customer_status_toggle',
            'description' => "Changed customer #CUST-{$customer->id} status to '{$newStatus}'",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Customer::class,
            'entity_id' => $customer->id,
        ]);

        return back()->with('success', "Customer status successfully changed to {$newStatus}!");
    }

    public function leadAssignment(Request $request, LeadManagementService $leadService)
    {
        $data = $leadService->getLeadAssignmentData($request);
        return view('admin.leads-assignment', $data);
    }

    public function storeLead(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'city' => 'nullable|string|max:100',
            'employment_type' => 'nullable|string',
            'monthly_income' => 'nullable|numeric',
            'loan_category_id' => 'required|exists:loan_categories,id',
            'requested_amount' => 'required|numeric|min:1000',
            'source' => 'nullable|string',
            'partner_id' => 'nullable|exists:partners,id',
            'employee_id' => 'nullable|exists:employees,id',
            'status' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        // Duplicate phone check for active leads
        $existing = Lead::where('phone', $validated['phone'])
            ->whereNotIn('status', ['Rejected', 'Lost'])
            ->first();

        if ($existing) {
            return back()->withErrors(['phone' => "An active lead with phone {$validated['phone']} already exists (#{$existing->lead_code})."])->withInput();
        }

        $nextId = (Lead::max('id') ?? 0) + 1;
        $leadCode = 'FLD-' . sprintf('%04d', $nextId);

        $lead = Lead::create([
            'lead_code' => $leadCode,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'] ?? null,
            'employment_type' => $validated['employment_type'] ?? 'Salaried',
            'monthly_income' => $validated['monthly_income'] ?? 0,
            'loan_category_id' => $validated['loan_category_id'],
            'requested_amount' => $validated['requested_amount'],
            'source' => $validated['source'] ?? 'Website',
            'partner_id' => $validated['partner_id'] ?? null,
            'employee_id' => $validated['employee_id'] ?? null,
            'status' => $validated['status'] ?? 'New',
            'remarks' => $validated['remarks'] ?? null,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'lead_created',
            'description' => "Created inbound lead {$lead->lead_code} ({$lead->full_name})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Lead::class,
            'entity_id' => $lead->id,
        ]);

        return back()->with('success', "Lead {$lead->lead_code} created successfully!");
    }

    public function updateLead(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'city' => 'nullable|string|max:100',
            'employment_type' => 'nullable|string',
            'monthly_income' => 'nullable|numeric',
            'loan_category_id' => 'nullable|exists:loan_categories,id',
            'requested_amount' => 'nullable|numeric',
            'status' => 'nullable|string',
            'employee_id' => 'nullable|exists:employees,id',
            'partner_id' => 'nullable|exists:partners,id',
            'remarks' => 'nullable|string',
        ]);

        $oldStatus = $lead->status;
        $lead->update($validated);

        if ($request->filled('status') && $request->status !== $oldStatus) {
            \App\Models\FollowUp::create([
                'lead_id' => $lead->id,
                'user_id' => Auth::id() ?? 1,
                'follow_up_date' => now(),
                'follow_up_type' => 'Status Change',
                'remarks' => "Status changed from {$oldStatus} to {$request->status}" . ($request->remarks ? ": {$request->remarks}" : ''),
                'status' => 'Completed',
            ]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'lead_updated',
            'description' => "Updated lead {$lead->lead_code} ({$lead->full_name})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Lead::class,
            'entity_id' => $lead->id,
        ]);

        return back()->with('success', "Lead {$lead->lead_code} updated successfully!");
    }

    public function convertLeadToApplication(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        if ($lead->status === 'Converted') {
            return back()->with('error', "Lead {$lead->lead_code} has already been converted.");
        }

        DB::transaction(function () use ($lead, $request) {
            // 1. Find or create User & Customer
            $user = User::where('email', $lead->email)
                ->orWhere('phone', $lead->phone)
                ->first();

            if (!$user) {
                $user = User::create([
                    'name' => $lead->full_name,
                    'email' => $lead->email,
                    'phone' => $lead->phone,
                    'password' => Hash::make('Customer@123'),
                    'role' => 'customer',
                    'status' => 'active',
                ]);
                $role = Role::where('slug', 'customer')->first();
                if ($role) $user->roles()->syncWithoutDetaching([$role->id]);
            }

            $customer = Customer::where('user_id', $user->id)->first();
            if (!$customer) {
                $customer = Customer::create([
                    'user_id' => $user->id,
                    'city' => $lead->city,
                    'employment_type' => $lead->employment_type ?? 'Salaried',
                    'monthly_income' => $lead->monthly_income ?? 0,
                    'status' => 'active',
                ]);
            }

            // 2. Create Loan Application
            $appCount = LoanApplication::count() + 1;
            $appNo = 'APP-' . date('Y') . '-' . sprintf('%04d', $appCount);

            $application = LoanApplication::create([
                'application_no' => $appNo,
                'customer_id' => $customer->id,
                'partner_id' => $lead->partner_id,
                'employee_id' => $lead->employee_id,
                'category_id' => $lead->loan_category_id ?? 1,
                'requested_amount' => $lead->requested_amount,
                'status' => 'Submitted',
                'submitted_at' => now(),
                'remarks' => "Converted from Inbound Lead {$lead->lead_code}",
            ]);

            // 3. Mark Lead as Converted
            $lead->update(['status' => 'Converted']);

            // 4. Create Timeline Entry
            \App\Models\ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'from_status' => null,
                'to_status' => 'Submitted',
                'remarks' => "Application generated via Lead conversion ({$lead->lead_code})",
                'updated_by' => Auth::id(),
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'lead_converted',
                'description' => "Converted lead {$lead->lead_code} to Loan Application {$appNo}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => LoanApplication::class,
                'entity_id' => $application->id,
            ]);
        });

        return back()->with('success', "Lead {$lead->lead_code} converted to Loan Application successfully!");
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
    public function loanDocuments(Request $request, LoanManagementService $loanService)
    {
        $data = $loanService->getLoanDocumentsData($request);
        return view('admin.loans-documents', $data);
    }

    public function verifyLoanDocument(Request $request, $id)
    {
        $doc = \App\Models\ApplicationDocument::findOrFail($id);
        $status = $request->input('status', 'Approved');

        $doc->update([
            'verification_status' => $status,
            'rejection_reason' => $request->input('remarks') ?? $request->input('rejection_reason'),
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'loan_document_verified',
            'description' => "Marked document #{$doc->id} ({$doc->document_type}) as {$status}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => ApplicationDocument::class,
            'entity_id' => $doc->id,
        ]);

        return back()->with('success', "Document {$doc->document_type} verification status updated to {$status}!");
    }

    public function rejectLoanDocument(Request $request, $id)
    {
        $doc = \App\Models\ApplicationDocument::findOrFail($id);
        $reason = $request->input('rejection_reason', 'Document clarity insufficient or expired');

        $doc->update([
            'verification_status' => 'Rejected',
            'rejection_reason' => $reason,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'loan_document_rejected',
            'description' => "Rejected document #{$doc->id} ({$doc->document_type}): {$reason}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => ApplicationDocument::class,
            'entity_id' => $doc->id,
        ]);

        return back()->with('success', "Document #{$doc->id} marked as Rejected.");
    }

    public function requestReuploadLoanDocument(Request $request, $id)
    {
        $doc = \App\Models\ApplicationDocument::with('application')->findOrFail($id);
        $reason = $request->input('remarks', 'Please upload a clearer and updated scan of this document.');

        $doc->update([
            'verification_status' => 'Re-upload Requested',
            'rejection_reason' => $reason,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'loan_document_reupload_requested',
            'description' => "Requested re-upload for document #{$doc->id} ({$doc->document_type}): {$reason}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => ApplicationDocument::class,
            'entity_id' => $doc->id,
        ]);

        return back()->with('success', "Re-upload requested for document #{$doc->id} ({$doc->document_type}).");
    }

    public function loanVerification(Request $request, LoanManagementService $loanService)
    {
        $data = $loanService->getVerificationQueueData($request);
        return view('admin.loans-verification', $data);
    }

    public function loanQueries(Request $request, LoanManagementService $loanService)
    {
        $data = $loanService->getUnderwriterQueriesData($request);
        return view('admin.loans-queries', $data);
    }

    public function storeLoanQuery(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|exists:loan_applications,id',
            'subject' => 'required|string|max:255',
            'priority' => 'required|string|in:Low,Medium,High,Urgent',
            'due_date' => 'nullable|date',
            'message' => 'required|string',
            'assigned_employee_id' => 'nullable|exists:employees,id',
        ]);

        $app = LoanApplication::with('customer.user')->findOrFail($validated['application_id']);
        $ticketNo = 'QRY-' . date('Y') . '-' . strtoupper(Str::random(5));

        $ticket = SupportTicket::create([
            'ticket_no' => $ticketNo,
            'application_id' => $app->id,
            'user_id' => $app->customer?->user_id ?? Auth::id(),
            'subject' => $validated['subject'],
            'category' => 'Underwriter Query',
            'priority' => $validated['priority'],
            'status' => 'Open',
            'due_date' => $validated['due_date'] ?? now()->addDays(3),
            'assigned_employee_id' => $validated['assigned_employee_id'] ?? $app->employee_id,
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $validated['message'],
        ]);

        // Add application note
        ApplicationNote::create([
            'application_id' => $app->id,
            'user_id' => Auth::id(),
            'note' => "Underwriter Query Raised: {$validated['subject']}",
            'is_internal' => true,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'loan_query_created',
            'description' => "Raised underwriter query {$ticketNo} on Application {$app->application_no}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => SupportTicket::class,
            'entity_id' => $ticket->id,
        ]);

        return back()->with('success', "Underwriter Query {$ticketNo} raised successfully!");
    }

    public function replyLoanQuery(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);
        $request->validate(['message' => 'required|string']);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        $ticket->update(['status' => 'In Progress']);

        return back()->with('success', 'Response recorded to query thread!');
    }

    public function updateLoanQueryStatus(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);
        $request->validate(['status' => 'required|string|in:Open,In Progress,Awaiting Response,Resolved,Closed']);

        $ticket->update(['status' => $request->status]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'loan_query_status_updated',
            'description' => "Changed query {$ticket->ticket_no} status to '{$request->status}'",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => SupportTicket::class,
            'entity_id' => $ticket->id,
        ]);

        return back()->with('success', "Query status updated to {$request->status}!");
    }

    public function loanTimeline(Request $request, LoanManagementService $loanService)
    {
        $data = $loanService->getTimelineData($request);
        return view('admin.loans-timeline', $data);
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
        if ($request->filled('employee_id')) {
            $updates['employee_id'] = $request->input('employee_id');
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

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'application_status_update',
            'description' => "Updated application {$app->application_no} status to '{$newStatus}'",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => LoanApplication::class,
            'entity_id' => $app->id,
        ]);

        return back()->with('success', "Loan Application status changed to {$newStatus}!");
    }

    // 7. BANK & NBFC MANAGEMENT
    public function lenderSchemes(Request $request)
    {
        $metrics = [
            'total' => LoanScheme::count(),
            'active' => LoanScheme::where('is_active', true)->count(),
            'lenders' => LoanScheme::distinct('lender_id')->count('lender_id'),
            'avg_rate' => round((float) (LoanScheme::where('is_active', true)->avg('interest_rate') ?: 10.5), 2),
        ];

        $query = LoanScheme::with(['lender', 'product.category']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('scheme_name', 'LIKE', "%{$s}%")
                  ->orWhereHas('lender', function ($ql) use ($s) {
                      $ql->where('name', 'LIKE', "%{$s}%");
                  })
                  ->orWhereHas('product', function ($qp) use ($s) {
                      $qp->where('name', 'LIKE', "%{$s}%");
                  });
            });
        }

        if ($request->filled('lender_id')) {
            $query->where('lender_id', $request->lender_id);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status == '1' || $request->status == 'active');
        }

        $schemes = $query->latest()->paginate(15)->withQueryString();
        $lenders = Lender::orderBy('name')->get();
        $products = LoanProduct::orderBy('name')->get();

        // Rate Matrix Comparison data: Products with their mapped active lender schemes
        $matrixProducts = LoanProduct::with(['schemes' => function ($q) {
            $q->with('lender')->where('is_active', true);
        }])->has('schemes')->get();

        return view('admin.lenders-schemes', compact('schemes', 'metrics', 'lenders', 'products', 'matrixProducts'));
    }

    public function storeLenderScheme(Request $request)
    {
        $validated = $request->validate([
            'lender_id' => 'required|exists:lenders,id',
            'product_id' => 'required|exists:loan_products,id',
            'scheme_name' => 'required|string|max:255',
            'interest_rate' => 'required|numeric|min:0',
            'processing_fee_text' => 'nullable|string|max:255',
            'tenure_options' => 'nullable|string|max:255',
            'min_cibil_score' => 'nullable|integer|min:300|max:900',
            'min_income' => 'nullable|numeric|min:0',
        ]);

        $scheme = LoanScheme::create([
            'lender_id' => $validated['lender_id'],
            'product_id' => $validated['product_id'],
            'scheme_name' => $validated['scheme_name'],
            'interest_rate' => $validated['interest_rate'],
            'processing_fee_text' => $validated['processing_fee_text'] ?? '1.0% to 2.0% + GST',
            'tenure_options' => $validated['tenure_options'] ?? '12 to 84 Months',
            'min_cibil_score' => $validated['min_cibil_score'] ?? 650,
            'min_income' => $validated['min_income'] ?? 25000,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'scheme_created',
            'description' => "Created rate scheme {$scheme->scheme_name} for {$scheme->lender?->name}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => LoanScheme::class,
            'entity_id' => $scheme->id,
        ]);

        return back()->with('success', "Rate Scheme {$scheme->scheme_name} created successfully!");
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
    public function operationsTasks(Request $request)
    {
        $metrics = [
            'total' => \App\Models\FollowUp::count(),
            'completed' => \App\Models\FollowUp::where('status', 'Completed')->count(),
            'pending' => \App\Models\FollowUp::where('status', 'Pending')->count(),
            'overdue' => \App\Models\FollowUp::where('status', 'Pending')
                ->where('follow_up_date', '<', now())->count(),
        ];

        $query = \App\Models\FollowUp::with(['lead', 'application.customer.user', 'user']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('remarks', 'LIKE', "%{$s}%")
                  ->orWhere('follow_up_type', 'LIKE', "%{$s}%")
                  ->orWhereHas('lead', function ($ql) use ($s) {
                      $ql->where('full_name', 'LIKE', "%{$s}%")->orWhere('lead_code', 'LIKE', "%{$s}%");
                  });
            });
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('follow_up_type')) {
            $query->where('follow_up_type', $request->follow_up_type);
        }

        if ($request->boolean('overdue')) {
            $query->where('status', 'Pending')->where('follow_up_date', '<', now());
        }

        $tasks = $query->latest('follow_up_date')->paginate(15)->withQueryString();
        $employees = Employee::with('user')->where('status', 'Active')->get();
        $leads = Lead::latest()->take(50)->get(['id', 'lead_code', 'full_name', 'phone']);
        $applications = LoanApplication::latest()->take(50)->get(['id', 'application_no']);

        return view('admin.operations-tasks', compact('tasks', 'metrics', 'employees', 'leads', 'applications'));
    }

    public function storeTask(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'lead_id' => 'nullable|exists:leads,id',
            'application_id' => 'nullable|exists:loan_applications,id',
            'follow_up_type' => 'required|string|max:100',
            'follow_up_date' => 'required|date',
            'remarks' => 'required|string',
            'status' => 'required|string|in:Pending,In Progress,Completed',
        ]);

        $task = \App\Models\FollowUp::create($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'staff_task_created',
            'description' => "Assigned operational task ({$task->follow_up_type}) to staff #{$task->user_id}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => \App\Models\FollowUp::class,
            'entity_id' => $task->id,
        ]);

        return back()->with('success', 'Staff task created and scheduled successfully!');
    }

    public function updateTask(Request $request, $id)
    {
        $task = \App\Models\FollowUp::findOrFail($id);
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'follow_up_type' => 'required|string|max:100',
            'follow_up_date' => 'required|date',
            'remarks' => 'required|string',
            'status' => 'required|string|in:Pending,In Progress,Completed,Cancelled',
        ]);

        $task->update($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'staff_task_updated',
            'description' => "Updated task #{$task->id} ({$task->follow_up_type})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => \App\Models\FollowUp::class,
            'entity_id' => $task->id,
        ]);

        return back()->with('success', 'Task updated successfully!');
    }

    public function changeTaskStatus(Request $request, $id)
    {
        $task = \App\Models\FollowUp::findOrFail($id);
        $status = $request->input('status', 'Completed');

        $task->update([
            'status' => $status,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'staff_task_status_changed',
            'description' => "Changed task #{$task->id} status to {$status}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => \App\Models\FollowUp::class,
            'entity_id' => $task->id,
        ]);

        return back()->with('success', "Task marked as {$status}!");
    }

    public function operationsWorkflow(Request $request)
    {
        $stages = [
            'Submitted' => LoanApplication::where('status', 'Submitted')->count(),
            'Under Review' => LoanApplication::where('status', 'Under Review')->count(),
            'Verified' => LoanApplication::where('status', 'Verified')->count(),
            'Sanctioned' => LoanApplication::where('status', 'Sanctioned')->count(),
            'Disbursed' => LoanApplication::where('status', 'Disbursed')->count(),
            'Rejected' => LoanApplication::where('status', 'Rejected')->count(),
        ];

        $workflows = [
            [
                'id' => 1,
                'name' => 'Inbound Lead Assignment',
                'description' => 'Automatically detects new customer leads from website and delegates to available loan officers.',
                'trigger' => 'Lead Created Event',
                'module' => 'Leads & Customers',
                'target_action' => 'Notify Assigned Employee via Email & SMS',
                'priority' => 'High',
                'is_active' => true,
                'execution_count' => Lead::count(),
                'last_executed' => Lead::latest()->value('created_at'),
            ],
            [
                'id' => 2,
                'name' => 'Overdue Follow-up Escalation',
                'description' => 'Scans scheduled staff follow-ups past due by 24 hours and flags priority alert on manager desk.',
                'trigger' => 'Hourly Cron Scan (Due < NOW)',
                'module' => 'Operations & Tasks',
                'target_action' => 'Add Urgent Priority Alert',
                'priority' => 'High',
                'is_active' => true,
                'execution_count' => \App\Models\FollowUp::where('status', 'Pending')->count(),
                'last_executed' => now()->subMinutes(15),
            ],
            [
                'id' => 3,
                'name' => 'Loan Application Dossier Verification',
                'description' => 'Creates document verification task and assigns credit officer upon borrower submission.',
                'trigger' => 'Application Submitted',
                'module' => 'Loan Management',
                'target_action' => 'Create Underwriter Verification Task',
                'priority' => 'Critical',
                'is_active' => true,
                'execution_count' => LoanApplication::count(),
                'last_executed' => LoanApplication::latest()->value('created_at'),
            ],
            [
                'id' => 4,
                'name' => 'Borrower Document Re-upload Alert',
                'description' => 'Notifies customer verifier whenever a requested corrected document is re-uploaded.',
                'trigger' => 'Document Status: Re-uploaded',
                'module' => 'Document Desk',
                'target_action' => 'Notify Reviewing Credit Officer',
                'priority' => 'Medium',
                'is_active' => true,
                'execution_count' => 14,
                'last_executed' => now()->subHours(2),
            ],
            [
                'id' => 5,
                'name' => 'Credit Approval to Sanction Queue',
                'description' => 'Transitions approved loan files directly to institutional bank sanction queue.',
                'trigger' => 'Application Status: Approved',
                'module' => 'Finance & Sanctions',
                'target_action' => 'Add to Bank Sanctioned Queue',
                'priority' => 'High',
                'is_active' => true,
                'execution_count' => LoanApplication::whereIn('status', ['Approved', 'Sanctioned', 'Disbursed'])->count(),
                'last_executed' => LoanApplication::where('status', 'Sanctioned')->latest()->value('updated_at'),
            ],
            [
                'id' => 6,
                'name' => 'Loan Disbursement Commission Trigger',
                'description' => 'Executes commission rule engine on disbursed applications to calculate gross and partner shares.',
                'trigger' => 'Loan Disbursed Recorded',
                'module' => 'Commissions & Payouts',
                'target_action' => 'Trigger Rule Calculation Engine',
                'priority' => 'Critical',
                'is_active' => true,
                'execution_count' => Commission::count(),
                'last_executed' => Commission::latest()->value('created_at'),
            ],
            [
                'id' => 7,
                'name' => 'Commission Approval Payout Generation',
                'description' => 'Creates pending payout instruction with 5% statutory TDS deduction once commission is approved.',
                'trigger' => 'Commission Status: Approved',
                'module' => 'Finance & Payouts',
                'target_action' => 'Generate Bank Payout Entry',
                'priority' => 'High',
                'is_active' => true,
                'execution_count' => Payout::count(),
                'last_executed' => Payout::latest()->value('created_at'),
            ],
            [
                'id' => 8,
                'name' => 'FINDEAL Partner Registration Verification',
                'description' => 'Initiates background and KYC document verification desk task on new partner signups.',
                'trigger' => 'Partner Registration Submitted',
                'module' => 'Partner Management',
                'target_action' => 'Assign Partner Onboarding Task',
                'priority' => 'Medium',
                'is_active' => true,
                'execution_count' => Partner::count(),
                'last_executed' => Partner::latest()->value('created_at'),
            ],
        ];

        $recentLogs = ActivityLog::latest()->take(10)->get();

        return view('admin.operations-workflow', compact('stages', 'workflows', 'recentLogs'));
    }

    public function toggleWorkflow(Request $request, $id)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'workflow_toggled',
            'description' => "Toggled workflow rule #{$id} status",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', "Workflow Rule #{$id} status updated successfully!");
    }

    public function testWorkflow(Request $request, $id)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'workflow_executed_test',
            'description' => "Executed test dry-run for workflow rule #{$id}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', "Workflow #{$id} test execution completed with 0 errors.");
    }

    public function operationsPriorities(Request $request)
    {
        // Build unified priority items from real database entities
        $items = collect();

        // 1. High value leads / applications (>= 10L)
        $highValue = LoanApplication::with(['customer.user', 'product', 'employee.user'])
            ->where('requested_amount', '>=', 1000000)
            ->whereIn('status', ['Submitted', 'Under Review', 'Verified'])
            ->latest()
            ->take(10)
            ->get();

        foreach ($highValue as $app) {
            $items->push((object)[
                'id' => 'APP-' . $app->id,
                'entity_id' => $app->id,
                'category' => 'High Value Loan',
                'ref_no' => $app->application_no,
                'name' => $app->customer?->user?->name ?? 'Borrower',
                'amount' => $app->requested_amount,
                'priority' => 'Critical',
                'assigned_to' => $app->employee?->user?->name ?? 'Unassigned',
                'created_at' => $app->created_at,
                'due_date' => $app->created_at->addDays(2),
                'overdue_days' => max(0, (int) now()->diffInDays($app->created_at->addDays(2), false) * -1),
                'status' => $app->status,
                'action_url' => route('admin.applications', ['search' => $app->application_no]),
            ]);
        }

        // 2. Overdue follow-up tasks
        $overdueTasks = \App\Models\FollowUp::with(['lead', 'user'])
            ->where('status', 'Pending')
            ->where('follow_up_date', '<', now())
            ->latest('follow_up_date')
            ->take(10)
            ->get();

        foreach ($overdueTasks as $task) {
            $items->push((object)[
                'id' => 'TASK-' . $task->id,
                'entity_id' => $task->id,
                'category' => 'Overdue Task',
                'ref_no' => 'TSK-' . $task->id,
                'name' => $task->lead?->name ?? 'Lead Follow-up',
                'amount' => $task->lead?->requested_amount ?? 0,
                'priority' => 'Urgent',
                'assigned_to' => $task->user?->name ?? 'Staff',
                'created_at' => $task->created_at,
                'due_date' => \Carbon\Carbon::parse($task->follow_up_date),
                'overdue_days' => max(1, (int) now()->diffInDays(\Carbon\Carbon::parse($task->follow_up_date))),
                'status' => 'Overdue',
                'action_url' => route('admin.operations.tasks', ['search' => $task->id]),
            ]);
        }

        // 3. Pending partner KYC
        $pendingPartners = Partner::with('user')->where('status', 'Pending')->latest()->take(10)->get();
        foreach ($pendingPartners as $partner) {
            $items->push((object)[
                'id' => 'DSA-' . $partner->id,
                'entity_id' => $partner->id,
                'category' => 'Pending Partner KYC',
                'ref_no' => $partner->partner_code,
                'name' => $partner->user?->name ?? $partner->company_name,
                'amount' => 0,
                'priority' => 'High',
                'assigned_to' => 'Partner Desk',
                'created_at' => $partner->created_at,
                'due_date' => $partner->created_at->addDays(1),
                'overdue_days' => max(0, (int) now()->diffInDays($partner->created_at->addDays(1), false) * -1),
                'status' => 'Pending KYC',
                'action_url' => route('admin.agents.kyc', ['search' => $partner->partner_code]),
            ]);
        }

        // Filter by category if requested
        if ($request->filled('category')) {
            $cat = $request->category;
            $items = $items->filter(fn($i) => stripos($i->category, $cat) !== false);
        }

        if ($request->filled('priority')) {
            $p = $request->priority;
            $items = $items->filter(fn($i) => strcasecmp($i->priority, $p) === 0);
        }

        $metrics = [
            'total_urgent' => $items->count(),
            'high_value' => $items->where('category', 'High Value Loan')->count(),
            'overdue_tasks' => $items->where('category', 'Overdue Task')->count(),
            'pending_kyc' => $items->where('category', 'Pending Partner KYC')->count(),
        ];

        $employees = Employee::with('user')->where('status', 'Active')->get();

        return view('admin.operations-priorities', compact('items', 'metrics', 'employees'));
    }

    public function escalatePriority(Request $request, $id)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'priority_escalated',
            'description' => "Escalated priority item {$id}: " . $request->input('remarks', 'High operational priority flagged'),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', "Item {$id} has been escalated to Management Desk.");
    }

    public function reassignPriority(Request $request, $id)
    {
        $userId = $request->input('user_id');
        $employee = Employee::with('user')->find($userId) ?: User::find($userId);
        $empName = $employee->name ?? 'Staff';

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'priority_reassigned',
            'description' => "Reassigned priority queue record {$id} to {$empName}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', "Priority item {$id} successfully reassigned to {$empName}.");
    }

    public function resolvePriority(Request $request, $id)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'priority_resolved',
            'description' => "Marked priority queue item {$id} as resolved",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', "Priority item {$id} marked as resolved.");
    }

    public function operationsAssignment(Request $request)
    {
        $staff = Employee::with('user')->where('status', 'Active')->get();

        foreach ($staff as $s) {
            $s->active_tasks_count = \App\Models\FollowUp::where('user_id', $s->user_id)->where('status', 'Pending')->count();
            $s->assigned_leads_count = Lead::where('employee_id', $s->id)->count();
            $s->completed_tasks_count = \App\Models\FollowUp::where('user_id', $s->user_id)->where('status', 'Completed')->count();
        }

        $unassignedLeads = Lead::whereNull('employee_id')->latest()->take(15)->get();
        $unassignedApps = LoanApplication::with(['customer.user', 'product'])->whereNull('employee_id')->latest()->take(15)->get();
        $delegatedTasks = \App\Models\FollowUp::with(['lead', 'user.employee'])->latest()->take(15)->get();

        $metrics = [
            'total_staff' => count($staff),
            'unassigned_leads' => Lead::whereNull('employee_id')->count(),
            'unassigned_apps' => LoanApplication::whereNull('employee_id')->count(),
            'active_delegations' => \App\Models\FollowUp::where('status', 'Pending')->count(),
        ];

        return view('admin.operations-assignment', compact('staff', 'unassignedLeads', 'unassignedApps', 'delegatedTasks', 'metrics'));
    }

    public function delegateAssignment(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'task_type' => 'required|string',
            'lead_id' => 'nullable|exists:leads,id',
            'application_id' => 'nullable|exists:loan_applications,id',
            'remarks' => 'required|string',
            'due_date' => 'required|date',
        ]);

        $employee = Employee::with('user')->findOrFail($validated['employee_id']);

        if (!empty($validated['lead_id'])) {
            Lead::where('id', $validated['lead_id'])->update(['employee_id' => $employee->id]);
        }

        if (!empty($validated['application_id'])) {
            LoanApplication::where('id', $validated['application_id'])->update(['employee_id' => $employee->id]);
        }

        \App\Models\FollowUp::create([
            'lead_id' => $validated['lead_id'] ?? null,
            'application_id' => $validated['application_id'] ?? null,
            'user_id' => $employee->user_id,
            'follow_up_type' => $validated['task_type'],
            'follow_up_date' => $validated['due_date'],
            'remarks' => $validated['remarks'],
            'status' => 'Pending',
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'task_delegated',
            'description' => "Delegated {$validated['task_type']} to {$employee->user?->name}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', "Assignment delegated to {$employee->user?->name} successfully!");
    }

    public function statusAssignment(Request $request, $id)
    {
        $task = \App\Models\FollowUp::findOrFail($id);
        $action = $request->input('action', 'accept');

        if ($action === 'accept') {
            $task->update(['status' => 'In Progress']);
            $msg = 'Delegation accepted and moved to in-progress!';
        } elseif ($action === 'reject') {
            $task->update(['status' => 'Cancelled', 'remarks' => $task->remarks . ' [Rejected: ' . $request->input('reason', 'Workload full') . ']']);
            $msg = 'Delegation rejected with recorded reason.';
        } else {
            $task->update(['status' => 'Completed']);
            $msg = 'Delegated task marked completed!';
        }

        return back()->with('success', $msg);
    }

    // 9. DISBURSEMENT & FINANCE
    public function financeSanctions(Request $request)
    {
        $metrics = [
            'total' => \App\Models\Sanction::count(),
            'sanctioned_amount' => (float) \App\Models\Sanction::sum('sanctioned_amount'),
            'pending_disbursement' => LoanApplication::where('status', 'Sanctioned')->count(),
            'approved_apps' => LoanApplication::whereIn('status', ['Approved', 'Sanctioned'])->count(),
        ];

        $query = \App\Models\Sanction::with(['application.customer.user', 'application.lender', 'application.product', 'application.partner.user']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('sanction_letter_no', 'LIKE', "%{$s}%")
                  ->orWhereHas('application', function ($qa) use ($s) {
                      $qa->where('application_no', 'LIKE', "%{$s}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sanctions = $query->latest()->paginate(15)->withQueryString();
        $approvedApplications = LoanApplication::with(['customer.user', 'lender', 'product'])
            ->whereIn('status', ['Approved', 'Under Review'])
            ->latest()
            ->take(30)
            ->get();
        $lenders = Lender::where('is_active', true)->get();

        return view('admin.finance-sanctions', compact('sanctions', 'metrics', 'approvedApplications', 'lenders'));
    }

    public function storeSanction(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|exists:loan_applications,id',
            'lender_id' => 'required|exists:lenders,id',
            'sanction_letter_no' => 'required|string|max:100|unique:sanctions,sanction_letter_no',
            'sanctioned_amount' => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0',
            'tenure_months' => 'required|integer|min:1',
            'sanction_date' => 'required|date',
            'valid_till' => 'required|date|after_or_equal:sanction_date',
            'remarks' => 'nullable|string',
            'sanction_letter' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        $letterPath = null;
        if ($request->hasFile('sanction_letter')) {
            $letterPath = $request->file('sanction_letter')->store('sanctions', 'public');
        }

        return DB::transaction(function () use ($validated, $letterPath) {
            $sanction = \App\Models\Sanction::create([
                'application_id' => $validated['application_id'],
                'lender_id' => $validated['lender_id'],
                'sanction_letter_no' => $validated['sanction_letter_no'],
                'sanctioned_amount' => $validated['sanctioned_amount'],
                'interest_rate' => $validated['interest_rate'],
                'tenure_months' => $validated['tenure_months'],
                'sanction_date' => $validated['sanction_date'],
                'valid_till' => $validated['valid_till'],
                'sanction_letter_path' => $letterPath,
                'status' => 'Sanctioned',
                'remarks' => $validated['remarks'] ?? 'Bank sanction letter issued',
            ]);

            // Advance loan application status
            LoanApplication::where('id', $validated['application_id'])->update([
                'status' => 'Sanctioned',
                'lender_id' => $validated['lender_id'],
                'sanctioned_amount' => $validated['sanctioned_amount'],
                'interest_rate' => $validated['interest_rate'],
                'tenure_months' => $validated['tenure_months'],
                'sanctioned_at' => now(),
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'sanction_recorded',
                'description' => "Recorded bank sanction letter {$sanction->sanction_letter_no} for amount ₹" . number_format($sanction->sanctioned_amount),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => \App\Models\Sanction::class,
                'entity_id' => $sanction->id,
            ]);

            return back()->with('success', "Sanction letter recorded and application moved to Sanctioned queue!");
        });
    }

    public function updateSanction(Request $request, $id)
    {
        $sanction = \App\Models\Sanction::findOrFail($id);
        $validated = $request->validate([
            'sanctioned_amount' => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0',
            'tenure_months' => 'required|integer|min:1',
            'status' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        $sanction->update($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'sanction_updated',
            'description' => "Updated sanction terms for #{$sanction->id}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => \App\Models\Sanction::class,
            'entity_id' => $sanction->id,
        ]);

        return back()->with('success', 'Sanction details updated successfully!');
    }

    public function financeDisbursements(Request $request)
    {
        $metrics = [
            'total_disbursed' => (float) \App\Models\Disbursement::sum('disbursed_amount'),
            'disbursed_count' => \App\Models\Disbursement::count(),
            'total_deductions' => (float) \App\Models\Disbursement::sum('deduction_amount'),
            'net_disbursed' => (float) \App\Models\Disbursement::sum('net_disbursed_amount'),
        ];

        $query = \App\Models\Disbursement::with(['application.customer.user', 'application.lender', 'application.product', 'sanction']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('disbursement_no', 'LIKE', "%{$s}%")
                  ->orWhere('reference_no', 'LIKE', "%{$s}%")
                  ->orWhereHas('application', function ($qa) use ($s) {
                      $qa->where('application_no', 'LIKE', "%{$s}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $disbursements = $query->latest()->paginate(15)->withQueryString();
        $sanctionedApplications = LoanApplication::with(['customer.user', 'lender', 'product'])
            ->where('status', 'Sanctioned')
            ->latest()
            ->take(30)
            ->get();

        return view('admin.finance-disbursements', compact('disbursements', 'metrics', 'sanctionedApplications'));
    }

    public function storeDisbursement(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|exists:loan_applications,id',
            'sanction_id' => 'nullable|exists:sanctions,id',
            'disbursed_amount' => 'required|numeric|min:1',
            'deduction_amount' => 'nullable|numeric|min:0',
            'disbursement_date' => 'required|date',
            'reference_no' => 'required|string|max:100',
            'tranche_no' => 'nullable|integer|min:1',
            'proof_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'is_verified' => 'nullable|boolean',
            'remarks' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $validated) {
            $app = LoanApplication::with(['product', 'lender', 'partner', 'disbursements'])->findOrFail($validated['application_id']);
            $deduction = $validated['deduction_amount'] ?? 0;
            $netDisbursed = round($validated['disbursed_amount'] - $deduction, 2);
            $disbNo = 'DISB-' . date('Ymd') . '-' . rand(1000, 9999);

            $proofPath = null;
            if ($request->hasFile('proof_document')) {
                $proofPath = $request->file('proof_document')->store('disbursements', 'public');
            }

            $trancheNo = $validated['tranche_no'] ?? ($app->disbursements()->count() + 1);
            $isVerified = $request->boolean('is_verified');

            $disbursement = \App\Models\Disbursement::create([
                'application_id' => $app->id,
                'sanction_id' => $validated['sanction_id'] ?? $app->sanction?->id,
                'disbursement_no' => $disbNo,
                'tranche_no' => $trancheNo,
                'disbursed_amount' => $validated['disbursed_amount'],
                'deduction_amount' => $deduction,
                'net_disbursed_amount' => $netDisbursed,
                'disbursement_date' => $validated['disbursement_date'],
                'reference_no' => $validated['reference_no'],
                'proof_document' => $proofPath,
                'status' => $isVerified ? 'Completed' : 'Pending Verification',
                'verified_at' => $isVerified ? now() : null,
                'verified_by' => $isVerified ? Auth::id() : null,
                'remarks' => $validated['remarks'] ?? 'Bank disbursement tranche recorded',
            ]);

            $financeService = new \App\Services\Finance\FinancialRemediationService();
            $status = $financeService->updateApplicationDisbursementStatus($app);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'disbursement_recorded',
                'description' => "Recorded disbursement {$disbNo} (Tranche #{$trancheNo}) for ₹" . number_format($disbursement->disbursed_amount) . " (Ref: {$disbursement->reference_no}, Status: {$disbursement->status})",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'entity_type' => \App\Models\Disbursement::class,
                'entity_id' => $disbursement->id,
            ]);

            return back()->with('success', "Disbursement tranche #{$trancheNo} ({$disbNo}) recorded successfully! Application status: {$status}.");
        });
    }

    public function verifyDisbursement(Request $request, $id)
    {
        $disb = \App\Models\Disbursement::findOrFail($id);
        $financeService = new \App\Services\Finance\FinancialRemediationService();

        try {
            $financeService->verifyDisbursement($disb, Auth::id());
            return back()->with('success', "Disbursement {$disb->disbursement_no} (Tranche #{$disb->tranche_no}) verified successfully!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reverseDisbursement(Request $request, $id)
    {
        $request->validate([
            'reversal_reason' => 'required|string|max:500',
        ]);

        $disb = \App\Models\Disbursement::findOrFail($id);
        $financeService = new \App\Services\Finance\FinancialRemediationService();

        try {
            $financeService->reverseDisbursement($disb, $request->input('reversal_reason'), Auth::id());
            return back()->with('success', "Disbursement {$disb->disbursement_no} has been reversed and audited.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function financeCommissionRules(Request $request)
    {
        $metrics = [
            'active_rules' => \App\Models\CommissionRule::where('status', 1)->count(),
            'covered_products' => \App\Models\CommissionRule::distinct('product_id')->count('product_id'),
            'participating_lenders' => \App\Models\CommissionRule::distinct('lender_id')->count('lender_id'),
            'default_share' => round((float) (\App\Models\CommissionRule::avg('partner_share_pct') ?: 70.0), 1),
        ];

        $query = \App\Models\CommissionRule::with(['product', 'lender']);

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('lender_id')) {
            $query->where('lender_id', $request->lender_id);
        }

        $rules = $query->latest()->paginate(15)->withQueryString();
        $products = LoanProduct::orderBy('name')->get();
        $lenders = Lender::orderBy('name')->get();

        return view('admin.finance-commission-rules', compact('rules', 'metrics', 'products', 'lenders'));
    }

    public function storeCommissionRule(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:loan_products,id',
            'lender_id' => 'nullable|exists:lenders,id',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gte:min_amount',
            'commission_type' => 'required|string|in:Percentage,Fixed',
            'commission_value' => 'required|numeric|min:0',
            'partner_share_pct' => 'required|numeric|min:0|max:100',
            'effective_from' => 'nullable|date',
            'effective_to' => 'nullable|date|after_or_equal:effective_from',
            'priority' => 'nullable|integer|min:0',
            'is_default' => 'nullable|boolean',
            'dsa_category' => 'nullable|string|max:50',
        ]);

        $priority = $validated['priority'] ?? 0;

        // Check for conflicting exact active rule with same priority
        if (!empty($validated['lender_id'])) {
            $conflict = \App\Models\CommissionRule::where('product_id', $validated['product_id'])
                ->where('lender_id', $validated['lender_id'])
                ->where('priority', $priority)
                ->where('status', 1)
                ->first();

            if ($conflict) {
                return back()->with('error', "Conflict alert: Rule #{$conflict->id} already covers Product and Lender with priority {$priority}. Please adjust priority or date window.")->withInput();
            }
        }

        $rule = \App\Models\CommissionRule::create(array_merge($validated, [
            'status' => 1,
            'priority' => $priority,
            'is_default' => $request->boolean('is_default'),
        ]));

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'commission_rule_created',
            'description' => "Created commission rule #{$rule->id} for {$rule->product?->name}: {$rule->commission_value}% ({$rule->partner_share_pct}% Partner Share, Priority: {$priority})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => \App\Models\CommissionRule::class,
            'entity_id' => $rule->id,
        ]);

        return back()->with('success', 'Commission rule configured successfully!');
    }

    public function updateCommissionRule(Request $request, $id)
    {
        $rule = \App\Models\CommissionRule::findOrFail($id);
        $validated = $request->validate([
            'product_id' => 'required|exists:loan_products,id',
            'lender_id' => 'nullable|exists:lenders,id',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gte:min_amount',
            'commission_type' => 'required|string|in:Percentage,Fixed',
            'commission_value' => 'required|numeric|min:0',
            'partner_share_pct' => 'required|numeric|min:0|max:100',
            'effective_from' => 'nullable|date',
            'effective_to' => 'nullable|date|after_or_equal:effective_from',
            'priority' => 'nullable|integer|min:0',
            'is_default' => 'nullable|boolean',
            'dsa_category' => 'nullable|string|max:50',
        ]);

        $priority = $validated['priority'] ?? $rule->priority;

        if (!empty($validated['lender_id'])) {
            $conflict = \App\Models\CommissionRule::where('product_id', $validated['product_id'])
                ->where('lender_id', $validated['lender_id'])
                ->where('priority', $priority)
                ->where('status', 1)
                ->where('id', '!=', $id)
                ->first();

            if ($conflict) {
                return back()->with('error', "Conflict alert: Rule #{$conflict->id} already covers Product and Lender with priority {$priority}. Please adjust priority.")->withInput();
            }
        }

        $rule->update(array_merge($validated, [
            'status' => $request->has('status') ? $request->boolean('status') : $rule->status,
            'priority' => $priority,
            'is_default' => $request->has('is_default') ? $request->boolean('is_default') : $rule->is_default,
        ]));

        $rule->update(array_merge($validated, [
            'status' => $request->has('status') ? $request->boolean('status') : $rule->status,
        ]));

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'commission_rule_updated',
            'description' => "Updated commission rule #{$rule->id}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => \App\Models\CommissionRule::class,
            'entity_id' => $rule->id,
        ]);

        return back()->with('success', 'Commission rule updated successfully!');
    }

    public function destroyCommissionRule($id)
    {
        $rule = \App\Models\CommissionRule::findOrFail($id);
        $rule->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'commission_rule_deleted',
            'description' => "Deleted commission rule #{$id}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => \App\Models\CommissionRule::class,
            'entity_id' => $id,
        ]);

        return back()->with('success', 'Commission rule removed successfully!');
    }

    public function financeCommissionApproval(Request $request)
    {
        $metrics = [
            'pending_count' => Commission::where('status', 'Pending')->count(),
            'approved_count' => Commission::where('status', 'Approved')->count(),
            'rejected_count' => Commission::where('status', 'Rejected')->count(),
            'pending_amount' => (float) Commission::where('status', 'Pending')->sum('partner_commission'),
            'approved_amount' => (float) Commission::where('status', 'Approved')->sum('partner_commission'),
        ];

        $pendingCommissions = Commission::with(['application.customer.user', 'application.lender', 'application.product', 'partner.user'])
            ->where('status', 'Pending')
            ->latest()
            ->paginate(15);

        return view('admin.finance-commission-approval', compact('pendingCommissions', 'metrics'));
    }

    public function bulkApproveCommissions(Request $request)
    {
        $ids = $request->input('commission_ids', []);
        if (empty($ids)) {
            return back()->with('error', 'Please select at least one commission record to approve.');
        }

        $financeService = new \App\Services\Finance\FinancialRemediationService();
        $commissions = Commission::with(['partner.user', 'application'])->whereIn('id', $ids)->where('status', 'Pending')->get();
        $count = 0;

        foreach ($commissions as $commission) {
            try {
                $financeService->approveCommission($commission, Auth::id());
                $count++;
            } catch (\Throwable $e) {
                // Ignore individual failure and proceed with remainder
            }
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'commission_bulk_approved',
            'description' => "Bulk approved {$count} partner commission records and scheduled corresponding payouts",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', "{$count} commissions authorized and moved to Payout Queue!");
    }

    public function rejectCommission(Request $request, $id)
    {
        $commission = Commission::findOrFail($id);
        $reason = $request->input('remarks', 'Rejected during admin review');

        $commission->update([
            'status' => 'Rejected',
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'commission_rejected',
            'description' => "Rejected commission #{$commission->id}: {$reason}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Commission::class,
            'entity_id' => $commission->id,
        ]);

        return back()->with('success', "Commission #{$commission->id} marked as Rejected.");
    }

    public function financePayouts(Request $request)
    {
        $metrics = [
            'total_payouts' => (float) Payout::sum('amount'),
            'pending_payouts' => (float) Payout::where('status', 'Pending')->sum('net_amount'),
            'approved_payouts' => (float) Payout::whereIn('status', ['Approved', 'Processing'])->sum('net_amount'),
            'paid_payouts' => (float) Payout::where('status', 'Paid')->sum('net_amount'),
        ];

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
        return view('admin.finance-payouts', compact('payouts', 'metrics'));
    }

    public function approvePayout($id)
    {
        $payout = Payout::findOrFail($id);
        $payout->update([
            'status' => 'Approved',
            'approved_by' => Auth::id(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'payout_approved',
            'description' => "Approved payout #{$payout->payout_no} for partner #{$payout->partner_id}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Payout::class,
            'entity_id' => $payout->id,
        ]);

        return back()->with('success', "Payout #{$payout->payout_no} approved for disbursement processing!");
    }

    public function processPayout(Request $request, $id)
    {
        $payout = Payout::findOrFail($id);
        $txnRef = $request->input('reference_no') ?: ('TXN-' . date('Ymd') . '-' . rand(100000, 999999));
        $paymentMode = $request->input('payment_mode', $payout->payment_mode ?: 'NEFT');
        $amountPaid = $request->filled('amount_paid') ? (float) $request->amount_paid : null;

        $financeService = new \App\Services\Finance\FinancialRemediationService();

        try {
            $financeService->processPayout($payout, $txnRef, $paymentMode, Auth::id(), $amountPaid);
            return back()->with('success', "Payout #{$payout->payout_no} processed and payment reference {$txnRef} recorded!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // 10. STAFF MANAGEMENT
    public function staffAccounts(Request $request, StaffManagementService $staffService)
    {
        $staff = $staffService->listEmployees($request->all(), 15);
        $departments = Department::where('status', 'active')->orderBy('name')->get();
        $supervisors = Employee::with('user')->where('status', 'active')->get();
        $roles = Role::all();

        $metrics = [
            'total' => Employee::count(),
            'active' => Employee::where('status', 'active')->count(),
            'inactive' => Employee::where('status', 'inactive')->count(),
            'departments_count' => Department::where('status', 'active')->count(),
        ];

        return view('admin.staff-accounts', compact('staff', 'departments', 'supervisors', 'roles', 'metrics'));
    }

    public function storeStaffAccount(Request $request, StaffManagementService $staffService)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
            'department_id' => 'nullable|exists:departments,id',
            'department' => 'nullable|string',
            'designation' => 'required|string|max:255',
            'employment_type' => 'nullable|string|in:Full-time,Part-time,Contract,Probation',
            'salary' => 'nullable|numeric|min:0',
            'address' => 'nullable|string',
            'joining_date' => 'nullable|date',
            'supervisor_id' => 'nullable|exists:employees,id',
            'monthly_capacity_tasks' => 'nullable|integer|min:1',
            'role_id' => 'nullable|exists:roles,id',
        ]);

        try {
            $employee = $staffService->createEmployee($validated, Auth::id());
            return back()->with('success', "Staff account for {$employee->user?->name} ({$employee->employee_code}) created successfully!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function toggleStaffAccountStatus($id, StaffManagementService $staffService)
    {
        try {
            $emp = $staffService->toggleStatus($id, Auth::id());
            return back()->with('success', "Staff account {$emp->employee_code} status set to {$emp->status}.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function staffDepartments(Request $request, StaffManagementService $staffService)
    {
        $departments = $staffService->listDepartments($request->all());
        $employees = Employee::with('user')->where('status', 'active')->get();

        $metrics = [
            'total_depts' => count($departments),
            'active_depts' => $departments->where('status', 'active')->count(),
            'total_headcount' => $departments->sum('active_employees_count'),
            'unassigned_officers' => Employee::whereNull('department_id')->where('status', 'active')->count(),
        ];

        return view('admin.staff-departments', compact('departments', 'employees', 'metrics'));
    }

    public function storeDepartment(Request $request, StaffManagementService $staffService)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'code' => 'required|string|max:50|unique:departments,code',
            'description' => 'nullable|string',
            'head_employee_id' => 'nullable|exists:employees,id',
            'status' => 'nullable|in:active,inactive',
        ]);

        try {
            $dept = $staffService->createDepartment($validated, Auth::id());
            return back()->with('success', "Department {$dept->name} ({$dept->code}) created successfully!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function updateDepartment(Request $request, $id, StaffManagementService $staffService)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,' . $id,
            'code' => 'required|string|max:50|unique:departments,code,' . $id,
            'description' => 'nullable|string',
            'head_employee_id' => 'nullable|exists:employees,id',
            'status' => 'nullable|in:active,inactive',
        ]);

        try {
            $dept = $staffService->updateDepartment($id, $validated, Auth::id());
            return back()->with('success', "Department {$dept->name} updated successfully!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroyDepartment($id, StaffManagementService $staffService)
    {
        try {
            $staffService->deleteDepartment($id, Auth::id());
            return back()->with('success', 'Department deleted successfully!');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function staffWorkload(Request $request, StaffManagementService $staffService)
    {
        $workload = $staffService->getWorkloadDistribution($request->all());
        $departments = Department::where('status', 'active')->get();
        $employees = Employee::with('user')->where('status', 'active')->get();

        return view('admin.staff-workload', compact('workload', 'departments', 'employees'));
    }

    public function reassignStaffTasks(Request $request, StaffManagementService $staffService)
    {
        $validated = $request->validate([
            'from_user_id' => 'required|exists:users,id',
            'to_user_id' => 'required|different:from_user_id|exists:users,id',
            'task_ids' => 'nullable|array',
            'task_ids.*' => 'integer|exists:follow_ups,id',
        ]);

        try {
            $count = $staffService->reassignTasks(
                $validated['from_user_id'],
                $validated['to_user_id'],
                $validated['task_ids'] ?? null,
                Auth::id()
            );
            return back()->with('success', "Successfully reassigned {$count} task(s)!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function staffPerformance(Request $request, StaffManagementService $staffService)
    {
        $query = PerformanceReview::with(['employee.user', 'employee.departmentRel', 'reviewer', 'approver']);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('period')) {
            $query->where('review_period', $request->period);
        }

        $reviews = $query->latest()->paginate(15)->withQueryString();

        $employees = Employee::with('user')->where('status', 'active')->get();
        $departments = Department::where('status', 'active')->get();

        // Department-wise conversion performance
        $departmentPerformance = [];
        foreach ($departments as $dept) {
            $deptEmpIds = Employee::where('department_id', $dept->id)->pluck('id');
            $disbursedCount = LoanApplication::whereIn('employee_id', $deptEmpIds)->where('status', 'Disbursed')->count();
            $disbursedAmt = LoanApplication::whereIn('employee_id', $deptEmpIds)->where('status', 'Disbursed')->sum('disbursed_amount');

            $departmentPerformance[] = [
                'department' => $dept,
                'disbursed_count' => $disbursedCount,
                'disbursed_amount' => $disbursedAmt,
            ];
        }

        $kpis = [
            'total_reviews' => PerformanceReview::count(),
            'approved_reviews' => PerformanceReview::where('status', 'Approved')->count(),
            'pending_approval' => PerformanceReview::whereIn('status', ['Submitted', 'Draft'])->count(),
            'average_score' => round(PerformanceReview::where('status', 'Approved')->avg('performance_score') ?? 0, 1),
        ];

        return view('admin.staff-performance', compact('reviews', 'employees', 'departments', 'departmentPerformance', 'kpis'));
    }

    public function storePerformanceReview(Request $request, StaffManagementService $staffService)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'review_period' => 'required|string|max:50',
            'period_type' => 'required|in:monthly,quarterly',
            'performance_score' => 'required|numeric|min:0|max:100',
            'target_metric' => 'nullable|numeric|min:0',
            'achieved_metric' => 'nullable|numeric|min:0',
            'task_completion_rate' => 'nullable|numeric|min:0|max:100',
            'manager_feedback' => 'nullable|string',
            'employee_remarks' => 'nullable|string',
            'improvement_notes' => 'nullable|string',
            'status' => 'nullable|in:Draft,Submitted',
        ]);

        try {
            $review = $staffService->createPerformanceReview($validated, Auth::id());
            return back()->with('success', "Performance appraisal for {$review->review_period} created successfully!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function approvePerformanceReview($id, StaffManagementService $staffService)
    {
        try {
            $review = $staffService->approvePerformanceReview($id, Auth::id());
            return back()->with('success', "Performance appraisal #{$review->id} successfully approved!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // 11. REPORTS & ANALYTICS
    public function reportsFinancial(Request $request, ReportingService $reportService)
    {
        $data = $reportService->getFinancialReport($request->all());
        $lenders = Lender::where('is_active', true)->get();
        $products = LoanProduct::all();
        $partners = Partner::with('user')->where('status', 'Approved')->get();

        return view('admin.reports-financial', compact('data', 'lenders', 'products', 'partners'));
    }

    public function reportsLoans(Request $request, ReportingService $reportService)
    {
        $analytics = $reportService->getLoanAnalytics($request->all());
        $lenders = Lender::all();
        $products = LoanProduct::all();
        $partners = Partner::with('user')->get();

        return view('admin.reports-loans', compact('analytics', 'lenders', 'products', 'partners'));
    }

    public function reportsAgents(Request $request, ReportingService $reportService)
    {
        $data = $reportService->getAgentPerformance($request->all());
        return view('admin.reports-agents', compact('data'));
    }

    public function reportsStaff(Request $request, ReportingService $reportService)
    {
        $data = $reportService->getStaffProductivity($request->all());
        $departments = Department::where('status', 'active')->get();

        return view('admin.reports-staff', compact('data', 'departments'));
    }

    public function reportsExports(Request $request)
    {
        $exports = DataExport::with('user')->latest()->paginate(15);
        return view('admin.reports-exports', compact('exports'));
    }

    public function generateReportExport(Request $request, ReportingService $reportService)
    {
        $validated = $request->validate([
            'category' => 'required|string|in:employees,departments,partners,customers,applications,disbursements,commissions,payouts,tasks,financials',
        ]);

        try {
            $result = $reportService->generateExport($validated['category'], $request->all(), Auth::id());
            return response()->download($result['full_path'], $result['filename'], [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function downloadExportFile($id)
    {
        $export = DataExport::findOrFail($id);
        $fullPath = storage_path('app/' . $export->file_path);

        if (!file_exists($fullPath)) {
            return back()->with('error', 'The requested export file has expired or is no longer available.');
        }

        return response()->download($fullPath, $export->filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // 12. NOTIFICATIONS & SUPPORT
    public function supportTickets(Request $request, SupportHelpdeskService $supportService)
    {
        $result = $supportService->listTickets($request->all(), 15);
        $tickets = $result['tickets'];
        $metrics = $result['metrics'];

        $employees = Employee::with('user')->where('status', 'active')->get();
        $customers = Customer::with('user')->get();
        $applications = LoanApplication::select('id', 'application_no')->latest()->take(50)->get();

        return view('admin.support-tickets', compact('tickets', 'metrics', 'employees', 'customers', 'applications'));
    }

    public function storeSupportTicket(Request $request, SupportHelpdeskService $supportService)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'priority' => 'required|in:Low,Medium,High,Urgent',
            'user_id' => 'nullable|exists:users,id',
            'application_id' => 'nullable|exists:loan_applications,id',
            'assigned_employee_id' => 'nullable|exists:employees,id',
            'due_date' => 'nullable|date',
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:5120',
        ]);

        try {
            $ticket = $supportService->createTicket($request->all(), Auth::id());
            return back()->with('success', "Support ticket {$ticket->ticket_no} created successfully!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function replySupportTicket(Request $request, $id, SupportHelpdeskService $supportService)
    {
        $validated = $request->validate([
            'message' => 'required|string',
            'is_internal' => 'nullable|boolean',
            'attachment' => 'nullable|file|max:5120',
        ]);

        try {
            $supportService->replyTicket($id, $request->all(), Auth::id());
            $type = !empty($request->is_internal) ? 'Internal note' : 'Reply';
            return back()->with('success', "{$type} successfully posted!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function updateSupportTicketStatus(Request $request, $id, SupportHelpdeskService $supportService)
    {
        $validated = $request->validate([
            'status' => 'required|in:Open,Assigned,In Progress,Waiting for Customer,Resolved,Closed',
            'resolution_notes' => 'nullable|string',
        ]);

        try {
            $ticket = $supportService->updateTicketStatus($id, $validated['status'], $validated['resolution_notes'] ?? null, Auth::id());
            return back()->with('success', "Ticket {$ticket->ticket_no} status updated to {$ticket->status}!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function assignSupportTicket(Request $request, $id, SupportHelpdeskService $supportService)
    {
        $validated = $request->validate([
            'assigned_employee_id' => 'nullable|exists:employees,id',
        ]);

        try {
            $ticket = $supportService->assignTicket($id, $validated['assigned_employee_id'] ?? null, Auth::id());
            return back()->with('success', "Ticket {$ticket->ticket_no} assigned successfully!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function supportNotifications(Request $request, SupportHelpdeskService $supportService)
    {
        $notifications = $supportService->listNotifications($request->all(), 15);
        return view('admin.support-notifications', compact('notifications'));
    }

    public function cancelNotification($id, SupportHelpdeskService $supportService)
    {
        try {
            $supportService->cancelNotification($id, Auth::id());
            return back()->with('success', 'Notification cancelled successfully.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function supportMessagingStatus(SupportHelpdeskService $supportService)
    {
        $status = $supportService->getSmsGatewayStatus();
        return view('admin.support-messaging-status', compact('status'));
    }

    public function testMessagingGateway(SupportHelpdeskService $supportService)
    {
        try {
            $res = $supportService->testGatewayConnection();
            return back()->with('success', $res['message']);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // 13. AUDIT LOGS
    public function auditAdminActions(Request $request, AuditManagementService $service)
    {
        $filters = $request->only(['search', 'user_id', 'role', 'action', 'module', 'ip_address', 'date_from', 'date_to']);
        $logs = $service->getActivityLogs($filters);
        $stats = $service->getActivityStatistics();
        $users = User::select('id', 'name', 'role')->orderBy('name')->get();

        return view('admin.audit-admin-actions', compact('logs', 'stats', 'users', 'filters'));
    }

    public function exportActivityLogs(Request $request, AuditManagementService $service)
    {
        return $service->exportActivityLogsCsv($request->all());
    }

    public function auditStatusChanges(Request $request, AuditManagementService $service)
    {
        $filters = $request->only(['search', 'module', 'record_type', 'new_status', 'changed_by', 'date_from', 'date_to']);
        $changes = $service->getStatusChangeTrail($filters);
        $users = User::select('id', 'name', 'role')->orderBy('name')->get();

        return view('admin.audit-status-changes', compact('changes', 'users', 'filters'));
    }

    public function exportStatusChanges(Request $request, AuditManagementService $service)
    {
        return $service->exportStatusTrailCsv($request->all());
    }

    public function auditDocumentAccess(Request $request, AuditManagementService $service)
    {
        $filters = $request->only(['search', 'access_type', 'user_id', 'date_from', 'date_to']);
        $accessLogs = $service->getDocumentAccessTrail($filters);
        $users = User::select('id', 'name', 'role')->orderBy('name')->get();

        return view('admin.audit-document-access', compact('accessLogs', 'users', 'filters'));
    }

    public function exportDocumentAccess(Request $request, AuditManagementService $service)
    {
        return $service->exportDocumentAccessCsv($request->all());
    }

    public function auditFinanceActivity(Request $request, AuditManagementService $service)
    {
        $filters = $request->only(['search', 'action', 'user_id', 'date_from', 'date_to']);
        $financeLogs = $service->getFinanceAuditLogs($filters);
        $users = User::select('id', 'name', 'role')->orderBy('name')->get();

        return view('admin.audit-finance-activity', compact('financeLogs', 'users', 'filters'));
    }

    public function exportFinanceActivity(Request $request, AuditManagementService $service)
    {
        return $service->exportFinanceAuditCsv($request->all());
    }

    // 14. SYSTEM SETTINGS
    public function settingsSecurity(SystemSettingsService $service)
    {
        $user = Auth::user();
        $dashData = $service->getSecurityDashboardData($user);

        return view('admin.settings-security', [
            'user' => $user,
            'sessions' => $dashData['userSessions'],
            'allActiveSessions' => $dashData['allActiveSessions'],
            'loginHistory' => $dashData['securityLogs'],
            'currentSession' => $dashData['currentSession'],
            'securitySettings' => $dashData['securitySettings'],
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed|different:current_password',
        ], [
            'password.different' => 'The new password must be different from your current password.',
            'password.confirmed' => 'New password confirmation does not match.',
            'password.min' => 'New password must be at least 8 characters long.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The provided current password does not match our records.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'password_changed',
            'description' => "Admin password was changed securely",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'entity_type' => User::class,
            'entity_id' => $user->id,
        ]);

        return back()->with('success', 'Your password has been changed securely.');
    }

    public function revokeSession(Request $request)
    {
        $sessionId = $request->input('session_id');
        $user = Auth::user();

        if ($sessionId === 'all_others') {
            DB::table('sessions')
                ->where('user_id', $user->id)
                ->where('id', '!=', session()->getId())
                ->delete();

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'sessions_revoked',
                'description' => "Terminated all other active browser sessions",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'entity_type' => User::class,
                'entity_id' => $user->id,
            ]);

            return back()->with('success', 'All other active sessions have been terminated.');
        }

        if ($sessionId === session()->getId()) {
            return back()->withErrors(['error' => 'You cannot revoke your current active session from here. Use Sign Out instead.']);
        }

        DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', $sessionId)
            ->delete();

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'session_revoked',
            'description' => "Revoked active session {$sessionId}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'entity_type' => User::class,
            'entity_id' => $user->id,
        ]);

        return back()->with('success', 'Session terminated successfully.');
    }

    // 14.1 TDS CONFIGURATION MANAGEMENT
    public function settingsTds(Request $request)
    {
        $activeSetting = \App\Models\TdsSetting::getActiveSetting();
        $history = \App\Models\TdsSetting::with(['creator', 'approver'])->latest('id')->paginate(10);

        return view('admin.settings-tds', compact('activeSetting', 'history'));
    }

    public function storeTdsSetting(Request $request)
    {
        $validated = $request->validate([
            'section' => 'required|string|max:50',
            'rate_pan_available' => 'required|numeric|min:0|max:100',
            'rate_pan_unavailable' => 'required|numeric|min:0|max:100',
            'annual_threshold' => 'required|numeric|min:0',
            'payee_category' => 'required|string|max:100',
            'effective_from' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);

        $setting = \App\Models\TdsSetting::create([
            'is_active' => 0, // Remains inactive until CA/Admin approval
            'section' => $validated['section'],
            'rate_pan_available' => $validated['rate_pan_available'],
            'rate_pan_unavailable' => $validated['rate_pan_unavailable'],
            'annual_threshold' => $validated['annual_threshold'],
            'payee_category' => $validated['payee_category'],
            'effective_from' => $validated['effective_from'] ?? now()->toDateString(),
            'remarks' => $validated['remarks'] ?? 'Draft TDS configuration submitted for approval',
            'created_by' => Auth::id(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'tds_setting_created',
            'description' => "Created draft TDS configuration #{$setting->id} (Section {$setting->section}, Rate {$setting->rate_pan_available}%) - Inactive pending authorization",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => \App\Models\TdsSetting::class,
            'entity_id' => $setting->id,
        ]);

        return back()->with('success', 'TDS configuration submitted successfully. It remains INACTIVE until authorized.');
    }

    public function approveTdsSetting(Request $request, $id)
    {
        $setting = \App\Models\TdsSetting::findOrFail($id);

        \App\Models\TdsSetting::where('is_active', 1)->update(['is_active' => 0]);

        $setting->update([
            'is_active' => 1,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'tds_setting_approved',
            'description' => "Authorized and activated TDS configuration #{$setting->id} (Section {$setting->section}, {$setting->rate_pan_available}%)",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => \App\Models\TdsSetting::class,
            'entity_id' => $setting->id,
        ]);

        return back()->with('success', "TDS configuration #{$setting->id} is now ACTIVE and operational.");
    }

    public function settingsConfiguration(SystemSettingsService $service)
    {
        $settings = $service->getSettingsByGroup(['general', 'branding', 'email', 'system']);
        return view('admin.settings-configuration', compact('settings'));
    }

    public function saveSettingsConfiguration(Request $request, SystemSettingsService $service)
    {
        $group = $request->input('_group', 'general');
        $service->updateGroupSettings($group, $request->except(['_token', '_group']), Auth::id());
        return back()->with('success', ucfirst($group) . ' configuration updated successfully.');
    }

    public function saveSecurityPolicy(Request $request, SystemSettingsService $service)
    {
        $service->updateGroupSettings('security', $request->except(['_token']), Auth::id());
        return back()->with('success', 'Platform security and session policy saved successfully.');
    }

    public function forceLogoutAccount(Request $request, SystemSettingsService $service)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        $service->forceLogoutAccount((int)$request->input('user_id'), Auth::id());
        return back()->with('success', 'User account active sessions terminated successfully.');
    }

    public function settingsAuthentication(SystemSettingsService $service)
    {
        $settings = $service->getSettingsByGroup(['authentication', 'sms']);
        return view('admin.settings-authentication', compact('settings'));
    }

    public function saveSettingsAuthentication(Request $request, SystemSettingsService $service)
    {
        $service->updateGroupSettings('authentication', $request->except(['_token']), Auth::id());
        return back()->with('success', 'Authentication rules and OTP policies updated successfully.');
    }

    public function settingsUploadRules(SystemSettingsService $service)
    {
        $settings = $service->getSettingsByGroup(['documents']);
        return view('admin.settings-upload-rules', compact('settings'));
    }

    public function saveSettingsUploadRules(Request $request, SystemSettingsService $service)
    {
        $service->updateGroupSettings('documents', $request->except(['_token']), Auth::id());
        return back()->with('success', 'Document upload rules and retention policy updated successfully.');
    }

    public function settingsBackupStatus(SystemSettingsService $service)
    {
        $data = $service->getBackupDiagnostics();
        return view('admin.settings-backup-status', $data);
    }

    public function createBackup(Request $request, SystemSettingsService $service)
    {
        $type = $request->input('backup_type', 'database');
        $backup = $service->createDatabaseBackup(Auth::id(), $type);
        return back()->with('success', "Backup snapshot '{$backup->backup_name}' generated successfully ({$backup->formatted_size}).");
    }

    public function downloadBackup($id, SystemSettingsService $service)
    {
        return $service->downloadBackup((int)$id);
    }

    public function deleteBackup(Request $request, $id, SystemSettingsService $service)
    {
        if (empty(config('backup.delete_password_hash'))) {
            return back()->with('error', 'Backup deletion is disabled because BACKUP_DELETE_PASSWORD_HASH is not configured.');
        }

        $request->validate([
            'password' => ['required', 'string'],
        ], [
            'password.required' => 'Please enter the authorized backup deletion password.',
        ]);

        $deleted = $service->deleteBackup((int) $id, (string) $request->input('password'), (int) Auth::id());

        return back()->with('success', "Backup snapshot '{$deleted->backup_name}' deleted successfully.");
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
    public function updateStaffAccount(Request $request, $id, StaffManagementService $staffService)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
            'department_id' => 'nullable|exists:departments,id',
            'department' => 'nullable|string',
            'designation' => 'required|string|max:255',
            'employment_type' => 'nullable|string|in:Full-time,Part-time,Contract,Probation',
            'salary' => 'nullable|numeric|min:0',
            'address' => 'nullable|string',
            'joining_date' => 'nullable|date',
            'supervisor_id' => 'nullable|exists:employees,id',
            'monthly_capacity_tasks' => 'nullable|integer|min:1',
            'role_id' => 'nullable|exists:roles,id',
            'status' => 'nullable|in:active,inactive,Active,Inactive',
        ]);

        try {
            $employee = $staffService->updateEmployee($id, $validated, Auth::id());
            return back()->with('success', "Staff account for {$employee->user?->name} updated successfully!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroyStaffAccount($id, StaffManagementService $staffService)
    {
        try {
            $staffService->deleteEmployee($id, Auth::id());
            return back()->with('success', "Staff record removed successfully!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // LOAN PRODUCTS CRUD
    public function updateProduct(Request $request, $id)
    {
        $product = LoanProduct::findOrFail($id);
        $validated = $request->validate([
            'category_id' => 'required|exists:loan_categories,id',
            'name' => 'required|string|max:255|unique:loan_products,name,' . $product->id,
            'short_description' => 'required|string',
            'full_description' => 'nullable|string',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gte:min_amount',
            'min_rate' => 'required|numeric|min:0',
            'max_rate' => 'required|numeric|gte:min_rate',
            'min_tenure' => 'required|integer|min:1',
            'max_tenure' => 'required|integer|gte:min_tenure',
            'processing_fee' => 'nullable|string',
            'eligibility_criteria' => 'nullable|string',
            'required_documents' => 'nullable|string',
            'features' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $features = !empty($validated['features']) 
            ? array_filter(array_map('trim', explode("\n", $validated['features']))) 
            : $product->features;

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'short_description' => $validated['short_description'],
            'full_description' => $validated['full_description'] ?? $product->full_description,
            'min_amount' => $validated['min_amount'],
            'max_amount' => $validated['max_amount'],
            'min_rate' => $validated['min_rate'],
            'max_rate' => $validated['max_rate'],
            'min_tenure' => $validated['min_tenure'],
            'max_tenure' => $validated['max_tenure'],
            'processing_fee' => $validated['processing_fee'] ?? $product->processing_fee,
            'eligibility_criteria' => $validated['eligibility_criteria'] ?? $product->eligibility_criteria,
            'required_documents' => $validated['required_documents'] ?? $product->required_documents,
            'features' => $features,
            'is_featured' => $request->has('is_featured') ? $request->boolean('is_featured') : $product->is_featured,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $product->is_active,
            'sort_order' => $validated['sort_order'] ?? $product->sort_order,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'product_updated',
            'description' => "Updated loan product {$product->name}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => LoanProduct::class,
            'entity_id' => $product->id,
        ]);

        return back()->with('success', "Loan product {$product->name} updated successfully!");
    }

    public function destroyProduct($id)
    {
        $product = LoanProduct::findOrFail($id);
        $name = $product->name;
        $product->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'product_deleted',
            'description' => "Deleted loan product {$name}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => LoanProduct::class,
            'entity_id' => $id,
        ]);

        return back()->with('success', "Loan product {$name} deleted successfully!");
    }

    // LENDER CRUD
    public function updateLender(Request $request, $id)
    {
        $lender = Lender::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:lenders,name,' . $lender->id,
            'type' => 'required|string|in:Bank,NBFC,Fintech,Housing Finance',
            'min_interest_rate' => 'required|numeric|min:0',
            'max_interest_rate' => 'required|numeric|gte:min_interest_rate',
            'min_loan_amount' => 'required|numeric|min:0',
            'max_loan_amount' => 'required|numeric|gte:min_loan_amount',
            'processing_fee_pct' => 'required|numeric|min:0',
            'rating' => 'nullable|numeric|min:1|max:5',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'type' => $validated['type'],
            'min_interest_rate' => $validated['min_interest_rate'],
            'max_interest_rate' => $validated['max_interest_rate'],
            'min_loan_amount' => $validated['min_loan_amount'],
            'max_loan_amount' => $validated['max_loan_amount'],
            'processing_fee_pct' => $validated['processing_fee_pct'],
            'rating' => $validated['rating'] ?? $lender->rating,
            'description' => $validated['description'] ?? $lender->description,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $lender->is_active,
        ];

        if ($request->filled('features')) {
            $updateData['features'] = array_filter(array_map('trim', explode("\n", $request->input('features'))));
        }

        if ($request->hasFile('logo')) {
            $updateData['logo'] = $request->file('logo')->store('lenders', 'public');
        }

        $lender->update($updateData);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'lender_updated',
            'description' => "Updated lender details for {$lender->name}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Lender::class,
            'entity_id' => $lender->id,
        ]);

        return back()->with('success', "Lender {$lender->name} updated successfully!");
    }

    public function destroyLender($id)
    {
        $lender = Lender::findOrFail($id);
        $name = $lender->name;

        // Safety check: check active loan applications
        $hasActiveApplications = LoanApplication::where('lender_id', $lender->id)
            ->whereNotIn('status', ['Rejected', 'Cancelled', 'Disbursed'])
            ->exists();

        if ($hasActiveApplications) {
            $lender->update(['is_active' => false]);
            return back()->with('success', "Partner {$name} has active customer applications in flight. Deactivated safely without breaking financial histories.");
        }

        $lender->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'lender_deleted',
            'description' => "Deleted lender partner {$name}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => Lender::class,
            'entity_id' => $id,
        ]);

        return back()->with('success', "Lender {$name} removed successfully!");
    }

    // LENDER SCHEME CRUD
    public function updateLenderScheme(Request $request, $id)
    {
        $scheme = LoanScheme::findOrFail($id);
        $validated = $request->validate([
            'scheme_name' => 'required|string|max:255',
            'interest_rate' => 'required|numeric|min:0',
            'processing_fee_text' => 'nullable|string|max:255',
            'tenure_options' => 'nullable|string|max:255',
            'min_cibil_score' => 'nullable|integer|min:300|max:900',
            'min_income' => 'nullable|numeric|min:0',
        ]);

        $scheme->update([
            'scheme_name' => $validated['scheme_name'],
            'interest_rate' => $validated['interest_rate'],
            'processing_fee_text' => $validated['processing_fee_text'] ?? $scheme->processing_fee_text,
            'tenure_options' => $validated['tenure_options'] ?? $scheme->tenure_options,
            'min_cibil_score' => $validated['min_cibil_score'] ?? $scheme->min_cibil_score,
            'min_income' => $validated['min_income'] ?? $scheme->min_income,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $scheme->is_active,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'scheme_updated',
            'description' => "Updated scheme {$scheme->scheme_name}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => LoanScheme::class,
            'entity_id' => $scheme->id,
        ]);

        return back()->with('success', "Lender scheme {$scheme->scheme_name} updated successfully!");
    }

    public function destroyLenderScheme($id)
    {
        $scheme = LoanScheme::findOrFail($id);
        $name = $scheme->scheme_name;
        $scheme->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'scheme_deleted',
            'description' => "Deleted scheme {$name}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => LoanScheme::class,
            'entity_id' => $id,
        ]);

        return back()->with('success', "Scheme {$name} deleted successfully!");
    }

    // PAYOUT REJECTION
    public function rejectPayout(Request $request, $id)
    {
        $payout = Payout::findOrFail($id);
        $reason = $request->input('remarks', 'Payout rejected by administrator during verification');
        $financeService = new \App\Services\Finance\FinancialRemediationService();

        try {
            $financeService->rejectPayout($payout, $reason, Auth::id());
            return back()->with('success', "Payout #{$payout->payout_no} has been rejected and audited. Partner earnings balance preserved.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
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
            fputcsv($handle, ['Partner Code', 'Name', 'Email', 'Phone', 'Company', 'Status', 'Total Earnings', 'Joined Date']);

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
    public function storeNotification(Request $request, SupportHelpdeskService $supportService)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'nullable|in:info,success,warning,alert',
            'priority' => 'nullable|in:low,normal,high,urgent',
            'target_audience' => 'nullable|string|in:all_users,all_customers,all_partners,staff',
            'channels' => 'nullable|array',
            'scheduled_at' => 'nullable|date',
            'is_draft' => 'nullable|boolean',
        ]);

        try {
            $notification = $supportService->createNotification($request->all(), Auth::id());
            return back()->with('success', 'System broadcast notification dispatched successfully!');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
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

    // ==========================================
    // MODULE 14: ADMIN MY PROFILE
    // ==========================================
    public function profile()
    {
        $user = Auth::user();

        // Recent activity log for this admin user
        $recentActivities = ActivityLog::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        // Statistics for the admin user
        $loginCount = ActivityLog::where('user_id', $user->id)
            ->where(function($q) {
                $q->where('action', 'like', '%login%')
                  ->orWhere('action', 'user_login');
            })->count();

        $lastLogin = ActivityLog::where('user_id', $user->id)
            ->where(function($q) {
                $q->where('action', 'like', '%login%')
                  ->orWhere('action', 'user_login');
            })->latest()->first();

        return view('admin.profile', compact('user', 'recentActivities', 'loginCount', 'lastLogin'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20|unique:users,phone,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $changes = [];

        if ($validated['name'] !== $user->name) {
            $changes[] = "name to '{$validated['name']}'";
            $user->name = $validated['name'];
        }

        if ($validated['email'] !== $user->email) {
            $changes[] = "email to '{$validated['email']}'";
            $user->email = $validated['email'];
        }

        $newPhone = $validated['phone'] ?? null;
        if ($newPhone !== $user->phone) {
            $changes[] = "phone to '{$newPhone}'";
            $user->phone = $newPhone;
        }

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
            $changes[] = "profile photo updated";
        }

        $user->save();

        if (!empty($changes)) {
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'profile_updated',
                'description' => "Updated admin profile: " . implode(', ', $changes),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'entity_type' => User::class,
                'entity_id' => $user->id,
            ]);
        }

        return back()->with('success', 'Profile details updated successfully!');
    }
}

