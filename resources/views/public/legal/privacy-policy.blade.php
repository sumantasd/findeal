@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Privacy Policy | FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Read FINDEAL privacy policy regarding data protection, personal information security, and customer privacy rights.')
@if(!empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')
<section class="py-12 sm:py-16 bg-[#F4F7FB] border-b border-slate-200/60">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <span class="text-xs font-black text-[#F15A24] uppercase tracking-wider block">FINDEAL LEGAL POLICY</span>
        <h1 class="text-3xl sm:text-4xl font-black text-[#032F4F] tracking-tight">{{ $sections['main_heading'] ?? 'Privacy Policy' }}</h1>
        <p class="text-slate-600 text-xs sm:text-sm font-medium">{{ $sections['subtitle'] ?? 'Last updated: January 2026' }}</p>
    </div>
</section>

@include('partials.cms-page-extras')

<section class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 text-slate-700 text-xs sm:text-sm font-normal leading-relaxed">
        
        <div class="space-y-3">
            <h2 class="text-lg font-black text-[#032F4F]">1. Information We Collect</h2>
            <p>At FINDEAL, we respect your privacy and are committed to protecting your personal information. When you apply for loan products or financial advisory services through our platform, we collect information necessary to process your eligibility assessments.</p>
            <ul class="list-disc pl-5 space-y-1 font-medium">
                <li>Personal Identity Data (Full Name, Date of Birth, PAN, Aadhaar number)</li>
                <li>Contact Information (Mobile Number, Email Address, Residential Address)</li>
                <li>Financial Information (Income details, Employment Status, Bank Statement data)</li>
            </ul>
        </div>

        <div class="space-y-3">
            <h2 class="text-lg font-black text-[#032F4F]">2. How We Use Your Data</h2>
            <p>Your information is strictly used to connect you with partner financial institutions, verify credit eligibility, and provide customer support assistance. We do not sell your personal data to unauthorized third parties.</p>
        </div>

        <div class="space-y-3">
            <h2 class="text-lg font-black text-[#032F4F]">3. Data Security & Encryption</h2>
            <p>FINDEAL employs 256-bit SSL encryption and strict data access controls across all database systems to ensure your sensitive financial information remains secure at all times.</p>
        </div>

        <div class="space-y-3">
            <h2 class="text-lg font-black text-[#032F4F]">4. Contact Us</h2>
            <p>If you have any questions or concerns regarding our privacy practices, please reach out to our grievance team at <a href="mailto:info@findeal.in" class="text-[#064A78] font-bold underline">info@findeal.in</a>.</p>
        </div>

    </div>
</section>
@endsection
