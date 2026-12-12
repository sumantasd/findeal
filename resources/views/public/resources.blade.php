@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Financial Knowledge Hub, Guides & Document Checklists | FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Explore free financial resources, CIBIL score guides, loan document checklists, financial glossary, and expert borrowing guides on FINDEAL.')
@if(!empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')

<!-- 1. HERO SECTION -->
<div class="bg-[#06345B] text-white pt-10 pb-16 relative overflow-hidden">
    <!-- Subtle Background Glows -->
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#064A78] rounded-full blur-3xl opacity-50 pointer-events-none"></div>
    <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#F4511E] rounded-full blur-3xl opacity-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-300 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition flex items-center gap-1">
                <i data-lucide="home" class="w-3.5 h-3.5"></i> Home
            </a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-[#F4511E] font-bold">Resources</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <!-- Left Column -->
            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-[#F4511E] animate-pulse"></span>
                    <span class="text-[11px] font-black tracking-wider uppercase text-slate-200">FINANCIAL KNOWLEDGE HUB</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black leading-tight tracking-tight text-white">
                    Make Smarter Financial Decisions with Confidence
                </h1>

                <p class="text-slate-300 text-sm sm:text-base leading-relaxed max-w-2xl font-normal">
                    Explore expert financial guides, master your CIBIL score, download loan document checklists, and demystify complex banking jargon with our free resources.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#resource-content" class="px-6 py-3.5 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-lg shadow-orange-950/30 transition-all flex items-center gap-2">
                        <span>Explore Resources</span>
                        <i data-lucide="arrow-down" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('public.calculators') }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-bold text-xs sm:text-sm backdrop-blur-md transition flex items-center gap-2">
                        <i data-lucide="calculator" class="w-4 h-4 text-[#F4511E]"></i>
                        <span>Try Financial Calculators</span>
                    </a>
                </div>
            </div>

            <!-- Right Column: Visual Dashboard Cards -->
            <div class="lg:col-span-5">
                <div class="bg-white/10 backdrop-blur-xl p-6 sm:p-8 rounded-3xl border border-white/15 space-y-4 shadow-2xl relative">
                    <div class="flex justify-between items-center border-b border-white/10 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#F4511E]/20 text-[#F4511E] flex items-center justify-center">
                                <i data-lucide="book-open" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-black uppercase text-white tracking-wider">Resource Snapshot</h4>
                                <p class="text-[11px] text-slate-300">Updated for Indian Borrowers</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-black">100% FREE</span>
                    </div>

                    <div class="space-y-3">
                        <div class="bg-white/10 rounded-2xl p-3.5 flex items-center justify-between border border-white/10 hover:bg-white/15 transition">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h5 class="text-xs font-bold text-white">CIBIL Masterclass</h5>
                                    <p class="text-[10px] text-slate-300">Target 750+ score</p>
                                </div>
                            </div>
                            <span class="text-xs font-extrabold text-emerald-400">750+ Goal</span>
                        </div>

                        <div class="bg-white/10 rounded-2xl p-3.5 flex items-center justify-between border border-white/10 hover:bg-white/15 transition">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center">
                                    <i data-lucide="file-check" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h5 class="text-xs font-bold text-white">Document Checklists</h5>
                                    <p class="text-[10px] text-slate-300">Personal, Home & Business</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-blue-300">100% Ready</span>
                        </div>

                        <div class="bg-white/10 rounded-2xl p-3.5 flex items-center justify-between border border-white/10 hover:bg-white/15 transition">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center">
                                    <i data-lucide="help-circle" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <h5 class="text-xs font-bold text-white">Financial Glossary</h5>
                                    <p class="text-[10px] text-slate-300">A to Z Banking terms</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-amber-300">Instant Search</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MAIN RESOURCES CONTENT CONTAINER -->
<div id="resource-content" class="py-12 bg-[#F4F7FB]" x-data="{
    activeTab: '{{ $type }}',
    docCategory: 'personal-loan',
    searchTerm: '',
    glossarySearch: '',
    glossaryLetter: 'ALL',

    alphabet: ['ALL', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'L', 'P', 'R', 'S', 'T', 'Y'],

    glossaryItems: {{ json_encode($glossaryTerms) }},

    printableChecklist() {
        window.print();
    }
}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        <!-- SEARCH BAR & CATEGORY NAVIGATION -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-5">
            <!-- Search Bar -->
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" x-model="searchTerm" placeholder="Search guides, articles, document checklists, CIBIL tips..." class="w-full pl-10 pr-10 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#064A78] focus:ring-2 focus:ring-[#064A78]/20 text-xs sm:text-sm font-medium text-slate-900 transition">
                    <button x-show="searchTerm.length > 0" @click="searchTerm = ''" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                <div class="shrink-0 w-full sm:w-auto">
                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-4 py-3 rounded-2xl block text-center">
                        Filter Category Below
                    </span>
                </div>
            </div>

            <!-- Category Filter Tabs -->
            <div class="space-y-2 pt-2 border-t border-slate-100">
                <span class="text-[11px] font-black uppercase text-[#064A78] tracking-wider block">Browse Category</span>
                <div class="flex flex-wrap gap-2 text-xs font-bold">
                    <button @click="activeTab = 'financial-guides'" :class="{ 'bg-[#064A78] text-white shadow-sm': activeTab === 'financial-guides', 'bg-slate-100 text-slate-700 hover:bg-slate-200': activeTab !== 'financial-guides' }" class="px-4 py-2.5 rounded-xl transition flex items-center gap-1.5">
                        <i data-lucide="book-open" class="w-3.5 h-3.5"></i>
                        <span>All Guides & Articles</span>
                    </button>

                    <button @click="activeTab = 'credit-score-guide'" :class="{ 'bg-[#064A78] text-white shadow-sm': activeTab === 'credit-score-guide', 'bg-slate-100 text-slate-700 hover:bg-slate-200': activeTab !== 'credit-score-guide' }" class="px-4 py-2.5 rounded-xl transition flex items-center gap-1.5">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        <span>Credit Score & CIBIL</span>
                    </button>

                    <button @click="activeTab = 'document-checklist'" :class="{ 'bg-[#064A78] text-white shadow-sm': activeTab === 'document-checklist', 'bg-slate-100 text-slate-700 hover:bg-slate-200': activeTab !== 'document-checklist' }" class="px-4 py-2.5 rounded-xl transition flex items-center gap-1.5">
                        <i data-lucide="file-check" class="w-3.5 h-3.5"></i>
                        <span>Document Checklist Tool</span>
                    </button>

                    <button @click="activeTab = 'glossary'" :class="{ 'bg-[#064A78] text-white shadow-sm': activeTab === 'glossary', 'bg-slate-100 text-slate-700 hover:bg-slate-200': activeTab !== 'glossary' }" class="px-4 py-2.5 rounded-xl transition flex items-center gap-1.5">
                        <i data-lucide="help-circle" class="w-3.5 h-3.5"></i>
                        <span>Financial Glossary</span>
                    </button>

                    <button @click="activeTab = 'faqs'" :class="{ 'bg-[#064A78] text-white shadow-sm': activeTab === 'faqs', 'bg-slate-100 text-slate-700 hover:bg-slate-200': activeTab !== 'faqs' }" class="px-4 py-2.5 rounded-xl transition flex items-center gap-1.5">
                        <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                        <span>FAQs</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- 2. RESOURCE CATEGORY CARDS GRID -->
        <div class="space-y-4">
            <h2 class="text-xl font-black text-slate-900 flex items-center gap-2">
                <i data-lucide="grid" class="w-5 h-5 text-[#064A78]"></i>
                <span>Explore Resource Categories</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($categoriesConfig as $catKey => $cat)
                    <div @click="activeTab = '{{ $catKey }}'" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-[#064A78]/40 transition cursor-pointer group flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 group-hover:bg-[#064A78] text-[#064A78] group-hover:text-white flex items-center justify-center transition">
                                    <i data-lucide="{{ $cat['icon'] }}" class="w-5 h-5"></i>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 font-bold text-[10px] uppercase">{{ $cat['badge'] }}</span>
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-sm group-hover:text-[#F4511E] transition">{{ $cat['name'] }}</h3>
                            <p class="text-slate-500 text-xs leading-relaxed line-clamp-2">{{ $cat['desc'] }}</p>
                        </div>
                        <div class="pt-4 border-t border-slate-100 mt-4 flex items-center justify-between text-xs font-bold text-[#064A78]">
                            <span>Explore Guides</span>
                            <i data-lucide="chevron-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 3. FEATURED GUIDES & ARTICLES SECTION -->
        <div x-show="['financial-guides', 'loan-guides', 'financial-planning'].includes(activeTab)" class="space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-black text-slate-900">Featured Educational Guides</h2>
                    <p class="text-slate-500 text-xs mt-0.5">In-depth borrowing advice, interest rate analysis, and tax saving strategies.</p>
                </div>
                <span class="text-xs font-bold text-slate-500">Showing Published Articles</span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($blogs as $blog)
                    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden flex flex-col justify-between shadow-sm hover:shadow-md hover:border-[#064A78]/30 transition group">
                        <div class="p-6 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-[#064A78] font-black text-[10px] uppercase tracking-wider">
                                    {{ $blog->category->name ?? 'Financial Guide' }}
                                </span>
                                <span class="text-[11px] font-bold text-slate-400 flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3 h-3"></i>
                                    {{ max(3, ceil(str_word_count(strip_tags($blog->content)) / 200)) }} min read
                                </span>
                            </div>

                            <h3 class="text-base sm:text-lg font-black text-slate-900 leading-snug group-hover:text-[#F4511E] transition">
                                <a href="{{ route('public.blog', $blog->slug) }}">{{ $blog->title }}</a>
                            </h3>

                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-3 font-normal">
                                {{ $blog->excerpt }}
                            </p>
                        </div>

                        <div class="p-6 pt-3 border-t border-slate-100 flex justify-between items-center text-xs font-bold bg-slate-50/50">
                            <span class="text-slate-400 font-medium">Published {{ $blog->published_at ? $blog->published_at->format('M d, Y') : 'Recently' }}</span>
                            <a href="{{ route('public.blog', $blog->slug) }}" class="text-[#064A78] hover:text-[#F4511E] transition flex items-center gap-1 font-extrabold">
                                <span>Read Article</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-1 transition"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-white p-12 rounded-3xl border border-slate-200 text-center space-y-3">
                        <i data-lucide="file-question" class="w-10 h-10 text-slate-300 mx-auto"></i>
                        <h4 class="font-extrabold text-slate-700 text-base">No Articles Found</h4>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto">No guides matched your current category filter or search query. Try resetting your search.</p>
                        <button @click="searchTerm = ''; activeTab = 'financial-guides'" class="px-4 py-2 rounded-xl bg-[#064A78] text-white text-xs font-bold hover:bg-[#06345B] transition">Reset Filters</button>
                    </div>
                @endforelse
            </div>

            @if($blogs->hasPages())
                <div class="pt-4">
                    {{ $blogs->links() }}
                </div>
            @endif
        </div>

        <!-- 4. CREDIT SCORE GUIDE (CIBIL MASTERCLASS) -->
        <div x-show="activeTab === 'credit-score-guide'" class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-sm space-y-8">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-slate-100 pb-6">
                <div class="space-y-1">
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-black uppercase tracking-wider">CIBIL Masterclass</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900">Understanding CIBIL Score & Loan Approvals</h2>
                    <p class="text-slate-500 text-xs sm:text-sm">Your CIBIL credit score (300 - 900) determines whether banks approve your loan and at what interest rate.</p>
                </div>
                <a href="{{ route('public.calculators', 'loan-eligibility') }}" class="px-5 py-2.5 rounded-xl bg-[#064A78] text-white text-xs font-extrabold hover:bg-[#06345B] transition shrink-0 self-start sm:self-auto flex items-center gap-2">
                    <i data-lucide="calculator" class="w-4 h-4"></i>
                    <span>Check Loan Eligibility</span>
                </a>
            </div>

            <!-- Credit Score Ranges Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-6 rounded-2xl bg-rose-50 border border-rose-200 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-black text-rose-600">300 - 649</span>
                        <i data-lucide="alert-circle" class="w-5 h-5 text-rose-500"></i>
                    </div>
                    <h4 class="font-extrabold text-slate-900 text-xs">Poor Score / High Risk</h4>
                    <p class="text-[11px] text-slate-600 leading-relaxed">High likelihood of loan rejection. Lenders view applicant as high risk.</p>
                </div>

                <div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-black text-amber-600">650 - 699</span>
                        <i data-lucide="info" class="w-5 h-5 text-amber-500"></i>
                    </div>
                    <h4 class="font-extrabold text-slate-900 text-xs">Fair / Average</h4>
                    <p class="text-[11px] text-slate-600 leading-relaxed">Conditional loan approvals with higher interest rates and extra documentation.</p>
                </div>

                <div class="p-6 rounded-2xl bg-blue-50 border border-blue-200 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-black text-[#064A78]">700 - 749</span>
                        <i data-lucide="check-circle" class="w-5 h-5 text-[#064A78]"></i>
                    </div>
                    <h4 class="font-extrabold text-slate-900 text-xs">Good Score</h4>
                    <p class="text-[11px] text-slate-600 leading-relaxed">Standard loan approvals across top banks with regular market interest rates.</p>
                </div>

                <div class="p-6 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-black text-emerald-600">750 - 900</span>
                        <i data-lucide="award" class="w-5 h-5 text-emerald-600"></i>
                    </div>
                    <h4 class="font-extrabold text-slate-900 text-xs">Excellent / Prime</h4>
                    <p class="text-[11px] text-slate-600 leading-relaxed">Instant pre-approved offers, lowest interest rates, and zero processing fee discounts.</p>
                </div>
            </div>

            <!-- 5 Actionable Tips -->
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                    <i data-lucide="sparkles" class="w-5 h-5 text-[#F4511E]"></i>
                    <span>5 Proven Ways to Improve Your Credit Score</span>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-xs">1</div>
                        <div>
                            <h5 class="font-bold text-slate-900 text-xs">Pay EMIs & Card Bills Before Due Date</h5>
                            <p class="text-[11px] text-slate-600 mt-0.5">Set up standing auto-debit instructions. Timely payments account for 35% of your score.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-xs">2</div>
                        <div>
                            <h5 class="font-bold text-slate-900 text-xs">Keep Credit Utilization Below 30%</h5>
                            <p class="text-[11px] text-slate-600 mt-0.5">Do not max out revolving credit limits. High utilization signals financial dependency.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-xs">3</div>
                        <div>
                            <h5 class="font-bold text-slate-900 text-xs">Avoid Frequent Hard Enquiries</h5>
                            <p class="text-[11px] text-slate-600 mt-0.5">Applying for multiple loans simultaneously creates multiple hard enquiries on your report.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 font-bold text-xs">4</div>
                        <div>
                            <h5 class="font-bold text-slate-900 text-xs">Maintain Vintage Credit Accounts</h5>
                            <p class="text-[11px] text-slate-600 mt-0.5">Retain your oldest active credit accounts. Older accounts lengthen your average credit history vintage.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. INTERACTIVE DOCUMENT CHECKLIST TOOL -->
        <div x-show="activeTab === 'document-checklist'" class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-slate-100 pb-6">
                <div>
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-[#064A78] text-[11px] font-black uppercase tracking-wider">Interactive Tool</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">Loan Document Checklist</h2>
                    <p class="text-slate-500 text-xs sm:text-sm">Verify required documents before submitting your loan application to ensure fast disbursal.</p>
                </div>
                <button @click="printableChecklist()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-bold text-xs hover:bg-slate-50 transition flex items-center gap-2 shrink-0 self-start sm:self-auto">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Print Checklist</span>
                </button>
            </div>

            <!-- Loan Category Selector Tabs -->
            <div class="flex flex-wrap gap-2 text-xs font-bold">
                @foreach($documentChecklist as $docKey => $docData)
                    <button @click="docCategory = '{{ $docKey }}'" :class="{ 'bg-[#064A78] text-white shadow-sm': docCategory === '{{ $docKey }}', 'bg-slate-100 text-slate-700 hover:bg-slate-200': docCategory !== '{{ $docKey }}' }" class="px-4 py-2.5 rounded-xl transition">
                        {{ $docData['title'] }}
                    </button>
                @endforeach
            </div>

            <!-- Render Active Checklist Groups -->
            @foreach($documentChecklist as $docKey => $docData)
                <div x-show="docCategory === '{{ $docKey }}'" class="space-y-6 pt-2">
                    <p class="text-xs text-slate-600 font-medium bg-blue-50/60 p-3.5 rounded-xl border border-blue-100 flex items-center gap-2">
                        <i data-lucide="info" class="w-4 h-4 text-[#064A78] shrink-0"></i>
                        <span>{{ $docData['subtitle'] }}</span>
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($docData['groups'] as $group)
                            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200/80 space-y-4">
                                <h4 class="font-extrabold text-[#064A78] text-xs sm:text-sm flex items-center gap-2 pb-2 border-b border-slate-200">
                                    <i data-lucide="{{ $group['icon'] }}" class="w-4 h-4 text-[#F4511E]"></i>
                                    <span>{{ $group['name'] }}</span>
                                </h4>

                                <ul class="space-y-3">
                                    @foreach($group['items'] as $item)
                                        <li class="flex items-start gap-2.5 text-xs text-slate-700 font-medium">
                                            <input type="checkbox" class="mt-0.5 rounded text-[#064A78] focus:ring-[#064A78] w-4 h-4 cursor-pointer shrink-0">
                                            <div class="space-y-0.5">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="font-extrabold text-slate-900">{{ $item['label'] }}</span>
                                                    @if($item['required'])
                                                        <span class="text-[9px] font-black text-rose-600 uppercase bg-rose-50 px-1.5 py-0.5 rounded">Mandatory</span>
                                                    @endif
                                                </div>
                                                <p class="text-[11px] text-slate-500 leading-tight">{{ $item['desc'] }}</p>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <!-- 6. FINANCIAL GLOSSARY (A TO Z) -->
        <div x-show="activeTab === 'glossary'" class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-slate-100 pb-6">
                <div>
                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-black uppercase tracking-wider">A to Z Dictionary</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">Financial Glossary</h2>
                    <p class="text-slate-500 text-xs sm:text-sm">Clear, jargon-free explanations of banking terms, interest formulas, and credit definitions.</p>
                </div>

                <input type="text" x-model="glossarySearch" placeholder="Search terms (e.g. EMI, FOIR, CIBIL)..." class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium w-full sm:w-72 bg-slate-50 focus:bg-white focus:border-[#064A78]">
            </div>

            <!-- Alphabet Quick Selector Bar -->
            <div class="flex flex-wrap gap-1.5 pt-1">
                <template x-for="let in alphabet" :key="let">
                    <button @click="glossaryLetter = let" :class="{ 'bg-[#064A78] text-white': glossaryLetter === let, 'bg-slate-100 text-slate-700 hover:bg-slate-200': glossaryLetter !== let }" class="w-8 h-8 rounded-lg text-xs font-bold transition flex items-center justify-center" x-text="let"></button>
                </template>
            </div>

            <!-- Glossary Terms Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <template x-for="item in glossaryItems.filter(i => {
                    const matchSearch = i.term.toLowerCase().includes(glossarySearch.toLowerCase()) || i.def.toLowerCase().includes(glossarySearch.toLowerCase());
                    const matchLetter = glossaryLetter === 'ALL' || i.term.startsWith(glossaryLetter);
                    return matchSearch && matchLetter;
                })" :key="item.term">
                    <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-2 hover:bg-white hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <h4 class="font-black text-[#064A78] text-sm sm:text-base" x-text="item.term"></h4>
                            <span class="px-2.5 py-0.5 rounded-full bg-slate-200/80 text-slate-700 font-bold text-[10px] uppercase" x-text="item.cat"></span>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed" x-text="item.def"></p>
                    </div>
                </template>
            </div>
        </div>

        <!-- 7. FAQS SECTION -->
        <div x-show="activeTab === 'faqs'">
            @include('partials.faq-section')
        </div>

        <!-- 8. HELPFUL PRE-FOOTER CTA PANEL -->
        <div class="bg-[#EAF3FB] border border-[#064A78]/20 rounded-3xl p-8 sm:p-10 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
            <div class="space-y-2 text-center md:text-left">
                <span class="px-3 py-1 rounded-full bg-[#064A78]/10 text-[#064A78] text-[11px] font-black uppercase tracking-wider">Ready to Proceed?</span>
                <h3 class="text-xl sm:text-2xl font-black text-[#06345B]">Estimate Your Monthly EMI or Check Loan Eligibility</h3>
                <p class="text-slate-600 text-xs sm:text-sm max-w-xl">Use our suite of 19+ financial calculators to compare repayment options before submitting your application.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('public.calculators') }}" class="px-6 py-3 rounded-xl bg-[#064A78] hover:bg-[#06345B] text-white font-extrabold text-xs shadow-md transition flex items-center gap-2">
                    <i data-lucide="calculator" class="w-4 h-4"></i>
                    <span>All Calculators</span>
                </a>
                <a href="{{ route('public.contact') }}" class="px-6 py-3 rounded-xl bg-white border border-[#064A78]/30 hover:bg-slate-50 text-[#064A78] font-bold text-xs transition flex items-center gap-2">
                    <i data-lucide="phone" class="w-4 h-4"></i>
                    <span>Talk to Advisor</span>
                </a>
            </div>
        </div>

    </div>
</div>

@endsection
