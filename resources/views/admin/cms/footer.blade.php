@extends('layouts.portal')

@section('portal_title', 'Footer Management - FINDEAL Admin')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'Footer Content & Links Management')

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
        <a href="{{ route('admin.cms.footer') }}" class="px-4 py-2.5 rounded-xl font-bold text-sm bg-[#06345B] text-white flex items-center gap-2 shrink-0">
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

    <form action="{{ route('admin.cms.footer.update') }}" method="POST" class="space-y-8">
        @csrf

        <!-- Corporate Information & Contact Details -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="building" class="w-5 h-5 text-amber-600"></i> Corporate Footer Info & Address
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Footer Description Text</label>
                    <textarea name="footer_description" rows="3" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45] focus:border-[#064A78]">{{ $footerDesc }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Corporate Office Address</label>
                    <input type="text" name="footer_address" value="{{ $footerAddress }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Footer Support Phone</label>
                        <input type="text" name="footer_phone" value="{{ $footerPhone }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Footer Support Email</label>
                        <input type="email" name="footer_email" value="{{ $footerEmail }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media Links -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="share-2" class="w-5 h-5 text-[#064A78]"></i> Social Media Handles & URLs
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Facebook Page URL</label>
                    <input type="url" name="social_facebook" value="{{ $socialFb }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold font-mono bg-white text-[#064A78]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Twitter / X URL</label>
                    <input type="url" name="social_twitter" value="{{ $socialTw }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold font-mono bg-white text-[#064A78]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Instagram Profile URL</label>
                    <input type="url" name="social_instagram" value="{{ $socialIg }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold font-mono bg-white text-[#064A78]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">LinkedIn Company URL</label>
                    <input type="url" name="social_linkedin" value="{{ $socialLi }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold font-mono bg-white text-[#064A78]">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">YouTube Channel URL</label>
                    <input type="url" name="social_youtube" value="{{ $socialYt }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold font-mono bg-white text-[#064A78]">
                </div>
            </div>
        </div>

        <!-- Copyright & Disclaimers -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="shield" class="w-5 h-5 text-purple-600"></i> Copyright & Legal Notice
            </h3>

            <div>
                <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Copyright Text Notice</label>
                <input type="text" name="copyright_text" value="{{ $copyrightText }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-sm shadow-md transition-all flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i> Save Footer Settings
            </button>
        </div>
    </form>
</div>
@endsection
