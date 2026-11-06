@extends('layouts.portal')

@section('portal_title', 'Authentication Rules - FINDEAL Central Admin')
@section('page_title', 'Authentication Policies, OTP Rules & Gateway Governance')

@section('portal_content')
<div class="space-y-6 max-w-5xl">
    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#06345B]/10 text-[#06345B]">
                    Security Protocol
                </span>
                <span class="flex items-center gap-1 text-xs text-emerald-600 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> SmartPing Gateway Configured
                </span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45] mt-1">Authentication Rules</h1>
            <p class="text-sm text-[#64748B] mt-0.5">Manage centralized login policies, multi-factor authentication (2FA), OTP validity thresholds, and SMS simulation controls.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-xs font-bold text-[#172B45] border border-[#E8EDF3]">
                SMS Provider: <span class="text-[#F4511E] uppercase font-mono">SmartPing DLT</span>
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold space-y-1">
            @foreach($errors->all() as $err)
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i>
                    <span>{{ $err }}</span>
                </div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.settings.authentication.save') }}" method="POST" class="space-y-6">
        @csrf

        <!-- SECTION 1: LOGIN CHANNELS & MULTI-FACTOR AUTH -->
        <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-[#E8EDF3]">
                <div class="w-8 h-8 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                    <i data-lucide="shield" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-[#172B45]">Login Channels & Multi-Factor Auth (2FA)</h3>
                    <p class="text-xs text-[#64748B]">Permitted login avenues and mandatory two-factor authentication enforcement.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Two-Factor Authentication (2FA) Policy</label>
                    <select name="two_factor_auth_policy" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
                        <option value="disabled" {{ ($settings['two_factor_auth_policy'] ?? '') === 'disabled' ? 'selected' : '' }}>Disabled (Standard login only)</option>
                        <option value="optional" {{ ($settings['two_factor_auth_policy'] ?? 'optional') === 'optional' ? 'selected' : '' }}>Optional (User opt-in via profile)</option>
                        <option value="enforced_admin" {{ ($settings['two_factor_auth_policy'] ?? '') === 'enforced_admin' ? 'selected' : '' }}>Enforced for Administrators Only</option>
                        <option value="enforced_all" {{ ($settings['two_factor_auth_policy'] ?? '') === 'enforced_all' ? 'selected' : '' }}>Mandatory for All Portal Users</option>
                    </select>
                    <span class="text-[11px] text-[#64748B] mt-1 block">Determines when SMS/Email OTP verification is required on login.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Default Primary Provider</label>
                    <input type="text" readonly value="SmartPing Enterprise SMS Gateway" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-slate-50 text-slate-600 font-mono">
                    <span class="text-[11px] text-[#64748B] mt-1 block">Production DLT registered header with template IDs.</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 pt-2">
                <label class="flex items-center gap-2 p-3 rounded-xl border border-[#E8EDF3] hover:bg-slate-50 cursor-pointer text-xs font-bold text-[#172B45]">
                    <input type="checkbox" name="password_login_enabled" value="1" {{ ($settings['password_login_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded">
                    <span>Password Login</span>
                </label>

                <label class="flex items-center gap-2 p-3 rounded-xl border border-[#E8EDF3] hover:bg-slate-50 cursor-pointer text-xs font-bold text-[#172B45]">
                    <input type="checkbox" name="otp_login_enabled" value="1" {{ ($settings['otp_login_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded">
                    <span>OTP Instant Login</span>
                </label>

                <label class="flex items-center gap-2 p-3 rounded-xl border border-[#E8EDF3] hover:bg-slate-50 cursor-pointer text-xs font-bold text-[#172B45]">
                    <input type="checkbox" name="mobile_verification_required" value="1" {{ ($settings['mobile_verification_required'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded">
                    <span>Mandatory Mobile Verify</span>
                </label>

                <label class="flex items-center gap-2 p-3 rounded-xl border border-[#E8EDF3] hover:bg-slate-50 cursor-pointer text-xs font-bold text-[#172B45]">
                    <input type="checkbox" name="email_verification_required" value="1" {{ ($settings['email_verification_required'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded">
                    <span>Mandatory Email Verify</span>
                </label>
            </div>
        </div>

        <!-- SECTION 2: OTP PARAMETERS & RATE LIMITING -->
        <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-[#E8EDF3]">
                <div class="w-8 h-8 rounded-xl bg-[#F4511E]/10 text-[#F4511E] flex items-center justify-center">
                    <i data-lucide="timer" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-[#172B45]">OTP Lifespan & Rate Limiting Thresholds</h3>
                    <p class="text-xs text-[#64748B]">Timing parameters and anti-brute-force defenses guarding one-time passcodes.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">OTP Expiry Duration (Seconds)</label>
                    <input type="number" name="otp_expiry_seconds" value="{{ $settings['otp_expiry_seconds'] ?? 300 }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                    <span class="text-[11px] text-[#64748B] mt-1 block">Default: 300 seconds (5 minutes).</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Resend Cooldown (Seconds)</label>
                    <input type="number" name="otp_resend_cooldown_seconds" value="{{ $settings['otp_resend_cooldown_seconds'] ?? 60 }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                    <span class="text-[11px] text-[#64748B] mt-1 block">Cooldown interval before user can request re-dispatch.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Max Retries Before Invalidation</label>
                    <input type="number" name="max_otp_retry_attempts" value="{{ $settings['max_otp_retry_attempts'] ?? 3 }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                    <span class="text-[11px] text-[#64748B] mt-1 block">Number of invalid attempts permitted per OTP session.</span>
                </div>
            </div>
        </div>

        <!-- SECTION 3: SMS SIMULATION & PRODUCTION SAFETY -->
        <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i data-lucide="radio" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-[#172B45]">SMS Simulation & Dispatch Protocol</h3>
                        <p class="text-xs text-[#64748B]">Development safety controls preventing unauthorized external cellular charges.</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                    Local Dev Safeguard
                </span>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl border border-[#E8EDF3] space-y-2">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="sms_simulation_mode" value="1" {{ ($settings['sms_simulation_mode'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded mt-0.5">
                    <div>
                        <span class="text-xs font-bold text-[#172B45] block">Enable SMS Simulation Mode (Recommended in Development)</span>
                        <span class="text-[11px] text-[#64748B] block mt-0.5">
                            When active, OTPs and transactional notifications are logged to the database (<code class="text-[#06345B] font-mono">sms_logs</code>) but will NOT be dispatched to real cellular phone numbers.
                        </span>
                    </div>
                </label>
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-6 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i> Save Authentication Rules
            </button>
        </div>
    </form>
</div>
@endsection
