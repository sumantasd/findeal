@extends('layouts.portal')

@section('portal_title', 'DSA Partner Dashboard - FINDEAL')
@section('portal_badge', 'DSA PARTNER PORTAL')
@section('page_title', 'Partner Dashboard')

@section('sidebar_menu')
<a href="{{ route('partner.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
</a>
<a href="{{ route('partner.leads') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="user-plus" class="w-4 h-4"></i> Lead Management
</a>
<a href="{{ route('partner.applications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="file-check" class="w-4 h-4"></i> Applications
</a>
<a href="{{ route('partner.commissions') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="wallet" class="w-4 h-4"></i> Commission Ledger
</a>
<a href="{{ route('partner.payouts') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="arrow-down-right" class="w-4 h-4"></i> Payout History
</a>
<a href="{{ route('partner.kyc') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="shield-check" class="w-4 h-4"></i> Partner KYC
</a>
@endsection

@section('portal_content')
<div class="space-y-8">
    <!-- Header Summary Card -->
    <div class="gradient-brand text-white p-8 rounded-3xl shadow-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold uppercase">{{ $partner->tier }} Tier DSA Partner</span>
            <h2 class="text-3xl font-black mt-2">{{ $partner->company_name ?? Auth::user()->name }}</h2>
            <p class="text-slate-300 text-sm mt-1">DSA Code: <strong class="text-white font-bold">{{ $partner->partner_code }}</strong></p>
        </div>
        <a href="{{ route('partner.leads') }}" class="px-6 py-3.5 rounded-xl gradient-emerald text-white font-extrabold text-sm shadow-md whitespace-nowrap">
            + Submit New Customer Lead
        </a>
    </div>

    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
            <span class="text-xs text-slate-400 font-bold uppercase">Total Leads</span>
            <div class="text-3xl font-black text-slate-900 mt-2">{{ $totalLeads }}</div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
            <span class="text-xs text-slate-400 font-bold uppercase">Applications</span>
            <div class="text-3xl font-black text-slate-900 mt-2">{{ $totalApps }}</div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
            <span class="text-xs text-slate-400 font-bold uppercase">Disbursed Loans</span>
            <div class="text-3xl font-black text-emerald-600 mt-2">{{ $disbursedApps }}</div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
            <span class="text-xs text-slate-400 font-bold uppercase">Earned Commission</span>
            <div class="text-3xl font-black text-emerald-600 mt-2">₹{{ number_format($totalCommission) }}</div>
        </div>
    </div>

    <!-- Recent Submissions -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
        <h3 class="text-lg font-extrabold text-slate-900 mb-4">Recent Leads & Applications</h3>
        <div class="divide-y divide-slate-100">
            @forelse($recentLeads as $lead)
                <div class="py-3 flex justify-between items-center text-sm">
                    <div>
                        <span class="font-bold text-slate-900">#{{ $lead->lead_code }} &bull; {{ $lead->full_name }}</span>
                        <span class="block text-xs text-slate-400">Phone: {{ $lead->phone }} &bull; Requested: ₹{{ number_format($lead->requested_amount) }}</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">{{ $lead->status }}</span>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400 text-sm">No leads submitted yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
