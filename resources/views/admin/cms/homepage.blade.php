@extends('layouts.portal')

@section('portal_title', 'Homepage CMS Editor - FINDEAL Admin')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'Complete Homepage Content Management System')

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
<div class="space-y-6" x-data="{ activeTab: 'hero' }">
    
    <!-- Sub-Navigation Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-[#F4511E] uppercase tracking-wider mb-1">
                <a href="{{ route('admin.cms') }}" class="hover:underline text-[#064A78]">Website CMS</a> / Homepage Manager
            </div>
            <h2 class="text-2xl font-black text-[#172B45]">Homepage Comprehensive Section Editor</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Control all 14 homepage sections live without modifying code.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-[#064A78]/10 text-[#064A78] hover:bg-[#064A78]/20 font-extrabold text-xs flex items-center gap-1.5 transition">
                <i data-lucide="external-link" class="w-4 h-4"></i> View Public Homepage
            </a>
        </div>
    </div>

    <!-- Section Navigation Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-slate-200 no-scrollbar">
        <button @click="activeTab = 'hero'" :class="activeTab === 'hero' ? 'bg-[#06345B] text-white font-bold' : 'bg-white text-[#172B45] hover:bg-slate-100 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shrink-0 border border-slate-200 transition">
            <i data-lucide="sparkles" class="w-4 h-4 text-[#F4511E]"></i> 1. Hero & Trust Cards
        </button>
        <button @click="activeTab = 'form'" :class="activeTab === 'form' ? 'bg-[#06345B] text-white font-bold' : 'bg-white text-[#172B45] hover:bg-slate-100 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shrink-0 border border-slate-200 transition">
            <i data-lucide="clipboard-check" class="w-4 h-4 text-[#064A78]"></i> 2. Lead Form
        </button>
        <button @click="activeTab = 'strip'" :class="activeTab === 'strip' ? 'bg-[#06345B] text-white font-bold' : 'bg-white text-[#172B45] hover:bg-slate-100 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shrink-0 border border-slate-200 transition">
            <i data-lucide="layers" class="w-4 h-4 text-[#064A78]"></i> 3. Categories Strip
        </button>
        <button @click="activeTab = 'products'" :class="activeTab === 'products' ? 'bg-[#06345B] text-white font-bold' : 'bg-white text-[#172B45] hover:bg-slate-100 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shrink-0 border border-slate-200 transition">
            <i data-lucide="package" class="w-4 h-4 text-[#F4511E]"></i> 4. Popular Products
        </button>
        <button @click="activeTab = 'compare'" :class="activeTab === 'compare' ? 'bg-[#06345B] text-white font-bold' : 'bg-white text-[#172B45] hover:bg-slate-100 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shrink-0 border border-slate-200 transition">
            <i data-lucide="git-compare" class="w-4 h-4 text-[#064A78]"></i> 5. Compare Rates
        </button>
        <button @click="activeTab = 'calculators'" :class="activeTab === 'calculators' ? 'bg-[#06345B] text-white font-bold' : 'bg-white text-[#172B45] hover:bg-slate-100 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shrink-0 border border-slate-200 transition">
            <i data-lucide="calculator" class="w-4 h-4 text-[#064A78]"></i> 6. Calculators
        </button>
        <button @click="activeTab = 'whyus'" :class="activeTab === 'whyus' ? 'bg-[#06345B] text-white font-bold' : 'bg-white text-[#172B45] hover:bg-slate-100 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shrink-0 border border-slate-200 transition">
            <i data-lucide="shield-check" class="w-4 h-4 text-[#F4511E]"></i> 7. Why Choose Us
        </button>
        <button @click="activeTab = 'howitworks'" :class="activeTab === 'howitworks' ? 'bg-[#06345B] text-white font-bold' : 'bg-white text-[#172B45] hover:bg-slate-100 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shrink-0 border border-slate-200 transition">
            <i data-lucide="list-checks" class="w-4 h-4 text-[#064A78]"></i> 8. Process Steps
        </button>
        <button @click="activeTab = 'partners'" :class="activeTab === 'partners' ? 'bg-[#06345B] text-white font-bold' : 'bg-white text-[#172B45] hover:bg-slate-100 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shrink-0 border border-slate-200 transition">
            <i data-lucide="building-2" class="w-4 h-4 text-[#064A78]"></i> 9. Lenders Logos
        </button>
        <button @click="activeTab = 'testimonials'" :class="activeTab === 'testimonials' ? 'bg-[#06345B] text-white font-bold' : 'bg-white text-[#172B45] hover:bg-slate-100 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shrink-0 border border-slate-200 transition">
            <i data-lucide="star" class="w-4 h-4 text-[#F4511E]"></i> 10. Testimonials
        </button>
        <button @click="activeTab = 'partnercta'" :class="activeTab === 'partnercta' ? 'bg-[#06345B] text-white font-bold' : 'bg-white text-[#172B45] hover:bg-slate-100 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shrink-0 border border-slate-200 transition">
            <i data-lucide="handshake" class="w-4 h-4 text-[#F4511E]"></i> 11. Partner CTA
        </button>
        <button @click="activeTab = 'footercta'" :class="activeTab === 'footercta' ? 'bg-[#06345B] text-white font-bold' : 'bg-white text-[#172B45] hover:bg-slate-100 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 shrink-0 border border-slate-200 transition">
            <i data-lucide="flag" class="w-4 h-4 text-[#064A78]"></i> 12. Pre-Footer Banner
        </button>
    </div>

    <!-- MAIN FORM -->
    <form action="{{ route('admin.cms.homepage.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- TAB 1: HERO & TRUST CARDS -->
        <div x-show="activeTab === 'hero'" class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="sparkles" class="w-5 h-5 text-[#F4511E]"></i> Hero Section & 4 Compact Trust Cards
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Eyebrow Overline Text</label>
                    <input type="text" name="sections[hero_eyebrow]" value="{{ $sections['hero_eyebrow'] ?? 'YOUR TRUSTED FINANCIAL PARTNER' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Headline Line 1 (Dark Navy)</label>
                        <input type="text" name="sections[main_heading_l1]" value="{{ $sections['main_heading_l1'] ?? 'Find the Right' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-black bg-white text-[#06345B]">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Headline Line 2 (Orange Accent)</label>
                        <input type="text" name="sections[main_heading_l2]" value="{{ $sections['main_heading_l2'] ?? 'Financial Solution' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-black bg-white text-[#F4511E]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Supporting Paragraph</label>
                    <textarea name="sections[subtitle]" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white text-[#172B45]">{{ $sections['subtitle'] ?? 'Compare loans, credit cards and insurance from multiple lenders — all in one place.' }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Hero Image File Upload / Media Path</label>
                    <div class="flex items-center gap-4">
                        <input type="file" name="hero_image" accept="image/*" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold bg-slate-50 text-[#172B45]">
                    </div>
                    @if(!empty($sections['hero_image']))
                        <p class="text-xs text-slate-500 mt-1">Active Hero Image: <span class="font-mono text-[#064A78]">{{ $sections['hero_image'] }}</span></p>
                    @endif
                </div>

                <!-- 4 Trust Feature Cards -->
                <h4 class="font-extrabold text-[#172B45] text-sm pt-4 border-t border-slate-100">4 Compact Hero Trust Feature Cards</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-4 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-2">
                        <span class="text-[10px] font-black text-[#F4511E] uppercase">Card 1</span>
                        <input type="text" name="sections[hero_card1_title]" value="{{ $sections['hero_card1_title'] ?? 'Multiple Lenders' }}" placeholder="Title" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold bg-white">
                        <input type="text" name="sections[hero_card1_sub]" value="{{ $sections['hero_card1_sub'] ?? 'Best offers for you' }}" placeholder="Subtitle" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-[11px] font-semibold bg-white">
                    </div>

                    <div class="p-4 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-2">
                        <span class="text-[10px] font-black text-[#F4511E] uppercase">Card 2</span>
                        <input type="text" name="sections[hero_card2_title]" value="{{ $sections['hero_card2_title'] ?? 'Simple Process' }}" placeholder="Title" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold bg-white">
                        <input type="text" name="sections[hero_card2_sub]" value="{{ $sections['hero_card2_sub'] ?? 'Hassle-free app' }}" placeholder="Subtitle" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-[11px] font-semibold bg-white">
                    </div>

                    <div class="p-4 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-2">
                        <span class="text-[10px] font-black text-[#F4511E] uppercase">Card 3</span>
                        <input type="text" name="sections[hero_card3_title]" value="{{ $sections['hero_card3_title'] ?? 'Expert Support' }}" placeholder="Title" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold bg-white">
                        <input type="text" name="sections[hero_card3_sub]" value="{{ $sections['hero_card3_sub'] ?? 'Dedicated assist' }}" placeholder="Subtitle" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-[11px] font-semibold bg-white">
                    </div>

                    <div class="p-4 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-2">
                        <span class="text-[10px] font-black text-[#F4511E] uppercase">Card 4</span>
                        <input type="text" name="sections[hero_card4_title]" value="{{ $sections['hero_card4_title'] ?? 'Safe & Secure' }}" placeholder="Title" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold bg-white">
                        <input type="text" name="sections[hero_card4_sub]" value="{{ $sections['hero_card4_sub'] ?? 'Data protected' }}" placeholder="Subtitle" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-[11px] font-semibold bg-white">
                    </div>
                </div>

                <!-- Floating Trust Badge -->
                <h4 class="font-extrabold text-[#172B45] text-sm pt-4 border-t border-slate-100">Floating Hero Photo Badge</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Badge Title</label>
                        <input type="text" name="sections[hero_badge_title]" value="{{ $sections['hero_badge_title'] ?? 'Trusted by thousands' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-bold bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Badge Subtitle</label>
                        <input type="text" name="sections[hero_badge_sub]" value="{{ $sections['hero_badge_sub'] ?? 'for a better financial future' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: LEAD FORM SETTINGS -->
        <div x-show="activeTab === 'form'" class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="clipboard-check" class="w-5 h-5 text-[#064A78]"></i> Hero Floating Eligibility Lead Form
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Submit Button Label</label>
                    <input type="text" name="sections[form_btn_text]" value="{{ $sections['form_btn_text'] ?? 'Check Eligibility' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-extrabold bg-white">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Form Checkmark 1</label>
                        <input type="text" name="sections[form_check1]" value="{{ $sections['form_check1'] ?? 'Quick & Easy Application' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Form Checkmark 2</label>
                        <input type="text" name="sections[form_check2]" value="{{ $sections['form_check2'] ?? 'Compare Multiple Lenders' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Form Checkmark 3</label>
                        <input type="text" name="sections[form_check3]" value="{{ $sections['form_check3'] ?? '100% Secure & Confidential' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: POPULAR FINANCIAL PRODUCTS -->
        <div x-show="activeTab === 'products'" class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="package" class="w-5 h-5 text-[#F4511E]"></i> Popular Financial Products Cards
            </h3>

            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Section Title</label>
                        <input type="text" name="sections[products_title]" value="{{ $sections['products_title'] ?? 'Popular Financial Products' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-black bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Section Subtitle</label>
                        <input type="text" name="sections[products_sub]" value="{{ $sections['products_sub'] ?? 'Explore our most sought-after financial solutions from leading institutions.' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4">
                    <!-- Product 1 -->
                    <div class="p-5 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-3">
                        <h4 class="font-extrabold text-[#06345B] text-sm">Product Card 1 (Personal Loan)</h4>
                        <input type="text" name="sections[p1_title]" value="{{ $sections['p1_title'] ?? 'Personal Loan' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                        <input type="text" name="sections[p1_b1]" value="{{ $sections['p1_b1'] ?? 'Loan up to ₹40 Lakhs' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <input type="text" name="sections[p1_b2]" value="{{ $sections['p1_b2'] ?? 'Starting 10.50% p.a.*' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <input type="text" name="sections[p1_b3]" value="{{ $sections['p1_b3'] ?? 'Tenure 12 - 60 Months' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>

                    <!-- Product 2 -->
                    <div class="p-5 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-3">
                        <h4 class="font-extrabold text-[#06345B] text-sm">Product Card 2 (Home Loan)</h4>
                        <input type="text" name="sections[p2_title]" value="{{ $sections['p2_title'] ?? 'Home Loan' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                        <input type="text" name="sections[p2_b1]" value="{{ $sections['p2_b1'] ?? 'Loan up to ₹5 Crores' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <input type="text" name="sections[p2_b2]" value="{{ $sections['p2_b2'] ?? 'Starting 8.50% p.a.*' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <input type="text" name="sections[p2_b3]" value="{{ $sections['p2_b3'] ?? 'Tenure 5 - 30 Years' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>

                    <!-- Product 3 -->
                    <div class="p-5 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-3">
                        <h4 class="font-extrabold text-[#06345B] text-sm">Product Card 3 (Business Loan)</h4>
                        <input type="text" name="sections[p3_title]" value="{{ $sections['p3_title'] ?? 'Business Loan' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                        <input type="text" name="sections[p3_b1]" value="{{ $sections['p3_b1'] ?? 'Loan up to ₹1 Crore' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <input type="text" name="sections[p3_b2]" value="{{ $sections['p3_b2'] ?? 'Starting 11.00% p.a.*' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <input type="text" name="sections[p3_b3]" value="{{ $sections['p3_b3'] ?? 'Tenure 12 - 60 Months' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>

                    <!-- Product 4 -->
                    <div class="p-5 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-3">
                        <h4 class="font-extrabold text-[#06345B] text-sm">Product Card 4 (Credit Cards)</h4>
                        <input type="text" name="sections[p4_title]" value="{{ $sections['p4_title'] ?? 'Credit Cards' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                        <input type="text" name="sections[p4_b1]" value="{{ $sections['p4_b1'] ?? 'Lifetime Free Cards' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <input type="text" name="sections[p4_b2]" value="{{ $sections['p4_b2'] ?? 'Reward Points & Cashback' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <input type="text" name="sections[p4_b3]" value="{{ $sections['p4_b3'] ?? 'Exclusive Lifestyle Perks' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 7: WHY CHOOSE FINDEAL -->
        <div x-show="activeTab === 'whyus'" class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="shield-check" class="w-5 h-5 text-[#F4511E]"></i> Why Choose FINDEAL Section
            </h3>

            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Section Title</label>
                        <input type="text" name="sections[why_title]" value="{{ $sections['why_title'] ?? 'Why Choose FINDEAL' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-black bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Section Subtitle</label>
                        <input type="text" name="sections[why_sub]" value="{{ $sections['why_sub'] ?? 'Your Financial Growth Partner for simpler, faster and reliable solutions.' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
                    <div class="p-4 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-2">
                        <span class="text-[10px] font-black text-[#F4511E] uppercase">Feature 1</span>
                        <input type="text" name="sections[why_f1_t]" value="{{ $sections['why_f1_t'] ?? 'Wide Range of Options' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                        <input type="text" name="sections[why_f1_d]" value="{{ $sections['why_f1_d'] ?? 'Multiple lenders in one place for easy comparison.' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-[11px]">
                    </div>

                    <div class="p-4 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-2">
                        <span class="text-[10px] font-black text-[#F4511E] uppercase">Feature 2</span>
                        <input type="text" name="sections[why_f2_t]" value="{{ $sections['why_f2_t'] ?? 'Expert Guidance' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                        <input type="text" name="sections[why_f2_d]" value="{{ $sections['why_f2_d'] ?? 'Personalized support throughout your application.' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-[11px]">
                    </div>

                    <div class="p-4 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-2">
                        <span class="text-[10px] font-black text-[#F4511E] uppercase">Feature 3</span>
                        <input type="text" name="sections[why_f3_t]" value="{{ $sections['why_f3_t'] ?? '100% Secure' }}" class="w-full px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                        <input type="text" name="sections[why_f3_d]" value="{{ $sections['why_f3_d'] ?? 'Your data is protected with bank-grade security.' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-[11px]">
                    </div>

                    <div class="p-4 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-2">
                        <span class="text-[10px] font-black text-[#F4511E] uppercase">Feature 4</span>
                        <input type="text" name="sections[why_f4_t]" value="{{ $sections['why_f4_t'] ?? 'Quick & Easy Process' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                        <input type="text" name="sections[why_f4_d]" value="{{ $sections['why_f4_d'] ?? 'Hassle-free digital application and tracking.' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-[11px]">
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 8: HOW FINDEAL WORKS -->
        <div x-show="activeTab === 'howitworks'" class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="list-checks" class="w-5 h-5 text-[#064A78]"></i> How FINDEAL Works (4-Step Process)
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-4 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-2">
                    <span class="text-[10px] font-black text-[#F4511E]">Step 01</span>
                    <input type="text" name="sections[step1_t]" value="{{ $sections['step1_t'] ?? 'Choose Product' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                    <input type="text" name="sections[step1_d]" value="{{ $sections['step1_d'] ?? 'Select your loan or financial product.' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-[11px]">
                </div>

                <div class="p-4 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-2">
                    <span class="text-[10px] font-black text-[#F4511E]">Step 02</span>
                    <input type="text" name="sections[step2_t]" value="{{ $sections['step2_t'] ?? 'Check Eligibility' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                    <input type="text" name="sections[step2_d]" value="{{ $sections['step2_d'] ?? 'Fill in basic details to check eligibility.' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-[11px]">
                </div>

                <div class="p-4 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-2">
                    <span class="text-[10px] font-black text-[#F4511E]">Step 03</span>
                    <input type="text" name="sections[step3_t]" value="{{ $sections['step3_t'] ?? 'Compare Offers' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                    <input type="text" name="sections[step3_d]" value="{{ $sections['step3_d'] ?? 'Review available financial options.' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-[11px]">
                </div>

                <div class="p-4 bg-[#F4F7FB] rounded-2xl border border-slate-200 space-y-2">
                    <span class="text-[10px] font-black text-[#F4511E]">Step 04</span>
                    <input type="text" name="sections[step4_t]" value="{{ $sections['step4_t'] ?? 'Apply & Get Assistance' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold">
                    <input type="text" name="sections[step4_d]" value="{{ $sections['step4_d'] ?? 'Complete your application with support.' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-[11px]">
                </div>
            </div>
        </div>

        <!-- TAB 11: PARTNER WITH FINDEAL CTA -->
        <div x-show="activeTab === 'partnercta'" class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="handshake" class="w-5 h-5 text-[#F4511E]"></i> Partner With FINDEAL CTA Banner
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Banner Headline</label>
                    <input type="text" name="sections[partner_title]" value="{{ $sections['partner_title'] ?? 'Grow Your Business with FINDEAL' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-black bg-white">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Banner Description</label>
                    <textarea name="sections[partner_desc]" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold bg-white">{{ $sections['partner_desc'] ?? 'Join our financial distribution network and grow your opportunities as a DSA, financial advisor, or loan agent with transparent payouts.' }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Primary CTA Label</label>
                        <input type="text" name="sections[partner_cta1]" value="{{ $sections['partner_cta1'] ?? 'Partner With Us' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-bold bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Secondary CTA Label</label>
                        <input type="text" name="sections[partner_cta2]" value="{{ $sections['partner_cta2'] ?? 'Learn More' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-bold bg-white">
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 12: PRE-FOOTER BANNER -->
        <div x-show="activeTab === 'footercta'" class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <h3 class="text-lg font-extrabold text-[#172B45] border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="flag" class="w-5 h-5 text-[#064A78]"></i> Premium Pre-Footer CTA Banner
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Pre-Footer Headline</label>
                    <input type="text" name="sections[footer_cta_title]" value="{{ $sections['footer_cta_title'] ?? 'Ready to Find the Right Financial Solution?' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-black bg-white">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#172B45] uppercase mb-1">Pre-Footer Subtitle</label>
                    <textarea name="sections[footer_cta_sub]" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold bg-white">{{ $sections['footer_cta_sub'] ?? 'Explore financial products, compare available options and take the next step with confidence.' }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Primary Button Text</label>
                        <input type="text" name="sections[footer_cta_btn1]" value="{{ $sections['footer_cta_btn1'] ?? 'Explore Products' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-bold bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Secondary Button Text</label>
                        <input type="text" name="sections[footer_cta_btn2]" value="{{ $sections['footer_cta_btn2'] ?? 'Contact FINDEAL' }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-bold bg-white">
                    </div>
                </div>
            </div>
        </div>

        <!-- STICKY SAVE ACTION BAR -->
        <div class="sticky bottom-6 bg-[#06345B] text-white p-4 rounded-2xl shadow-xl flex justify-between items-center z-40 border border-[#064A78]">
            <span class="text-xs text-slate-200 font-bold px-2">Ready to publish changes to the Live Homepage?</span>
            <div class="flex items-center gap-3">
                <button type="submit" class="px-8 py-3 rounded-xl bg-[#F4511E] hover:bg-orange-600 text-white font-black text-xs uppercase tracking-wider shadow-md transition-all flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Save & Publish Homepage Content
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
