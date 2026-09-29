@extends('layouts.app')

@section('title', 'Exclusive Credit Card Offers & Welcome Bonuses | FINDEAL')
@section('meta_description', 'Discover verified credit card offers, Amazon gift vouchers, bonus reward points, and cashback deals from top Indian banks on FINDEAL.')

@section('content')
<div class="bg-[#032F4F] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <a href="{{ route('public.credit-cards') }}" class="hover:text-white transition">Credit Cards</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-[#F15A24]">Credit Card Offers</span>
        </div>
        <h1 class="text-4xl sm:text-5xl font-black">Latest Credit Card Offers & Deals</h1>
        <p class="text-slate-300 text-base mt-2 max-w-2xl">Claim special welcome benefits, Amazon gift cards, and joining fee waivers on verified credit card applications.</p>
    </div>
</div>

<div class="py-16 bg-[#F4F8FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Offer 1 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between hover:border-[#F15A24] transition">
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="px-3 py-1 rounded-full bg-orange-100 text-[#F15A24] font-black text-xs">Limited Period</span>
                        <span class="text-xs font-bold text-slate-400">Valid till Month End</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-900">₹1,500 Amazon Voucher Offer</h3>
                        <p class="text-xs text-slate-500 mt-1">Get ₹1,500 Amazon Gift Voucher upon approval of HDFC MoneyBack+ Credit Card through FINDEAL.</p>
                    </div>

                    <div class="bg-[#F4F8FC] p-4 rounded-2xl text-xs space-y-2">
                        <div class="flex justify-between font-bold">
                            <span class="text-slate-500">Bank</span>
                            <span class="text-slate-800">HDFC Bank</span>
                        </div>
                        <div class="flex justify-between font-bold">
                            <span class="text-slate-500">Joining Benefit</span>
                            <span class="text-emerald-600">500 CashPoints + Voucher</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('register') }}" class="w-full mt-6 py-3 rounded-xl bg-[#F15A24] text-white font-extrabold text-center text-xs shadow-xs hover:bg-orange-600 transition">
                    Apply & Claim Offer
                </a>
            </div>

            <!-- Offer 2 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between hover:border-[#F15A24] transition">
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-black text-xs">Zero Fee Deal</span>
                        <span class="text-xs font-bold text-slate-400">Ongoing Offer</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-900">Lifetime Free Upgrade Offer</h3>
                        <p class="text-xs text-slate-500 mt-1">Apply for IDFC FIRST Credit Card and get lifetime zero annual fee + 1,000 bonus reward points.</p>
                    </div>

                    <div class="bg-[#F4F8FC] p-4 rounded-2xl text-xs space-y-2">
                        <div class="flex justify-between font-bold">
                            <span class="text-slate-500">Bank</span>
                            <span class="text-slate-800">IDFC FIRST Bank</span>
                        </div>
                        <div class="flex justify-between font-bold">
                            <span class="text-slate-500">Joining Fee</span>
                            <span class="text-emerald-600">₹0 (Lifetime Free)</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('register') }}" class="w-full mt-6 py-3 rounded-xl bg-[#F15A24] text-white font-extrabold text-center text-xs shadow-xs hover:bg-orange-600 transition">
                    Apply & Claim Offer
                </a>
            </div>

            <!-- Offer 3 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between hover:border-[#F15A24] transition">
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-[#064A78] font-black text-xs">Lounge Pass Bonus</span>
                        <span class="text-xs font-bold text-slate-400">Exclusive</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-900">Complimentary Flight Voucher</h3>
                        <p class="text-xs text-slate-500 mt-1">Get 1 free domestic flight ticket voucher upon spending ₹50,000 within 60 days on Axis Vistara Card.</p>
                    </div>

                    <div class="bg-[#F4F8FC] p-4 rounded-2xl text-xs space-y-2">
                        <div class="flex justify-between font-bold">
                            <span class="text-slate-500">Bank</span>
                            <span class="text-slate-800">Axis Bank</span>
                        </div>
                        <div class="flex justify-between font-bold">
                            <span class="text-slate-500">Bonus Benefit</span>
                            <span class="text-emerald-600">Economy Flight Ticket</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('register') }}" class="w-full mt-6 py-3 rounded-xl bg-[#F15A24] text-white font-extrabold text-center text-xs shadow-xs hover:bg-orange-600 transition">
                    Apply & Claim Offer
                </a>
            </div>

        </div>

    </div>
</div>
@endsection
