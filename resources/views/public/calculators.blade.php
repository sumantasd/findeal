@extends('layouts.app')

@php
    $allCalcs = \App\Helpers\CalculatorHelper::allCalculators();
    $meta = \App\Helpers\CalculatorHelper::getCalculatorMeta($type);
    $isHub = empty($type);
@endphp

@section('title', ($isHub && !empty($cmsPage?->meta_title)) ? $cmsPage->meta_title : (($isHub ? 'Financial & Loan EMI Calculators' : $meta['name']) . ' | FINDEAL'))
@section('meta_description', ($isHub && !empty($cmsPage?->meta_description)) ? $cmsPage->meta_description : $meta['intro_text'])
@if($isHub && !empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')
<!-- ================================================== -->
<!-- 1. PREMIUM HERO SECTION (BALANCED 2-COLUMN LAYOUT) -->
<!-- ================================================== -->
<section class="relative bg-gradient-to-b from-[#032F4F] via-[#06345B] to-[#064A78] text-white py-12 sm:py-16 lg:py-20 overflow-hidden">
    <!-- Subtle Background Glow -->
    <div class="absolute -right-20 -top-20 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-300 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('public.calculators') }}" class="hover:text-white transition">Calculators</a>
            @if(!$isHub)
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
                <span class="text-[#F15A24] font-bold">{{ $meta['name'] }}</span>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            <!-- Left Hero Details -->
            <div class="lg:col-span-7 space-y-5">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-[3px] bg-[#F15A24] rounded-full"></span>
                    <span class="text-orange-400 text-xs font-black uppercase tracking-widest">{{ $isHub ? 'FINANCIAL PLANNING TOOLS' : $meta['category'] }}</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight">
                    {{ $isHub ? 'Smart Financial Calculators for Better Planning' : $meta['h1_title'] }}
                </h1>

                <p class="text-slate-200 text-sm sm:text-base leading-relaxed font-normal max-w-xl">
                    {{ $meta['intro_text'] }}
                </p>

                <!-- 4 Highlights -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2">
                    @foreach($meta['highlights'] as $hl)
                        <div class="p-3 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center gap-2.5 text-xs text-slate-200 font-semibold">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                            <span>{{ $hl }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Action CTAs -->
                <div class="flex flex-wrap items-center gap-4 pt-3">
                    @if($isHub)
                        <a href="#calculator-hub" class="px-7 py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs sm:text-sm shadow-lg transition flex items-center gap-2">
                            Explore Calculators <i data-lucide="arrow-down" class="w-4 h-4"></i>
                        </a>
                        <a href="{{ route('public.calculators', 'personal-loan-emi') }}" class="px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-black text-xs sm:text-sm border border-white/20 transition flex items-center gap-2">
                            Calculate EMI <i data-lucide="calculator" class="w-4 h-4"></i>
                        </a>
                    @else
                        <a href="#calculator-interface" class="px-7 py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs sm:text-sm shadow-lg transition flex items-center gap-2">
                            Start Calculation <i data-lucide="arrow-down" class="w-4 h-4"></i>
                        </a>
                        <a href="{{ route('public.calculators') }}" class="px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-black text-xs sm:text-sm border border-white/20 transition flex items-center gap-2">
                            All Calculators <i data-lucide="grid" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Right Hero Card: Sample Dashboard Visual -->
            <div class="lg:col-span-5">
                <div class="bg-white text-slate-900 rounded-3xl p-6 sm:p-7 shadow-2xl border border-slate-100 relative space-y-4">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#F15A24] tracking-wider block">FINANCIAL DASHBOARD</span>
                            <h3 class="text-base font-black text-[#032F4F]">{{ $isHub ? 'FINDEAL Planning Hub' : $meta['name'] }}</h3>
                        </div>
                        <span class="px-2 py-1 rounded-full bg-blue-50 text-[#064A78] font-black text-[10px] uppercase border border-blue-100">
                            100% Free Tool
                        </span>
                    </div>

                    <div class="space-y-3 text-xs">
                        <div class="p-3.5 rounded-2xl bg-[#F4F8FC] border border-blue-100 flex items-center justify-between">
                            <span class="text-slate-500 font-bold flex items-center gap-1.5">
                                <i data-lucide="calculator" class="w-4 h-4 text-[#064A78]"></i> Estimated Monthly EMI
                            </span>
                            <span class="font-black text-sm text-[#F15A24]">₹16,253</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="text-[10px] font-black text-slate-400 uppercase block">Principal</span>
                                <span class="font-black text-[#032F4F] text-sm">₹5,00,000</span>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="text-[10px] font-black text-slate-400 uppercase block">Total Interest</span>
                                <span class="font-black text-emerald-600 text-sm">₹85,108</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500 font-semibold">
                        <span class="flex items-center gap-1"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Synchronized Sliders</span>
                        <span class="flex items-center gap-1"><i data-lucide="zap" class="w-3.5 h-3.5 text-amber-500"></i> Instant Results</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 2. MAIN CALCULATOR INTERFACE & INTERACTIVE ENGINE -->
<!-- ================================================== -->
<section class="py-14 bg-[#F4F7FB] border-b border-slate-200/60" id="calculator-interface" x-data="{
    calcType: '{{ $type ?? 'personal-loan-emi' }}',
    searchQuery: '',
    selectedCategory: 'all',

    // Generic Loan EMI State
    principal: 1000000,
    annualRate: 9.5,
    tenureMonths: 60,
    tenureYears: 5,
    tenureUnit: 'years',

    // Eligibility State
    monthlyIncome: 75000,
    existingEmi: 10000,
    foirPct: 50,

    // Prepayment State
    outstandingPrincipal: 1500000,
    currentRate: 10.5,
    remainingMonths: 120,
    prepayLumpSum: 200000,

    // Balance Transfer State
    newRate: 8.75,
    transferFee: 5000,

    // Credit Card EMI State
    cardPurchaseAmount: 50000,
    cardMonthlyRate: 1.5,
    cardTenureMonths: 12,

    // Simple / Compound Interest State
    investmentPrincipal: 100000,
    interestTimeYears: 5,
    compoundFreq: 12,

    // Formatting Helpers
    formatRs(val) {
        return '₹' + Math.round(Number(val) || 0).toLocaleString('en-IN');
    },

    // 1. EMI Calculation Engine
    get effectiveMonths() {
        if (this.tenureUnit === 'years') {
            return (Number(this.tenureYears) || 1) * 12;
        }
        return Number(this.tenureMonths) || 12;
    },
    get emi() {
        let P = Number(this.principal) || 0;
        let r = (Number(this.annualRate) || 0) / 1200;
        let n = this.effectiveMonths;
        if (P <= 0 || n <= 0) return 0;
        if (r <= 0) return P / n;
        return (P * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
    },
    get totalPayment() {
        return this.emi * this.effectiveMonths;
    },
    get totalInterest() {
        return Math.max(0, this.totalPayment - (Number(this.principal) || 0));
    },
    get principalRatio() {
        let total = this.totalPayment;
        if (total <= 0) return 50;
        return Math.round(((Number(this.principal) || 0) / total) * 100);
    },
    get interestRatio() {
        return 100 - this.principalRatio;
    },

    // 2. Eligibility Engine
    get maxEligibleEmi() {
        let income = Number(this.monthlyIncome) || 0;
        let existing = Number(this.existingEmi) || 0;
        let maxAllowedEmi = (income * (Number(this.foirPct) / 100)) - existing;
        return Math.max(0, maxAllowedEmi);
    },
    get maxEligibleLoan() {
        let maxEmi = this.maxEligibleEmi;
        let r = (Number(this.annualRate) || 0) / 1200;
        let n = this.effectiveMonths;
        if (maxEmi <= 0) return 0;
        if (r <= 0) return maxEmi * n;
        return (maxEmi * (Math.pow(1 + r, n) - 1)) / (r * Math.pow(1 + r, n));
    },

    // 3. Debt-to-Income Engine
    get dtiRatio() {
        let income = Number(this.monthlyIncome) || 1;
        let debt = Number(this.existingEmi) || 0;
        return Math.min(100, Math.round((debt / income) * 100));
    },

    // 4. Prepayment Engine
    get originalTotalInterest() {
        let P = Number(this.outstandingPrincipal) || 0;
        let r = (Number(this.currentRate) || 0) / 1200;
        let n = Number(this.remainingMonths) || 1;
        let emi = (P * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
        return (emi * n) - P;
    },
    get newTotalInterestAfterPrepay() {
        let P = Math.max(0, (Number(this.outstandingPrincipal) || 0) - (Number(this.prepayLumpSum) || 0));
        let r = (Number(this.currentRate) || 0) / 1200;
        let n = Number(this.remainingMonths) || 1;
        let emi = (P * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
        return (emi * n) - P;
    },
    get prepayInterestSavings() {
        return Math.max(0, this.originalTotalInterest - this.newTotalInterestAfterPrepay);
    },

    // 5. Balance Transfer Engine
    get currentTotalCost() {
        let P = Number(this.outstandingPrincipal) || 0;
        let r = (Number(this.currentRate) || 0) / 1200;
        let n = Number(this.remainingMonths) || 1;
        let emi = (P * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
        return emi * n;
    },
    get newTotalCostAfterTransfer() {
        let P = Number(this.outstandingPrincipal) || 0;
        let r = (Number(this.newRate) || 0) / 1200;
        let n = Number(this.remainingMonths) || 1;
        let emi = (P * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
        return (emi * n) + (Number(this.transferFee) || 0);
    },
    get transferNetSavings() {
        return Math.max(0, this.currentTotalCost - this.newTotalCostAfterTransfer);
    },

    // 6. Simple & Compound Interest Engine
    get simpleInterestVal() {
        let P = Number(this.investmentPrincipal) || 0;
        let r = Number(this.annualRate) || 0;
        let t = Number(this.interestTimeYears) || 0;
        return (P * r * t) / 100;
    },
    get compoundInterestVal() {
        let P = Number(this.investmentPrincipal) || 0;
        let r = (Number(this.annualRate) || 0) / 100;
        let t = Number(this.interestTimeYears) || 0;
        let n = Number(this.compoundFreq) || 1;
        let amount = P * Math.pow(1 + (r / n), n * t);
        return Math.max(0, amount - P);
    },

    resetDefaults() {
        this.principal = 1000000;
        this.annualRate = 9.5;
        this.tenureYears = 5;
        this.tenureMonths = 60;
        this.monthlyIncome = 75000;
        this.existingEmi = 10000;
        this.outstandingPrincipal = 1500000;
        this.prepayLumpSum = 200000;
    }
}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        @if($isHub)
            <!-- ================================================== -->
            <!-- 3. MAIN CALCULATORS HUB (GRID, SEARCH & FILTERS)   -->
            <!-- ================================================== -->
            <div class="space-y-8" id="calculator-hub">
                
                <!-- Category Filter Buttons & Live Search Bar -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#F15A24] tracking-wider block mb-1">ALL CALCULATORS</span>
                            <h2 class="text-xl sm:text-2xl font-black text-[#032F4F]">Financial Tools Directory</h2>
                        </div>

                        <!-- Live Search Input -->
                        <div class="relative w-full md:w-72">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                            <input type="text" x-model="searchQuery" placeholder="Search calculators..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold focus:ring-2 focus:ring-[#032F4F] bg-white">
                        </div>
                    </div>

                    <!-- Filter Tabs (Horizontal swipeable on mobile) -->
                    @php
                        $publicCalcsCount = collect($allCalcs)->reject(fn($c) => in_array($c['slug'], ['credit-card-emi', 'credit-card-payoff', 'credit-card-repayment']))->count();
                    @endphp
                    <div class="flex overflow-x-auto no-scrollbar flex-nowrap sm:flex-wrap gap-2 text-xs font-bold pb-1.5 sm:pb-0">
                        <button @click="selectedCategory = 'all'" :class="{ 'bg-[#064A78] text-white shadow-xs': selectedCategory === 'all', 'bg-[#F4F8FC] text-slate-700 hover:bg-slate-200': selectedCategory !== 'all' }" class="shrink-0 min-h-[38px] px-4 py-2 rounded-xl transition">
                            All Calculators ({{ $publicCalcsCount }})
                        </button>
                        <button @click="selectedCategory = 'loan-emi'" :class="{ 'bg-[#064A78] text-white shadow-xs': selectedCategory === 'loan-emi', 'bg-[#F4F8FC] text-slate-700 hover:bg-slate-200': selectedCategory !== 'loan-emi' }" class="shrink-0 min-h-[38px] px-4 py-2 rounded-xl transition">
                            Loan EMI Calculators
                        </button>
                        <button @click="selectedCategory = 'eligibility-planning'" :class="{ 'bg-[#064A78] text-white shadow-xs': selectedCategory === 'eligibility-planning', 'bg-[#F4F8FC] text-slate-700 hover:bg-slate-200': selectedCategory !== 'eligibility-planning' }" class="shrink-0 min-h-[38px] px-4 py-2 rounded-xl transition">
                            Eligibility & Planning
                        </button>
                        <button @click="selectedCategory = 'credit-card-interest'" :class="{ 'bg-[#064A78] text-white shadow-xs': selectedCategory === 'credit-card-interest', 'bg-[#F4F8FC] text-slate-700 hover:bg-slate-200': selectedCategory !== 'credit-card-interest' }" class="shrink-0 min-h-[38px] px-4 py-2 rounded-xl transition">
                            Interest Calculators
                        </button>
                    </div>
                </div>

                <!-- Calculator Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($allCalcs as $calc)
                        @continue(in_array($calc['slug'], ['credit-card-emi', 'credit-card-payoff', 'credit-card-repayment']))
                        <div x-show="(selectedCategory === 'all' || selectedCategory === '{{ $calc['category_slug'] }}') && ('{{ strtolower($calc['name']) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower($calc['desc']) }}'.includes(searchQuery.toLowerCase()))"
                             class="bg-white rounded-3xl p-6 border border-slate-200 shadow-2xs hover:shadow-md hover:border-[#064A78]/50 transition flex flex-col justify-between group">
                            
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F4F8FC] text-[#064A78] group-hover:bg-[#064A78] group-hover:text-white transition flex items-center justify-center">
                                        <i data-lucide="{{ $calc['icon'] }}" class="w-6 h-6"></i>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-[#064A78] font-black text-[10px] uppercase border border-blue-100">
                                        {{ $calc['category'] === 'Credit Card & Interest' ? 'Interest Calculators' : $calc['category'] }}
                                    </span>
                                </div>

                                <h3 class="text-base font-black text-[#032F4F] group-hover:text-[#F15A24] transition">{{ $calc['name'] }}</h3>
                                <p class="text-xs text-slate-500 font-medium leading-relaxed">{{ $calc['desc'] }}</p>
                            </div>

                            <div class="pt-5 mt-4 border-t border-slate-100">
                                <a href="{{ route('public.calculators', $calc['slug']) }}" class="w-full py-2.5 rounded-xl bg-[#F4F8FC] text-[#064A78] font-black text-xs text-center hover:bg-[#064A78] hover:text-white transition flex items-center justify-center gap-1.5">
                                    Calculate Now <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>

        @else

            <!-- ================================================== -->
            <!-- 4. INDIVIDUAL CALCULATOR INTERFACE & RESULTS DASH  -->
            <!-- ================================================== -->
            <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-10">
                
                <!-- LHS: INPUT CONTROLS -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                        <h3 class="text-lg font-black text-[#032F4F] flex items-center gap-2">
                            <i data-lucide="sliders" class="w-5 h-5 text-[#F15A24]"></i> Adjust Input Parameters
                        </h3>
                        <button @click="resetDefaults()" class="text-xs font-extrabold text-slate-500 hover:text-[#F15A24] transition flex items-center gap-1">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Reset
                        </button>
                    </div>

                    <!-- Dynamic Controls Depending on Calculator Type -->
                    @if(in_array($meta['slug'], ['personal-loan-emi', 'home-loan-emi', 'business-loan-emi', 'commercial-loan-emi', 'car-loan-emi', 'used-car-loan-emi', 'education-loan-emi', 'gold-loan-emi', 'lap-emi', 'two-wheeler-emi']))
                        
                        <!-- Loan Amount -->
                        <div>
                            <div class="flex justify-between items-center text-xs sm:text-sm font-bold mb-2">
                                <span class="text-slate-700">Required Loan Amount</span>
                                <div class="flex items-center gap-1 bg-[#F4F8FC] px-3 py-1 rounded-lg border border-slate-200">
                                    <span class="text-xs text-slate-400">₹</span>
                                    <input type="number" x-model="principal" class="w-32 text-right font-black text-[#064A78] text-base focus:outline-none bg-transparent">
                                </div>
                            </div>
                            <input type="range" min="10000" max="50000000" step="50000" x-model="principal" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#064A78]">
                            <div class="flex justify-between text-[11px] text-slate-400 mt-1 font-semibold">
                                <span>₹10,000</span>
                                <span>₹5 Crores</span>
                            </div>
                        </div>

                        <!-- Interest Rate -->
                        <div>
                            <div class="flex justify-between items-center text-xs sm:text-sm font-bold mb-2">
                                <span class="text-slate-700">Annual Interest Rate (% p.a.)</span>
                                <div class="flex items-center gap-1 bg-[#F4F8FC] px-3 py-1 rounded-lg border border-slate-200">
                                    <input type="number" step="0.25" x-model="annualRate" class="w-16 text-right font-black text-[#064A78] text-base focus:outline-none bg-transparent">
                                    <span class="text-xs text-slate-400">%</span>
                                </div>
                            </div>
                            <input type="range" min="6.0" max="24.0" step="0.25" x-model="annualRate" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#064A78]">
                            <div class="flex justify-between text-[11px] text-slate-400 mt-1 font-semibold">
                                <span>6.0%</span>
                                <span>24.0%</span>
                            </div>
                        </div>

                        <!-- Loan Tenure -->
                        <div>
                            <div class="flex justify-between items-center text-xs sm:text-sm font-bold mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-700">Loan Tenure</span>
                                    <div class="inline-flex rounded-lg bg-slate-100 p-0.5 text-[10px] font-bold">
                                        <button @click="tenureUnit = 'years'" :class="{ 'bg-white text-[#064A78] shadow-2xs': tenureUnit === 'years' }" class="px-2 py-0.5 rounded-md">Years</button>
                                        <button @click="tenureUnit = 'months'" :class="{ 'bg-white text-[#064A78] shadow-2xs': tenureUnit === 'months' }" class="px-2 py-0.5 rounded-md">Months</button>
                                    </div>
                                </div>
                                <span class="text-[#064A78] font-black text-sm" x-text="tenureUnit === 'years' ? tenureYears + ' Years (' + (tenureYears*12) + ' Mo)' : tenureMonths + ' Months'"></span>
                            </div>

                            <template x-if="tenureUnit === 'years'">
                                <input type="range" min="1" max="30" step="1" x-model="tenureYears" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#064A78]">
                            </template>
                            <template x-if="tenureUnit === 'months'">
                                <input type="range" min="6" max="360" step="6" x-model="tenureMonths" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#064A78]">
                            </template>
                        </div>

                    @elseif($meta['slug'] === 'loan-eligibility')

                        <div>
                            <div class="flex justify-between items-center text-xs sm:text-sm font-bold mb-2">
                                <span class="text-slate-700">Net Monthly Salary / Income</span>
                                <span class="text-[#F15A24] font-black text-base" x-text="formatRs(monthlyIncome)"></span>
                            </div>
                            <input type="range" min="15000" max="500000" step="5000" x-model="monthlyIncome" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#F15A24]">
                        </div>

                        <div>
                            <div class="flex justify-between items-center text-xs sm:text-sm font-bold mb-2">
                                <span class="text-slate-700">Existing Monthly EMIs</span>
                                <span class="text-[#064A78] font-black text-base" x-text="formatRs(existingEmi)"></span>
                            </div>
                            <input type="range" min="0" max="150000" step="2500" x-model="existingEmi" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#064A78]">
                        </div>

                        <div>
                            <div class="flex justify-between items-center text-xs sm:text-sm font-bold mb-2">
                                <span class="text-slate-700">Expected Interest Rate (% p.a.)</span>
                                <span class="text-slate-900 font-extrabold"><span x-text="annualRate"></span>%</span>
                            </div>
                            <input type="range" min="7.5" max="18.0" step="0.25" x-model="annualRate" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#064A78]">
                        </div>

                    @elseif($meta['slug'] === 'debt-to-income')

                        <div>
                            <div class="flex justify-between items-center text-xs sm:text-sm font-bold mb-2">
                                <span class="text-slate-700">Gross Monthly Income</span>
                                <span class="text-[#064A78] font-black text-base" x-text="formatRs(monthlyIncome)"></span>
                            </div>
                            <input type="range" min="20000" max="300000" step="5000" x-model="monthlyIncome" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#064A78]">
                        </div>

                        <div>
                            <div class="flex justify-between items-center text-xs sm:text-sm font-bold mb-2">
                                <span class="text-slate-700">Total Monthly Debt Outgo</span>
                                <span class="text-[#F15A24] font-black text-base" x-text="formatRs(existingEmi)"></span>
                            </div>
                            <input type="range" min="0" max="200000" step="2500" x-model="existingEmi" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#F15A24]">
                        </div>

                    @elseif($meta['slug'] === 'loan-prepayment')

                        <div>
                            <div class="flex justify-between text-xs sm:text-sm font-bold mb-2">
                                <span class="text-slate-700">Outstanding Principal</span>
                                <span class="text-[#064A78] font-black text-base" x-text="formatRs(outstandingPrincipal)"></span>
                            </div>
                            <input type="range" min="100000" max="10000000" step="50000" x-model="outstandingPrincipal" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#064A78]">
                        </div>

                        <div>
                            <div class="flex justify-between text-xs sm:text-sm font-bold mb-2">
                                <span class="text-slate-700">Lump Sum Prepayment Amount</span>
                                <span class="text-emerald-600 font-black text-base" x-text="formatRs(prepayLumpSum)"></span>
                            </div>
                            <input type="range" min="10000" max="2000000" step="25000" x-model="prepayLumpSum" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-emerald-600">
                        </div>

                    @else

                        <!-- Compound Interest / Generic -->
                        <div>
                            <div class="flex justify-between text-xs sm:text-sm font-bold mb-2">
                                <span class="text-slate-700">Initial Principal Investment</span>
                                <span class="text-[#064A78] font-black text-base" x-text="formatRs(investmentPrincipal)"></span>
                            </div>
                            <input type="range" min="10000" max="5000000" step="25000" x-model="investmentPrincipal" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#064A78]">
                        </div>

                        <div>
                            <div class="flex justify-between text-xs sm:text-sm font-bold mb-2">
                                <span class="text-slate-700">Annual Return Rate (% p.a.)</span>
                                <span class="text-slate-900 font-extrabold"><span x-text="annualRate"></span>%</span>
                            </div>
                            <input type="range" min="4.0" max="18.0" step="0.5" x-model="annualRate" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#064A78]">
                        </div>

                    @endif

                </div>

                <!-- RHS: RESULTS DASHBOARD & DYNAMIC CHART -->
                <div class="lg:col-span-5 bg-[#F4F8FC] rounded-3xl p-6 sm:p-8 border border-blue-100 space-y-6">
                    
                    @if(in_array($meta['slug'], ['personal-loan-emi', 'home-loan-emi', 'business-loan-emi', 'commercial-loan-emi', 'car-loan-emi', 'used-car-loan-emi', 'education-loan-emi', 'gold-loan-emi', 'lap-emi', 'two-wheeler-emi']))
                        
                        <!-- EMI Highlight Card -->
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 text-center space-y-1 shadow-2xs">
                            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">ESTIMATED MONTHLY EMI</span>
                            <div class="text-3xl sm:text-4xl font-black text-[#F15A24]" x-text="formatRs(emi)"></div>
                        </div>

                        <!-- Principal vs Interest Breakdown -->
                        <div class="space-y-3 text-xs font-bold">
                            <div class="flex justify-between items-center p-3 rounded-xl bg-white border border-slate-100">
                                <span class="text-slate-500 flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-[#064A78]"></span> Principal Loan Amount</span>
                                <span class="font-black text-[#032F4F]" x-text="formatRs(principal)"></span>
                            </div>

                            <div class="flex justify-between items-center p-3 rounded-xl bg-white border border-slate-100">
                                <span class="text-slate-500 flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-[#F15A24]"></span> Total Interest Payable</span>
                                <span class="font-black text-[#F15A24]" x-text="formatRs(totalInterest)"></span>
                            </div>

                            <div class="flex justify-between items-center p-3 rounded-xl bg-white border border-slate-100 text-slate-800">
                                <span>Total Amount Payable</span>
                                <span class="font-black text-sm text-[#032F4F]" x-text="formatRs(totalPayment)"></span>
                            </div>
                        </div>

                        <!-- Dynamic Visual Ratio Progress Bar -->
                        <div class="space-y-1.5">
                            <div class="flex justify-between text-[11px] font-extrabold">
                                <span class="text-[#064A78]">Principal: <span x-text="principalRatio"></span>%</span>
                                <span class="text-[#F15A24]">Interest: <span x-text="interestRatio"></span>%</span>
                            </div>
                            <div class="w-full h-3 rounded-full bg-slate-200 overflow-hidden flex">
                                <div class="bg-[#064A78] h-full transition-all duration-300" :style="'width:' + principalRatio + '%'"></div>
                                <div class="bg-[#F15A24] h-full transition-all duration-300" :style="'width:' + interestRatio + '%'"></div>
                            </div>
                        </div>

                    @elseif($meta['slug'] === 'loan-eligibility')

                        <div class="bg-white p-5 rounded-2xl border border-slate-200 text-center space-y-1 shadow-2xs">
                            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">MAX ELIGIBLE LOAN AMOUNT</span>
                            <div class="text-3xl sm:text-4xl font-black text-emerald-600" x-text="formatRs(maxEligibleLoan)"></div>
                        </div>

                        <div class="space-y-3 text-xs font-bold">
                            <div class="flex justify-between items-center p-3 rounded-xl bg-white border border-slate-100">
                                <span class="text-slate-500">Max Allowed EMI (50% FOIR)</span>
                                <span class="font-black text-[#F15A24]" x-text="formatRs(maxEligibleEmi)"></span>
                            </div>
                            <div class="flex justify-between items-center p-3 rounded-xl bg-white border border-slate-100">
                                <span class="text-slate-500">Gross Monthly Salary</span>
                                <span class="font-black text-[#032F4F]" x-text="formatRs(monthlyIncome)"></span>
                            </div>
                        </div>

                    @elseif($meta['slug'] === 'debt-to-income')

                        <div class="bg-white p-5 rounded-2xl border border-slate-200 text-center space-y-1 shadow-2xs">
                            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">DEBT-TO-INCOME (DTI) RATIO</span>
                            <div class="text-3xl sm:text-4xl font-black text-[#064A78]"><span x-text="dtiRatio"></span>%</div>
                        </div>

                        <div class="p-3.5 rounded-xl text-xs font-semibold" :class="dtiRatio <= 36 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200'">
                            <span x-text="dtiRatio <= 36 ? 'Healthy DTI Ratio! You have strong borrowing capacity.' : 'High DTI Ratio (>36%). Consider clearing existing debts.'"></span>
                        </div>

                    @elseif($meta['slug'] === 'loan-prepayment')

                        <div class="bg-white p-5 rounded-2xl border border-slate-200 text-center space-y-1 shadow-2xs">
                            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">ESTIMATED INTEREST SAVINGS</span>
                            <div class="text-3xl sm:text-4xl font-black text-emerald-600" x-text="formatRs(prepayInterestSavings)"></div>
                        </div>

                    @else

                        <div class="bg-white p-5 rounded-2xl border border-slate-200 text-center space-y-1 shadow-2xs">
                            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">COMPOUND INTEREST RETURN</span>
                            <div class="text-3xl sm:text-4xl font-black text-emerald-600" x-text="formatRs(compoundInterestVal)"></div>
                        </div>

                    @endif

                    <a href="{{ route('register') }}" class="w-full py-3 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs text-center shadow-md transition block">
                        Apply Online Now
                    </a>
                </div>

            </div>

        @endif

    </div>
</section>

<!-- ================================================== -->
<!-- 3. EXPLANATION & FORMULA SECTION -->
<!-- ================================================== -->
@if(!$isHub)
<section class="py-14 bg-white border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <div class="lg:col-span-7 bg-[#F4F8FC] p-7 sm:p-9 rounded-3xl border border-blue-100 space-y-4">
                <div class="border-b border-blue-200/60 pb-3">
                    <span class="text-[10px] font-black uppercase text-[#F15A24] tracking-wider block mb-1">FORMULA BREAKDOWN</span>
                    <h2 class="text-2xl font-black text-[#032F4F]">{{ $meta['formula_title'] }}</h2>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-blue-100 text-center">
                    <span class="text-lg font-black text-[#064A78] font-mono block">{{ $meta['formula_tex'] }}</span>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed font-medium">
                    {{ $meta['formula_desc'] }}
                </p>
            </div>

            <div class="lg:col-span-5 bg-white p-7 rounded-3xl border border-slate-200 shadow-2xs space-y-3">
                <h3 class="text-base font-black text-[#032F4F] border-b border-slate-100 pb-3">
                    Worked Illustrative Example
                </h3>
                <div class="space-y-2 text-xs font-semibold text-slate-700">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Loan Principal:</span>
                        <span class="font-black text-[#032F4F]">{{ $meta['worked_example']['P'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Interest Rate:</span>
                        <span class="font-black text-[#032F4F]">{{ $meta['worked_example']['rate'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Tenure:</span>
                        <span class="font-black text-[#032F4F]">{{ $meta['worked_example']['tenure'] }}</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-slate-100 text-emerald-600">
                        <span>Calculated EMI:</span>
                        <span class="font-black">{{ $meta['worked_example']['emi'] }}</span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
@endif

<!-- ================================================== -->
<!-- 4. HELPFUL INFORMATIONAL SECTIONS (FOR HUB & INNER)-->
<!-- ================================================== -->
<section class="py-14 bg-white border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block">SMART FINANCIAL PLANNING</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">How Financial Calculators Help You</h2>
            <p class="text-slate-600 text-xs sm:text-sm font-medium">Using calculators before borrowing ensures responsible debt management and prevents over-leveraging.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-[#F4F8FC] p-6 rounded-3xl border border-blue-100 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#064A78] text-white flex items-center justify-center">
                    <i data-lucide="calculator" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-base text-[#032F4F]">Budget Accuracy</h4>
                <p class="text-xs text-slate-600 leading-relaxed font-medium">Know your exact monthly EMI commitments upfront to structure your monthly household budget effortlessly.</p>
            </div>

            <div class="bg-[#F4F8FC] p-6 rounded-3xl border border-blue-100 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#F15A24] text-white flex items-center justify-center">
                    <i data-lucide="scale" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-base text-[#032F4F]">Compare Tenures</h4>
                <p class="text-xs text-slate-600 leading-relaxed font-medium">Evaluate the trade-off between lower monthly EMIs vs total interest paid over 3, 5, or 20-year tenures.</p>
            </div>

            <div class="bg-[#F4F8FC] p-6 rounded-3xl border border-blue-100 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center">
                    <i data-lucide="piggy-bank" class="w-5 h-5"></i>
                </div>
                <h4 class="font-black text-base text-[#032F4F]">Prepayment Savings</h4>
                <p class="text-xs text-slate-600 leading-relaxed font-medium">Discover how small annual prepayments can shave off years from your loan tenure and save lakhs in interest.</p>
            </div>
        </div>

    </div>
</section>

<!-- ================================================== -->
<!-- 5. RELATED CALCULATORS GRID -->
<!-- ================================================== -->
@if(!$isHub)
<section class="py-14 bg-[#F4F7FB] border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block mb-1">COMPLEMENTARY TOOLS</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Related Financial Calculators</h2>
            </div>
            <a href="{{ route('public.calculators') }}" class="text-[#064A78] text-xs font-black hover:text-[#F15A24] transition flex items-center gap-1">
                View All Calculators <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @foreach($meta['related_slugs'] as $relSlug)
                @php
                    $relData = \App\Helpers\CalculatorHelper::getCalculatorMeta($relSlug);
                @endphp
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-2xs hover:shadow-md hover:border-[#064A78] transition space-y-3 flex flex-col justify-between">
                    <div class="space-y-2">
                        <span class="px-2.5 py-1 rounded-full bg-[#F4F8FC] text-[#064A78] font-black text-[10px] uppercase border border-blue-100 block w-max">
                            {{ $relData['category'] }}
                        </span>
                        <h4 class="font-black text-sm text-[#032F4F]">{{ $relData['name'] }}</h4>
                        <p class="text-xs text-slate-500 font-medium leading-relaxed line-clamp-2">
                            {{ $relData['desc'] }}
                        </p>
                    </div>
                    <a href="{{ route('public.calculators', $relSlug) }}" class="text-xs font-black text-[#064A78] hover:text-[#F15A24] transition flex items-center gap-1 pt-2 border-t border-slate-100">
                        Calculate Now <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ================================================== -->
<!-- 6. FREQUENTLY ASKED QUESTIONS -->
<!-- ================================================== -->
<section class="py-14 bg-white border-b border-slate-200/60" x-data="{ activeFaq: 1 }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center space-y-2">
            <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block">FREQUENTLY ASKED QUESTIONS</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Questions About {{ $meta['name'] }}</h2>
            <p class="text-slate-600 text-xs sm:text-sm font-medium">Clear answers regarding formulas, EMI calculations, and lender disclosures.</p>
        </div>

        <div class="space-y-4">
            @foreach($meta['faqs'] as $index => $faq)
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
<!-- 7. FINAL LIGHT-BLUE PRE-FOOTER CTA -->
<!-- ================================================== -->
<section class="py-12 bg-[#F4F7FB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-[#EAF3FB] via-[#F0F5FA] to-[#EAF3FB] rounded-3xl p-8 sm:p-12 border border-blue-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="space-y-3">
                <span class="px-3 py-1 rounded-full bg-[#F15A24] text-white font-black text-[10px] uppercase tracking-wider inline-block">FINDEAL FINANCIAL TOOLS</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F] leading-tight">
                    Ready to Apply After Estimating Your EMI?
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 font-medium max-w-xl">
                    Get pre-approved loan options, instant eligibility assessment, and dedicated guidance from FINDEAL advisors.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('register') }}" class="px-7 py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs sm:text-sm shadow-md transition">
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
