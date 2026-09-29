@extends('layouts.app')

@section('title', $blog->title . ' | FINDEAL Resources')
@section('meta_description', $blog->excerpt ?? 'Read expert financial guide and borrowing advice on FINDEAL.')

@section('content')

<!-- ARTICLE HEADER HERO -->
<div class="bg-[#06345B] text-white py-12 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-4">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-300">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('public.resources') }}" class="hover:text-white transition">Resources</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-[#F4511E] font-bold line-clamp-1">{{ $blog->category->name ?? 'Financial Guide' }}</span>
        </div>

        <div class="max-w-4xl space-y-4">
            <span class="px-3 py-1 rounded-full bg-[#F4511E]/20 text-[#F4511E] border border-[#F4511E]/30 font-black text-[11px] uppercase tracking-wider">
                {{ $blog->category->name ?? 'Financial Guide' }}
            </span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-tight">
                {{ $blog->title }}
            </h1>

            <p class="text-slate-300 text-base sm:text-lg leading-relaxed font-medium">
                {{ $blog->excerpt }}
            </p>

            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-300 border-t border-white/10 pt-4 mt-2 font-medium">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full bg-[#064A78] border border-white/20 flex items-center justify-center font-bold text-white text-[10px]">
                        FD
                    </div>
                    <span>By <strong>FINDEAL Editorial Team</strong></span>
                </div>
                <span>&bull;</span>
                <span class="flex items-center gap-1">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
                    Published on {{ $blog->published_at ? $blog->published_at->format('M d, Y') : $blog->created_at->format('M d, Y') }}
                </span>
                <span>&bull;</span>
                <span class="flex items-center gap-1 text-emerald-400">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                    {{ max(3, ceil(str_word_count(strip_tags($blog->content)) / 200)) }} min read
                </span>
            </div>
        </div>
    </div>
</div>

<!-- MAIN EDITORIAL ARTICLE CONTENT -->
<div class="py-12 bg-[#F4F7FB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- MAIN ARTICLE COLUMN (8 cols) -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Article Body Card -->
                <div class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-sm space-y-6">
                    <!-- Key Takeaways Callout -->
                    <div class="p-5 rounded-2xl bg-[#EAF3FB] border border-[#064A78]/20 space-y-2">
                        <h4 class="font-extrabold text-[#064A78] text-xs uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="bookmark" class="w-4 h-4 text-[#F4511E]"></i>
                            <span>Key Takeaways</span>
                        </h4>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed font-medium">
                            {{ $blog->excerpt }}
                        </p>
                    </div>

                    <!-- Article Body Content -->
                    <div class="prose max-w-none text-slate-700 leading-relaxed text-sm sm:text-base prose-headings:font-black prose-h2:text-2xl prose-h2:text-[#06345B] prose-h2:mt-8 prose-h2:mb-4 prose-h3:text-xl prose-h3:text-[#064A78] prose-p:mb-4 prose-li:mb-1 prose-strong:text-slate-900">
                        {!! $blog->content !!}
                    </div>

                    <!-- Article Footer / Share -->
                    <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                            <i data-lucide="tag" class="w-4 h-4 text-[#064A78]"></i>
                            <span>Category: {{ $blog->category->name ?? 'Financial Guide' }}</span>
                        </div>
                        <a href="{{ route('public.resources') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center gap-2">
                            <i data-lucide="arrow-left" class="w-4 h-4"></i>
                            <span>Back to Resources</span>
                        </a>
                    </div>
                </div>

                <!-- Related Calculators Widget -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-[#064A78] text-white flex items-center justify-center shrink-0">
                            <i data-lucide="calculator" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-slate-900 text-sm">Calculate Your Monthly EMI</h4>
                            <p class="text-xs text-slate-500">Plan your loan repayment with instant reducing-balance EMI estimates.</p>
                        </div>
                    </div>
                    <a href="{{ route('public.calculators', 'personal-loan-emi') }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs shadow-md transition shrink-0">
                        Calculate EMI Now
                    </a>
                </div>
            </div>

            <!-- SIDEBAR COLUMN (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Author & Publisher Card -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                    <span class="text-[10px] font-black uppercase text-[#064A78] tracking-wider block">Written & Verified By</span>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-[#06345B] text-white font-black flex items-center justify-center text-sm shadow-md">
                            FD
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 text-sm">FINDEAL Editorial Team</h4>
                            <p class="text-[11px] text-slate-500">Financial Research & Credit Analytics</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-slate-100">
                        Our content is written and thoroughly audited by financial experts to give Indian borrowers transparent, unbiased loan advice.
                    </p>
                </div>

                <!-- Loan Eligibility Quick Widget -->
                <div class="bg-gradient-to-br from-[#06345B] to-[#064A78] text-white p-6 rounded-3xl space-y-4 shadow-md">
                    <span class="px-2.5 py-1 rounded-full bg-white/10 text-white text-[10px] font-bold uppercase">Quick Tool</span>
                    <h4 class="text-lg font-black leading-snug">Check How Much Loan You Can Borrow</h4>
                    <p class="text-xs text-slate-200 leading-relaxed">Use your monthly income and current EMIs to calculate maximum loan sanction limit.</p>
                    <a href="{{ route('public.calculators', 'loan-eligibility') }}" class="w-full py-3 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs transition flex items-center justify-center gap-2">
                        <span>Check Eligibility</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <!-- Related Guides Sidebar List -->
                @if($relatedBlogs->count() > 0)
                    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
                        <h4 class="font-extrabold text-slate-900 text-sm border-b border-slate-100 pb-3 flex items-center gap-2">
                            <i data-lucide="book-open" class="w-4 h-4 text-[#064A78]"></i>
                            <span>Related Guides</span>
                        </h4>

                        <div class="space-y-3">
                            @foreach($relatedBlogs as $rel)
                                <div class="group">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">{{ $rel->category->name ?? 'Guide' }}</span>
                                    <h5 class="text-xs font-bold text-slate-800 group-hover:text-[#F4511E] transition leading-snug">
                                        <a href="{{ route('public.blog', $rel->slug) }}">{{ $rel->title }}</a>
                                    </h5>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

        </div>

        <!-- RELATED ARTICLES BOTTOM GRID -->
        @if($relatedBlogs->count() > 0)
            <div class="pt-12 space-y-6">
                <h3 class="text-2xl font-black text-slate-900">More Educational Resources</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedBlogs as $rel)
                        <div class="bg-white rounded-3xl border border-slate-200 p-6 space-y-3 shadow-sm hover:shadow-md transition group">
                            <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-[#064A78] font-bold text-[10px] uppercase">
                                {{ $rel->category->name ?? 'Guide' }}
                            </span>
                            <h4 class="font-black text-slate-900 text-sm group-hover:text-[#F4511E] transition leading-snug">
                                <a href="{{ route('public.blog', $rel->slug) }}">{{ $rel->title }}</a>
                            </h4>
                            <p class="text-xs text-slate-500 line-clamp-2">{{ $rel->excerpt }}</p>
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-[#064A78]">
                                <span>Read Article</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-1 transition"></i>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

@endsection
