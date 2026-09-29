@extends('layouts.portal')

@section('portal_title', 'DSA Lead Management - FINDEAL')
@section('portal_badge', 'DSA PARTNER PORTAL')
@section('page_title', 'Lead Management')

@section('sidebar_menu')
<a href="{{ route('partner.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
</a>
<a href="{{ route('partner.leads') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="user-plus" class="w-4 h-4"></i> Lead Management
</a>
<a href="{{ route('partner.applications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="file-check" class="w-4 h-4"></i> Applications
</a>
<a href="{{ route('partner.commissions') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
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
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Add Lead Form -->
    <div class="lg:col-span-5 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm h-fit">
        <h3 class="text-lg font-extrabold text-slate-900 mb-4">Add New Customer Lead</h3>

        <form action="{{ route('partner.leads.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Customer Full Name</label>
                <input type="text" name="full_name" required placeholder="Name" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Phone</label>
                    <input type="tel" name="phone" required placeholder="Mobile" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email</label>
                    <input type="email" name="email" required placeholder="Email" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Loan Category</label>
                <select name="loan_category_id" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Amount (₹)</label>
                    <input type="number" name="requested_amount" value="500000" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Monthly Income (₹)</label>
                    <input type="number" name="monthly_income" value="75000" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>
            </div>

            <input type="hidden" name="employment_type" value="Salaried">

            <button type="submit" class="w-full py-3.5 rounded-xl gradient-emerald text-white font-extrabold text-sm shadow-md">
                + Submit Customer Lead
            </button>
        </form>
    </div>

    <!-- Lead List Table -->
    <div class="lg:col-span-7 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
        <h3 class="text-lg font-extrabold text-slate-900 mb-6">Your Submitted Leads</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                    <tr>
                        <th class="p-3">Lead Code</th>
                        <th class="p-3">Customer</th>
                        <th class="p-3">Amount</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($leads as $lead)
                        <tr>
                            <td class="p-3 font-bold text-slate-900">#{{ $lead->lead_code }}</td>
                            <td class="p-3 font-semibold">{{ $lead->full_name }}<span class="block text-xs text-slate-400 font-normal">{{ $lead->phone }}</span></td>
                            <td class="p-3 font-extrabold text-emerald-600">₹{{ number_format($lead->requested_amount) }}</td>
                            <td class="p-3"><span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase">{{ $lead->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-8 text-center text-slate-400">No leads submitted yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
