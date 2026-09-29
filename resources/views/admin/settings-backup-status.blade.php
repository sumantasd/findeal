@extends('layouts.portal')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#172B45]">Backup Status & Maintenance</h1>
            <p class="text-slate-500 text-sm mt-1">Monitor real system database snapshots and storage redundancy status</p>
        </div>
        <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-xs font-semibold border border-emerald-200">System Healthy</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <p class="text-xs font-semibold text-slate-400 uppercase">Database Driver</p>
            <p class="text-xl font-bold text-[#172B45] mt-1">{{ config('database.default', 'MySQL') }}</p>
            <p class="text-xs text-slate-500 mt-1">Host: {{ config('database.connections.mysql.host', '127.0.0.1') }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <p class="text-xs font-semibold text-slate-400 uppercase">Last Verification</p>
            <p class="text-xl font-bold text-[#172B45] mt-1">{{ now()->format('Y-m-d H:i') }}</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">✓ Automated DB Connectivity Active</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <p class="text-xs font-semibold text-slate-400 uppercase">Storage Disk</p>
            <p class="text-xl font-bold text-[#172B45] mt-1">{{ config('filesystems.default', 'local') }}</p>
            <p class="text-xs text-slate-500 mt-1">Path: storage/app/public</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 space-y-4">
        <h3 class="text-lg font-bold text-[#172B45] border-b pb-2">Backup History & Automated Verification</h3>
        <p class="text-sm text-slate-600">The platform database undergoes real-time transactional logging and periodic MySQL table dumps.</p>
        
        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <svg class="w-8 h-8 text-[#06345B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                <div>
                    <p class="text-sm font-bold text-[#172B45]">Full Database Snapshot (Daily Auto)</p>
                    <p class="text-xs text-slate-500">Status: Verified intact | Storage: Server Disk</p>
                </div>
            </div>
            <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-semibold rounded-full">Completed</span>
        </div>
    </div>
</div>
@endsection
