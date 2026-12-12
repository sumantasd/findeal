@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Business Enquiry & Collaboration | FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Submit a business enquiry to discuss partnerships, loan distribution, or technology platform integrations with FINDEAL.')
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
            <span class="text-[#F4511E] font-bold">Business Enquiry</span>
        </div>

        <div class="max-w-3xl space-y-4">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">COMMERCIAL COLLABORATION</span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#06345B] leading-[1.15] tracking-tight">
                @if(!empty($sections['main_heading']))
                    {{ $sections['main_heading'] }}
                @else
                    Let’s Discuss Your <span class="text-[#F4511E]">Business Requirements</span>
                @endif
            </h1>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal">
                {{ $sections['subtitle'] ?? 'Whether you represent a financial institution, distribution network, corporate affiliate, or technology integrator, we welcome strategic business enquiries.' }}
            </p>
        </div>
    </div>
</div>

@include('partials.cms-page-extras')
    </div>
</div>

<!-- 2. BUSINESS ENQUIRY FORM & CONTACT INFO -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <!-- Left Form Column -->
            <div class="lg:col-span-7 bg-[#F4F8FC] p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-sm space-y-6">
                <h2 class="text-xl font-black text-[#06345B]">Submit Business Enquiry</h2>

                <form action="{{ route('public.submit-lead') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="lead_type" value="business-enquiry">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 mb-1">Full Name *</label>
                            <input type="text" name="full_name" required placeholder="Your full name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 mb-1">Organization / Business Name *</label>
                            <input type="text" name="company_name" required placeholder="Company or Firm Name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 mb-1">Work Email *</label>
                            <input type="email" name="email" required placeholder="name@company.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 mb-1">Mobile Number *</label>
                            <input type="tel" name="phone" required placeholder="10-digit mobile number" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Enquiry Category *</label>
                        <select name="employment_type" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                            <option value="partnership">Institutional Partnership</option>
                            <option value="lending">Lending / NBFC Collaboration</option>
                            <option value="dsa">Loan Distribution Network</option>
                            <option value="tech">Technology Integration</option>
                            <option value="general">General Business Enquiry</option>
                        </select>
                    </div>

                    <div class="flex items-start gap-2 pt-2">
                        <input type="checkbox" required id="biz_consent" class="mt-0.5 rounded text-[#064A78] focus:ring-[#064A78]">
                        <label for="biz_consent" class="text-[11px] text-slate-500">I consent to FINDEAL contacting my organization regarding this business enquiry.</label>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md transition">
                        Submit Business Enquiry Now
                    </button>
                </form>
            </div>

            <!-- Right Contact Details Column -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-4">
                    <h3 class="font-black text-[#06345B] text-lg">Verified Contact Information</h3>

                    <div class="space-y-3 text-xs text-slate-600">
                        <div class="flex items-start gap-3">
                            <i data-lucide="mail" class="w-4 h-4 text-[#064A78] shrink-0 mt-0.5"></i>
                            <div>
                                <strong class="text-slate-800 block">Official Email:</strong>
                                <a href="mailto:info@findeal.in" class="hover:text-[#F15A24] transition font-semibold">info@findeal.in</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i data-lucide="phone" class="w-4 h-4 text-[#064A78] shrink-0 mt-0.5"></i>
                            <div class="space-y-1">
                                <strong class="text-slate-800 block">Official Phone Numbers:</strong>
                                <a href="tel:+919800210503" class="block hover:text-[#F15A24] transition font-semibold">+91 98002 10503</a>
                                <a href="tel:+917679096826" class="block hover:text-[#F15A24] transition font-semibold">+91 76790 96826</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
