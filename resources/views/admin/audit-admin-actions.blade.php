@extends('layouts.portal')

@section('portal_title', 'Admin Action Audit Trail - FINDEAL Admin')
@section('page_title', 'Administrative Operations Audit Log')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Administrative Action Log</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Immutable audit record of actions taken by administrators and super admins.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Timestamp</th>
                        <th class="p-4">Admin User</th>
                        <th class="p-4">Action</th>
                        <th class="p-4">Target Module</th>
                        <th class="p-4">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 text-slate-500 font-mono text-[11px]">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td class="p-4 font-bold text-[#064A78]">{{ $log->user->name ?? 'Admin' }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md bg-[#064A78]/10 text-[#064A78] font-bold">{{ $log->action }}</span></td>
                        <td class="p-4 font-semibold text-slate-700">{{ $log->module ?? 'Admin' }}</td>
                        <td class="p-4 text-slate-600 truncate max-w-xs">{{ $log->description }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No admin actions logged.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
