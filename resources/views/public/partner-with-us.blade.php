@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Partner With Us - Build Better Financial Opportunities | FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Explore partnership opportunities with FINDEAL for financial institutions, FINDEAL Partners, distribution networks, and technology integrators.')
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
            <span class="text-[#F4511E] font-bold">Partner With Us</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">COLLABORATION & GROWTH</span>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#06345B] leading-[1.15] tracking-tight">
                    @if(!empty($sections['main_heading']))
                        {{ $sections['main_heading'] }}
                    @else
                        Let’s Build Better Financial <span class="text-[#F4511E]">Opportunities Together</span>
                    @endif
                </h1>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal max-w-2xl">
                    {{ $sections['subtitle'] ?? 'FINDEAL collaborates with financial institutions, distribution networks, FINDEAL Partners, and technology integrators to broaden access to credit and build user-centric financial experiences.' }}
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#opportunities" class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md shadow-orange-500/20 transition-all flex items-center gap-2 group">
                        <span>Explore Partnership</span>
                        <i data-lucide="arrow-down" class="w-4 h-4 group-hover:translate-y-0.5 transition"></i>
                    </a>
                    <a href="{{ route('public.business-enquiry') }}" class="px-6 py-3.5 rounded-full bg-white hover:bg-slate-50 text-[#06345B] border border-slate-300 font-extrabold text-xs sm:text-sm shadow-xs transition flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4 text-[#064A78]"></i>
                        <span>Contact Our Team</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl overflow-hidden shadow-xl border-4 border-white relative">
                    <img src="{{ asset('images/findeal_partner_handshake.jpg') }}" alt="FINDEAL Strategic Partnership" class="w-full h-auto object-cover max-h-[420px]">
                    <div class="absolute bottom-4 left-4 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-md border border-slate-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#064A78] text-white flex items-center justify-center shrink-0">
                            <i data-lucide="handshake" class="w-5 h-5 text-[#F4511E]"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-900">Institutional Network</h4>
                            <p class="text-[10px] text-slate-500 font-medium">Structured Collaboration</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. PARTNERSHIP INTRODUCTION -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5">
                <div class="rounded-3xl overflow-hidden shadow-lg border-4 border-slate-100">
                    <img src="{{ asset('images/findeal_about_team.jpg') }}" alt="FINDEAL Partnership Collaboration" class="w-full h-auto object-cover max-h-[380px]">
                </div>
            </div>

            <div class="lg:col-span-7 space-y-5">
                <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">STRATEGIC ADVANTAGE</span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">
                    Expanding Access Through <span class="text-[#F4511E]">Collaboration</span>
                </h2>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    By partnering with FINDEAL, financial institutions and referral networks gain access to structured technology channels, verified lead processing workflows, and comprehensive financial educational tools.
                </p>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    We focus on transparent communication, data security, and responsible customer engagement to ensure that all partnerships align with institutional governance and regulatory standards.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- 3. PARTNERSHIP OPPORTUNITIES -->
<div id="opportunities" class="py-16 bg-[#F4F8FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">PARTNER CATEGORIES</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Partnership Opportunities</h2>
            <p class="text-slate-600 text-xs sm:text-sm">Explore tailored collaboration models designed for different industry stakeholders.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-[#064A78] flex items-center justify-center shadow-xs">
                    <i data-lucide="building-2" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Financial Institutions</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Banks, NBFCs, and insurers seeking structured digital distribution and loan lead routing.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#F4511E] flex items-center justify-center shadow-xs">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">FINDEAL Partners & Distribution Networks</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Financial partners and credit advisors looking for real-time lead tracking portals.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center shadow-xs">
                    <i data-lucide="cpu" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Technology Partners</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Fintech platforms and API providers integrating calculation algorithms or credit scoring workflows.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shadow-xs">
                    <i data-lucide="briefcase" class="w-6 h-6"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Corporate Affiliates</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Business portals and employee benefit platforms offering loan guidance resources.</p>
            </div>
        </div>
    </div>
</div>

<!-- 4. HOW PARTNERSHIP WORKS -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">COLLABORATION PROCESS</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">How Partnership Works</h2>
            <p class="text-slate-600 text-xs sm:text-sm">A transparent step-by-step framework from inquiry to active collaboration.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                <span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-[#064A78] text-[10px] font-black">01</span>
                <h4 class="font-extrabold text-[#06345B] text-xs">Share Interest</h4>
                <p class="text-[11px] text-slate-600 leading-relaxed">Submit your business inquiry with proposed collaboration scope.</p>
            </div>

            <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                <span class="px-2.5 py-0.5 rounded-full bg-orange-100 text-[#F4511E] text-[10px] font-black">02</span>
                <h4 class="font-extrabold text-[#06345B] text-xs">Discuss Objectives</h4>
                <p class="text-[11px] text-slate-600 leading-relaxed">Connect with our partnership team to discuss technical and business goals.</p>
            </div>

            <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-black">03</span>
                <h4 class="font-extrabold text-[#06345B] text-xs">Evaluate Terms</h4>
                <p class="text-[11px] text-slate-600 leading-relaxed">Review integration requirements, compliance policies, and operational workflows.</p>
            </div>

            <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                <span class="px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-700 text-[10px] font-black">04</span>
                <h4 class="font-extrabold text-[#06345B] text-xs">Agree Terms</h4>
                <p class="text-[11px] text-slate-600 leading-relaxed">Finalize formal agreements and mutual compliance documentation.</p>
            </div>

            <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-black">05</span>
                <h4 class="font-extrabold text-[#06345B] text-xs">Begin Collaboration</h4>
                <p class="text-[11px] text-slate-600 leading-relaxed">Launch integration or referral operations with dedicated support.</p>
            </div>
        </div>
    </div>
</div>

<!-- 5. FINAL CTA -->
<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#EAF3FB] border border-[#064A78]/20 rounded-3xl p-8 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-8 shadow-xs">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 rounded-2xl bg-white text-[#064A78] shadow-md flex items-center justify-center shrink-0 border border-blue-100">
                    <i data-lucide="handshake" class="w-8 h-8 text-[#064A78]"></i>
                </div>
                <div class="space-y-1">
                    <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">READY TO COLLABORATE?</span>
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-black text-[#06345B]">Submit Your Partnership Enquiry</h3>
                    <p class="text-slate-600 text-xs sm:text-sm max-w-xl">Share your organizational details and our business development team will respond.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('public.business-enquiry') }}" class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md transition flex items-center gap-2 group">
                    <span>Submit Business Enquiry</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
