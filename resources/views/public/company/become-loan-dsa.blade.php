@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Become a FINDEAL Partner - Register Online | FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Become a FINDEAL Partner. Access 25+ banks & NBFCs, real-time Partner Portal, and transparent commission tracking.')
@if(!empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')

<!-- 1. HERO SECTION -->
<div class="bg-[#F4F8FC] pt-8 pb-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#064A78] transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('public.about-us') }}" class="hover:text-[#064A78] transition">Company</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-[#F4511E] font-bold">Become a FINDEAL Partner</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">FINDEAL PARTNER PROGRAM</span>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#06345B] leading-[1.15] tracking-tight">
                    @if(!empty($sections['main_heading']))
                        {{ $sections['main_heading'] }}
                    @else
                        Become a FINDEAL Partner with <span class="text-[#F4511E]">FINDEAL</span>
                    @endif
                </h1>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal max-w-2xl">
                    {{ $sections['subtitle'] ?? 'Connect eligible borrowers with top banks and NBFCs, manage loan leads seamlessly through our partner portal, and build a rewarding financial distribution business.' }}
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#dsa-register" class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md shadow-orange-500/20 transition-all flex items-center gap-2 group">
                        <span>Register Your Interest</span>
                        <i data-lucide="arrow-down" class="w-4 h-4 group-hover:translate-y-0.5 transition"></i>
                    </a>
                    <a href="{{ route('login') }}" class="px-6 py-3.5 rounded-full bg-white hover:bg-slate-50 text-[#06345B] border border-slate-300 font-extrabold text-xs sm:text-sm shadow-xs transition flex items-center gap-2">
                        <i data-lucide="lock" class="w-4 h-4 text-[#064A78]"></i>
                        <span>Partner Login</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl overflow-hidden shadow-xl border-4 border-white relative">
                    <img src="{{ asset('images/findeal_partner_handshake.jpg') }}" alt="Become a FINDEAL Partner" class="w-full h-auto object-cover max-h-[420px]">
                    <div class="absolute bottom-4 left-4 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-md border border-slate-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#064A78] text-white flex items-center justify-center shrink-0">
                            <i data-lucide="award" class="w-5 h-5 text-[#F4511E]"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-900">FINDEAL Partner Program</h4>
                            <p class="text-[10px] text-slate-500 font-medium">Digital Lead Management</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. WHAT IS A FINDEAL PARTNER & BENEFITS -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-4">
                <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">ROLE & RESPONSIBILITIES</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#06345B]">Who is a FINDEAL Partner?</h2>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    A FINDEAL Partner acts as a referral and business partner connecting individuals and small businesses in need of capital with suitable institutional lenders. FINDEAL Partners assist borrowers with basic loan documentation and eligibility checks.
                </p>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    At FINDEAL, registered partners get access to a dedicated Partner Portal where they can submit loan leads, track application statuses from sanction to disbursal, and view commission payouts.
                </p>
            </div>

            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 text-[#064A78]"></i>
                    <h4 class="font-extrabold text-[#06345B] text-xs">Digital Partner Portal</h4>
                    <p class="text-[11px] text-slate-600">Track leads, sanctions, and disbursals in real time.</p>
                </div>
                <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                    <i data-lucide="building-2" class="w-5 h-5 text-[#F4511E]"></i>
                    <h4 class="font-extrabold text-[#06345B] text-xs">25+ Lender Options</h4>
                    <p class="text-[11px] text-slate-600">Refer personal, home, business, and LAP leads.</p>
                </div>
                <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                    <i data-lucide="file-check" class="w-5 h-5 text-emerald-600"></i>
                    <h4 class="font-extrabold text-[#06345B] text-xs">Documentation Guidance</h4>
                    <p class="text-[11px] text-slate-600">Complete document checklists to reduce rejections.</p>
                </div>
                <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                    <i data-lucide="shield-check" class="w-5 h-5 text-purple-600"></i>
                    <h4 class="font-extrabold text-[#06345B] text-xs">Transparent Payouts</h4>
                    <p class="text-[11px] text-slate-600">Clear commission reporting and timely payouts.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. PARTNER REGISTRATION FORM -->
<div id="dsa-register" class="py-16 bg-[#F4F8FC]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">REGISTER ONLINE</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#06345B]">FINDEAL Partner Registration Form</h2>
            <p class="text-slate-600 text-xs sm:text-sm">Fill out your details to express interest in joining the FINDEAL Partner Network.</p>
        </div>

        <div class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-sm">
            <form action="{{ route('public.submit-lead') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="lead_type" value="dsa-registration">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Full Name *</label>
                        <input type="text" name="full_name" required placeholder="Enter full name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Mobile Number *</label>
                        <input type="tel" name="phone" required placeholder="10-digit mobile number" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="name@domain.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">City / Location *</label>
                        <input type="text" name="city" required placeholder="e.g. Mumbai, Delhi, Kolkata" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Current Occupation / Business Background</label>
                    <select name="employment_type" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                        <option value="dsa">Existing Financial Partner</option>
                        <option value="ca-lawyer">CA / Financial Consultant</option>
                        <option value="real-estate">Real Estate Broker</option>
                        <option value="business">Business Owner</option>
                        <option value="other">Other Professional</option>
                    </select>
                </div>

                <div class="flex items-start gap-2 pt-2">
                    <input type="checkbox" required id="dsa_consent" class="mt-0.5 rounded text-[#064A78] focus:ring-[#064A78]">
                    <label for="dsa_consent" class="text-[11px] text-slate-500">I agree to be contacted by FINDEAL regarding FINDEAL Partner registration and onboarding procedures.</label>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md transition">
                    Register Partner Interest Now
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
