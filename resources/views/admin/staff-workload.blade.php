@extends('layouts.portal')

@section('portal_title', 'Staff Workload Tracker - FINDEAL Admin')
@section('page_title', 'Staff Workload Distribution')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Active Workload Metrics</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Real-time count of active assigned leads and open loan applications per staff officer.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Staff Member</th>
                        <th class="p-4">Department</th>
                        <th class="p-4">Assigned Leads</th>
                        <th class="p-4">Active Applications</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($staff as $emp)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-bold text-[#064A78]">{{ $emp->user->name ?? 'Staff Officer' }}</td>
                        <td class="p-4 font-semibold text-slate-700">{{ $emp->department }}</td>
                        <td class="p-4 font-mono font-bold text-[#F4511E]">{{ $emp->leads_count }} Leads</td>
                        <td class="p-4 font-mono font-bold text-[#06345B]">{{ $emp->applications_count }} Apps</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-6 text-center text-slate-400 font-semibold">No staff officers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
