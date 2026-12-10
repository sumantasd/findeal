@extends('layouts.app')

@section('title', 'Become an Authorized FINDEAL Franchise Partner | Loan Service Centre')
@section('meta_description', 'Apply to operate an Authorized FINDEAL Loan Service Centre. Franchise Fee: ₹8,449 + Applicable GST.')

@section('content')
<div class="bg-[#F4F8FC]">

    <!-- Hero Banner -->
    <section class="bg-gradient-to-br from-[#06345B] via-[#064A78] to-[#032F4F] text-white py-14 sm:py-20 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-[#FF6500]/50 text-orange-300 text-xs font-extrabold uppercase tracking-wider">
                    <i data-lucide="award" class="w-4 h-4 text-[#FF6500]"></i>
                    <span>Authorized Loan Service Centre</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black leading-[1.12] tracking-tight">
                    Become an Authorized FINDEAL Franchise Partner
                </h1>

                <p class="text-slate-200 text-sm sm:text-base leading-relaxed max-w-2xl">
                    Partner with Findeal Financial Services Private Limited to operate an Authorized Loan Service Centre in your locality and connect borrowers with 50+ leading banks and NBFCs.
                </p>

                <!-- Franchise Fee Highlight Box -->
                <div class="inline-flex flex-wrap items-center gap-4 px-5 py-3.5 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-md">
                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-orange-300">One-Time Onboarding</span>
                        <span class="text-lg sm:text-xl font-black text-white">
                            Franchise Fee: ₹{{ number_format($fee['base_amount'], 0) }} + Applicable GST
                        </span>
                    </div>
                    <span class="text-xs text-slate-200 border-l border-white/20 pl-4">
                        Total Payable: ₹{{ number_format($fee['total_amount'], 2) }} (incl. {{ number_format($fee['gst_rate'], 0) }}% GST)
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('partner.franchise.apply') }}"
                       class="px-7 py-3.5 rounded-xl bg-gradient-to-r from-[#FF6500] to-[#F15A24] hover:from-[#e55a00] hover:to-[#d94d1a] text-white font-extrabold text-sm shadow-lg transition-all inline-flex items-center gap-2">
                        <span>Start Franchise Application</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('login', ['portal' => 'partner']) }}"
                       class="px-6 py-3.5 rounded-xl bg-white text-[#06345B] hover:bg-slate-100 font-extrabold text-sm shadow-sm transition-all inline-flex items-center gap-2">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        <span>Existing Partner Login</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-3xl overflow-hidden shadow-2xl border-4 border-white/20">
                    <img src="{{ asset('images/findeal_partner_handshake.jpg') }}" alt="FINDEAL Authorized Loan Service Centre Partner" class="w-full h-auto object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits & Eligible Applicant Categories -->
    <section class="py-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black uppercase tracking-widest text-[#F4511E]">Why Partner With FINDEAL</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#06345B]">Benefits of Your Loan Service Centre</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-2">
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center">
                    <i data-lucide="building-2" class="w-5 h-5"></i>
                </div>
                <h3 class="text-base font-black text-[#06345B]">50+ Banks &amp; NBFC Tie-Ups</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Offer Salaried Personal, Home, Business, Professional, Loan Against Property, and Auto Loans from one unified portal.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-2">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#06345B] flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <h3 class="text-base font-black text-[#06345B]">Authorized Centre Identity</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Dedicated Partner Code activation upon KYC approval, digital lead tracking, and structured compliance support.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-2">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
                <h3 class="text-base font-black text-[#06345B]">Transparent Payouts</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Track eligible commissions on verified loan disbursements with clear TDS statements and settlement records.</p>
            </div>
        </div>

        <!-- 5-Step Process & Required Documents -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-lg font-black text-[#06345B]">5-Step Franchise Registration Process</h3>
                <ol class="space-y-3 text-xs text-slate-700 font-medium">
                    <li class="flex items-start gap-3"><span class="w-6 h-6 rounded-full bg-[#06345B] text-white font-black flex items-center justify-center shrink-0">1</span><span>Select Applicant Category &amp; submit Personal, Residential &amp; Business details.</span></li>
                    <li class="flex items-start gap-3"><span class="w-6 h-6 rounded-full bg-[#06345B] text-white font-black flex items-center justify-center shrink-0">2</span><span>Upload mandatory KYC documents securely.</span></li>
                    <li class="flex items-start gap-3"><span class="w-6 h-6 rounded-full bg-[#06345B] text-white font-black flex items-center justify-center shrink-0">3</span><span>Review &amp; accept the FINDEAL Franchise Agreement via Mobile OTP.</span></li>
                    <li class="flex items-start gap-3"><span class="w-6 h-6 rounded-full bg-[#06345B] text-white font-black flex items-center justify-center shrink-0">4</span><span>Pay the one-time <strong>Franchise Fee (₹{{ number_format($fee['base_amount'], 0) }} + Applicable GST)</strong> via Razorpay.</span></li>
                    <li class="flex items-start gap-3"><span class="w-6 h-6 rounded-full bg-[#F4511E] text-white font-black flex items-center justify-center shrink-0">5</span><span>Submit for Admin verification &amp; Partner Code activation.</span></li>
                </ol>
            </div>

            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-lg font-black text-[#06345B]">Required Documents Checklist</h3>
                <ul class="space-y-2.5 text-xs text-slate-700 font-semibold">
                    <li class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50"><span>1. PAN Card</span><span class="text-rose-600 font-extrabold">Mandatory</span></li>
                    <li class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50"><span>2. Aadhaar Card</span><span class="text-rose-600 font-extrabold">Mandatory</span></li>
                    <li class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50"><span>3. Applicant Selfie / Passport Photo</span><span class="text-rose-600 font-extrabold">Mandatory</span></li>
                    <li class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50"><span>4. Cancelled Cheque / Bank Proof</span><span class="text-rose-600 font-extrabold">Mandatory</span></li>
                    <li class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50"><span>5. Trade License / GST Certificate</span><span class="text-slate-500 font-bold">Optional</span></li>
                </ul>
            </div>
        </div>

        <div class="text-center pt-4">
            <a href="{{ route('partner.franchise.apply') }}"
               class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-[#F4511E] hover:bg-[#d84315] text-white font-black text-sm shadow-lg transition">
                <span>Apply for Authorized Franchise Partner</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </section>

</div>
@endsection
