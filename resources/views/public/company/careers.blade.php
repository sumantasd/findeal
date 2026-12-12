@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Careers - Build Your Future | FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Explore career opportunities at FINDEAL. Contribute to fintech engineering, product design, credit research, and partner relations.')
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
            <span class="text-[#F4511E] font-bold">Careers</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">JOIN OUR TEAM</span>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#06345B] leading-[1.15] tracking-tight">
                    @if(!empty($sections['main_heading']))
                        {{ $sections['main_heading'] }}
                    @else
                        Build Your Career with <span class="text-[#F4511E]">FINDEAL</span>
                    @endif
                </h1>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal max-w-2xl">
                    {{ $sections['subtitle'] ?? 'Join a team of fintech engineers, credit researchers, and digital product designers working to make financial information and credit tools accessible across India.' }}
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#departments" class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-xs sm:text-sm shadow-md shadow-orange-500/20 transition-all flex items-center gap-2 group">
                        <span>Explore Opportunities</span>
                        <i data-lucide="arrow-down" class="w-4 h-4 group-hover:translate-y-0.5 transition"></i>
                    </a>
                    <a href="{{ route('public.contact') }}" class="px-6 py-3.5 rounded-full bg-white hover:bg-slate-50 text-[#06345B] border border-slate-300 font-extrabold text-xs sm:text-sm shadow-xs transition flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4 text-[#064A78]"></i>
                        <span>Contact HR Team</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl overflow-hidden shadow-xl border-4 border-white relative">
                    <img src="{{ asset('images/findeal_hero_people.jpg') }}" alt="FINDEAL Workplace Culture" class="w-full h-auto object-cover max-h-[420px]">
                    <div class="absolute bottom-4 left-4 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-md border border-slate-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#064A78] text-white flex items-center justify-center shrink-0">
                            <i data-lucide="sparkles" class="w-5 h-5 text-[#F4511E]"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-900">Innovative Work Culture</h4>
                            <p class="text-[10px] text-slate-500 font-medium">Growth & Continuous Learning</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. WHY WORK WITH US -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">WORK CULTURE</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Why Work With Us?</h2>
            <p class="text-slate-600 text-xs sm:text-sm">We provide an environment focused on impact, learning, and collaborative execution.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                <i data-lucide="book-open" class="w-5 h-5 text-[#064A78]"></i>
                <h4 class="font-extrabold text-[#06345B] text-xs">Continuous Learning</h4>
                <p class="text-[11px] text-slate-600 leading-relaxed">Regular skill advancement in fintech technology and credit analysis.</p>
            </div>

            <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                <i data-lucide="users" class="w-5 h-5 text-[#F4511E]"></i>
                <h4 class="font-extrabold text-[#06345B] text-xs">Team Collaboration</h4>
                <p class="text-[11px] text-slate-600 leading-relaxed">Cross-functional team environment promoting open communication.</p>
            </div>

            <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                <i data-lucide="award" class="w-5 h-5 text-emerald-600"></i>
                <h4 class="font-extrabold text-[#06345B] text-xs">Meaningful Work</h4>
                <p class="text-[11px] text-slate-600 leading-relaxed">Building tools that help Indian borrowers make informed decisions.</p>
            </div>

            <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                <i data-lucide="cpu" class="w-5 h-5 text-purple-600"></i>
                <h4 class="font-extrabold text-[#06345B] text-xs">Modern Stack</h4>
                <p class="text-[11px] text-slate-600 leading-relaxed">Working with modern software frameworks and data workflows.</p>
            </div>

            <div class="p-5 rounded-2xl bg-[#F4F8FC] border border-slate-200/80 space-y-2">
                <i data-lucide="heart" class="w-5 h-5 text-rose-600"></i>
                <h4 class="font-extrabold text-[#06345B] text-xs">User Focus</h4>
                <p class="text-[11px] text-slate-600 leading-relaxed">Prioritizing transparent user experience across all digital platforms.</p>
            </div>
        </div>
    </div>
</div>

<!-- 3. DEPARTMENTS & CAREER AREAS -->
<div id="departments" class="py-16 bg-[#F4F8FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">FUNCTIONAL DIVISIONS</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Departments & Career Areas</h2>
            <p class="text-slate-600 text-xs sm:text-sm">Key functional areas within the FINDEAL organization.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#064A78] flex items-center justify-center">
                    <i data-lucide="code" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Technology & Engineering</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Frontend Blade engineering, backend API development, calculation engines, and platform security.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-orange-100 text-[#F4511E] flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Business Development</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Expanding institutional lending partnerships, corporate relationships, and strategic alliances.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Sales & Partner Relations</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Managing partner onboarding, partner relations, lead management support, and advisor networks.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Marketing & Content</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Authoring financial guides, educational CIBIL articles, SEO content, and financial glossary dictionary.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-3 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-cyan-100 text-cyan-700 flex items-center justify-center">
                    <i data-lucide="headphones" class="w-5 h-5"></i>
                </div>
                <h3 class="font-extrabold text-[#06345B] text-base">Operations & Support</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Customer lead assistance, query resolution, operational documentation, and quality governance.</p>
            </div>
        </div>
    </div>
</div>

<!-- 4. CURRENT OPENINGS & APPLICATION PROCESS -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-black tracking-widest uppercase text-[#F4511E]">OPPORTUNITIES</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#06345B]">Current Openings</h2>
            <p class="text-slate-600 text-xs sm:text-sm">Status of current active hiring positions at FINDEAL.</p>
        </div>

        <div class="bg-[#F4F8FC] p-8 sm:p-10 rounded-3xl border border-slate-200 text-center max-w-2xl mx-auto space-y-4">
            <div class="w-12 h-12 rounded-full bg-blue-100 text-[#064A78] flex items-center justify-center mx-auto">
                <i data-lucide="briefcase" class="w-6 h-6"></i>
            </div>
            <h3 class="font-black text-[#06345B] text-lg">No Active Vacancies Listed Currently</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                We are not currently listing active public job openings. However, we are always eager to connect with passionate fintech engineers, credit researchers, and partner managers.
            </p>
            <div class="pt-2">
                <a href="{{ route('public.contact') }}" class="px-5 py-2.5 rounded-full bg-[#064A78] text-white text-xs font-bold hover:bg-[#06345B] transition">
                    Send General Profile Inquiry
                </a>
            </div>
        </div>

        <!-- Application Process -->
        <div class="pt-8 space-y-6">
            <h3 class="text-xl font-black text-[#06345B] text-center">Standard Application Process</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-[#064A78] text-[10px] font-black">Step 1</span>
                    <h4 class="font-extrabold text-[#06345B] text-xs">Submit Profile</h4>
                    <p class="text-[11px] text-slate-600">Send your resume and profile overview to our HR team.</p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-orange-100 text-[#F4511E] text-[10px] font-black">Step 2</span>
                    <h4 class="font-extrabold text-[#06345B] text-xs">Initial Review</h4>
                    <p class="text-[11px] text-slate-600">Our hiring team evaluates skills against future requirements.</p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-black">Step 3</span>
                    <h4 class="font-extrabold text-[#06345B] text-xs">Discussion & Interview</h4>
                    <p class="text-[11px] text-slate-600">Shortlisted candidates are invited for technical or functional interactions.</p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-700 text-[10px] font-black">Step 4</span>
                    <h4 class="font-extrabold text-[#06345B] text-xs">Selection</h4>
                    <p class="text-[11px] text-slate-600">Final discussion and onboarding alignment for open roles.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
