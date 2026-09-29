@extends('layouts.portal')

@section('portal_title', 'Status Transition Timeline - FINDEAL Admin')
@section('page_title', 'Application Status History & Audit Log')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Loan Application Timeline</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Chronological record of status changes, actor references, and remarks.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Timestamp</th>
                        <th class="p-4">App Ref</th>
                        <th class="p-4">Applicant Name</th>
                        <th class="p-4">Status Transition</th>
                        <th class="p-4">Updated By</th>
                        <th class="p-4">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($timelines as $t)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 text-slate-500 font-mono text-[11px]">{{ $t->created_at->format('Y-m-d H:i:s') }}</td>
                        <td class="p-4 font-mono font-bold text-[#064A78]">APP-{{ $t->application_id }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $t->application->customer->user->name ?? 'Customer' }}</td>
                        <td class="p-4 font-bold">
                            <span class="text-slate-400">{{ $t->old_status }}</span> &rarr; <span class="text-[#F4511E]">{{ $t->new_status }}</span>
                        </td>
                        <td class="p-4 font-semibold text-slate-700">{{ $t->user->name ?? 'System' }}</td>
                        <td class="p-4 text-slate-600 truncate max-w-xs">{{ $t->remarks }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-slate-400 font-semibold">No status transitions logged yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
