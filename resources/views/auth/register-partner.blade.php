@extends('layouts.app')

@section('title', 'Partner Registration - Join the FINDEAL Partner Network')

@section('content')
<div class="min-h-[85vh] flex flex-col lg:flex-row bg-[#F4F7FB]">

    <!-- LEFT SIDE: Partner Network Value Panel -->
    <div class="lg:w-5/12 relative bg-[#06345B] text-white p-8 sm:p-12 lg:p-14 flex flex-col justify-between overflow-hidden">
        <div class="absolute inset-0 opacity-20 pointer-events-none">
            <img src="{{ asset('images/findeal_partner_handshake.jpg') }}" alt="FINDEAL Partner Network" class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 bg-gradient-to-br from-[#06345B]/95 via-[#06345B]/90 to-[#032F4F]/95 pointer-events-none"></div>

        <div class="relative z-10 space-y-6 my-auto py-6">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-[#FF6500]/50 text-orange-300 text-[11px] font-extrabold uppercase tracking-wider">
                <i data-lucide="handshake" class="w-3.5 h-3.5 text-[#FF6500]"></i> Corporate Partner Program
            </span>

            <h1 class="text-3xl sm:text-4xl font-black leading-tight tracking-tight">
                Grow Your Financial Advisory With <span class="text-[#FF6500]">FINDEAL</span>
            </h1>

            <p class="text-slate-200 text-sm leading-relaxed">
                Onboard as an official FINDEAL Partner and offer salaried personal, home, professional, business, and auto loans across 50+ leading banks and NBFCs.
            </p>

            <div class="space-y-3 pt-2 text-xs">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/10">
                    <i data-lucide="building-2" class="w-5 h-5 text-[#FF6500] shrink-0"></i>
                    <div>
                        <span class="font-extrabold block">50+ Institutional Lending Partners</span>
                        <span class="text-slate-300">Single digital portal for multi-lender submissions</span>
                    </div>
                </div>
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/10">
                    <i data-lucide="wallet" class="w-5 h-5 text-[#FF6500] shrink-0"></i>
                    <div>
                        <span class="font-extrabold block">Transparent Commission Payouts</span>
                        <span class="text-slate-300">Real-time disbursement &amp; payout tracking dashboard</span>
                    </div>
                </div>
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/10">
                    <i data-lucide="shield-check" class="w-5 h-5 text-[#FF6500] shrink-0"></i>
                    <div>
                        <span class="font-extrabold block">Dedicated Relationship Support</span>
                        <span class="text-slate-300">Fast-track credit queries &amp; structured KYC onboarding</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-10 text-xs text-slate-300 pt-6 border-t border-white/15">
            Looking for a personal loan instead?
            <a href="{{ route('register.customer') }}" class="text-orange-300 font-extrabold hover:underline ml-1">Register as a Customer &rarr;</a>
        </div>
    </div>

    <!-- RIGHT SIDE: Dedicated Partner Onboarding Form -->
    <div class="lg:w-7/12 flex items-center justify-center p-6 sm:p-10 lg:p-14">
        <div class="max-w-lg w-full">

            <div class="mb-6">
                <h2 class="text-2xl sm:text-3xl font-black text-[#06345B] tracking-tight">Partner Registration</h2>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">Create your FINDEAL Partner account to submit leads and manage payouts.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                    <div class="flex items-center gap-2 font-black text-rose-900">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i> Please correct the following:
                    </div>
                    @foreach ($errors->all() as $error)
                        <p class="pl-6">&bull; {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xl"
                 x-data="{
                    phone: @js(old('phone', '')),
                    sending: false,
                    cooldown: 0,
                    otpMsg: '',
                    otpError: false,
                    async sendOtp() {
                        if (this.sending || this.cooldown > 0) return;
                        this.sending = true;
                        this.otpMsg = '';
                        this.otpError = false;
                        try {
                            const res = await fetch('{{ route('otp.send') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ phone: this.phone, purpose: 'partner_registration' })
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
                            this.sending = false;
                        }
                    }
                 }">
                <form action="{{ route('register.partner.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="prt_name" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Authorized Person Name <span class="text-[#FF6500]">*</span></label>
                            <input id="prt_name" type="text" name="name" required value="{{ old('name') }}"
                                   placeholder="Full name"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                        </div>
                        <div>
                            <label for="prt_company" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Company / Firm Name <span class="text-[#FF6500]">*</span></label>
                            <input id="prt_company" type="text" name="company_name" required value="{{ old('company_name') }}"
                                   placeholder="e.g. Apex Financial Services"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="prt_business_type" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Business Type <span class="text-[#FF6500]">*</span></label>
                            <select id="prt_business_type" name="business_type" required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold bg-white focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                                @foreach(['Individual Partner', 'Proprietorship', 'Partnership Firm', 'Private Limited', 'LLP', 'Financial Advisory'] as $bType)
                                    <option value="{{ $bType }}" {{ old('business_type') === $bType ? 'selected' : '' }}>{{ $bType }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="prt_city" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Operating City <span class="text-[#FF6500]">*</span></label>
                            <input id="prt_city" type="text" name="city" required value="{{ old('city') }}"
                                   placeholder="e.g. Siliguri"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="prt_email" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Business Email <span class="text-[#FF6500]">*</span></label>
                            <input id="prt_email" type="email" name="email" required value="{{ old('email') }}"
                                   placeholder="partner@company.com"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                        </div>
                        <div>
                            <label for="prt_phone" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Mobile Number <span class="text-[#FF6500]">*</span></label>
                            <input id="prt_phone" type="tel" name="phone" required x-model="phone"
                                   placeholder="10-digit mobile number"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                        </div>
                    </div>

                    <!-- Mobile OTP Verification -->
                    <div class="p-3.5 rounded-2xl bg-[#F4F8FC] border border-slate-200 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <label for="prt_otp" class="block text-[11px] font-extrabold text-[#06345B] uppercase tracking-wider">Partner Mobile OTP <span class="text-[#FF6500]">*</span></label>
                            <button type="button" @click="sendOtp()" :disabled="sending || cooldown > 0"
                                    class="px-3.5 py-1.5 rounded-lg bg-[#06345B] hover:bg-[#084273] disabled:opacity-60 text-white text-[11px] font-extrabold transition cursor-pointer">
                                <span x-show="!sending && cooldown === 0">Send OTP</span>
                                <span x-show="sending" x-cloak>Sending...</span>
                                <span x-show="!sending && cooldown > 0" x-cloak x-text="'Resend in ' + cooldown + 's'"></span>
                            </button>
                        </div>
                        <input id="prt_otp" type="text" name="otp_code" required inputmode="numeric" maxlength="8"
                               value="{{ old('otp_code') }}"
                               placeholder="Enter 6-digit OTP"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-mono font-bold bg-white focus:outline-none focus:border-[#06345B]">
                        <template x-if="otpMsg">
                            <p class="text-[11px] font-semibold" :class="otpError ? 'text-rose-700' : 'text-emerald-700'" x-text="otpMsg"></p>
                        </template>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="prt_password" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Password <span class="text-[#FF6500]">*</span></label>
                            <input id="prt_password" type="password" name="password" required
                                   placeholder="Minimum 8 characters"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                        </div>
                        <div>
                            <label for="prt_password_confirmation" class="block text-xs font-extrabold text-[#172B45] uppercase tracking-wider mb-1.5">Confirm Password <span class="text-[#FF6500]">*</span></label>
                            <input id="prt_password_confirmation" type="password" name="password_confirmation" required
                                   placeholder="Re-enter password"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:outline-none focus:border-[#06345B] focus:ring-2 focus:ring-[#06345B]/20">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#06345B] to-[#032F4F] hover:from-[#084273] hover:to-[#043b63] text-white font-extrabold text-sm border border-[#FF6500]/60 shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-2">
                        <i data-lucide="handshake" class="w-4 h-4 text-[#FF8533]"></i>
                        <span>Register as FINDEAL Partner</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                    <div>
                        Already a Partner? <a href="{{ route('login', ['portal' => 'partner']) }}" class="font-extrabold text-[#06345B] hover:underline">Partner Sign In</a>
                    </div>
                    <div>
                        Applying for a loan? <a href="{{ route('register.customer') }}" class="font-extrabold text-[#F15A24] hover:underline">Customer Registration &rarr;</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
