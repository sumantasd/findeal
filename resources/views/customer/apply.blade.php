@extends('layouts.portal')

@section('portal_title', 'Apply for Loan - Customer Portal')
@section('portal_badge', 'CUSTOMER PORTAL')
@section('page_title', 'New Loan Application')

@section('sidebar_menu')
<a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
</a>
<a href="{{ route('customer.apply') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="plus-circle" class="w-4 h-4"></i> Apply for Loan
</a>
<a href="{{ route('customer.documents') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="file-text" class="w-4 h-4"></i> Document Vault
</a>
<a href="{{ route('customer.support') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="help-circle" class="w-4 h-4"></i> Support Tickets
</a>
<a href="{{ route('customer.profile') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="user" class="w-4 h-4"></i> My Profile
</a>
@endsection

@section('portal_content')
<div class="max-w-3xl mx-auto bg-white rounded-3xl p-8 border border-slate-200 shadow-md">
    <h2 class="text-2xl font-black text-slate-900 mb-6">Submit Loan Application</h2>

    <form action="{{ route('customer.apply.store') }}" method="POST" class="space-y-6">
        @csrf

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Loan Product Category</label>
            <select name="category_id" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Required Amount (₹)</label>
                <input type="number" name="requested_amount" value="500000" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Desired Tenure (Months)</label>
                <input type="number" name="tenure_months" value="36" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Preferred Lender / Bank (Optional)</label>
            <select name="lender_id" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                <option value="">Any Preferred Bank (Best Rate Match)</option>
                @foreach($lenders as $lender)
                    <option value="{{ $lender->id }}">{{ $lender->name }} (Rates from {{ $lender->min_interest_rate }}%)</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Additional Remarks / Loan Purpose</label>
            <textarea name="remarks" rows="3" placeholder="Specify loan purpose e.g. Home renovation, business expansion..." class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold"></textarea>
        </div>

        <button type="submit" class="w-full py-4 rounded-xl gradient-emerald text-white font-extrabold text-sm shadow-md hover:shadow-lg transition">
            Submit Application
        </button>
    </form>
</div>
@endsection
