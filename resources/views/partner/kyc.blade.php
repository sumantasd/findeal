@extends('layouts.portal')

@section('portal_title', 'Partner KYC - FINDEAL')
@section('portal_badge', 'DSA PARTNER PORTAL')
@section('page_title', 'DSA Partner Verification & KYC')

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
<a href="{{ route('partner.payouts') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="arrow-down-right" class="w-4 h-4"></i> Payout History
</a>
<a href="{{ route('partner.kyc') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="shield-check" class="w-4 h-4"></i> Partner KYC
</a>
@endsection

@section('portal_content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div>
            <h3 class="text-xl font-extrabold text-slate-900">Partner Document Verification</h3>
            <p class="text-xs text-slate-500 mt-0.5">Upload business KYC for payout eligibility</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase
            {{ ($kyc->verification_status ?? 'pending') === 'verified' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
            Status: {{ $kyc->verification_status ?? 'Pending Upload' }}
        </span>
    </div>

    <form action="{{ route('partner.kyc.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Firm PAN Card Copy</label>
            <input type="file" name="pan_file" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Cancelled Cheque / Bank Passbook</label>
            <input type="file" name="cancelled_cheque" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Aadhaar Front Copy</label>
            <input type="file" name="aadhaar_front" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100">
        </div>

        <button type="submit" class="w-full py-3.5 rounded-xl gradient-emerald text-white font-extrabold text-sm shadow-md">
            Submit Documents for KYC Verification
        </button>
    </form>
</div>
@endsection
