@extends('layouts.portal')

@section('portal_title', 'KPIs & Performance Metrics - FINDEAL Admin')
@section('page_title', 'Key Performance Indicators (KPIs)')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <span class="text-xs font-bold text-[#F4511E] uppercase tracking-wider">System Metrics</span>
            <h2 class="text-2xl font-black text-[#172B45]">Real-time Financial & Operational KPIs</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Live aggregated indicators computed directly from production databases.</p>
        </div>
    </div>

    <!-- 4 Key Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <span class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Total Disbursed Volume</span>
            <div class="text-2xl font-black text-[#06345B]">₹{{ number_format($totalDisbursed, 2) }}</div>
            <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md inline-block">Direct Verified Loans</span>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <span class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Gross Commission Earned</span>
            <div class="text-2xl font-black text-[#F4511E]">₹{{ number_format($totalCommission, 2) }}</div>
            <span class="text-[11px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md inline-block">Partner & House Revenue</span>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <span class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Total Loan Applications</span>
            <div class="text-2xl font-black text-[#064A78]">{{ number_format($totalApplications) }}</div>
            <span class="text-[11px] font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-md inline-block">Applications Filed</span>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <span class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Registered DSA Agents</span>
            <div class="text-2xl font-black text-[#172B45]">{{ number_format($totalPartners) }}</div>
            <span class="text-[11px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-md inline-block">{{ $pendingKyc }} Pending KYC</span>
        </div>
    </div>
</div>
@endsection
