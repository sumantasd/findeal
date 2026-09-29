@extends('layouts.portal')

@section('portal_title', 'Super Admin Layer - FINDEAL')
@section('portal_badge', 'SUPER ADMIN LAYER')
@section('page_title', 'Super Admin Configuration & Security Audit')

@section('sidebar_menu')
<a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Overview
</a>
<a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="users" class="w-4 h-4"></i> User Management
</a>
<a href="{{ route('admin.super-config') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-[#064A78] text-[#F4511E] font-bold border border-[#F4511E]/30">
    <i data-lucide="shield" class="w-4 h-4 text-[#F4511E]"></i> Super Admin Config
</a>
@endsection

@section('portal_content')
<div class="space-y-8">
    <div class="gradient-brand text-white p-8 rounded-3xl shadow-lg">
        <span class="px-3 py-1 rounded-full bg-[#F4511E]/20 text-[#F4511E] text-xs font-black uppercase border border-[#F4511E]/30">Root Authority</span>
        <h2 class="text-3xl font-black mt-2">Super Admin Control & Audit Logs</h2>
        <p class="text-slate-200 text-sm mt-1">Full access control over roles, system configurations, commission rules, and system security logs.</p>
    </div>

    <!-- Audit Logs -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
        <h3 class="text-lg font-extrabold text-[#172B45] mb-6">Recent System Activity & Audit Trail</h3>

        <div class="divide-y divide-slate-100 text-sm">
            @forelse($logs as $log)
                <div class="py-3 flex justify-between items-center">
                    <div>
                        <span class="font-bold text-[#172B45]">{{ $log->action }}</span>
                        <span class="block text-xs text-slate-500">{{ $log->user->name ?? 'System' }} &bull; IP: {{ $log->ip_address }}</span>
                    </div>
                    <span class="text-xs text-slate-500 font-mono">{{ $log->created_at ? $log->created_at->format('M d, Y - h:i A') : '' }}</span>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400 text-sm">No activity logs recorded yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
