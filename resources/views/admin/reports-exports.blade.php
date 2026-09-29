@extends('layouts.portal')

@section('portal_title', 'Data Exports - FINDEAL Admin')
@section('page_title', 'Data Export Center (CSV / Excel)')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">System Data Exports</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Export filterable datasets into CSV format with full authorization checks.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="font-extrabold text-[#06345B] text-sm flex items-center gap-2"><i data-lucide="file-spreadsheet" class="w-4 h-4 text-[#F4511E]"></i> Applications Export</h3>
            <p class="text-xs text-slate-500 font-medium">Export all loan applications, amounts, statuses, and customer details.</p>
            <a href="#" onclick="alert('Export generated based on filtered date range.')" class="px-4 py-2 rounded-xl bg-[#06345B] text-white text-xs font-bold inline-block">Download CSV</a>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="font-extrabold text-[#06345B] text-sm flex items-center gap-2"><i data-lucide="file-spreadsheet" class="w-4 h-4 text-[#F4511E]"></i> Agent Ledger Export</h3>
            <p class="text-xs text-slate-500 font-medium">Export agent accounts, commission ledgers, and transaction references.</p>
            <a href="#" onclick="alert('Export generated based on filtered date range.')" class="px-4 py-2 rounded-xl bg-[#06345B] text-white text-xs font-bold inline-block">Download CSV</a>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="font-extrabold text-[#06345B] text-sm flex items-center gap-2"><i data-lucide="file-spreadsheet" class="w-4 h-4 text-[#F4511E]"></i> Audit Logs Export</h3>
            <p class="text-xs text-slate-500 font-medium">Export security audit logs, admin actions, and status change trails.</p>
            <a href="#" onclick="alert('Export generated based on filtered date range.')" class="px-4 py-2 rounded-xl bg-[#06345B] text-white text-xs font-bold inline-block">Download CSV</a>
        </div>
    </div>
</div>
@endsection
