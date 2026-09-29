@extends('layouts.portal')

@section('portal_title', 'Commission Ledger - FINDEAL')
@section('portal_badge', 'DSA PARTNER PORTAL')
@section('page_title', 'Commission Ledger')

@section('sidebar_menu')
<a href="{{ route('partner.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
</a>
<a href="{{ route('partner.leads') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="user-plus" class="w-4 h-4"></i> Lead Management
</a>
<a href="{{ route('partner.applications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="file-check" class="w-4 h-4"></i> Applications
</a>
<a href="{{ route('partner.commissions') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="wallet" class="w-4 h-4"></i> Commission Ledger
</a>
<a href="{{ route('partner.payouts') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="arrow-down-right" class="w-4 h-4"></i> Payout History
</a>
<a href="{{ route('partner.kyc') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="shield-check" class="w-4 h-4"></i> Partner KYC
</a>
@endsection

@section('portal_content')
<div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
    <h3 class="text-lg font-extrabold text-slate-900 mb-6">Earned Commission Ledger</h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                <tr>
                    <th class="p-4">Application</th>
                    <th class="p-4">Lender</th>
                    <th class="p-4">Disbursed Amount</th>
                    <th class="p-4">Partner Commission (70%)</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($commissions as $comm)
                    <tr>
                        <td class="p-4 font-bold text-slate-900">#{{ $comm->application->application_no }}</td>
                        <td class="p-4 font-semibold">{{ $comm->application->lender->name ?? 'Bank' }}</td>
                        <td class="p-4 font-bold text-slate-800">₹{{ number_format($comm->loan_amount) }}</td>
                        <td class="p-4 font-black text-emerald-600">₹{{ number_format($comm->partner_commission) }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs uppercase">{{ $comm->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-8 text-center text-slate-400">No commission records earned yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
