@extends('layouts.app')

@section('title', 'Sign In - FINDEAL Financial Marketplace')

@section('content')
<div class="min-h-[85vh] flex flex-col lg:flex-row bg-[#F4F7FB]" x-data="{ showPassword: false }">
    
    <!-- LEFT SIDE: Visual Branding & Value Proposition Panel (Desktop) -->
    <div class="lg:w-1/2 relative min-h-[320px] lg:min-h-[85vh] bg-[#06345B] flex flex-col justify-between p-8 sm:p-12 lg:p-16 overflow-hidden">
        <!-- Background Overlay Image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/findeal_hero_people.jpg') }}" alt="FINDEAL Financial Platform" class="w-full h-full object-cover object-top filter brightness-75">
            <div class="absolute inset-0 bg-gradient-to-t from-[#06345B] via-[#06345B]/85 to-[#06345B]/70"></div>
        </div>

        <!-- Ambient Glow Accents -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#F4511E]/20 rounded-full blur-3xl pointer-events-none z-0"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-[#064A78]/50 rounded-full blur-3xl pointer-events-none z-0"></div>

        <!-- Top Brand Badge -->
        <div class="relative z-10 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="bg-white rounded-xl p-2 shadow-md inline-block">
                    <img src="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('site_logo'), 'images/findeal-official-logo.jpg') }}" alt="{{ \App\Models\Setting::get('logo_alt_text', 'FINDEAL') }}" class="h-8 w-auto object-contain">
                </div>
            </a>
            <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-white text-[11px] font-extrabold uppercase tracking-widest backdrop-blur-md">
                Secure Portal
            </span>
        </div>

        <!-- Middle Value Statement -->
        <div class="relative z-10 max-w-lg space-y-4 my-auto py-10">
            <div class="w-12 h-1 bg-[#F4511E] rounded-full"></div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-tight tracking-tight">
                Empowering Smart Financial Decisions
            </h1>
            <p class="text-slate-200 text-sm sm:text-base leading-relaxed font-medium">
                Access your personalized dashboard to track loan applications, manage customer leads, check commission payouts, or explore financial solutions with 50+ leading bank partners.
            </p>
            
            <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/15 text-white">
                <div>
                    <span class="block text-2xl font-black text-[#F4511E]">50+</span>
                    <span class="text-[11px] text-slate-300 font-semibold uppercase">Bank Partners</span>
                </div>
                <div>
                    <span class="block text-2xl font-black text-white">100%</span>
                    <span class="text-[11px] text-slate-300 font-semibold uppercase">Digital Process</span>
                </div>
                <div>
                    <span class="block text-2xl font-black text-white">256-bit</span>
                    <span class="text-[11px] text-slate-300 font-semibold uppercase">Data Protection</span>
                </div>
            </div>
        </div>

        <!-- Bottom Footer Note -->
        <div class="relative z-10 text-xs text-slate-300 font-medium">
            &copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'FINDEAL') }} Financial Marketplace. All Rights Reserved.
        </div>
    </div>

    <!-- RIGHT SIDE: Clean Sign In Form Card -->
    <div class="lg:w-1/2 flex items-center justify-center p-6 sm:p-12 lg:p-16">
        <div class="max-w-md w-full space-y-8">
            
            <!-- Card Heading -->
            <div>
                <div class="w-12 h-12 rounded-2xl bg-[#06345B] text-white flex items-center justify-center mb-4 shadow-md">
                    <i data-lucide="lock" class="w-6 h-6 text-[#F4511E]"></i>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-[#172B45] tracking-tight">Welcome Back</h2>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">Sign in to continue to your FINDEAL account.</p>
            </div>

            <!-- Saved Eligibility Lead Continuation Banner -->
            @if(!empty($pendingLead))
                <div class="p-4 rounded-2xl bg-[#06345B] text-white text-xs space-y-2 shadow-md">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-extrabold uppercase tracking-wider text-orange-300">Saved Eligibility Enquiry</span>
                        <span class="font-mono font-bold px-2 py-0.5 rounded bg-white/10">Ref #{{ $pendingLead['lead_code'] }}</span>
                    </div>
                    <p class="text-slate-200">
                        Sign in to your Customer account to continue your <strong>{{ $pendingLead['category_label'] }}</strong> request (₹{{ number_format($pendingLead['requested_amount']) }}).
                    </p>
                </div>
            @endif

            @if(session('info'))
                <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 text-xs font-semibold">
                    {{ session('info') }}
                </div>
            @endif

            <!-- Inline Error Messages -->
            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                    <div class="flex items-center gap-2 font-black text-rose-900">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i> Authentication Error
                    </div>
                    @foreach ($errors->all() as $error)
                        <p class="pl-6">• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Auth Mode Switcher: Password vs Mobile OTP -->
            <div x-data="{
                authMode: @js(old('otp_code') || $errors->has('otp_code') || $errors->has('phone') ? 'otp' : 'password'),
                otpPortal: @js(old('portal', $portal === 'partner' ? 'partner' : 'customer')),
                otpPhone: @js(old('phone', '')),
                sendingOtp: false,
                cooldown: 0,
                otpMsg: '',
                otpError: false,
                async sendLoginOtp() {
                    if (this.sendingOtp || this.cooldown > 0) return;
                    this.sendingOtp = true;
                    this.otpMsg = 'Sending OTP via SMS gateway. Please wait...';
                    this.otpError = false;
                    const purpose = this.otpPortal === 'partner' ? 'partner_login' : 'customer_login';
                    try {
                        const res = await fetch('{{ route('otp.send') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ phone: this.otpPhone, purpose })
                        });
                        const data = await res.json();
                        this.otpMsg = data.message || 'Unable to send OTP.';
                        this.otpError = !data.success;
                        if (data.success && data.cooldown_seconds) {
                            this.cooldown = data.cooldown_seconds;
                            const t = setInterval(() => {
                                this.cooldown--;
                                if (this.cooldown <= 0) clearInterval(t);
                            }, 1000);
                        }
                    } catch (e) {
                        this.otpMsg = 'Network error while requesting OTP.';
                        this.otpError = true;
                    } finally {
                        this.sendingOtp = false;
                    }
                }
            }" class="space-y-5">

                <div class="grid grid-cols-2 gap-1.5 p-1 bg-slate-200/80 rounded-xl text-xs">
                    <button type="button" @click="authMode = 'password'"
                            :class="authMode === 'password' ? 'bg-white text-[#06345B] shadow-2xs font-extrabold' : 'text-slate-600 font-bold'"
                            class="py-2 rounded-lg transition cursor-pointer">
                        Password Sign In
                    </button>
                    <button type="button" @click="authMode = 'otp'"
                            :class="authMode === 'otp' ? 'bg-white text-[#06345B] shadow-2xs font-extrabold' : 'text-slate-600 font-bold'"
                            class="py-2 rounded-lg transition cursor-pointer">
                        Mobile OTP Sign In
                    </button>
                </div>

                <!-- Sign In Form (Password) -->
                <form x-show="authMode === 'password'" action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-2">Email Address</label>
                        <div class="relative">
                            <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-4 top-3.5"></i>
                            <input type="email" name="email" required autofocus value="{{ old('email') }}"
                                   placeholder="Enter your registered email"
                                   class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#064A78] focus:ring-2 focus:ring-[#064A78]/20 bg-white transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-2">Password</label>
                        <div class="relative">
                            <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-4 top-3.5"></i>
                            <input :type="showPassword ? 'text' : 'password'" name="password" required
                                   placeholder="Enter password"
                                   class="w-full pl-11 pr-12 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#064A78] focus:ring-2 focus:ring-[#064A78]/20 bg-white transition-all">
                            <button type="button" @click="showPassword = !showPassword" class="absolute right-4 top-3 text-slate-400 hover:text-[#064A78]" title="Toggle Password Visibility">
                                <i data-lucide="eye" x-show="!showPassword" class="w-4 h-4"></i>
                                <i data-lucide="eye-off" x-show="showPassword" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs font-semibold">
                        <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#064A78] focus:ring-[#064A78]">
                            <span>Keep me logged in</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-[#064A78] hover:text-[#F4511E] transition font-bold">Forgot Password?</a>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-black text-xs uppercase tracking-wider shadow-lg shadow-[#06345B]/20 transition-all flex items-center justify-center gap-2 group">
                        <span>Sign In to Account</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                    </button>
                </form>

                <!-- Sign In Form (Mobile OTP) -->
                <form x-show="authMode === 'otp'" x-cloak action="{{ route('login.otp') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="portal" :value="otpPortal">

                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <button type="button" @click="otpPortal = 'customer'"
                                :class="otpPortal === 'customer' ? 'border-[#F4511E] bg-orange-50 text-[#F4511E] font-extrabold' : 'border-slate-200 bg-white text-slate-600 font-bold'"
                                class="py-2 rounded-xl border transition cursor-pointer">
                            Customer Login
                        </button>
                        <button type="button" @click="otpPortal = 'partner'"
                                :class="otpPortal === 'partner' ? 'border-[#06345B] bg-blue-50 text-[#06345B] font-extrabold' : 'border-slate-200 bg-white text-slate-600 font-bold'"
                                class="py-2 rounded-xl border transition cursor-pointer">
                            Partner Login
                        </button>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Registered Mobile Number</label>
                        <div class="flex gap-2">
                            <div class="flex flex-1 items-stretch">
                                <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-slate-300 bg-slate-100 text-xs font-black text-[#06345B] select-none">+91</span>
                                <input type="tel" name="phone" required x-model="otpPhone"
                                       inputmode="numeric" maxlength="10"
                                       x-on:input="otpPhone = otpPhone.replace(/^\+?91/, '').replace(/\D/g, '').slice(0, 10)"
                                       placeholder="10-digit mobile number"
                                       class="w-full px-3.5 py-3 rounded-r-xl rounded-l-none border border-slate-300 text-xs font-semibold text-[#172B45] bg-white focus:outline-none focus:border-[#064A78]">
                            </div>
                            <button type="button" @click="sendLoginOtp()" :disabled="sendingOtp || cooldown > 0"
                                    class="px-4 py-3 rounded-xl bg-[#06345B] hover:bg-[#084273] disabled:opacity-60 text-white text-xs font-extrabold shrink-0 transition cursor-pointer">
                                <span x-show="!sendingOtp && cooldown === 0">Send OTP</span>
                                <span x-show="sendingOtp" x-cloak>Sending...</span>
                                <span x-show="!sendingOtp && cooldown > 0" x-cloak x-text="cooldown + 's'"></span>
                            </button>
                        </div>
                        <template x-if="otpMsg">
                            <p class="text-[11px] font-semibold mt-1.5" :class="otpError ? 'text-rose-700' : 'text-emerald-700'" x-text="otpMsg"></p>
                        </template>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Enter 6-Digit OTP</label>
                        <input type="text" name="otp_code" required inputmode="numeric" maxlength="8"
                               value="{{ old('otp_code') }}"
                               placeholder="Enter 6-digit OTP"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-mono font-bold text-[#172B45] bg-white focus:outline-none focus:border-[#064A78]">
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-[#F4511E] hover:bg-[#e04615] text-white font-black text-xs uppercase tracking-wider shadow-lg shadow-[#F4511E]/20 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <span>Verify OTP &amp; Sign In</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>

            </div>

            <!-- Bottom Prominent Registration CTA Section -->
            <div class="pt-6 border-t border-slate-200/80 space-y-4">
                <div>
                    <h3 class="text-sm font-black text-[#172B45] tracking-tight">Don't have an account yet?</h3>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Choose how you want to join FINDEAL.</p>
                </div>

                <div class="grid grid-cols-1 min-[360px]:grid-cols-2 gap-3">
                    <!-- Customer Registration -->
                    <a href="{{ route('register.customer') }}"
                       class="group flex flex-col justify-between p-3.5 sm:p-4 rounded-xl bg-[#F4511E] hover:bg-[#e04615] text-white shadow-md shadow-[#F4511E]/20 hover:shadow-lg hover:-translate-y-0.5 transition-all h-full">
                        <div class="flex items-center gap-2 font-extrabold text-xs sm:text-[13px] leading-tight">
                            <i data-lucide="user-plus" class="w-4 h-4 shrink-0"></i>
                            <span>Customer Registration</span>
                        </div>
                        <p class="text-[11px] text-white/90 font-medium leading-snug mt-2">
                            Apply for loans and manage your applications.
                        </p>
                    </a>

                    <!-- Partner Registration -->
                    <a href="{{ route('register.partner') }}"
                       class="group flex flex-col justify-between p-3.5 sm:p-4 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white shadow-md shadow-[#06345B]/20 hover:shadow-lg hover:-translate-y-0.5 transition-all h-full">
                        <div class="flex items-center gap-2 font-extrabold text-xs sm:text-[13px] leading-tight">
                            <i data-lucide="handshake" class="w-4 h-4 text-[#FF8533] shrink-0"></i>
                            <span>Partner Registration</span>
                        </div>
                        <p class="text-[11px] text-slate-200 font-medium leading-snug mt-2">
                            Join FINDEAL's business partner network.
                        </p>
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
