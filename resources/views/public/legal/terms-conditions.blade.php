@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Terms & Conditions | FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Read FINDEAL terms and conditions for using our website, comparison tools, and financial referral services.')
@if(!empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')
<section class="py-12 sm:py-16 bg-[#F4F7FB] border-b border-slate-200/60">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block">FINDEAL USER AGREEMENT</span>
        <h1 class="text-3xl sm:text-4xl font-black text-[#032F4F] tracking-tight">{{ $sections['main_heading'] ?? 'Terms & Conditions' }}</h1>
        <p class="text-slate-600 text-xs sm:text-sm font-medium">{{ $sections['subtitle'] ?? 'Last updated: January 2026' }}</p>
    </div>
</section>

@include('partials.cms-page-extras')

<section class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 text-slate-700 text-xs sm:text-sm font-normal leading-relaxed">
        
        <div class="space-y-3">
            <h2 class="text-lg font-black text-[#032F4F]">1. Platform Overview</h2>
            <p>FINDEAL is a digital financial aggregator and technology platform that connects prospective borrowers with regulated Indian banks, NBFCs, and financial institutions. FINDEAL is not a direct lender.</p>
        </div>

        <div class="space-y-3">
            <h2 class="text-lg font-black text-[#032F4F]">2. User Responsibilities</h2>
            <p>Users agree to provide true, accurate, and current information when submitting loan applications or lead forms. Providing false or misleading documents may result in immediate rejection by lending partners.</p>
        </div>

        <div class="space-y-3">
            <h2 class="text-lg font-black text-[#032F4F]">3. Loan Approvals & Rates</h2>
            <p>All loan sanctions, interest rates, processing fees, and credit limits are determined solely by partner banks and NBFCs based on individual credit profiles and underwriting policies.</p>
        </div>

        <div class="space-y-3">
            <h2 class="text-lg font-black text-[#032F4F]">4. Contact & Support</h2>
            <p>For questions regarding terms of service, contact <a href="mailto:info@findeal.in" class="text-[#064A78] font-bold underline">info@findeal.in</a>.</p>
        </div>

    </div>
</section>
@endsection
