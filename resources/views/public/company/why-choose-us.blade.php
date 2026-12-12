@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Why Choose FINDEAL - Benefits & Platform Advantages')
@section('meta_description', $cmsPage?->meta_description ?: 'Discover why users trust FINDEAL for loan options, financial guides, and loan EMI calculators in one place.')
@if(!empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')

<!-- 1. HERO SECTION -->
<div class="bg-[#F4F8FC] pt-8 pb-16 relative overflow-hidden">
    <!-- Background Accents -->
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
            <a href="{{ route('public.about-us') }}" class="hover:text-[#064A78] transition">Company</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-[#F4511E] font-bold">Why Choose Us</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Column -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2">
                    <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">WHY FINDEAL</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#06345B] leading-[1.15] tracking-tight">
                    @if(!empty($sections['main_heading']))
                        {{ $sections['main_heading'] }}
                    @else
                        Why Choose <span class="text-[#F4511E]">FINDEAL?</span>
                    @endif
                </h1>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal max-w-2xl">
                    {{ $sections['subtitle'] ?? 'Explore financial information, useful tools, and educational resources through a convenient digital experience designed to help you make informed decisions.' }}
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('public.calculators') }}" class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md shadow-orange-500/20 transition-all flex items-center gap-2 group">
                        <span>Explore Financial Solutions</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                    </a>
                    <a href="{{ route('public.contact') }}" class="px-6 py-3.5 rounded-full bg-white hover:bg-slate-50 text-[#06345B] border border-slate-300 font-extrabold text-xs sm:text-sm shadow-xs transition flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4 text-[#064A78]"></i>
                        <span>Contact Us</span>
                    </a>
                </div>
            </div>

            <!-- Right Column Visual Image -->
            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl overflow-hidden shadow-xl border-4 border-white relative">
                    <img src="{{ asset('images/findeal_about_hero_woman.jpg') }}" alt="Why Choose FINDEAL" class="w-full h-auto object-cover max-h-[420px]">
                    <div class="absolute bottom-4 left-4 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-md border border-slate-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-900">User-Centric Platform</h4>
                            <p class="text-[10px] text-slate-500 font-medium">Clear & Accessible Data</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. OUR APPROACH SECTION -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Column: Visual Image -->
            <div class="lg:col-span-5">
                <div class="rounded-3xl overflow-hidden shadow-lg border-4 border-slate-100">
                    <img src="{{ asset('images/findeal_about_team.jpg') }}" alt="FINDEAL Financial Information Approach" class="w-full h-auto object-cover max-h-[380px]">
                </div>
            </div>

            <!-- Right Column: Content -->
            <div class="lg:col-span-7 space-y-5">
                <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">OUR APPROACH</span>

                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">
                    Financial Information, <span class="text-[#F4511E]">Made Easier</span>
                </h2>

                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Navigating loan options, interest rates, and repayment terms can often feel overwhelming. At FINDEAL, our core goal is to synthesize complex financial details into intuitive calculators, transparent product summaries, and structured educational guides.
                </p>

                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    We bring financial information together in a single convenient portal so you can evaluate repayment affordability, understand CIBIL eligibility factors, and explore options before engaging with financial providers.
                </p>

                <div class="p-4 rounded-2xl bg-[#F4F8FC] border border-slate-200 text-xs text-slate-700 leading-relaxed font-medium">
                    <strong class="text-[#064A78] font-bold block mb-1">Informational Transparency:</strong>
                    FINDEAL operates as an independent information platform and technology hub. We provide clear tools and guides to help you make informed decisions. Final credit sanctions and interest rates are determined directly by respective financial institutions.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. WHY USERS CHOOSE FINDEAL (6 BENEFIT CARDS) -->
