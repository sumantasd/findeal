@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Our Team - FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Meet the team and organizational pillars driving FINDEAL\'s mission to make financial information and tools accessible.')
@if(!empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')

<!-- 1. HERO SECTION -->
<div class="bg-[#F4F8FC] pt-8 pb-16 relative overflow-hidden">
    <!-- Background Accents -->
    <div class="absolute top-10 right-10 opacity-30 pointer-events-none hidden lg:block">
        <div class="grid grid-cols-6 gap-2">
            <template x-for="i in 24">
                <div class="w-1.5 h-1.5 rounded-full bg-[#F4511E]"></div>
            </template>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#064A78] transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('public.about-us') }}" class="hover:text-[#064A78] transition">Company</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-[#F4511E] font-bold">Our Team</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Column -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2">
                    <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">THE PEOPLE BEHIND FINDEAL</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#06345B] leading-[1.15] tracking-tight">
                    @if(!empty($sections['main_heading']))
                        {{ $sections['main_heading'] }}
                    @else
                        Meet the People Behind <span class="text-[#F4511E]">FINDEAL</span>
                    @endif
                </h1>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal max-w-2xl">
                    {{ $sections['subtitle'] ?? 'Discover the people and collaborative efforts behind our mission to make financial information and digital experiences more accessible.' }}
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('public.contact') }}" class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md shadow-orange-500/20 transition-all flex items-center gap-2 group">
                        <span>Contact Our Team</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                    </a>
                    <a href="{{ route('public.calculators') }}" class="px-6 py-3.5 rounded-full bg-white hover:bg-slate-50 text-[#06345B] border border-slate-300 font-extrabold text-xs sm:text-sm shadow-xs transition flex items-center gap-2">
                        <i data-lucide="calculator" class="w-4 h-4 text-[#064A78]"></i>
                        <span>Explore FINDEAL</span>
                    </a>
                </div>
            </div>

            <!-- Right Column Visual Image -->
            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl overflow-hidden shadow-xl border-4 border-white relative">
                    <img src="{{ asset('images/findeal_about_team.jpg') }}" alt="FINDEAL Team Collaboration" class="w-full h-auto object-cover max-h-[420px]">
                    <div class="absolute bottom-4 left-4 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-md border border-slate-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#064A78] text-white flex items-center justify-center shrink-0">
                            <i data-lucide="users" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-900">Collaborative Culture</h4>
                            <p class="text-[10px] text-slate-500 font-medium">User-Centric Innovation</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. TEAM INTRODUCTION SECTION -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Column: Visual Image -->
            <div class="lg:col-span-5">
                <div class="rounded-3xl overflow-hidden shadow-lg border-4 border-slate-100">
                    <img src="{{ asset('images/findeal_hero_people.jpg') }}" alt="Working Together at FINDEAL" class="w-full h-auto object-cover max-h-[380px]">
                </div>
            </div>

            <!-- Right Column: Content -->
            <div class="lg:col-span-7 space-y-5">
                <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">OUR APPROACH</span>

                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">
                    Working Together Towards a <span class="text-[#F4511E]">Shared Vision</span>
                </h2>

                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Behind FINDEAL is a multidisciplinary team combining expertise in financial technology, credit research, partner relations, and software engineering. We are united by a common commitment: making financial product information clear, intuitive, and accessible for everyone.
                </p>

                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    By bringing together user-focused designers, data analysts, and financial content specialists, we continuously refine our platform so borrowers can easily calculate EMIs, evaluate affordability, and understand documentation requirements before borrowing.
                </p>

                <div class="p-4 rounded-2xl bg-[#F4F8FC] border border-slate-200 text-xs text-slate-700 leading-relaxed font-medium">
                    <strong class="text-[#064A78] font-bold block mb-1">User-Focused Excellence:</strong>
                    Our team focuses on product clarity, algorithmic accuracy, and transparent information presentation. We do not provide personalized investment advice or direct lending.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. TEAM ORGANIZATIONAL PILLARS -->
