@extends('layouts.portal')

@section('portal_title', 'Developer Control Center - FINDEAL')
@section('page_title', 'Developer Control Center')

@section('portal_content')
<div class="space-y-6">
    <div class="rounded-2xl bg-gradient-to-r from-[#06345B] to-[#064A78] p-6 text-white shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E] text-white">Developer-Only Zone</span>
            <h1 class="text-2xl font-black mt-1.5">Developer Data Management &amp; Recovery</h1>
            <p class="text-xs text-slate-200 mt-1">Explicitly authorized Developer controls for Demo Cleanup, Customer &amp; Partner Trash, Restoration, Backup &amp; Audit Logs.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.backup.index') }}" class="px-4 py-2 rounded-xl bg-white text-[#06345B] text-xs font-extrabold">Backup &amp; Restore</a>
            <a href="{{ route('admin.developer.full-reset') }}" class="px-4 py-2 rounded-xl bg-white/15 border border-white/25 text-white text-xs font-extrabold">Full Website Data Reset</a>
            <a href="{{ route('admin.developer.trash') }}" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-extrabold">Trash / Recycle Bin</a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.developer.demo-cleanup') }}" class="bg-white rounded-2xl border border-slate-200 p-4 hover:border-[#06345B] transition">
            <div class="text-[11px] font-bold uppercase text-slate-400">Verified Demo Records</div>
            <div class="text-2xl font-black text-[#F4511E] mt-1">{{ $preview['counts']['demo_customers'] + $preview['counts']['demo_partners'] }}</div>
            <div class="text-[11px] text-slate-500 mt-1">{{ $preview['counts']['demo_customers'] }} Customers &bull; {{ $preview['counts']['demo_partners'] }} Partners</div>
        </a>
        <a href="{{ route('admin.developer.trash', ['tab' => 'customers']) }}" class="bg-white rounded-2xl border border-slate-200 p-4 hover:border-[#06345B] transition">
            <div class="text-[11px] font-bold uppercase text-slate-400">Deleted Customers (Trash)</div>
            <div class="text-2xl font-black text-[#06345B] mt-1">{{ $trashedCustomers }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Recoverable with original IDs</div>
        </a>
        <a href="{{ route('admin.developer.trash', ['tab' => 'partners']) }}" class="bg-white rounded-2xl border border-slate-200 p-4 hover:border-[#06345B] transition">
            <div class="text-[11px] font-bold uppercase text-slate-400">Deleted Partners (Trash)</div>
            <div class="text-2xl font-black text-[#06345B] mt-1">{{ $trashedPartners }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Partner Code &amp; status preserved</div>
        </a>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="text-[11px] font-bold uppercase text-slate-400">Unclassified Records</div>
            <div class="text-2xl font-black text-slate-700 mt-1">{{ $preview['counts']['unclassified_customers'] + $preview['counts']['unclassified_partners'] }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Protected (never auto-cleaned)</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-sm font-black text-[#172B45]">Recent Developer &amp; Backup Audit Events</h2>
            <a href="{{ route('admin.developer.audit-logs') }}" class="text-xs font-bold text-[#06345B] hover:underline">View All &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="p-3.5">Action</th>
                        <th class="p-3.5">Actor</th>
                        <th class="p-3.5">Description</th>
                        <th class="p-3.5">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentAuditLogs as $log)
                        <tr>
                            <td class="p-3.5 font-mono font-bold text-[#06345B]">{{ $log->action }}</td>
                            <td class="p-3.5">{{ $log->user?->name ?? 'System/Guest' }}</td>
                            <td class="p-3.5 text-slate-600">{{ $log->description }}</td>
                            <td class="p-3.5 font-mono text-[11px] text-slate-400">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-6 text-center text-slate-400">No audit events yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
