@extends('layouts.portal')

@section('portal_title', 'Header & Navigation - FINDEAL Admin')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'Header & Navigation Management')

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
<a href="{{ route('admin.commissions') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="wallet" class="w-4 h-4"></i> Commissions & Payouts
</a>
<a href="{{ route('admin.cms') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-[#064A78] text-white font-bold">
    <i data-lucide="globe" class="w-4 h-4 text-[#F4511E]"></i> Website CMS
</a>
@endsection

@section('portal_content')
<div class="space-y-6">
    <!-- Sub-Navigation Bar -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-slate-200">
        <a href="{{ route('admin.cms') }}" class="px-4 py-2.5 rounded-xl font-medium text-sm text-[#172B45] hover:bg-slate-100 flex items-center gap-2 shrink-0">
            <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Overview
        </a>
        <a href="{{ route('admin.cms.homepage') }}" class="px-4 py-2.5 rounded-xl font-bold text-sm text-[#064A78] hover:bg-slate-100 flex items-center gap-2 shrink-0 bg-white border border-slate-200">
            <i data-lucide="home" class="w-4 h-4 text-[#F4511E]"></i> Homepage Editor
        </a>
        <a href="{{ route('admin.cms.pages') }}" class="px-4 py-2.5 rounded-xl font-medium text-sm text-[#172B45] hover:bg-slate-100 flex items-center gap-2 shrink-0">
            <i data-lucide="file-text" class="w-4 h-4"></i> All Pages Manager
        </a>
        <a href="{{ route('admin.cms.navigation') }}" class="px-4 py-2.5 rounded-xl font-bold text-sm bg-[#06345B] text-white flex items-center gap-2 shrink-0">
            <i data-lucide="menu" class="w-4 h-4"></i> Header & Navigation
        </a>
        <a href="{{ route('admin.cms.media') }}" class="px-4 py-2.5 rounded-xl font-medium text-sm text-[#172B45] hover:bg-slate-100 flex items-center gap-2 shrink-0">
            <i data-lucide="image" class="w-4 h-4"></i> Media Library
        </a>
        <a href="{{ route('admin.cms.footer') }}" class="px-4 py-2.5 rounded-xl font-medium text-sm text-[#172B45] hover:bg-slate-100 flex items-center gap-2 shrink-0">
            <i data-lucide="layout-grid" class="w-4 h-4"></i> Footer Management
        </a>
        <a href="{{ route('admin.cms.settings') }}" class="px-4 py-2.5 rounded-xl font-medium text-sm text-[#172B45] hover:bg-slate-100 flex items-center gap-2 shrink-0">
            <i data-lucide="settings" class="w-4 h-4"></i> Global Settings
        </a>
        <a href="{{ route('admin.cms.seo') }}" class="px-4 py-2.5 rounded-xl font-medium text-sm text-[#172B45] hover:bg-slate-100 flex items-center gap-2 shrink-0">
            <i data-lucide="search" class="w-4 h-4"></i> SEO Manager
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-[#064A78]/10 border border-[#064A78]/30 text-[#064A78] font-bold rounded-2xl flex items-center justify-between text-sm">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-[#064A78]">✕</button>
        </div>
    @endif

    <form action="{{ route('admin.cms.navigation.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- Header Brand & Announcement Settings -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="flag" class="w-5 h-5 text-[#F4511E]"></i> Header Logo & Topbar Announcement
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Website Brand Name</label>
                    <input type="text" name="site_name" value="{{ $siteName }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Header Brand Logo (Upload Image)</label>
                    <input type="file" name="site_logo" accept="image/*" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold bg-slate-50 text-[#172B45]">
                    <p class="text-xs text-slate-500 mt-1">Current Logo: <span class="font-mono text-[#064A78]">{{ $headerLogo }}</span></p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Top Banner Announcement Text</label>
                <input type="text" name="topbar_announcement" value="{{ $topbarText }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Header Support Phone Number</label>
                    <input type="text" name="header_phone" value="{{ $headerPhone }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Header Contact Email</label>
                    <input type="email" name="header_email" value="{{ $headerEmail }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>
            </div>
        </div>

        <!-- Main Navigation Menu Structure -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center justify-between">
                <span class="flex items-center gap-2">
                    <i data-lucide="menu" class="w-5 h-5 text-[#064A78]"></i> Main Navbar Order & Visibility
                </span>
                <span class="text-xs font-semibold text-slate-500">Contact menu item remains standalone</span>
            </h3>

            <div class="space-y-4">
                @php
                    $defaultNav = [
                        ['label' => 'Loans', 'url' => '/loans'],
                        ['label' => 'Credit Cards', 'url' => '/credit-cards'],
                        ['label' => 'Insurance', 'url' => '/insurance'],
                        ['label' => 'Calculators', 'url' => '/calculators'],
                        ['label' => 'Resources', 'url' => '/resources'],
                        ['label' => 'Company', 'url' => '/about-us'],
                        ['label' => 'Contact', 'url' => '/contact'],
                    ];
                    $navItems = json_decode($navMenuJson, true) ?? $defaultNav;
                @endphp

                @foreach($navItems as $index => $item)
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center bg-[#F4F7FB] p-4 rounded-2xl border border-slate-200">
                    <div class="md:col-span-1 text-center font-bold text-xs text-slate-400">
                        #{{ $index + 1 }}
                    </div>
                    <div class="md:col-span-5">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Menu Label</label>
                        <input type="text" name="nav_items[{{ $index }}][label]" value="{{ $item['label'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-extrabold bg-white text-[#172B45]">
                    </div>
                    <div class="md:col-span-6">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Target URL / Route</label>
                        <input type="text" name="nav_items[{{ $index }}][url]" value="{{ $item['url'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold bg-white font-mono text-[#064A78]">
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-sm shadow-md transition-all flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i> Save Header & Navigation Settings
            </button>
        </div>
    </form>
</div>
@endsection
