@extends('layouts.portal')

@section('portal_title', 'Payout History - FINDEAL')
@section('portal_badge', 'DSA PARTNER PORTAL')
@section('page_title', 'Payout History')

@section('sidebar_menu')
<a href="{{ route('partner.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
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
<a href="{{ route('partner.payouts') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="arrow-down-right" class="w-4 h-4"></i> Payout History
</a>
<a href="{{ route('partner.kyc') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="shield-check" class="w-4 h-4"></i> Partner KYC
</a>
@endsection

@section('portal_content')
<div class="space-y-6">
    <div class="bg-slate-900 text-white p-8 rounded-3xl flex justify-between items-center">
        <div>
            <span class="text-xs font-bold text-slate-400 uppercase">Approved Available Balance</span>
            <div class="text-3xl font-black text-emerald-400 mt-1">₹{{ number_format($pendingCommission) }}</div>
        </div>
        <button onclick="alert('Payout request submitted to FINDEAL Accounts Team.');" class="px-6 py-3 rounded-xl gradient-emerald text-white font-bold text-sm">
            Request Payout
        </button>
    </div>

    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
        <h3 class="text-lg font-extrabold text-slate-900 mb-6">Historical Bank Payouts</h3>
        <div class="divide-y divide-slate-100">
            @forelse($payouts as $payout)
                <div class="py-4 flex justify-between items-center text-sm">
                    <div>
                        <span class="font-bold text-slate-900">#{{ $payout->payout_no }} &bull; Ref: {{ $payout->reference_no }}</span>
                        <span class="block text-xs text-slate-400">{{ $payout->created_at->format('M d, Y') }} &bull; {{ $payout->payment_mode }}</span>
                    </div>
                    <span class="font-black text-emerald-600 text-base">₹{{ number_format($payout->net_amount) }}</span>
                </div>
            @empty
                <div class="py-12 text-center text-slate-400 text-sm">No payouts disbursed yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
