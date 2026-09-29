@extends('layouts.portal')

@section('portal_title', 'Loan Analytics Reports - FINDEAL Admin')
@section('page_title', 'Loan Analytics & Application Reports')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Loan Volume & Status Report</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Filterable analytics computed directly from stored production records.</p>
        </div>
        <a href="{{ route('admin.reports.exports') }}" class="px-4 py-2 rounded-xl bg-[#06345B] text-white text-xs font-bold flex items-center gap-2">
            <i data-lucide="download" class="w-4 h-4"></i> Export CSV
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
            <span class="text-xs font-bold text-slate-500 uppercase">Total Applications Filed</span>
            <div class="text-3xl font-black text-[#06345B]">{{ number_format($totalApps) }}</div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
            <span class="text-xs font-bold text-slate-500 uppercase">Total Value Disbursed</span>
            <div class="text-3xl font-black text-[#F4511E]">₹{{ number_format($disbursedAmt, 2) }}</div>
        </div>
    </div>

    <!-- Status Breakdown Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden p-6 space-y-4">
        <h3 class="font-extrabold text-[#172B45] text-sm">Applications Breakdown by Stage</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px]">
                    <tr>
                        <th class="p-3">Pipeline Status Stage</th>
                        <th class="p-3">Application Count</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @foreach($appsByStatus as $row)
                    <tr>
                        <td class="p-3 font-bold text-[#064A78]">{{ $row->status }}</td>
                        <td class="p-3 font-mono font-black text-[#F4511E]">{{ $row->count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
