@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'About Us - Making Financial Opportunities More Accessible | FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'FINDEAL is your trusted platform to explore loan options, financial resources and useful EMI tools in one place.')
@if(!empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')

<!-- 1. ABOUT FINDEAL (HERO SECTION) -->
<div id="about-findeal" class="bg-[#F4F8FC] pt-8 pb-16 relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute top-10 right-10 opacity-30 pointer-events-none hidden lg:block">
        <div class="grid grid-cols-6 gap-2">
            <template x-for="i in 24">
                <div class="w-1.5 h-1.5 rounded-full bg-[#F4511E]"></div>
            </template>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#064A78] transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-[#F4511E] font-bold">About Us</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Column: Content -->
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2">
                    <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">ABOUT FINDEAL</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#06345B] leading-[1.15] tracking-tight">
                    @if(!empty($sections['main_heading']))
                        {{ $sections['main_heading'] }}
                    @else
                        Making Financial Opportunities <span class="text-[#F4511E]">More Accessible</span>
                    @endif
                </h1>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal">
                    {{ $sections['subtitle'] ?? 'FINDEAL helps people explore loan options, eligibility guides, and financial tools in one place, making financial information easier to understand and compare.' }}
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ !empty($sections['cta_url']) && $sections['cta_url'] !== '#apply' ? $sections['cta_url'] : route('public.calculators') }}" class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md shadow-orange-500/20 transition-all flex items-center gap-2 group">
                        <span>{{ !empty($sections['cta_text']) && $sections['cta_text'] !== 'Apply Now' ? $sections['cta_text'] : 'Explore Financial Solutions' }}</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                    </a>
                    <a href="{{ route('public.contact') }}" class="px-6 py-3.5 rounded-full bg-white hover:bg-slate-50 text-[#06345B] border border-slate-300 font-extrabold text-xs sm:text-sm shadow-xs transition">
                        Contact Us
                    </a>
                </div>

                <!-- 3 Feature Highlights Under Buttons -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-4 border-t border-slate-200/80">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full bg-blue-100 text-[#064A78] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                        </div>
                        <span class="text-[11px] font-bold text-slate-700 leading-tight">Wide Range of Financial Options</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full bg-blue-100 text-[#064A78] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                        </div>
                        <span class="text-[11px] font-bold text-slate-700 leading-tight">Easy-to-Understand Information</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full bg-blue-100 text-[#064A78] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-3.5 h-3.5 stroke-[3]"></i>
                        </div>
                        <span class="text-[11px] font-bold text-slate-700 leading-tight">Tools & Resources for Better Planning</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Visual Image with Floating Cards -->
            <div class="lg:col-span-6 relative">
                <div class="relative mx-auto max-w-lg lg:max-w-none">
                    <!-- Main Hero Image -->
                    <div class="rounded-3xl overflow-hidden shadow-xl border-4 border-white">
                        <img src="{{ asset('images/findeal_about_hero_woman.jpg') }}" alt="FINDEAL Financial Platform" class="w-full h-auto object-cover max-h-[460px]">
                    </div>

                    <!-- Floating Card 1: Loans (Top-Left) -->
                    <div class="absolute -top-4 -left-4 sm:top-4 sm:-left-6 bg-white p-3 sm:p-3.5 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-3 animate-bounce-subtle">
                        <div class="w-9 h-9 rounded-xl bg-blue-100 text-[#064A78] flex items-center justify-center shrink-0">
                            <i data-lucide="wallet" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-900">Loans</h4>
                            <p class="text-[10px] font-medium text-slate-500">For Your Goals</p>
                        </div>
                    </div>

                    <!-- Floating Card 2: Lending Partners (Bottom-Left) -->
                    <div class="absolute -bottom-4 -left-4 sm:bottom-4 sm:-left-6 bg-white p-3 sm:p-3.5 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <i data-lucide="building-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-900">Multiple Lenders</h4>
                            <p class="text-[10px] font-medium text-slate-500">Compare Top Offers</p>
                        </div>
                    </div>

                    <!-- Floating Card 4: Calculators (Middle-Right) -->
                    <div class="absolute top-1/4 -right-4 sm:-right-6 bg-white p-3 sm:p-3.5 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                            <i data-lucide="calculator" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-900">Calculators</h4>
                            <p class="text-[10px] font-medium text-slate-500">Plan Your Finances</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.cms-page-extras')

<!-- 2. COMPANY OVERVIEW SECTION -->
<div id="company-overview" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Column: Team Image -->
            <div class="lg:col-span-6 relative">
                <div class="rounded-3xl overflow-hidden shadow-lg border-4 border-slate-100 relative">
                    <img src="{{ asset('images/findeal_about_team.jpg') }}" alt="FINDEAL Team Collaboration" class="w-full h-auto object-cover max-h-[420px]">

                    <!-- Floating Badge Card -->
                    <div class="absolute bottom-4 left-4 bg-white/95 backdrop-blur-md p-3 sm:p-4 rounded-2xl shadow-md border border-slate-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#064A78] text-white flex items-center justify-center shrink-0">
                            <i data-lucide="sparkles" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-extrabold text-slate-900">Simplifying</h4>
                            <p class="text-[10px] text-slate-500 font-medium">Finance for Everyone</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Content -->
            <div class="lg:col-span-6 space-y-4">
                <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">COMPANY OVERVIEW</span>
                
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B] leading-tight">
                    A Financial Information Platform <span class="text-[#F4511E]">Built For You</span>
                </h2>

                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Findeal Financial Services Private Limited (FINDEAL) is a corporate digital lending marketplace designed to help individuals and businesses explore and compare personal loans, home loans, business loans, and property loans.
                </p>

                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    We make loan information simple, transparent, and accessible—empowering borrowers and FINDEAL Partners to connect with trusted banks and NBFCs across India.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- 3. OUR JOURNEY SECTION -->
<div id="our-journey" class="py-16 bg-[#F4F8FC] border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">OUR JOURNEY</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Milestones &amp; Growth</h2>
            <p class="text-slate-600 text-xs sm:text-sm">From a focused financial advisory desk in West Bengal to a pan-India digital loan assistance platform.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-[#064A78] font-black text-xs">2023</span>
                <h3 class="font-extrabold text-[#06345B] text-base">Foundation</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Incorporated Findeal Financial Services Private Limited with a clear mission to simplify retail and MSME borrowing.</p>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-orange-50 text-[#F4511E] font-black text-xs">2024</span>
                <h3 class="font-extrabold text-[#06345B] text-base">Lending Tie-Ups</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Expanded institutional partnerships across leading private banks, PSU banks, and RBI-registered NBFCs.</p>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-black text-xs">2025</span>
                <h3 class="font-extrabold text-[#06345B] text-base">Partner Ecosystem</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Launched the digital FINDEAL Partner Portal with end-to-end KYC verification, lead tracking, and payout transparency.</p>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-purple-50 text-purple-700 font-black text-xs">2026</span>
                <h3 class="font-extrabold text-[#06345B] text-base">Digital Scale</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Delivering responsive loan calculators, structured eligibility tools, and multi-portal workflows nationwide.</p>
            </div>
        </div>
    </div>
</div>

<!-- 4. MISSION, VISION & VALUES -->
<div id="mission-vision-values" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">MISSION, VISION &amp; VALUES</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">
                Our Mission, Vision &amp; <span class="text-[#F4511E]">Core Values</span>
            </h2>
            <p class="text-slate-600 text-xs sm:text-sm">We believe better access to financial information helps borrowers and FINDEAL Partners make confident decisions.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-[#F4F8FC] p-6 sm:p-8 rounded-3xl border border-orange-100/80 shadow-sm hover:shadow-md transition flex items-start gap-5 group">
                <div class="w-14 h-14 rounded-full bg-orange-100 text-[#F4511E] flex items-center justify-center shrink-0 mt-1 shadow-xs group-hover:scale-105 transition">
                    <i data-lucide="target" class="w-7 h-7"></i>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <h3 class="text-xl font-black text-[#06345B]">Our Mission</h3>
                        <span class="w-8 h-0.5 rounded-full bg-[#F4511E]"></span>
                    </div>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                        Our mission is to make loan information easier to discover, understand, and compare. We aim to help people explore relevant lending solutions and make decisions based on their individual needs.
                    </p>
                </div>
            </div>

            <div class="bg-[#F4F8FC] p-6 sm:p-8 rounded-3xl border border-blue-100/80 shadow-sm hover:shadow-md transition flex items-start gap-5 group">
                <div class="w-14 h-14 rounded-full bg-blue-100 text-[#064A78] flex items-center justify-center shrink-0 mt-1 shadow-xs group-hover:scale-105 transition">
                    <i data-lucide="eye" class="w-7 h-7"></i>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <h3 class="text-xl font-black text-[#06345B]">Our Vision</h3>
                        <span class="w-8 h-0.5 rounded-full bg-[#064A78]"></span>
                    </div>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                        Our vision is to build a more accessible, transparent, and user-friendly digital financial ecosystem where individuals can explore loan options and grow with greater confidence.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                <h4 class="font-extrabold text-[#06345B] text-sm">Transparency</h4>
                <p class="text-xs text-slate-600">Clear rates, terms, and payout visibility with zero hidden surprises.</p>
            </div>
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                <h4 class="font-extrabold text-[#06345B] text-sm">Integrity</h4>
                <p class="text-xs text-slate-600">Strict compliance, data privacy, and verified institutional processes.</p>
            </div>
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                <h4 class="font-extrabold text-[#06345B] text-sm">Borrower Focus</h4>
                <p class="text-xs text-slate-600">Tailored loan options matched to each applicant's financial profile.</p>
            </div>
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                <h4 class="font-extrabold text-[#06345B] text-sm">Partner Success</h4>
                <p class="text-xs text-slate-600">Equipping FINDEAL Partners with reliable digital tools and support.</p>
            </div>
        </div>
    </div>
</div>

<!-- 4. WHAT YOU CAN EXPLORE ON FINDEAL (OUR SERVICES) -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">OUR SERVICES</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">What You Can Explore on FINDEAL</h2>
            <p class="text-slate-600 text-xs sm:text-sm">A wide range of financial solutions, tools and resources — all in one place.</p>
        </div>

        <!-- 6 Service Cards Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
            <!-- Card 1: Loan Solutions (Pastel Peach) -->
            <div class="bg-[#FFF5F0] p-5 rounded-2xl border border-orange-100/80 flex flex-col justify-between space-y-4 hover:-translate-y-1 transition group">
                <div class="space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-white text-[#F4511E] flex items-center justify-center shadow-xs">
                        <i data-lucide="wallet" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-extrabold text-[#06345B] text-sm">Loan Solutions</h3>
                    <p class="text-[11px] text-slate-600 leading-relaxed">Explore different loan options for your personal and business needs.</p>
                </div>
                <a href="{{ route('home') }}" class="text-[11px] font-extrabold text-[#F4511E] hover:underline inline-flex items-center gap-1">
                    <span>Explore Loans</span>
                    <i data-lucide="arrow-right" class="w-3 h-3 group-hover:translate-x-1 transition"></i>
                </a>
            </div>

            <!-- Card 2: Compare Loans (Pastel Blue) -->
            <div class="bg-[#F0F7FF] p-5 rounded-2xl border border-blue-100/80 flex flex-col justify-between space-y-4 hover:-translate-y-1 transition group">
                <div class="space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-white text-[#064A78] flex items-center justify-center shadow-xs">
                        <i data-lucide="git-compare" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-extrabold text-[#06345B] text-sm">Compare Loans</h3>
                    <p class="text-[11px] text-slate-600 leading-relaxed">Compare interest rates and terms across leading lenders.</p>
                </div>
                <a href="{{ route('public.compare') }}" class="text-[11px] font-extrabold text-[#064A78] hover:underline inline-flex items-center gap-1">
                    <span>Compare Schemes</span>
                    <i data-lucide="arrow-right" class="w-3 h-3 group-hover:translate-x-1 transition"></i>
                </a>
            </div>

            <!-- Card 3: Financial Guides (Pastel Green) -->
            <div class="bg-[#F0FAF5] p-5 rounded-2xl border border-emerald-100/80 flex flex-col justify-between space-y-4 hover:-translate-y-1 transition group">
                <div class="space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-white text-emerald-600 flex items-center justify-center shadow-xs">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-extrabold text-[#06345B] text-sm">Resource Guides</h3>
                    <p class="text-[11px] text-slate-600 leading-relaxed">Learn about CIBIL scores, eligibility, and document checklists.</p>
                </div>
                <a href="{{ route('public.resources') }}" class="text-[11px] font-extrabold text-emerald-600 hover:underline inline-flex items-center gap-1">
                    <span>Explore Guides</span>
                    <i data-lucide="arrow-right" class="w-3 h-3 group-hover:translate-x-1 transition"></i>
                </a>
            </div>

            <!-- Card 4: Financial Calculators (Pastel Purple) -->
            <div class="bg-[#F7F2FC] p-5 rounded-2xl border border-purple-100/80 flex flex-col justify-between space-y-4 hover:-translate-y-1 transition group">
                <div class="space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-white text-purple-600 flex items-center justify-center shadow-xs">
                        <i data-lucide="calculator" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-extrabold text-[#06345B] text-sm">Financial Calculators</h3>
                    <p class="text-[11px] text-slate-600 leading-relaxed">Use handy calculators to plan your finances better.</p>
                </div>
                <a href="{{ route('public.calculators') }}" class="text-[11px] font-extrabold text-purple-600 hover:underline inline-flex items-center gap-1">
                    <span>Open Calculators</span>
                    <i data-lucide="arrow-right" class="w-3 h-3 group-hover:translate-x-1 transition"></i>
                </a>
            </div>

            <!-- Card 5: Guides & Resources (Pastel Cyan) -->
            <div class="bg-[#EEFAFC] p-5 rounded-2xl border border-cyan-100/80 flex flex-col justify-between space-y-4 hover:-translate-y-1 transition group">
                <div class="space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-white text-cyan-600 flex items-center justify-center shadow-xs">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-extrabold text-[#06345B] text-sm">Guides & Resources</h3>
                    <p class="text-[11px] text-slate-600 leading-relaxed">Read useful articles, guides and FAQs to improve your financial knowledge.</p>
                </div>
                <a href="{{ route('public.resources') }}" class="text-[11px] font-extrabold text-cyan-600 hover:underline inline-flex items-center gap-1">
                    <span>Explore Resources</span>
                    <i data-lucide="arrow-right" class="w-3 h-3 group-hover:translate-x-1 transition"></i>
                </a>
            </div>

            <!-- Card 6: Partner Platform (Pastel Yellow) -->
            <div class="bg-[#FEFCE8] p-5 rounded-2xl border border-amber-100/80 flex flex-col justify-between space-y-4 hover:-translate-y-1 transition group">
                <div class="space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-white text-amber-600 flex items-center justify-center shadow-xs">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-extrabold text-[#06345B] text-sm">Partner Platform</h3>
                    <p class="text-[11px] text-slate-600 leading-relaxed">For FINDEAL Partners to grow their business with FINDEAL.</p>
                </div>
                <a href="{{ route('public.partner-with-us') }}" class="text-[11px] font-extrabold text-amber-600 hover:underline inline-flex items-center gap-1">
                    <span>Learn More</span>
                    <i data-lucide="arrow-right" class="w-3 h-3 group-hover:translate-x-1 transition"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- 5. HOW IT WORKS -->
<div class="py-16 bg-[#F4F8FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">HOW IT WORKS</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Your Financial Journey in Simple Steps</h2>
            <p class="text-slate-600 text-xs sm:text-sm">From exploring options to connecting with providers, we make the process easy and transparent.</p>
        </div>

        <!-- 4 Process Cards Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Step 01 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm relative space-y-4">
                <div class="flex justify-between items-center">
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-[#064A78] font-black text-xs">01</span>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#064A78] flex items-center justify-center">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </div>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Explore Options</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Browse loan options, eligibility guides, and resources.</p>
            </div>

            <!-- Step 02 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm relative space-y-4">
                <div class="flex justify-between items-center">
                    <span class="px-3 py-1 rounded-full bg-orange-100 text-[#F4511E] font-black text-xs">02</span>
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </div>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Compare and Learn</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Understand key features, eligibility and important details.</p>
            </div>

            <!-- Step 03 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm relative space-y-4">
                <div class="flex justify-between items-center">
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 font-black text-xs">03</span>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                    </div>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Submit an Enquiry</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Share your details or connect with a relevant provider or agent.</p>
            </div>

            <!-- Step 04 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm relative space-y-4">
                <div class="flex justify-between items-center">
                    <span class="px-3 py-1 rounded-full bg-purple-100 text-purple-700 font-black text-xs">04</span>
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center">
                        <i data-lucide="handshake" class="w-5 h-5"></i>
                    </div>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Proceed with Provider</h3>
                <p class="text-xs text-slate-600 leading-relaxed">The provider will guide you through eligibility checks, verification and final approval as per their process.</p>
            </div>
        </div>
    </div>
</div>

<!-- 6. WHY CHOOSE FINDEAL (WHY FINDEAL) -->
<div id="why-choose-findeal" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">WHY FINDEAL</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Why Choose FINDEAL?</h2>
            <p class="text-slate-600 text-xs sm:text-sm">We bring financial information, useful tools, and educational resources together in a convenient digital experience.</p>
        </div>

        <!-- 6 Benefit Cards (3-column desktop, 2-column tablet) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- 1. Easy-to-Understand Information -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-[#F4511E]/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#F4511E] flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="lightbulb" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Easy-to-Understand Information</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Explore financial information presented in a clear, accessible format that helps you understand important details.</p>
            </div>

            <!-- 2. Multiple Financial Categories -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-[#064A78]/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-[#064A78] flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="layout-grid" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Multiple Financial Categories</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Discover relevant loan information, lender comparisons, eligibility checklists, and other available financial services in one place.</p>
            </div>

            <!-- 3. Useful Financial Calculators -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-emerald-500/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="calculator" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Useful Financial Calculators</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Use available financial calculators to estimate payments and understand financial scenarios before making decisions.</p>
            </div>

            <!-- 4. Educational Resources -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-purple-500/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Educational Resources</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Explore guides, articles, FAQs, and helpful resources to improve your understanding of financial topics.</p>
            </div>

            <!-- 5. User-Friendly Experience -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-cyan-500/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="smartphone" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">User-Friendly Experience</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Navigate financial information through a clean, organized experience designed for desktop and mobile users.</p>
            </div>

            <!-- 6. Informed Decision-Making -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-amber-500/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Informed Decision-Making</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Review relevant product information, eligibility requirements, costs, and provider terms before proceeding.</p>
            </div>
        </div>
    </div>
</div>

<!-- 7. LEADERSHIP & TEAM -->
<div id="leadership-team" class="py-16 bg-[#F4F8FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">LEADERSHIP &amp; TEAM</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Leadership &amp; Team</h2>
            <p class="text-slate-600 text-xs sm:text-sm">Behind FINDEAL is a team working to make financial information and digital experiences more accessible, useful, and user-friendly.</p>
        </div>

        <!-- Organizational Pillars / Team Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card 1 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-4 hover:shadow-md transition">
                <div class="w-20 h-20 rounded-full bg-[#06345B] text-white flex items-center justify-center text-xl font-black mx-auto shadow-md">
                    EL
                </div>
                <div class="space-y-1">
                    <h3 class="font-black text-[#06345B] text-base">Executive Leadership</h3>
                    <p class="text-xs text-[#F4511E] font-extrabold">Strategic Planning & Growth</p>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">Overseeing FINDEAL's platform expansion, partner ecosystem, and digital experience development.</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-4 hover:shadow-md transition">
                <div class="w-20 h-20 rounded-full bg-[#F4511E] text-white flex items-center justify-center text-xl font-black mx-auto shadow-md">
                    CR
                </div>
                <div class="space-y-1">
                    <h3 class="font-black text-[#06345B] text-base">Credit Risk Operations</h3>
                    <p class="text-xs text-[#064A78] font-extrabold">Underwriting & Governance</p>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">Ensuring transparent product analysis, regulatory compliance, and institutional bank integration integrity.</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-4 hover:shadow-md transition">
                <div class="w-20 h-20 rounded-full bg-[#064A78] text-white flex items-center justify-center text-xl font-black mx-auto shadow-md">
                    PR
                </div>
                <div class="space-y-1">
                    <h3 class="font-black text-[#06345B] text-base">Partner Network</h3>
                    <p class="text-xs text-emerald-600 font-extrabold">Advisory & Partner Relations</p>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">Empowering our nationwide network of FINDEAL Partners and advisors with real-time tracking and support.</p>
            </div>

            <!-- Card 4 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-4 hover:shadow-md transition">
                <div class="w-20 h-20 rounded-full bg-slate-800 text-white flex items-center justify-center text-xl font-black mx-auto shadow-md">
                    PT
                </div>
                <div class="space-y-1">
                    <h3 class="font-black text-[#06345B] text-base">Product & Technology</h3>
                    <p class="text-xs text-purple-600 font-extrabold">Digital Platform & UX</p>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">Building intuitive calculation algorithms, responsive interfaces, and accessible financial tools.</p>
            </div>
        </div>

        <!-- Our Lending Network Banner -->
        <div id="lending-network" class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
            <div class="space-y-1">
                <span class="text-[10px] font-black uppercase tracking-widest text-[#F4511E]">OUR LENDING NETWORK</span>
                <h4 class="text-lg font-black text-[#06345B]">Connected With Leading Banks, NBFCs &amp; FINDEAL Partners</h4>
                <p class="text-xs text-slate-600 max-w-2xl">FINDEAL partners with trusted banks and NBFCs nationwide to bring competitive interest rates, fast underwriting, and transparent loan assistance.</p>
            </div>
            <a href="{{ route('public.lending-partners') }}" class="px-5 py-2.5 rounded-full bg-[#064A78] hover:bg-[#06345B] text-white text-xs font-bold transition shrink-0">
                Explore Lending Network
            </a>
        </div>
    </div>
</div>

<!-- 8. TRUST & RESPONSIBLE FINANCE -->
<div class="py-16 bg-white border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Column: Trust Shield Image -->
            <div class="lg:col-span-5">
                <div class="rounded-3xl overflow-hidden shadow-lg border-4 border-slate-100">
                    <img src="{{ asset('images/findeal_about_trust_shield.jpg') }}" alt="FINDEAL Responsible Finance Shield" class="w-full h-auto object-cover max-h-[380px]">
                </div>
            </div>

            <!-- Right Column: Content -->
            <div class="lg:col-span-7 space-y-4">
                <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">TRUST & RESPONSIBLE FINANCE</span>

                <h2 class="text-2xl sm:text-3xl font-black text-[#06345B]">Important Information</h2>

                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Loan products and financial services are subject to eligibility requirements, costs, terms and conditions set by the respective providers.
                </p>

                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    FINDEAL provides information, tools and support to help you compare options and make informed decisions. Actual approval, interest rates, fees and other terms are determined by the relevant financial institutions or service providers.
                </p>

                <div class="pt-3 flex flex-wrap items-center gap-2 text-xs font-bold text-slate-700">
                    <span class="text-slate-500">Learn more:</span>
                    <a href="{{ route('public.privacy-policy') }}" class="text-[#064A78] hover:text-[#F4511E] transition">Privacy Policy</a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('public.terms-conditions') }}" class="text-[#064A78] hover:text-[#F4511E] transition">Terms & Conditions</a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('public.disclaimer') }}" class="text-[#064A78] hover:text-[#F4511E] transition">Disclaimer</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 9. FREQUENTLY ASKED QUESTIONS -->
<div class="py-16 bg-[#F4F8FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center" x-data="{ activeFaq: 1 }">
            <!-- Left Column: Accordion -->
            <div class="lg:col-span-7 space-y-6">
                <div class="space-y-2">
                    <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">FREQUENTLY ASKED QUESTIONS</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#06345B]">Common Questions About FINDEAL</h2>
                    <p class="text-slate-600 text-xs sm:text-sm">Find quick answers to the most common questions.</p>
                </div>

                <div class="space-y-3 pt-2">
                    <!-- Q1 -->
                    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden transition">
                        <button @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full p-4 sm:p-5 text-left font-extrabold text-[#06345B] text-xs sm:text-sm flex justify-between items-center gap-4 hover:text-[#F4511E] transition">
                            <span>What is FINDEAL?</span>
                            <span class="text-lg font-bold text-[#064A78]" x-text="activeFaq === 1 ? '−' : '+'"></span>
                        </button>
                        <div x-show="activeFaq === 1" x-collapse class="p-5 pt-0 text-xs text-slate-600 leading-relaxed border-t border-slate-100 bg-white">
                            FINDEAL is a digital financial information platform that helps users explore, compare, and calculate personal loans, business loans, home loans, and property loans in one convenient location.
                        </div>
                    </div>

                    <!-- Q2 -->
                    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden transition">
                        <button @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full p-4 sm:p-5 text-left font-extrabold text-[#06345B] text-xs sm:text-sm flex justify-between items-center gap-4 hover:text-[#F4511E] transition">
                            <span>What financial services can I explore on FINDEAL?</span>
                            <span class="text-lg font-bold text-[#064A78]" x-text="activeFaq === 2 ? '−' : '+'"></span>
                        </button>
                        <div x-show="activeFaq === 2" x-collapse class="p-5 pt-0 text-xs text-slate-600 leading-relaxed border-t border-slate-100 bg-white">
                            You can explore loan products (Personal, Home, Business, Car, LAP), use interactive loan EMI calculators, read educational articles, and review document checklists.
                        </div>
                    </div>

                    <!-- Q3 -->
                    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden transition">
                        <button @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full p-4 sm:p-5 text-left font-extrabold text-[#06345B] text-xs sm:text-sm flex justify-between items-center gap-4 hover:text-[#F4511E] transition">
                            <span>Does FINDEAL directly provide or sanction loans?</span>
                            <span class="text-lg font-bold text-[#064A78]" x-text="activeFaq === 3 ? '−' : '+'"></span>
                        </button>
                        <div x-show="activeFaq === 3" x-collapse class="p-5 pt-0 text-xs text-slate-600 leading-relaxed border-t border-slate-100 bg-white">
                            No. FINDEAL is an independent information and technology platform. We do not directly sanction or disburse loans. All loan products are evaluated, approved, and disbursed directly by respective licensed banks, NBFCs, and financial service providers.
                        </div>
                    </div>

                    <!-- Q4 -->
                    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden transition">
                        <button @click="activeFaq = (activeFaq === 4 ? null : 4)" class="w-full p-4 sm:p-5 text-left font-extrabold text-[#06345B] text-xs sm:text-sm flex justify-between items-center gap-4 hover:text-[#F4511E] transition">
                            <span>How can I enquire about a financial product?</span>
                            <span class="text-lg font-bold text-[#064A78]" x-text="activeFaq === 4 ? '−' : '+'"></span>
                        </button>
                        <div x-show="activeFaq === 4" x-collapse class="p-5 pt-0 text-xs text-slate-600 leading-relaxed border-t border-slate-100 bg-white">
                            You can submit an enquiry form on our website. Where supported, our platform connects your request with a relevant financial advisor or authorized DSA partner who will assist you with provider-specific paperwork.
                        </div>
                    </div>

                    <!-- Q5 -->
                    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden transition">
                        <button @click="activeFaq = (activeFaq === 5 ? null : 5)" class="w-full p-4 sm:p-5 text-left font-extrabold text-[#06345B] text-xs sm:text-sm flex justify-between items-center gap-4 hover:text-[#F4511E] transition">
                            <span>Does using FINDEAL guarantee loan approval?</span>
                            <span class="text-lg font-bold text-[#064A78]" x-text="activeFaq === 5 ? '−' : '+'"></span>
                        </button>
                        <div x-show="activeFaq === 5" x-collapse class="p-5 pt-0 text-xs text-slate-600 leading-relaxed border-t border-slate-100 bg-white">
                            No. Using FINDEAL or our calculation tools does not guarantee approval. Final credit sanctions are determined solely by the respective bank or lender based on their eligibility criteria, income verification, and credit evaluation.
                        </div>
                    </div>

                    <!-- Q6 -->
                    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden transition">
                        <button @click="activeFaq = (activeFaq === 6 ? null : 6)" class="w-full p-4 sm:p-5 text-left font-extrabold text-[#06345B] text-xs sm:text-sm flex justify-between items-center gap-4 hover:text-[#F4511E] transition">
                            <span>How can I contact the FINDEAL team?</span>
                            <span class="text-lg font-bold text-[#064A78]" x-text="activeFaq === 6 ? '−' : '+'"></span>
                        </button>
                        <div x-show="activeFaq === 6" x-collapse class="p-5 pt-0 text-xs text-slate-600 leading-relaxed border-t border-slate-100 bg-white">
                            You can contact us by submitting an enquiry on our <a href="{{ route('public.contact') }}" class="text-[#064A78] font-bold underline">Contact Us page</a>, calling <a href="tel:+919800210503" class="text-[#064A78] font-bold underline">+91 98002 10503</a> / <a href="tel:+917679096826" class="text-[#064A78] font-bold underline">+91 76790 96826</a>, or emailing us directly at <a href="mailto:info@findeal.in" class="text-[#064A78] font-bold underline">info@findeal.in</a>.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: FAQ Advisor Image -->
            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl overflow-hidden shadow-lg border-4 border-white relative">
                    <img src="{{ asset('images/findeal_compare_advisor.jpg') }}" alt="FINDEAL Financial Advisor FAQ" class="w-full h-auto object-cover max-h-[440px]">

                    <!-- Floating Question Mark Circle -->
                    <div class="absolute top-6 left-6 w-14 h-14 rounded-full bg-[#064A78] text-white flex items-center justify-center text-2xl font-black shadow-lg">
                        ?
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 10. FINAL CTA SECTION (LET'S MOVE FORWARD) -->
<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#EAF3FB] border border-[#064A78]/20 rounded-3xl p-8 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-8 shadow-xs">
            <!-- Left Icon Graphic -->
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 rounded-2xl bg-white text-[#064A78] shadow-md flex items-center justify-center shrink-0 border border-blue-100">
                    <i data-lucide="trending-up" class="w-8 h-8 text-[#064A78]"></i>
                </div>
                <div class="space-y-1">
                    <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">LET'S MOVE FORWARD</span>
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-black text-[#06345B]">Your Financial Journey Starts with the Right Information</h3>
                    <p class="text-slate-600 text-xs sm:text-sm max-w-xl">Explore FINDEAL's financial solutions, useful tools and educational resources today.</p>
                </div>
            </div>

            <!-- Right CTA Buttons -->
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('public.calculators') }}" class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md transition flex items-center gap-2 group">
                    <span>Explore Financial Solutions</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                </a>
                <a href="{{ route('public.contact') }}" class="px-6 py-3.5 rounded-full bg-white border border-[#064A78]/30 hover:bg-slate-50 text-[#064A78] font-extrabold text-xs sm:text-sm transition">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
