@extends('layouts.portal')

@section('portal_title', 'Staff Productivity Reports - FINDEAL Admin')
@section('page_title', 'Staff Productivity & Operational Reports')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Staff Activity & Output Summary</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Application processing counts grouped by assigned operations officer.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px]">
                    <tr>
                        <th class="p-3">Staff Officer</th>
                        <th class="p-3">Department</th>
                        <th class="p-3">Total Processed Applications</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($staffStats as $emp)
                    <tr>
                        <td class="p-3 font-bold text-[#064A78]">{{ $emp->user->name ?? 'Staff' }}</td>
                        <td class="p-3 font-semibold text-slate-700">{{ $emp->department }}</td>
                        <td class="p-3 font-mono font-black text-[#F4511E]">{{ $emp->applications_count }} Cases</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="p-4 text-center text-slate-400 font-semibold">No staff activity data logged.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
