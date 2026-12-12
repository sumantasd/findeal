@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Compare Loan Products & Interest Rates | FINDEAL')
@if(!empty($cmsPage?->meta_description))
    @section('meta_description', $cmsPage->meta_description)
@endif
@if(!empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')
<div class="bg-slate-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-black">{{ $sections['main_heading'] ?? 'Loan Comparison Engine' }}</h1>
        <p class="text-slate-300 text-sm mt-2">{{ $sections['subtitle'] ?? 'Compare interest rates, tenure options, processing fees, and eligibility across 25+ partner banks and NBFCs.' }}</p>
    </div>
</div>

@include('partials.cms-page-extras')

<div class="py-12 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Category Filter Tabs (Swipeable on mobile, wrapping on desktop) -->
        <div class="flex overflow-x-auto no-scrollbar gap-2 pb-2 sm:pb-0 -mx-4 px-4 sm:mx-0 sm:flex-wrap">
            <a href="{{ route('public.compare') }}" class="shrink-0 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ !$categoryId ? 'bg-emerald-600 text-white shadow-md' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100' }}">
                All Products
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('public.compare') }}?category={{ $cat->id }}" class="shrink-0 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ $categoryId == $cat->id ? 'bg-emerald-600 text-white shadow-md' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <!-- Comparison Table (Desktop & Tablet) + App-Like Cards (Mobile) -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
            <!-- Desktop/Tablet View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white text-xs uppercase tracking-wider font-bold">
                            <th class="p-5">Lender & Scheme</th>
                            <th class="p-5">Category</th>
                            <th class="p-5">Interest Rate</th>
                            <th class="p-5">Min Income</th>
                            <th class="p-5">Min CIBIL</th>
                            <th class="p-5">Processing Fee</th>
                            <th class="p-5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($schemes as $scheme)
                            <tr class="hover:bg-emerald-50/40 transition">
                                <td class="p-5">
                                    <div class="font-extrabold text-slate-900 text-base">{{ $scheme->lender->name }}</div>
                                    <div class="text-xs text-slate-500 font-medium">{{ $scheme->scheme_name }}</div>
                                </td>
                                <td class="p-5">
                                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">{{ $scheme->product->category->name }}</span>
                                </td>
                                <td class="p-5">
                                    <div class="font-black text-emerald-600 text-lg">{{ $scheme->interest_rate }}% <span class="text-xs text-slate-400 font-normal">p.a.</span></div>
                                </td>
                                <td class="p-5 font-semibold text-slate-800">
                                    ₹{{ number_format($scheme->min_income) }}/mo
                                </td>
                                <td class="p-5 font-bold text-slate-800">
                                    {{ $scheme->min_cibil_score }}+
                                </td>
                                <td class="p-5 text-slate-600">
                                    {{ $scheme->processing_fee_text }}
                                </td>
                                <td class="p-5 text-right">
                                    <a href="{{ route('register') }}" class="min-h-[44px] px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition inline-flex items-center justify-center">
                                        Apply Now
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-12 text-center text-slate-500 font-medium">
                                    No loan schemes available for the selected category.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Native App-Like Mobile Comparison Cards (< 768px) -->
            <div class="md:hidden divide-y divide-slate-100">
                @forelse($schemes as $scheme)
                    <div class="p-4 space-y-3 hover:bg-slate-50/80 transition">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="font-extrabold text-slate-900 text-sm sm:text-base leading-tight">{{ $scheme->lender->name }}</h3>
                                <p class="text-xs text-slate-500 font-medium">{{ $scheme->scheme_name }}</p>
                            </div>
                            <span class="shrink-0 px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[10px] font-bold">
                                {{ $scheme->product->category->name }}
                            </span>
                        </div>

                        <!-- 4-Metric Grid -->
                        <div class="grid grid-cols-2 gap-2 bg-slate-50 p-2.5 rounded-2xl border border-slate-100 text-xs">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Interest Rate</span>
                                <span class="font-black text-emerald-600 text-sm">{{ $scheme->interest_rate }}% <span class="text-[10px] font-normal text-slate-400">p.a.</span></span>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Min Income</span>
                                <span class="font-bold text-slate-800">₹{{ number_format($scheme->min_income) }}/mo</span>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Min CIBIL</span>
                                <span class="font-bold text-slate-800">{{ $scheme->min_cibil_score }}+</span>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Processing Fee</span>
                                <span class="font-bold text-slate-700 truncate block">{{ $scheme->processing_fee_text }}</span>
                            </div>
                        </div>

                        <a href="{{ route('register') }}" class="w-full min-h-[44px] py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-98 text-white font-bold text-xs shadow-xs transition flex items-center justify-center gap-1.5">
                            Apply for this Scheme &rarr;
                        </a>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-500 text-xs font-medium">
                        No loan schemes available for the selected category.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
