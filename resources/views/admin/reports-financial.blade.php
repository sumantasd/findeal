@extends('layouts.portal')

@section('portal_title', 'Financial Analytics - FINDEAL Admin')
@section('page_title', 'Financial Revenue & Payout Ledger')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Financial Ledger Breakdown</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Calculated from verified bank commission records.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <span class="text-xs font-bold text-slate-500 uppercase">Gross Bank Commission</span>
            <div class="text-2xl font-black text-[#06345B]">₹{{ number_format($totalCommission, 2) }}</div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <span class="text-xs font-bold text-slate-500 uppercase">Agent Share Paid</span>
            <div class="text-2xl font-black text-[#F4511E]">₹{{ number_format($partnerPayouts, 2) }}</div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <span class="text-xs font-bold text-slate-500 uppercase">FINDEAL Retained Margin</span>
            <div class="text-2xl font-black text-emerald-600">₹{{ number_format($netEarnings, 2) }}</div>
        </div>
    </div>
</div>
@endsection
