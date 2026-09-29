@extends('layouts.app')

@php
    $categoryName = Str::title(str_replace('-', ' ', $category));
    $descriptions = [
        'cashback' => 'Cashback credit cards earn direct statement credit or cash rewards on daily purchases, grocery shopping, online orders, and utility bill payments.',
        'lifetime-free' => 'Lifetime free credit cards carry zero joining fee and zero annual renewal charges forever, making them ideal for budget-conscious spenders.',
        'rewards' => 'Rewards credit cards offer accelerated reward points on every transaction redeemable for flight tickets, brand gift vouchers, or gadgets.',
        'travel' => 'Travel credit cards offer complimentary airport lounge access, air mile earnings, travel insurance, and foreign currency markup discounts.',
        'fuel' => 'Fuel credit cards offer 1% fuel surcharge waivers and up to 5% savings on petrol, diesel, and EV charging at Indian Oil, HPCL, and BPCL stations.',
        'shopping' => 'Shopping credit cards feature exclusive instant discounts on major e-commerce platforms like Amazon, Flipkart, Myntra, and Tata Neu.',
        'business' => 'Business credit cards provide higher credit limits, GST invoice integration, expense tracking tools, and extended credit periods for firms.',
        'secured' => 'Secured credit cards are issued against a Fixed Deposit (FD) without requiring a past credit score or income proof, ideal for building CIBIL.',
    ];
    $categoryDesc = $descriptions[$category] ?? "Explore top {$categoryName} credit cards from India's premier banks on FINDEAL.";
@endphp

@section('title', $categoryName . ' Credit Cards - Compare & Apply Online | FINDEAL')
@section('meta_description', $categoryDesc)

@section('content')
<div class="bg-[#032F4F] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <a href="{{ route('public.credit-cards') }}" class="hover:text-white transition">Credit Cards</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-[#F15A24]">{{ $categoryName }}</span>
        </div>
        <span class="px-3.5 py-1 rounded-full bg-white/10 text-emerald-400 font-bold text-xs uppercase">Card Category</span>
        <h1 class="text-4xl sm:text-5xl font-black mt-2">{{ $categoryName }} Credit Cards</h1>
        <p class="text-slate-300 text-base mt-2 max-w-2xl">{{ $categoryDesc }}</p>
    </div>
</div>

