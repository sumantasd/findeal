@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'FINDEAL - Find the Right Financial Solution | Compare Loans Across Top Lenders')
@section('meta_description', $cmsPage?->meta_description ?: 'FINDEAL is your trusted financial services marketplace. Compare personal loans, home loans, business loans, and property loans from top financial institutions.')
@if(!empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')

<!-- ================================================== -->
<!-- 1. HERO SECTION (PIXEL-ACCURATE CORPORATE LANDING) -->
<!-- ================================================== -->
<section class="relative bg-gradient-to-br from-[#F4F8FD] via-[#F9FBFF] to-[#EDF3FA] text-slate-800 pt-8 sm:pt-10 lg:pt-12 pb-28 sm:pb-32 lg:pb-36 overflow-hidden">

    <!-- Subtle Soft Blue Diagonal Swoop Background (Desktop) -->
    <div class="hidden lg:block absolute inset-0 pointer-events-none z-0 overflow-hidden">
        <svg viewBox="0 0 1440 540" fill="none" preserveAspectRatio="none" class="w-full h-full">
            <defs>
                <linearGradient id="heroBgSwoop" x1="280" y1="0" x2="1050" y2="540" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#DCEBFA" stop-opacity="0.55"/>
                    <stop offset="55%" stop-color="#E7F1FC" stop-opacity="0.35"/>
                    <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <path d="M460 0H980C830 170 720 340 620 540H140C310 350 400 175 460 0Z" fill="url(#heroBgSwoop)"/>
        </svg>
    </div>

    <!-- Right-Side Blended Corporate Photo (Desktop Full-Height Flush Right) -->
    <div class="hidden lg:block absolute right-0 top-0 bottom-0 w-[47%] xl:w-[48%] pointer-events-none z-10 overflow-hidden">
        <img
            src="{{ \App\Services\Media\PublicMediaService::resolve($sections['hero_image'] ?? null, 'images/findeal_hero_people.jpg') }}"
            alt="FINDEAL Financial Corporate Team"
            class="w-full h-full object-cover object-[50%_15%]"
            style="-webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.65) 14%, black 28%); mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.65) 14%, black 28%);"
        >
        <!-- Subtle top-left feather blend -->
        <div class="absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-[#F4F8FD]/70 to-transparent"></div>
    </div>

    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-10 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">

            <!-- Left Column (~60% on desktop) -->
            <div class="lg:col-span-7 xl:col-span-7 space-y-5 sm:space-y-6">

                <!-- Eyebrow with Orange Accent Line -->
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-[3px] bg-[#FF6500] rounded-full"></span>
                    <span class="text-[#06345B] text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.14em]">
                        {{ $sections['hero_eyebrow'] ?? 'YOUR TRUSTED FINANCIAL PARTNER' }}
                    </span>
                </div>

                <!-- Main Headline + Curved Orange SVG Underline -->
                <div>
                    <h1 class="text-3xl sm:text-5xl lg:text-[54px] xl:text-[58px] font-black text-[#06345B] tracking-tight leading-[1.08]">
                        <span class="block">{{ $sections['main_heading_l1'] ?? 'Find the Right' }}</span>
                        <span class="block text-[#FF6500] mt-0.5">{{ $sections['main_heading_l2'] ?? 'Financial Solution' }}</span>
                    </h1>
                    <svg viewBox="0 0 520 14" fill="none" class="w-64 sm:w-80 lg:w-[465px] xl:w-[505px] h-3 mt-1" aria-hidden="true">
                        <path d="M2 10.5C140 2.5 345 2 518 7.5" stroke="#FF6500" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                </div>

                <!-- Supporting Paragraph -->
                <p class="text-[#253B55] text-sm sm:text-base lg:text-[17px] leading-relaxed max-w-xl font-medium">
                    {{ $sections['subtitle'] ?? 'Compare and apply for salaried personal, home, business and property loans from multiple trusted lenders — all in one place.' }}
                </p>

                <!-- 4 Horizontal Feature Cards (Single Row on Desktop, 2x2 on Mobile) -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 pt-1">

                    <div class="bg-white/95 rounded-2xl px-2.5 py-3 shadow-[0_6px_24px_rgba(6,52,91,0.06)] border border-slate-100/90 flex items-center gap-2">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#FFF3EB] text-[#FF6500] flex items-center justify-center shrink-0">
                            <i data-lucide="building-2" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-[11px] sm:text-[11.5px] font-extrabold text-[#06345B] leading-tight whitespace-nowrap">{{ $sections['hero_card1_title'] ?? 'Multiple Lenders' }}</h4>
                            <p class="text-[9.5px] sm:text-[10px] text-[#475E75] font-medium leading-tight mt-0.5 whitespace-nowrap">{{ $sections['hero_card1_sub'] ?? 'Best offers for you' }}</p>
                        </div>
                    </div>

                    <div class="bg-white/95 rounded-2xl px-2.5 py-3 shadow-[0_6px_24px_rgba(6,52,91,0.06)] border border-slate-100/90 flex items-center gap-2">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#FFF3EB] text-[#FF6500] flex items-center justify-center shrink-0">
                            <i data-lucide="zap" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-[11px] sm:text-[11.5px] font-extrabold text-[#06345B] leading-tight whitespace-nowrap">{{ $sections['hero_card2_title'] ?? 'Simple Process' }}</h4>
                            <p class="text-[9.5px] sm:text-[10px] text-[#475E75] font-medium leading-tight mt-0.5 whitespace-nowrap">{{ $sections['hero_card2_sub'] ?? 'Quick & hassle-free' }}</p>
                        </div>
                    </div>

                    <div class="bg-white/95 rounded-2xl px-2.5 py-3 shadow-[0_6px_24px_rgba(6,52,91,0.06)] border border-slate-100/90 flex items-center gap-2">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#FFF3EB] text-[#FF6500] flex items-center justify-center shrink-0">
                            <i data-lucide="headphones" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-[11px] sm:text-[11.5px] font-extrabold text-[#06345B] leading-tight whitespace-nowrap">{{ $sections['hero_card3_title'] ?? 'Expert Support' }}</h4>
                            <p class="text-[9.5px] sm:text-[10px] text-[#475E75] font-medium leading-tight mt-0.5 whitespace-nowrap">{{ $sections['hero_card3_sub'] ?? 'Dedicated assistance' }}</p>
                        </div>
                    </div>

                    <div class="bg-white/95 rounded-2xl px-2.5 py-3 shadow-[0_6px_24px_rgba(6,52,91,0.06)] border border-slate-100/90 flex items-center gap-2">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#FFF3EB] text-[#FF6500] flex items-center justify-center shrink-0">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-[11px] sm:text-[11.5px] font-extrabold text-[#06345B] leading-tight whitespace-nowrap">{{ $sections['hero_card4_title'] ?? 'Safe & Secure' }}</h4>
                            <p class="text-[9.5px] sm:text-[10px] text-[#475E75] font-medium leading-tight mt-0.5 whitespace-nowrap">{{ $sections['hero_card4_sub'] ?? 'Your data is protected' }}</p>
                        </div>
                    </div>

                </div>

                <!-- Primary & Secondary CTA Buttons -->
                <div class="grid grid-cols-2 sm:inline-flex sm:flex-wrap sm:items-center gap-2.5 sm:gap-4 pt-2">
                    <a href="{{ route('register.customer') }}" class="inline-flex items-center justify-center gap-1.5 sm:gap-2.5 px-2.5 sm:px-7 py-3.5 rounded-xl bg-gradient-to-r from-[#FF6500] to-[#F15A24] text-white font-bold text-[11.5px] min-[385px]:text-[12.5px] sm:text-[15px] whitespace-nowrap shadow-[0_10px_24px_rgba(255,101,0,0.32)] hover:shadow-[0_12px_28px_rgba(255,101,0,0.44)] hover:-translate-y-0.5 transition-all min-h-[46px]">
                        <span>Apply for a Loan</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0"></i>
                    </a>
                    <a href="{{ route('register.partner') }}" class="inline-flex items-center justify-center gap-1 sm:gap-2.5 px-2 sm:px-7 py-3.5 rounded-xl bg-gradient-to-r from-[#06345B] to-[#032F4F] text-white font-bold text-[11.5px] min-[385px]:text-[12.5px] sm:text-[15.5px] whitespace-nowrap border border-[#FF6500]/65 shadow-[0_10px_24px_rgba(3,47,79,0.28)] hover:shadow-[0_12px_28px_rgba(3,47,79,0.4)] hover:border-[#FF6500] hover:-translate-y-0.5 transition-all min-h-[46px]">
                        <i data-lucide="handshake" class="w-3.5 h-3.5 sm:w-[18px] sm:h-[18px] text-[#FF8533] shrink-0"></i>
                        <span>Join as a Partner</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white/90 shrink-0"></i>
                    </a>
                </div>

            </div>

            <!-- Mobile & Tablet Corporate Image + Floating Trust Badge -->
            <div class="lg:hidden relative mt-2">
                <div class="relative rounded-2xl overflow-hidden shadow-lg">
                    <img
                        src="{{ \App\Services\Media\PublicMediaService::resolve($sections['hero_image'] ?? null, 'images/findeal_hero_people.jpg') }}"
                        alt="FINDEAL Financial Corporate Team"
                        class="w-full h-[270px] sm:h-[360px] object-cover object-top"
                    >
                    <!-- Floating Trust Badge (Mobile/Tablet) -->
                    <div class="absolute bottom-3 right-3 bg-[#06345B]/85 backdrop-blur-md border border-white/25 rounded-2xl px-3.5 py-2.5 shadow-xl flex items-center gap-2.5 text-white">
                        <i data-lucide="users" class="w-5 h-5 text-white shrink-0"></i>
                        <div>
                            <h5 class="text-xs font-extrabold leading-tight">{{ $sections['hero_badge_title'] ?? 'Trusted by Thousands' }}</h5>
                            <p class="text-[10px] text-white/85 font-medium leading-tight mt-0.5">{{ $sections['hero_badge_sub'] ?? 'for a Better Financial Future' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Spacer Column for Floating Trust Badge Positioning -->
            <div class="hidden lg:flex lg:col-span-5 relative items-end justify-end self-stretch min-h-[340px]">
                <div class="relative mb-2 mr-2 bg-[#06345B]/85 backdrop-blur-md border border-white/25 rounded-2xl px-5 py-3.5 shadow-[0_14px_32px_rgba(3,47,79,0.34)] flex items-center gap-3.5 text-white z-30">
                    <i data-lucide="users" class="w-7 h-7 text-white shrink-0"></i>
                    <div>
                        <h5 class="text-[15px] font-extrabold leading-tight tracking-tight">{{ $sections['hero_badge_title'] ?? 'Trusted by Thousands' }}</h5>
                        <p class="text-xs text-white/90 font-medium leading-tight mt-0.5">{{ $sections['hero_badge_sub'] ?? 'for a Better Financial Future' }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Full-Width Layered Bottom Wave Graphics -->
    <div class="absolute bottom-0 left-0 right-0 w-full pointer-events-none z-20 leading-none">
        <svg viewBox="0 0 1440 108" fill="none" preserveAspectRatio="none" class="w-full h-12 sm:h-16 lg:h-[104px] block">
            <defs>
                <linearGradient id="heroOrangeWave" x1="420" y1="108" x2="1440" y2="12" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FF6500"/>
                    <stop offset="65%" stop-color="#FF851B"/>
                    <stop offset="100%" stop-color="#FF9A2E"/>
                </linearGradient>
                <linearGradient id="heroNavyWave" x1="520" y1="108" x2="1440" y2="18" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#06345B"/>
                    <stop offset="100%" stop-color="#032F4F"/>
                </linearGradient>
            </defs>
            <!-- Soft Pale Blue Accent Wave -->
            <path d="M0 108H1440V36C1230 68 1030 52 820 38C610 22 450 64 230 86C120 98 45 104 0 108Z" fill="#DCEBFB" fill-opacity="0.7"/>
            <!-- Vibrant Orange Swooping Wave -->
            <path d="M390 108H1440V18C1255 74 1060 40 865 22C690 6 530 54 390 108Z" fill="url(#heroOrangeWave)"/>
            <!-- Deep Navy Foreground Wave -->
            <path d="M495 108H1440V24C1275 88 1085 52 900 34C735 18 605 62 495 108Z" fill="url(#heroNavyWave)"/>
        </svg>
    </div>

</section>

<!-- ================================================== -->
<!-- 2. HERO FLOATING DYNAMIC ELIGIBILITY FORM -->
<!-- ================================================== -->
@php
    $eligibilityCategories = config('eligibility.categories', []);
    $initialEligibilityTab = old('category_key', 'salaried-personal-loan');
    if (!array_key_exists($initialEligibilityTab, $eligibilityCategories)) {
        $initialEligibilityTab = 'salaried-personal-loan';
    }
    $tabLabelsMap = collect($eligibilityCategories)->map(fn($c) => $c['label'])->toArray();
@endphp
<div id="eligibility-form" class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 sm:-mt-14 z-30"
     x-data="{
        activeTab: @js($initialEligibilityTab),
        tabLabels: @js($tabLabelsMap),
        submitting: false
     }">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200/90 overflow-hidden">

        <!-- 6 Loan Category Tabs (Desktop 6-col fit, Mobile touch horizontal scroll without vertical scrollbar) -->
        <div role="tablist" aria-label="Loan Categories"
             class="flex lg:grid lg:grid-cols-6 bg-[#F4F8FC] border-b border-slate-200/80 overflow-x-auto overflow-y-hidden no-scrollbar">
            @foreach($eligibilityCategories as $catKey => $catConfig)
                <button type="button"
                        role="tab"
                        :aria-selected="(activeTab === '{{ $catKey }}').toString()"
                        @click="activeTab = '{{ $catKey }}'"
                        :class="activeTab === '{{ $catKey }}'
                            ? 'bg-[#032F4F] text-white border-b-[3px] border-[#FF6500]'
                            : 'bg-[#F4F8FC] text-[#032F4F] hover:bg-slate-200/60 border-b-[3px] border-transparent'"
                        class="shrink-0 lg:shrink px-4 lg:px-2.5 py-3.5 text-xs font-extrabold transition-colors text-center focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#FF6500] whitespace-nowrap cursor-pointer">
                    {{ $catConfig['label'] }}
                </button>
            @endforeach
        </div>

        <!-- Dynamic Loan-Wise Form Body -->
        <form action="{{ route('public.eligibility.submit') }}" method="POST"
              @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;"
              class="p-4 sm:p-5">
            @csrf
            <input type="hidden" name="category_key" :value="activeTab">

            @if (isset($errors) && $errors->any())
                <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                    <div class="flex items-center gap-1.5 font-extrabold text-rose-900">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                        <span>Please fix the following before checking eligibility:</span>
                    </div>
                    @foreach ($errors->all() as $error)
                        <p class="pl-5">&bull; {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Compact 3-Input + CTA Single Horizontal Row -->
            @foreach($eligibilityCategories as $catKey => $catConfig)
                @php
                    $oldAmt = old('category_key') === $catKey ? old('requested_amount') : null;
                    $oldTen = old('category_key') === $catKey ? old('tenure_years') : null;
                @endphp
                <template x-if="activeTab === '{{ $catKey }}'">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-3.5 items-end">

                        <!-- 1. Loan Amount -->
                        <div>
                            <label for="elig_{{ $catKey }}_amount" class="block text-[10.5px] font-extrabold text-slate-600 uppercase tracking-wider mb-1">
                                Loan Amount
                            </label>
                            <div class="relative">
                                <select id="elig_{{ $catKey }}_amount" name="requested_amount" required
                                        class="w-full h-[44px] pl-3.5 pr-8 rounded-xl border border-slate-300 focus:outline-none focus:border-[#032F4F] focus:ring-2 focus:ring-[#032F4F]/20 text-xs font-extrabold bg-white text-slate-800 appearance-none">
                                    @foreach($catConfig['amount_options'] as $amtVal => $amtLabel)
                                        <option value="{{ $amtVal }}" {{ (string)($oldAmt ?? $catConfig['default_amount']) === (string)$amtVal ? 'selected' : '' }}>
                                            {{ $amtLabel }}
                                        </option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 top-3 pointer-events-none"></i>
                            </div>
                        </div>

                        <!-- 2. Loan Tenure -->
                        <div>
                            <label for="elig_{{ $catKey }}_tenure" class="block text-[10.5px] font-extrabold text-slate-600 uppercase tracking-wider mb-1">
                                Loan Tenure
                            </label>
                            <div class="relative">
                                <select id="elig_{{ $catKey }}_tenure" name="tenure_years" required
                                        class="w-full h-[44px] pl-3.5 pr-8 rounded-xl border border-slate-300 focus:outline-none focus:border-[#032F4F] focus:ring-2 focus:ring-[#032F4F]/20 text-xs font-extrabold bg-white text-slate-800 appearance-none">
                                    @foreach($catConfig['tenure_options'] as $yr)
                                        <option value="{{ $yr }}" {{ (string)($oldTen ?? $catConfig['default_tenure']) === (string)$yr ? 'selected' : '' }}>
                                            {{ $yr }} {{ $yr === 1 ? 'Year' : 'Years' }}
                                        </option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 top-3 pointer-events-none"></i>
                            </div>
                        </div>

                        <!-- 3. Mobile Number -->
                        <div>
                            <label for="elig_{{ $catKey }}_phone" class="block text-[10.5px] font-extrabold text-slate-600 uppercase tracking-wider mb-1">
                                Mobile Number
                            </label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-3 text-xs font-bold text-slate-400 select-none">+91</span>
                                <input id="elig_{{ $catKey }}_phone" type="tel" name="phone" required
                                       inputmode="numeric" maxlength="14"
                                       value="{{ old('phone') }}"
                                       placeholder="Enter mobile number"
                                       class="w-full h-[44px] pl-11 pr-3.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#032F4F] focus:ring-2 focus:ring-[#032F4F]/20 text-xs font-bold text-slate-800 bg-white">
                            </div>
                        </div>

                        <!-- 4. Check Eligibility Button -->
                        <div>
                            <button type="submit"
                                    :disabled="submitting"
                                    class="w-full h-[44px] rounded-xl bg-gradient-to-r from-[#FF6500] to-[#F15A24] hover:from-[#e55a00] hover:to-[#d94d1a] disabled:opacity-60 disabled:cursor-not-allowed text-white font-black text-xs shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
                                <span x-show="!submitting" class="inline-flex items-center gap-2">
                                    <span>{{ $sections['form_btn_text'] ?? 'Check Eligibility' }}</span>
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </span>
                                <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                    </svg>
                                    <span>Saving...</span>
                                </span>
                            </button>
                        </div>

                    </div>
                </template>
            @endforeach

            <!-- 3 Form Trust Indicators -->
            <div class="flex flex-wrap items-center justify-start gap-5 mt-3.5 pt-3 border-t border-slate-100 text-[11px] font-bold text-slate-600">
                <span class="flex items-center gap-1.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i> {{ $sections['form_check1'] ?? 'Quick & Easy Application' }}</span>
                <span class="flex items-center gap-1.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i> {{ $sections['form_check2'] ?? 'Compare Multiple Lenders' }}</span>
                <span class="flex items-center gap-1.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i> {{ $sections['form_check3'] ?? '100% Secure & Confidential' }}</span>
            </div>
        </form>
    </div>
</div>

<!-- ================================================== -->
<!-- 3. PRODUCT CATEGORY STRIP -->
<!-- ================================================== -->
<section class="py-6 sm:py-8 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Horizontal swipeable chip carousel on mobile (< 640px), balanced 5-column grid on desktop -->
        <div class="flex sm:grid sm:grid-cols-3 lg:grid-cols-5 gap-2.5 sm:gap-3 overflow-x-auto sm:overflow-visible no-scrollbar pb-2 sm:pb-0 -mx-4 px-4 sm:mx-0">
            
            <a href="{{ route('public.product', 'personal-loan') }}" class="shrink-0 w-[170px] sm:w-auto p-3.5 rounded-2xl bg-white border border-slate-200/80 hover:border-[#064A78] hover:bg-[#F4F8FC] transition group flex items-center gap-3 shadow-2xs">
                <div class="w-9 h-9 rounded-xl bg-[#F4F8FC] group-hover:bg-[#064A78] text-[#064A78] group-hover:text-white flex items-center justify-center shrink-0 transition">
                    <i data-lucide="user-check" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-black text-xs text-[#032F4F] leading-tight truncate">Salaried Personal Loan</h3>
                    <p class="text-[9.5px] text-slate-500 font-medium leading-tight truncate">Personal needs</p>
                </div>
            </a>

            <a href="{{ route('public.product', 'business-loan') }}" class="shrink-0 w-[170px] sm:w-auto p-3.5 rounded-2xl bg-white border border-slate-200/80 hover:border-[#064A78] hover:bg-[#F4F8FC] transition group flex items-center gap-3 shadow-2xs">
                <div class="w-9 h-9 rounded-xl bg-orange-50 group-hover:bg-[#F15A24] text-[#F15A24] group-hover:text-white flex items-center justify-center shrink-0 transition">
                    <i data-lucide="briefcase" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-black text-xs text-[#032F4F] leading-tight truncate">Business Loan</h3>
                    <p class="text-[9.5px] text-slate-500 font-medium leading-tight truncate">Business growth</p>
                </div>
            </a>

            <a href="{{ route('public.product', 'home-loan') }}" class="shrink-0 w-[170px] sm:w-auto p-3.5 rounded-2xl bg-white border border-slate-200/80 hover:border-[#064A78] hover:bg-[#F4F8FC] transition group flex items-center gap-3 shadow-2xs">
                <div class="w-9 h-9 rounded-xl bg-[#F4F8FC] group-hover:bg-[#064A78] text-[#064A78] group-hover:text-white flex items-center justify-center shrink-0 transition">
                    <i data-lucide="home" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-black text-xs text-[#032F4F] leading-tight truncate">Home Loan</h3>
                    <p class="text-[9.5px] text-slate-500 font-medium leading-tight truncate">Dream home</p>
                </div>
            </a>

            <a href="{{ route('public.product', 'loan-against-property') }}" class="shrink-0 w-[170px] sm:w-auto p-3.5 rounded-2xl bg-white border border-slate-200/80 hover:border-[#064A78] hover:bg-[#F4F8FC] transition group flex items-center gap-3 shadow-2xs">
                <div class="w-9 h-9 rounded-xl bg-blue-50 group-hover:bg-[#064A78] text-[#064A78] group-hover:text-white flex items-center justify-center shrink-0 transition">
                    <i data-lucide="building" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-black text-xs text-[#032F4F] leading-tight truncate">LAP Loan</h3>
                    <p class="text-[9.5px] text-slate-500 font-medium leading-tight truncate">Property value</p>
                </div>
            </a>

            <a href="{{ route('public.product', 'car-loan') }}" class="shrink-0 w-[170px] sm:w-auto p-3.5 rounded-2xl bg-white border border-slate-200/80 hover:border-[#064A78] hover:bg-[#F4F8FC] transition group flex items-center gap-3 shadow-2xs">
                <div class="w-9 h-9 rounded-xl bg-orange-50 group-hover:bg-[#F15A24] text-[#F15A24] group-hover:text-white flex items-center justify-center shrink-0 transition">
                    <i data-lucide="car" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-black text-xs text-[#032F4F] leading-tight truncate">Car Loan</h3>
                    <p class="text-[9.5px] text-slate-500 font-medium leading-tight truncate">Drive your dream</p>
                </div>
            </a>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 4. POPULAR FINANCIAL PRODUCTS (4-CARD GRID) -->
<!-- ================================================== -->
<section class="py-10 sm:py-12 bg-[#F5F7FA]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 sm:mb-8 gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">{{ $sections['products_title'] ?? 'Popular Financial Products' }}</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">{{ $sections['products_sub'] ?? 'Explore our most sought-after financial solutions from leading institutions.' }}</p>
            </div>
            <a href="{{ route('public.compare') }}" class="inline-flex items-center gap-1 text-[#F4511E] font-black text-xs hover:gap-2 transition">
                View All Products <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <!-- 4-Column Product Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Card 1: Salaried Personal Loan -->
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col justify-between group">
                <div>
                    <div class="h-48 sm:h-52 bg-slate-900 relative overflow-hidden rounded-t-2xl">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent z-10"></div>
                        <img src="{{ asset('images/findeal_personal_loan.webp') }}" alt="Salaried Personal Loan in India" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute bottom-3.5 left-4 z-20 font-black text-white text-base tracking-wide">{{ $sections['p1_title'] ?? 'Salaried Personal Loan' }}</span>
                    </div>
                    <div class="p-5 space-y-2.5 text-xs font-semibold text-slate-700">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $sections['p1_b1'] ?? 'Loan up to ₹50 Lakhs' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $sections['p1_b2'] ?? 'Starting 10.49% p.a.*' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $sections['p1_b3'] ?? 'Tenure 12 - 60 Months' }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-5 pt-0 grid grid-cols-2 gap-2">
                    <a href="{{ route('register') }}" class="py-2.5 rounded-xl bg-[#F4511E] hover:bg-orange-600 text-white font-black text-xs text-center shadow-xs transition">Apply Now</a>
                    <a href="{{ route('public.product', 'personal-loan') }}" class="py-2.5 rounded-xl border border-[#06345B] text-[#06345B] hover:bg-[#F4F8FC] font-black text-xs text-center transition">View Details</a>
                </div>
            </div>

            <!-- Card 2: Home Loan -->
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col justify-between group">
                <div>
                    <div class="h-48 sm:h-52 bg-slate-900 relative overflow-hidden rounded-t-2xl">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent z-10"></div>
                        <img src="{{ asset('images/findeal_home_loan.webp') }}" alt="Home Loan in India" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute bottom-3.5 left-4 z-20 font-black text-white text-base tracking-wide">{{ $sections['p2_title'] ?? 'Home Loan' }}</span>
                    </div>
                    <div class="p-5 space-y-2.5 text-xs font-semibold text-slate-700">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $sections['p2_b1'] ?? 'Loan up to ₹5 Crores' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $sections['p2_b2'] ?? 'Starting 8.50% p.a.*' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $sections['p2_b3'] ?? 'Tenure up to 30 Years' }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-5 pt-0 grid grid-cols-2 gap-2">
                    <a href="{{ route('register') }}" class="py-2.5 rounded-xl bg-[#F4511E] hover:bg-orange-600 text-white font-black text-xs text-center shadow-xs transition">Apply Now</a>
                    <a href="{{ route('public.product', 'home-loan') }}" class="py-2.5 rounded-xl border border-[#06345B] text-[#06345B] hover:bg-[#F4F8FC] font-black text-xs text-center transition">View Details</a>
                </div>
            </div>

            <!-- Card 3: Business Loan -->
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col justify-between group">
                <div>
                    <div class="h-48 sm:h-52 bg-slate-900 relative overflow-hidden rounded-t-2xl">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent z-10"></div>
                        <img src="{{ asset('images/findeal_business_loan.webp') }}" alt="Business Loan for MSME" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute bottom-3.5 left-4 z-20 font-black text-white text-base tracking-wide">{{ $sections['p3_title'] ?? 'Business Loan' }}</span>
                    </div>
                    <div class="p-5 space-y-2.5 text-xs font-semibold text-slate-700">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $sections['p3_b1'] ?? 'Collateral-Free up to ₹1 Crore' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $sections['p3_b2'] ?? 'Starting 11.50% p.a.*' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $sections['p3_b3'] ?? 'Tenure 12 - 60 Months' }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-5 pt-0 grid grid-cols-2 gap-2">
                    <a href="{{ route('register') }}" class="py-2.5 rounded-xl bg-[#F4511E] hover:bg-orange-600 text-white font-black text-xs text-center shadow-xs transition">Apply Now</a>
                    <a href="{{ route('public.product', 'business-loan') }}" class="py-2.5 rounded-xl border border-[#06345B] text-[#06345B] hover:bg-[#F4F8FC] font-black text-xs text-center transition">View Details</a>
                </div>
            </div>

            <!-- Card 4: Loan Against Property -->
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col justify-between group">
                <div>
                    <div class="h-48 sm:h-52 bg-slate-900 relative overflow-hidden rounded-t-2xl">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent z-10"></div>
                        <img src="{{ asset('images/findeal_resource_home_buying.webp') }}" alt="Loan Against Property in India" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute bottom-3.5 left-4 z-20 font-black text-white text-base tracking-wide">{{ $sections['p4_title'] ?? 'Loan Against Property' }}</span>
                    </div>
                    <div class="p-5 space-y-2.5 text-xs font-semibold text-slate-700">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $sections['p4_b1'] ?? 'High-Value Mortgage Funding' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $sections['p4_b2'] ?? 'Tenure Up to 15 Years' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $sections['p4_b3'] ?? 'Competitive Interest Rates' }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-5 pt-0 grid grid-cols-2 gap-2">
                    <a href="{{ route('register') }}" class="py-2.5 rounded-xl bg-[#F4511E] hover:bg-orange-600 text-white font-black text-xs text-center shadow-xs transition">Apply Now</a>
                    <a href="{{ route('public.product', 'loan-against-property') }}" class="py-2.5 rounded-xl border border-[#06345B] text-[#06345B] hover:bg-[#F4F8FC] font-black text-xs text-center transition">View Details</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 5. COMPARE LOAN OFFERS (TABLE & PROMO) -->
<!-- ================================================== -->
<section class="py-10 sm:py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            
            <!-- Left Dark Navy Promo Panel -->
            <div class="lg:col-span-4 bg-[#032F4F] text-white rounded-2xl p-8 flex flex-col justify-between relative overflow-hidden">
                <div class="space-y-4 relative z-10">
                    <h3 class="text-2xl sm:text-3xl font-black leading-tight">
                        Compare Loan Offers <br/>from Top Lenders
                    </h3>
                    <p class="text-xs text-slate-300 leading-relaxed font-normal">
                        Compare loan amounts, rates and features from available financial institutions.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('public.compare') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs shadow-md transition">
                            Compare Now <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>

                <!-- Advisor Photo on bottom -->
                <div class="mt-8 relative z-10 rounded-xl overflow-hidden border border-white/10 shadow-lg">
                    <img src="{{ asset('images/findeal_compare_advisor.jpg') }}" alt="FINDEAL Financial Advisor" class="w-full h-44 object-cover object-top">
                </div>
            </div>

            <!-- Right Comparison Table (Mobile Responsive Cards / Table) -->
            <div class="lg:col-span-8 bg-white border border-slate-200 rounded-2xl p-6 flex flex-col justify-between" x-data="{ activeCompareTab: 'personal' }">
                <div>
                    <!-- Top bar & Tabs -->
                    <div class="flex flex-wrap items-center justify-between pb-4 mb-4 border-b border-slate-100 gap-4">
                        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar">
                            <button @click="activeCompareTab = 'personal'" :class="activeCompareTab === 'personal' ? 'bg-[#064A78] text-white' : 'bg-slate-100 text-slate-700'" class="px-4 py-2 rounded-lg text-xs font-black transition whitespace-nowrap">Salaried Personal Loan</button>
                            <button @click="activeCompareTab = 'home'" :class="activeCompareTab === 'home' ? 'bg-[#064A78] text-white' : 'bg-slate-100 text-slate-700'" class="px-4 py-2 rounded-lg text-xs font-black transition whitespace-nowrap">Home Loan</button>
                            <button @click="activeCompareTab = 'business'" :class="activeCompareTab === 'business' ? 'bg-[#064A78] text-white' : 'bg-slate-100 text-slate-700'" class="px-4 py-2 rounded-lg text-xs font-black transition whitespace-nowrap">Business Loan</button>
                            <button @click="activeCompareTab = 'car'" :class="activeCompareTab === 'car' ? 'bg-[#064A78] text-white' : 'bg-slate-100 text-slate-700'" class="px-4 py-2 rounded-lg text-xs font-black transition whitespace-nowrap">Car Loan</button>
                        </div>
                        <a href="{{ route('public.compare') }}" class="text-[#F15A24] text-xs font-bold hover:underline flex items-center gap-1">View All <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
                    </div>

                    <!-- Table View (Desktop) -->
                    <div class="overflow-x-auto hidden sm:block">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-slate-400 border-b border-slate-100 font-extrabold uppercase text-[10px] tracking-wider">
                                    <th class="py-3 px-2">Lender</th>
                                    <th class="py-3 px-2">Interest Rate (p.a.)</th>
                                    <th class="py-3 px-2">Loan Amount</th>
                                    <th class="py-3 px-2">Tenure</th>
                                    <th class="py-3 px-2 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-semibold text-slate-800">
                                <tr>
                                    <td class="py-4 px-2 flex items-center gap-3 font-bold">
                                        <div class="w-7 h-7 rounded-md bg-[#004C8F] text-white font-black text-[9px] flex items-center justify-center shrink-0 border border-slate-200">HDFC</div>
                                        <span class="text-[#032F4F] font-black">HDFC Bank</span>
                                    </td>
                                    <td class="py-4 px-2 text-slate-700">10.50%*</td>
                                    <td class="py-4 px-2 text-slate-700">₹50K - ₹40L</td>
                                    <td class="py-4 px-2 text-slate-700">12 - 60 Months</td>
                                    <td class="py-4 px-2 text-right">
                                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs inline-block transition">Apply</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-4 px-2 flex items-center gap-3 font-bold">
                                        <div class="w-7 h-7 rounded-md bg-[#F37023] text-white font-black text-[9px] flex items-center justify-center shrink-0 border border-slate-200">ICICI</div>
                                        <span class="text-[#032F4F] font-black">ICICI Bank</span>
                                    </td>
                                    <td class="py-4 px-2 text-slate-700">11.25%*</td>
                                    <td class="py-4 px-2 text-slate-700">₹50K - ₹40L</td>
                                    <td class="py-4 px-2 text-slate-700">12 - 60 Months</td>
                                    <td class="py-4 px-2 text-right">
                                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-[#032F4F] hover:bg-[#064A78] text-white font-black text-xs inline-block transition">Apply</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-4 px-2 flex items-center gap-3 font-bold">
                                        <div class="w-7 h-7 rounded-md bg-[#97144D] text-white font-black text-[9px] flex items-center justify-center shrink-0 border border-slate-200">AXIS</div>
                                        <span class="text-[#032F4F] font-black">Axis Bank</span>
                                    </td>
                                    <td class="py-4 px-2 text-slate-700">11.49%*</td>
                                    <td class="py-4 px-2 text-slate-700">₹50K - ₹40L</td>
                                    <td class="py-4 px-2 text-slate-700">12 - 60 Months</td>
                                    <td class="py-4 px-2 text-right">
                                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs inline-block transition">Apply</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-4 px-2 flex items-center gap-3 font-bold">
                                        <div class="w-7 h-7 rounded-md bg-[#280071] text-white font-black text-[9px] flex items-center justify-center shrink-0 border border-slate-200">SBI</div>
                                        <span class="text-[#032F4F] font-black">SBI</span>
                                    </td>
                                    <td class="py-4 px-2 text-slate-700">11.75%*</td>
                                    <td class="py-4 px-2 text-slate-700">₹50K - ₹40L</td>
                                    <td class="py-4 px-2 text-slate-700">12 - 60 Months</td>
                                    <td class="py-4 px-2 text-right">
                                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-[#032F4F] hover:bg-[#064A78] text-white font-black text-xs inline-block transition">Apply</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Responsive Mobile Card View (for mobile screens) -->
                    <div class="space-y-3 sm:hidden">
                        <div class="p-3.5 rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-between">
                            <div>
                                <span class="font-black text-xs text-[#032F4F]">HDFC Bank</span>
                                <span class="block text-[11px] text-slate-500">10.50%* | ₹50K - ₹40L</span>
                            </div>
                            <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-lg bg-[#F15A24] text-white font-black text-xs">Apply</a>
                        </div>
                        <div class="p-3.5 rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-between">
                            <div>
                                <span class="font-black text-xs text-[#032F4F]">ICICI Bank</span>
                                <span class="block text-[11px] text-slate-500">11.25%* | ₹50K - ₹40L</span>
                            </div>
                            <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-lg bg-[#032F4F] text-white font-black text-xs">Apply</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 6. FINANCIAL CALCULATORS -->
<!-- ================================================== -->
<section class="py-10 sm:py-12 bg-[#F5F7FA]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 sm:mb-8 gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Financial Calculators</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Plan Your Finances Better with our easy-to-use interactive tools.</p>
            </div>
            <a href="{{ route('public.calculators') }}" class="inline-flex items-center gap-1 text-[#F15A24] font-black text-xs hover:gap-2 transition">
                View All Calculators <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start" x-data="{ loanAmt: 500000, rate: 10.5, tenureYrs: 5 }">
            
            <!-- Left Large Active EMI Calculator Card -->
            <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-[#F4F8FC] text-[#064A78] flex items-center justify-center">
                        <i data-lucide="calculator" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-black text-sm text-[#032F4F]">Salaried Personal Loan EMI Calculator</h3>
                </div>

                <div class="space-y-5 text-xs font-bold text-slate-700">
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Loan Amount</label>
                            <span class="font-black text-xs text-[#064A78]">₹<span x-text="Number(loanAmt).toLocaleString('en-IN')"></span></span>
                        </div>
                        <input type="range" min="50000" max="5000000" step="50000" x-model="loanAmt" class="w-full accent-[#064A78] cursor-pointer">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1.5">Interest Rate (p.a.)</label>
                            <select x-model="rate" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#064A78] text-xs font-bold bg-white text-slate-800">
                                <option value="8.5">8.50%</option>
                                <option value="10.5">10.50%</option>
                                <option value="12.0">12.00%</option>
                                <option value="14.0">14.00%</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1.5">Tenure</label>
                            <select x-model="tenureYrs" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#064A78] text-xs font-bold bg-white text-slate-800">
                                <option value="1">1 Year</option>
                                <option value="3">3 Years</option>
                                <option value="5">5 Years</option>
                                <option value="7">7 Years</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider block">Your Monthly EMI</span>
                            <span class="text-2xl font-black text-[#F15A24]">
                                ₹<span x-text="Math.round((loanAmt * (rate/1200) * Math.pow(1 + (rate/1200), tenureYrs*12)) / (Math.pow(1 + (rate/1200), tenureYrs*12) - 1)).toLocaleString('en-IN')"></span>
                            </span>
                        </div>
                        <a href="{{ route('public.calculators') }}" class="px-5 py-2.5 rounded-xl bg-[#032F4F] hover:bg-[#064A78] text-white font-black text-xs transition flex items-center gap-1.5">
                            View Amortization <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right 4 Smaller Calculator Cards -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                
                <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between hover:shadow-xs transition">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-3">
                            <i data-lucide="home" class="w-5 h-5"></i>
                        </div>
                        <h4 class="font-black text-xs text-[#032F4F]">Home Loan Calculator</h4>
                        <p class="text-[11px] text-slate-500 mt-1 font-medium">Calculate your home loan EMI and plan better.</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <a href="{{ route('public.calculators') }}" class="text-[#064A78] font-black text-xs hover:text-[#F15A24] transition inline-flex items-center gap-1">
                            Calculate <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between hover:shadow-xs transition">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F15A24] flex items-center justify-center mb-3">
                            <i data-lucide="store" class="w-5 h-5"></i>
                        </div>
                        <h4 class="font-black text-xs text-[#032F4F]">Business Loan Calculator</h4>
                        <p class="text-[11px] text-slate-500 mt-1 font-medium">Estimate your business loan EMI in seconds.</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <a href="{{ route('public.calculators') }}" class="text-[#064A78] font-black text-xs hover:text-[#F15A24] transition inline-flex items-center gap-1">
                            Calculate <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between hover:shadow-xs transition">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center mb-3">
                            <i data-lucide="line-chart" class="w-5 h-5"></i>
                        </div>
                        <h4 class="font-black text-xs text-[#032F4F]">SIP Calculator</h4>
                        <p class="text-[11px] text-slate-500 mt-1 font-medium">Calculate returns on your systematic investments.</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <a href="{{ route('public.calculators') }}" class="text-[#064A78] font-black text-xs hover:text-[#F15A24] transition inline-flex items-center gap-1">
                            Check Now <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between hover:shadow-xs transition">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-3">
                            <i data-lucide="vault" class="w-5 h-5"></i>
                        </div>
                        <h4 class="font-black text-xs text-[#032F4F]">FD Calculator</h4>
                        <p class="text-[11px] text-slate-500 mt-1 font-medium">Find out your fixed deposit interest returns.</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <a href="{{ route('public.calculators') }}" class="text-[#064A78] font-black text-xs hover:text-[#F15A24] transition inline-flex items-center gap-1">
                            Check Now <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 7. WHY CHOOSE FINDEAL (TRUST SECTION) -->
<!-- ================================================== -->
<section class="py-10 sm:py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <div class="lg:col-span-3 space-y-4">
                <h2 class="text-3xl font-black text-[#032F4F] leading-tight">
                    {{ $sections['why_title'] ?? 'Why Choose FINDEAL' }}
                </h2>
                <p class="text-xs text-slate-500 leading-relaxed font-normal">
                    {{ $sections['why_sub'] ?? 'Your Financial Growth Partner for simpler, faster and reliable solutions.' }}
                </p>
                <a href="{{ route('public.calculators') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs shadow-md transition">
                    Calculate <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                
                <div class="p-5 rounded-2xl bg-[#F5F7FA] border border-slate-100 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-[#F15A24] flex items-center justify-center">
                        <i data-lucide="layers" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-black text-xs text-[#032F4F]">{{ $sections['why_f1_t'] ?? 'Wide Range of Options' }}</h4>
                    <p class="text-[11px] text-slate-500 font-medium">{{ $sections['why_f1_d'] ?? 'Multiple lenders in one place for easy comparison.' }}</p>
                </div>

                <div class="p-5 rounded-2xl bg-[#F5F7FA] border border-slate-100 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#064A78] flex items-center justify-center">
                        <i data-lucide="scale" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-black text-xs text-[#032F4F]">{{ $sections['why_f2_t'] ?? 'Expert Guidance' }}</h4>
                    <p class="text-[11px] text-slate-500 font-medium">{{ $sections['why_f2_d'] ?? 'Personalized support throughout your application.' }}</p>
                </div>

                <div class="p-5 rounded-2xl bg-[#F5F7FA] border border-slate-100 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-[#F15A24] flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-black text-xs text-[#032F4F]">{{ $sections['why_f3_t'] ?? '100% Secure' }}</h4>
                    <p class="text-[11px] text-slate-500 font-medium">{{ $sections['why_f3_d'] ?? 'Your data is protected with bank-grade security.' }}</p>
                </div>

                <div class="p-5 rounded-2xl bg-[#F5F7FA] border border-slate-100 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#064A78] flex items-center justify-center">
                        <i data-lucide="zap" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-black text-xs text-[#032F4F]">{{ $sections['why_f4_t'] ?? 'Quick & Easy Process' }}</h4>
                    <p class="text-[11px] text-slate-500 font-medium">{{ $sections['why_f4_d'] ?? 'Hassle-free digital application and tracking.' }}</p>
                </div>

            </div>

            <div class="lg:col-span-4 bg-[#032F4F] text-white rounded-2xl overflow-hidden shadow-lg relative">
                <div class="p-6 space-y-4 relative z-10">
                    <h3 class="text-xl font-black leading-snug">
                        Your Goals <br/>Our Commitment
                    </h3>
                    <div class="space-y-2 text-xs font-semibold text-slate-200">
                        <div class="flex items-center gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-[#F15A24]"></i>
                            <span>Trusted Partner</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-[#F15A24]"></i>
                            <span>Expert Guidance</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-[#F15A24]"></i>
                            <span>Hassle-Free Process</span>
                        </div>
                    </div>
                </div>
                <img src="{{ asset('images/findeal_hero_people.jpg') }}" alt="FINDEAL Corporate Advisor" class="w-full h-40 object-cover object-top opacity-90">
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 8. HOW FINDEAL WORKS (4-STEP PROCESS) -->
<!-- ================================================== -->
<section class="py-10 sm:py-12 bg-[#F5F7FA]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-6 sm:mb-8">
            <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">How FINDEAL Works</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Get your loan or financial product in just a few simple steps.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative">
            
            <div class="bg-white rounded-2xl border border-slate-200 p-6 text-center space-y-3 relative shadow-2xs">
                <div class="w-14 h-14 rounded-full bg-[#F4F8FC] border-2 border-[#064A78] text-[#064A78] flex items-center justify-center mx-auto text-lg font-black">
                    <i data-lucide="mouse-pointer-click" class="w-6 h-6 text-[#064A78]"></i>
                </div>
                <div>
                    <span class="text-[11px] font-black text-[#F15A24] tracking-widest block mb-1">01</span>
                    <h3 class="font-black text-sm text-[#032F4F]">{{ $sections['step1_t'] ?? 'Choose Product' }}</h3>
                    <p class="text-xs text-slate-500 mt-1 font-medium">{{ $sections['step1_d'] ?? 'Select your loan or financial product.' }}</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 text-center space-y-3 relative shadow-2xs">
                <div class="w-14 h-14 rounded-full bg-[#F4F8FC] border-2 border-[#064A78] text-[#064A78] flex items-center justify-center mx-auto text-lg font-black">
                    <i data-lucide="clipboard-check" class="w-6 h-6 text-[#064A78]"></i>
                </div>
                <div>
                    <span class="text-[11px] font-black text-[#F15A24] tracking-widest block mb-1">02</span>
                    <h3 class="font-black text-sm text-[#032F4F]">{{ $sections['step2_t'] ?? 'Check Eligibility' }}</h3>
                    <p class="text-xs text-slate-500 mt-1 font-medium">{{ $sections['step2_d'] ?? 'Fill in basic details to check eligibility.' }}</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 text-center space-y-3 relative shadow-2xs">
                <div class="w-14 h-14 rounded-full bg-[#F4F8FC] border-2 border-[#064A78] text-[#064A78] flex items-center justify-center mx-auto text-lg font-black">
                    <i data-lucide="git-compare" class="w-6 h-6 text-[#064A78]"></i>
                </div>
                <div>
                    <span class="text-[11px] font-black text-[#F15A24] tracking-widest block mb-1">03</span>
                    <h3 class="font-black text-sm text-[#032F4F]">{{ $sections['step3_t'] ?? 'Compare Offers' }}</h3>
                    <p class="text-xs text-slate-500 mt-1 font-medium">{{ $sections['step3_d'] ?? 'Review available financial options.' }}</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 text-center space-y-3 relative shadow-2xs">
                <div class="w-14 h-14 rounded-full bg-[#F4F8FC] border-2 border-[#064A78] text-[#064A78] flex items-center justify-center mx-auto text-lg font-black">
                    <i data-lucide="send" class="w-6 h-6 text-[#064A78]"></i>
                </div>
                <div>
                    <span class="text-[11px] font-black text-[#F15A24] tracking-widest block mb-1">04</span>
                    <h3 class="font-black text-sm text-[#032F4F]">{{ $sections['step4_t'] ?? 'Apply & Get Assistance' }}</h3>
                    <p class="text-xs text-slate-500 mt-1 font-medium">{{ $sections['step4_d'] ?? 'Complete your application with support.' }}</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 9. PROVIDERS & FINANCIAL INSTITUTIONS -->
<!-- ================================================== -->
<section class="py-8 sm:py-10 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-5 gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Loan Providers & Financial Institutions</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Explore available rates and loan terms across major financial institutions.</p>
            </div>
            <a href="{{ route('public.compare') }}" class="inline-flex items-center gap-1 text-[#064A78] font-black text-xs hover:underline">
                View All <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="flex items-center gap-4">
            <button class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 hover:bg-[#064A78] hover:text-white flex items-center justify-center shrink-0 transition">
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
            </button>

            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3 w-full">
                <div class="h-14 rounded-xl bg-[#F5F7FA] border border-slate-200 flex items-center justify-center p-2 font-black text-xs text-[#004C8F]">HDFC BANK</div>
                <div class="h-14 rounded-xl bg-[#F5F7FA] border border-slate-200 flex items-center justify-center p-2 font-black text-xs text-[#F37023]">ICICI Bank</div>
                <div class="h-14 rounded-xl bg-[#F5F7FA] border border-slate-200 flex items-center justify-center p-2 font-black text-xs text-[#97144D]">AXIS BANK</div>
                <div class="h-14 rounded-xl bg-[#F5F7FA] border border-slate-200 flex items-center justify-center p-2 font-black text-xs text-[#280071]">SBI</div>
                <div class="h-14 rounded-xl bg-[#F5F7FA] border border-slate-200 flex items-center justify-center p-2 font-black text-xs text-red-600">Kotak</div>
                <div class="h-14 rounded-xl bg-[#F5F7FA] border border-slate-200 flex items-center justify-center p-2 font-black text-xs text-blue-700">BAJAJ FINSERV</div>
                <div class="h-14 rounded-xl bg-[#F5F7FA] border border-slate-200 flex items-center justify-center p-2 font-black text-xs text-[#032F4F]">TATA CAPITAL</div>
                <div class="h-14 rounded-xl bg-[#F5F7FA] border border-slate-200 flex items-center justify-center p-2 font-black text-xs text-yellow-600">L&T Finance</div>
            </div>

            <button class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 hover:bg-[#064A78] hover:text-white flex items-center justify-center shrink-0 transition">
                <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </button>
        </div>

    </div>
</section>

<!-- ================================================== -->
<!-- 10. CUSTOMER STORIES -->
<!-- ================================================== -->
<section class="py-10 sm:py-12 bg-[#F5F7FA]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 sm:mb-8 gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">What Our Customers Say</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Real experiences from people who achieved their financial goals with FINDEAL.</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="w-9 h-9 rounded-full bg-white text-slate-600 border border-slate-200 hover:bg-[#064A78] hover:text-white flex items-center justify-center transition">
                    <i data-lucide="chevron-left" class="w-5 h-5"></i>
                </button>
                <button class="w-9 h-9 rounded-full bg-white text-slate-600 border border-slate-200 hover:bg-[#064A78] hover:text-white flex items-center justify-center transition">
                    <i data-lucide="chevron-right" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between space-y-4 shadow-2xs">
                <p class="text-xs text-slate-600 italic leading-relaxed">
                    "Very smooth process and great support from the FINDEAL team. My personal loan approved quickly!"
                </p>
                <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#064A78] text-white font-black text-xs flex items-center justify-center shrink-0">RS</div>
                    <div>
                        <h4 class="font-black text-xs text-[#032F4F]">Rohit Sharma</h4>
                        <p class="text-[10px] text-slate-400 font-bold">Salaried Personal Loan Customer</p>
                        <div class="flex items-center gap-0.5 text-amber-400 mt-0.5">
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between space-y-4 shadow-2xs">
                <p class="text-xs text-slate-600 italic leading-relaxed">
                    "The team helped me compare multiple home loan offers and I got a much better interest rate."
                </p>
                <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#F15A24] text-white font-black text-xs flex items-center justify-center shrink-0">PD</div>
                    <div>
                        <h4 class="font-black text-xs text-[#032F4F]">Priya Das</h4>
                        <p class="text-[10px] text-slate-400 font-bold">Home Loan Customer</p>
                        <div class="flex items-center gap-0.5 text-amber-400 mt-0.5">
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between space-y-4 shadow-2xs">
                <p class="text-xs text-slate-600 italic leading-relaxed">
                    "Professional and transparent service. Highly recommended for anyone looking for financial solutions."
                </p>
                <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#032F4F] text-white font-black text-xs flex items-center justify-center shrink-0">AV</div>
                    <div>
                        <h4 class="font-black text-xs text-[#032F4F]">Amit Verma</h4>
                        <p class="text-[10px] text-slate-400 font-bold">Business Owner</p>
                        <div class="flex items-center gap-0.5 text-amber-400 mt-0.5">
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================== -->
<!-- 11. FINANCIAL RESOURCES -->
<!-- ================================================== -->
<section class="py-10 sm:py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 sm:mb-8 gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-black text-[#032F4F]">Financial Resources</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Get expert insights, tips and guides to make better financial decisions.</p>
            </div>
            <a href="{{ route('public.resources') }}" class="inline-flex items-center gap-1 text-[#F4511E] font-black text-xs hover:gap-2 transition">
                View All Articles <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Card 1: Loan & Credit Tips -->
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col justify-between group">
                <div>
                    <div class="h-44 sm:h-48 bg-slate-100 relative overflow-hidden">
                        <img src="{{ asset('images/findeal_resource_credit_score.webp') }}" alt="5 Essential Tips to Boost Your CIBIL Score" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-[#06345B] text-white font-black text-[10px] uppercase tracking-wider shadow-xs">Loan & Credit Tips</span>
                    </div>
                    <div class="p-5 space-y-2">
                        <h4 class="font-black text-xs sm:text-sm text-[#032F4F] line-clamp-2 leading-snug group-hover:text-[#F4511E] transition-colors">5 Essential Tips to Boost Your CIBIL Score Before Applying for a Loan</h4>
                        <p class="text-[11px] text-slate-500 line-clamp-2 font-medium leading-relaxed">A credit score above 750 unlocks lower interest rates and faster approvals. Learn proven steps to boost your CIBIL score.</p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <a href="{{ route('public.blog', '5-tips-to-boost-cibil-score-before-loan-application') }}" class="text-[#06345B] font-black text-xs hover:text-[#F4511E] transition inline-flex items-center gap-1">Read More <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
                </div>
            </div>

            <!-- Card 2: Financial Guides -->
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col justify-between group">
                <div>
                    <div class="h-44 sm:h-48 bg-slate-100 relative overflow-hidden">
                        <img src="{{ asset('images/findeal_resource_personal_finance.webp') }}" alt="How FOIR and Debt to Income Ratio Determine Loan Eligibility" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-[#F4511E] text-white font-black text-[10px] uppercase tracking-wider shadow-xs">Financial Guides</span>
                    </div>
                    <div class="p-5 space-y-2">
                        <h4 class="font-black text-xs sm:text-sm text-[#032F4F] line-clamp-2 leading-snug group-hover:text-[#F4511E] transition-colors">How FOIR & Debt-to-Income Ratio Determine Your Loan Sanction</h4>
                        <p class="text-[11px] text-slate-500 line-clamp-2 font-medium leading-relaxed">Understand how lenders evaluate your Fixed Obligation to Income Ratio and find practical ways to maximize your eligibility.</p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <a href="{{ route('public.blog', 'understanding-foir-and-dti-for-maximum-loan-eligibility') }}" class="text-[#06345B] font-black text-xs hover:text-[#F4511E] transition inline-flex items-center gap-1">Read More <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
                </div>
            </div>

            <!-- Card 3: Market Insights -->
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col justify-between group">
                <div>
                    <div class="h-44 sm:h-48 bg-slate-100 relative overflow-hidden">
                        <img src="{{ asset('images/findeal_resource_home_buying.webp') }}" alt="Home Loan Sanction Process in India" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-emerald-700 text-white font-black text-[10px] uppercase tracking-wider shadow-xs">Market Insights</span>
                    </div>
                    <div class="p-5 space-y-2">
                        <h4 class="font-black text-xs sm:text-sm text-[#032F4F] line-clamp-2 leading-snug group-hover:text-[#F4511E] transition-colors">Home Loan Sanction Process in India: Complete Step-by-Step Guide</h4>
                        <p class="text-[11px] text-slate-500 line-clamp-2 font-medium leading-relaxed">From property legal verification to credit appraisal, technical valuation and disbursement — navigate every step with confidence.</p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <a href="{{ route('public.blog', 'home-loan-sanction-process-step-by-step-guide') }}" class="text-[#06345B] font-black text-xs hover:text-[#F4511E] transition inline-flex items-center gap-1">Read More <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
                </div>
            </div>

            <!-- Card 4: Home Loan Tax Benefits -->
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition flex flex-col justify-between group">
                <div>
                    <div class="h-44 sm:h-48 bg-slate-100 relative overflow-hidden">
                        <img src="{{ asset('images/findeal_resource_msme_growth.webp') }}" alt="Home Loan Tax Savings Guide" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-[#06345B] text-white font-black text-[10px] uppercase tracking-wider shadow-xs">Tax Planning</span>
                    </div>
                    <div class="p-5 space-y-2">
                        <h4 class="font-black text-xs sm:text-sm text-[#032F4F] line-clamp-2 leading-snug group-hover:text-[#F4511E] transition-colors">Maximize Tax Savings Under Section 24(b) & 80C on Home Loans</h4>
                        <p class="text-[11px] text-slate-500 line-clamp-2 font-medium leading-relaxed">Learn how salaried and self-employed borrowers can optimize annual tax deductions on home loan principal and interest.</p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <a href="{{ route('public.blog', 'tax-saving-guide-on-home-loan-principal-and-interest') }}" class="text-[#06345B] font-black text-xs hover:text-[#F4511E] transition inline-flex items-center gap-1">Read More <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
                </div>
            </div>

        </div>
    </div>
</section>

@include('partials.app-promotion')

<!-- ================================================== -->
<!-- 12. PARTNER WITH FINDEAL (PARTNER CTA) -->
<!-- ================================================== -->
<section class="py-8 sm:py-10 bg-[#064A78]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#032F4F] text-white rounded-3xl p-8 sm:p-12 relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8 border border-white/10 shadow-2xl">
            
            <div class="w-full md:w-1/3 rounded-2xl overflow-hidden border border-white/10 shadow-lg shrink-0">
                <img src="{{ asset('images/findeal_partner_handshake.jpg') }}" alt="FINDEAL Partner Program" class="w-full h-48 object-cover">
            </div>

            <div class="w-full md:w-2/3 space-y-4">
                <h2 class="text-2xl sm:text-3xl font-black leading-tight">
                    {{ $sections['partner_title'] ?? 'Grow Your Business with FINDEAL' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-normal">
                    {{ $sections['partner_desc'] ?? 'Join our financial distribution network and grow your opportunities as a FINDEAL Partner or financial advisor with transparent payouts.' }}
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('public.partner-with-us') }}" class="px-6 py-3 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs shadow-md transition inline-flex items-center gap-2">
                        {{ $sections['partner_cta1'] ?? 'Partner With Us' }} <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('public.partner-with-us') }}" class="px-6 py-3 rounded-xl border border-white/30 hover:bg-white/10 text-white font-black text-xs transition inline-flex items-center gap-2">
                        {{ $sections['partner_cta2'] ?? 'Learn More' }} <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

@include('partials.faq-section')

<!-- ================================================== -->
<!-- 14. PREMIUM PRE-FOOTER CTA (LIGHT BACKGROUND) -->
<!-- ================================================== -->
<section class="py-12 lg:py-16 bg-[#F5F7FA] border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 lg:p-16 shadow-xl relative overflow-hidden grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            
            <!-- Background Subtle Geometric Accent -->
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-[#F4F8FC] rounded-full blur-3xl -z-0"></div>
            <div class="absolute right-1/3 -top-20 w-60 h-60 bg-orange-50/50 rounded-full blur-2xl -z-0"></div>

            <!-- Left Column: Copy & Actions -->
            <div class="lg:col-span-7 space-y-6 relative z-10">
                <!-- Small Orange Accent Line -->
                <div class="w-12 h-1 bg-[#F15A24] rounded-full"></div>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#032F4F] leading-tight">
                    {{ $sections['footer_cta_title'] ?? 'Ready to Find the Right Financial Solution?' }}
                </h2>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-medium max-w-xl">
                    {{ $sections['footer_cta_sub'] ?? 'Explore financial products, compare available options and take the next step with confidence.' }}
                </p>

                <!-- Button Hierarchy: Primary Orange CTA & Secondary Dark Navy CTA -->
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('public.compare') }}" class="px-8 py-4 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs sm:text-sm shadow-md transition inline-flex items-center gap-2">
                        {{ $sections['footer_cta_btn1'] ?? 'Explore Products' }} <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('public.contact') }}" class="px-8 py-4 rounded-xl bg-[#032F4F] hover:bg-[#064A78] text-white font-black text-xs sm:text-sm shadow-xs transition inline-flex items-center gap-2">
                        {{ $sections['footer_cta_btn2'] ?? 'Contact FINDEAL' }} <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <!-- Right Column: Premium Corporate Financial Visual Card -->
            <div class="lg:col-span-5 relative z-10">
                <div class="bg-gradient-to-br from-[#032F4F] to-[#064A78] text-white rounded-2xl p-6 sm:p-8 shadow-2xl relative overflow-hidden border border-white/10 space-y-6">
                    
                    <!-- Top Badge -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span class="text-[11px] font-black tracking-wider uppercase text-emerald-300">Live Financial Marketplace</span>
                        </div>
                        <i data-lucide="shield-check" class="w-6 h-6 text-[#F15A24]"></i>
                    </div>

                    <!-- Floating Feature Cards -->
                    <div class="space-y-3">
                        <div class="bg-white/10 backdrop-blur-md rounded-xl p-3.5 flex items-center gap-3 border border-white/15">
                            <div class="w-9 h-9 rounded-lg bg-[#F15A24] text-white flex items-center justify-center shrink-0">
                                <i data-lucide="git-compare" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-black text-xs">Instant Product Comparison</h4>
                                <p class="text-[10px] text-slate-300 font-medium">Compare loans & cards across multiple providers</p>
                            </div>
                        </div>

                        <div class="bg-white/10 backdrop-blur-md rounded-xl p-3.5 flex items-center gap-3 border border-white/15">
                            <div class="w-9 h-9 rounded-lg bg-[#064A78] text-white flex items-center justify-center shrink-0">
                                <i data-lucide="lock" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-black text-xs">256-bit Bank Grade Security</h4>
                                <p class="text-[10px] text-slate-300 font-medium">100% confidential & encrypted data protection</p>
                            </div>
                        </div>

                        <div class="bg-white/10 backdrop-blur-md rounded-xl p-3.5 flex items-center gap-3 border border-white/15">
                            <div class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                <i data-lucide="headphones" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-black text-xs">Dedicated Advisor Assistance</h4>
                                <p class="text-[10px] text-slate-300 font-medium">End-to-end guidance from application to disbursal</p>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Accent Bar -->
                    <div class="pt-4 border-t border-white/10 flex items-center justify-between text-[11px] font-bold text-slate-300">
                        <span>Fast Processing</span>
                        <span class="text-[#F15A24] font-black">Zero Hidden Fees</span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
