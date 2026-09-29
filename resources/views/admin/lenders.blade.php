@extends('layouts.portal')

@section('portal_title', 'Lender Catalog - Admin Panel')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'Banks & NBFC Lenders Catalog')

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
<a href="{{ route('admin.lenders') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-[#064A78] text-white font-bold">
    <i data-lucide="building" class="w-4 h-4 text-[#F4511E]"></i> Lenders & Banks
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
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Add Lender Form -->
    <div class="lg:col-span-4 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm h-fit">
        <h3 class="text-lg font-extrabold text-[#172B45] mb-4">Add Bank / NBFC</h3>

        <form action="{{ route('admin.lenders.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Lender Name</label>
                <input type="text" name="name" required placeholder="e.g. Kotak Mahindra Bank" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Type</label>
                <select name="type" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                    <option value="Bank">Bank</option>
                    <option value="NBFC">NBFC</option>
                    <option value="Fintech">Fintech</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Min Rate (%)</label>
                    <input type="number" step="0.01" name="min_interest_rate" value="10.50" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Max Rate (%)</label>
                    <input type="number" step="0.01" name="max_interest_rate" value="21.00" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Processing Fee (%)</label>
                <input type="number" step="0.01" name="processing_fee_pct" value="1.50" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-sm shadow-md transition-all">
                Save Lender
            </button>
        </form>
    </div>

    <!-- Lender List -->
    <div class="lg:col-span-8 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
        <h3 class="text-lg font-extrabold text-[#172B45] mb-6">Partner Banks & NBFCs</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($lenders as $lender)
                <div class="p-5 rounded-2xl border border-slate-200 bg-[#F4F7FB] space-y-2">
                    <div class="flex items-center justify-between">
                        <h4 class="font-extrabold text-[#172B45] text-base">{{ $lender->name }}</h4>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#064A78]/10 text-[#064A78] text-xs font-bold">{{ $lender->type }}</span>
                    </div>
                    <p class="text-xs text-slate-600">Interest: <strong class="text-[#06345B] font-extrabold">{{ $lender->min_interest_rate }}% - {{ $lender->max_interest_rate }}%</strong> &bull; Fee: {{ $lender->processing_fee_pct }}%</p>
                    <span class="text-xs text-slate-500 font-semibold">{{ $lender->schemes_count }} Active Loan Schemes</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
