@extends('layouts.app')

@section('title', $product->name . ' - Rates, Eligibility & Apply Online | FINDEAL')
@section('meta_description', 'Apply online for ' . $product->name . ' at interest rates starting from ' . $product->min_rate . '% p.a. Compare loan offers from top banks on FINDEAL.')

@section('content')
<!-- ================================================== -->
<!-- 1. PREMIUM HERO SECTION (BALANCED 2-COLUMN LAYOUT) -->
<!-- ================================================== -->
<section class="relative bg-gradient-to-b from-[#032F4F] via-[#06345B] to-[#064A78] text-white py-12 sm:py-16 lg:py-20 overflow-hidden">
    <!-- Subtle Background Vector Accents -->
    <div class="absolute -right-20 -top-20 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-300 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('public.compare') }}" class="hover:text-white transition">Loans</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('public.product', $product->category->slug) }}" class="hover:text-white transition">{{ $product->category->name }}</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-[#F15A24] font-bold">{{ $product->name }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            <!-- Left Hero Details -->
            <div class="lg:col-span-7 space-y-5">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-[3px] bg-[#F15A24] rounded-full"></span>
                    <span class="text-orange-400 text-xs font-black uppercase tracking-widest">{{ $product->category->name }}</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight">
                    {{ $product->name }}
                </h1>

                <p class="text-slate-200 text-sm sm:text-base leading-relaxed font-normal max-w-xl">
                    {{ $product->short_description }}
                </p>

                <!-- 3 Key Metric Cards -->
                <div class="grid grid-cols-3 gap-3 pt-2 max-w-lg">
                    <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
                        <span class="block text-[10px] font-black uppercase text-slate-300">Interest Rate</span>
                        <span class="text-base sm:text-lg font-black text-amber-300">{{ $product->min_rate }}% - {{ $product->max_rate }}%</span>
                    </div>

                    <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
                        <span class="block text-[10px] font-black uppercase text-slate-300">Max Loan Amount</span>
                        <span class="text-base sm:text-lg font-black text-white">₹{{ number_format($product->max_amount) }}</span>
                    </div>

                    <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
                        <span class="block text-[10px] font-black uppercase text-slate-300">Max Tenure</span>
                        <span class="text-base sm:text-lg font-black text-emerald-400">{{ $product->max_tenure }} Mo</span>
                    </div>
                </div>

                <!-- Action CTAs -->
                <div class="flex flex-wrap items-center gap-4 pt-3">
                    <a href="#apply-form" class="px-7 py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs sm:text-sm shadow-lg transition flex items-center gap-2">
                        Check Eligibility <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="#bank-schemes" class="px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-black text-xs sm:text-sm border border-white/20 transition flex items-center gap-2">
                        Explore Bank Schemes <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <!-- Right Hero Card: Lead Application Form Widget -->
            <div class="lg:col-span-5" id="apply-form">
                <div class="bg-white text-slate-900 rounded-3xl p-6 sm:p-7 shadow-2xl border border-slate-100 relative">
                    <div class="flex justify-between items-start mb-4 pb-3 border-b border-slate-100">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#F15A24] tracking-wider block">INSTANT SANCTION</span>
                            <h3 class="text-base font-black text-[#032F4F]">Apply for {{ $product->name }}</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 font-extrabold text-[10px] flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Instant Sanction
                        </span>
                    </div>

                    <form action="{{ route('public.submit-lead') }}" method="POST" class="space-y-3">
                        @csrf
                        <input type="hidden" name="loan_category_id" value="{{ $product->category_id }}">
                        <input type="hidden" name="employment_type" value="Salaried">

                        <div>
                            <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Required Amount (₹)</label>
                            <input type="number" name="requested_amount" value="{{ $product->min_amount * 2 }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Full Name</label>
                                <input type="text" name="full_name" placeholder="Your name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Mobile Number</label>
                                <input type="tel" name="phone" placeholder="10-digit mobile" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Email</label>
                                <input type="email" name="email" placeholder="Your email" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Monthly Income (₹)</label>
                                <input type="number" name="monthly_income" placeholder="Net salary" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs shadow-md transition flex items-center justify-center gap-2">
                            Get Instant Offer <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </form>

                    <div class="flex items-center justify-center gap-4 mt-4 pt-3 border-t border-slate-100 text-[10px] font-extrabold text-slate-500">
                        <span class="flex items-center gap-1"><i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i> 100% Secure</span>
                        <span class="flex items-center gap-1"><i data-lucide="zap" class="w-3.5 h-3.5 text-emerald-600"></i> 0 Processing Penalty</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 2. KEY PRODUCT HIGHLIGHTS (4-CARD GRID) -->
<!-- ================================================== -->
<section class="py-10 bg-[#F4F7FB] border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs space-y-2 hover:border-[#064A78] transition">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#064A78] flex items-center justify-center">
                    <i data-lucide="percent" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-sm text-[#032F4F]">Low Interest Rate</h4>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Starting from {{ $product->min_rate }}% p.a. with transparent bank processing.</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs space-y-2 hover:border-[#064A78] transition">
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F15A24] flex items-center justify-center">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-sm text-[#032F4F]">Flexible Tenure</h4>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Repayment terms up to {{ $product->max_tenure }} months with easy EMI options.</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs space-y-2 hover:border-[#064A78] transition">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="zap" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-sm text-[#032F4F]">Fast Processing</h4>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Quick sanction & disbursal within 24 hours of document approval.</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs space-y-2 hover:border-[#064A78] transition">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-sm text-[#032F4F]">Paperless Verification</h4>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Digital document upload with end-to-end advisor assistance.</p>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 3. OVERVIEW, ELIGIBILITY & REQUIRED DOCUMENTS -->
<!-- ================================================== -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Eligibility Criteria Card -->
            <div class="bg-[#F4F7FB] p-6 sm:p-8 rounded-3xl border border-slate-200/80 space-y-4">
                <div class="flex items-center gap-3 border-b border-slate-200 pb-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-[#032F4F]">Eligibility Criteria</h3>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">{{ $product->name }} Requirements</span>
                    </div>
                </div>

                <div class="prose text-xs sm:text-sm text-slate-700 font-medium leading-relaxed whitespace-pre-line">
                    {{ $product->eligibility_criteria }}
                </div>
            </div>

            <!-- Required Documents Card -->
            <div class="bg-[#F4F7FB] p-6 sm:p-8 rounded-3xl border border-slate-200/80 space-y-4">
                <div class="flex items-center gap-3 border-b border-slate-200 pb-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#064A78] flex items-center justify-center shrink-0">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-[#032F4F]">Required Documents</h3>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">DOCUMENTATION CHECKLIST</span>
                    </div>
                </div>

                <div class="prose text-xs sm:text-sm text-slate-700 font-medium leading-relaxed whitespace-pre-line">
                    {{ $product->required_documents }}
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ================================================== -->
<!-- PREMIUM SEO CONTENT SECTION -->
<!-- ================================================== -->
@include('partials.loan-seo-section', ['product' => $product, 'slug' => $product->slug, 'name' => $product->name])

<!-- ================================================== -->
<!-- 4. INTERACTIVE EMI CALCULATOR WIDGET -->
<!-- ================================================== -->
<section class="py-12 bg-[#F4F7FB] border-y border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-10 shadow-sm" x-data="{ calcAmount: {{ $product->min_amount * 2 }}, calcRate: {{ $product->min_rate }}, calcTenureYrs: 5 }">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <div class="lg:col-span-5 space-y-4">
                    <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block">CALCULATE EMI</span>
                    <h3 class="text-2xl sm:text-3xl font-black text-[#032F4F]">{{ $product->name }} Calculator</h3>
                    <p class="text-slate-600 text-xs sm:text-sm font-medium leading-relaxed">
                        Adjust loan amount, interest rate and tenure to find out your monthly EMI payment instantly.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('public.calculators') }}" class="inline-flex items-center gap-2 text-xs font-black text-[#064A78] hover:text-[#F15A24] transition">
                            View Full Amortization Schedule <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 bg-[#F4F8FC] rounded-2xl p-6 sm:p-7 border border-slate-200/80 space-y-5">
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="block text-[11px] font-black text-slate-500 uppercase tracking-wider">Loan Amount</label>
                            <span class="font-black text-sm text-[#064A78]">₹<span x-text="Number(calcAmount).toLocaleString('en-IN')"></span></span>
                        </div>
                        <input type="range" min="{{ $product->min_amount }}" max="{{ $product->max_amount }}" step="25000" x-model="calcAmount" class="w-full accent-[#064A78] cursor-pointer">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-black text-slate-500 uppercase tracking-wider mb-1.5">Interest Rate (p.a.)</label>
                            <select x-model="calcRate" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-black bg-white text-slate-800">
                                <option value="{{ $product->min_rate }}">{{ $product->min_rate }}% p.a.</option>
                                <option value="{{ $product->min_rate + 1.5 }}">{{ $product->min_rate + 1.5 }}% p.a.</option>
                                <option value="{{ $product->max_rate }}">{{ $product->max_rate }}% p.a.</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-slate-500 uppercase tracking-wider mb-1.5">Tenure</label>
                            <select x-model="calcTenureYrs" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-black bg-white text-slate-800">
                                <option value="1">1 Year</option>
                                <option value="3">3 Years</option>
                                <option value="5">5 Years</option>
                                <option value="7">7 Years</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 font-black uppercase tracking-wider block">Estimated Monthly EMI</span>
                            <span class="text-2xl font-black text-[#F15A24]">
                                ₹<span x-text="Math.round((calcAmount * (calcRate/1200) * Math.pow(1 + (calcRate/1200), calcTenureYrs*12)) / (Math.pow(1 + (calcRate/1200), calcTenureYrs*12) - 1)).toLocaleString('en-IN')"></span>
                            </span>
                        </div>
                        <a href="#apply-form" class="px-5 py-2.5 rounded-xl bg-[#032F4F] hover:bg-[#064A78] text-white font-black text-xs transition flex items-center gap-1.5">
                            Apply Online <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 5. TOP PARTNER BANK SCHEMES COMPARISON TABLE -->
<!-- ================================================== -->
<section class="py-12 bg-white" id="bank-schemes">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div>
            <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block mb-1">SCHEMES COMPARISON</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Top Partner Bank Schemes for {{ $product->name }}</h2>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#032F4F] text-white font-bold">
                        <tr>
                            <th class="p-4">Bank / Lender</th>
                            <th class="p-4">Scheme Name</th>
                            <th class="p-4">Interest Rate</th>
                            <th class="p-4">Min CIBIL</th>
                            <th class="p-4">Processing Fee</th>
                            <th class="p-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-semibold text-slate-800">
                        @forelse($product->schemes as $scheme)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-4 font-black text-[#032F4F]">{{ $scheme->lender->name }}</td>
                                <td class="p-4 font-semibold text-slate-700">{{ $scheme->scheme_name }}</td>
                                <td class="p-4 font-black text-emerald-600">{{ $scheme->interest_rate }}% p.a.</td>
                                <td class="p-4 text-slate-700 font-bold">{{ $scheme->min_cibil_score }}</td>
                                <td class="p-4 text-slate-500">{{ $scheme->processing_fee_text }}</td>
                                <td class="p-4 text-right">
                                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs inline-block transition">Apply</a>
                                </td>
                            </tr>
                        @empty
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-4 font-black text-[#032F4F]">HDFC Bank</td>
                                <td class="p-4 text-slate-700">HDFC {{ $product->name }} Special</td>
                                <td class="p-4 font-black text-emerald-600">{{ $product->min_rate }}% p.a.</td>
                                <td class="p-4 text-slate-700 font-bold">750</td>
                                <td class="p-4 text-slate-500">Up to 0.50%</td>
                                <td class="p-4 text-right">
                                    <a href="#apply-form" class="px-4 py-2 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs inline-block transition">Apply</a>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-4 font-black text-[#032F4F]">ICICI Bank</td>
                                <td class="p-4 text-slate-700">ICICI {{ $product->name }} Prime</td>
                                <td class="p-4 font-black text-emerald-600">{{ $product->min_rate + 0.5 }}% p.a.</td>
                                <td class="p-4 text-slate-700 font-bold">700</td>
                                <td class="p-4 text-slate-500">Up to 1.00%</td>
                                <td class="p-4 text-right">
                                    <a href="#apply-form" class="px-4 py-2 rounded-xl bg-[#032F4F] hover:bg-[#064A78] text-white font-black text-xs inline-block transition">Apply</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 6. FREQUENTLY ASKED QUESTIONS -->
<!-- ================================================== -->
@include('partials.faq-section')

<!-- ================================================== -->
<!-- 7. FINAL PRE-FOOTER CTA BANNER -->
<!-- ================================================== -->
<section class="py-12 bg-[#F4F7FB] border-t border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-[#EAF3FB] via-[#F0F5FA] to-[#EAF3FB] rounded-3xl p-8 sm:p-12 border border-blue-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="space-y-3">
                <span class="px-3 py-1 rounded-full bg-[#F15A24] text-white font-black text-[10px] uppercase tracking-wider inline-block">READY TO GET SANCTIONED?</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F] leading-tight">
                    Apply for {{ $product->name }} Online
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 font-medium max-w-xl">
                    Get pre-approved loan options, instant eligibility assessment, and dedicated assistance from FINDEAL advisors.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="#apply-form" class="px-7 py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs sm:text-sm shadow-md transition">
                    Apply Now
                </a>
                <a href="{{ route('public.contact') }}" class="px-7 py-3.5 rounded-xl bg-white border border-[#064A78] text-[#064A78] hover:bg-[#F4F8FC] font-black text-xs sm:text-sm shadow-2xs transition">
                    Contact Advisor
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
