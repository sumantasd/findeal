@extends('layouts.app')

@section('title', 'Insurance Solutions - Health, Life, Motor & Travel Insurance | FINDEAL')
@section('meta_description', 'Explore and compare health, term life, car, two-wheeler, travel, and home insurance plans with cashless claim settlement on FINDEAL.')

@section('content')
<!-- ================================================== -->
<!-- 1. PREMIUM HERO SECTION (BALANCED 2-COLUMN LAYOUT) -->
<!-- ================================================== -->
<section class="relative bg-gradient-to-b from-[#032F4F] via-[#06345B] to-[#064A78] text-white py-12 sm:py-16 lg:py-20 overflow-hidden">
    <!-- Subtle Background Glow Effects -->
    <div class="absolute -right-20 -top-20 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-300 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-[#F15A24] font-bold">Insurance</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            <!-- Left Hero Content -->
            <div class="lg:col-span-7 space-y-5">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-[3px] bg-[#F15A24] rounded-full"></span>
                    <span class="text-orange-400 text-xs font-black uppercase tracking-widest">INSURANCE SOLUTIONS</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight">
                    Protect What Matters Most to You & Your Family
                </h1>

                <p class="text-slate-200 text-sm sm:text-base leading-relaxed font-normal max-w-xl">
                    FINDEAL helps you explore and compare health, term life, vehicle, travel, and home insurance plans with cashless network support and expert policy guidance.
                </p>

                <!-- 3 Compact Highlights -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                    <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 space-y-1">
                        <div class="flex items-center gap-1.5 text-amber-300">
                            <i data-lucide="building-2" class="w-4 h-4"></i>
                            <span class="text-xs font-black">10,000+ Network</span>
                        </div>
                        <p class="text-[11px] text-slate-300">Cashless hospitals & garages</p>
                    </div>

                    <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 space-y-1">
                        <div class="flex items-center gap-1.5 text-emerald-400">
                            <i data-lucide="receipt" class="w-4 h-4"></i>
                            <span class="text-xs font-black">Tax Benefits</span>
                        </div>
                        <p class="text-[11px] text-slate-300">Sec 80D & 80C deductions</p>
                    </div>

                    <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 space-y-1">
                        <div class="flex items-center gap-1.5 text-orange-400">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                            <span class="text-xs font-black">IRDAI Regulated</span>
                        </div>
                        <p class="text-[11px] text-slate-300">Verified partner insurers</p>
                    </div>
                </div>

                <!-- Action CTAs -->
                <div class="flex flex-wrap items-center gap-4 pt-3">
                    <a href="#insurance-grid" class="px-7 py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs sm:text-sm shadow-lg transition flex items-center gap-2">
                        Explore Insurance <i data-lucide="arrow-down" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('public.contact') }}" class="px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-black text-xs sm:text-sm border border-white/20 transition flex items-center gap-2">
                        Get Guidance <i data-lucide="phone-call" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <!-- Right Hero Visual Card -->
            <div class="lg:col-span-5">
                <div class="bg-white text-slate-900 rounded-3xl p-6 sm:p-7 shadow-2xl border border-slate-100 relative">
                    <div class="flex justify-between items-start mb-4 pb-3 border-b border-slate-100">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#F15A24] tracking-wider block">UNBIASED COMPARISON</span>
                            <h3 class="text-base font-black text-[#032F4F]">Insurance Advisory</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 font-extrabold text-[10px] flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Free Guidance
                        </span>
                    </div>

                    <div class="space-y-4 text-xs font-medium text-slate-700">
                        <div class="p-3.5 rounded-2xl bg-[#F4F8FC] border border-blue-100 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#064A78] text-white flex items-center justify-center shrink-0">
                                <i data-lucide="heart-pulse" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-black text-sm text-[#032F4F]">Health & Family Protection</h4>
                                <p class="text-[11px] text-slate-500">Coverage up to ₹1 Crore with zero room rent limits.</p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-[#F4F8FC] border border-blue-100 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#F15A24] text-white flex items-center justify-center shrink-0">
                                <i data-lucide="shield-check" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-black text-sm text-[#032F4F]">Term Life Cover</h4>
                                <p class="text-[11px] text-slate-500">High financial security up to ₹2 Crores for dependents.</p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-[#F4F8FC] border border-blue-100 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                <i data-lucide="car" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-black text-sm text-[#032F4F]">Motor & Property</h4>
                                <p class="text-[11px] text-slate-500">Zero dep car insurance & home structure protection.</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 mt-2 border-t border-slate-100 text-center">
                        <a href="{{ route('public.contact') }}" class="w-full py-3 rounded-xl bg-[#032F4F] hover:bg-[#064A78] text-white font-black text-xs text-center shadow-md transition inline-block">
                            Speak to Insurance Specialist
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 2. INSURANCE CATEGORIES (BEAUTIFUL VISUAL CARDS) -->
<!-- ================================================== -->
<section class="py-14 bg-[#F4F7FB] border-b border-slate-200/60" id="insurance-grid">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block mb-1">POLICY CATEGORIES</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Explore Insurance Categories</h2>
            </div>
            <p class="text-xs text-slate-500 font-medium max-w-md">
                Review available plans, coverage inclusions, and tax benefits across leading Indian insurers.
            </p>
        </div>

        <!-- Health Insurance Section -->
        <div class="space-y-6">
            <h3 class="text-xl font-black text-[#032F4F] flex items-center gap-2 border-b border-slate-200/80 pb-3">
                <i data-lucide="heart-pulse" class="w-5 h-5 text-[#F15A24]"></i> Health & Medical Insurance
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($categories['health'] as $item)
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-2xs hover:shadow-md hover:border-[#064A78]/50 transition flex flex-col justify-between group">
                        <div class="space-y-3">
                            <div class="w-12 h-12 rounded-2xl bg-[#F4F8FC] text-[#064A78] group-hover:bg-[#064A78] group-hover:text-white transition flex items-center justify-center">
                                <i data-lucide="{{ $item['icon'] }}" class="w-6 h-6"></i>
                            </div>
                            <h4 class="text-base font-black text-[#032F4F] group-hover:text-[#F15A24] transition">{{ $item['name'] }}</h4>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">{{ $item['desc'] }}</p>

                            <div class="space-y-1.5 pt-2 text-[11px] text-slate-600 font-semibold">
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Cashless hospitalization support
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Section 80D tax savings
                                </div>
                            </div>
                        </div>

                        <div class="pt-5 mt-4 border-t border-slate-100">
                            <a href="{{ route('public.insurance.category', $item['slug']) }}" class="w-full py-2.5 rounded-xl bg-[#F4F8FC] text-[#064A78] font-black text-xs text-center hover:bg-[#064A78] hover:text-white transition flex items-center justify-center gap-1">
                                Explore Plan Details <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Life & Motor Insurance Section (2 Columns) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Life Insurance -->
            <div class="bg-white p-7 sm:p-8 rounded-3xl border border-slate-200 shadow-2xs space-y-6">
                <h3 class="text-xl font-black text-[#032F4F] flex items-center gap-2 border-b border-slate-100 pb-4">
                    <i data-lucide="shield-check" class="w-5 h-5 text-[#064A78]"></i> Life & Term Protection
                </h3>
                <div class="space-y-4">
                    @foreach($categories['life'] as $item)
                        <a href="{{ route('public.insurance.category', $item['slug']) }}" class="p-4 rounded-2xl bg-[#F4F8FC] border border-blue-50 hover:bg-slate-100 transition block group">
                            <div class="flex justify-between items-center">
                                <h4 class="font-black text-[#032F4F] group-hover:text-[#F15A24] transition text-sm">{{ $item['name'] }}</h4>
                                <i data-lucide="arrow-right" class="w-4 h-4 text-slate-400 group-hover:text-[#F15A24] transition"></i>
                            </div>
                            <p class="text-xs text-slate-500 font-medium mt-1">{{ $item['desc'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Vehicle Insurance -->
            <div class="bg-white p-7 sm:p-8 rounded-3xl border border-slate-200 shadow-2xs space-y-6">
                <h3 class="text-xl font-black text-[#032F4F] flex items-center gap-2 border-b border-slate-100 pb-4">
                    <i data-lucide="car" class="w-5 h-5 text-[#064A78]"></i> Motor & Vehicle Insurance
                </h3>
                <div class="space-y-4">
                    @foreach($categories['vehicle'] as $item)
                        <a href="{{ route('public.insurance.category', $item['slug']) }}" class="p-4 rounded-2xl bg-[#F4F8FC] border border-blue-50 hover:bg-slate-100 transition block group">
                            <div class="flex justify-between items-center">
                                <h4 class="font-black text-[#032F4F] group-hover:text-[#F15A24] transition text-sm">{{ $item['name'] }}</h4>
                                <i data-lucide="arrow-right" class="w-4 h-4 text-slate-400 group-hover:text-[#F15A24] transition"></i>
                            </div>
                            <p class="text-xs text-slate-500 font-medium mt-1">{{ $item['desc'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- Property, Travel & Business Insurance Section -->
        <div class="space-y-6">
            <h3 class="text-xl font-black text-[#032F4F] flex items-center gap-2 border-b border-slate-200/80 pb-3">
                <i data-lucide="building-2" class="w-5 h-5 text-[#064A78]"></i> Property, Travel & Commercial Insurance
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($categories['other'] as $item)
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-2xs hover:shadow-md hover:border-[#064A78]/50 transition flex flex-col justify-between group">
                        <div class="space-y-3">
                            <div class="w-12 h-12 rounded-2xl bg-[#F4F8FC] text-[#064A78] group-hover:bg-[#064A78] group-hover:text-white transition flex items-center justify-center">
                                <i data-lucide="{{ $item['icon'] }}" class="w-6 h-6"></i>
                            </div>
                            <h4 class="text-base font-black text-[#032F4F] group-hover:text-[#F15A24] transition">{{ $item['name'] }}</h4>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">{{ $item['desc'] }}</p>
                        </div>

                        <div class="pt-5 mt-4 border-t border-slate-100">
                            <a href="{{ route('public.insurance.category', $item['slug']) }}" class="w-full py-2.5 rounded-xl bg-[#F4F8FC] text-[#064A78] font-black text-xs text-center hover:bg-[#064A78] hover:text-white transition flex items-center justify-center gap-1">
                                Explore Plan Details <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

<!-- ================================================== -->
<!-- 3. SECTION A: WHY EXPLORE INSURANCE WITH FINDEAL -->
<!-- ================================================== -->
<section class="py-14 bg-white border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block">OUR SERVICE COMMITMENT</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Why Explore Insurance with FINDEAL?</h2>
            <p class="text-slate-600 text-xs sm:text-sm font-medium">
                We empower you with transparent policy comparisons, unbiased information, and guidance across Indian insurance options.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-[#F4F8FC] p-6 rounded-3xl border border-blue-100 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#064A78] text-white flex items-center justify-center">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-base text-[#032F4F]">Transparent Comparison</h4>
                <p class="text-xs text-slate-600 leading-relaxed font-medium">Compare coverage limits, waiting periods, and room rent capping without biased pressure.</p>
            </div>

            <div class="bg-[#F4F8FC] p-6 rounded-3xl border border-blue-100 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#F15A24] text-white flex items-center justify-center">
                    <i data-lucide="file-check" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-base text-[#032F4F]">Clarity on Terms</h4>
                <p class="text-xs text-slate-600 leading-relaxed font-medium">Understand complex policy exclusions, co-payment clauses, and pre-existing disease rules.</p>
            </div>

            <div class="bg-[#F4F8FC] p-6 rounded-3xl border border-blue-100 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-base text-[#032F4F]">Regulated Insurers</h4>
                <p class="text-xs text-slate-600 leading-relaxed font-medium">Explore policies exclusively from IRDAI-registered insurance companies across India.</p>
            </div>

            <div class="bg-[#F4F8FC] p-6 rounded-3xl border border-blue-100 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center">
                    <i data-lucide="user-check" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-base text-[#032F4F]">Expert Advisor Call</h4>
                <p class="text-xs text-slate-600 leading-relaxed font-medium">Speak directly with experienced advisors for personalized policy selection support.</p>
            </div>
        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 4. SECTION B: HOW IT WORKS (4-STEP PROCESS) -->
<!-- ================================================== -->
<section class="py-14 bg-[#F4F7FB] border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block">SIMPLE WORKFLOW</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">How FINDEAL Helps You Choose Insurance</h2>
            <p class="text-slate-600 text-xs sm:text-sm font-medium">
                Four clear steps to evaluate, select, and secure the right policy for your needs.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative">
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-2xs space-y-3 relative">
                <span class="w-8 h-8 rounded-full bg-[#064A78] text-white font-black text-xs flex items-center justify-center">1</span>
                <h4 class="font-black text-base text-[#032F4F]">Select Category</h4>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Choose Health, Term Life, Motor, Travel, or Home insurance based on your requirements.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-2xs space-y-3 relative">
                <span class="w-8 h-8 rounded-full bg-[#064A78] text-white font-black text-xs flex items-center justify-center">2</span>
                <h4 class="font-black text-base text-[#032F4F]">Share Details</h4>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Provide basic details like age, coverage sum required, and vehicle details if applicable.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-2xs space-y-3 relative">
                <span class="w-8 h-8 rounded-full bg-[#064A78] text-white font-black text-xs flex items-center justify-center">3</span>
                <h4 class="font-black text-base text-[#032F4F]">Review & Compare</h4>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Examine coverage limits, network hospitals/garages, and policy terms side-by-side.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-2xs space-y-3 relative">
                <span class="w-8 h-8 rounded-full bg-[#F15A24] text-white font-black text-xs flex items-center justify-center">4</span>
                <h4 class="font-black text-base text-[#032F4F]">Proceed with Insurer</h4>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Finalize your policy application directly with the selected authorized insurance partner.</p>
            </div>
        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 5. SECTION C: INSURANCE GUIDES & RESOURCES -->
<!-- ================================================== -->
<section class="py-14 bg-white border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block mb-1">FINANCIAL KNOWLEDGE</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Insurance Guides & Resources</h2>
            </div>
            <a href="{{ route('public.resources') }}" class="text-[#064A78] text-xs font-black hover:text-[#F15A24] transition flex items-center gap-1">
                View All Knowledge Articles <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-[#F4F8FC] rounded-3xl p-6 border border-blue-100 space-y-3 hover:border-[#064A78] transition">
                <span class="px-2.5 py-1 rounded-full bg-blue-100 text-[#064A78] text-[10px] font-black uppercase">HEALTH GUIDE</span>
                <h4 class="text-base font-black text-[#032F4F]">How to Choose Health Insurance in India</h4>
                <p class="text-xs text-slate-600 font-medium leading-relaxed">Understanding room rent capping, restoration benefits, and pre-existing disease waiting periods.</p>
                <a href="{{ route('public.resources') }}" class="inline-flex items-center gap-1 text-xs font-black text-[#064A78] hover:text-[#F15A24] pt-2">Read Full Guide <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
            </div>

            <div class="bg-[#F4F8FC] rounded-3xl p-6 border border-blue-100 space-y-3 hover:border-[#064A78] transition">
                <span class="px-2.5 py-1 rounded-full bg-orange-100 text-[#F15A24] text-[10px] font-black uppercase">TERM LIFE GUIDE</span>
                <h4 class="text-base font-black text-[#032F4F]">Term Insurance vs Endowment Plans</h4>
                <p class="text-xs text-slate-600 font-medium leading-relaxed">Why pure term insurance provides higher financial cover for family protection compared to savings plans.</p>
                <a href="{{ route('public.resources') }}" class="inline-flex items-center gap-1 text-xs font-black text-[#064A78] hover:text-[#F15A24] pt-2">Read Full Guide <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
            </div>

            <div class="bg-[#F4F8FC] rounded-3xl p-6 border border-blue-100 space-y-3 hover:border-[#064A78] transition">
                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase">MOTOR GUIDE</span>
                <h4 class="text-base font-black text-[#032F4F]">Zero Depreciation Cover Explained</h4>
                <p class="text-xs text-slate-600 font-medium leading-relaxed">How zero dep riders save you up to 40% out-of-pocket expenses during car collision repair claims.</p>
                <a href="{{ route('public.resources') }}" class="inline-flex items-center gap-1 text-xs font-black text-[#064A78] hover:text-[#F15A24] pt-2">Read Full Guide <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 6. SECTION D: FREQUENTLY ASKED QUESTIONS -->
<!-- ================================================== -->
<section class="py-14 bg-[#F4F7FB] border-b border-slate-200/60" x-data="{ activeFaq: 1 }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center space-y-2">
            <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block">COMMON QUESTIONS</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Frequently Asked Questions</h2>
            <p class="text-slate-600 text-xs sm:text-sm font-medium">Answers to key questions regarding insurance comparison, cashless claims, and policy renewal.</p>
        </div>

        <div class="space-y-4">
            
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
                <button @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full text-left p-5 font-black text-sm text-[#032F4F] flex justify-between items-center gap-4 hover:bg-slate-50 transition">
                    <span>What is the difference between cashless and reimbursement claims?</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-[#F15A24] shrink-0 transition-transform" :class="{ 'rotate-180': activeFaq === 1 }"></i>
                </button>
                <div x-show="activeFaq === 1" x-collapse class="px-5 pb-5 text-xs text-slate-600 leading-relaxed font-medium border-t border-slate-100 pt-3">
                    Under cashless claims, the insurer settles medical or garage bills directly with network partners. Under reimbursement claims, you pay upfront and submit original bills to the insurer for subsequent reimbursement.
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
                <button @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full text-left p-5 font-black text-sm text-[#032F4F] flex justify-between items-center gap-4 hover:bg-slate-50 transition">
                    <span>Can I claim tax benefits on health insurance premiums?</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-[#F15A24] shrink-0 transition-transform" :class="{ 'rotate-180': activeFaq === 2 }"></i>
                </button>
                <div x-show="activeFaq === 2" x-collapse class="px-5 pb-5 text-xs text-slate-600 leading-relaxed font-medium border-t border-slate-100 pt-3">
                    Yes, health insurance premiums qualify for tax deductions under Section 80D of the Income Tax Act up to ₹25,000 for self/family and up to ₹50,000 for senior citizen parents.
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
                <button @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full text-left p-5 font-black text-sm text-[#032F4F] flex justify-between items-center gap-4 hover:bg-slate-50 transition">
                    <span>What is a No-Claim Bonus (NCB)?</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-[#F15A24] shrink-0 transition-transform" :class="{ 'rotate-180': activeFaq === 3 }"></i>
                </button>
                <div x-show="activeFaq === 3" x-collapse class="px-5 pb-5 text-xs text-slate-600 leading-relaxed font-medium border-t border-slate-100 pt-3">
                    No-Claim Bonus (NCB) is a reward given by insurers for claim-free policy years. In health insurance, NCB increases your sum insured (up to 100%). In motor insurance, NCB provides up to 50% discount on Own Damage renewal premiums.
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
                <button @click="activeFaq = (activeFaq === 4 ? null : 4)" class="w-full text-left p-5 font-black text-sm text-[#032F4F] flex justify-between items-center gap-4 hover:bg-slate-50 transition">
                    <span>Is third-party motor insurance mandatory in India?</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-[#F15A24] shrink-0 transition-transform" :class="{ 'rotate-180': activeFaq === 4 }"></i>
                </button>
                <div x-show="activeFaq === 4" x-collapse class="px-5 pb-5 text-xs text-slate-600 leading-relaxed font-medium border-t border-slate-100 pt-3">
                    Yes, under the Motor Vehicles Act, carrying valid third-party liability insurance is mandatory for all cars, motorcycles, and commercial vehicles driving on public roads in India.
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
                <button @click="activeFaq = (activeFaq === 5 ? null : 5)" class="w-full text-left p-5 font-black text-sm text-[#032F4F] flex justify-between items-center gap-4 hover:bg-slate-50 transition">
                    <span>What is a pre-existing disease waiting period?</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-[#F15A24] shrink-0 transition-transform" :class="{ 'rotate-180': activeFaq === 5 }"></i>
                </button>
                <div x-show="activeFaq === 5" x-collapse class="px-5 pb-5 text-xs text-slate-600 leading-relaxed font-medium border-t border-slate-100 pt-3">
                    A pre-existing disease waiting period is a duration (typically 24 to 48 months) during which medical conditions disclosed prior to policy purchase are not covered for claims.
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 7. SECTION E: FINAL LIGHT-BLUE PRE-FOOTER CTA -->
<!-- ================================================== -->
<section class="py-12 bg-[#F4F7FB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-[#EAF3FB] via-[#F0F5FA] to-[#EAF3FB] rounded-3xl p-8 sm:p-12 border border-blue-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="space-y-3">
                <span class="px-3 py-1 rounded-full bg-[#F15A24] text-white font-black text-[10px] uppercase tracking-wider inline-block">FINDEAL ADVISORY</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F] leading-tight">
                    Find Insurance Options That Fit Your Needs
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 font-medium max-w-xl">
                    Get clear policy comparisons, expert guidance, and assistance navigating health, term life, vehicle, or travel insurance.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="#insurance-grid" class="px-7 py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs sm:text-sm shadow-md transition flex items-center gap-2">
                    Explore Insurance <i data-lucide="arrow-up" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('public.contact') }}" class="px-7 py-3.5 rounded-xl bg-white border border-[#064A78] text-[#064A78] hover:bg-[#F4F8FC] font-black text-xs sm:text-sm shadow-2xs transition">
                    Talk to Advisor
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
