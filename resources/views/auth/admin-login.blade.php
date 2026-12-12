@extends('layouts.admin-auth')

@section('title', 'Admin Sign In - FINDEAL Executive Panel')

@section('content')
<div class="min-h-screen flex flex-col lg:flex-row bg-[#F4F7FB]" x-data="{ showPassword: false }">
    
    <!-- LEFT SIDE: Full-Height Visual Branding Section (Desktop & Tablet) -->
    <div class="lg:w-[48%] xl:w-[45%] relative min-h-[360px] lg:min-h-screen bg-[#06345B] flex flex-col justify-between p-8 sm:p-12 lg:p-16 overflow-hidden">
        
        <!-- High-Resolution Financial Business Background Image with Multi-layered Overlay -->
        <div class="absolute inset-0 z-0 pointer-events-none">
            <img src="{{ asset('images/findeal_hero_people.jpg') }}" alt="FINDEAL Financial Services" class="w-full h-full object-cover object-top filter brightness-75 contrast-105">
            <div class="absolute inset-0 bg-gradient-to-t from-[#06345B] via-[#06345B]/90 to-[#06345B]/75"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#064A78]/60 via-transparent to-transparent"></div>
        </div>

        <!-- Geometric Ambient Lighting Accents -->
        <div class="absolute -top-32 -left-32 w-80 h-80 bg-[#F4511E]/20 rounded-full blur-3xl pointer-events-none z-0"></div>
        <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-[#064A78]/60 rounded-full blur-3xl pointer-events-none z-0"></div>

        <!-- Top Branding Header -->
        <div class="relative z-10 flex items-center justify-between">
            <a href="{{ route('home') }}" class="group inline-flex items-center gap-3 transition">
                <div class="bg-white rounded-xl p-2.5 shadow-xl shadow-black/20 group-hover:scale-[1.02] transition">
                    <img src="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('admin_logo') ?: \App\Models\Setting::get('site_logo'), 'images/findeal-official-logo.jpg') }}" 
                         alt="{{ \App\Models\Setting::get('logo_alt_text', 'FINDEAL') }}" 
                         class="h-7 sm:h-8 w-auto object-contain">
                </div>
            </a>
            <span class="px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 text-white text-[10px] sm:text-[11px] font-extrabold uppercase tracking-widest backdrop-blur-md flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] animate-pulse"></span>
                Admin Portal
            </span>
        </div>

        <!-- Middle Value Statement & Three Enterprise Highlights -->
        <div class="relative z-10 max-w-lg space-y-6 my-auto py-8">
            <div class="inline-flex items-center gap-2">
                <div class="w-8 h-1 bg-[#F4511E] rounded-full"></div>
                <span class="text-xs font-black uppercase tracking-wider text-[#F4511E]">FINDEAL Central Executive</span>
            </div>

            <h1 class="text-2xl sm:text-3xl xl:text-4xl font-black text-white leading-tight tracking-tight">
                Empowering India's Financial Marketplace
            </h1>

            <p class="text-slate-200 text-xs sm:text-sm leading-relaxed font-medium">
                Centralized executive administration for lender management, partner network operations, customer loan tracking, and real-time portal control.
            </p>

            <!-- Three Feature Highlights -->
            <div class="space-y-3.5 pt-4">
                <!-- Highlight 1: Lender Management -->
                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-white/[0.07] border border-white/10 backdrop-blur-sm">
                    <div class="w-10 h-10 rounded-xl bg-[#F4511E]/20 text-[#F4511E] flex items-center justify-center shrink-0 border border-[#F4511E]/30">
                        <i data-lucide="building-2" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-xs sm:text-sm font-extrabold text-white">1. Lender Management</h2>
                        <p class="text-[11px] sm:text-xs text-slate-300 font-medium leading-normal mt-0.5">
                            Multi-lender rate matrices, product scheme configuration, and automated eligibility sync across 50+ banking partners.
                        </p>
                    </div>
                </div>

                <!-- Highlight 2: Partner Network Management -->
                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-white/[0.07] border border-white/10 backdrop-blur-sm">
                    <div class="w-10 h-10 rounded-xl bg-white/15 text-white flex items-center justify-center shrink-0 border border-white/20">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-xs sm:text-sm font-extrabold text-white">2. Partner Network Management</h2>
                        <p class="text-[11px] sm:text-xs text-slate-300 font-medium leading-normal mt-0.5">
                            End-to-end partner onboarding, multi-tier partner hierarchies, KYC verification, and automated commission payout pipelines.
                        </p>
                    </div>
                </div>

                <!-- Highlight 3: Secure Financial Operations -->
                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-white/[0.07] border border-white/10 backdrop-blur-sm">
                    <div class="w-10 h-10 rounded-xl bg-[#064A78]/80 text-white flex items-center justify-center shrink-0 border border-white/20">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-xs sm:text-sm font-extrabold text-white">3. Secure Financial Operations</h2>
                        <p class="text-[11px] sm:text-xs text-slate-300 font-medium leading-normal mt-0.5">
                            256-bit bank-grade encryption, immutable audit trails, biometric-ready session security, and role-based permissions.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quantitative Trust Badges -->
            <div class="grid grid-cols-3 gap-3 pt-4 border-t border-white/15 text-white">
                <div>
                    <span class="block text-xl sm:text-2xl font-black text-[#F4511E]">50+</span>
                    <span class="text-[10px] text-slate-300 font-semibold uppercase tracking-wider">Lender Partners</span>
                </div>
                <div>
                    <span class="block text-xl sm:text-2xl font-black text-white">100%</span>
                    <span class="text-[10px] text-slate-300 font-semibold uppercase tracking-wider">Digital Pipeline</span>
                </div>
                <div>
                    <span class="block text-xl sm:text-2xl font-black text-emerald-400">256-Bit</span>
                    <span class="text-[10px] text-slate-300 font-semibold uppercase tracking-wider">SSL Security</span>
                </div>
            </div>
        </div>

        <!-- Bottom Copyright / Security Tag -->
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-300 font-medium pt-4 border-t border-white/10">
            <span>&copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'FINDEAL') }} Financial Services Ltd.</span>
            <span class="text-slate-400">ISO 27001 Certified System</span>
        </div>
    </div>

    <!-- RIGHT SIDE: Dedicated Admin Sign In Form -->
    <div class="flex-1 flex flex-col justify-between p-6 sm:p-10 lg:p-12 xl:p-16 bg-[#F4F7FB] min-h-[500px]">
        
        <!-- Top Utility Bar: Return to Public Website -->
        <div class="flex items-center justify-between w-full max-w-md mx-auto">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#06345B] transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Back to FINDEAL Website</span>
            </a>
            <div class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span>System Operational</span>
            </div>
        </div>

        <!-- Form Center Container -->
        <div class="w-full max-w-md mx-auto my-auto py-8 space-y-6">
            
            <!-- Admin Header -->
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-[#06345B] text-white flex items-center justify-center shadow-lg shadow-[#06345B]/20">
                        <i data-lucide="shield-check" class="w-6 h-6 text-[#F4511E]"></i>
                    </div>
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-[#F4511E]">Executive Portal</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#172B45] tracking-tight">Admin Sign In</h2>
                    </div>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 font-medium pl-0.5">
                    Secure access to your FINDEAL administration portal.
                </p>
            </div>

            <!-- Professional Alert Component: Errors -->
            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs shadow-xs" role="alert">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                        </div>
                        <div class="space-y-1 flex-1">
                            <h3 class="font-extrabold text-rose-950 text-xs">Authentication Alert</h3>
                            <div class="space-y-0.5 text-rose-800 font-medium">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Professional Alert Component: Status / Success / Session Message -->
            @if (session('status'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs shadow-xs" role="alert">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        </div>
                        <div class="space-y-1 flex-1">
                            <h3 class="font-extrabold text-emerald-950 text-xs">Status Notification</h3>
                            <p class="text-emerald-800 font-medium leading-relaxed">{{ session('status') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs shadow-xs" role="alert">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="x-circle" class="w-4 h-4"></i>
                        </div>
                        <div class="space-y-1 flex-1">
                            <h3 class="font-extrabold text-rose-950 text-xs">Access Notice</h3>
                            <p class="text-rose-800 font-medium leading-relaxed">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Sign In Form -->
            <form action="{{ route('admin.login') }}" method="POST" class="space-y-5" autocomplete="on">
                @csrf
                
                <!-- Email Field -->
                <div>
                    <label for="admin_email" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-2">
                        Administrator Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" 
                               id="admin_email" 
                               name="email" 
                               required 
                               autofocus 
                               autocomplete="username"
                               value="{{ old('email') }}"
                               placeholder="admin@findeal.in"
                               class="w-full pl-11 pr-4 py-3.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-300 ring-2 ring-rose-100 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-xs font-semibold text-[#172B45] placeholder-slate-400 focus:outline-none focus:border-[#064A78] focus:ring-2 focus:ring-[#064A78]/20 transition-all shadow-xs">
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label for="admin_password" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-2">
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input :type="showPassword ? 'text' : 'password'" 
                               id="admin_password" 
                               name="password" 
                               required 
                               autocomplete="current-password"
                               placeholder="Enter your executive password"
                               class="w-full pl-11 pr-12 py-3.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-300 ring-2 ring-rose-100 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-xs font-semibold text-[#172B45] placeholder-slate-400 focus:outline-none focus:border-[#064A78] focus:ring-2 focus:ring-[#064A78]/20 transition-all shadow-xs">
                        
                        <button type="button" 
                                @click="showPassword = !showPassword" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#06345B] focus:outline-none transition cursor-pointer" 
                                aria-label="Toggle password visibility"
                                tabindex="-1">
                            <span x-show="!showPassword">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </span>
                            <span x-show="showPassword" x-cloak>
                                <i data-lucide="eye-off" class="w-4 h-4"></i>
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Keep Me Logged In & Forgot Password -->
                <div class="flex items-center justify-between text-xs font-semibold pt-1">
                    <label for="remember" class="flex items-center gap-2 text-slate-600 hover:text-slate-800 cursor-pointer select-none">
                        <input type="checkbox" 
                               name="remember" 
                               id="remember" 
                               value="1"
                               {{ old('remember') ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-slate-300 text-[#06345B] focus:ring-[#064A78] transition">
                        <span>Keep me logged in</span>
                    </label>
                    
                    <a href="{{ route('admin.password.request') }}" 
                       class="text-[#064A78] hover:text-[#F4511E] font-bold transition">
                        Forgot Password?
                    </a>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full py-3.5 sm:py-4 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-black text-xs uppercase tracking-wider shadow-lg shadow-[#06345B]/25 hover:shadow-xl hover:shadow-[#06345B]/30 transition-all flex items-center justify-center gap-2 group active:scale-[0.99]">
                    <span>Sign In to Admin Portal</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </button>
            </form>

            <!-- Secondary Navigation & Support -->
            <div class="pt-6 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 font-medium">
                <span>Standard user access?</span>
                <a href="{{ route('login') }}" class="font-extrabold text-[#F4511E] hover:underline flex items-center gap-1.5">
                    <span>Customer & Partner Login</span>
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

        </div>

        <!-- Bottom Security Footer -->
        <div class="w-full max-w-md mx-auto pt-4 text-center text-[11px] text-slate-400 font-medium flex items-center justify-center gap-2">
            <i data-lucide="lock" class="w-3 h-3 text-slate-400"></i>
            <span>Encrypted 256-bit Connection • Authorized Personnel Only</span>
        </div>

    </div>

</div>
@endsection
