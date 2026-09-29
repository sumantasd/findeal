@extends('layouts.portal')

@section('portal_title', 'Status Transition Audit Log - FINDEAL Admin')
@section('page_title', 'Application & Lead Status Transition Audit')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Workflow Transition Audit Log</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Audit log of all loan application state changes, responsible user, and remarks.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Timestamp</th>
                        <th class="p-4">Application ID</th>
                        <th class="p-4">Transition</th>
                        <th class="p-4">Actor</th>
                        <th class="p-4">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($changes as $chg)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 text-slate-500 font-mono text-[11px]">{{ $chg->created_at->format('Y-m-d H:i:s') }}</td>
                        <td class="p-4 font-mono font-bold text-[#064A78]">APP-{{ $chg->application_id }}</td>
                        <td class="p-4 font-bold"><span class="text-slate-400">{{ $chg->old_status }}</span> &rarr; <span class="text-[#F4511E]">{{ $chg->new_status }}</span></td>
                        <td class="p-4 font-semibold text-slate-700">{{ $chg->user->name ?? 'System' }}</td>
                        <td class="p-4 text-slate-600 truncate max-w-xs">{{ $chg->remarks }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No status change events recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($changes->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $changes->links() }}</div>
        @endif
    </div>
</div>
@endsection
