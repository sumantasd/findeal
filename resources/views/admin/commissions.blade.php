@extends('layouts.portal')

@section('portal_title', 'Commission Management - Admin Panel')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'Commission & Payout Rules')

@section('sidebar_menu')
<a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Overview
</a>
<a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="users" class="w-4 h-4"></i> User Management
</a>
<a href="{{ route('admin.leads') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="user-plus" class="w-4 h-4"></i> All Leads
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
<a href="{{ route('admin.commissions') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-[#064A78] text-white font-bold">
    <i data-lucide="wallet" class="w-4 h-4 text-[#F4511E]"></i> Commissions & Payouts
</a>
<a href="{{ route('admin.cms') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="globe" class="w-4 h-4"></i> Website CMS
</a>
@endsection

@section('portal_content')
<div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
    <h3 class="text-lg font-extrabold text-[#172B45] mb-6">Master Commission Ledger & Approval Queue</h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F4F7FB] text-slate-700 font-bold border-b border-slate-200">
                <tr>
                    <th class="p-4">App Ref</th>
                    <th class="p-4">DSA Partner</th>
                    <th class="p-4">Disbursed Amount</th>
                    <th class="p-4">Gross Commission</th>
                    <th class="p-4">DSA Share (70%)</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right">Approval Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($commissions as $comm)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-bold text-[#064A78]">#{{ $comm->application->application_no }}</td>
                        <td class="p-4 font-semibold text-[#172B45]">{{ $comm->partner->company_name ?? 'Partner' }}</td>
                        <td class="p-4 font-bold text-[#172B45]">₹{{ number_format($comm->loan_amount) }}</td>
                        <td class="p-4 font-extrabold text-[#172B45]">₹{{ number_format($comm->gross_commission) }}</td>
                        <td class="p-4 font-black text-[#06345B]">₹{{ number_format($comm->partner_commission) }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-full bg-[#064A78]/10 text-[#064A78] text-xs font-black uppercase">{{ $comm->status }}</span></td>
                        <td class="p-4 text-right">
                            @if($comm->status === 'Pending')
                                <form action="{{ route('admin.commissions.approve', $comm->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs shadow-xs transition-all">Approve & Credit Ledger</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400 font-bold">Approved</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
