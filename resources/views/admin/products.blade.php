@extends('layouts.portal')

@section('portal_title', 'Loan Products - Admin Panel')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'Loan Products Catalog')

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
<a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-[#064A78] text-white font-bold">
    <i data-lucide="package" class="w-4 h-4 text-[#F4511E]"></i> Loan Products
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
    <div class="lg:col-span-5 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm h-fit">
        <h3 class="text-lg font-extrabold text-[#172B45] mb-4">Create Loan Product</h3>

        <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Product Category</label>
                <select name="category_id" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Product Name</label>
                <input type="text" name="name" required placeholder="e.g. Doctor Professional Loan" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Short Description</label>
                <textarea name="short_description" required rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Min Amount (₹)</label>
                    <input type="number" name="min_amount" value="50000" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Max Amount (₹)</label>
                    <input type="number" name="max_amount" value="5000000" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Min Rate (%)</label>
                    <input type="number" step="0.01" name="min_rate" value="10.50" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Max Rate (%)</label>
                    <input type="number" step="0.01" name="max_rate" value="20.00" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-sm shadow-md transition-all">
                Publish Product
            </button>
        </form>
    </div>

    <div class="lg:col-span-7 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
        <h3 class="text-lg font-extrabold text-[#172B45] mb-6">Published Products</h3>
        <div class="divide-y divide-slate-100">
            @foreach($products as $prod)
                <div class="py-4 flex justify-between items-center text-sm">
                    <div>
                        <span class="font-extrabold text-[#172B45]">{{ $prod->name }}</span>
                        <span class="block text-xs text-slate-500">{{ $prod->category->name ?? '' }} &bull; Rate: {{ $prod->min_rate }}% - {{ $prod->max_rate }}%</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-[#064A78]/10 text-[#064A78] font-bold text-xs">Active</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
