@extends('layouts.app')

@section('title', 'Reset Password - FINDEAL Financial Marketplace')

@section('content')
<div class="min-h-[85vh] flex flex-col lg:flex-row bg-[#F4F7FB]" x-data="{ showPassword: false, showConfirmPassword: false }">
    
    <!-- LEFT SIDE: Branding Panel -->
    <div class="lg:w-1/2 relative min-h-[320px] lg:min-h-[85vh] bg-[#06345B] flex flex-col justify-between p-8 sm:p-12 lg:p-16 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/findeal_hero_people.jpg') }}" alt="FINDEAL Financial Platform" class="w-full h-full object-cover object-top filter brightness-75">
            <div class="absolute inset-0 bg-gradient-to-t from-[#06345B] via-[#06345B]/85 to-[#06345B]/70"></div>
        </div>

        <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#F4511E]/20 rounded-full blur-3xl pointer-events-none z-0"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-[#064A78]/50 rounded-full blur-3xl pointer-events-none z-0"></div>

        <div class="relative z-10 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="bg-white rounded-xl p-2 shadow-md inline-block">
                    <img src="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('site_logo'), 'images/findeal-official-logo.jpg') }}" alt="{{ \App\Models\Setting::get('logo_alt_text', 'FINDEAL') }}" class="h-8 w-auto object-contain">
                </div>
            </a>
            <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-white text-[11px] font-extrabold uppercase tracking-widest backdrop-blur-md">
                Reset Password
            </span>
        </div>

        <div class="relative z-10 max-w-lg space-y-4 my-auto py-10">
            <div class="w-12 h-1 bg-[#F4511E] rounded-full"></div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-tight tracking-tight">
                Secure Password Update
            </h1>
            <p class="text-slate-200 text-sm sm:text-base leading-relaxed font-medium">
                Choose a strong password with letters, numbers, and symbols to protect your account.
            </p>
        </div>

        <div class="relative z-10 text-xs text-slate-300 font-medium">
            &copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'FINDEAL') }} Financial Services Ltd. All Rights Reserved.
        </div>
    </div>

    <!-- RIGHT SIDE: Form -->
    <div class="lg:w-1/2 flex items-center justify-center p-6 sm:p-12 lg:p-16">
        <div class="max-w-md w-full space-y-8">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-[#06345B] text-white flex items-center justify-center mb-4 shadow-md">
                    <i data-lucide="lock" class="w-6 h-6 text-[#F4511E]"></i>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-[#172B45] tracking-tight">Set New Password</h2>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                    Enter your email and your new password below.
                </p>
            </div>

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                    <div class="flex items-center gap-2 font-black text-rose-900">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i> Reset Error
                    </div>
                    @foreach ($errors->all() as $error)
                        <p class="pl-6">• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-2">Email Address</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-4 top-3.5"></i>
                        <input type="email" name="email" required autofocus value="{{ old('email', $email) }}"
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#064A78] focus:ring-2 focus:ring-[#064A78]/20 bg-white transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-2">New Password</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-4 top-3.5"></i>
                        <input :type="showPassword ? 'text' : 'password'" name="password" required 
                               placeholder="Minimum 8 characters"
                               class="w-full pl-11 pr-12 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#064A78] focus:ring-2 focus:ring-[#064A78]/20 bg-white transition-all">
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-4 top-3 text-slate-400 hover:text-[#064A78]">
                            <span x-show="!showPassword"><i data-lucide="eye" class="w-4 h-4"></i></span>
                            <span x-show="showPassword" x-cloak><i data-lucide="eye-off" class="w-4 h-4"></i></span>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-2">Confirm New Password</label>
                    <div class="relative">
                        <i data-lucide="lock-keyhole" class="w-4 h-4 text-slate-400 absolute left-4 top-3.5"></i>
                        <input :type="showConfirmPassword ? 'text' : 'password'" name="password_confirmation" required 
                               placeholder="Repeat new password"
                               class="w-full pl-11 pr-12 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#064A78] focus:ring-2 focus:ring-[#064A78]/20 bg-white transition-all">
                        <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="absolute right-4 top-3 text-slate-400 hover:text-[#064A78]">
                            <span x-show="!showConfirmPassword"><i data-lucide="eye" class="w-4 h-4"></i></span>
                            <span x-show="showConfirmPassword" x-cloak><i data-lucide="eye-off" class="w-4 h-4"></i></span>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-black text-xs uppercase tracking-wider shadow-lg shadow-[#06345B]/20 transition-all flex items-center justify-center gap-2 group">
                    <span>Update Password & Sign In</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                </button>
            </form>

            <div class="pt-6 border-t border-slate-200/80 flex items-center justify-between text-xs text-slate-500 font-medium">
                <span>Remembered your password?</span>
                <a href="{{ route('login') }}" class="font-black text-[#F4511E] hover:underline">
                    Back to Sign In &rarr;
                </a>
            </div>
        </div>
    </div>

</div>
@endsection