<div class="py-16 bg-[#F4F8FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">OUR DEPARTMENTS</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Platform Functional Pillars</h2>
            <p class="text-slate-600 text-xs sm:text-sm">The specialized divisions ensuring smooth platform operations, credit research, and partner support.</p>
        </div>

        <!-- 4 Team Member / Pillar Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card 1 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-4 hover:shadow-md transition">
                <div class="w-20 h-20 rounded-full bg-[#06345B] text-white flex items-center justify-center text-xl font-black mx-auto shadow-md">
                    EL
                </div>
                <div class="space-y-1">
                    <h3 class="font-black text-[#06345B] text-base">Executive Leadership</h3>
                    <p class="text-xs text-[#F4511E] font-extrabold">Strategic Planning & Growth</p>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">Overseeing FINDEAL's platform expansion, partner ecosystem, and digital experience development.</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-4 hover:shadow-md transition">
                <div class="w-20 h-20 rounded-full bg-[#F4511E] text-white flex items-center justify-center text-xl font-black mx-auto shadow-md">
                    CR
                </div>
                <div class="space-y-1">
                    <h3 class="font-black text-[#06345B] text-base">Credit Risk Operations</h3>
                    <p class="text-xs text-[#064A78] font-extrabold">Underwriting & Governance</p>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">Ensuring transparent product analysis, regulatory compliance, and institutional bank integration integrity.</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-4 hover:shadow-md transition">
                <div class="w-20 h-20 rounded-full bg-[#064A78] text-white flex items-center justify-center text-xl font-black mx-auto shadow-md">
                    PR
                </div>
                <div class="space-y-1">
                    <h3 class="font-black text-[#06345B] text-base">Partner Relationship Network</h3>
                    <p class="text-xs text-emerald-600 font-extrabold">Advisory & Partner Support</p>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">Empowering our nationwide network of FINDEAL Partners and advisors with real-time lead tracking and payouts.</p>
            </div>

            <!-- Card 4 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-4 hover:shadow-md transition">
                <div class="w-20 h-20 rounded-full bg-slate-800 text-white flex items-center justify-center text-xl font-black mx-auto shadow-md">
                    PT
                </div>
                <div class="space-y-1">
                    <h3 class="font-black text-[#06345B] text-base">Product & Technology</h3>
                    <p class="text-xs text-purple-600 font-extrabold">Digital Platform & UX</p>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">Building intuitive calculation algorithms, responsive interfaces, and accessible financial tools.</p>
            </div>
        </div>
    </div>
</div>

<!-- 4. COLLABORATION & VALUES -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">OUR CULTURE</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Collaboration & Values</h2>
            <p class="text-slate-600 text-xs sm:text-sm">Principles that unite our team across product design, credit research, and partner support.</p>
        </div>

        <!-- 4 Values Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- 1. Collaboration -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-[#064A78]/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-[#064A78] flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Collaboration</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Working together across technology, credit research, and partner relations to build a cohesive platform.</p>
            </div>

            <!-- 2. User-Focused Thinking -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-[#F4511E]/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#F4511E] flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="user-check" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">User-Focused Thinking</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Putting the needs of borrowers first by designing clean tools, transparent guides, and simple workflows.</p>
            </div>

            <!-- 3. Responsible Financial Awareness -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-emerald-500/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="scale" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Responsible Awareness</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Promoting financial literacy, debt-to-income awareness, and informed decision-making before borrowing.</p>
            </div>

            <!-- 4. Continuous Improvement -->
            <div class="p-6 rounded-3xl border border-slate-200/80 bg-white hover:border-purple-500/40 hover:shadow-md transition space-y-3 group">
                <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center group-hover:scale-105 transition shadow-xs">
                    <i data-lucide="trending-up" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Continuous Improvement</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Iterating on our software, calculators, and educational content to maintain high platform standards.</p>
            </div>
        </div>
    </div>
</div>

<!-- 5. FINAL CTA BANNER -->
<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#EAF3FB] border border-[#064A78]/20 rounded-3xl p-8 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-8 shadow-xs">
            <!-- Left Content -->
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 rounded-2xl bg-white text-[#064A78] shadow-md flex items-center justify-center shrink-0 border border-blue-100">
                    <i data-lucide="sparkles" class="w-8 h-8 text-[#064A78]"></i>
                </div>
                <div class="space-y-1">
                    <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">GET IN TOUCH</span>
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-black text-[#06345B]">Let's Build Better Financial Experiences Together</h3>
                    <p class="text-slate-600 text-xs sm:text-sm max-w-xl">Have a question or want to connect with FINDEAL? Get in touch with our team.</p>
                </div>
            </div>

            <!-- Right Buttons -->
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('public.contact') }}" class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md transition flex items-center gap-2 group">
                    <span>Contact Us</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                </a>
                <a href="{{ route('public.calculators') }}" class="px-6 py-3.5 rounded-full bg-white border border-[#064A78]/30 hover:bg-slate-50 text-[#064A78] font-extrabold text-xs sm:text-sm transition">
                    Explore FINDEAL
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
