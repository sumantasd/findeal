@extends('layouts.portal')

@section('portal_title', 'All Leads - Admin Panel')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'Global Lead Management')

@section('sidebar_menu')
<a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Overview
</a>
<a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="users" class="w-4 h-4"></i> User Management
</a>
<a href="{{ route('admin.leads') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-[#064A78] text-white font-bold">
    <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i> All Leads
</a>
<a href="{{ route('admin.applications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="file-text" class="w-4 h-4"></i> Applications
</a>
<a href="{{ route('admin.lenders') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="building" class="w-4 h-4"></i> Lenders & Banks
</a>
<a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="package" class="w-4 h-4"></i> Loan Products
</a>
<a href="{{ route('admin.commissions') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="wallet" class="w-4 h-4"></i> Commissions & Payouts
</a>
<a href="{{ route('admin.cms') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="globe" class="w-4 h-4"></i> Website CMS
</a>
@endsection

@section('portal_content')
<div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
    <h3 class="text-lg font-extrabold text-[#172B45] mb-6">Global Customer Leads</h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F4F7FB] text-slate-700 font-bold border-b border-slate-200">
                <tr>
                    <th class="p-4">Lead Code</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Source / Partner</th>
                    <th class="p-4">Amount</th>
                    <th class="p-4">Assigned Employee</th>
                    <th class="p-4 text-right">Assign Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($leads as $lead)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-bold text-[#064A78]">#{{ $lead->lead_code }}</td>
                        <td class="p-4 font-semibold text-[#172B45]">{{ $lead->full_name }}<span class="block text-xs text-slate-400">{{ $lead->phone }}</span></td>
                        <td class="p-4 text-slate-600">{{ $lead->source }} {{ $lead->partner ? '('.$lead->partner->partner_code.')' : '' }}</td>
                        <td class="p-4 font-black text-[#06345B]">₹{{ number_format($lead->requested_amount) }}</td>
                        <td class="p-4 font-semibold text-slate-800">{{ $lead->employee->user->name ?? 'Unassigned' }}</td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.leads.assign', $lead->id) }}" method="POST" class="inline-flex gap-2">
                                @csrf
                                <select name="employee_id" class="text-xs p-1.5 rounded-lg border border-slate-300 font-semibold bg-white text-[#172B45]">
                                    <option value="">Select Employee</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}" {{ $lead->employee_id == $emp->id ? 'selected' : '' }}>{{ $emp->user->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition-all">Assign</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
