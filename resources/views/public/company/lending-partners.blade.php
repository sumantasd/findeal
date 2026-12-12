@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Lending Network & Partner Banks | FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Explore FINDEAL lending network featuring top Indian Banks and NBFCs including HDFC, SBI, ICICI, Axis Bank, and Bajaj Finserv.')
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
            <span class="text-[#F4511E] font-bold">Lending Partners</span>
        </div>

        <div class="max-w-3xl space-y-4">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">INSTITUTIONAL NETWORK</span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#06345B] leading-[1.15] tracking-tight">
                @if(!empty($sections['main_heading']))
                    {{ $sections['main_heading'] }}
                @else
                    Our Lending <span class="text-[#F4511E]">Network</span>
                @endif
            </h1>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal">
                {{ $sections['subtitle'] ?? 'Discover the institutional banks and registered NBFCs whose loan rates, schemes, and eligibility criteria are summarized on FINDEAL.' }}
            </p>
        </div>
    </div>
</div>

@include('partials.cms-page-extras')

<!-- 2. UNDERSTANDING LENDING PARTNERS -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="p-6 sm:p-8 bg-[#F4F8FC] rounded-3xl border border-slate-200 space-y-3">
            <h3 class="text-lg font-black text-[#06345B]">Understanding Lender Governance & Sanctions</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                All credit evaluations, interest rate assignments, processing fees, and final loan disbursals are governed independently by respective lending institutions in accordance with RBI guidelines and internal underwriting policies. FINDEAL provides transparent information and calculation tools to help borrowers evaluate options before applying.
            </p>
        </div>

        <!-- Directory of Confirmed Lenders from DB -->
        <div class="space-y-4">
            <h3 class="text-xl font-black text-[#06345B]">Partner Institutions & Schemes</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($lenders as $lender)
                    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3 hover:shadow-md transition">
                        <div class="flex justify-between items-center">
                            <span class="px-3 py-1 rounded-full bg-blue-50 text-[#064A78] font-black text-[10px] uppercase">
                                {{ $lender->type ?? 'Bank' }}
                            </span>
                            <span class="text-xs font-extrabold text-amber-600 flex items-center gap-1">
                                <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i>
                                {{ $lender->rating ?? '4.8' }}
                            </span>
                        </div>

                        <h4 class="font-black text-[#06345B] text-base">{{ $lender->name }}</h4>
                        <p class="text-xs text-slate-500 line-clamp-2">{{ $lender->description }}</p>

                        <div class="pt-3 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs font-bold">
                            <div>
                                <span class="text-[10px] text-slate-400 block uppercase">Min Rate</span>
                                <span class="text-[#F4511E]">{{ $lender->min_interest_rate }}% p.a.</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 block uppercase">Max Rate</span>
                                <span class="text-[#064A78]">{{ $lender->max_interest_rate }}% p.a.</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-8 text-slate-500">No lenders configured yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
