@extends('layouts.portal')

@section('portal_title', 'Developer & Backup Audit Logs - FINDEAL')
@section('page_title', 'Developer & Backup Audit Logs')

@section('portal_content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="p-4 border-b border-slate-200">
        <h2 class="text-sm font-black text-[#172B45]">Immutable Backup, Restore, Trash &amp; Developer Audit Trail</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#F4F7FB] text-slate-600 font-bold uppercase text-[10px]">
                <tr>
                    <th class="p-3.5">Action</th>
                    <th class="p-3.5">Actor</th>
                    <th class="p-3.5">Description</th>
                    <th class="p-3.5">IP</th>
                    <th class="p-3.5">Timestamp</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <tr>
                        <td class="p-3.5 font-mono font-bold text-[#06345B]">{{ $log->action }}</td>
                        <td class="p-3.5">{{ $log->user?->name ?? 'System/Guest' }}</td>
                        <td class="p-3.5 text-slate-600">{{ $log->description }}</td>
                        <td class="p-3.5 font-mono text-[11px] text-slate-400">{{ $log->ip_address }}</td>
                        <td class="p-3.5 font-mono text-[11px] text-slate-400">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-8 text-center text-slate-400">No audit records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100">{{ $logs->links() }}</div>
</div>
@endsection
