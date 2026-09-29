@extends('layouts.app')

@section('title', $category->name . ' - Compare & Apply Online | FINDEAL')
@section('meta_description', $category->description)

@section('content')
<!-- ================================================== -->
<!-- 1. PREMIUM HERO SECTION (BALANCED 2-COLUMN LAYOUT) -->
<!-- ================================================== -->
<section class="relative bg-gradient-to-b from-[#032F4F] via-[#06345B] to-[#064A78] text-white py-12 sm:py-16 lg:py-20 overflow-hidden">
    <!-- Subtle Light Blue Vector Glow Background -->
    <div class="absolute -right-20 -top-20 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-300 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('public.compare') }}" class="hover:text-white transition">Loans</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-[#F15A24] font-bold">{{ $category->name }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            <!-- Left Hero Details -->
            <div class="lg:col-span-7 space-y-5">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-[3px] bg-[#F15A24] rounded-full"></span>
                    <span class="text-orange-400 text-xs font-black uppercase tracking-widest">VERIFIED FINANCIAL SOLUTION</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight">
                    {{ $category->name }}
                </h1>

                <p class="text-slate-200 text-sm sm:text-base leading-relaxed font-normal max-w-xl">
                    {{ $category->description }} Compare interest rates, check instant eligibility, and apply with top lending partners on FINDEAL.
                </p>

                <!-- 4 Feature Highlights Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-2">
                    <div class="p-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15">
                        <span class="block text-[10px] uppercase font-bold text-slate-300">Interest Rate</span>
                        <span class="text-sm font-black text-amber-300">From 8.50% p.a.*</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15">
                        <span class="block text-[10px] uppercase font-bold text-slate-300">Loan Amount</span>
                        <span class="text-sm font-black text-white">Up to ₹5 Crores</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15">
                        <span class="block text-[10px] uppercase font-bold text-slate-300">Loan Tenure</span>
                        <span class="text-sm font-black text-amber-300">Up to 30 Years</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15">
                        <span class="block text-[10px] uppercase font-bold text-slate-300">Processing</span>
                        <span class="text-sm font-black text-emerald-400">Instant Sanction</span>
                    </div>
                </div>

                <!-- Action CTAs -->
                <div class="flex flex-wrap items-center gap-4 pt-3">
                    <a href="#eligibility-form" class="px-7 py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs sm:text-sm shadow-lg transition flex items-center gap-2">
                        Check Eligibility <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="#available-offers" class="px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-black text-xs sm:text-sm border border-white/20 transition flex items-center gap-2">
                        Explore Loan Options <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <!-- Right Hero Card: Lead Eligibility Form Widget -->
            <div class="lg:col-span-5" id="eligibility-form">
                <div class="bg-white text-slate-900 rounded-3xl p-6 sm:p-7 shadow-2xl border border-slate-100 relative">
                    <div class="flex justify-between items-start mb-4 pb-3 border-b border-slate-100">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#F15A24] tracking-wider block">INSTANT APPROVAL WIDGET</span>
                            <h3 class="text-base font-black text-[#032F4F]">Apply for {{ $category->name }}</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 font-extrabold text-[10px] flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Fast Disbursal
                        </span>
                    </div>

                    <form action="{{ route('public.submit-lead') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="loan_category_id" value="{{ $category->id }}">
                        <input type="hidden" name="loan_category_name" value="{{ $category->name }}">

                        <div>
                            <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Required Loan Amount (₹)</label>
                            <input type="number" name="requested_amount" value="500000" placeholder="e.g. 500000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Full Name</label>
                                <input type="text" name="full_name" placeholder="Your name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Mobile Number</label>
                                <input type="tel" name="phone" placeholder="10-digit number" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Employment</label>
                                <select name="employment_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                                    <option value="Salaried">Salaried</option>
                                    <option value="Self-Employed Professional">Self-Employed</option>
                                    <option value="Business Owner">Business Owner</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Monthly Income (₹)</label>
                                <input type="number" name="monthly_income" placeholder="Net Income" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-[#032F4F]">
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs shadow-md transition flex items-center justify-center gap-2">
                            Submit Application <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </form>

                    <div class="flex items-center justify-center gap-4 mt-4 pt-3 border-t border-slate-100 text-[10px] font-extrabold text-slate-500">
                        <span class="flex items-center gap-1"><i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i> 100% Confidential</span>
                        <span class="flex items-center gap-1"><i data-lucide="zap" class="w-3.5 h-3.5 text-emerald-600"></i> Zero Impact on CIBIL</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 2. KEY LOAN HIGHLIGHTS (4-CARD GRID) -->
<!-- ================================================== -->
<section class="py-10 bg-[#F4F7FB] border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs space-y-2 hover:border-[#064A78] transition">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#064A78] flex items-center justify-center">
                    <i data-lucide="percent" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-sm text-[#032F4F]">Lowest Interest Rates</h4>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Competitive interest rates from top partner banks starting at 8.50% p.a.</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs space-y-2 hover:border-[#064A78] transition">
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F15A24] flex items-center justify-center">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-sm text-[#032F4F]">Flexible Tenure Options</h4>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Choose repayment tenure ranging from 12 months up to 30 years.</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs space-y-2 hover:border-[#064A78] transition">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-sm text-[#032F4F]">Minimal Documentation</h4>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Paperless online upload with simple KYC and income verification.</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs space-y-2 hover:border-[#064A78] transition">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i data-lucide="zap" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-sm text-[#032F4F]">Fast Loan Disbursal</h4>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Quick approval process with funds disbursed directly to your bank account.</p>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 3. PREMIUM SEO CONTENT SECTION -->
<!-- ================================================== -->
@include('partials.loan-seo-section', ['category' => $category, 'slug' => $category->slug, 'name' => $category->name])


<!-- ================================================== -->
<!-- 4. INTERACTIVE EMI CALCULATOR WIDGET -->
<!-- ================================================== -->
<section class="py-12 bg-[#F4F7FB] border-y border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-10 shadow-sm" x-data="{ calcAmount: 500000, calcRate: 10.5, calcTenureYrs: 5 }">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <div class="lg:col-span-5 space-y-4">
                    <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block">INTERACTIVE CALCULATOR</span>
                    <h3 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Calculate Your {{ $category->name }} EMI</h3>
                    <p class="text-slate-600 text-xs sm:text-sm font-medium leading-relaxed">
                        Use our easy calculator slider to estimate your monthly EMI repayments, interest payable, and total loan amount before applying.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('public.calculators') }}" class="inline-flex items-center gap-2 text-xs font-black text-[#064A78] hover:text-[#F15A24] transition">
                            Explore All 21 Calculators <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 bg-[#F4F8FC] rounded-2xl p-6 sm:p-7 border border-slate-200/80 space-y-5">
                    <!-- Amount Slider -->
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="block text-[11px] font-black text-slate-500 uppercase tracking-wider">Loan Amount</label>
                            <span class="font-black text-sm text-[#064A78]">₹<span x-text="Number(calcAmount).toLocaleString('en-IN')"></span></span>
                        </div>
                        <input type="range" min="50000" max="5000000" step="50000" x-model="calcAmount" class="w-full accent-[#064A78] cursor-pointer">
                    </div>

                    <!-- Rate & Tenure Controls -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-black text-slate-500 uppercase tracking-wider mb-1.5">Interest Rate (p.a.)</label>
                            <select x-model="calcRate" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-black bg-white text-slate-800">
                                <option value="8.5">8.50% p.a.</option>
                                <option value="10.5">10.50% p.a.</option>
                                <option value="12.0">12.00% p.a.</option>
                                <option value="14.0">14.00% p.a.</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-slate-500 uppercase tracking-wider mb-1.5">Tenure</label>
                            <select x-model="calcTenureYrs" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-black bg-white text-slate-800">
                                <option value="1">1 Year</option>
                                <option value="3">3 Years</option>
                                <option value="5">5 Years</option>
                                <option value="7">7 Years</option>
                                <option value="20">20 Years</option>
                            </select>
                        </div>
                    </div>

                    <!-- Calculated Results Box -->
                    <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 font-black uppercase tracking-wider block">Estimated Monthly EMI</span>
                            <span class="text-2xl font-black text-[#F15A24]">
                                ₹<span x-text="Math.round((calcAmount * (calcRate/1200) * Math.pow(1 + (calcRate/1200), calcTenureYrs*12)) / (Math.pow(1 + (calcRate/1200), calcTenureYrs*12) - 1)).toLocaleString('en-IN')"></span>
                            </span>
                        </div>
                        <a href="#eligibility-form" class="px-5 py-2.5 rounded-xl bg-[#032F4F] hover:bg-[#064A78] text-white font-black text-xs transition flex items-center gap-1.5">
                            Apply for Loan <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 5. ELIGIBILITY & REQUIRED DOCUMENTS (2-COLUMN CARDS) -->
<!-- ================================================== -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Eligibility Criteria Card -->
            <div class="bg-[#F4F7FB] p-6 sm:p-8 rounded-3xl border border-slate-200/80 space-y-4">
                <div class="flex items-center gap-3 border-b border-slate-200 pb-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-[#032F4F]">Eligibility Criteria</h3>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">BASIC QUALIFICATIONS</span>
                    </div>
                </div>

                <ul class="space-y-3 text-xs sm:text-sm text-slate-700 font-medium">
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                        <span><strong>Age Requirement:</strong> Minimum 21 years up to 65 years at loan maturity.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                        <span><strong>Employment:</strong> Salaried employee, self-employed professional, or business owner.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                        <span><strong>Minimum Income:</strong> Net monthly income of ₹25,000 or annual turnover of ₹10 Lakhs.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                        <span><strong>Credit Score:</strong> CIBIL Score of 700 or higher for best interest rates.</span>
                    </li>
                </ul>
            </div>

            <!-- Required Documents Card -->
            <div class="bg-[#F4F7FB] p-6 sm:p-8 rounded-3xl border border-slate-200/80 space-y-4">
                <div class="flex items-center gap-3 border-b border-slate-200 pb-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#064A78] flex items-center justify-center shrink-0">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-[#032F4F]">Required Documents</h3>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">PAPERWORK CHECKLIST</span>
                    </div>
                </div>

                <ul class="space-y-3 text-xs sm:text-sm text-slate-700 font-medium">
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                        <span><strong>Identity & Address Proof:</strong> PAN Card, Aadhaar Card, Passport, or Voter ID.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                        <span><strong>Income Proof:</strong> Last 3 months salary slips or ITR for last 2 financial years.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                        <span><strong>Bank Statements:</strong> Last 6 months bank account statements showing salary/business credits.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                        <span><strong>Business Proof (if self-employed):</strong> GST Registration, Business License, or Property Deed.</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 6. TOP PARTNER BANKS COMPARISON TABLE -->
<!-- ================================================== -->
<section class="py-12 bg-[#F4F7FB] border-t border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div>
            <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block mb-1">PARTNER RATES</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Compare Top Lender Rates for {{ $category->name }}</h2>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#032F4F] text-white font-bold">
                        <tr>
                            <th class="p-4">Lender / Institution</th>
                            <th class="p-4">Interest Rate (p.a.)</th>
                            <th class="p-4">Loan Amount</th>
                            <th class="p-4">Processing Fee</th>
                            <th class="p-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-semibold text-slate-800">
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 flex items-center gap-3 font-black text-[#032F4F]">
                                <div class="w-7 h-7 rounded-md bg-[#004C8F] text-white text-[9px] font-black flex items-center justify-center shrink-0">HDFC</div>
                                HDFC Bank
                            </td>
                            <td class="p-4 text-emerald-600 font-black">10.50% - 12.50%</td>
                            <td class="p-4">₹50K - ₹50 Lakhs</td>
                            <td class="p-4 text-slate-500">Up to 0.50%</td>
                            <td class="p-4 text-right">
                                <a href="#eligibility-form" class="px-4 py-2 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs inline-block transition">Apply</a>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 flex items-center gap-3 font-black text-[#032F4F]">
                                <div class="w-7 h-7 rounded-md bg-[#F37023] text-white text-[9px] font-black flex items-center justify-center shrink-0">ICICI</div>
                                ICICI Bank
                            </td>
                            <td class="p-4 text-emerald-600 font-black">10.75% - 13.00%</td>
                            <td class="p-4">₹50K - ₹50 Lakhs</td>
                            <td class="p-4 text-slate-500">Up to 1.00%</td>
                            <td class="p-4 text-right">
                                <a href="#eligibility-form" class="px-4 py-2 rounded-xl bg-[#032F4F] hover:bg-[#064A78] text-white font-black text-xs inline-block transition">Apply</a>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 flex items-center gap-3 font-black text-[#032F4F]">
                                <div class="w-7 h-7 rounded-md bg-[#97144D] text-white text-[9px] font-black flex items-center justify-center shrink-0">AXIS</div>
                                Axis Bank
                            </td>
                            <td class="p-4 text-emerald-600 font-black">11.00% - 13.50%</td>
                            <td class="p-4">₹50K - ₹40 Lakhs</td>
                            <td class="p-4 text-slate-500">Up to 1.25%</td>
                            <td class="p-4 text-right">
                                <a href="#eligibility-form" class="px-4 py-2 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs inline-block transition">Apply</a>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 flex items-center gap-3 font-black text-[#032F4F]">
                                <div class="w-7 h-7 rounded-md bg-[#280071] text-white text-[9px] font-black flex items-center justify-center shrink-0">SBI</div>
                                State Bank of India
                            </td>
                            <td class="p-4 text-emerald-600 font-black">10.30% - 12.00%</td>
                            <td class="p-4">₹50K - ₹50 Lakhs</td>
                            <td class="p-4 text-slate-500">Nil - 0.50%</td>
                            <td class="p-4 text-right">
                                <a href="#eligibility-form" class="px-4 py-2 rounded-xl bg-[#032F4F] hover:bg-[#064A78] text-white font-black text-xs inline-block transition">Apply</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 7. FREQUENTLY ASKED QUESTIONS -->
<!-- ================================================== -->
@include('partials.faq-section')

<!-- ================================================== -->
<!-- 8. FINAL PRE-FOOTER CTA BANNER -->
<!-- ================================================== -->
<section class="py-12 bg-[#F4F7FB] border-t border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-[#EAF3FB] via-[#F0F5FA] to-[#EAF3FB] rounded-3xl p-8 sm:p-12 border border-blue-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="space-y-3">
                <span class="px-3 py-1 rounded-full bg-[#F15A24] text-white font-black text-[10px] uppercase tracking-wider inline-block">READY TO APPLY?</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F] leading-tight">
                    Get Sanctioned for {{ $category->name }} Today
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 font-medium max-w-xl">
                    Check your pre-approved eligibility, compare rates from multiple lenders, and get end-to-end guidance from FINDEAL advisors.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="#eligibility-form" class="px-7 py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs sm:text-sm shadow-md transition">
                    Apply Now
                </a>
                <a href="{{ route('public.contact') }}" class="px-7 py-3.5 rounded-xl bg-white border border-[#064A78] text-[#064A78] hover:bg-[#F4F8FC] font-black text-xs sm:text-sm shadow-2xs transition">
                    Talk to Advisor
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
