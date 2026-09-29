@extends('layouts.portal')

@section('portal_title', 'Recent System Activities - FINDEAL Admin')
@section('page_title', 'Recent Audit & Operations Log')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">System Activity Trail</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Chronological record of recent administrative and system events.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Timestamp</th>
                        <th class="p-4">User</th>
                        <th class="p-4">Action</th>
                        <th class="p-4">Module</th>
                        <th class="p-4">Description</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($activities as $act)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 text-slate-500 font-mono text-[11px]">{{ $act->created_at->format('Y-m-d H:i:s') }}</td>
                        <td class="p-4 font-bold text-[#064A78]">{{ $act->user->name ?? 'System' }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md bg-[#064A78]/10 text-[#064A78] font-bold">{{ $act->action }}</span></td>
                        <td class="p-4 font-semibold">{{ $act->module ?? 'General' }}</td>
                        <td class="p-4 text-slate-700">{{ $act->description }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No recent activity logs recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($activities->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $activities->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