<div class="py-16 bg-[#F4F8FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">PLATFORM ADVANTAGES</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Why Users Choose FINDEAL</h2>
            <p class="text-slate-600 text-xs sm:text-sm">Key features and benefits designed to streamline your financial research journey.</p>
        </div>

        <!-- 6 Benefit Cards Grid (3-column desktop) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Card 1 -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-[#F4511E]/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#F4511E] flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="lightbulb" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Easy-to-Understand Information</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Explore financial information presented in a clear, accessible format that helps you understand important details.</p>
            </div>

            <!-- Card 2 -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-[#064A78]/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-[#064A78] flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="layout-grid" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Multiple Financial Categories</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Discover relevant loan information, lender comparisons, eligibility checklists, and other available financial services in one place.</p>
            </div>

            <!-- Card 3 -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-emerald-500/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="calculator" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Useful Financial Calculators</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Use available financial calculators to estimate payments and understand financial scenarios before making decisions.</p>
            </div>

            <!-- Card 4 -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-purple-500/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Educational Resources</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Explore guides, articles, FAQs, and helpful resources to improve your understanding of financial topics.</p>
            </div>

            <!-- Card 5 -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-cyan-500/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="smartphone" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">User-Friendly Experience</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Navigate financial information through a clean, organized experience designed for desktop and mobile users.</p>
            </div>

            <!-- Card 6 -->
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

<!-- 4. HOW IT WORKS (4-STEP PROCESS) -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">HOW IT WORKS</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Simple Steps to Explore Financial Options</h2>
            <p class="text-slate-600 text-xs sm:text-sm">From initial research to provider connection, we make the process easy and clear.</p>
        </div>

        <!-- 4 Process Cards Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Step 1 -->
            <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200/80 shadow-xs relative space-y-4">
                <div class="flex justify-between items-center">
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-[#064A78] font-black text-xs">01</span>
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#064A78] flex items-center justify-center">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </div>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Explore Options</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Discover relevant financial information across personal, home, business, and property loans.</p>
            </div>

            <!-- Step 2 -->
            <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200/80 shadow-xs relative space-y-4">
                <div class="flex justify-between items-center">
                    <span class="px-3 py-1 rounded-full bg-orange-100 text-[#F4511E] font-black text-xs">02</span>
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-[#F4511E] flex items-center justify-center">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </div>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Understand Details</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Review product features, costs, eligibility requirements, and repayment terms.</p>
            </div>

            <!-- Step 3 -->
            <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200/80 shadow-xs relative space-y-4">
                <div class="flex justify-between items-center">
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 font-black text-xs">03</span>
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                    </div>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Submit Enquiry</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Share your details through an existing enquiry facility where available.</p>
            </div>

            <!-- Step 4 -->
            <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200/80 shadow-xs relative space-y-4">
                <div class="flex justify-between items-center">
                    <span class="px-3 py-1 rounded-full bg-purple-100 text-purple-700 font-black text-xs">04</span>
                    <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center">
                        <i data-lucide="handshake" class="w-5 h-5"></i>
                    </div>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Proceed with Provider</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Contact the relevant provider for verification and final decisions where applicable.</p>
            </div>
        </div>
    </div>
</div>

<!-- 5. OUR COMMITMENT SECTION -->
<div class="py-16 bg-[#F4F8FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">OUR PROMISE</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Our Commitment to Users</h2>
            <p class="text-slate-600 text-xs sm:text-sm">Principles that guide our information presentation and platform user experience.</p>
        </div>

        <!-- 4 Commitment Feature Blocks -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-orange-100 text-[#F4511E] flex items-center justify-center">
                    <i data-lucide="shield" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Transparent Information</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Clear, honest summaries without hidden clauses or technical jargon.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#064A78] flex items-center justify-center">
                    <i data-lucide="scale" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Responsible Awareness</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Encouraging users to assess monthly EMI commitments before borrowing.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <i data-lucide="user-check" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">User-Focused Design</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Building intuitive digital interfaces tailored for effortless browsing.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Continuous Improvement</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Regularly updating tool logic, calculators, and educational resources.</p>
            </div>
        </div>
    </div>
</div>

<!-- 6. FINAL CTA BANNER -->
<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#EAF3FB] border border-[#064A78]/20 rounded-3xl p-8 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-8 shadow-xs">
            <!-- Left Content -->
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 rounded-2xl bg-white text-[#064A78] shadow-md flex items-center justify-center shrink-0 border border-blue-100">
                    <i data-lucide="sparkles" class="w-8 h-8 text-[#064A78]"></i>
                </div>
                <div class="space-y-1">
                    <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">INFORMED DECISIONS</span>
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-black text-[#06345B]">Make Your Next Financial Decision More Informed</h3>
                    <p class="text-slate-600 text-xs sm:text-sm max-w-xl">Explore FINDEAL's available financial resources, tools, and guides.</p>
                </div>
            </div>

            <!-- Right Buttons -->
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
