@extends('layouts.portal')

@section('portal_title', 'All Pages - Website Management - FINDEAL Admin')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'Website Pages Manager')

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
        <a href="{{ route('admin.cms.pages') }}" class="px-4 py-2.5 rounded-xl font-bold text-sm bg-[#06345B] text-white flex items-center gap-2 shrink-0">
            <i data-lucide="file-text" class="w-4 h-4"></i> All Pages ({{ count($pages) }})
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
        <a href="{{ route('admin.cms.seo') }}" class="px-4 py-2.5 rounded-xl font-medium text-sm text-[#172B45] hover:bg-slate-100 flex items-center gap-2 shrink-0">
            <i data-lucide="search" class="w-4 h-4"></i> SEO Manager
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-[#064A78]/10 border border-[#064A78]/30 text-[#064A78] font-bold rounded-2xl flex items-center justify-between text-sm">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-[#064A78] hover:text-[#06345B]">✕</button>
        </div>
    @endif

    <!-- Main Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h3 class="text-xl font-extrabold text-[#172B45]">Website Page Inventory</h3>
                <p class="text-xs text-slate-500 mt-1">Select any page below to edit headings, content blocks, CTA links, section banners, and SEO metadata.</p>
            </div>
            <div class="w-full md:w-auto">
                <input type="text" id="pageSearch" placeholder="Search pages..." onkeyup="filterPages()" class="w-full md:w-64 px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold focus:outline-none focus:border-[#064A78]">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="pagesTable">
                <thead>
                    <tr class="bg-[#F4F7FB] border-b border-slate-200 text-xs uppercase font-extrabold text-slate-500 tracking-wider">
                        <th class="py-4 px-6">Page Name</th>
                        <th class="py-4 px-6">Slug / Route</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Last Updated</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">
                    @foreach($pages as $page)
                    @php
                        $targetUrl = ($page->slug === 'home') ? '/' : '/' . ltrim($page->slug, '/');
                    @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-4 px-6 font-extrabold text-[#172B45]">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-[#F4F7FB] text-[#064A78] rounded-lg">
                                    <i data-lucide="file-text" class="w-4 h-4"></i>
                                </div>
                                {{ $page->title }}
                            </div>
                        </td>
                        <td class="py-4 px-6 text-xs text-slate-500 font-mono">
                            <span class="bg-[#F4F7FB] text-[#064A78] font-bold px-2.5 py-1 rounded-md">{{ $targetUrl }}</span>
                        </td>
                        <td class="py-4 px-6">
                            @if($page->is_published)
                                <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-[#064A78]/10 text-[#064A78] flex items-center w-fit gap-1">
                                    <span class="w-2 h-2 rounded-full bg-[#064A78] animate-pulse"></span> Published
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800 flex items-center w-fit gap-1">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Draft
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-xs text-slate-500">
                            {{ $page->updated_at ? $page->updated_at->diffForHumans() : 'N/A' }}
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ url($targetUrl) }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs font-bold flex items-center gap-1">
                                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i> View
                                </a>
                                <a href="{{ route('admin.cms.pages.edit', $page->id) }}" class="px-3 py-1.5 rounded-lg bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold flex items-center gap-1">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Edit Content
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterPages() {
    let input = document.getElementById("pageSearch").value.toLowerCase();
    let rows = document.querySelectorAll("#pagesTable tbody tr");
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(input) ? "" : "none";
    });
}
</script>
@endsection
