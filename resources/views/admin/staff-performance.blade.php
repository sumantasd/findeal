@extends('layouts.portal')

@section('portal_title', 'Staff Performance Metrics - FINDEAL Admin')
@section('page_title', 'Staff Disbursal & Conversion Performance')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Staff Conversion Performance</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Calculated from verified database records of disbursed loan applications.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Staff Member</th>
                        <th class="p-4">Department</th>
                        <th class="p-4">Disbursed Cases</th>
                        <th class="p-4">Performance Rating</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($staff as $emp)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-bold text-[#064A78]">{{ $emp->user->name ?? 'Officer' }}</td>
                        <td class="p-4 text-slate-700 font-semibold">{{ $emp->department }}</td>
                        <td class="p-4 font-mono font-black text-emerald-600">{{ $emp->applications_count }} Completed</td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-emerald-50 text-emerald-700">Top Performer</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-6 text-center text-slate-400 font-semibold">No performance data computed yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
