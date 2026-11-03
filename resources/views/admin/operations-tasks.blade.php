@extends('layouts.portal')

@section('portal_title', 'Operations Task Queue - FINDEAL Admin')
@section('page_title', 'Operations Task Queue & Action Items')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Central Task Queue</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Pending verification, follow-up, and review tasks assigned to staff.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Due Date</th>
                        <th class="p-4">Lead / Customer</th>
                        <th class="p-4">Assigned Officer</th>
                        <th class="p-4">Task Details</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($tasks as $t)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 text-slate-500 font-mono font-bold">{{ $t->scheduled_at ?? $t->follow_up_date }}</td>
                        <td class="p-4 font-bold text-[#064A78]">{{ $t->lead->full_name ?? 'Lead' }}</td>
                        <td class="p-4 font-semibold text-slate-700">{{ $t->employee->user->name ?? $t->user->name ?? 'Staff' }}</td>
                        <td class="p-4 text-slate-700 max-w-xs truncate">{{ $t->notes ?? $t->remarks }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-amber-50 text-amber-700">{{ $t->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No operational tasks in queue.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
