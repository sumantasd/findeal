<?php

namespace App\Http\Controllers;

use App\Models\LoanCategory;
use App\Models\LoanProduct;
use App\Models\Lender;
use App\Models\LoanScheme;
use App\Models\Lead;
use App\Models\Faq;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Page;
use App\Helpers\ResourceHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    protected function loadCmsPage(string $slug): array
    {
        $cmsPage = Page::where('slug', $slug)->first();

        if ($cmsPage && !$cmsPage->is_published) {
            abort(404);
        }

        return [
            'cmsPage'  => $cmsPage,
            'sections' => $cmsPage ? ($cmsPage->section_data ?? []) : [],
        ];
    }

    public function home()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('home');

        $categories = LoanCategory::where('is_active', true)->orderBy('sort_order')->get();
        $featuredProducts = LoanProduct::with('category')->where('is_active', true)->where('is_featured', true)->get();
        $lenders = Lender::where('is_active', true)->take(8)->get();
        $faqs = Faq::where('is_active', true)->take(6)->get();
        $recentBlogs = Blog::with('category')
            ->where('is_published', true)
            ->where(function ($q) {
                $q->where('slug', 'not like', '%credit-card%')
                  ->where('slug', 'not like', '%insurance%')
                  ->where('title', 'not like', '%credit card%')
                  ->where('title', 'not like', '%insurance%');
            })
            ->latest()
            ->take(3)
            ->get();

        return view('public.home', compact('cmsPage', 'sections', 'categories', 'featuredProducts', 'lenders', 'faqs', 'recentBlogs'));
    }

    public function productPage($slug)
    {
        $category = LoanCategory::where('slug', $slug)->first();

        if ($category) {
            $products = LoanProduct::where('category_id', $category->id)->where('is_active', true)->get();
            $lenders = Lender::where('is_active', true)->get();
            $faqs = Faq::where('category_id', $category->id)->get();
            if ($faqs->isEmpty()) {
                $faqs = Faq::where('is_active', true)->take(5)->get();
            }
            return view('public.category', compact('category', 'products', 'lenders', 'faqs'));
        }

        $product = LoanProduct::with(['category', 'schemes.lender'])->where('slug', $slug)->first();
        if (!$product) {
            $categoryName = Str::title(str_replace('-', ' ', $slug));
            $dummyCategory = new LoanCategory([
                'name' => $categoryName,
                'slug' => $slug,
                'description' => "Explore low interest rates, flexible tenures, and instant approval for {$categoryName} on FINDEAL.",
            ]);
            $products = collect();
            $lenders = Lender::where('is_active', true)->get();
            $faqs = Faq::take(4)->get();
            return view('public.category', ['category' => $dummyCategory, 'products' => $products, 'lenders' => $lenders, 'faqs' => $faqs]);
        }

        $lenders = Lender::where('is_active', true)->get();
        $faqs = Faq::where('category_id', $product->category_id)->get();
        if ($faqs->isEmpty()) {
            $faqs = Faq::take(5)->get();
        }

        return view('public.product', compact('product', 'lenders', 'faqs'));
    }

    public function compareLoans(Request $request)
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('compare-loans');
        $categoryId = $request->query('category');
        $categories = LoanCategory::where('is_active', true)->get();
        $query = LoanScheme::with(['product.category', 'lender'])->where('is_active', true);

        if ($categoryId) {
            $query->whereHas('product', function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        $schemes = $query->get();

        return view('public.compare', compact('cmsPage', 'sections', 'categories', 'schemes', 'categoryId'));
    }

    // CREDIT CARD METHODS
    public function creditCardsIndex()
    {
        $categories = [
            ['slug' => 'cashback', 'name' => 'Cashback Credit Cards', 'icon' => 'badge-percent', 'desc' => 'Earn 5% to 10% direct cashback on online shopping, utility bills, and food orders.'],
            ['slug' => 'lifetime-free', 'name' => 'Lifetime Free Credit Cards', 'icon' => 'gift', 'desc' => 'Zero joining fee and zero annual renewal fees forever.'],
            ['slug' => 'rewards', 'name' => 'Rewards Credit Cards', 'icon' => 'award', 'desc' => 'Accelerated reward points on every transaction redeemable for vouchers or cash.'],
            ['slug' => 'travel', 'name' => 'Travel Credit Cards', 'icon' => 'plane', 'desc' => 'Complimentary domestic & international airport lounge access and flight discounts.'],
            ['slug' => 'fuel', 'name' => 'Fuel Credit Cards', 'icon' => 'fuel', 'desc' => '1% fuel surcharge waiver and up to 5% savings on petrol and diesel refuelling.'],
            ['slug' => 'shopping', 'name' => 'Shopping Credit Cards', 'icon' => 'shopping-bag', 'desc' => 'Exclusive discounts on Amazon, Flipkart, Myntra, and top retail brands.'],
            ['slug' => 'business', 'name' => 'Business Credit Cards', 'icon' => 'briefcase', 'desc' => 'Higher credit limits, GST invoice compatibility, and business expense tracking.'],
            ['slug' => 'secured', 'name' => 'Secured Credit Cards', 'icon' => 'lock', 'desc' => 'Instant approval credit cards backed by Fixed Deposit without credit score check.'],
        ];
        $loanCategories = LoanCategory::where('is_active', true)->get();

        return view('public.credit-cards.index', compact('categories', 'loanCategories'));
    }

    public function creditCardCategory($category)
    {
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.credit-cards.category', compact('category', 'loanCategories'));
    }

    public function compareCreditCards(Request $request)
    {
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.credit-cards.compare', compact('loanCategories'));
    }

    public function creditCardEligibility()
    {
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.credit-cards.eligibility', compact('loanCategories'));
    }

    public function creditCardOffers()
    {
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.credit-cards.offers', compact('loanCategories'));
    }

    // INSURANCE METHODS
    public function insuranceIndex()
    {
        $categories = [
            'health' => [
                ['slug' => 'individual-health', 'name' => 'Individual Health Insurance', 'icon' => 'user', 'desc' => 'Comprehensive medical coverage for individuals against hospitalization costs.'],
                ['slug' => 'family-health', 'name' => 'Family Floater Health Insurance', 'icon' => 'users', 'desc' => 'Single health policy protecting your spouse, children, and parents under one floater sum insured.'],
                ['slug' => 'senior-citizen-health', 'name' => 'Senior Citizen Health Insurance', 'icon' => 'heart-pulse', 'desc' => 'Tailored medical plans with pre-existing disease coverage for parents aged 60+.'],
                ['slug' => 'critical-illness', 'name' => 'Critical Illness Insurance', 'icon' => 'activity', 'desc' => 'Lump sum payout upon diagnosis of serious illnesses like cancer or heart failure.'],
                ['slug' => 'personal-accident', 'name' => 'Personal Accident Insurance', 'icon' => 'shield-alert', 'desc' => 'Financial protection against accidental death, disability, and income loss.'],
            ],
            'life' => [
                ['slug' => 'term-life', 'name' => 'Term Life Insurance', 'icon' => 'shield-check', 'desc' => 'High life cover up to ₹2 Crores at affordable monthly premiums starting at ₹500/mo.'],
                ['slug' => 'savings-protection', 'name' => 'Savings & Protection Plans', 'icon' => 'piggy-bank', 'desc' => 'Guaranteed returns combined with life cover to secure your long-term wealth goals.'],
            ],
            'vehicle' => [
                ['slug' => 'car-insurance', 'name' => 'Car Insurance', 'icon' => 'car', 'desc' => 'Comprehensive & third-party car insurance with instant cashless claims at 5000+ garages.'],
                ['slug' => 'two-wheeler-insurance', 'name' => 'Two-Wheeler Insurance', 'icon' => 'bike', 'desc' => 'Quick motorcycle and scooter insurance renewal in 2 minutes.'],
                ['slug' => 'commercial-vehicle-insurance', 'name' => 'Commercial Vehicle Insurance', 'icon' => 'truck', 'desc' => 'Coverage for trucks, taxis, and fleet vehicles against accidents and liabilities.'],
            ],
            'other' => [
                ['slug' => 'travel-insurance', 'name' => 'Travel Insurance', 'icon' => 'plane', 'desc' => 'Coverage for trip cancellations, flight delays, lost baggage, and medical emergencies abroad.'],
                ['slug' => 'home-insurance', 'name' => 'Home Insurance', 'icon' => 'home', 'desc' => 'Protect your home structure and valuable contents against fire, theft, and natural disasters.'],
                ['slug' => 'business-insurance', 'name' => 'Business Insurance', 'icon' => 'building-2', 'desc' => 'Property, shopkeeper, and fire insurance tailored for commercial establishments.'],
            ]
        ];
        $loanCategories = LoanCategory::where('is_active', true)->get();

        return view('public.insurance.index', compact('categories', 'loanCategories'));
    }

    public function insuranceCategory($category)
    {
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.insurance.category', compact('category', 'loanCategories'));
    }

    // CALCULATORS METHOD
    public function calculators(Request $request, $type = null)
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('calculators');
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.calculators', compact('cmsPage', 'sections', 'type', 'loanCategories'));
    }

    // RESOURCES METHODS
    public function resources($type = 'financial-guides')
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('resources');
        $categoriesConfig = ResourceHelper::getCategories();
        $documentChecklist = ResourceHelper::getDocumentChecklist();
        $glossaryTerms = ResourceHelper::getGlossaryTerms();

        $blogsQuery = Blog::with(['category', 'author'])
            ->where('is_published', true)
            ->where(function ($q) {
                $q->where('slug', 'not like', '%credit-card%')
                  ->where('slug', 'not like', '%insurance%')
                  ->where('title', 'not like', '%credit card%')
                  ->where('title', 'not like', '%insurance%');
            });

        // Filter blogs by specific category slug if matched
        if (!empty($type) && $type !== 'financial-guides' && $type !== 'resources') {
            $blogCat = BlogCategory::where('slug', $type)->first();
            if ($blogCat) {
                $blogsQuery->where('category_id', $blogCat->id);
            }
        }

        $blogs = $blogsQuery->latest('published_at')->paginate(9);
        $categories = BlogCategory::where('is_active', true)
            ->where('slug', 'not like', '%credit-card%')
            ->where('slug', 'not like', '%insurance%')
            ->get();
        $faqs = Faq::where('is_active', true)->get();
        $loanCategories = LoanCategory::where('is_active', true)->get();

        return view('public.resources', compact(
            'cmsPage', 'sections',
            'blogs', 'categories', 'faqs', 'type', 'loanCategories',
            'categoriesConfig', 'documentChecklist', 'glossaryTerms'
        ));
    }

    public function blogDetail($slug)
    {
        $blog = Blog::with(['category', 'author'])->where('slug', $slug)->firstOrFail();
        $blog->increment('views_count');

        $relatedBlogs = Blog::where('category_id', $blog->category_id)->where('id', '!=', $blog->id)->take(3)->get();
        if ($relatedBlogs->count() < 3) {
            $extra = Blog::where('id', '!=', $blog->id)->take(3 - $relatedBlogs->count())->get();
            $relatedBlogs = $relatedBlogs->merge($extra);
        }

        $loanCategories = LoanCategory::where('is_active', true)->get();

        return view('public.blog-detail', compact('blog', 'relatedBlogs', 'loanCategories'));
    }

    // COMPANY METHODS
    public function aboutUs()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('about-us');
        $page = $cmsPage;
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.company.about', compact('page', 'cmsPage', 'sections', 'loanCategories'));
    }

    public function missionVision()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('mission-vision');
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.company.mission-vision', compact('cmsPage', 'sections', 'loanCategories'));
    }

    public function team()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('team');
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.company.team', compact('cmsPage', 'sections', 'loanCategories'));
    }

    public function whyChooseUs()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('why-choose-us');
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.company.why-choose-us', compact('cmsPage', 'sections', 'loanCategories'));
    }

    public function lendingPartners()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('lending-partners');
        $lenders = Lender::where('is_active', true)->get();
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.company.lending-partners', compact('cmsPage', 'sections', 'lenders', 'loanCategories'));
    }

    public function businessEnquiry()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('business-enquiry');
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.company.business-enquiry', compact('cmsPage', 'sections', 'loanCategories'));
    }

    public function careers()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('careers');
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.company.careers', compact('cmsPage', 'sections', 'loanCategories'));
    }

    public function mediaPress()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('media-press');
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.company.media-press', compact('cmsPage', 'sections', 'loanCategories'));
    }

    public function partnerWithUs()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('partner-with-us');
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.partner-with-us', compact('cmsPage', 'sections', 'loanCategories'));
    }

    public function becomeLoanDsa()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('become-loan-dsa');
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.company.become-loan-dsa', compact('cmsPage', 'sections', 'loanCategories'));
    }

    public function becomeLoanAgent()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('become-loan-agent');
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.company.become-loan-agent', compact('cmsPage', 'sections', 'loanCategories'));
    }

    public function newsUpdates()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('news-updates');
        $loanCategories = LoanCategory::where('is_active', true)->get();
        $blogs = Blog::with('category')->where('is_published', true)->latest()->paginate(6);
        return view('public.company.news-updates', compact('cmsPage', 'sections', 'loanCategories', 'blogs'));
    }

    public function contact()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('contact');
        $loanCategories = LoanCategory::where('is_active', true)->get();
        return view('public.contact', compact('cmsPage', 'sections', 'loanCategories'));
    }

    public function submitContact(Request $request)
    {
        $rawPhone = preg_replace('/\D+/', '', (string) $request->input('phone', ''));
        if (strlen($rawPhone) > 10 && str_starts_with($rawPhone, '91')) {
            $rawPhone = substr($rawPhone, -10);
        }
        $request->merge(['phone' => $rawPhone]);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'phone'     => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'email'     => ['required', 'email', 'max:255'],
            'message'   => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
        ]);

        $firstCat = LoanCategory::where('is_active', true)->first() ?? LoanCategory::first();
        $leadCode = 'CNT-' . strtoupper(\Illuminate\Support\Str::random(6));

        Lead::create([
            'lead_code'        => $leadCode,
            'full_name'        => trim($validated['full_name']),
            'phone'            => $validated['phone'],
            'email'            => trim($validated['email']),
            'loan_category_id' => $firstCat?->id,
            'requested_amount' => 100000,
            'employment_type'  => 'Salaried',
            'monthly_income'   => 25000,
            'source'           => 'Contact Page',
            'status'           => 'New',
            'remarks'          => trim($validated['message']),
            'submitted_at'     => now(),
        ]);

        return back()->with('success', "Thank you! Your inquiry (#{$leadCode}) has been received. Our team will reach out shortly.");
    }

    public function submitLead(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|email|max:255',
            'city' => 'nullable|string|max:100',
            'loan_category_id' => 'nullable|exists:loan_categories,id',
            'requested_amount' => 'nullable|numeric|min:1000',
            'employment_type' => 'nullable|string',
            'monthly_income' => 'nullable|numeric',
        ]);

        if (empty($validated['loan_category_id'])) {
            $firstCat = LoanCategory::first();
            $validated['loan_category_id'] = $firstCat->id ?? 1;
        }

        $leadCode = 'FLD-' . rand(10000, 99999);

        Lead::create(array_merge($validated, [
            'lead_code' => $leadCode,
            'source' => 'Website',
            'status' => 'New',
            'requested_amount' => $validated['requested_amount'] ?? 100000,
            'employment_type' => $validated['employment_type'] ?? 'Salaried',
            'monthly_income' => $validated['monthly_income'] ?? 50000,
        ]));

        return back()->with('success', "Thank you! Your enquiry reference #{$leadCode} has been submitted successfully. A FINDEAL specialist will contact you shortly.");
    }

    public function privacyPolicy()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('privacy-policy');
        return view('public.legal.privacy-policy', compact('cmsPage', 'sections'));
    }

    public function termsConditions()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('terms-conditions');
        return view('public.legal.terms-conditions', compact('cmsPage', 'sections'));
    }

    public function disclaimer()
    {
        ['cmsPage' => $cmsPage, 'sections' => $sections] = $this->loadCmsPage('disclaimer');
        return view('public.legal.disclaimer', compact('cmsPage', 'sections'));
    }
}

