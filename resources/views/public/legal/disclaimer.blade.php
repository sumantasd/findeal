@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Disclaimer | FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Official disclaimer regarding financial offers, interest rates, and lending partner disclosures on FINDEAL.')
@if(!empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')
<section class="py-12 sm:py-16 bg-[#F4F7FB] border-b border-slate-200/60">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block">LEGAL DISCLOSURE</span>
        <h1 class="text-3xl sm:text-4xl font-black text-[#032F4F] tracking-tight">{{ $sections['main_heading'] ?? 'Disclaimer' }}</h1>
        <p class="text-slate-600 text-xs sm:text-sm font-medium">{{ $sections['subtitle'] ?? 'Last updated: January 2026' }}</p>
    </div>
</section>

@include('partials.cms-page-extras')

<section class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 text-slate-700 text-xs sm:text-sm font-normal leading-relaxed">
        
        <div class="space-y-3">
            <h2 class="text-lg font-black text-[#032F4F]">1. Independent Financial Aggregator</h2>
            <p>FINDEAL operates as an independent financial loan aggregator and market referral platform. We do not issue credit directly or hold bank deposits. All loan sanctions and disbursements are executed by licensed RBI-regulated lending partners.</p>
        </div>

        <div class="space-y-3">
            <h2 class="text-lg font-black text-[#032F4F]">2. Interest Rates & Charges Disclosure</h2>
            <p>Interest rates, loan limits, tenure terms, and processing charges displayed on the website are indicative and subject to change based on lender policies, prevailing RBI repo rates, and applicant CIBIL evaluation.</p>
        </div>

        <div class="space-y-3">
            <h2 class="text-lg font-black text-[#032F4F]">3. No Guarantee of Loan Approval</h2>
            <p>Submitting an application or checking eligibility on FINDEAL does not guarantee final loan approval. Final approval remains at the sole discretion of partner banks and financial institutions.</p>
        </div>

    </div>
</section>
@endsection
