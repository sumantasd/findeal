@extends('layouts.portal')

@section('portal_title', 'Employee Workspace - FINDEAL')
@section('portal_badge', 'EMPLOYEE PORTAL')
@section('page_title', 'Loan Operations Workspace')

@section('sidebar_menu')
<a href="{{ route('employee.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Operations Dashboard
</a>
<a href="{{ route('employee.leads') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="users" class="w-4 h-4"></i> Assigned Leads Queue
</a>
<a href="{{ route('employee.applications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="file-text" class="w-4 h-4"></i> Loan Applications Queue
</a>
@endsection

@section('portal_content')
<div class="space-y-8">
    <div class="gradient-brand text-white p-8 rounded-3xl shadow-lg flex justify-between items-center">
        <div>
            <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-xs font-bold uppercase">{{ $employee->designation ?? 'Senior Loan Officer' }}</span>
            <h2 class="text-3xl font-black mt-2">Welcome, {{ Auth::user()->name }}</h2>
            <p class="text-slate-300 text-sm mt-1">Employee ID: <strong class="text-white font-bold">{{ $employee->employee_code ?? 'EMP-1001' }}</strong></p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
            <span class="text-xs text-slate-400 font-bold uppercase">Assigned Leads</span>
            <div class="text-3xl font-black text-slate-900 mt-2">{{ $assignedLeadsCount }}</div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
            <span class="text-xs text-slate-400 font-bold uppercase">Active Applications</span>
            <div class="text-3xl font-black text-slate-900 mt-2">{{ $assignedAppsCount }}</div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
            <span class="text-xs text-slate-400 font-bold uppercase">Pending Follow-ups</span>
            <div class="text-3xl font-black text-amber-600 mt-2">{{ $pendingFollowUpsCount }}</div>
        </div>
    </div>

    <!-- Active Applications Table -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
        <h3 class="text-lg font-extrabold text-slate-900 mb-4">Underwriting Queue</h3>
        <div class="divide-y divide-slate-100">
            @forelse($recentApps as $app)
                <div class="py-3 flex justify-between items-center text-sm">
                    <div>
                        <span class="font-bold text-slate-900">#{{ $app->application_no }} &bull; {{ $app->customer->user->name ?? 'Customer' }}</span>
                        <span class="block text-xs text-slate-400">Amount: ₹{{ number_format($app->requested_amount) }} &bull; Lender: {{ $app->lender->name ?? 'Unassigned' }}</span>
                    </div>
                    <a href="{{ route('employee.applications.show', $app->id) }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-emerald-600 text-white text-xs font-bold transition">
                        Process & Update Stage
                    </a>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400 text-sm">Queue empty.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
