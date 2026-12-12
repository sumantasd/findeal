@extends('layouts.app')

@section('title', 'Customer Registration - FINDEAL Financial Marketplace')

@section('content')
@php
    $isPreVerified = !empty($verifiedReg);
    $initialName = old('name', $verifiedReg['name'] ?? '');
    $initialPhone = old('phone', $verifiedReg['phone'] ?? ($pendingLead['phone'] ?? ''));
    $initialStep = $isPreVerified ? 2 : 1;
@endphp
<div class="py-10 sm:py-16 bg-[#F4F7FB] min-h-[85vh]">
    <div class="max-w-xl mx-auto px-4 sm:px-6"
         x-data="{
            step: {{ $initialStep }},
            name: @js($initialName),
            phone: @js($initialPhone),
            otpSent: {{ $isPreVerified ? 'true' : 'false' }},
            otpVerified: {{ $isPreVerified ? 'true' : 'false' }},
            verifiedPhone: @js($verifiedReg['phone'] ?? ''),
            otpCode: '',
            sendingOtp: false,
            verifyingOtp: false,
            submittingForm: false,
            cooldown: 0,
            statusMsg: '',
            statusError: false,

            async sendOtp() {
                if (this.sendingOtp || this.cooldown > 0) return;
                if (!this.name || this.name.trim().length < 2) {
                    this.statusMsg = 'Please enter your full name first.';
                    this.statusError = true;
                    return;
                }
                this.sendingOtp = true;
                this.statusMsg = 'Sending OTP via SMS gateway. Please wait...';
                this.statusError = false;
                try {
                    const res = await fetch('{{ route('otp.send') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            phone: this.phone,
                            purpose: 'customer_registration'
                        })
                    });
                    const data = await res.json();
                    this.statusMsg = data.message || 'Unable to send OTP.';
                    this.statusError = !data.success;
                    if (data.success) {
                        this.otpSent = true;
                        this.otpVerified = false;
                        if (data.cooldown_seconds) {
                            this.cooldown = data.cooldown_seconds;
                            const timer = setInterval(() => {
                                this.cooldown--;
                                if (this.cooldown <= 0) clearInterval(timer);
                            }, 1000);
                        }
                    }
                } catch (e) {
                    this.statusMsg = 'Network error while requesting OTP. Please try again.';
                    this.statusError = true;
                } finally {
                    this.sendingOtp = false;
                }
            },

            async verifyOtp() {
                if (this.verifyingOtp) return;
                this.verifyingOtp = true;
                this.statusMsg = 'Verifying OTP. Please wait...';
                this.statusError = false;
                try {
                    const res = await fetch('{{ route('register.customer.verify-otp') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            name: this.name,
                            phone: this.phone,
                            otp_code: this.otpCode
                        })
                    });
                    const data = await res.json();
                    this.statusMsg = data.message || 'Unable to verify OTP.';
                    this.statusError = !data.success;
                    if (data.success) {
                        this.otpVerified = true;
                        this.verifiedPhone = data.verified_phone;
                        this.phone = data.verified_phone;
                        this.step = 2;
                    }
                } catch (e) {
                    this.statusMsg = 'Network error while verifying OTP. Please try again.';
                    this.statusError = true;
                } finally {
                    this.verifyingOtp = false;
                }
            },

            goToStep2() {
                if (!this.otpVerified) return;
                this.step = 2;
            }
         }">

        <!-- Header -->
        <div class="text-center mb-6">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-[#F15A24] text-[11px] font-extrabold uppercase tracking-wider mb-3">
                <i data-lucide="user-check" class="w-3.5 h-3.5"></i> Customer Registration
            </span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#06345B] tracking-tight">Create Your Customer Account</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1.5 font-medium">
                @if(!empty($pendingLead))
                    Verify your mobile number to link and continue your saved loan enquiry.
                @else
                    Quick two-step registration using your mobile number.
                @endif
            </p>
        </div>

        <!-- Saved Eligibility Lead Continuation Banner -->
        @if(!empty($pendingLead))
            <div class="mb-5 rounded-2xl bg-[#06345B] text-white p-4 sm:p-5 shadow-lg border border-[#06345B]">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-white/15">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#FF6500]"></span>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-orange-300">Saved Eligibility Enquiry</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full bg-white/10 font-mono text-[11px] font-bold">
                        Ref #{{ $pendingLead['lead_code'] }}
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-3 pt-2.5 text-xs">
                    <div>
                        <span class="block text-[10px] text-slate-300 uppercase font-bold">Loan Category</span>
                        <span class="font-extrabold">{{ $pendingLead['category_label'] }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-300 uppercase font-bold">Amount</span>
                        <span class="font-extrabold">₹{{ number_format($pendingLead['requested_amount']) }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-300 uppercase font-bold">Mobile</span>
                        <span class="font-extrabold">+91 {{ $pendingLead['phone'] }}</span>
                    </div>
                </div>
                <div class="mt-3 pt-2.5 border-t border-white/15 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="text-slate-200 font-medium">Already have a Customer account?</span>
                    <a href="{{ route('login', ['portal' => 'customer']) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#FF6500] hover:bg-[#e55a00] text-white font-extrabold transition">
                        <span>Sign In to Continue</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-start gap-2.5">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('info'))
            <div class="mb-4 p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 text-xs font-semibold">
                {{ session('info') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                <div class="flex items-center gap-2 font-black text-rose-900">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i> Please correct the following:
                </div>
                @foreach ($errors->all() as $error)
                    <p class="pl-6">&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Two-Step Registration Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xl space-y-6">

            <!-- Step Progress Indicator -->
            <div class="space-y-2.5">
                <div class="flex items-center justify-between text-xs font-extrabold">
                    <span class="text-[#06345B]">
                        <span x-show="step === 1">Step 1 of 2 &bull; Mobile Verification</span>
                        <span x-show="step === 2" x-cloak>Step 2 of 2 &bull; Complete Profile</span>
                    </span>
                    <span class="text-[11px] font-bold" :class="otpVerified ? 'text-emerald-600' : 'text-slate-400'" x-text="otpVerified ? 'Mobile Verified' : 'OTP Required'"></span>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div class="h-2 rounded-full bg-[#FF6500]"></div>
                    <div class="h-2 rounded-full transition-colors" :class="step === 2 ? 'bg-[#FF6500]' : 'bg-slate-200'"></div>
                </div>
            </div>

            <!-- STEP 1: Basic Info & Mobile OTP -->
            <div x-show="step === 1" class="space-y-4">
                <div>
                    <label for="cust_name" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Full Name <span class="text-[#FF6500]">*</span></label>
                    <input id="cust_name" type="text" x-model="name" required
                           placeholder="Enter your full name"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                </div>

                <div>
                    <label for="cust_phone" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Mobile Number <span class="text-[#FF6500]">*</span></label>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <div class="relative flex-1">
                            <span class="absolute left-3.5 top-3.5 text-xs font-bold text-slate-400 select-none">+91</span>
                            <input id="cust_phone" type="tel" x-model="phone" required
                                   :readonly="otpVerified"
                                   inputmode="numeric" maxlength="14"
                                   placeholder="10-digit mobile number"
                                   class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20 read-only:bg-slate-50">
                        </div>
                        <button type="button" @click="sendOtp()" :disabled="sendingOtp || cooldown > 0 || otpVerified"
                                class="px-5 py-3 rounded-xl bg-[#06345B] hover:bg-[#084273] disabled:opacity-60 disabled:cursor-not-allowed text-white text-xs font-extrabold shrink-0 transition cursor-pointer min-h-[46px]">
                            <span x-show="!sendingOtp && cooldown === 0 && !otpSent">Send OTP</span>
                            <span x-show="!sendingOtp && cooldown === 0 && otpSent && !otpVerified" x-cloak>Resend OTP</span>
                            <span x-show="otpVerified" x-cloak>Verified</span>
                            <span x-show="sendingOtp" x-cloak>Sending...</span>
                            <span x-show="!sendingOtp && cooldown > 0" x-cloak x-text="'Resend in ' + cooldown + 's'"></span>
                        </button>
                    </div>
                </div>

                <!-- Status Feedback -->
                <template x-if="statusMsg">
                    <div class="p-3 rounded-xl text-xs font-semibold border"
                         :class="statusError ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800'"
                         x-text="statusMsg"></div>
                </template>

                <!-- OTP Verification Box (shown after Send OTP) -->
                <div x-show="otpSent && !otpVerified" x-cloak class="p-4 rounded-2xl bg-[#F4F8FC] border border-slate-200 space-y-3">
                    <label for="cust_otp_input" class="block text-xs font-extrabold text-[#06345B] uppercase tracking-wider">
                        Enter 6-Digit Verification OTP <span class="text-[#FF6500]">*</span>
                    </label>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input id="cust_otp_input" type="text" x-model="otpCode" inputmode="numeric" maxlength="8"
                               placeholder="Enter 6-digit OTP"
                               class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-mono font-bold bg-white focus:outline-none focus:border-[#06345B]">
                        <button type="button" @click="verifyOtp()" :disabled="verifyingOtp || !otpCode"
                                class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#e04615] disabled:opacity-60 text-white text-xs font-black uppercase tracking-wider transition cursor-pointer min-h-[44px]">
                            <span x-show="!verifyingOtp">Verify OTP</span>
                            <span x-show="verifyingOtp" x-cloak>Verifying...</span>
                        </button>
                    </div>
                </div>

                <!-- Continue to Next Step (Enabled only after verified) -->
                <div class="pt-2">
                    <button type="button" @click="goToStep2()" :disabled="!otpVerified"
                            class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#FF6500] to-[#F15A24] disabled:from-slate-300 disabled:to-slate-300 disabled:cursor-not-allowed text-white font-extrabold text-sm shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <span>Continue to Next Step</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 2: Complete Customer Profile -->
            <form x-show="step === 2" x-cloak
                  action="{{ route('register.customer.store') }}" method="POST"
                  @submit="if(submittingForm){ $event.preventDefault(); return; } submittingForm = true;"
                  class="space-y-4">
                @csrf
                <input type="hidden" name="name" :value="name">
                <input type="hidden" name="phone" :value="verifiedPhone || phone">

                <!-- Verified Mobile Identity Summary -->
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2 text-emerald-900 font-bold">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                        <span>Verified Mobile: <strong class="font-mono">+91 <span x-text="verifiedPhone || phone"></span></strong></span>
                    </div>
                    <button type="button" @click="step = 1" class="text-[11px] font-extrabold text-[#06345B] hover:underline cursor-pointer">
                        &larr; Back to Step 1
                    </button>
                </div>

                <div>
                    <label for="cust_email" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">
                        Email Address <span class="text-slate-400 font-semibold normal-case">(Optional)</span>
                    </label>
                    <input id="cust_email" type="email" name="email" value="{{ old('email') }}"
                           placeholder="you@example.com (optional)"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                </div>

                <div>
                    <label for="cust_city" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">
                        Current City
                    </label>
                    <input id="cust_city" type="text" name="city" value="{{ old('city') }}"
                           placeholder="e.g. Siliguri, Kolkata, Bengaluru"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="cust_password" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Password <span class="text-[#FF6500]">*</span></label>
                        <input id="cust_password" type="password" name="password" required
                               placeholder="Minimum 8 characters"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                    </div>
                    <div>
                        <label for="cust_password_confirmation" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Confirm Password <span class="text-[#FF6500]">*</span></label>
                        <input id="cust_password_confirmation" type="password" name="password_confirmation" required
                               placeholder="Re-enter password"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                    </div>
                </div>

                <button type="submit" :disabled="submittingForm"
                        class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#FF6500] to-[#F15A24] hover:from-[#e55a00] hover:to-[#d94d1a] disabled:opacity-60 text-white font-extrabold text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-2">
                    <span x-show="!submittingForm">Create Customer Account</span>
                    <span x-show="submittingForm" x-cloak>Creating Account...</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>

            <!-- Optional Restart Registration (if verified in session) -->
            @if($isPreVerified)
                <form action="{{ route('register.customer.reset') }}" method="POST" class="text-center">
                    @csrf
                    <button type="submit" class="text-[11px] font-bold text-slate-500 hover:text-[#F4511E] underline cursor-pointer">
                        Use a different mobile number
                    </button>
                </form>
            @endif

            <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                <div>
                    Already registered? <a href="{{ route('login', ['portal' => 'customer']) }}" class="font-extrabold text-[#06345B] hover:text-[#FF6500] hover:underline">Customer Sign In</a>
                </div>
                <div>
                    Business Partner? <a href="{{ route('register.partner') }}" class="font-extrabold text-[#F15A24] hover:underline">Partner Registration &rarr;</a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
