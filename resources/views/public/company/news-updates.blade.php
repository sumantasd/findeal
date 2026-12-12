@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'News & Updates - FINDEAL Platform Announcements')
@section('meta_description', $cmsPage?->meta_description ?: 'Latest news, financial guides, platform updates, and press announcements from FINDEAL.')
@if(!empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')

<!-- 1. HERO SECTION -->
<div class="bg-[#F4F8FC] pt-8 pb-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#064A78] transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('public.about-us') }}" class="hover:text-[#064A78] transition">Company</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-[#F4511E] font-bold">News & Updates</span>
        </div>

        <div class="max-w-3xl space-y-4">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">ANNOUNCEMENTS & ARTICLES</span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#06345B] leading-[1.15] tracking-tight">
                @if(!empty($sections['main_heading']))
                    {{ $sections['main_heading'] }}
                @else
                    News & <span class="text-[#F4511E]">Updates</span>
                @endif
            </h1>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal">
                {{ $sections['subtitle'] ?? 'Stay informed with FINDEAL announcements, educational guide releases, CIBIL masterclasses, and financial technology updates.' }}
            </p>
        </div>
    </div>
</div>

@include('partials.cms-page-extras')
    </div>
</div>

<!-- 2. NEWS LISTING GRID -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($blogs as $blog)
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden flex flex-col justify-between shadow-sm hover:shadow-md hover:border-[#064A78]/30 transition group">
                    <div class="p-6 space-y-3">
                        <span class="px-3 py-1 rounded-full bg-blue-50 text-[#064A78] font-black text-[10px] uppercase">
                            {{ $blog->category->name ?? 'Update' }}
                        </span>

                        <h3 class="text-base sm:text-lg font-black text-slate-900 leading-snug group-hover:text-[#F4511E] transition">
                            <a href="{{ route('public.blog', $blog->slug) }}">{{ $blog->title }}</a>
                        </h3>

                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                            {{ $blog->excerpt }}
                        </p>
                    </div>

                    <div class="p-6 pt-3 border-t border-slate-100 flex justify-between items-center text-xs font-bold bg-slate-50/50">
                        <span class="text-slate-400 font-medium">{{ $blog->published_at ? $blog->published_at->format('M d, Y') : 'Recent' }}</span>
                        <a href="{{ route('public.blog', $blog->slug) }}" class="text-[#064A78] hover:text-[#F4511E] transition flex items-center gap-1 font-extrabold">
                            <span>Read Article</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-1 transition"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 bg-[#F4F8FC] p-12 rounded-3xl border border-slate-200 text-center space-y-3">
                    <i data-lucide="newspaper" class="w-10 h-10 text-slate-400 mx-auto"></i>
                    <h3 class="font-extrabold text-slate-700 text-base">No News Articles Published Currently</h3>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">Check back regularly for platform updates and borrowing guides.</p>
                </div>
            @endforelse
        </div>

        @if(method_exists($blogs, 'hasPages') && $blogs->hasPages())
            <div class="pt-4">
                {{ $blogs->links() }}
            </div>
        @endif
    </div>
</div>

@endsection
