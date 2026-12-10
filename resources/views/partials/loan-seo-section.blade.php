@php
    $slug = $slug ?? ($category->slug ?? ($product->slug ?? 'personal-loan'));
    $name = $name ?? ($category->name ?? ($product->name ?? 'Salaried Personal Loan'));
    $seo = \App\Helpers\LoanSeoHelper::getLoanSeoData($slug, $name);
@endphp

<!-- ================================================== -->
<!-- PREMIUM SEO CONTENT SECTION (REPLACES PRODUCT LISTING) -->
<!-- ================================================== -->
<section class="py-14 bg-gradient-to-b from-white via-[#F4F8FC] to-white border-y border-slate-200/60" id="loan-seo-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        <!-- A. SECTION HEADER -->
        <div class="max-w-3xl space-y-2">
            <div class="flex items-center gap-2">
                <span class="w-6 h-[3px] bg-[#F15A24] rounded-full"></span>
                <span class="text-[#F15A24] text-xs font-black uppercase tracking-widest">{{ $seo['category_label'] }}</span>
            </div>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#032F4F] tracking-tight leading-tight">
                {{ $seo['heading_prefix'] }}<span class="text-[#F15A24]">{{ $seo['heading_highlight'] }}</span>{{ $seo['heading_suffix'] }}
            </h2>
            <p class="text-slate-600 text-xs sm:text-sm font-medium leading-relaxed">
                {{ $seo['category_description'] }}
            </p>
        </div>

        <!-- MAIN 3-COLUMN COMPOSITION GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- B. LEFT COLUMN — LOAN INFORMATION CARD (3 COLS) -->
            <div class="lg:col-span-3 bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-5 sticky top-24">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <span class="px-3 py-1 rounded-full bg-[#F4F8FC] text-[#064A78] font-black text-[10px] uppercase border border-blue-100">
                        {{ $name }}
                    </span>
                    <i data-lucide="shield-check" class="w-4 h-4 text-[#F15A24]"></i>
                </div>

                <div class="space-y-1">
                    <h3 class="text-base font-black text-[#032F4F]">{{ $name }} Overview</h3>
                    <p class="text-xs text-slate-500 font-medium leading-relaxed">
                        Fast digital verification with transparent loan terms across top Indian banks.
                    </p>
                </div>

                <!-- Highlights List -->
                <div class="space-y-2.5 pt-1">
                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">KEY HIGHLIGHTS</span>
                    @foreach($seo['highlights'] as $highlight)
                        <div class="flex items-start gap-2.5 text-xs text-slate-700 font-medium leading-tight">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>{{ $highlight }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Stats Summary Block -->
                <div class="p-3.5 rounded-2xl bg-[#F4F7FB] border border-slate-100 space-y-2 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black uppercase text-slate-400">Max Amount:</span>
                        <span class="font-black text-[#032F4F]">{{ $seo['snapshot_stats']['max_amount'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black uppercase text-slate-400">Rates From:</span>
                        <span class="font-black text-emerald-600">{{ $seo['snapshot_stats']['interest_range'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black uppercase text-slate-400">Tenure:</span>
                        <span class="font-black text-slate-700">{{ $seo['snapshot_stats']['tenure_range'] }}</span>
                    </div>
                </div>

                <a href="#eligibility-form" class="w-full py-3 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs text-center shadow-sm transition flex items-center justify-center gap-2">
                    Check Eligibility <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <!-- C. CENTRE COLUMN — RICH SEO CONTENT GUIDE (6 COLS) -->
            <div class="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
                
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-xl sm:text-2xl font-black text-[#032F4F] leading-tight mb-2">
                        {{ $seo['h2_title'] }}
                    </h2>
                    <div class="flex items-center gap-4 text-[11px] text-slate-500 font-semibold">
                        <span class="flex items-center gap-1"><i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i> 4 Min Read</span>
                        <span class="flex items-center gap-1"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Verified Guide</span>
                        <span class="flex items-center gap-1"><i data-lucide="award" class="w-3.5 h-3.5 text-[#F15A24]"></i> FINDEAL Certified</span>
                    </div>
                </div>

                <!-- Intro Paragraphs -->
                <div class="space-y-3.5 text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                    @foreach($seo['intro_paragraphs'] as $para)
                        <p>{{ $para }}</p>
                    @endforeach
                </div>

                <!-- Who Should Apply Section -->
                <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-blue-100 space-y-2">
                    <h3 class="text-sm font-black text-[#032F4F] flex items-center gap-2">
                        <i data-lucide="users" class="w-4 h-4 text-[#064A78]"></i>
                        {{ $seo['who_should_apply']['title'] }}
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed font-medium">
                        {{ $seo['who_should_apply']['content'] }}
                    </p>
                </div>

                <!-- Key Purposes List -->
                <div class="space-y-3">
                    <h3 class="text-sm font-black text-[#032F4F] flex items-center gap-2">
                        <i data-lucide="target" class="w-4 h-4 text-[#F15A24]"></i>
                        {{ $seo['key_purposes']['title'] }}
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($seo['key_purposes']['items'] as $item)
                            <div class="flex items-start gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-700 font-medium">
                                <i data-lucide="check" class="w-3.5 h-3.5 text-[#F15A24] shrink-0 mt-0.5"></i>
                                <span>{{ $item }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Repayment Guidance -->
                <div class="p-5 rounded-2xl bg-amber-50/60 border border-amber-200/80 space-y-2">
                    <h3 class="text-sm font-black text-amber-900 flex items-center gap-2">
                        <i data-lucide="help-circle" class="w-4 h-4 text-amber-700"></i>
                        {{ $seo['repayment_guidance']['title'] }}
                    </h3>
                    <p class="text-xs text-amber-950 leading-relaxed font-medium">
                        {{ $seo['repayment_guidance']['content'] }}
                    </p>
                </div>

            </div>

            <!-- D. RIGHT COLUMN — RELEVANT VISUAL & KEY SNAPSHOT (3 COLS) -->
            <div class="lg:col-span-3 space-y-6">

                <!-- Relevant Financial Visual Card -->
                <div class="bg-gradient-to-br from-[#032F4F] to-[#064A78] text-white rounded-3xl p-6 shadow-md border border-white/10 space-y-4 relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-orange-500/20 rounded-full blur-xl pointer-events-none"></div>

                    <div class="w-12 h-12 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-[#F15A24]">
                        <i data-lucide="award" class="w-6 h-6"></i>
                    </div>

                    <div class="space-y-1">
                        <span class="text-[10px] font-black text-orange-400 uppercase tracking-widest block">TRUSTED ADVISOR</span>
                        <h4 class="text-base font-black leading-snug">Why Borrow via FINDEAL?</h4>
                    </div>

                    <ul class="space-y-2 text-xs text-slate-200 font-medium">
                        <li class="flex items-center gap-2">
                            <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-400 shrink-0"></i>
                            <span>30+ Top Partner Banks</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-400 shrink-0"></i>
                            <span>Zero Hidden Processing Fees</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-400 shrink-0"></i>
                            <span>Dedicated Loan Assistant</span>
                        </li>
                    </ul>

                    <div class="pt-2 border-t border-white/10">
                        <a href="{{ route('public.calculators') }}" class="text-xs font-black text-amber-300 hover:text-white transition flex items-center gap-1">
                            Calculate EMI Now <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

                <!-- Key Snapshot Card -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                    <h4 class="text-xs font-black text-[#032F4F] uppercase tracking-wider border-b border-slate-100 pb-2">
                        {{ $name }} Snapshot
                    </h4>

                    <div class="space-y-3 text-xs">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <span class="text-slate-500 font-medium flex items-center gap-1.5">
                                <i data-lucide="dollar-sign" class="w-3.5 h-3.5 text-[#064A78]"></i> Max Limit
                            </span>
                            <span class="font-black text-[#032F4F]">{{ $seo['snapshot_stats']['max_amount'] }}</span>
                        </div>

                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <span class="text-slate-500 font-medium flex items-center gap-1.5">
                                <i data-lucide="percent" class="w-3.5 h-3.5 text-[#F15A24]"></i> Interest Rate
                            </span>
                            <span class="font-black text-emerald-600">{{ $seo['snapshot_stats']['interest_range'] }}</span>
                        </div>

                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <span class="text-slate-500 font-medium flex items-center gap-1.5">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 text-[#064A78]"></i> Tenure Range
                            </span>
                            <span class="font-black text-slate-700">{{ $seo['snapshot_stats']['tenure_range'] }}</span>
                        </div>

                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <span class="text-slate-500 font-medium flex items-center gap-1.5">
                                <i data-lucide="activity" class="w-3.5 h-3.5 text-purple-600"></i> Credit Score
                            </span>
                            <span class="font-black text-slate-700">{{ $seo['snapshot_stats']['cibil_score'] }}</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 font-medium flex items-center gap-1.5">
                                <i data-lucide="zap" class="w-3.5 h-3.5 text-amber-500"></i> Disbursal
                            </span>
                            <span class="font-black text-amber-600">{{ $seo['snapshot_stats']['disbursal_time'] }}</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- E. BOTTOM FEATURE STRIP (COMMON USES / PURPOSES PANEL) -->
        <div class="bg-[#F0F6FE] border border-blue-100/90 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-blue-200/60 pb-4">
                <div>
                    <span class="text-[10px] font-black uppercase text-[#F15A24] tracking-widest block mb-1">PRACTICAL APPLICATIONS</span>
                    <h3 class="text-xl sm:text-2xl font-black text-[#032F4F]">
                        {{ $seo['bottom_features_title'] }}
                    </h3>
                </div>
                <span class="px-3 py-1 rounded-full bg-white text-[#064A78] text-xs font-black border border-blue-200 shadow-2xs self-start sm:self-auto">
                    Verified Category Guidance
                </span>
            </div>

            <!-- 6 Mini Feature Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($seo['bottom_features'] as $feat)
                    <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-2xs hover:shadow-sm hover:border-[#064A78]/30 transition space-y-2">
                        <div class="w-9 h-9 rounded-xl bg-[#F4F8FC] text-[#064A78] flex items-center justify-center">
                            <i data-lucide="{{ $feat['icon'] }}" class="w-4 h-4"></i>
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
