<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FINDEAL - Loan Assistance, Financial Products & FINDEAL Partner Services')</title>
    <meta name="description" content="@yield('meta_description', 'Explore personal loans, home loans, business loans, vehicle loans and other financial products with FINDEAL. Get information about eligibility, documentation and available lending options.')">
    @hasSection('meta_keywords')
        <meta name="keywords" content="@yield('meta_keywords')">
    @endif
    <link rel="canonical" href="@yield('canonical_url', url()->current())">

    <!-- Open Graph / Social Sharing Metadata -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'FINDEAL - Loan Assistance, Financial Products & FINDEAL Partner Services')">
    <meta property="og:description" content="@yield('meta_description', 'Explore personal loans, home loans, business loans, vehicle loans and other financial products with FINDEAL.')">
    <meta property="og:image" content="{{ url(\App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('site_logo'), 'images/findeal-official-logo.jpg')) }}">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="icon" href="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('site_favicon'), 'images/findeal_logo.png') }}" type="image/png">

    <!-- Structured Data (Schema.org / JSON-LD) -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@type": "Organization",
      "name": "FINDEAL",
      "legalName": "Findeal Financial Services Private Limited",
      "url": "https://findeal.in",
      "logo": "https://findeal.in/images/findeal-official-logo.jpg",
      "email": "info@findeal.in",
      "telephone": "+91 98002 10503",
      "contactPoint": [
        {
          "@type": "ContactPoint",
          "telephone": "+91 98002 10503",
          "contactType": "customer support",
          "email": "info@findeal.in",
          "areaServed": "IN",
          "availableLanguage": ["English", "Hindi", "Bengali"]
        },
        {
          "@type": "ContactPoint",
          "telephone": "+91 76790 96826",
          "contactType": "customer support",
          "email": "info@findeal.in",
          "areaServed": "IN",
          "availableLanguage": ["English", "Hindi", "Bengali"]
        }
      ]
    }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFFFFF; }
        .findeal-resources-menu {
            left: 50%;
            transform: translateX(-62%);
        }
        @media (min-width: 1280px) {
            .findeal-resources-menu {
                left: 50%;
                transform: translateX(-50%);
            }
        }
        .bg-findeal-navy { background-color: #064A78; }
        .bg-findeal-darknavy { background-color: #032F4F; }
        .bg-findeal-orange { background-color: #F15A24; }
        .bg-findeal-lightblue { background-color: #F4F8FC; }
        .bg-findeal-lightgray { background-color: #F5F7FA; }
        .text-findeal-navy { color: #064A78; }
        .text-findeal-darknavy { color: #032F4F; }
        .text-findeal-orange { color: #F15A24; }
        .border-findeal-navy { border-color: #064A78; }
        .border-findeal-orange { border-color: #F15A24; }
        @media (max-width: 767px) {
            input, select, textarea {
                font-size: 16px !important; /* Prevents auto-zoom in mobile Safari */
            }
            .findeal-footer-bottom-bar {
                padding-bottom: max(6rem, calc(5rem + env(safe-area-inset-bottom, 0px))) !important;
            }
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased flex flex-col min-h-screen" 
      x-data="{ mobileMenuOpen: false }" 
      :class="{ 'overflow-hidden': mobileMenuOpen }"
      x-init="$watch('mobileMenuOpen', val => { if (val) setTimeout(() => { if (window.lucide) lucide.createIcons(); }, 60); })">

    @php
        $headerPhone = \App\Models\Setting::get('header_phone', '+91 98002 10503');
        $headerPhoneSecondary = \App\Models\Setting::get('header_phone_secondary', '+91 76790 96826');
        $headerEmail = \App\Models\Setting::get('header_email', 'info@findeal.in');
        $footerPhone = \App\Models\Setting::get('footer_phone') ?: $headerPhone;
        $footerEmail = \App\Models\Setting::get('footer_email') ?: $headerEmail;
        $topbarAnnouncement = \App\Models\Setting::get('topbar_announcement');
        $headerContactLabel = \App\Models\Setting::get('header_contact_label');
        $copyrightText = \App\Models\Setting::get('copyright_text');
        $mainNavMenuJson = \App\Models\Setting::get('main_nav_menu');
        $mainNavCustomItems = $mainNavMenuJson ? json_decode($mainNavMenuJson, true) : [];
        if (!is_array($mainNavCustomItems)) {
            $mainNavCustomItems = [];
        }
        $topHeaderMenuJson = \App\Models\Setting::get('top_header_menu');
        $topHeaderMenu = $topHeaderMenuJson ? json_decode($topHeaderMenuJson, true) : [
            ['label' => 'About Us', 'url' => route('public.about-us'), 'target' => '_self', 'is_active' => true],
            ['label' => 'Careers', 'url' => route('public.careers'), 'target' => '_self', 'is_active' => true],
            ['label' => 'Contact', 'url' => route('public.contact'), 'target' => '_self', 'is_active' => true],
            ['label' => 'Support', 'url' => route('public.contact'), 'target' => '_self', 'is_active' => true],
        ];
    @endphp

    <!-- Top Utility Header (Not sticky, in normal document flow) -->
    <div class="bg-white py-2 px-4 border-b border-slate-100 hidden sm:block">
        <div class="max-w-7xl mx-auto flex justify-between items-center gap-6 text-xs">
            <div class="hidden lg:flex items-center gap-2 min-w-0">
                @if($topbarAnnouncement)
                    <span class="text-[11px] font-semibold text-[#064A78] truncate">{{ $topbarAnnouncement }}</span>
                @elseif($headerContactLabel)
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">{{ $headerContactLabel }}</span>
                @endif
            </div>
            <div class="flex items-center gap-6 ml-auto">
            <!-- Phone Numbers & Email -->
            <div class="flex items-center gap-3.5 font-bold text-[#032F4F]">
                <a href="tel:{{ preg_replace('/[^\d+]/', '', $headerPhone) }}" class="flex items-center gap-1.5 hover:text-[#F15A24] transition">
                    <i data-lucide="phone" class="w-3.5 h-3.5 fill-[#032F4F] text-[#032F4F]"></i>
                    <span>{{ $headerPhone }}</span>
                </a>
                @if($headerPhoneSecondary)
                    <span class="text-slate-300">|</span>
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $headerPhoneSecondary) }}" class="flex items-center gap-1.5 hover:text-[#F15A24] transition">
                        <i data-lucide="phone" class="w-3.5 h-3.5 text-[#064A78]"></i>
                        <span>{{ $headerPhoneSecondary }}</span>
                    </a>
                @endif
                <span class="text-slate-300">|</span>
                <a href="mailto:{{ $headerEmail }}" class="flex items-center gap-1.5 hover:text-[#F15A24] transition text-slate-600 font-semibold">
                    <i data-lucide="mail" class="w-3.5 h-3.5 text-[#F15A24]"></i>
                    <span>{{ $headerEmail }}</span>
                </a>
            </div>
            <!-- Utility Links -->
            <div class="flex items-center gap-3 text-slate-500 font-semibold text-[11px]">
                @foreach($topHeaderMenu as $idx => $mItem)
                    @if(!isset($mItem['is_active']) || $mItem['is_active'])
                        @if(!$loop->first) <span class="text-slate-300">|</span> @endif
                        <a href="{{ $mItem['url'] }}" target="{{ $mItem['target'] ?? '_self' }}" class="hover:text-[#064A78] transition">{{ $mItem['label'] }}</a>
                    @endif
                @endforeach
            </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header (Sticky at top: 0 with solid white background) -->
    <header class="site-header bg-white border-b border-slate-200 sticky top-0 z-50 shadow-[0_2px_14px_rgba(3,47,79,0.06)]" style="background-color: #FFFFFF; backdrop-filter: none; -webkit-backdrop-filter: none;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20 gap-4">
                
                <!-- Official FINDEAL Logo Asset -->
                <a href="{{ route('home') }}" class="flex items-center shrink-0">
                    <img src="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('site_logo'), 'images/findeal-official-logo.jpg') }}" alt="{{ \App\Models\Setting::get('logo_alt_text', \App\Models\Setting::get('site_name', 'FINDEAL')) }}" class="h-12 sm:h-14 w-auto object-contain">
                </a>

                <!-- Desktop Navigation Menu (Home, About Us, Loans, Calculators, Resources, Company, Contact) -->
                <nav class="hidden lg:flex items-center gap-3.5 xl:gap-5 text-[14px] xl:text-[15px] font-semibold tracking-[-0.01em] text-slate-700">
                    
                    <!-- 1. Home Link -->
                    <a href="{{ route('home') }}" class="hover:text-[#F15A24] py-6 transition-colors duration-150 {{ request()->routeIs('home') ? 'text-[#F15A24] font-bold' : 'text-slate-700' }} whitespace-nowrap">
                        Home
                    </a>

                    <!-- 2. About Us Dropdown (7 Sections) -->
                    <div class="relative group"
                         x-data="{ open: false, timer: null, show() { clearTimeout(this.timer); this.open = true; }, hide() { this.timer = setTimeout(() => this.open = false, 80); } }"
                         @mouseenter="show()" @mouseleave="hide()"
                         @focusin="show()" @focusout="if (!$el.contains($event.relatedTarget)) open = false"
                         @keydown.escape.window="open = false" @click.outside="open = false">
                        <a href="{{ route('public.about-us') }}" :aria-expanded="open" class="flex items-center gap-1 hover:text-[#F15A24] py-6 transition-colors duration-150 {{ request()->routeIs('public.about-us') ? 'text-[#F15A24] font-bold' : 'text-slate-700' }} whitespace-nowrap">
                            About Us <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#F15A24] transition-colors shrink-0"></i>
                        </a>
                        <div x-show="open" x-cloak style="display: none;" class="absolute top-full left-0 w-[min(270px,calc(100vw-32px))] max-h-[calc(100vh-100px)] overflow-y-auto bg-white rounded-2xl shadow-[0_20px_50px_rgba(3,47,79,0.14)] border border-slate-200/80 ring-1 ring-slate-900/5 p-3.5 z-50">
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2 px-1.5">About FINDEAL</h4>
                                <a href="{{ route('public.about-us') }}#about-findeal" class="group/item flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-700 hover:text-[#064A78]">
                                    <i data-lucide="info" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">About FINDEAL</span>
                                </a>
                                <a href="{{ route('public.about-us') }}#company-overview" class="group/item flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-700 hover:text-[#064A78]">
                                    <i data-lucide="building-2" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Company Overview</span>
                                </a>
                                <a href="{{ route('public.about-us') }}#our-journey" class="group/item flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-700 hover:text-[#064A78]">
                                    <i data-lucide="milestone" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Our Journey</span>
                                </a>
                                <a href="{{ route('public.about-us') }}#mission-vision-values" class="group/item flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-700 hover:text-[#064A78]">
                                    <i data-lucide="target" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Mission, Vision &amp; Values</span>
                                </a>
                                <a href="{{ route('public.about-us') }}#why-choose-findeal" class="group/item flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-700 hover:text-[#064A78]">
                                    <i data-lucide="award" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Why Choose FINDEAL</span>
                                </a>
                                <a href="{{ route('public.about-us') }}#leadership-team" class="group/item flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-700 hover:text-[#064A78]">
                                    <i data-lucide="users" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Leadership &amp; Team</span>
                                </a>
                                <a href="{{ route('public.about-us') }}#lending-network" class="group/item flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-700 hover:text-[#064A78]">
                                    <i data-lucide="landmark" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Our Lending Network</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Loans Dropdown (Mega Menu) -->
                    <div class="relative group"
                         x-data="{ open: false, timer: null, show() { clearTimeout(this.timer); this.open = true; }, hide() { this.timer = setTimeout(() => this.open = false, 80); } }"
                         @mouseenter="show()" @mouseleave="hide()"
                         @focusin="show()" @focusout="if (!$el.contains($event.relatedTarget)) open = false"
                         @keydown.escape.window="open = false" @click.outside="open = false">
                        <button type="button" :aria-expanded="open" class="flex items-center gap-1 hover:text-[#F15A24] py-6 transition-colors duration-150 font-semibold text-slate-700 whitespace-nowrap">
                            Loans <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#F15A24] transition-colors shrink-0"></i>
                        </button>
                        <div x-show="open" x-cloak style="display: none;" class="absolute top-full left-0 w-[min(640px,calc(100vw-32px))] max-h-[calc(100vh-100px)] overflow-y-auto bg-white rounded-2xl shadow-[0_20px_50px_rgba(3,47,79,0.14)] border border-slate-200/80 ring-1 ring-slate-900/5 p-5 grid grid-cols-3 gap-5 z-50">
                            
                            <!-- Col 1: Personal & Business -->
                            <div class="space-y-1.5">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Personal & Business</h4>
                                <a href="{{ route('public.product', 'personal-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="wallet" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Salaried Personal Loan</span>
                                </a>
                                <a href="{{ route('public.product', 'business-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="briefcase" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Business Loan</span>
                                </a>
                                <a href="{{ route('public.product', 'commercial-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="building-2" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Commercial Loan</span>
                                </a>
                                <a href="{{ route('public.product', 'msme-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="factory" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">MSME Loan</span>
                                </a>
                                <a href="{{ route('public.product', 'working-capital-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="banknote" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Working Capital</span>
                                </a>
                                <a href="{{ route('public.product', 'professional-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="user-check" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Professional Loan</span>
                                </a>
                                <a href="{{ route('public.product', 'doctor-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="stethoscope" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Doctor Loan</span>
                                </a>
                            </div>

                            <!-- Col 2: Home & Secured Loans -->
                            <div class="space-y-1.5">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Home & Secured</h4>
                                <a href="{{ route('public.product', 'home-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="home" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Home Loan</span>
                                </a>
                                <a href="{{ route('public.product', 'loan-against-property') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="landmark" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Loan Against Property</span>
                                </a>
                                <a href="{{ route('public.product', 'mortgage-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="building" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Mortgage Loan</span>
                                </a>
                                <a href="{{ route('public.product', 'loan-against-securities') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="shield-check" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Loan Against Securities</span>
                                </a>
                            </div>

                            <!-- Col 3: Vehicle Loans -->
                            <div class="space-y-1.5">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Vehicle Loans</h4>
                                <a href="{{ route('public.product', 'car-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="car" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">New Car Loan</span>
                                </a>
                                <a href="{{ route('public.product', 'used-car-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="car" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Used Car Loan</span>
                                </a>
                                <a href="{{ route('public.product', 'commercial-vehicle-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="truck" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Commercial Vehicle</span>
                                </a>
                            </div>

                        </div>
                    </div>

                    <!-- 4. Calculators Dropdown (Single-column Loan EMI Calculators) -->
                    <div class="relative group"
                         x-data="{ open: false, timer: null, show() { clearTimeout(this.timer); this.open = true; }, hide() { this.timer = setTimeout(() => this.open = false, 80); } }"
                         @mouseenter="show()" @mouseleave="hide()"
                         @focusin="show()" @focusout="if (!$el.contains($event.relatedTarget)) open = false"
                         @keydown.escape.window="open = false" @click.outside="open = false">
                        <a href="{{ route('public.calculators') }}" :aria-expanded="open" class="flex items-center gap-1 hover:text-[#F15A24] py-6 transition-colors duration-150 font-semibold text-slate-700 whitespace-nowrap">
                            Calculators <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#F15A24] transition-colors shrink-0"></i>
                        </a>
                        <div x-show="open" x-cloak style="display: none;" class="absolute top-full left-0 w-[min(280px,calc(100vw-32px))] max-h-[calc(100vh-100px)] overflow-y-auto bg-white rounded-2xl shadow-[0_20px_50px_rgba(3,47,79,0.14)] border border-slate-200/80 ring-1 ring-slate-900/5 p-4 z-50">
                            
                            <!-- Loan EMI Calculators -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Loan EMI Calculators</h4>
                                <a href="{{ route('public.calculators', 'personal-loan-emi') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="calculator" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Salaried Personal Loan EMI</span>
                                </a>
                                <a href="{{ route('public.calculators', 'home-loan-emi') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="calculator" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Home Loan EMI</span>
                                </a>
                                <a href="{{ route('public.calculators', 'business-loan-emi') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="calculator" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Business Loan EMI</span>
                                </a>
                                <a href="{{ route('public.calculators', 'car-loan-emi') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="calculator" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Car Loan EMI</span>
                                </a>
                                <a href="{{ route('public.calculators', 'lap-emi') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="calculator" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Property Loan EMI</span>
                                </a>
                            </div>

                        </div>
                    </div>

                    <!-- 5. Resources Dropdown (Horizontally centered from frame 0, zero jump or overflow) -->
                    <div class="relative group"
                         x-data="{ open: false, timer: null, show() { clearTimeout(this.timer); this.open = true; }, hide() { this.timer = setTimeout(() => this.open = false, 80); } }"
                         @mouseenter="show()" @mouseleave="hide()"
                         @focusin="show()" @focusout="if (!$el.contains($event.relatedTarget)) open = false"
                         @keydown.escape.window="open = false" @click.outside="open = false">
                        <a href="{{ route('public.resources') }}" :aria-expanded="open" class="flex items-center gap-1 hover:text-[#F15A24] py-6 transition-colors duration-150 font-semibold text-slate-700 whitespace-nowrap">
                            Resources <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#F15A24] transition-colors shrink-0"></i>
                        </a>
                        <div x-show="open" x-cloak style="display: none;" class="findeal-resources-menu absolute top-full w-[min(600px,calc(100vw-32px))] max-h-[calc(100vh-100px)] overflow-y-auto bg-white rounded-2xl shadow-[0_20px_50px_rgba(3,47,79,0.14)] border border-slate-200/80 ring-1 ring-slate-900/5 p-5 grid grid-cols-3 gap-5 z-50">
                            
                            <!-- Col 1: Learning Guides -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Financial Learning</h4>
                                <a href="{{ route('public.resources', 'financial-guides') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="book-open" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Financial Guides</span>
                                </a>
                                <a href="{{ route('public.resources', 'loan-guides') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="file-text" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Loan Guides</span>
                                </a>
                                <a href="{{ route('public.resources', 'personal-finance') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="wallet" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Personal Finance</span>
                                </a>
                            </div>

                            <!-- Col 2: Articles & Info -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Articles & Info</h4>
                                <a href="{{ route('public.resources', 'articles') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="newspaper" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Latest Articles</span>
                                </a>
                                <a href="{{ route('public.resources', 'news') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="trending-up" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Financial News</span>
                                </a>
                                <a href="{{ route('public.resources', 'credit-score-guide') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="bar-chart" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Credit Score Guide</span>
                                </a>
                                <a href="{{ route('public.resources', 'glossary') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="book-marked" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Financial Glossary</span>
                                </a>
                                <a href="{{ route('public.resources', 'document-checklist') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="check-square" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Documents Checklist</span>
                                </a>
                            </div>

                            <!-- Col 3: Support & FAQs -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Help & Support</h4>
                                <a href="{{ route('public.resources', 'faqs') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="help-circle" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">FAQs</span>
                                </a>
                                <a href="{{ route('public.contact') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="headset" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Customer Support</span>
                                </a>

                                <div class="pt-3 border-t border-slate-100">
                                    <a href="{{ route('public.resources') }}" class="flex items-center justify-center p-2 rounded-xl bg-[#032F4F] text-white font-semibold text-xs hover:bg-[#064A78] transition">
                                        Resource Hub
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- 6. TOP-LEVEL COMPANY MENU (2 Clean Columns: Partnerships & Careers/Media — About Us is separate) -->
                    <div class="relative group"
                         x-data="{ open: false, timer: null, show() { clearTimeout(this.timer); this.open = true; }, hide() { this.timer = setTimeout(() => this.open = false, 80); } }"
                         @mouseenter="show()" @mouseleave="hide()"
                         @focusin="show()" @focusout="if (!$el.contains($event.relatedTarget)) open = false"
                         @keydown.escape.window="open = false" @click.outside="open = false">
                        <a href="{{ route('public.partner-with-us') }}" :aria-expanded="open" class="flex items-center gap-1 hover:text-[#F15A24] py-6 transition-colors duration-150 font-semibold text-slate-700 whitespace-nowrap">
                            Company <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#F15A24] transition-colors shrink-0"></i>
                        </a>
                        <div x-show="open" x-cloak style="display: none;" class="absolute top-full right-0 left-auto w-[min(460px,calc(100vw-32px))] max-h-[calc(100vh-100px)] overflow-y-auto bg-white rounded-2xl shadow-[0_20px_50px_rgba(3,47,79,0.14)] border border-slate-200/80 ring-1 ring-slate-900/5 p-5 grid grid-cols-2 gap-5 z-50">
                            
                            <!-- Section 1: BUSINESS & PARTNERSHIPS -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2 flex items-center gap-1.5">
                                    <i data-lucide="handshake" class="w-3.5 h-3.5 text-[#F15A24]"></i> Partnerships
                                </h4>
                                <a href="{{ route('public.partner-with-us') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="handshake" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Partner With FINDEAL</span>
                                </a>
                                <a href="{{ route('public.become-loan-dsa') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="user-check" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Become a FINDEAL Partner</span>
                                </a>
                                <a href="{{ route('register') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="user-plus" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Partner Registration</span>
                                </a>
                                <a href="{{ route('public.lending-partners') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="building" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Lending Partners</span>
                                </a>
                                <a href="{{ route('public.business-enquiry') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="briefcase" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Business Enquiry</span>
                                </a>
                            </div>

                            <!-- Section 2: CAREERS & MEDIA -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2 flex items-center gap-1.5">
                                    <i data-lucide="newspaper" class="w-3.5 h-3.5 text-[#F15A24]"></i> Careers & Media
                                </h4>
                                <a href="{{ route('public.careers') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="briefcase" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Careers</span>
                                </a>
                                <a href="{{ route('public.news-updates') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="newspaper" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">News & Updates</span>
                                </a>
                                <a href="{{ route('public.media-press') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="megaphone" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Media & Press</span>
                                </a>
                            </div>

                        </div>
                    </div>

                    <!-- 7. Single Top-Level Contact link -->
                    <a href="{{ route('public.contact') }}" class="hover:text-[#F15A24] py-6 transition-colors duration-150 font-semibold {{ request()->routeIs('public.contact') ? 'text-[#F15A24] font-bold' : 'text-slate-700' }} whitespace-nowrap">
                        Contact
                    </a>

                    @foreach($mainNavCustomItems as $navCustom)
                        @if(!empty($navCustom['label']) && !empty($navCustom['url']) && (!isset($navCustom['is_active']) || $navCustom['is_active']))
                            <a href="{{ $navCustom['url'] }}" target="{{ $navCustom['target'] ?? '_self' }}" class="hover:text-[#F15A24] py-6 transition-colors duration-150 font-semibold text-slate-700 whitespace-nowrap">
                                {{ $navCustom['label'] }}
                            </a>
                        @endif
                    @endforeach

                </nav>

                <!-- Auth / CTA Actions -->
                <div class="hidden sm:flex items-center gap-2.5 shrink-0">
                    @auth
                        @if(Auth::user()->isSuperAdmin() || Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-lg bg-[#032F4F] text-white font-bold text-xs hover:bg-[#064A78] transition flex items-center gap-2">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Admin Panel
                            </a>
                        @elseif(Auth::user()->isEmployee())
                            <a href="{{ route('employee.dashboard') }}" class="px-5 py-2.5 rounded-lg bg-[#032F4F] text-white font-bold text-xs hover:bg-[#064A78] transition flex items-center gap-2">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Employee Portal
                            </a>
                        @elseif(Auth::user()->isPartner())
                            <a href="{{ route('partner.dashboard') }}" class="px-5 py-2.5 rounded-lg bg-[#032F4F] text-white font-bold text-xs hover:bg-[#064A78] transition flex items-center gap-2">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Partner Portal
                            </a>
                        @else
                            <a href="{{ route('customer.dashboard') }}" class="px-5 py-2.5 rounded-lg bg-[#032F4F] text-white font-bold text-xs hover:bg-[#064A78] transition flex items-center gap-2">
                                <i data-lucide="user" class="w-4 h-4"></i> My Dashboard
                            </a>
                        @endif
                    @else
                        <!-- Login: White background, Navy border, Navy text -->
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl border-[1.5px] border-[#064A78] text-[#064A78] font-bold text-xs tracking-wide hover:bg-[#F4F8FC] transition whitespace-nowrap">Login</a>
                        <!-- Apply Now: FINDEAL Orange background, White text -->
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-[#F15A24] hover:bg-[#df4d19] text-white font-bold text-xs tracking-wide shadow-sm hover:shadow-md transition whitespace-nowrap">Apply Now</a>
                    @endauth
                </div>

                <!-- Mobile menu toggle and quick action buttons (44px touch targets) -->
                <div class="flex items-center gap-1 lg:hidden">
                    <a href="tel:+919800210503" 
                       class="min-w-[44px] min-h-[44px] flex items-center justify-center p-2 rounded-xl text-[#064A78] hover:bg-slate-100 transition focus:outline-none" 
                       aria-label="Call FINDEAL Support"
                       title="Call Support">
                        <i data-lucide="phone" class="w-5 h-5"></i>
                    </a>
                    <a href="{{ route('login') }}" 
                       class="min-w-[44px] min-h-[44px] flex items-center justify-center p-2 rounded-xl text-slate-700 hover:bg-slate-100 transition focus:outline-none" 
                       aria-label="User Login"
                       title="Sign In">
                        <i data-lucide="user" class="w-5 h-5"></i>
                    </a>
                    <button @click="mobileMenuOpen = !mobileMenuOpen" 
                            :aria-expanded="mobileMenuOpen" 
                            aria-controls="mobile-navigation-menu"
                            aria-label="Toggle Navigation Menu"
                            class="min-w-[44px] min-h-[44px] flex items-center justify-center p-2 rounded-xl text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[#064A78] transition">
                        <i data-lucide="menu" class="w-6 h-6" x-show="!mobileMenuOpen"></i>
                        <i data-lucide="x" class="w-6 h-6 text-[#F15A24]" x-show="mobileMenuOpen" style="display: none;"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Drawer Backdrop Overlay (Closes drawer on tap, visual dimming) -->
    <div x-show="mobileMenuOpen" 
         x-transition.opacity.duration.300ms
         @click="mobileMenuOpen = false"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-[60] lg:hidden"
         style="display: none;"></div>

    <!-- Mobile Navigation Drawer (Properly Structured Flex Column Layout) -->
    <div id="mobile-navigation-menu" 
         x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="translate-x-full"
         class="fixed inset-y-0 right-0 w-full max-w-sm sm:max-w-md bg-white z-[70] lg:hidden flex flex-col shadow-2xl border-l border-slate-200 h-full max-h-screen select-none"
         style="display: none;">

        <!-- 1. Drawer Top Header: Logo, Phone, Login/User, and Close Button -->
        <div class="h-16 px-4 border-b border-slate-100 flex items-center justify-between shrink-0 bg-white">
            <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="flex items-center">
                <img src="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('site_logo'), 'images/findeal-official-logo.jpg') }}" alt="{{ \App\Models\Setting::get('logo_alt_text', 'FINDEAL') }}" class="h-10 w-auto object-contain">
            </a>
            
            <div class="flex items-center gap-1.5">
                <a href="tel:+919800210503" 
                   class="min-w-[40px] min-h-[40px] flex items-center justify-center p-2 rounded-xl text-[#064A78] hover:bg-[#F4F8FC] transition"
                   title="Call Support">
                    <i data-lucide="phone" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('login') }}" 
                   class="min-w-[40px] min-h-[40px] flex items-center justify-center p-2 rounded-xl text-slate-700 hover:bg-[#F4F8FC] transition"
                   title="Login">
                    <i data-lucide="user" class="w-4 h-4"></i>
                </a>
                <button @click="mobileMenuOpen = false" 
                        class="min-w-[44px] min-h-[44px] flex items-center justify-center p-2 text-slate-500 hover:text-slate-900 rounded-xl hover:bg-slate-100 transition focus:outline-none"
                        aria-label="Close navigation menu">
                    <i data-lucide="x" class="w-6 h-6 text-[#F15A24]"></i>
                </button>
            </div>
        </div>

        <!-- 2. Middle Scrollable Navigation Links (Independent Scroll) -->
        <div class="flex-1 overflow-y-auto px-4 py-3 space-y-2 no-scrollbar"
             style="scrollbar-width: thin; scrollbar-color: #E2E8F0 transparent;">
            
            <!-- Home -->
            <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 py-2.5 px-3 rounded-xl font-bold text-slate-800 hover:bg-[#F4F8FC] hover:text-[#064A78] transition border-b border-slate-100">
                <i data-lucide="home" class="w-4 h-4 text-[#064A78]"></i> Home
            </a>

            <!-- 2. About Us Expandable Submenu (7 Sections) -->
            <div x-data="{ open: false }" class="border-b border-slate-100 pb-2">
                <div class="flex justify-between items-center py-2 px-3 rounded-xl hover:bg-[#F4F8FC] transition">
                    <a href="{{ route('public.about-us') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 font-bold text-slate-800 hover:text-[#064A78] text-sm">
                        <i data-lucide="info" class="w-4 h-4 text-[#064A78]"></i> About Us
                    </a>
                    <button @click="open = !open" 
                            :aria-expanded="open"
                            aria-label="Toggle About Us Submenu"
                            class="p-1 text-slate-500 hover:text-[#F15A24] focus:outline-none">
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180 text-[#F15A24]': open }"></i>
                    </button>
                </div>
                <div x-show="open" x-transition class="pl-8 pt-1.5 pb-1 space-y-1.5 text-xs font-medium text-slate-700">
                    <a href="{{ route('public.about-us') }}#about-findeal" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">About FINDEAL</a>
                    <a href="{{ route('public.about-us') }}#company-overview" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Company Overview</a>
                    <a href="{{ route('public.about-us') }}#our-journey" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Our Journey</a>
                    <a href="{{ route('public.about-us') }}#mission-vision-values" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Mission, Vision &amp; Values</a>
                    <a href="{{ route('public.about-us') }}#why-choose-findeal" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Why Choose FINDEAL</a>
                    <a href="{{ route('public.about-us') }}#leadership-team" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Leadership &amp; Team</a>
                    <a href="{{ route('public.about-us') }}#lending-network" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Our Lending Network</a>
                </div>
            </div>
            
            <!-- 1. Loans Expandable Submenu -->
            <div x-data="{ open: false }" class="border-b border-slate-100 pb-2">
                <div class="flex justify-between items-center py-2 px-3 rounded-xl hover:bg-[#F4F8FC] transition">
                    <a href="{{ route('public.compare') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 font-bold text-slate-800 hover:text-[#064A78] text-sm">
                        <i data-lucide="wallet" class="w-4 h-4 text-[#064A78]"></i> Loans
                    </a>
                    <button @click="open = !open" 
                            :aria-expanded="open"
                            aria-label="Toggle Loans Submenu"
                            class="p-1 text-slate-500 hover:text-[#F15A24] focus:outline-none">
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180 text-[#F15A24]': open }"></i>
                    </button>
                </div>
                <div x-show="open" x-transition class="pl-8 pt-1.5 pb-1 space-y-1.5 text-xs font-medium text-slate-700">
                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider pt-1">Personal & Business</div>
                    <a href="{{ route('public.product', 'personal-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Salaried Personal Loan</a>
                    <a href="{{ route('public.product', 'business-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Business Loan</a>
                    <a href="{{ route('public.product', 'commercial-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Commercial Loan</a>
                    <a href="{{ route('public.product', 'msme-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">MSME Loan</a>
                    <a href="{{ route('public.product', 'working-capital-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Working Capital Loan</a>
                    <a href="{{ route('public.product', 'professional-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Professional Loan</a>
                    <a href="{{ route('public.product', 'doctor-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Doctor Loan</a>

                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider pt-2 border-t border-slate-100">Home & Secured</div>
                    <a href="{{ route('public.product', 'home-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Home Loan</a>
                    <a href="{{ route('public.product', 'loan-against-property') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Loan Against Property</a>
                    <a href="{{ route('public.product', 'mortgage-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Mortgage Loan</a>
                    <a href="{{ route('public.product', 'loan-against-securities') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Loan Against Securities</a>

                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider pt-2 border-t border-slate-100">Vehicle Loans</div>
                    <a href="{{ route('public.product', 'car-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">New Car Loan</a>
                    <a href="{{ route('public.product', 'used-car-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Used Car Loan</a>
                    <a href="{{ route('public.product', 'commercial-vehicle-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Commercial Vehicle</a>
                </div>
            </div>

            <!-- 2. Calculators Expandable Submenu -->
            <div x-data="{ open: false }" class="border-b border-slate-100 pb-2">
                <div class="flex justify-between items-center py-2 px-3 rounded-xl hover:bg-[#F4F8FC] transition">
                    <a href="{{ route('public.calculators') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 font-bold text-slate-800 hover:text-[#064A78] text-sm">
                        <i data-lucide="calculator" class="w-4 h-4 text-[#064A78]"></i> Calculators
                    </a>
                    <button @click="open = !open" 
                            :aria-expanded="open"
                            aria-label="Toggle Calculators Submenu"
                            class="p-1 text-slate-500 hover:text-[#F15A24] focus:outline-none">
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180 text-[#F15A24]': open }"></i>
                    </button>
                </div>
                <div x-show="open" x-transition class="pl-8 pt-1.5 pb-1 space-y-1.5 text-xs font-medium text-slate-700">
                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider">Loan EMI Calculators</div>
                    <a href="{{ route('public.calculators', 'personal-loan-emi') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Salaried Personal Loan EMI</a>
                    <a href="{{ route('public.calculators', 'home-loan-emi') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Home Loan EMI</a>
                    <a href="{{ route('public.calculators', 'business-loan-emi') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Business Loan EMI</a>
                    <a href="{{ route('public.calculators', 'car-loan-emi') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Car Loan EMI</a>
                    <a href="{{ route('public.calculators', 'lap-emi') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Property Loan EMI</a>
                </div>
            </div>

            <!-- 5. Resources Expandable Submenu -->
            <div x-data="{ open: false }" class="border-b border-slate-100 pb-2">
                <div class="flex justify-between items-center py-2 px-3 rounded-xl hover:bg-[#F4F8FC] transition">
                    <a href="{{ route('public.resources') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 font-bold text-slate-800 hover:text-[#064A78] text-sm">
                        <i data-lucide="book-open" class="w-4 h-4 text-[#064A78]"></i> Resources
                    </a>
                    <button @click="open = !open" 
                            :aria-expanded="open"
                            aria-label="Toggle Resources Submenu"
                            class="p-1 text-slate-500 hover:text-[#F15A24] focus:outline-none">
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180 text-[#F15A24]': open }"></i>
                    </button>
                </div>
                <div x-show="open" x-transition class="pl-8 pt-1.5 pb-1 space-y-1.5 text-xs font-medium text-slate-700">
                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider">Financial Learning</div>
                    <a href="{{ route('public.resources', 'financial-guides') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Financial Guides</a>
                    <a href="{{ route('public.resources', 'loan-guides') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Loan Guides</a>
                    <a href="{{ route('public.resources', 'personal-finance') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Personal Finance</a>

                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider pt-2 border-t border-slate-100">Articles & Info</div>
                    <a href="{{ route('public.resources', 'articles') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Latest Articles</a>
                    <a href="{{ route('public.resources', 'news') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Financial News</a>
                    <a href="{{ route('public.resources', 'credit-score-guide') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Credit Score Guide</a>
                    <a href="{{ route('public.resources', 'faqs') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">FAQs & Help Center</a>

                    <div class="pt-2 border-t border-slate-100">
                        <a href="{{ route('public.resources') }}" @click="mobileMenuOpen = false" class="block py-1 text-[#064A78] font-bold">Resource Hub &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- 6. Mobile Company Menu (Partnerships & Careers/Media — About Us is separate) -->
            <div x-data="{ open: false }" class="border-b border-slate-100 pb-2">
                <div class="flex justify-between items-center py-2 px-3 rounded-xl hover:bg-[#F4F8FC] transition">
                    <a href="{{ route('public.partner-with-us') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 font-bold text-slate-800 hover:text-[#064A78] text-sm">
                        <i data-lucide="building-2" class="w-4 h-4 text-[#064A78]"></i> Company
                    </a>
                    <button @click="open = !open" 
                            :aria-expanded="open"
                            aria-label="Toggle Company Submenu"
                            class="p-1 text-slate-500 hover:text-[#F15A24] focus:outline-none">
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180 text-[#F15A24]': open }"></i>
                    </button>
                </div>
                <div x-show="open" x-transition class="pl-8 pt-1.5 pb-1 space-y-1.5 text-xs font-medium text-slate-700">
                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider">Partnerships</div>
                    <a href="{{ route('public.partner-with-us') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Partner With FINDEAL</a>
                    <a href="{{ route('public.become-loan-dsa') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Become a FINDEAL Partner</a>
                    <a href="{{ route('register') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Partner Registration</a>
                    <a href="{{ route('public.lending-partners') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Lending Partners</a>
                    <a href="{{ route('public.business-enquiry') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Business Enquiry</a>

                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider pt-2 border-t border-slate-100">Careers & Media</div>
                    <a href="{{ route('public.careers') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Careers</a>
                    <a href="{{ route('public.news-updates') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">News & Updates</a>
                    <a href="{{ route('public.media-press') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Media & Press</a>
                </div>
            </div>

            <!-- Shortcut links & Contact -->
            <a href="{{ route('public.become-loan-dsa') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 py-2.5 px-3 rounded-xl font-bold text-slate-800 hover:bg-[#F4F8FC] hover:text-[#064A78] transition border-b border-slate-100">
                <i data-lucide="users" class="w-4 h-4 text-[#064A78]"></i> FINDEAL Partner Program
            </a>
            <a href="{{ route('public.contact') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 py-2.5 px-3 rounded-xl font-bold text-slate-800 hover:bg-[#F4F8FC] hover:text-[#064A78] transition">
                <i data-lucide="phone" class="w-4 h-4 text-[#064A78]"></i> Contact Us
            </a>

            <!-- Extra clearance at the end of scrollable content -->
            <div class="h-4"></div>
        </div>

        <!-- 3. Dedicated Bottom Action Area (Always visible, pinned to bottom of drawer) -->
        <div class="p-4 border-t border-slate-100 bg-white shrink-0 space-y-2 shadow-[0_-4px_16px_rgba(0,0,0,0.04)]"
             style="padding-bottom: max(1rem, env(safe-area-inset-bottom, 16px));">
            @auth
                <div class="flex items-center gap-2">
                    @if(Auth::user()->isSuperAdmin() || Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" @click="mobileMenuOpen = false" class="flex-1 min-h-[44px] flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-[#032F4F] text-white font-bold text-xs uppercase tracking-wider transition truncate">
                            <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i> Admin Panel
                        </a>
                    @elseif(Auth::user()->isEmployee())
                        <a href="{{ route('employee.dashboard') }}" @click="mobileMenuOpen = false" class="flex-1 min-h-[44px] flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-[#032F4F] text-white font-bold text-xs uppercase tracking-wider transition truncate">
                            <i data-lucide="briefcase" class="w-4 h-4 shrink-0"></i> Staff Portal
                        </a>
                    @elseif(Auth::user()->isPartner())
                        <a href="{{ route('partner.dashboard') }}" @click="mobileMenuOpen = false" class="flex-1 min-h-[44px] flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-[#032F4F] text-white font-bold text-xs uppercase tracking-wider transition truncate">
                            <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i> Partner Portal
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" @click="mobileMenuOpen = false" class="flex-1 min-h-[44px] flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-[#032F4F] text-white font-bold text-xs uppercase tracking-wider transition truncate">
                            <i data-lucide="user" class="w-4 h-4 shrink-0"></i> My Dashboard
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="min-h-[44px] min-w-[44px] flex items-center justify-center p-2 rounded-xl text-rose-600 bg-rose-50 hover:bg-rose-100 transition" title="Sign Out">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            @else
                <div class="grid grid-cols-2 gap-2.5">
                    <a href="{{ route('login') }}" @click="mobileMenuOpen = false" 
                       class="min-h-[44px] flex items-center justify-center py-2.5 px-4 rounded-xl border-2 border-[#064A78] text-[#064A78] font-black text-xs hover:bg-[#F4F8FC] active:scale-95 transition text-center">
                        Login
                    </a>
                    <a href="{{ route('register') }}" @click="mobileMenuOpen = false" 
                       class="min-h-[44px] flex items-center justify-center py-2.5 px-4 rounded-xl bg-[#F15A24] text-white font-black text-xs shadow-xs hover:bg-orange-600 active:scale-95 transition text-center">
                        Apply Now
                    </a>
                </div>
            @endauth
        </div>
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @if(session('success'))
            <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-800 py-3 px-4 text-center text-sm font-semibold flex items-center justify-center gap-2">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border-b border-rose-200 text-rose-800 py-3 px-4 text-center text-sm font-semibold flex items-center justify-center gap-2">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

            <!-- FINDEAL Exact Reference Footer (Deep Navy #031B2C - 5 Columns, No Newsletter, Exact Reference Layout) -->
    <style>
        .findeal-final-footer-grid {
            width: 100%;
        }
        @media (min-width: 1024px) {
            .findeal-final-footer-grid {
                display: grid !important;
                grid-template-columns: 28% 22% 22% 28% !important;
                gap: 0 !important;
                align-items: stretch !important;
            }
            .findeal-mobile-final-footer {
                display: none !important;
            }
            .col-brand {
                padding-right: 28px !important;
            }
            .col-loans {
                padding-left: 24px !important;
                padding-right: 20px !important;
                border-left: 1px solid rgba(255, 255, 255, 0.08) !important;
            }
            .col-company {
                padding-left: 24px !important;
                padding-right: 20px !important;
                border-left: 1px solid rgba(255, 255, 255, 0.08) !important;
            }
            .col-contact {
                padding-left: 24px !important;
                border-left: 1px solid rgba(255, 255, 255, 0.08) !important;
            }
        }
        @media (min-width: 768px) and (max-width: 1023px) {
            .findeal-final-footer-grid {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 32px !important;
            }
            .findeal-mobile-final-footer {
                display: none !important;
            }
            .col-brand, .col-loans, .col-company, .col-contact {
                padding: 0 !important;
                border-left: none !important;
            }
        }
        @media (max-width: 767px) {
            .findeal-final-footer-grid {
                display: none !important;
            }
            .findeal-mobile-final-footer {
                display: block !important;
            }
        }
    </style>
    <footer class="bg-[#031B2C] text-[#A9C0D4] pt-12 pb-0 text-xs relative overflow-hidden">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- DESKTOP / TABLET FOOTER GRID (EXACTLY 5 INDEPENDENT SIBLING COLUMNS) -->
            <div class="findeal-final-footer-grid pb-10">
                
                <!-- COLUMN 1 — BRAND & SOCIAL MEDIA (~23%) -->
                <div class="col-brand flex flex-col justify-between">
                    <div>
                        <div class="mb-4">
                            <div class="bg-white rounded-md px-2.5 py-1.5 inline-block shadow-xs border border-slate-200/20">
                                <img src="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('footer_logo') ?: \App\Models\Setting::get('site_logo'), 'images/findeal-official-logo.jpg') }}" alt="{{ \App\Models\Setting::get('logo_alt_text', 'FINDEAL Logo') }}" class="h-8 w-auto object-contain">
                            </div>
                        </div>
                        <p class="text-[#A9C0D4] text-xs leading-relaxed font-normal">
                            {{ \App\Models\Setting::get('footer_description', 'FINDEAL is a financial product discovery and assistance platform helping individuals and businesses explore loan options, eligibility criteria, documentation, and partner opportunities.') }}
                        </p>
                    </div>

                    <div class="pt-5 mt-4 border-t border-slate-800/80">
                        <span class="text-white font-bold block text-xs tracking-wider mb-3">CONNECT WITH US:</span>
                        <div class="flex items-center gap-2.5 text-white">
                            <a href="{{ \App\Models\Setting::get('social_facebook', 'https://facebook.com/findeal') }}" target="_blank" rel="noopener noreferrer" aria-label="FINDEAL Facebook" title="Facebook" class="w-8 h-8 rounded-full border border-slate-700 bg-slate-900/60 flex items-center justify-center hover:bg-[#F4511E] hover:border-[#F4511E] text-slate-300 hover:text-white transition-all duration-200">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="{{ \App\Models\Setting::get('social_instagram', 'https://instagram.com/findeal') }}" target="_blank" rel="noopener noreferrer" aria-label="FINDEAL Instagram" title="Instagram" class="w-8 h-8 rounded-full border border-slate-700 bg-slate-900/60 flex items-center justify-center hover:bg-[#F4511E] hover:border-[#F4511E] text-slate-300 hover:text-white transition-all duration-200">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="{{ \App\Models\Setting::get('social_linkedin', 'https://linkedin.com/company/findeal') }}" target="_blank" rel="noopener noreferrer" aria-label="FINDEAL LinkedIn" title="LinkedIn" class="w-8 h-8 rounded-full border border-slate-700 bg-slate-900/60 flex items-center justify-center hover:bg-[#F4511E] hover:border-[#F4511E] text-slate-300 hover:text-white transition-all duration-200">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                            <a href="{{ \App\Models\Setting::get('social_twitter', 'https://x.com/findeal') }}" target="_blank" rel="noopener noreferrer" aria-label="FINDEAL X Twitter" title="X (Twitter)" class="w-8 h-8 rounded-full border border-slate-700 bg-slate-900/60 flex items-center justify-center hover:bg-[#F4511E] hover:border-[#F4511E] text-slate-300 hover:text-white transition-all duration-200">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                            <a href="{{ \App\Models\Setting::get('social_youtube', 'https://youtube.com/@findeal') }}" target="_blank" rel="noopener noreferrer" aria-label="FINDEAL YouTube" title="YouTube" class="w-8 h-8 rounded-full border border-slate-700 bg-slate-900/60 flex items-center justify-center hover:bg-[#F4511E] hover:border-[#F4511E] text-slate-300 hover:text-white transition-all duration-200">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- COLUMN 2 — LOANS (~17%) -->
                <div class="col-loans">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-1.5 h-4 bg-[#F4511E] rounded-full"></div>
                        <i data-lucide="layers" class="w-4 h-4 text-[#19B8F2]"></i>
                        <h4 class="text-white font-bold text-sm tracking-wide">Loans</h4>
                    </div>
                    <ul class="space-y-2 text-xs">
                        <li>
                            <a href="{{ route('public.product', 'personal-loan') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Salaried Personal Loan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.product', 'home-loan') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Home Loan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.product', 'business-loan') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Business Loan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.product', 'car-loan') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Car Loan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.product', 'loan-against-property') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Loan Against Property</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.product', 'gold-loan') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Gold Loan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.product', 'education-loan') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Education Loan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.product', 'personal-loan') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>All Loan Products</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.compare') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Compare Loans</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- COLUMN 3 — COMPANY -->
                <div class="col-company">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-1.5 h-4 bg-[#F4511E] rounded-full"></div>
                        <i data-lucide="building-2" class="w-4 h-4 text-[#19B8F2]"></i>
                        <h4 class="text-white font-bold text-sm tracking-wide">Company</h4>
                    </div>
                    <ul class="space-y-2 text-xs">
                        <li>
                            <a href="{{ route('public.about-us') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>About Us</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.mission-vision') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Mission & Vision</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.why-choose-us') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Why Choose FINDEAL</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.team') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Our Team</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.lending-partners') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Lending Partners</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.partner-with-us') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Partner With Us</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.careers') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Careers</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.contact') }}" class="group flex items-center gap-2 text-[#A9C0D4] hover:text-white transition">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500 group-hover:text-[#F4511E] transition shrink-0"></i>
                                <span>Contact Us</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- COLUMN 5 — STAY FINANCIALLY INFORMED & CONTACT (~22%) -->
                <div class="col-contact">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-1.5 h-4 bg-[#F4511E] rounded-full"></div>
                        <i data-lucide="send" class="w-4 h-4 text-[#19B8F2]"></i>
                        <h4 class="text-white font-bold text-sm tracking-wide">Stay Financially Informed</h4>
                    </div>
                    <p class="text-[#A9C0D4] text-xs leading-relaxed mb-3">
                        Get useful financial insights, guides and updates.
                    </p>

                    <!-- Subtle Horizontal Divider -->
                    <div class="border-t border-slate-800/80 my-3.5"></div>

                    <!-- Contact Details with Cyan Icons -->
                    <div class="space-y-3 text-xs">
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="phone" class="w-4 h-4 text-[#19B8F2] shrink-0 mt-0.5"></i>
                            <div class="space-y-1">
                                <span class="text-white font-bold block text-[10px] uppercase tracking-wider mb-0.5">PHONE:</span>
                                <a href="tel:+919800210503" class="text-xs text-[#A9C0D4] hover:text-[#F4511E] transition font-bold block">
                                    +91 98002 10503
                                </a>
                                <a href="tel:+917679096826" class="text-xs text-[#A9C0D4] hover:text-[#F4511E] transition font-bold block">
                                    +91 76790 96826
                                </a>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="mail" class="w-4 h-4 text-[#19B8F2] shrink-0"></i>
                            <div>
                                <span class="text-white font-bold block text-[10px] uppercase tracking-wider mb-0.5">EMAIL:</span>
                                <a href="mailto:info@findeal.in" class="text-xs text-[#A9C0D4] hover:text-[#F4511E] transition block">
                                    info@findeal.in
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- MOBILE STACKED FOOTER (Visible on screens smaller than md) -->
            <div class="findeal-mobile-final-footer space-y-6 pb-8">
                
                <!-- Section 1 Mobile: Brand & Connect With Us -->
                <div class="space-y-4 border-b border-slate-800/80 pb-5">
                    <div class="bg-white rounded-md px-2.5 py-1.5 inline-block shadow-xs border border-slate-200/20">
                        <img src="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('footer_logo') ?: \App\Models\Setting::get('site_logo'), 'images/findeal-official-logo.jpg') }}" alt="{{ \App\Models\Setting::get('logo_alt_text', 'FINDEAL Logo') }}" class="h-8 w-auto object-contain">
                    </div>
                    <p class="text-[#A9C0D4] text-xs leading-relaxed font-normal">
                        {{ \App\Models\Setting::get('footer_description', 'FINDEAL is a financial product discovery and assistance platform helping individuals and businesses explore loan options, eligibility criteria, documentation, and partner opportunities.') }}
                    </p>
                    <div class="pt-2 border-t border-slate-800/80">
                        <span class="text-white font-bold block text-xs tracking-wider mb-2.5">CONNECT WITH US:</span>
                        <div class="flex items-center gap-2.5 text-white">
                            <a href="{{ \App\Models\Setting::get('social_facebook', 'https://facebook.com/findeal') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-8 h-8 rounded-full border border-slate-700 bg-slate-900/60 flex items-center justify-center text-slate-300 hover:text-white hover:bg-[#F4511E] hover:border-[#F4511E] transition">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="{{ \App\Models\Setting::get('social_instagram', 'https://instagram.com/findeal') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-8 h-8 rounded-full border border-slate-700 bg-slate-900/60 flex items-center justify-center text-slate-300 hover:text-white hover:bg-[#F4511E] hover:border-[#F4511E] transition">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="{{ \App\Models\Setting::get('social_linkedin', 'https://linkedin.com/company/findeal') }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="w-8 h-8 rounded-full border border-slate-700 bg-slate-900/60 flex items-center justify-center text-slate-300 hover:text-white hover:bg-[#F4511E] hover:border-[#F4511E] transition">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                            <a href="{{ \App\Models\Setting::get('social_twitter', 'https://x.com/findeal') }}" target="_blank" rel="noopener noreferrer" aria-label="X Twitter" class="w-8 h-8 rounded-full border border-slate-700 bg-slate-900/60 flex items-center justify-center text-slate-300 hover:text-white hover:bg-[#F4511E] hover:border-[#F4511E] transition">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                            <a href="{{ \App\Models\Setting::get('social_youtube', 'https://youtube.com/@findeal') }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-8 h-8 rounded-full border border-slate-700 bg-slate-900/60 flex items-center justify-center text-slate-300 hover:text-white hover:bg-[#F4511E] hover:border-[#F4511E] transition">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Section 2 Mobile: Loans -->
                <div class="border-b border-slate-800/80 pb-4">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-1.5 h-4 bg-[#F4511E] rounded-full"></div>
                        <i data-lucide="layers" class="w-4 h-4 text-[#19B8F2]"></i>
                        <h4 class="text-white font-bold text-sm">Loans</h4>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <a href="{{ route('public.product', 'personal-loan') }}" class="text-[#A9C0D4] hover:text-white">Salaried Personal Loan</a>
                        <a href="{{ route('public.product', 'home-loan') }}" class="text-[#A9C0D4] hover:text-white">Home Loan</a>
                        <a href="{{ route('public.product', 'business-loan') }}" class="text-[#A9C0D4] hover:text-white">Business Loan</a>
                        <a href="{{ route('public.product', 'car-loan') }}" class="text-[#A9C0D4] hover:text-white">Car Loan</a>
                        <a href="{{ route('public.product', 'loan-against-property') }}" class="text-[#A9C0D4] hover:text-white">Loan Against Property</a>
                        <a href="{{ route('public.product', 'gold-loan') }}" class="text-[#A9C0D4] hover:text-white">Gold Loan</a>
                        <a href="{{ route('public.product', 'education-loan') }}" class="text-[#A9C0D4] hover:text-white">Education Loan</a>
                        <a href="{{ route('public.product', 'personal-loan') }}" class="text-[#A9C0D4] hover:text-white">All Loan Products</a>
                        <a href="{{ route('public.compare') }}" class="text-[#A9C0D4] hover:text-white">Compare Loans</a>
                    </div>
                </div>

                <!-- Section 3 Mobile: Company -->
                <div class="border-b border-slate-800/80 pb-4">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-1.5 h-4 bg-[#F4511E] rounded-full"></div>
                        <i data-lucide="building-2" class="w-4 h-4 text-[#19B8F2]"></i>
                        <h4 class="text-white font-bold text-sm">Company</h4>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <a href="{{ route('public.about-us') }}" class="text-[#A9C0D4] hover:text-white">About Us</a>
                        <a href="{{ route('public.mission-vision') }}" class="text-[#A9C0D4] hover:text-white">Mission & Vision</a>
                        <a href="{{ route('public.why-choose-us') }}" class="text-[#A9C0D4] hover:text-white">Why Choose FINDEAL</a>
                        <a href="{{ route('public.team') }}" class="text-[#A9C0D4] hover:text-white">Our Team</a>
                        <a href="{{ route('public.lending-partners') }}" class="text-[#A9C0D4] hover:text-white">Lending Partners</a>
                        <a href="{{ route('public.partner-with-us') }}" class="text-[#A9C0D4] hover:text-white">Partner With Us</a>
                        <a href="{{ route('public.careers') }}" class="text-[#A9C0D4] hover:text-white">Careers</a>
                        <a href="{{ route('public.contact') }}" class="text-[#A9C0D4] hover:text-white">Contact Us</a>
                    </div>
                </div>

                <!-- Section 5 Mobile: Stay Financially Informed & Contact -->
                <div class="space-y-4 pb-2">
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <div class="w-1.5 h-4 bg-[#F4511E] rounded-full"></div>
                            <i data-lucide="send" class="w-4 h-4 text-[#19B8F2]"></i>
                            <h4 class="text-white font-bold text-sm">Stay Financially Informed</h4>
                        </div>
                        <p class="text-[#A9C0D4] text-xs leading-relaxed">
                            Get useful financial insights, guides and updates.
                        </p>
                    </div>

                    <div class="border-t border-slate-800/80 my-3"></div>

                    <div class="space-y-3 text-xs">
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="phone" class="w-4 h-4 text-[#19B8F2] shrink-0 mt-0.5"></i>
                            <div class="space-y-1">
                                <span class="text-white font-bold block text-[10px] uppercase tracking-wider mb-0.5">PHONE:</span>
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $footerPhone) }}" class="text-xs text-[#A9C0D4] hover:text-[#F4511E] transition font-bold block">
                                    {{ $footerPhone }}
                                </a>
                                @if($headerPhoneSecondary)
                                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $headerPhoneSecondary) }}" class="text-xs text-[#A9C0D4] hover:text-[#F4511E] transition font-bold block">
                                        {{ $headerPhoneSecondary }}
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="mail" class="w-4 h-4 text-[#19B8F2] shrink-0"></i>
                            <div>
                                <span class="text-white font-bold block text-[10px] uppercase tracking-wider mb-0.5">EMAIL:</span>
                                <a href="mailto:{{ $footerEmail }}" class="text-xs text-[#A9C0D4] hover:text-[#F4511E] transition block">
                                    {{ $footerEmail }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- Separate Footer Bottom Bar (Seamless Deep Navy with subtle top border & Mobile CTA Clearance) -->
        <div class="findeal-footer-bottom-bar border-t border-slate-800/80 py-4 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center text-[#A9C0D4] gap-3 font-normal text-xs text-center md:text-left">
                <div>
                    @if($copyrightText)
                        {{ $copyrightText }}
                    @else
                        &copy; 2023–26 <a href="https://findeal.in/" class="hover:text-white transition font-medium">Findeal Financial Services Private Limited</a>. All Rights Reserved.
                    @endif
                </div>
                <div class="flex flex-wrap justify-center items-center gap-3 sm:gap-4 text-[#A9C0D4]">
                    <a href="{{ route('public.privacy-policy') }}" class="hover:text-white transition">Privacy Policy</a>
                    <span class="text-slate-700">|</span>
                    <a href="{{ route('public.terms-conditions') }}" class="hover:text-white transition">Terms & Conditions</a>
                    <span class="text-slate-700">|</span>
                    <a href="{{ route('public.disclaimer') }}" class="hover:text-white transition">Disclaimer</a>
                </div>
                <div>
                    Digital Excellence by <a href="https://techgoogly.com/" target="_blank" rel="noopener noreferrer" class="text-[#F4511E] font-semibold hover:underline">Tech Googly</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Persistent Mobile App CTA Bar (Visible only on mobile < 768px, suspended when mobile menu is open) -->
    <div x-show="!mobileMenuOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 px-3 py-2.5 md:hidden shadow-[0_-4px_16px_rgba(3,47,79,0.08)]"
         style="padding-bottom: max(0.625rem, env(safe-area-inset-bottom, 10px));">
        <div class="flex items-center gap-2 max-w-md mx-auto">
            <a href="tel:+919800210503" 
               class="min-h-[44px] flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl border border-[#064A78] text-[#064A78] font-bold text-xs shrink-0 active:scale-95 transition bg-white shadow-2xs">
                <i data-lucide="phone-call" class="w-4 h-4 text-[#F15A24]"></i>
                <span class="hidden xs:inline">Call</span>
            </a>
            <a href="{{ route('public.compare') }}" 
               class="min-h-[44px] flex-1 flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-[#064A78] text-white font-bold text-xs active:scale-95 transition shadow-xs text-center truncate">
                <i data-lucide="git-compare" class="w-3.5 h-3.5 shrink-0"></i>
                <span class="truncate">Compare Loans</span>
            </a>
            <a href="{{ route('register') }}" 
               class="min-h-[44px] flex-1 flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-[#F15A24] text-white font-black text-xs active:scale-95 transition shadow-xs text-center truncate">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 shrink-0"></i>
                <span class="truncate">Apply Now</span>
            </a>
        </div>
    </div>

    @include('partials.welcome-registration-popup')

    <script>
        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>