<div class="py-16 bg-[#F4F8FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

        <!-- Top Features Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-[#F4F8FC] text-[#064A78] flex items-center justify-center mb-3 font-extrabold">
                    <i data-lucide="gift" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-slate-900 text-sm">Reward Structure</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Earn accelerated rewards, direct statement cashback, or air miles on every spend.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-[#F4F8FC] text-[#064A78] flex items-center justify-center mb-3 font-extrabold">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-slate-900 text-sm">Transparent Fees</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Clearly published joining fees, annual waivers, and interest rates before application.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-[#F4F8FC] text-[#064A78] flex items-center justify-center mb-3 font-extrabold">
                    <i data-lucide="zap" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-slate-900 text-sm">Fast Sanction</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Instant Video KYC and digital card approval within 24 to 48 hours.</p>
            </div>
        </div>

        <!-- Cards List -->
        <div class="space-y-6">
            <h2 class="text-2xl font-black text-slate-900">Recommended {{ $categoryName }} Cards</h2>

            <!-- Card Item 1 -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-8 space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-xs">Top Rated</span>
                        <h3 class="text-xl font-black text-slate-900">HDFC Regalia Gold Credit Card</h3>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">Designed for premium lifestyle, travel, and dining rewards. Enjoy complimentary international lounge access and milestone flight vouchers.</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-2 text-xs">
                        <div class="bg-[#F4F8FC] p-3 rounded-xl">
                            <span class="block text-slate-400 text-[10px]">Joining / Annual Fee</span>
                            <span class="font-extrabold text-[#064A78]">₹2,500 + GST</span>
                        </div>
                        <div class="bg-[#F4F8FC] p-3 rounded-xl">
                            <span class="block text-slate-400 text-[10px]">Reward Rate</span>
                            <span class="font-extrabold text-slate-800">4 Points / ₹150</span>
                        </div>
                        <div class="bg-[#F4F8FC] p-3 rounded-xl col-span-2 sm:col-span-1">
                            <span class="block text-slate-400 text-[10px]">Min Income</span>
                            <span class="font-extrabold text-slate-800">₹1,00,000 / mo</span>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-4 flex flex-col justify-center space-y-3 lg:border-l lg:border-slate-100 lg:pl-6">
                    <a href="{{ route('register') }}" class="w-full py-3.5 rounded-xl bg-[#F15A24] text-white font-extrabold text-center text-xs shadow-md hover:bg-orange-600 transition">
                        Apply Now Online
                    </a>
                    <a href="{{ route('public.compare-credit-cards') }}" class="w-full py-2.5 rounded-xl border border-slate-200 text-slate-700 font-bold text-center text-xs hover:bg-slate-50 transition">
                        Compare with Other Cards
                    </a>
                </div>
            </div>

            <!-- Card Item 2 -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-8 space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-[#064A78] font-extrabold text-xs">Best Cashback</span>
                        <h3 class="text-xl font-black text-slate-900">SBI Cashback Credit Card</h3>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">5% cashback on online transactions across all major e-commerce platforms without merchant restrictions. Direct auto-credit into statement.</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-2 text-xs">
                        <div class="bg-[#F4F8FC] p-3 rounded-xl">
                            <span class="block text-slate-400 text-[10px]">Annual Fee</span>
                            <span class="font-extrabold text-[#064A78]">₹999 (Fee waived at ₹2L spend)</span>
                        </div>
                        <div class="bg-[#F4F8FC] p-3 rounded-xl">
                            <span class="block text-slate-400 text-[10px]">Cashback Rate</span>
                            <span class="font-extrabold text-emerald-600">5% Online / 1% Offline</span>
                        </div>
                        <div class="bg-[#F4F8FC] p-3 rounded-xl col-span-2 sm:col-span-1">
                            <span class="block text-slate-400 text-[10px]">Min Income</span>
                            <span class="font-extrabold text-slate-800">₹30,000 / mo</span>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-4 flex flex-col justify-center space-y-3 lg:border-l lg:border-slate-100 lg:pl-6">
                    <a href="{{ route('register') }}" class="w-full py-3.5 rounded-xl bg-[#F15A24] text-white font-extrabold text-center text-xs shadow-md hover:bg-orange-600 transition">
                        Apply Now Online
                    </a>
                    <a href="{{ route('public.compare-credit-cards') }}" class="w-full py-2.5 rounded-xl border border-slate-200 text-slate-700 font-bold text-center text-xs hover:bg-slate-50 transition">
                        Compare with Other Cards
                    </a>
                </div>
            </div>

            <!-- Card Item 3 -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-8 space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-extrabold text-xs">Zero Fee</span>
                        <h3 class="text-xl font-black text-slate-900">IDFC FIRST Millennia Credit Card</h3>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">Lifetime free card with interest-free ATM cash withdrawals for up to 48 days and 10X reward points on birthday spends.</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-2 text-xs">
                        <div class="bg-[#F4F8FC] p-3 rounded-xl">
                            <span class="block text-slate-400 text-[10px]">Annual Fee</span>
                            <span class="font-extrabold text-emerald-600">Lifetime Free</span>
                        </div>
                        <div class="bg-[#F4F8FC] p-3 rounded-xl">
                            <span class="block text-slate-400 text-[10px]">Reward Points</span>
                            <span class="font-extrabold text-slate-800">Never Expire</span>
                        </div>
                        <div class="bg-[#F4F8FC] p-3 rounded-xl col-span-2 sm:col-span-1">
                            <span class="block text-slate-400 text-[10px]">Min Income</span>
                            <span class="font-extrabold text-slate-800">₹25,000 / mo</span>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-4 flex flex-col justify-center space-y-3 lg:border-l lg:border-slate-100 lg:pl-6">
                    <a href="{{ route('register') }}" class="w-full py-3.5 rounded-xl bg-[#F15A24] text-white font-extrabold text-center text-xs shadow-md hover:bg-orange-600 transition">
                        Apply Now Online
                    </a>
                    <a href="{{ route('public.compare-credit-cards') }}" class="w-full py-2.5 rounded-xl border border-slate-200 text-slate-700 font-bold text-center text-xs hover:bg-slate-50 transition">
                        Compare with Other Cards
                    </a>
                </div>
            </div>
        </div>

        <!-- FAQs & Disclaimer -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-xl font-extrabold text-slate-900">Frequently Asked Questions</h3>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-4 rounded-xl bg-[#F4F8FC] border border-slate-100">
                    <h4 class="font-bold text-slate-900 mb-1">What documents are required for credit card application?</h4>
                    <p>Usually, a PAN card, Aadhaar card for address proof, and latest 3 months salary slips or last 2 years ITR are required.</p>
                </div>
                <div class="p-4 rounded-xl bg-[#F4F8FC] border border-slate-100">
                    <h4 class="font-bold text-slate-900 mb-1">Does applying through FINDEAL affect my CIBIL score?</h4>
                    <p>No. Checking credit card options and submitting preliminary eligibility on FINDEAL is a soft enquiry and does not impact your credit score.</p>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 text-[11px] text-slate-400 leading-relaxed">
                * Disclaimer: Credit card issuance, credit limits, and final approval are at the sole discretion of partner banks. FINDEAL does not charge any application fee from customers.
            </div>
        </div>

    </div>
</div>
@endsection
