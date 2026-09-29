@extends('layouts.portal')

@section('portal_title', 'Edit ' . $page->title . ' - Website Management - FINDEAL Admin')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'Edit Website Page: ' . $page->title)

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
@php
    $sections = $page->section_data ?? [];
    $targetUrl = ($page->slug === 'home') ? '/' : '/' . ltrim($page->slug, '/');
@endphp

<div class="space-y-6">
    <!-- Header Controls -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 font-bold uppercase mb-1">
                <a href="{{ route('admin.cms.pages') }}" class="hover:underline text-[#064A78]">All Pages</a> / {{ $page->title }}
            </div>
            <h2 class="text-2xl font-black text-[#172B45]">Edit Page: {{ $page->title }}</h2>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ url($targetUrl) }}" target="_blank" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-bold text-xs flex items-center gap-2">
                <i data-lucide="external-link" class="w-4 h-4"></i> Live Preview
            </a>
            <a href="{{ route('admin.cms.pages') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold text-xs">
                Back to Pages
            </a>
        </div>
    </div>

    <!-- Edit Form -->
    <form action="{{ route('admin.cms.pages.update', $page->id) }}" method="POST" class="space-y-8">
        @csrf

        <!-- General Page Settings -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3">Basic Page Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Internal Page Title</label>
                    <input type="text" name="title" value="{{ old('title', $page->title) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:border-[#064A78] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">URL Slug (System Path)</label>
                    <input type="text" value="{{ $page->slug }}" readonly class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-semibold bg-[#F4F7FB] text-slate-500 cursor-not-allowed">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" id="is_published" name="is_published" value="1" {{ $page->is_published ? 'checked' : '' }} class="w-5 h-5 text-[#064A78] rounded focus:ring-[#064A78] border-slate-300">
                <label for="is_published" class="text-sm font-bold text-[#172B45]">Publish this page publicly</label>
            </div>
        </div>

        <!-- Section Content Editor -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3">Structured Page Content & Headings</h3>

            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Main Heading (Hero/Banner)</label>
                    <input type="text" name="sections[main_heading]" value="{{ old('sections.main_heading', $sections['main_heading'] ?? $page->title) }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Subtitle / Lead Text</label>
                    <textarea name="sections[subtitle]" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:border-[#064A78]">{{ old('sections.subtitle', $sections['subtitle'] ?? '') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Primary CTA Button Label</label>
                        <input type="text" name="sections[cta_text]" value="{{ old('sections.cta_text', $sections['cta_text'] ?? 'Apply Now') }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Primary CTA Target URL</label>
                        <input type="text" name="sections[cta_url]" value="{{ old('sections.cta_url', $sections['cta_url'] ?? '#apply') }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Banner / Hero Image URL</label>
                    <input type="text" name="sections[banner_image]" value="{{ old('sections.banner_image', $sections['banner_image'] ?? '') }}" placeholder="/uploads/cms/banner.png or external URL" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Body Content / Detailed Overview</label>
                    <textarea name="sections[body_text]" rows="6" placeholder="Enter rich detailed content HTML or text for this page..." class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold font-mono text-xs focus:border-[#064A78]">{{ old('sections.body_text', $sections['body_text'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- SEO Metadata -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="search" class="w-5 h-5 text-indigo-600"></i> SEO Metadata & Search Optimization
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">SEO Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" placeholder="Page Title - FINDEAL" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">SEO Meta Description</label>
                    <textarea name="meta_description" rows="3" placeholder="Description for search engines..." class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">{{ old('meta_description', $page->meta_description) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">SEO Meta Keywords (Comma separated)</label>
                    <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $page->meta_keywords) }}" placeholder="loan, finance, compare rates" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>
            </div>
        </div>

        <!-- Sticky Save Action Bar -->
        <div class="sticky bottom-6 bg-[#06345B] text-white p-4 rounded-2xl shadow-xl flex justify-between items-center z-40 border border-[#064A78]">
            <span class="text-xs text-slate-200 font-bold px-2">Ready to publish changes to {{ $page->title }}?</span>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.cms.pages') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-orange-600 text-white font-extrabold text-sm shadow-md transition-all flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Save & Publish Content
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
