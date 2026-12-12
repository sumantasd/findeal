@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Media & Press - Company Information & News | FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Official press releases, media resources, and contact details for journalists and publishers covering FINDEAL.')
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
            <span class="text-[#F4511E] font-bold">Media & Press</span>
        </div>

        <div class="max-w-3xl space-y-4">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">PRESS & MEDIA ROOM</span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#06345B] leading-[1.15] tracking-tight">
                @if(!empty($sections['main_heading']))
                    {{ $sections['main_heading'] }}
                @else
                    FINDEAL in the <span class="text-[#F4511E]">Media</span>
                @endif
            </h1>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal">
                {{ $sections['subtitle'] ?? 'Company information, official statements, and media contact resources for journalists, publications, and industry analysts.' }}
            </p>
        </div>
    </div>
</div>

@include('partials.cms-page-extras')

<!-- 2. ABOUT FINDEAL OVERVIEW & MEDIA ENQUIRY -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-6 space-y-5">
                <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">COMPANY OVERVIEW</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#06345B]">About FINDEAL</h2>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    FINDEAL is an independent digital financial marketplace and credit information platform in India. We simplify loan selection and comparison by offering interactive calculators, CIBIL masterclasses, and document checklists.
                </p>
                <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200 space-y-2">
                    <h4 class="font-extrabold text-[#06345B] text-xs">Media Contact Email</h4>
                    <p class="text-xs text-slate-600">For press inquiries, brand assets, or official quotes: <a href="mailto:info@findeal.in" class="font-bold text-[#064A78] hover:text-[#F15A24] transition">info@findeal.in</a></p>
                </div>
            </div>

            <div class="lg:col-span-6 bg-[#F4F8FC] p-6 sm:p-8 rounded-3xl border border-slate-200 space-y-4">
                <h3 class="font-black text-[#06345B] text-lg">Submit Media Inquiry</h3>
                <form action="{{ route('public.submit-lead') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="lead_type" value="media-press-enquiry">

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Your Name *</label>
                        <input type="text" name="full_name" required placeholder="Enter name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Publication / Organization *</label>
                        <input type="text" name="company_name" required placeholder="e.g. Economic Times, Financial Express" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 mb-1">Work Email *</label>
                            <input type="email" name="email" required placeholder="name@publication.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 mb-1">Mobile Number</label>
                            <input type="tel" name="phone" placeholder="Mobile number" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#064A78]/20 focus:border-[#064A78]">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-[#064A78] hover:bg-[#06345B] text-white font-extrabold text-xs shadow-md transition">
                        Submit Media Request
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
