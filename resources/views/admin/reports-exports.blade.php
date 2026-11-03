@extends('layouts.portal')

@section('portal_title', 'Data Exports - FINDEAL Admin')
@section('page_title', 'Data Export Center (CSV / Excel)')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">System Data Exports</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Stream and download live structured datasets into CSV format with full authorization checks.</p>
        </div>
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
            <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i> Encrypted CSV Stream
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Applications Export -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition">
            <div class="space-y-3">
                <div class="w-10 h-10 rounded-2xl bg-[#06345B]/10 flex items-center justify-center text-[#06345B]">
                    <i data-lucide="file-spreadsheet" class="w-5 h-5 text-[#F4511E]"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-sm">Applications Export</h3>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Download complete loan application records, customer profiles, lender terms, and lifecycle statuses.</p>
            </div>
            <div class="pt-6">
                <a href="{{ route('admin.reports.exports.applications') }}" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                    <i data-lucide="download" class="w-4 h-4"></i> Download CSV
                </a>
            </div>
        </div>

        <!-- Agent Ledger Export -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition">
            <div class="space-y-3">
                <div class="w-10 h-10 rounded-2xl bg-[#06345B]/10 flex items-center justify-center text-[#06345B]">
                    <i data-lucide="users" class="w-5 h-5 text-[#064A78]"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-sm">DSA & Partners Export</h3>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Export agent directory, verification statuses, total commission earnings, and contact details.</p>
            </div>
            <div class="pt-6">
                <a href="{{ route('admin.reports.exports.agents') }}" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                    <i data-lucide="download" class="w-4 h-4"></i> Download CSV
                </a>
            </div>
        </div>

        <!-- Financials & Payouts Export -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition">
            <div class="space-y-3">
                <div class="w-10 h-10 rounded-2xl bg-[#06345B]/10 flex items-center justify-center text-[#06345B]">
                    <i data-lucide="wallet" class="w-5 h-5 text-emerald-600"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-sm">Financial Payouts</h3>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Export payout vouchers, transaction UTR references, net disbursements, and partner bank records.</p>
            </div>
            <div class="pt-6">
                <a href="{{ route('admin.reports.exports.financials') }}" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                    <i data-lucide="download" class="w-4 h-4"></i> Download CSV
                </a>
            </div>
        </div>

        <!-- Audit Logs Export -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition">
            <div class="space-y-3">
                <div class="w-10 h-10 rounded-2xl bg-[#06345B]/10 flex items-center justify-center text-[#06345B]">
                    <i data-lucide="shield-alert" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-sm">Security Audit Logs</h3>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Export security event timestamps, admin actions, IP addresses, and state transition trails.</p>
            </div>
            <div class="pt-6">
                <a href="{{ route('admin.reports.exports.audit-logs') }}" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                    <i data-lucide="download" class="w-4 h-4"></i> Download CSV
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
