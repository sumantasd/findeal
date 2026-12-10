@extends('layouts.portal')

@section('portal_title', 'Website Management CMS - FINDEAL Admin')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'Website Content Management System')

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
@if(Auth::user()->isSuperAdmin())
    <a href="{{ route('admin.super-config') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-[#F4511E] font-bold border border-[#F4511E]/30">
        <i data-lucide="shield" class="w-4 h-4"></i> Super Admin Config
    </a>
@endif
@endsection

@section('portal_content')
<div class="space-y-8">
    <!-- CMS Header Banner -->
    <div class="gradient-brand text-white p-8 rounded-3xl shadow-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#F4511E]/20 text-[#F4511E] text-xs font-black uppercase tracking-wider border border-[#F4511E]/30">Website Content Engine</span>
            <h2 class="text-3xl font-black mt-2">FINDEAL CMS Control Center</h2>
            <p class="text-slate-200 text-sm mt-1">Manage public pages, homepage sections, navigation, media library, footer, and SEO directly without code edits.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('home') }}" target="_blank" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-sm flex items-center gap-2 border border-white/20 transition-all">
                <i data-lucide="external-link" class="w-4 h-4"></i> Live Site Preview
            </a>
        </div>
    </div>

    <!-- Website Sub-Navigation Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-slate-200">
        <a href="{{ route('admin.cms') }}" class="px-4 py-2.5 rounded-xl font-bold text-sm bg-[#06345B] text-white flex items-center gap-2 shrink-0">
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
        <a href="{{ route('admin.cms.seo') }}" class="px-4 py-2.5 rounded-xl font-medium text-sm text-[#172B45] hover:bg-slate-100 flex items-center gap-2 shrink-0">
            <i data-lucide="search" class="w-4 h-4"></i> SEO Manager
        </a>
    </div>

    <!-- CMS Quick Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <a href="{{ route('admin.cms.homepage') }}" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-[#F4511E] hover:shadow-md transition-all">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-bold uppercase tracking-wider text-[#172B45]">Homepage CMS</span>
                <i data-lucide="home" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
            <div class="text-3xl font-black text-[#06345B] mt-2">14 Sections</div>
            <div class="text-xs text-[#064A78] font-bold mt-1">Full End-to-End Control &rarr;</div>
        </a>

        <a href="{{ route('admin.cms.pages') }}" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-[#064A78] hover:shadow-md transition-all">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-bold uppercase tracking-wider text-[#172B45]">Managed Pages</span>
                <i data-lucide="file-text" class="w-5 h-5 text-[#064A78]"></i>
            </div>
            <div class="text-3xl font-black text-[#172B45] mt-2">{{ $totalPages }}</div>
            <div class="text-xs text-slate-500 font-semibold mt-1">View & edit all pages &rarr;</div>
        </a>

        <a href="{{ route('admin.cms.media') }}" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-[#064A78] hover:shadow-md transition-all">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-bold uppercase tracking-wider text-[#172B45]">Media Assets</span>
                <i data-lucide="image" class="w-5 h-5 text-[#064A78]"></i>
            </div>
            <div class="text-3xl font-black text-[#172B45] mt-2">{{ $totalMedia }}</div>
            <div class="text-xs text-slate-500 font-semibold mt-1">Upload & manage images &rarr;</div>
        </a>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-bold uppercase tracking-wider text-[#172B45]">Active FAQs & Guides</span>
                <i data-lucide="help-circle" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
            <div class="text-3xl font-black text-[#172B45] mt-2">{{ $totalFaqs + $totalBlogs }}</div>
            <div class="text-xs text-slate-500 font-semibold mt-1">FAQs & Published Articles</div>
        </div>
    </div>

    <!-- Fast Access Management Modules Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('admin.cms.homepage') }}" class="bg-white p-6 rounded-3xl border-2 border-[#F4511E]/30 shadow-sm hover:border-[#F4511E] transition-all flex items-start gap-4">
            <div class="p-3 bg-orange-50 rounded-2xl text-[#F4511E]">
                <i data-lucide="home" class="w-6 h-6"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-[#172B45] text-lg">Homepage CMS Editor</h4>
                <p class="text-slate-500 text-xs mt-1">Manage Hero banner, eligibility form, category strip, loan products, calculators, why choose us, testimonials, partners, & CTA sections.</p>
            </div>
        </a>

        <a href="{{ route('admin.cms.pages') }}" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-[#064A78] transition-all flex items-start gap-4">
            <div class="p-3 bg-blue-50 rounded-2xl text-[#064A78]">
                <i data-lucide="file-text" class="w-6 h-6"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-[#172B45] text-lg">All Pages Manager</h4>
                <p class="text-slate-500 text-xs mt-1">Edit title, content blocks, headings, buttons and meta tags for all public pages.</p>
            </div>
        </a>

        <a href="{{ route('admin.cms.navigation') }}" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-[#064A78] transition-all flex items-start gap-4">
            <div class="p-3 bg-blue-50 rounded-2xl text-[#064A78]">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-[#172B45] text-lg">Header & Navigation</h4>
                <p class="text-slate-500 text-xs mt-1">Upload brand logo, set topbar announcement, update header phone/email and menu links.</p>
            </div>
        </a>

        <a href="{{ route('admin.cms.footer') }}" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-[#064A78] transition-all flex items-start gap-4">
            <div class="p-3 bg-amber-50 rounded-2xl text-amber-600">
                <i data-lucide="layout-grid" class="w-6 h-6"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-[#172B45] text-lg">Footer Management</h4>
                <p class="text-slate-500 text-xs mt-1">Update address, social media links, corporate description, and legal copyright notices.</p>
            </div>
        </a>

        <a href="{{ route('admin.cms.settings') }}" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-[#064A78] transition-all flex items-start gap-4">
            <div class="p-3 bg-slate-100 rounded-2xl text-[#06345B]">
                <i data-lucide="settings" class="w-6 h-6"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-[#172B45] text-lg">Global Website Settings</h4>
                <p class="text-slate-500 text-xs mt-1">Set site name, favicon, default OpenGraph image, and system contact info.</p>
            </div>
        </a>

        <a href="{{ route('admin.cms.seo') }}" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-[#064A78] transition-all flex items-start gap-4">
            <div class="p-3 bg-indigo-50 rounded-2xl text-indigo-600">
                <i data-lucide="search" class="w-6 h-6"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-[#172B45] text-lg">SEO Management Hub</h4>
                <p class="text-slate-500 text-xs mt-1">Mass update Meta Titles, Meta Descriptions and Search Engine Indexing rules.</p>
            </div>
        </a>
    </div>

    <!-- Manage FAQs & Blogs inline -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Add FAQ Form & Existing FAQs -->
        <div class="lg:col-span-6 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                <h3 class="text-lg font-extrabold text-[#172B45]">Manage FAQs</h3>
                <span class="text-xs bg-amber-100 text-amber-900 font-bold px-2.5 py-1 rounded-full">{{ count($faqs) }} FAQs</span>
            </div>

            <form action="{{ route('admin.cms.faqs.store') }}" method="POST" class="space-y-4 bg-[#F4F7FB] p-4 rounded-2xl border border-slate-200">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Question</label>
                    <input type="text" name="question" required placeholder="e.g., What documents are required for a salaried personal loan?" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Answer</label>
                    <textarea name="answer" rows="3" required placeholder="Detailed answer..." class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]"></textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-sm transition-all">Add New FAQ</button>
            </form>

            <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                @foreach($faqs as $faq)
                    <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50 space-y-2">
                        <div class="flex justify-between items-start gap-2">
                            <h5 class="font-extrabold text-[#172B45] text-sm">{{ $faq->question }}</h5>
                            <form action="{{ route('admin.cms.faqs.destroy', $faq->id) }}" method="POST" onsubmit="return confirm('Delete this FAQ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-bold">Delete</button>
                            </form>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $faq->answer }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Add Blog Form & Existing Articles -->
        <div class="lg:col-span-6 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                <h3 class="text-lg font-extrabold text-[#172B45]">Publish Blog / Financial Guide</h3>
                <span class="text-xs bg-purple-100 text-purple-900 font-bold px-2.5 py-1 rounded-full">{{ count($blogs) }} Articles</span>
            </div>

            <form action="{{ route('admin.cms.blogs.store') }}" method="POST" class="space-y-4 bg-[#F4F7FB] p-4 rounded-2xl border border-slate-200">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Article Title</label>
                    <input type="text" name="title" required placeholder="e.g., How to Improve Your CIBIL Score Above 750" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Excerpt (Short Summary)</label>
                    <input type="text" name="excerpt" required placeholder="Brief intro to display on article cards" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#172B45] uppercase mb-1">Content (HTML Supported)</label>
                    <textarea name="content" rows="3" required placeholder="Article body text..." class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]"></textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-sm transition-all">Publish Article</button>
            </form>

            <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                @foreach($blogs as $blog)
                    <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50 space-y-2">
                        <div class="flex justify-between items-start gap-2">
                            <h5 class="font-extrabold text-[#172B45] text-sm">{{ $blog->title }}</h5>
                            <form action="{{ route('admin.cms.blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Delete this article?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-bold">Delete</button>
                            </form>
                        </div>
                        <p class="text-xs text-slate-600 line-clamp-2">{{ $blog->excerpt }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
