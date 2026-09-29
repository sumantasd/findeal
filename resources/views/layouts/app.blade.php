<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FINDEAL - Find the Right Financial Solution | Compare Loans & Credit Cards')</title>
    <meta name="description" content="@yield('meta_description', 'Compare loans, credit cards and insurance from multiple lenders — all in one place on FINDEAL.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="icon" href="{{ \App\Models\Setting::get('site_favicon', asset('favicon.ico')) }}" type="image/x-icon">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFFFFF; }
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
    </style>
</head>
<body class="bg-white text-slate-800 antialiased flex flex-col min-h-screen" x-data="{ mobileMenuOpen: false }" :class="{ 'overflow-hidden': mobileMenuOpen }">

    @php
        $headerPhone = \App\Models\Setting::get('header_phone', '+91 96476 80707');
        $headerPhoneSecondary = \App\Models\Setting::get('header_phone_secondary');
        $headerContactLabel = \App\Models\Setting::get('header_contact_label');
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
        <div class="max-w-7xl mx-auto flex justify-between sm:justify-end items-center gap-6 text-xs">
            @if($headerContactLabel)
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider hidden lg:inline">{{ $headerContactLabel }}</span>
            @endif
            <!-- Phone Number -->
            <div class="flex items-center gap-3 font-bold text-[#032F4F]">
                <div class="flex items-center gap-1.5">
                    <i data-lucide="phone" class="w-3.5 h-3.5 fill-[#032F4F] text-[#032F4F]"></i>
                    <span>{{ $headerPhone }}</span>
                </div>
                @if($headerPhoneSecondary)
                    <span class="text-slate-300">|</span>
                    <div class="flex items-center gap-1.5">
                        <i data-lucide="phone-call" class="w-3.5 h-3.5 text-[#F15A24]"></i>
                        <span>{{ $headerPhoneSecondary }}</span>
                    </div>
                @endif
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

    <!-- Main Navigation Header (Sticky at top: 0 with clean subtle shadow) -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-[0_2px_10px_rgba(3,47,79,0.08)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <!-- Official FINDEAL Logo Asset -->
                <a href="{{ route('home') }}" class="flex items-center shrink-0">
                    <img src="{{ \App\Models\Setting::get('site_logo', asset('images/findeal_logo.png')) }}" alt="{{ \App\Models\Setting::get('logo_alt_text', \App\Models\Setting::get('site_name', 'FINDEAL')) }}" class="h-14 sm:h-16 w-auto object-contain">
                </a>

                <!-- Desktop Navigation Menu (~16px font size, font-semibold weight, single line whitespace-nowrap) -->
                <nav class="hidden lg:flex items-center gap-3.5 xl:gap-5.5 text-[16px] font-semibold text-slate-800">
                    
                    <!-- Loans Dropdown (Mega Menu) -->
                    <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="flex items-center gap-1.5 hover:text-[#F15A24] py-6 transition font-semibold text-slate-800 whitespace-nowrap">
                            Loans <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#F15A24] transition shrink-0"></i>
                        </button>
                        <div x-show="open" x-transition class="absolute top-full left-0 w-[min(800px,calc(100vw-32px))] max-h-[calc(100vh-100px)] overflow-y-auto bg-white rounded-2xl shadow-2xl border border-slate-100 p-5 grid grid-cols-4 gap-4 z-50">
                            
                            <!-- Col 1: Personal & Business -->
                            <div class="space-y-1.5">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Personal & Business</h4>
                                <a href="{{ route('public.product', 'personal-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="wallet" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Personal Loan</span>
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
                                <a href="{{ route('public.product', 'gold-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="coins" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Gold Loan</span>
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
                                <a href="{{ route('public.product', 'two-wheeler-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="bike" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Two-Wheeler Loan</span>
                                </a>
                            </div>

                            <!-- Col 4: Other Categories & Compare -->
                            <div class="space-y-1.5">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Other Categories</h4>
                                <a href="{{ route('public.product', 'education-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="graduation-cap" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Education Loan</span>
                                </a>
                                <a href="{{ route('public.product', 'debt-consolidation-loan') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="scale" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Debt Consolidation</span>
                                </a>
                                <a href="{{ route('public.product', 'loan-against-fd') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="lock" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Loan Against FD</span>
                                </a>

                                <div class="pt-2 border-t border-slate-100">
                                    <a href="{{ route('public.compare') }}" class="flex items-center gap-2 p-2 rounded-xl bg-[#F4F8FC] text-[#064A78] font-semibold text-xs hover:bg-[#064A78] hover:text-white transition">
                                        <i data-lucide="git-compare" class="w-4 h-4 shrink-0 text-[#F15A24]"></i> Compare Loan Schemes
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Credit Cards Dropdown (Single-line label: whitespace-nowrap) -->
                    <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="flex items-center gap-1.5 hover:text-[#F15A24] py-6 transition font-semibold text-slate-800 whitespace-nowrap">
                            Credit Cards <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#F15A24] transition shrink-0"></i>
                        </button>
                        <div x-show="open" x-transition class="absolute top-full left-0 w-[min(580px,calc(100vw-32px))] max-h-[calc(100vh-100px)] overflow-y-auto bg-white rounded-2xl shadow-2xl border border-slate-100 p-5 grid grid-cols-2 gap-5 z-50">
                            
                            <!-- Col 1: Card Categories -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Card Categories</h4>
                                <a href="{{ route('public.credit-cards') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="credit-card" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">All Credit Cards</span>
                                </a>
                                <a href="{{ route('public.credit-cards.category', 'cashback') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="badge-percent" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Cashback Cards</span>
                                </a>
                                <a href="{{ route('public.credit-cards.category', 'lifetime-free') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="gift" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Lifetime Free Cards</span>
                                </a>
                                <a href="{{ route('public.credit-cards.category', 'rewards') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="award" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Rewards Cards</span>
                                </a>
                                <a href="{{ route('public.credit-cards.category', 'travel') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="plane" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Travel Credit Cards</span>
                                </a>
                                <a href="{{ route('public.credit-cards.category', 'fuel') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="fuel" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Fuel Cards</span>
                                </a>
                                <a href="{{ route('public.credit-cards.category', 'shopping') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="shopping-bag" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Shopping Cards</span>
                                </a>
                            </div>

                            <!-- Col 2: Business, Secured & Tools -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">More & Tools</h4>
                                <a href="{{ route('public.credit-cards.category', 'business') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="briefcase" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Business Credit Cards</span>
                                </a>
                                <a href="{{ route('public.credit-cards.category', 'secured') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="lock" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Secured Credit Cards</span>
                                </a>

                                <div class="pt-3 border-t border-slate-100 space-y-2">
                                    <a href="{{ route('public.credit-cards.eligibility') }}" class="group/item flex items-center gap-2 p-2 rounded-xl bg-[#F4F8FC] text-slate-800 hover:text-[#064A78]">
                                        <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-[#F15A24]"></i>
                                        <div>
                                            <span class="block font-semibold text-xs">Credit Card Eligibility</span>
                                            <span class="block text-[10px] text-slate-500 font-normal">Check pre-approval score</span>
                                        </div>
                                    </a>
                                    <a href="{{ route('public.compare-credit-cards') }}" class="group/item flex items-center gap-2 p-2 rounded-xl bg-[#F4F8FC] text-slate-800 hover:text-[#064A78]">
                                        <i data-lucide="scale" class="w-4 h-4 shrink-0 text-[#064A78]"></i>
                                        <div>
                                            <span class="block font-semibold text-xs">Compare Credit Cards</span>
                                            <span class="block text-[10px] text-slate-500 font-normal">Fees & rewards comparison</span>
                                        </div>
                                    </a>
                                    <a href="{{ route('public.credit-cards.offers') }}" class="group/item flex items-center gap-2 p-2 rounded-xl bg-orange-50 text-[#F15A24] font-semibold text-xs hover:bg-[#F15A24] hover:text-white transition">
                                        <i data-lucide="percent" class="w-4 h-4 shrink-0"></i> Latest Credit Card Offers
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Insurance Dropdown -->
                    <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="flex items-center gap-1.5 hover:text-[#F15A24] py-6 transition font-semibold text-slate-800 whitespace-nowrap">
                            Insurance <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#F15A24] transition shrink-0"></i>
                        </button>
                        <div x-show="open" x-transition class="absolute top-full left-0 w-[min(660px,calc(100vw-32px))] max-h-[calc(100vh-100px)] overflow-y-auto bg-white rounded-2xl shadow-2xl border border-slate-100 p-5 grid grid-cols-3 gap-4 z-50">
                            
                            <!-- Col 1: Health Insurance -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Health Insurance</h4>
                                <a href="{{ route('public.insurance.category', 'individual-health') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="user" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Individual Health</span>
                                </a>
                                <a href="{{ route('public.insurance.category', 'family-health') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="users" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Family Floater</span>
                                </a>
                                <a href="{{ route('public.insurance.category', 'senior-citizen-health') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="heart-pulse" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Senior Citizen</span>
                                </a>
                                <a href="{{ route('public.insurance.category', 'critical-illness') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="activity" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Critical Illness</span>
                                </a>
                                <a href="{{ route('public.insurance.category', 'personal-accident') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="shield-alert" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Personal Accident</span>
                                </a>
                            </div>

                            <!-- Col 2: Life & Vehicle Insurance -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Life & Vehicle</h4>
                                <a href="{{ route('public.insurance.category', 'term-life') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="shield-check" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Term Life</span>
                                </a>
                                <a href="{{ route('public.insurance.category', 'savings-protection') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="piggy-bank" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Savings & Protection</span>
                                </a>
                                <a href="{{ route('public.insurance.category', 'car-insurance') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="car" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Car Insurance</span>
                                </a>
                                <a href="{{ route('public.insurance.category', 'two-wheeler-insurance') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="bike" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Two-Wheeler</span>
                                </a>
                                <a href="{{ route('public.insurance.category', 'commercial-vehicle-insurance') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="truck" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Commercial Vehicle</span>
                                </a>
                            </div>

                            <!-- Col 3: Other Insurance & Hub -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Other Insurance</h4>
                                <a href="{{ route('public.insurance.category', 'travel-insurance') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="plane" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Travel Insurance</span>
                                </a>
                                <a href="{{ route('public.insurance.category', 'home-insurance') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="home" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Home Insurance</span>
                                </a>
                                <a href="{{ route('public.insurance.category', 'business-insurance') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="building-2" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Business Insurance</span>
                                </a>

                                <div class="pt-3 border-t border-slate-100">
                                    <a href="{{ route('public.insurance') }}" class="flex items-center justify-center gap-2 p-2 rounded-xl bg-[#032F4F] text-white font-semibold text-xs hover:bg-[#064A78] transition">
                                        Explore All Insurance
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Calculators Dropdown (Safely centered/offset positioning: -left-36 lg:-left-28 so it never clips left or right) -->
                    <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <a href="{{ route('public.calculators') }}" class="flex items-center gap-1.5 hover:text-[#F15A24] py-6 transition font-semibold text-slate-800 whitespace-nowrap">
                            Calculators <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#F15A24] transition shrink-0"></i>
                        </a>
                        <div x-show="open" x-transition class="absolute top-full -left-48 lg:-left-36 w-[min(720px,calc(100vw-32px))] max-h-[calc(100vh-100px)] overflow-y-auto bg-white rounded-2xl shadow-2xl border border-slate-100 p-5 grid grid-cols-3 gap-5 z-50">
                            
                            <!-- Col 1: Loan EMI Calculators -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Loan EMI Calculators</h4>
                                <a href="{{ route('public.calculators', 'personal-loan-emi') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="calculator" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Personal Loan EMI</span>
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

                            <!-- Col 2: Eligibility & Affordability -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Eligibility & Planning</h4>
                                <a href="{{ route('public.calculators', 'loan-eligibility') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Loan Eligibility</span>
                                </a>
                                <a href="{{ route('public.calculators', 'loan-affordability') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="wallet" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Loan Affordability</span>
                                </a>
                                <a href="{{ route('public.calculators', 'debt-to-income') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="scale" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Debt-to-Income</span>
                                </a>
                                <a href="{{ route('public.calculators', 'loan-prepayment') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="trending-down" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Loan Prepayment</span>
                                </a>
                                <a href="{{ route('public.calculators', 'balance-transfer') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="arrow-right-left" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Balance Transfer</span>
                                </a>
                            </div>

                            <!-- Col 3: Credit Card & Interest -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2">Credit Card & General</h4>
                                <a href="{{ route('public.calculators', 'credit-card-emi') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="credit-card" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Credit Card EMI</span>
                                </a>
                                <a href="{{ route('public.calculators', 'credit-card-repayment') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="credit-card" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Credit Card Repayment</span>
                                </a>
                                <a href="{{ route('public.calculators', 'simple-interest') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="percent" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Simple Interest</span>
                                </a>
                                <a href="{{ route('public.calculators', 'compound-interest') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="pie-chart" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Compound Interest</span>
                                </a>

                                <div class="pt-3 border-t border-slate-100">
                                    <a href="{{ route('public.calculators') }}" class="flex items-center justify-center p-2 rounded-xl bg-[#F4F8FC] text-[#064A78] font-semibold text-xs hover:bg-[#064A78] hover:text-white transition">
                                        View All 21 Calculators
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Resources Dropdown (Anti-overflow right-0) -->
                    <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <a href="{{ route('public.resources') }}" class="flex items-center gap-1.5 hover:text-[#F15A24] py-6 transition font-semibold text-slate-800 whitespace-nowrap">
                            Resources <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#F15A24] transition shrink-0"></i>
                        </a>
                        <div x-show="open" x-transition class="absolute top-full right-0 left-auto w-[min(660px,calc(100vw-32px))] max-h-[calc(100vh-100px)] overflow-y-auto bg-white rounded-2xl shadow-2xl border border-slate-100 p-5 grid grid-cols-3 gap-5 z-50">
                            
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
                                <a href="{{ route('public.resources', 'credit-card-guides') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="credit-card" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Credit Card Guides</span>
                                </a>
                                <a href="{{ route('public.resources', 'insurance-guides') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="shield-check" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Insurance Guides</span>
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

                    <!-- TOP-LEVEL COMPANY MENU (3 Clean Columns, No Duplicate Contact Links) -->
                    <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <a href="{{ route('public.about-us') }}" class="flex items-center gap-1.5 hover:text-[#F15A24] py-6 transition font-semibold text-slate-800 whitespace-nowrap">
                            <i data-lucide="building-2" class="w-4 h-4 text-[#064A78] group-hover:text-[#F15A24] transition shrink-0"></i> Company <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#F15A24] transition shrink-0"></i>
                        </a>
                        <div x-show="open" x-transition class="absolute top-full right-0 left-auto w-[min(660px,calc(100vw-32px))] max-h-[calc(100vh-100px)] overflow-y-auto bg-white rounded-2xl shadow-2xl border border-slate-100 p-5 grid grid-cols-3 gap-5 z-50">
                            
                            <!-- Section 1: ABOUT FINDEAL -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2 flex items-center gap-1.5">
                                    <i data-lucide="building-2" class="w-3.5 h-3.5 text-[#F15A24]"></i> About FINDEAL
                                </h4>
                                <a href="{{ route('public.about-us') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="info" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">About Us</span>
                                </a>
                                <a href="{{ route('public.mission-vision') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="target" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Mission & Vision</span>
                                </a>
                                <a href="{{ route('public.team') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="users" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Our Team</span>
                                </a>
                                <a href="{{ route('public.why-choose-us') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="award" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Why Choose Us</span>
                                </a>
                            </div>

                            <!-- Section 2: BUSINESS & PARTNERSHIPS -->
                            <div class="space-y-1">
                                <h4 class="text-[11px] font-black uppercase text-[#064A78] tracking-wider border-b border-slate-100 pb-1.5 mb-2 flex items-center gap-1.5">
                                    <i data-lucide="handshake" class="w-3.5 h-3.5 text-[#F15A24]"></i> Partnerships
                                </h4>
                                <a href="{{ route('public.partner-with-us') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="handshake" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Partner With Us</span>
                                </a>
                                <a href="{{ route('public.become-loan-dsa') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="user-check" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Become a Loan DSA</span>
                                </a>
                                <a href="{{ route('public.become-loan-agent') }}" class="group/item flex items-center gap-2 p-1.5 rounded-lg hover:bg-[#F4F8FC] transition text-slate-800 hover:text-[#064A78]">
                                    <i data-lucide="user-plus" class="w-4 h-4 shrink-0 text-[#064A78] group-hover/item:text-[#F15A24]"></i>
                                    <span class="font-semibold text-[13px]">Become a Loan Agent</span>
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

                            <!-- Section 3: CAREERS & MEDIA -->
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

                    <!-- Single Top-Level Contact link -->
                    <a href="{{ route('public.contact') }}" class="hover:text-[#F15A24] py-6 transition font-semibold text-slate-800 whitespace-nowrap">
                        Contact
                    </a>

                </nav>

                <!-- Auth / CTA Actions -->
                <div class="hidden sm:flex items-center gap-3">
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
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i> DSA Portal
                            </a>
                        @else
                            <a href="{{ route('customer.dashboard') }}" class="px-5 py-2.5 rounded-lg bg-[#032F4F] text-white font-bold text-xs hover:bg-[#064A78] transition flex items-center gap-2">
                                <i data-lucide="user" class="w-4 h-4"></i> My Dashboard
                            </a>
                        @endif
                    @else
                        <!-- Login: White background, Navy border, Navy text -->
                        <a href="{{ route('login') }}" class="px-6 py-2 rounded-lg border-2 border-[#064A78] text-[#064A78] font-black text-xs hover:bg-[#F4F8FC] transition">Login</a>
                        <!-- Apply Now: FINDEAL Orange background, White text -->
                        <a href="{{ route('register') }}" class="px-6 py-2 rounded-lg bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs shadow-xs transition">Apply Now</a>
                    @endauth
                </div>

                <!-- Mobile menu toggle button with ARIA attributes and clean icon switch -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" 
                        :aria-expanded="mobileMenuOpen" 
                        aria-controls="mobile-navigation-menu"
                        aria-label="Toggle Navigation Menu"
                        class="lg:hidden p-2.5 rounded-xl text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[#064A78] transition">
                    <i data-lucide="menu" class="w-6 h-6" x-show="!mobileMenuOpen"></i>
                    <i data-lucide="x" class="w-6 h-6 text-[#F15A24]" x-show="mobileMenuOpen" style="display: none;"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Menu (Scrollable overlay container with full expandable submenus) -->
        <div id="mobile-navigation-menu" 
             x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden bg-white border-b border-slate-200 px-4 pt-3 pb-8 space-y-3 max-h-[calc(100vh-80px)] overflow-y-auto shadow-2xl z-50 relative"
             style="display: none;">
            
            <!-- Home -->
            <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 py-2.5 px-3 rounded-xl font-bold text-slate-800 hover:bg-[#F4F8FC] hover:text-[#064A78] transition border-b border-slate-100">
                <i data-lucide="home" class="w-4 h-4 text-[#064A78]"></i> Home
            </a>
            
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
                    <a href="{{ route('public.product', 'personal-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Personal Loan</a>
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
                    <a href="{{ route('public.product', 'gold-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Gold Loan</a>
                    <a href="{{ route('public.product', 'loan-against-securities') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Loan Against Securities</a>

                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider pt-2 border-t border-slate-100">Vehicle & Education</div>
                    <a href="{{ route('public.product', 'car-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Car Loan</a>
                    <a href="{{ route('public.product', 'used-car-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Used Car Loan</a>
                    <a href="{{ route('public.product', 'commercial-vehicle-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Commercial Vehicle Loan</a>
                    <a href="{{ route('public.product', 'two-wheeler-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Two-Wheeler Loan</a>
                    <a href="{{ route('public.product', 'education-loan') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Education Loan</a>

                    <div class="pt-2 border-t border-slate-100">
                        <a href="{{ route('public.compare') }}" @click="mobileMenuOpen = false" class="block py-1.5 text-[#F15A24] font-bold">Compare All Loan Schemes &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- 2. Credit Cards Expandable Submenu -->
            <div x-data="{ open: false }" class="border-b border-slate-100 pb-2">
                <div class="flex justify-between items-center py-2 px-3 rounded-xl hover:bg-[#F4F8FC] transition">
                    <a href="{{ route('public.credit-cards') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 font-bold text-slate-800 hover:text-[#064A78] text-sm">
                        <i data-lucide="credit-card" class="w-4 h-4 text-[#064A78]"></i> Credit Cards
                    </a>
                    <button @click="open = !open" 
                            :aria-expanded="open"
                            aria-label="Toggle Credit Cards Submenu"
                            class="p-1 text-slate-500 hover:text-[#F15A24] focus:outline-none">
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180 text-[#F15A24]': open }"></i>
                    </button>
                </div>
                <div x-show="open" x-transition class="pl-8 pt-1.5 pb-1 space-y-1.5 text-xs font-medium text-slate-700">
                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider">Card Categories</div>
                    <a href="{{ route('public.credit-cards') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">All Credit Cards</a>
                    <a href="{{ route('public.credit-cards.category', 'cashback') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Cashback Cards</a>
                    <a href="{{ route('public.credit-cards.category', 'lifetime-free') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Lifetime Free Cards</a>
                    <a href="{{ route('public.credit-cards.category', 'rewards') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Rewards Cards</a>
                    <a href="{{ route('public.credit-cards.category', 'travel') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Travel Credit Cards</a>
                    <a href="{{ route('public.credit-cards.category', 'fuel') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Fuel Cards</a>
                    <a href="{{ route('public.credit-cards.category', 'shopping') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Shopping Cards</a>

                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider pt-2 border-t border-slate-100">More & Tools</div>
                    <a href="{{ route('public.credit-cards.category', 'business') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Business Credit Cards</a>
                    <a href="{{ route('public.credit-cards.category', 'secured') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Secured Credit Cards</a>
                    <a href="{{ route('public.credit-cards.eligibility') }}" @click="mobileMenuOpen = false" class="block py-1 text-[#F15A24] font-bold">Card Eligibility Checker &rarr;</a>
                    <a href="{{ route('public.compare-credit-cards') }}" @click="mobileMenuOpen = false" class="block py-1 text-[#064A78] font-bold">Compare Credit Cards</a>
                    <a href="{{ route('public.credit-cards.offers') }}" @click="mobileMenuOpen = false" class="block py-1 text-orange-600 font-bold">Latest Credit Card Offers</a>
                </div>
            </div>

            <!-- 3. Insurance Expandable Submenu -->
            <div x-data="{ open: false }" class="border-b border-slate-100 pb-2">
                <div class="flex justify-between items-center py-2 px-3 rounded-xl hover:bg-[#F4F8FC] transition">
                    <a href="{{ route('public.insurance') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 font-bold text-slate-800 hover:text-[#064A78] text-sm">
                        <i data-lucide="shield-check" class="w-4 h-4 text-[#064A78]"></i> Insurance
                    </a>
                    <button @click="open = !open" 
                            :aria-expanded="open"
                            aria-label="Toggle Insurance Submenu"
                            class="p-1 text-slate-500 hover:text-[#F15A24] focus:outline-none">
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180 text-[#F15A24]': open }"></i>
                    </button>
                </div>
                <div x-show="open" x-transition class="pl-8 pt-1.5 pb-1 space-y-1.5 text-xs font-medium text-slate-700">
                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider">Health Insurance</div>
                    <a href="{{ route('public.insurance.category', 'individual-health') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Individual Health Insurance</a>
                    <a href="{{ route('public.insurance.category', 'family-health') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Family Floater Insurance</a>
                    <a href="{{ route('public.insurance.category', 'senior-citizen-health') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Senior Citizen Health</a>
                    <a href="{{ route('public.insurance.category', 'critical-illness') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Critical Illness Insurance</a>

                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider pt-2 border-t border-slate-100">Life & Vehicle</div>
                    <a href="{{ route('public.insurance.category', 'term-life') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Term Life Insurance</a>
                    <a href="{{ route('public.insurance.category', 'savings-protection') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Savings & Protection Plan</a>
                    <a href="{{ route('public.insurance.category', 'car-insurance') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Car Insurance</a>
                    <a href="{{ route('public.insurance.category', 'two-wheeler-insurance') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Two-Wheeler Insurance</a>

                    <div class="pt-2 border-t border-slate-100">
                        <a href="{{ route('public.insurance') }}" @click="mobileMenuOpen = false" class="block py-1 text-[#064A78] font-bold">Explore All Insurance &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- 4. Calculators Expandable Submenu -->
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
                    <a href="{{ route('public.calculators', 'personal-loan-emi') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Personal Loan EMI Calculator</a>
                    <a href="{{ route('public.calculators', 'home-loan-emi') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Home Loan EMI Calculator</a>
                    <a href="{{ route('public.calculators', 'business-loan-emi') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Business Loan EMI Calculator</a>
                    <a href="{{ route('public.calculators', 'car-loan-emi') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Car Loan EMI Calculator</a>
                    <a href="{{ route('public.calculators', 'lap-emi') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Property Loan EMI Calculator</a>

                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider pt-2 border-t border-slate-100">Eligibility & Planning</div>
                    <a href="{{ route('public.calculators', 'loan-eligibility') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Loan Eligibility Calculator</a>
                    <a href="{{ route('public.calculators', 'loan-affordability') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Loan Affordability Calculator</a>
                    <a href="{{ route('public.calculators', 'debt-to-income') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Debt-to-Income Calculator</a>
                    <a href="{{ route('public.calculators', 'balance-transfer') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Balance Transfer Savings Calculator</a>

                    <div class="pt-2 border-t border-slate-100">
                        <a href="{{ route('public.calculators') }}" @click="mobileMenuOpen = false" class="block py-1 text-[#064A78] font-bold">View All 21 Calculators &rarr;</a>
                    </div>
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
                    <a href="{{ route('public.resources', 'credit-card-guides') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Credit Card Guides</a>
                    <a href="{{ route('public.resources', 'insurance-guides') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Insurance Guides</a>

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

            <!-- 6. Mobile Company Menu (Full 12 Standalone Pages Submenu) -->
            <div x-data="{ open: false }" class="border-b border-slate-100 pb-2">
                <div class="flex justify-between items-center py-2 px-3 rounded-xl hover:bg-[#F4F8FC] transition">
                    <a href="{{ route('public.about-us') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 font-bold text-slate-800 hover:text-[#064A78] text-sm">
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
                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider">About FINDEAL</div>
                    <a href="{{ route('public.about-us') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">About Us</a>
                    <a href="{{ route('public.mission-vision') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Our Mission & Vision</a>
                    <a href="{{ route('public.team') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Our Team</a>
                    <a href="{{ route('public.why-choose-us') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Why Choose FINDEAL</a>

                    <div class="text-[10px] font-black uppercase text-[#064A78] tracking-wider pt-2 border-t border-slate-100">Partnerships</div>
                    <a href="{{ route('public.partner-with-us') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Partner With Us</a>
                    <a href="{{ route('public.become-loan-dsa') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Become a Loan DSA</a>
                    <a href="{{ route('public.become-loan-agent') }}" @click="mobileMenuOpen = false" class="block py-1 hover:text-[#F15A24]">Become a Loan Agent</a>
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
                <i data-lucide="users" class="w-4 h-4 text-[#064A78]"></i> DSA Partner Program
            </a>
            <a href="{{ route('public.contact') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5 py-2.5 px-3 rounded-xl font-bold text-slate-800 hover:bg-[#F4F8FC] hover:text-[#064A78] transition border-b border-slate-100">
                <i data-lucide="phone" class="w-4 h-4 text-[#064A78]"></i> Contact Us
            </a>

            <!-- Auth Buttons -->
            <div class="pt-3 flex flex-col gap-2.5">
                <a href="{{ route('login') }}" @click="mobileMenuOpen = false" class="w-full text-center py-2.5 rounded-xl border-2 border-[#064A78] text-[#064A78] font-black text-xs hover:bg-[#F4F8FC] transition">Login</a>
                <a href="{{ route('register') }}" @click="mobileMenuOpen = false" class="w-full text-center py-2.5 rounded-xl bg-[#F15A24] text-white font-black text-xs shadow-xs hover:bg-orange-600 transition">Apply Now</a>
            </div>
        </div>
    </header>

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

    <!-- Corporate Footer (Deep Navy #032F4F) -->
    <footer class="bg-[#032F4F] text-slate-300 pt-16 pb-0 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12">
                
                <!-- Col 1: FINDEAL Branding & Visible Social Icons -->
                <div class="lg:col-span-1 space-y-4">
                    <div class="bg-white rounded-xl p-2.5 inline-block shadow-xs">
                        <img src="{{ \App\Models\Setting::get('footer_logo') ?: \App\Models\Setting::get('site_logo', asset('images/findeal_logo.png')) }}" alt="{{ \App\Models\Setting::get('logo_alt_text', 'FINDEAL Logo') }}" class="h-10 w-auto object-contain">
                    </div>
                    <p class="text-slate-400 text-xs leading-relaxed font-normal">
                        {{ \App\Models\Setting::get('footer_description', 'FINDEAL is a financial platform helping you compare and explore loans, credit cards and insurance with ease and expert assistance.') }}
                    </p>
                    <div class="flex items-center gap-2.5 text-white pt-2">
                        <a href="{{ \App\Models\Setting::get('social_facebook', '#') }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center hover:bg-[#F15A24] hover:border-[#F15A24] transition text-white" title="Facebook">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="{{ \App\Models\Setting::get('social_instagram', '#') }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center hover:bg-[#F15A24] hover:border-[#F15A24] transition text-white" title="Instagram">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="{{ \App\Models\Setting::get('social_linkedin', '#') }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center hover:bg-[#F15A24] hover:border-[#F15A24] transition text-white" title="LinkedIn">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                        <a href="{{ \App\Models\Setting::get('social_twitter', '#') }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center hover:bg-[#F15A24] hover:border-[#F15A24] transition text-white" title="X / Twitter">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <a href="{{ \App\Models\Setting::get('social_youtube', '#') }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center hover:bg-[#F15A24] hover:border-[#F15A24] transition text-white" title="YouTube">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Products -->
                <div>
                    <h4 class="text-white font-black text-sm mb-4">Products</h4>
                    <ul class="space-y-2.5 text-slate-300 font-medium">
                        <li><a href="{{ route('public.product', 'personal-loan') }}" class="hover:text-[#F15A24] transition">Personal Loan</a></li>
                        <li><a href="{{ route('public.product', 'home-loan') }}" class="hover:text-[#F15A24] transition">Home Loan</a></li>
                        <li><a href="{{ route('public.product', 'business-loan') }}" class="hover:text-[#F15A24] transition">Business Loan</a></li>
                        <li><a href="{{ route('public.product', 'car-loan') }}" class="hover:text-[#F15A24] transition">Car Loan</a></li>
                        <li><a href="{{ route('public.product', 'loan-against-property') }}" class="hover:text-[#F15A24] transition">Loan Against Property</a></li>
                        <li><a href="{{ route('public.credit-cards') }}" class="hover:text-[#F15A24] transition">Credit Cards</a></li>
                        <li><a href="{{ route('public.insurance') }}" class="hover:text-[#F15A24] transition">Insurance</a></li>
                    </ul>
                </div>

                <!-- Col 3: Company -->
                <div>
                    <h4 class="text-white font-black text-sm mb-4">Company</h4>
                    <ul class="space-y-2.5 text-slate-300 font-medium">
                        <li><a href="{{ route('public.about-us') }}" class="hover:text-[#F15A24] transition">About Us</a></li>
                        <li><a href="{{ route('public.mission-vision') }}" class="hover:text-[#F15A24] transition">Mission & Vision</a></li>
                        <li><a href="{{ route('public.team') }}" class="hover:text-[#F15A24] transition">Our Team</a></li>
                        <li><a href="{{ route('public.why-choose-us') }}" class="hover:text-[#F15A24] transition">Why Choose FINDEAL</a></li>
                        <li><a href="{{ route('public.partner-with-us') }}" class="hover:text-[#F15A24] transition">Partner With Us</a></li>
                        <li><a href="{{ route('public.become-loan-dsa') }}" class="hover:text-[#F15A24] transition">Become a Loan DSA</a></li>
                        <li><a href="{{ route('public.become-loan-agent') }}" class="hover:text-[#F15A24] transition">Become a Loan Agent</a></li>
                        <li><a href="{{ route('public.lending-partners') }}" class="hover:text-[#F15A24] transition">Lending Partners</a></li>
                        <li><a href="{{ route('public.business-enquiry') }}" class="hover:text-[#F15A24] transition">Business Enquiry</a></li>
                        <li><a href="{{ route('public.careers') }}" class="hover:text-[#F15A24] transition">Careers</a></li>
                        <li><a href="{{ route('public.news-updates') }}" class="hover:text-[#F15A24] transition">News & Updates</a></li>
                        <li><a href="{{ route('public.media-press') }}" class="hover:text-[#F15A24] transition">Media & Press</a></li>
                        <li><a href="{{ route('public.contact') }}" class="hover:text-[#F15A24] transition">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Col 4: Resources -->
                <div>
                    <h4 class="text-white font-black text-sm mb-4">Resources</h4>
                    <ul class="space-y-2.5 text-slate-300 font-medium">
                        <li><a href="{{ route('public.resources', 'financial-guides') }}" class="hover:text-[#F15A24] transition">Financial Guides</a></li>
                        <li><a href="{{ route('public.calculators') }}" class="hover:text-[#F15A24] transition">Calculators</a></li>
                        <li><a href="{{ route('public.resources', 'blog') }}" class="hover:text-[#F15A24] transition">Blog</a></li>
                        <li><a href="{{ route('public.resources', 'faqs') }}" class="hover:text-[#F15A24] transition">FAQs</a></li>
                        <li><a href="{{ route('public.contact') }}" class="hover:text-[#F15A24] transition">Help Center</a></li>
                        <li><a href="{{ route('public.privacy-policy') }}" class="hover:text-[#F15A24] transition">Privacy Policy</a></li>
                        <li><a href="{{ route('public.terms-conditions') }}" class="hover:text-[#F15A24] transition">Terms & Conditions</a></li>
                        <li><a href="{{ route('public.disclaimer') }}" class="hover:text-[#F15A24] transition">Disclaimer</a></li>
                    </ul>
                </div>

                <!-- Col 5: Partner With Us & Newsletter -->
                <div>
                    <h4 class="text-white font-black text-sm mb-4">Partner With Us</h4>
                    <ul class="space-y-2 text-slate-300 font-medium mb-6">
                        <li><a href="{{ route('public.partner-with-us') }}" class="hover:text-[#F15A24] transition">Become a Partner</a></li>
                        <li><a href="{{ route('login') }}?portal=dsa" class="hover:text-[#F15A24] transition">Partner Login</a></li>
                        <li><a href="{{ route('public.become-loan-dsa') }}" class="hover:text-[#F15A24] transition">DSA Program</a></li>
                        <li><a href="{{ route('public.become-loan-agent') }}" class="hover:text-[#F15A24] transition">Loan Agent Network</a></li>
                        <li><a href="{{ route('public.contact') }}" class="hover:text-[#F15A24] transition">Training & Support</a></li>
                    </ul>

                    <h5 class="text-white font-black text-xs mb-2">Stay Financially Informed</h5>
                    <p class="text-slate-400 text-[11px] mb-3 leading-relaxed font-normal">Get useful financial insights, guides and updates.</p>
                    <form onsubmit="event.preventDefault(); alert('Subscribed to FINDEAL newsletter!');" class="flex items-center gap-1 bg-white rounded-xl p-1">
                        <input type="email" placeholder="Enter your email" required class="w-full px-3 py-2 text-slate-800 bg-transparent text-xs focus:outline-none font-medium">
                        <button type="submit" class="w-8 h-8 rounded-lg bg-[#F15A24] text-white flex items-center justify-center hover:bg-orange-600 transition shrink-0">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>

        <!-- Separate Footer Bottom Bar (#02263E) -->
        <div class="bg-[#02263E] border-t border-slate-800/80 py-5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center text-slate-400 gap-3 font-medium text-[11px]">
                <div>
                    &copy; 2026 FINDEAL. All Rights Reserved.
                </div>
                <div class="flex items-center gap-4 text-slate-400">
                    <a href="{{ route('public.privacy-policy') }}" class="hover:text-white transition">Privacy Policy</a>
                    <span>|</span>
                    <a href="{{ route('public.terms-conditions') }}" class="hover:text-white transition">Terms & Conditions</a>
                    <span>|</span>
                    <a href="{{ route('public.disclaimer') }}" class="hover:text-white transition">Disclaimer</a>
                </div>
                <div>
                    Designed & Developed by Tech Googly
                </div>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>
