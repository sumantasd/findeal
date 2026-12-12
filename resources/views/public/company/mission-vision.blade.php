@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Our Mission & Vision - FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Discover FINDEAL\'s mission and vision to make financial information easier to discover, understand, and compare across India.')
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
            <span class="text-[#F4511E] font-bold">Mission & Vision</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Column -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2">
                    <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">OUR PURPOSE</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#06345B] leading-[1.15] tracking-tight">
                    Our Mission & <span class="text-[#F4511E]">Vision</span>
                </h1>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal max-w-2xl">
                    FINDEAL is committed to building a more transparent, accessible, and user-friendly digital financial ecosystem across India. We believe better access to financial information helps people make confident decisions.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#mission-section" class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md shadow-orange-500/20 transition-all flex items-center gap-2 group">
                        <span>Explore Our Mission</span>
                        <i data-lucide="arrow-down" class="w-4 h-4 group-hover:translate-y-0.5 transition"></i>
                    </a>
                    <a href="{{ route('public.calculators') }}" class="px-6 py-3.5 rounded-full bg-white hover:bg-slate-50 text-[#06345B] border border-slate-300 font-extrabold text-xs sm:text-sm shadow-xs transition flex items-center gap-2">
                        <i data-lucide="calculator" class="w-4 h-4 text-[#064A78]"></i>
                        <span>Try Calculators</span>
                    </a>
                </div>
            </div>

            <!-- Right Column Image -->
            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl overflow-hidden shadow-xl border-4 border-white relative">
                    <img src="{{ asset('images/findeal_hero_people.jpg') }}" alt="FINDEAL Financial Purpose" class="w-full h-auto object-cover max-h-[420px]">
                    <div class="absolute bottom-4 left-4 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-md border border-slate-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#064A78] text-white flex items-center justify-center shrink-0">
                            <i data-lucide="target" class="w-5 h-5 text-[#F4511E]"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-900">Empowering Borrowers</h4>
                            <p class="text-[10px] text-slate-500 font-medium">Clear & Transparent Guidance</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. OUR MISSION SECTION -->
<div id="mission-section" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Column: Content Card -->
            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-orange-100 text-[#F4511E] text-[11px] font-black uppercase tracking-wider">FOUNDATIONAL GOAL</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#F4511E] flex items-center justify-center shrink-0 shadow-xs">
                        <i data-lucide="target" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Our Mission</h2>
                        <span class="w-12 h-1 rounded-full bg-[#F4511E] block mt-1"></span>
                    </div>
                </div>

                <div class="bg-[#FFF5F0] p-6 sm:p-8 rounded-3xl border border-orange-100 space-y-4">
                    <p class="text-slate-700 text-sm sm:text-base leading-relaxed font-medium">
                        Our mission is to make financial information easier to discover, understand, and compare, helping people explore relevant financial resources and make informed decisions based on their individual needs.
                    </p>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                        By providing structured rate comparisons, interactive EMI calculators, and clear loan eligibility criteria, we eliminate borrower confusion and foster financial clarity.
                    </p>
                </div>
            </div>

            <!-- Right Column: Visual Image -->
            <div class="lg:col-span-5">
                <div class="rounded-3xl overflow-hidden shadow-lg border-4 border-slate-100">
                    <img src="{{ asset('images/findeal_about_team.jpg') }}" alt="FINDEAL Team Mission" class="w-full h-auto object-cover max-h-[380px]">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. OUR VISION SECTION (ALTERNATED POSITIONS) -->
<div class="py-16 bg-[#F4F8FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Column: Visual Image (Alternated) -->
            <div class="lg:col-span-5 order-2 lg:order-1">
                <div class="rounded-3xl overflow-hidden shadow-lg border-4 border-white">
                    <img src="{{ asset('images/findeal_about_hero_woman.jpg') }}" alt="FINDEAL Future Vision" class="w-full h-auto object-cover max-h-[380px]">
                </div>
            </div>

            <!-- Right Column: Content Card (Alternated) -->
            <div class="lg:col-span-7 space-y-5 order-1 lg:order-2">
                <div class="inline-flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-[#064A78] text-[11px] font-black uppercase tracking-wider">LONG-TERM HORIZON</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-blue-100 text-[#064A78] flex items-center justify-center shrink-0 shadow-xs">
                        <i data-lucide="eye" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Our Vision</h2>
                        <span class="w-12 h-1 rounded-full bg-[#064A78] block mt-1"></span>
                    </div>
                </div>

                <div class="bg-[#F0F7FF] p-6 sm:p-8 rounded-3xl border border-blue-100 space-y-4">
                    <p class="text-slate-700 text-sm sm:text-base leading-relaxed font-medium">
                        Our vision is to build a more accessible, transparent, and user-friendly digital financial ecosystem where individuals can explore financial options and learn with greater confidence.
                    </p>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                        We strive to create a benchmark platform where technology, educational guides, and verified advisor networks combine to deliver frictionless financial empowerment.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. OUR CORE VALUES SECTION -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">OUR GUIDING VALUES</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Principles That Drive FINDEAL</h2>
            <p class="text-slate-600 text-xs sm:text-sm">Four core pillars that guide our product development, educational content, and user experience.</p>
        </div>

        <!-- 4 Premium Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Value 1: Transparency -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-[#F4511E]/40 hover:shadow-md transition space-y-4 group">
                <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#F4511E] flex items-center justify-center shadow-xs group-hover:scale-105 transition">
                    <i data-lucide="shield" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Transparency</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Clear, unbiased financial information presented without hidden jargon or misleading figures.</p>
            </div>

            <!-- Value 2: User Focus -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-[#064A78]/40 hover:shadow-md transition space-y-4 group">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-[#064A78] flex items-center justify-center shadow-xs group-hover:scale-105 transition">
                    <i data-lucide="user-check" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">User Focus</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Designing tools and content centered around the real financial planning needs of Indian borrowers.</p>
            </div>

            <!-- Value 3: Responsible Financial Awareness -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-emerald-500/40 hover:shadow-md transition space-y-4 group">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shadow-xs group-hover:scale-105 transition">
                    <i data-lucide="scale" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Responsible Finance</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Helping users evaluate loan affordability and credit health before taking on debt commitments.</p>
            </div>

            <!-- Value 4: Continuous Improvement -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-purple-500/40 hover:shadow-md transition space-y-4 group">
                <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center shadow-xs group-hover:scale-105 transition">
                    <i data-lucide="trending-up" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Continuous Improvement</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Regularly enhancing our calculation algorithms, interactive tools, and educational guides.</p>
            </div>
        </div>
    </div>
</div>

<!-- 5. FINAL CTA BANNER -->
<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#EAF3FB] border border-[#064A78]/20 rounded-3xl p-8 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-8 shadow-xs">
            <!-- Left Content -->
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 rounded-2xl bg-white text-[#064A78] shadow-md flex items-center justify-center shrink-0 border border-blue-100">
                    <i data-lucide="compass" class="w-8 h-8 text-[#064A78]"></i>
                </div>
                <div class="space-y-1">
                    <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">BUILDING THE FUTURE</span>
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-black text-[#06345B]">Building a More Informed Financial Future</h3>
                    <p class="text-slate-600 text-xs sm:text-sm max-w-xl">Explore FINDEAL's financial information, calculators, and educational resources.</p>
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
