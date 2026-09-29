@extends('layouts.app')

@section('title', 'Compare Credit Cards - Side-by-Side Features & Fees | FINDEAL')
@section('meta_description', 'Compare credit card annual fees, reward rates, airport lounge access, and minimum income criteria side-by-side on FINDEAL.')

@section('content')
<div class="bg-[#032F4F] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <a href="{{ route('public.credit-cards') }}" class="hover:text-white transition">Credit Cards</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-[#F15A24]">Compare Credit Cards</span>
        </div>
        <h1 class="text-4xl sm:text-5xl font-black">Credit Card Comparison Engine</h1>
        <p class="text-slate-300 text-base mt-2 max-w-2xl">Filter and compare top credit cards across partner banks to choose the card that maximizes your annual savings.</p>
    </div>
</div>

<div class="py-16 bg-[#F4F8FC]" x-data="{ selectedCategory: 'all' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-2">
            <button @click="selectedCategory = 'all'" :class="{ 'bg-[#064A78] text-white shadow-md': selectedCategory === 'all', 'bg-white text-slate-700 border border-slate-200': selectedCategory !== 'all' }" class="px-5 py-2.5 rounded-xl text-xs font-bold transition">
                All Cards
            </button>
            <button @click="selectedCategory = 'cashback'" :class="{ 'bg-[#064A78] text-white shadow-md': selectedCategory === 'cashback', 'bg-white text-slate-700 border border-slate-200': selectedCategory !== 'cashback' }" class="px-5 py-2.5 rounded-xl text-xs font-bold transition">
                Cashback Cards
            </button>
            <button @click="selectedCategory = 'lifetime-free'" :class="{ 'bg-[#064A78] text-white shadow-md': selectedCategory === 'lifetime-free', 'bg-white text-slate-700 border border-slate-200': selectedCategory !== 'lifetime-free' }" class="px-5 py-2.5 rounded-xl text-xs font-bold transition">
                Lifetime Free
            </button>
            <button @click="selectedCategory = 'travel'" :class="{ 'bg-[#064A78] text-white shadow-md': selectedCategory === 'travel', 'bg-white text-slate-700 border border-slate-200': selectedCategory !== 'travel' }" class="px-5 py-2.5 rounded-xl text-xs font-bold transition">
                Travel & Lounge
            </button>
            <button @click="selectedCategory = 'fuel'" :class="{ 'bg-[#064A78] text-white shadow-md': selectedCategory === 'fuel', 'bg-white text-slate-700 border border-slate-200': selectedCategory !== 'fuel' }" class="px-5 py-2.5 rounded-xl text-xs font-bold transition">
                Fuel Savings
            </button>
        </div>

        <!-- Comparison Table -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#032F4F] text-white text-xs uppercase tracking-wider font-bold">
                            <th class="p-5">Card Name & Bank</th>
                            <th class="p-5">Category</th>
                            <th class="p-5">Joining Fee</th>
                            <th class="p-5">Annual Fee</th>
                            <th class="p-5">Reward / Cashback</th>
                            <th class="p-5">Lounge Access</th>
                            <th class="p-5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-medium">
                        
                        <!-- Row 1 -->
                        <tr x-show="selectedCategory === 'all' || selectedCategory === 'cashback'" class="hover:bg-slate-50 transition">
                            <td class="p-5">
                                <div class="font-black text-slate-900 text-sm">HDFC Millennia Credit Card</div>
                                <div class="text-[11px] text-slate-500">HDFC Bank</div>
                            </td>
                            <td class="p-5"><span class="px-2.5 py-1 rounded-md bg-blue-100 text-[#064A78] font-bold">Cashback</span></td>
                            <td class="p-5 text-slate-800 font-bold">₹1,000 + GST</td>
                            <td class="p-5 text-slate-800">₹1,000 (Waived @ ₹1L spend)</td>
                            <td class="p-5 text-emerald-600 font-extrabold">5% Cashback on Amazon/Flipkart</td>
                            <td class="p-5 text-slate-700">8 Domestic visits/yr</td>
                            <td class="p-5 text-right">
                                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-[#F15A24] text-white font-extrabold shadow-xs hover:bg-orange-600 transition inline-block">Apply</a>
                            </td>
                        </tr>

                        <!-- Row 2 -->
                        <tr x-show="selectedCategory === 'all' || selectedCategory === 'lifetime-free' || selectedCategory === 'cashback'" class="hover:bg-slate-50 transition">
                            <td class="p-5">
                                <div class="font-black text-slate-900 text-sm">Amazon Pay ICICI Credit Card</div>
                                <div class="text-[11px] text-slate-500">ICICI Bank</div>
                            </td>
                            <td class="p-5"><span class="px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-800 font-bold">Lifetime Free</span></td>
                            <td class="p-5 text-emerald-600 font-bold">₹0 (Free)</td>
                            <td class="p-5 text-emerald-600 font-bold">₹0 (Free Forever)</td>
                            <td class="p-5 text-emerald-600 font-extrabold">5% Unlimited Prime Cashback</td>
                            <td class="p-5 text-slate-400">Not Applicable</td>
                            <td class="p-5 text-right">
                                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-[#F15A24] text-white font-extrabold shadow-xs hover:bg-orange-600 transition inline-block">Apply</a>
                            </td>
                        </tr>

                        <!-- Row 3 -->
                        <tr x-show="selectedCategory === 'all' || selectedCategory === 'travel'" class="hover:bg-slate-50 transition">
                            <td class="p-5">
                                <div class="font-black text-slate-900 text-sm">Axis Bank Atlas Credit Card</div>
                                <div class="text-[11px] text-slate-500">Axis Bank</div>
                            </td>
                            <td class="p-5"><span class="px-2.5 py-1 rounded-md bg-purple-100 text-purple-800 font-bold">Travel</span></td>
                            <td class="p-5 text-slate-800 font-bold">₹5,000 + GST</td>
                            <td class="p-5 text-slate-800">₹5,000 + GST</td>
                            <td class="p-5 text-purple-700 font-extrabold">5 EDGE Miles / ₹100 on Flights</td>
                            <td class="p-5 text-slate-700 font-bold">18 Visits (Domestic + Intl)</td>
                            <td class="p-5 text-right">
                                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-[#F15A24] text-white font-extrabold shadow-xs hover:bg-orange-600 transition inline-block">Apply</a>
                            </td>
                        </tr>

                        <!-- Row 4 -->
                        <tr x-show="selectedCategory === 'all' || selectedCategory === 'fuel'" class="hover:bg-slate-50 transition">
                            <td class="p-5">
                                <div class="font-black text-slate-900 text-sm">BPCL SBI Card Octane</div>
                                <div class="text-[11px] text-slate-500">SBI Card</div>
                            </td>
                            <td class="p-5"><span class="px-2.5 py-1 rounded-md bg-amber-100 text-amber-800 font-bold">Fuel</span></td>
                            <td class="p-5 text-slate-800 font-bold">₹1,499 + GST</td>
                            <td class="p-5 text-slate-800">₹1,499 (Waived @ ₹2L spend)</td>
                            <td class="p-5 text-amber-700 font-extrabold">7.25% Value back on BPCL fuel</td>
                            <td class="p-5 text-slate-700">4 Domestic visits/yr</td>
                            <td class="p-5 text-right">
                                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-[#F15A24] text-white font-extrabold shadow-xs hover:bg-orange-600 transition inline-block">Apply</a>
                            </td>
                        </tr>

                        <!-- Row 5 -->
                        <tr x-show="selectedCategory === 'all' || selectedCategory === 'lifetime-free'" class="hover:bg-slate-50 transition">
                            <td class="p-5">
                                <div class="font-black text-slate-900 text-sm">IDFC FIRST Select Credit Card</div>
                                <div class="text-[11px] text-slate-500">IDFC FIRST Bank</div>
                            </td>
                            <td class="p-5"><span class="px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-800 font-bold">Lifetime Free</span></td>
                            <td class="p-5 text-emerald-600 font-bold">₹0 (Free)</td>
                            <td class="p-5 text-emerald-600 font-bold">₹0 (Free Forever)</td>
                            <td class="p-5 text-emerald-600 font-extrabold">6X Rewards & Non-expiring points</td>
                            <td class="p-5 text-slate-700">4 Domestic visits/quarter</td>
                            <td class="p-5 text-right">
                                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-[#F15A24] text-white font-extrabold shadow-xs hover:bg-orange-600 transition inline-block">Apply</a>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
