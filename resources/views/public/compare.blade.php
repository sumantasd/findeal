@extends('layouts.app')

@section('title', 'Compare Loan Products & Interest Rates | FINDEAL')

@section('content')
<div class="bg-slate-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-black">Loan Comparison Engine</h1>
        <p class="text-slate-300 text-sm mt-2">Compare interest rates, tenure options, processing fees, and eligibility across 25+ partner banks and NBFCs.</p>
    </div>
</div>

<div class="py-12 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Category Filter Tabs -->
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('public.compare') }}" class="px-5 py-2.5 rounded-xl text-sm font-bold transition {{ !$categoryId ? 'bg-emerald-600 text-white shadow-md' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100' }}">
                All Products
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('public.compare') }}?category={{ $cat->id }}" class="px-5 py-2.5 rounded-xl text-sm font-bold transition {{ $categoryId == $cat->id ? 'bg-emerald-600 text-white shadow-md' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <!-- Comparison Table -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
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
                                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition inline-block">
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
        </div>
    </div>
</div>
@endsection
