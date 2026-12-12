@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Become a FINDEAL Partner - Partner Network | FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Become a FINDEAL Partner. Help customers explore loans, check eligibility, and submit application leads.')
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
                <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">PARTNER NETWORK</span>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#06345B] leading-[1.15] tracking-tight">
                    @if(!empty($sections['main_heading']))
                        {{ $sections['main_heading'] }}
                    @else
                        Become a FINDEAL Partner with <span class="text-[#F4511E]">FINDEAL</span>
                    @endif
                </h1>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal max-w-2xl">
                    {{ $sections['subtitle'] ?? 'Assist customers with loan product referrals, basic eligibility inquiries, and document checklist guidance across personal, home, and business loan categories.' }}
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#agent-register" class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md shadow-orange-500/20 transition-all flex items-center gap-2 group">
                        <span>Apply to Get Started</span>
                        <i data-lucide="arrow-down" class="w-4 h-4 group-hover:translate-y-0.5 transition"></i>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl overflow-hidden shadow-xl border-4 border-white relative">
                    <img src="{{ asset('images/findeal_about_team.jpg') }}" alt="FINDEAL Partner Network" class="w-full h-auto object-cover max-h-[420px]">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. ABOUT THE FINDEAL PARTNER ROLE -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-4">
                <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">ROLE SUMMARY</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#06345B]">Understanding the FINDEAL Partner Role</h2>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    FINDEAL Partners focus on initial customer assistance—helping prospective borrowers understand product offerings, gathering basic contact details, and guiding applicants on required KYC documentation.
                </p>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Whether operating formal referral agreements or working flexibly to refer interested applicants, FINDEAL Partners manage everything seamlessly through FINDEAL lead management facilities.
                </p>
            </div>

            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                    <i data-lucide="users" class="w-5 h-5 text-[#064A78]"></i>
                    <h4 class="font-extrabold text-[#06345B] text-xs">Customer Guidance</h4>
                    <p class="text-[11px] text-slate-600">Explain loan terms and basic eligibility requirements.</p>
                </div>
                <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                    <i data-lucide="file-text" class="w-5 h-5 text-[#F4511E]"></i>
                    <h4 class="font-extrabold text-[#06345B] text-xs">Lead Assistance</h4>
                    <p class="text-[11px] text-slate-600">Gather basic applicant details for lead submission.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. PARTNER REGISTRATION FORM -->
<div id="agent-register" class="py-16 bg-[#F4F8FC]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">EXPRESS INTEREST</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#06345B]">FINDEAL Partner Application Form</h2>
            <p class="text-slate-600 text-xs sm:text-sm">Submit your details to express interest in joining our loan referral network.</p>
        </div>

        <div class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-sm">
            <form action="{{ route('public.submit-lead') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="lead_type" value="loan-agent-application">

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
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Location / City *</label>
                        <input type="text" name="city" required placeholder="e.g. Mumbai, Delhi, Bengaluru" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md transition">
                    Apply as FINDEAL Partner
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
