@extends('layouts.app')

@php
    $data = \App\Helpers\InsuranceSeoHelper::getInsuranceData($category);
    $categoryName = $data['title'];
@endphp

@section('title', $categoryName . ' - Coverage, Rates & Quotes | FINDEAL')
@section('meta_description', $data['hero_description'])

@section('content')
<!-- ================================================== -->
<!-- 1. PREMIUM HERO SECTION (BALANCED 2-COLUMN LAYOUT) -->
<!-- ================================================== -->
<section class="relative bg-gradient-to-b from-[#032F4F] via-[#06345B] to-[#064A78] text-white py-12 sm:py-16 lg:py-20 overflow-hidden">
    <!-- Background Glow Elements -->
    <div class="absolute -right-20 -top-20 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-300 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('public.insurance') }}" class="hover:text-white transition">Insurance</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-[#F15A24] font-bold">{{ Str::title(str_replace('-', ' ', $category)) }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            <!-- Left Hero Content -->
            <div class="lg:col-span-7 space-y-5">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-[3px] bg-[#F15A24] rounded-full"></span>
                    <span class="text-orange-400 text-xs font-black uppercase tracking-widest">{{ $data['category_label'] }}</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight">
                    {{ $data['title'] }}
                </h1>

                <p class="text-slate-200 text-sm sm:text-base leading-relaxed font-normal max-w-xl">
                    {{ $data['hero_description'] }}
                </p>

                <!-- 4 Key Highlights Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2">
                    @foreach($data['hero_highlights'] as $highlight)
                        <div class="p-3 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center gap-2.5 text-xs text-slate-200 font-semibold">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                            <span>{{ $highlight }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Action CTAs -->
                <div class="flex flex-wrap items-center gap-4 pt-3">
                    <a href="#quote-form" class="px-7 py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs sm:text-sm shadow-lg transition flex items-center gap-2">
                        Get Custom Quote <i data-lucide="arrow-down" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('public.contact') }}" class="px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-black text-xs sm:text-sm border border-white/20 transition flex items-center gap-2">
                        Talk to Advisor <i data-lucide="phone-call" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <!-- Right Hero Snapshot Card -->
            <div class="lg:col-span-5">
                <div class="bg-white text-slate-900 rounded-3xl p-6 sm:p-7 shadow-2xl border border-slate-100 relative space-y-5">
                    <div class="flex justify-between items-start border-b border-slate-100 pb-3">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#F15A24] tracking-wider block">SNAPSHOT OVERVIEW</span>
                            <h3 class="text-base font-black text-[#032F4F]">{{ Str::title(str_replace('-', ' ', $category)) }}</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 font-extrabold text-[10px] flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> IRDAI Compliant
                        </span>
                    </div>

                    <!-- Snapshot Stats Grid -->
                    <div class="space-y-3 text-xs">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-[#F4F8FC] border border-blue-100">
                            <span class="text-slate-500 font-bold flex items-center gap-1.5">
                                <i data-lucide="shield-check" class="w-4 h-4 text-[#064A78]"></i> Max Coverage
                            </span>
                            <span class="font-black text-[#032F4F] text-sm">{{ $data['snapshot_stats']['max_sum_insured'] }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-[#F4F8FC] border border-blue-100">
                            <span class="text-slate-500 font-bold flex items-center gap-1.5">
                                <i data-lucide="building-2" class="w-4 h-4 text-[#F15A24]"></i> Cashless Network
                            </span>
                            <span class="font-black text-emerald-600 text-sm">{{ $data['snapshot_stats']['claim_network'] }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-[#F4F8FC] border border-blue-100">
                            <span class="text-slate-500 font-bold flex items-center gap-1.5">
                                <i data-lucide="receipt" class="w-4 h-4 text-purple-600"></i> Tax Benefit
                            </span>
                            <span class="font-black text-slate-800">{{ $data['snapshot_stats']['tax_benefit'] }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-[#F4F8FC] border border-blue-100">
                            <span class="text-slate-500 font-bold flex items-center gap-1.5">
                                <i data-lucide="zap" class="w-4 h-4 text-amber-500"></i> Policy Issue
                            </span>
                            <span class="font-black text-amber-600">{{ $data['snapshot_stats']['approval_speed'] }}</span>
                        </div>
                    </div>

                    <a href="#quote-form" class="w-full py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs text-center shadow-md transition block">
                        Check Premiums & Options
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 2. DETAILED OVERVIEW & GUIDE SECTION -->
<!-- ================================================== -->
<section class="py-14 bg-white border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

        <!-- Overview & Target Applicants -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <div class="lg:col-span-8 bg-[#F4F8FC] p-7 sm:p-9 rounded-3xl border border-blue-100 space-y-5">
                <div class="border-b border-blue-200/60 pb-4">
                    <span class="text-[10px] font-black uppercase text-[#F15A24] tracking-wider block mb-1">EDUCATIONAL GUIDE</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F] leading-tight">
                        {{ $data['h2_title'] }}
                    </h2>
                </div>

                <div class="space-y-4 text-xs sm:text-sm text-slate-700 leading-relaxed font-medium">
                    @foreach($data['overview_paragraphs'] as $para)
                        <p>{{ $para }}</p>
                    @endforeach
                </div>
            </div>

            <!-- Target Applicants Box -->
            <div class="lg:col-span-4 bg-white p-7 rounded-3xl border border-slate-200 shadow-2xs space-y-4">
                <h3 class="text-base font-black text-[#032F4F] flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="users" class="w-5 h-5 text-[#064A78]"></i>
                    {{ $data['who_should_buy']['title'] }}
                </h3>
                <p class="text-xs text-slate-600 leading-relaxed font-medium">
                    {{ $data['who_should_buy']['content'] }}
                </p>
            </div>

        </div>

        <!-- 6 Key Features Grid -->
        <div class="space-y-6">
            <div class="border-b border-slate-200 pb-3">
                <span class="text-[10px] font-black uppercase text-[#F15A24] tracking-wider block mb-1">KEY BENEFITS</span>
                <h3 class="text-xl sm:text-2xl font-black text-[#032F4F]">Prominent Features & Add-ons</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($data['key_features'] as $feat)
                    <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-[#064A78]/40 transition space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-[#F4F8FC] text-[#064A78] flex items-center justify-center">
                            <i data-lucide="{{ $feat['icon'] }}" class="w-5 h-5"></i>
                        </div>
                        <h4 class="font-black text-sm text-[#032F4F]">{{ $feat['title'] }}</h4>
                        <p class="text-xs text-slate-500 font-medium leading-relaxed">
                            {{ $feat['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

<!-- ================================================== -->
<!-- 3. INCLUSIONS VS EXCLUSIONS CHECKLIST CARDS -->
<!-- ================================================== -->
<section class="py-14 bg-[#F4F7FB] border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block">POLICY TRANSPARENCY</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Coverage Inclusions & Exclusions</h2>
            <p class="text-slate-600 text-xs sm:text-sm font-medium">Understand what is typically covered under {{ Str::title(str_replace('-', ' ', $category)) }} policies and standard waiting periods.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Inclusions Card -->
            <div class="bg-white p-7 sm:p-8 rounded-3xl border border-slate-200 shadow-2xs space-y-4">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-[#032F4F]">Typical Inclusions</h3>
                        <span class="text-[10px] font-bold text-slate-400 uppercase">STANDARD COVERED HAZARDS</span>
                    </div>
                </div>

                <div class="space-y-3 text-xs text-slate-700 font-medium">
                    @foreach($data['coverage_inclusions'] as $inc)
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>{{ $inc }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Exclusions Card -->
            <div class="bg-white p-7 sm:p-8 rounded-3xl border border-slate-200 shadow-2xs space-y-4">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <i data-lucide="x-circle" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-[#032F4F]">Standard Exclusions</h3>
                        <span class="text-[10px] font-bold text-slate-400 uppercase">LIMITATIONS & WAITING PERIODS</span>
                    </div>
                </div>

                <div class="space-y-3 text-xs text-slate-700 font-medium">
                    @foreach($data['coverage_exclusions'] as $exc)
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="x" class="w-4 h-4 text-rose-500 shrink-0 mt-0.5"></i>
                            <span>{{ $exc }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ================================================== -->
<!-- 4. PREMIUM FACTORS & DOCUMENTATION CHECKLIST -->
<!-- ================================================== -->
<section class="py-14 bg-white border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Factors Affecting Premium -->
            <div class="lg:col-span-7 bg-[#F4F8FC] p-7 sm:p-8 rounded-3xl border border-blue-100 space-y-5">
                <div class="border-b border-blue-200/60 pb-3">
                    <span class="text-[10px] font-black uppercase text-[#F15A24] tracking-wider block mb-1">PREMIUM CALCULATION</span>
                    <h3 class="text-xl font-black text-[#032F4F]">Key Factors Affecting Premium Rates</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($data['factors_affecting_premium'] as $factor)
                        <div class="bg-white p-4 rounded-2xl border border-blue-100 space-y-1">
                            <h4 class="font-black text-xs text-[#032F4F] flex items-center gap-1.5">
                                <i data-lucide="sliders" class="w-3.5 h-3.5 text-[#064A78]"></i> {{ $factor['title'] }}
                            </h4>
                            <p class="text-[11px] text-slate-500 font-medium leading-relaxed">{{ $factor['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Documentation Checklist -->
            <div class="lg:col-span-5 bg-white p-7 rounded-3xl border border-slate-200 shadow-2xs space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <span class="text-[10px] font-black uppercase text-[#F15A24] tracking-wider block mb-1">PAPERLESS KYC</span>
                    <h3 class="text-xl font-black text-[#032F4F]">Required Documentation</h3>
                </div>

                <div class="space-y-3 text-xs text-slate-700 font-medium">
                    @foreach($data['documentation_required'] as $doc)
                        <div class="flex items-start gap-2.5 p-2.5 rounded-xl bg-[#F4F7FB] border border-slate-100">
                            <i data-lucide="file-text" class="w-4 h-4 text-[#064A78] shrink-0 mt-0.5"></i>
                            <span>{{ $doc }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ================================================== -->
<!-- 5. INTERACTIVE ADVISORY REQUEST FORM WIDGET -->
<!-- ================================================== -->
<section class="py-14 bg-[#F4F7FB] border-b border-slate-200/60" id="quote-form">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <div class="lg:col-span-7 space-y-4">
                <span class="px-3 py-1 rounded-full bg-orange-100 text-[#F15A24] text-xs font-bold uppercase tracking-wider inline-block">UNBIASED QUOTE ADVISORY</span>
                <h3 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Request Customized {{ Str::title(str_replace('-', ' ', $category)) }} Quotes</h3>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed font-medium">
                    Provide your basic details to receive tailored policy recommendations, coverage comparisons, and tax-saving advice from certified FINDEAL specialists.
                </p>
                <div class="text-[11px] text-slate-500 pt-2 space-y-1 font-semibold">
                    <p class="flex items-center gap-1.5"><i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i> 100% Confidential & Confidential Guidance</p>
                    <p class="flex items-center gap-1.5"><i data-lucide="zap" class="w-4 h-4 text-emerald-600"></i> Zero Spam — Speak to Certified Advisors Only</p>
                </div>
            </div>

            <div class="lg:col-span-5 bg-[#F4F8FC] p-6 sm:p-7 rounded-2xl border border-blue-100">
                <form action="{{ route('public.submit-lead') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="loan_category_id" value="{{ $loanCategories->first()->id ?? 1 }}">
                    
                    <div>
                        <label class="block text-[11px] font-black text-slate-500 uppercase tracking-wider mb-1">Full Name</label>
                        <input type="text" name="full_name" required placeholder="Your full name" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold bg-white text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-black text-slate-500 uppercase tracking-wider mb-1">Mobile Number</label>
                            <input type="tel" name="phone" required placeholder="10-digit mobile" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold bg-white text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-slate-500 uppercase tracking-wider mb-1">Email Address</label>
                            <input type="email" name="email" required placeholder="Your email" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold bg-white text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-black text-slate-500 uppercase tracking-wider mb-1">City</label>
                            <input type="text" name="city" required placeholder="Your City" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold bg-white text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-slate-500 uppercase tracking-wider mb-1">Employment</label>
                            <select name="employment_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold bg-white text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                                <option value="Salaried">Salaried</option>
                                <option value="Self-Employed">Self-Employed</option>
                                <option value="Business Owner">Business Owner</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-[#F15A24] text-white font-black text-xs shadow-md hover:bg-orange-600 transition flex items-center justify-center gap-2">
                        Get Custom Insurance Quotes <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 6. CATEGORY-SPECIFIC FAQS -->
<!-- ================================================== -->
<section class="py-14 bg-white border-b border-slate-200/60" x-data="{ activeFaq: 1 }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center space-y-2">
            <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block">FREQUENTLY ASKED QUESTIONS</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Questions About {{ Str::title(str_replace('-', ' ', $category)) }}</h2>
            <p class="text-slate-600 text-xs sm:text-sm font-medium">Common queries regarding coverage limits, claim procedures, and eligibility.</p>
        </div>

        <div class="space-y-4">
            @foreach($data['faqs'] as $index => $faq)
                <div class="bg-[#F4F8FC] rounded-2xl border border-blue-100 overflow-hidden shadow-2xs">
                    <button @click="activeFaq = (activeFaq === {{ $index + 1 }} ? null : {{ $index + 1 }})" class="w-full text-left p-5 font-black text-sm text-[#032F4F] flex justify-between items-center gap-4 hover:bg-slate-100 transition">
                        <span>{{ $faq['q'] }}</span>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-[#F15A24] shrink-0 transition-transform" :class="{ 'rotate-180': activeFaq === {{ $index + 1 }} }"></i>
                    </button>
                    <div x-show="activeFaq === {{ $index + 1 }}" x-collapse class="px-5 pb-5 text-xs text-slate-600 leading-relaxed font-medium border-t border-blue-100 pt-3 bg-white">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 7. RELATED INSURANCE OPTIONS -->
<!-- ================================================== -->
<section class="py-14 bg-[#F4F7FB] border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block mb-1">MORE COVERAGE OPTIONS</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Related Insurance Categories</h2>
            </div>
            <a href="{{ route('public.insurance') }}" class="text-[#064A78] text-xs font-black hover:text-[#F15A24] transition flex items-center gap-1">
                View All Categories <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @foreach($data['related_slugs'] as $relSlug)
                @php
                    $relData = \App\Helpers\InsuranceSeoHelper::getInsuranceData($relSlug);
                @endphp
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-2xs hover:shadow-md hover:border-[#064A78] transition space-y-3 flex flex-col justify-between">
                    <div class="space-y-2">
                        <span class="px-2.5 py-1 rounded-full bg-[#F4F8FC] text-[#064A78] font-black text-[10px] uppercase border border-blue-100 block w-max">
                            {{ Str::title(str_replace('-', ' ', $relSlug)) }}
                        </span>
                        <h4 class="font-black text-sm text-[#032F4F]">{{ $relData['title'] }}</h4>
                        <p class="text-xs text-slate-500 font-medium leading-relaxed line-clamp-2">
                            {{ $relData['hero_description'] }}
                        </p>
                    </div>
                    <a href="{{ route('public.insurance.category', $relSlug) }}" class="text-xs font-black text-[#064A78] hover:text-[#F15A24] transition flex items-center gap-1 pt-2 border-t border-slate-100">
                        Explore Category <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 8. FINAL LIGHT-BLUE PRE-FOOTER CTA -->
<!-- ================================================== -->
<section class="py-12 bg-[#F4F7FB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-[#EAF3FB] via-[#F0F5FA] to-[#EAF3FB] rounded-3xl p-8 sm:p-12 border border-blue-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="space-y-3">
                <span class="px-3 py-1 rounded-full bg-[#F15A24] text-white font-black text-[10px] uppercase tracking-wider inline-block">FINDEAL ADVISORY</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F] leading-tight">
                    Secure {{ Str::title(str_replace('-', ' ', $category)) }} Protection
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 font-medium max-w-xl">
                    Compare plans, understand policy exclusions, and get dedicated assistance from FINDEAL advisors.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="#quote-form" class="px-7 py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs sm:text-sm shadow-md transition flex items-center gap-2">
                    Get Custom Quote <i data-lucide="arrow-up" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('public.contact') }}" class="px-7 py-3.5 rounded-xl bg-white border border-[#064A78] text-[#064A78] hover:bg-[#F4F8FC] font-black text-xs sm:text-sm shadow-2xs transition">
                    Talk to Advisor
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
