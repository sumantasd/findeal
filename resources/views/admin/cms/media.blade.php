@extends('layouts.portal')

@section('portal_title', 'Central Media Library - FINDEAL Admin')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'Centralized Website Media Library')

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
        <a href="{{ route('admin.cms.media') }}" class="px-4 py-2.5 rounded-xl font-bold text-sm bg-[#06345B] text-white flex items-center gap-2 shrink-0">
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

    <!-- Upload Media Card -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-4">
        <h3 class="text-lg font-extrabold text-[#172B45] flex items-center gap-2">
            <i data-lucide="upload-cloud" class="w-5 h-5 text-[#F4511E]"></i> Upload New Website Asset
        </h3>

        <form action="{{ route('admin.cms.media.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end bg-[#F4F7FB] p-6 rounded-2xl border border-slate-200">
            @csrf
            <div class="md:col-span-6">
                <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Select Image File (JPG, PNG, WEBP, SVG - Max 5MB)</label>
                <input type="file" name="file" required accept="image/*" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold bg-white text-[#172B45] focus:outline-none">
            </div>

            <div class="md:col-span-4">
                <label class="block text-xs font-bold text-[#172B45] uppercase mb-2">Alternative Text (SEO Alt)</label>
                <input type="text" name="alt_text" placeholder="Description of image..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold bg-white text-[#172B45] focus:outline-none">
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-xs shadow-md transition-all flex items-center justify-center gap-2">
                    <i data-lucide="upload" class="w-4 h-4"></i> Upload Asset
                </button>
            </div>
        </form>
    </div>

    <!-- Media Library Grid -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
        <div class="flex justify-between items-center border-b border-slate-100 pb-4">
            <h3 class="text-lg font-extrabold text-[#172B45]">Uploaded Media Library</h3>
            <span class="text-xs bg-[#F4F7FB] font-bold px-3 py-1 rounded-full text-[#064A78]">{{ $mediaFiles->total() }} Total Files</span>
        </div>

        @if($mediaFiles->isEmpty())
            <div class="text-center py-12 bg-[#F4F7FB] rounded-2xl border border-dashed border-slate-200">
                <i data-lucide="image" class="w-12 h-12 text-slate-300 mx-auto mb-2"></i>
                <p class="text-[#172B45] font-bold text-sm">No media files uploaded yet.</p>
                <p class="text-slate-400 text-xs mt-1">Use the upload box above to add website banners, logos, and product graphics.</p>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                @foreach($mediaFiles as $media)
                <div class="group relative bg-[#F4F7FB] border border-slate-200 rounded-2xl overflow-hidden shadow-xs hover:shadow-md transition-all flex flex-col">
                    <div class="h-32 bg-slate-200 overflow-hidden flex items-center justify-center p-2 relative">
                        @php($resolvedMediaUrl = \App\Services\Media\PublicMediaService::resolve($media->file_path, 'images/findeal-official-logo.jpg'))
                        <img src="{{ $resolvedMediaUrl }}" alt="{{ $media->alt_text }}" class="max-h-full max-w-full object-contain">
                    </div>
                    <div class="p-3 space-y-1 flex-grow flex flex-col justify-between">
                        <div>
                            <p class="text-xs font-extrabold text-[#172B45] truncate" title="{{ $media->name }}">{{ $media->name }}</p>
                            <p class="text-[10px] text-slate-400 font-mono mt-0.5">{{ number_format($media->file_size / 1024, 1) }} KB</p>
                        </div>
                        <div class="pt-2 flex items-center justify-between gap-1 border-t border-slate-200/60">
                            <button x-data="{ copied: false }" @click="navigator.clipboard.writeText('{{ url($resolvedMediaUrl) }}'); copied = true; setTimeout(() => copied = false, 2000)" class="text-[10px] font-bold text-[#064A78] hover:text-[#06345B] flex items-center gap-1 transition">
                                <i data-lucide="copy" class="w-3 h-3"></i>
                                <span x-text="copied ? 'Copied!' : 'Copy URL'" :class="copied ? 'text-emerald-600 font-extrabold' : ''"></span>
                            </button>

                            <form action="{{ route('admin.cms.media.destroy', $media->id) }}" method="POST" onsubmit="return confirm('Delete this media asset?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[10px] font-bold text-rose-600 hover:text-rose-800">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="pt-4">
                {{ $mediaFiles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
