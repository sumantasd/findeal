@extends('layouts.app')

@section('title', 'Credit Cards - Compare & Apply for Best Cards | FINDEAL')
@section('meta_description', 'Compare cashback, rewards, lifetime free, travel and fuel credit cards from India\'s leading banks on FINDEAL.')

@section('content')
<div class="bg-[#032F4F] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-[#F15A24]">Credit Cards</span>
        </div>
        <h1 class="text-4xl sm:text-5xl font-black">Explore & Compare Credit Cards</h1>
        <p class="text-slate-300 text-base mt-2 max-w-2xl">Find the ideal credit card for your lifestyle. Enjoy lifetime free offers, instant cashback, airport lounge access, and premium reward points.</p>
    </div>
</div>

<div class="py-16 bg-[#F4F8FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <!-- Credit Card Quick Tools Banner -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('public.credit-cards.eligibility') }}" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition flex items-center gap-4 group">
                <div class="w-12 h-12 rounded-xl bg-[#F4F8FC] text-[#064A78] group-hover:bg-[#064A78] group-hover:text-white transition flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 group-hover:text-[#064A78] transition">Card Eligibility Checker</h3>
                    <p class="text-xs text-slate-500">Check instant pre-approved cards based on income</p>
                </div>
            </a>

            <a href="{{ route('public.compare-credit-cards') }}" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition flex items-center gap-4 group">
                <div class="w-12 h-12 rounded-xl bg-[#F4F8FC] text-[#064A78] group-hover:bg-[#064A78] group-hover:text-white transition flex items-center justify-center shrink-0">
                    <i data-lucide="scale" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 group-hover:text-[#064A78] transition">Compare Cards Side-by-Side</h3>
                    <p class="text-xs text-slate-500">Compare annual fees, interest & reward rates</p>
                </div>
            </a>

            <a href="{{ route('public.credit-cards.offers') }}" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition flex items-center gap-4 group">
                <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#F15A24] group-hover:bg-[#F15A24] group-hover:text-white transition flex items-center justify-center shrink-0">
                    <i data-lucide="percent" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 group-hover:text-[#F15A24] transition">Exclusive Card Offers</h3>
                    <p class="text-xs text-slate-500">Welcome vouchers, Amazon cards & bonus points</p>
                </div>
            </a>
        </div>

        <!-- Card Categories Grid -->
        <div>
            <h2 class="text-2xl font-black text-slate-900 mb-6">Credit Card Categories</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($categories as $cat)
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition flex flex-col justify-between group">
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-[#F4F8FC] text-[#064A78] group-hover:bg-[#F15A24] group-hover:text-white transition flex items-center justify-center mb-4">
                                <i data-lucide="{{ $cat['icon'] }}" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-900 mb-2">{{ $cat['name'] }}</h3>
                            <p class="text-xs text-slate-500 leading-relaxed mb-6">{{ $cat['desc'] }}</p>
                        </div>
                        <a href="{{ route('public.credit-cards.category', $cat['slug']) }}" class="w-full py-2.5 rounded-xl bg-[#F4F8FC] text-[#064A78] font-bold text-xs text-center hover:bg-[#064A78] hover:text-white transition flex items-center justify-center gap-1.5">
                            Explore Cards <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Featured Popular Credit Cards -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-slate-100 pb-6">
                <div>
                    <h3 class="text-xl font-black text-slate-900">Popular Partner Credit Cards</h3>
                    <p class="text-xs text-slate-500">Handpicked credit cards with maximum rewards and lowest joining fees</p>
                </div>
                <a href="{{ route('public.compare-credit-cards') }}" class="px-5 py-2 rounded-xl bg-[#064A78] text-white text-xs font-bold hover:bg-[#032F4F] transition self-start sm:self-auto">
                    Compare All Cards
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="border border-slate-200 rounded-2xl p-6 flex flex-col justify-between hover:border-[#064A78] transition">
                    <div class="space-y-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="px-2.5 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase">Lifetime Free</span>
                                <h4 class="font-extrabold text-slate-900 text-base mt-1">HDFC Millennia Credit Card</h4>
                                <p class="text-xs text-slate-500">HDFC Bank</p>
                            </div>
                            <div class="w-12 h-8 bg-slate-800 rounded-md flex items-center justify-center text-white text-[10px] font-bold">HDFC</div>
                        </div>

                        <ul class="text-xs space-y-2 text-slate-600 border-y border-slate-100 py-3">
                            <li class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> 5% Cashback on Amazon, Flipkart & Swiggy</li>
                            <li class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> 1% Cashback on offline spends & wallet reloads</li>
                            <li class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> 8 complimentary domestic lounge visits/yr</li>
                        </ul>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Joining Fee</span>
                                <span class="font-extrabold text-slate-800">₹1,000 (Waived)</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Min Monthly Income</span>
                                <span class="font-extrabold text-slate-800">₹35,000</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('register') }}" class="w-full mt-6 py-3 rounded-xl bg-[#F15A24] text-white font-extrabold text-center text-xs shadow-xs hover:bg-orange-600 transition">
                        Apply Now
                    </a>
                </div>

                <!-- Card 2 -->
                <div class="border border-slate-200 rounded-2xl p-6 flex flex-col justify-between hover:border-[#064A78] transition">
                    <div class="space-y-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="px-2.5 py-0.5 rounded-md bg-blue-100 text-[#064A78] text-[10px] font-black uppercase">Instant Cashbacks</span>
                                <h4 class="font-extrabold text-slate-900 text-base mt-1">Amazon Pay ICICI Card</h4>
                                <p class="text-xs text-slate-500">ICICI Bank</p>
                            </div>
                            <div class="w-12 h-8 bg-[#064A78] rounded-md flex items-center justify-center text-white text-[10px] font-bold">ICICI</div>
                        </div>

                        <ul class="text-xs space-y-2 text-slate-600 border-y border-slate-100 py-3">
                            <li class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> 5% Unlimited cashback for Prime members</li>
                            <li class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> Lifetime free with zero joining & annual fees</li>
                            <li class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> 1% Fuel surcharge waiver across India</li>
                        </ul>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Annual Fee</span>
                                <span class="font-extrabold text-emerald-600">Lifetime Free</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Min Monthly Income</span>
                                <span class="font-extrabold text-slate-800">₹25,000</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('register') }}" class="w-full mt-6 py-3 rounded-xl bg-[#F15A24] text-white font-extrabold text-center text-xs shadow-xs hover:bg-orange-600 transition">
                        Apply Now
                    </a>
                </div>

                <!-- Card 3 -->
                <div class="border border-slate-200 rounded-2xl p-6 flex flex-col justify-between hover:border-[#064A78] transition">
                    <div class="space-y-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="px-2.5 py-0.5 rounded-md bg-purple-100 text-purple-800 text-[10px] font-black uppercase">Travel & Lounge</span>
                                <h4 class="font-extrabold text-slate-900 text-base mt-1">Axis Bank Atlas Credit Card</h4>
                                <p class="text-xs text-slate-500">Axis Bank</p>
                            </div>
                            <div class="w-12 h-8 bg-rose-900 rounded-md flex items-center justify-center text-white text-[10px] font-bold">AXIS</div>
                        </div>

                        <ul class="text-xs space-y-2 text-slate-600 border-y border-slate-100 py-3">
                            <li class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> 5 EDGE Miles per ₹100 on airlines & hotels</li>
                            <li class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> 18 international & domestic airport lounge visits</li>
                            <li class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i> 1:2 mile transfer ratio to 10+ airlines</li>
                        </ul>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Annual Fee</span>
                                <span class="font-extrabold text-slate-800">₹5,000</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Min Monthly Income</span>
                                <span class="font-extrabold text-slate-800">₹1,00,000</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('register') }}" class="w-full mt-6 py-3 rounded-xl bg-[#F15A24] text-white font-extrabold text-center text-xs shadow-xs hover:bg-orange-600 transition">
                        Apply Now
                    </a>
                </div>
            </div>
        </div>

        <!-- General Card Application Enquiry Form -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-4">
                <span class="px-3 py-1 rounded-full bg-orange-100 text-[#F15A24] text-xs font-bold uppercase">Quick Application</span>
                <h3 class="text-3xl font-black text-slate-900">Need Help Choosing the Right Credit Card?</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Fill in your details below. Our credit card specialists will analyze your profile and match you with pre-approved cards with the highest approval probability.</p>
                <div class="flex flex-wrap gap-4 text-xs font-bold text-slate-700 pt-2">
                    <div class="flex items-center gap-2"><i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i> No CIBIL Impact</div>
                    <div class="flex items-center gap-2"><i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i> Instant Eligibility Result</div>
                    <div class="flex items-center gap-2"><i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i> 100% Paperless Digital Process</div>
                </div>
            </div>

            <div class="lg:col-span-5 bg-[#F4F8FC] p-6 rounded-2xl border border-slate-200">
                <form action="{{ route('public.submit-lead') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="loan_category_id" value="{{ $loanCategories->first()->id ?? 1 }}">
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Full Name</label>
                        <input type="text" name="full_name" required placeholder="Enter full name" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Mobile Number</label>
                        <input type="tel" name="phone" required placeholder="10-digit mobile number" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
                        <input type="email" name="email" required placeholder="Enter email address" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Monthly Income (₹)</label>
                        <input type="number" name="monthly_income" required placeholder="Monthly net income" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-[#F15A24] text-white font-extrabold text-xs shadow-md hover:bg-orange-600 transition">
                        Find Best Eligible Cards
                    </button>
                    <p class="text-[10px] text-slate-400 text-center">By submitting, you agree to FINDEAL Terms & Privacy Policy.</p>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
