@extends('layouts.portal')

@section('portal_title', 'Partner Profile - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Partner Profile</h1>
            <p class="text-slate-500 text-sm">View partner credentials, tier status, and update contact & payout bank details.</p>
        </div>
        @if($partner->isOperationalApproved())
        <a href="{{ route('partner.kyc') }}" class="px-5 py-2.5 rounded-2xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-xs tracking-wider uppercase shadow-md transition flex items-center gap-2">
            <i data-lucide="shield-check" class="w-4 h-4 text-[#F4511E]"></i> Check Partner KYC Status
        </a>
        @else
        <a href="{{ route('partner.application-status') }}" class="px-5 py-2.5 rounded-2xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-xs tracking-wider uppercase shadow-md transition flex items-center gap-2">
            <i data-lucide="clock" class="w-4 h-4 text-[#F4511E]"></i> View Application Status
        </a>
        @endif
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600"></i>
                <span>{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-600"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
            @foreach($errors->all() as $err)
                <p>&bull; {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <!-- Profile Overview Hero Box -->
    <div class="bg-gradient-to-r from-[#06345B] via-[#064A78] to-[#0B0F19] text-white p-8 rounded-3xl shadow-xl border border-white/10 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="flex items-center gap-5">
            <div class="w-16 h-16 rounded-2xl bg-[#F4511E] text-white font-black flex items-center justify-center text-2xl shadow-lg border-2 border-white/20">
                {{ strtoupper(substr($partner->company_name ?? Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-2xl font-black">{{ $partner->company_name ?? Auth::user()->name }}</h2>
                <p class="text-slate-300 text-xs font-mono mt-1">Partner Code: <strong class="text-white font-bold">{{ $partner->partner_code ?: 'Pending Activation' }}</strong> &bull; Member Since: {{ $partner->created_at->format('d M Y') }}</p>
                <div class="flex items-center gap-2 mt-2">
                    <span class="px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 border border-amber-400/30 text-xs font-black uppercase tracking-wider">
                        {{ $partner->tier ?? 'Gold' }} Tier
                    </span>
                    <span class="px-3 py-1 rounded-full bg-emerald-400/20 text-emerald-300 border border-emerald-400/30 text-xs font-extrabold capitalize">
                        Status: {{ $partner->status ?? 'Active' }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-sky-400/20 text-sky-200 border border-sky-400/30 text-xs font-extrabold capitalize">
                        KYC: {{ $partner->kyc->verification_status ?? 'Pending' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Read-Only Personal, Contact & Business Information -->
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-xs space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                <i data-lucide="building" class="w-5 h-5 text-[#F4511E]"></i> Personal, Business &amp; Contact Information
            </h3>
            <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
                Read-Only (Admin Managed)
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-xs">
            <div>
                <label class="block font-bold text-slate-500 mb-1">Partner / Full Name</label>
                <input type="text" value="{{ Auth::user()->name }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-bold text-slate-700">
            </div>
            <div>
                <label class="block font-bold text-slate-500 mb-1">Email Address</label>
                <input type="email" value="{{ Auth::user()->email }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-600 font-bold">
            </div>
            <div>
                <label class="block font-bold text-slate-500 mb-1">Registered Mobile</label>
                <input type="text" value="+91 {{ Auth::user()->phone }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-bold text-slate-700">
            </div>
            <div>
                <label class="block font-bold text-slate-500 mb-1">PAN Number</label>
                <input type="text" value="{{ $partner->pan_number ?: ($franchiseApp?->pan_number ?: '—') }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-mono font-bold text-slate-700">
            </div>
            <div>
                <label class="block font-bold text-slate-500 mb-1">Business / Centre Name</label>
                <input type="text" value="{{ $partner->company_name }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-bold text-slate-700">
            </div>
            <div>
                <label class="block font-bold text-slate-500 mb-1">Applicant Category / Type</label>
                <input type="text" value="{{ $partner->applicant_category ?: $partner->business_type }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-bold text-slate-700">
            </div>
            <div class="sm:col-span-2 md:col-span-3">
                <label class="block font-bold text-slate-500 mb-1">Address</label>
                <input type="text" value="{{ $franchiseApp?->business_address ?: ($franchiseApp?->residential_address ?: '—') }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-medium text-slate-700">
            </div>
            <div>
                <label class="block font-bold text-slate-500 mb-1">District / City</label>
                <input type="text" value="{{ $franchiseApp?->district ?: ($franchiseApp?->village_town ?: '—') }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-medium text-slate-700">
            </div>
            <div>
                <label class="block font-bold text-slate-500 mb-1">State</label>
                <input type="text" value="{{ $franchiseApp?->state ?: '—' }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-medium text-slate-700">
            </div>
            <div>
                <label class="block font-bold text-slate-500 mb-1">PIN Code</label>
                <input type="text" value="{{ $franchiseApp?->pincode ?: '—' }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-medium text-slate-700">
            </div>
        </div>
    </div>

    <!-- Payout Bank Account Details -->
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-xs space-y-4">
        @php
            $hasSubmittedBank = !empty($partner->account_number) || !empty($partner->bank_name);
            $acct = (string) ($partner->account_number ?? '');
            $maskedAcct = $acct !== '' ? str_repeat('X', max(4, strlen($acct) - 4)) . substr($acct, -4) : '—';
        @endphp
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <h4 class="font-extrabold text-slate-900 text-base flex items-center gap-2">
                <i data-lucide="landmark" class="w-5 h-5 text-emerald-600"></i> Payout Bank Account Details
            </h4>
            @if(!$partner->isOperationalApproved())
                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">Awaiting Admin Approval</span>
            @elseif($hasSubmittedBank)
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">Submitted &amp; Locked</span>
            @else
                <span class="px-3 py-1 rounded-full bg-sky-100 text-sky-800 text-[11px] font-bold">Awaiting Submission</span>
            @endif
        </div>

        @if(!$partner->isOperationalApproved())
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 font-semibold">
                Payout bank account details can be submitted only after Admin approves your Partner application and activates your Partner Code.
            </div>
        @elseif($hasSubmittedBank)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-500 mb-1">Bank Name</label>
                    <input type="text" value="{{ $partner->bank_name }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-bold text-slate-700">
                </div>
                <div>
                    <label class="block font-bold text-slate-500 mb-1">Account Number (Masked)</label>
                    <input type="text" value="{{ $maskedAcct }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-mono font-bold text-slate-700">
                </div>
                <div>
                    <label class="block font-bold text-slate-500 mb-1">IFSC Code</label>
                    <input type="text" value="{{ $partner->ifsc_code }}" readonly disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-mono font-bold text-slate-700 uppercase">
                </div>
            </div>
            <p class="text-[11px] text-slate-500">Submitted bank details are locked for security. Please raise a support ticket to request Admin verification for any correction.</p>
        @else
            <form action="{{ route('partner.profile.update') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Bank Name *</label>
                        <input type="text" name="bank_name" value="{{ old('bank_name') }}" required placeholder="e.g. HDFC Bank" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-800">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Account Number *</label>
                        <input type="text" name="account_number" value="{{ old('account_number') }}" required inputmode="numeric" placeholder="9–18 digit account number" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-800">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">IFSC Code *</label>
                        <input type="text" name="ifsc_code" value="{{ old('ifsc_code') }}" required maxlength="11" placeholder="e.g. HDFC0001234" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-800 uppercase">
                    </div>
                </div>
                <div class="pt-2 flex justify-end">
                    <button type="submit" class="px-7 py-3 rounded-2xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-xs uppercase tracking-wider shadow-md transition cursor-pointer">
                        Submit Bank Details
                    </button>
                </div>
            </form>
        @endif
    </div>

    <!-- Change Password Security Card -->
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-xs space-y-4">
        <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
            <i data-lucide="lock" class="w-5 h-5 text-amber-500"></i> Account Security & Password
        </h3>

        <form action="{{ route('partner.profile.password') }}" method="POST" class="space-y-4 text-xs max-w-xl">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">Current Password *</label>
                <input type="password" name="current_password" required placeholder="Enter current password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">New Password * (Min 8 characters)</label>
                <input type="password" name="new_password" required minlength="8" placeholder="Enter new strong password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Confirm New Password *</label>
                <input type="password" name="new_password_confirmation" required minlength="8" placeholder="Re-type new password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]">
            </div>
            <div>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-extrabold uppercase tracking-wider transition shadow-sm">
                    Update Password
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
