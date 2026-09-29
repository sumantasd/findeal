@extends('layouts.portal')

@section('portal_title', 'SEO Management Hub - FINDEAL Admin')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'Search Engine Optimization (SEO) Hub')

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
        <a href="{{ route('admin.cms.navigation') }}" class="px-4 py-2.5 rounded-xl font-medium text-sm text-[#172B45] hover:bg-slate-100 flex items-center gap-2 shrink-0">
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
        <a href="{{ route('admin.cms.seo') }}" class="px-4 py-2.5 rounded-xl font-bold text-sm bg-[#06345B] text-white flex items-center gap-2 shrink-0">
            <i data-lucide="search" class="w-4 h-4"></i> SEO Manager
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-[#064A78]/10 border border-[#064A78]/30 text-[#064A78] font-bold rounded-2xl flex items-center justify-between text-sm">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-[#064A78]">✕</button>
        </div>
    @endif

    <form action="{{ route('admin.cms.seo.update') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-xl font-extrabold text-[#172B45]">SEO Metadata for All Public Pages</h3>
                    <p class="text-xs text-slate-500 mt-1">Configure search engine titles, meta descriptions, and keywords across all site pages.</p>
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-sm shadow-md transition-all flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Save All SEO Metadata
                </button>
            </div>

            <div class="space-y-6">
                @foreach($pages as $page)
                <div class="p-6 rounded-2xl border border-slate-200 bg-[#F4F7FB] space-y-4">
                    <div class="flex justify-between items-center border-b border-slate-200 pb-3">
                        <div class="flex items-center gap-2">
                            <i data-lucide="file-text" class="w-4 h-4 text-[#064A78]"></i>
                            <h4 class="font-extrabold text-[#172B45] text-base">{{ $page->title }}</h4>
                        </div>
                        <span class="text-xs font-mono bg-white text-[#064A78] px-2.5 py-1 rounded-md border border-slate-200">/{{ $page->slug }}</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">SEO Title Tag</label>
                            <input type="text" name="seo[{{ $page->id }}][meta_title]" value="{{ $page->meta_title }}" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold bg-white text-[#172B45] focus:outline-none focus:border-[#064A78]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Target Keywords</label>
                            <input type="text" name="seo[{{ $page->id }}][meta_keywords]" value="{{ $page->meta_keywords }}" placeholder="e.g. personal loan, low interest rate" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold bg-white text-[#172B45] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Meta Description</label>
                        <textarea name="seo[{{ $page->id }}][meta_description]" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold bg-white text-[#172B45] focus:outline-none focus:border-[#064A78]">{{ $page->meta_description }}</textarea>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-sm shadow-md transition-all flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i> Save All SEO Metadata
            </button>
        </div>
    </form>
</div>
@endsection
