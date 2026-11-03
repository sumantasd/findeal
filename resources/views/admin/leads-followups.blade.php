@extends('layouts.portal')

@section('portal_title', 'Lead Follow-ups - FINDEAL Admin')
@section('page_title', 'Lead Follow-up Scheduler & Log')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex justify-between items-center">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Scheduled Lead Follow-ups</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Track customer follow-up calls, notes, and progress logs.</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Scheduled Date</th>
                        <th class="p-4">Lead Name</th>
                        <th class="p-4">Assigned Staff</th>
                        <th class="p-4">Notes</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($followups as $f)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 text-slate-500 font-mono font-bold">{{ $f->scheduled_at ?? $f->follow_up_date }}</td>
                        <td class="p-4 font-bold text-[#064A78]">{{ $f->lead->full_name ?? 'Lead' }}</td>
                        <td class="p-4 font-semibold text-slate-700">{{ $f->employee->user->name ?? $f->user->name ?? 'Staff' }}</td>
                        <td class="p-4 text-slate-700 max-w-xs truncate">{{ $f->notes ?? $f->remarks }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-blue-50 text-blue-700">{{ $f->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No scheduled follow-ups recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
