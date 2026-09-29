@extends('layouts.portal')

@section('portal_title', 'Product Mapping - FINDEAL Admin')
@section('page_title', 'Lender & Loan Product Mapping Matrix')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Product-to-Lender Mapping</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Matrix showing supported loan products mapped against active banking partners.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $prod)
            <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                    <span class="font-extrabold text-[#06345B] text-sm">{{ $prod->name }}</span>
                    <span class="text-[10px] font-black uppercase bg-[#F4511E]/10 text-[#F4511E] px-2 py-0.5 rounded-md">{{ $prod->category->name ?? 'Loan' }}</span>
                </div>
                <div class="text-xs space-y-1.5">
                    <span class="block text-slate-500 font-semibold">Active Lenders Mapped:</span>
                    <div class="flex flex-wrap gap-1.5 pt-1">
                        @foreach($lenders->take(4) as $len)
                        <span class="px-2 py-1 bg-white border border-slate-200 rounded-md font-bold text-[#064A78] text-[11px]">{{ $len->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
