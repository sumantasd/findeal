@extends('layouts.portal')

@section('portal_title', 'Application Details - FINDEAL')
@section('portal_badge', 'CUSTOMER PORTAL')
@section('page_title', 'Application #' . $application->application_no)

@section('sidebar_menu')
<a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
</a>
<a href="{{ route('customer.apply') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="plus-circle" class="w-4 h-4"></i> Apply for Loan
</a>
<a href="{{ route('customer.documents') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="file-text" class="w-4 h-4"></i> Document Vault
</a>
<a href="{{ route('customer.support') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="help-circle" class="w-4 h-4"></i> Support Tickets
</a>
<a href="{{ route('customer.profile') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="user" class="w-4 h-4"></i> My Profile
</a>
@endsection

@section('portal_content')
<div class="space-y-8">
    <!-- Header Card -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 font-bold text-xs uppercase">{{ $application->category->name }}</span>
            <h2 class="text-3xl font-black text-slate-900 mt-2">#{{ $application->application_no }}</h2>
            <p class="text-slate-500 text-xs mt-1">Submitted on {{ $application->created_at->format('M d, Y') }}</p>
        </div>
        <div>
            <span class="px-4 py-2 rounded-full font-black text-sm uppercase
                {{ $application->status === 'Disbursed' ? 'bg-emerald-100 text-emerald-800' : ($application->status === 'Sanctioned' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                Status: {{ $application->status }}
            </span>
        </div>
    </div>

    <!-- Application Timeline Progress -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
        <h3 class="text-lg font-extrabold text-slate-900 mb-6">Application Progress Timeline</h3>
        
        <div class="relative border-l-2 border-slate-200 ml-4 space-y-6">
            @foreach($application->statusHistory as $history)
                <div class="relative pl-6">
                    <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-emerald-500 border-2 border-white"></div>
                    <div class="font-bold text-slate-900 text-sm">{{ $history->to_status }}</div>
                    <div class="text-xs text-slate-500">{{ $history->created_at->format('M d, Y - h:i A') }}</div>
                    @if($history->remarks)
                        <p class="text-xs text-slate-600 mt-1 bg-slate-50 p-2.5 rounded-xl border border-slate-100">{{ $history->remarks }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Sanction Details if Issued -->
    @if($application->sanction)
        <div class="bg-emerald-900 text-white rounded-3xl p-8 shadow-md">
            <div class="flex items-center justify-between mb-4">
                <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-bold text-xs uppercase">Sanction Approved</span>
                <span class="text-xs text-slate-300">Sanction Letter #{{ $application->sanction->sanction_letter_no }}</span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm pt-4 border-t border-emerald-800">
                <div>
                    <span class="block text-slate-300 text-xs">Sanctioned Amount</span>
                    <span class="text-2xl font-black text-emerald-400">₹{{ number_format($application->sanction->sanctioned_amount) }}</span>
                </div>
                <div>
                    <span class="block text-slate-300 text-xs">Interest Rate</span>
                    <span class="text-2xl font-black text-white">{{ $application->sanction->interest_rate }}% p.a.</span>
                </div>
                <div>
                    <span class="block text-slate-300 text-xs">Tenure</span>
                    <span class="text-2xl font-black text-emerald-400">{{ $application->sanction->tenure_months }} Months</span>
                </div>
                <div>
                    <span class="block text-slate-300 text-xs">Lender</span>
                    <span class="text-xl font-bold text-white">{{ $application->lender->name ?? 'HDFC Bank' }}</span>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
