@extends('layouts.portal')

@section('portal_title', 'Customer Dashboard - FINDEAL')
@section('portal_badge', 'CUSTOMER PORTAL')
@section('page_title', 'Customer Overview')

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
    <!-- Welcome Header Card -->
    <div class="gradient-brand text-white p-8 rounded-3xl shadow-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold uppercase">Welcome Back</span>
            <h2 class="text-3xl font-black mt-2">Hello, {{ Auth::user()->name }}!</h2>
            <p class="text-slate-300 text-sm mt-1">Track your loan applications, upload KYC documents, and manage offers.</p>
        </div>
        <a href="{{ route('customer.apply') }}" class="px-6 py-3.5 rounded-xl gradient-emerald text-white font-extrabold text-sm shadow-md whitespace-nowrap">
            + Apply New Loan
        </a>
    </div>

    <!-- Active Loan Applications List -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-extrabold text-slate-900">Your Loan Applications</h3>
            <span class="text-xs text-slate-500 font-medium">{{ $applications->count() }} Total Applications</span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($applications as $app)
                <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="font-black text-slate-900 text-base">#{{ $app->application_no }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase
                                {{ $app->status === 'Disbursed' ? 'bg-emerald-100 text-emerald-800' : ($app->status === 'Sanctioned' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                {{ $app->status }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $app->category->name ?? 'Loan' }} &bull; Amount: <strong class="text-slate-800 font-bold">₹{{ number_format($app->requested_amount) }}</strong> &bull; Lender: {{ $app->lender->name ?? 'Under Allocation' }}
                        </p>
                    </div>

                    <a href="{{ route('customer.applications.show', $app->id) }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-emerald-600 text-white text-xs font-bold transition text-center">
                        View Timeline & Details
                    </a>
                </div>
            @empty
                <div class="py-12 text-center text-slate-500 text-sm">
                    No active loan applications found. <a href="{{ route('customer.apply') }}" class="text-emerald-600 font-bold hover:underline">Apply for a loan now</a>.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
