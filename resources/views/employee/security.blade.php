@extends('layouts.portal')

@section('portal_title', 'Security Settings - Staff Operations')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Security & Authentication Settings')

@section('portal_content')
<div class="space-y-6" x-data="{ 
    newPass: '', 
    confirmPass: '',
    get strength() {
        let score = 0;
        if (this.newPass.length >= 8) score++;
        if (/[A-Z]/.test(this.newPass)) score++;
        if (/[0-9]/.test(this.newPass)) score++;
        if (/[^A-Za-z0-9]/.test(this.newPass)) score++;
        return score;
    }
}">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Security & Access Management</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Manage your credentials, update your access password, and review active session information.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left 2 Cols: Update Password Form -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                        <i data-lucide="key-round" class="w-4 h-4 text-[#F4511E]"></i>
                        Update Account Password
                    </h2>
                    <span class="text-xs text-slate-400">Min 8 characters</span>
                </div>

                <form action="{{ route('employee.security.password') }}" method="POST" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Current Password <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" name="current_password" required placeholder="Enter current password"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                New Password <span class="text-rose-500">*</span>
                            </label>
                            <input type="password" name="password" x-model="newPass" required placeholder="Min 8 characters"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Confirm New Password <span class="text-rose-500">*</span>
                            </label>
                            <input type="password" name="password_confirmation" x-model="confirmPass" required placeholder="Repeat new password"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none">
                        </div>
                    </div>

                    <!-- Password Strength Meter -->
                    <div x-show="newPass.length > 0" class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-2">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="font-bold text-slate-600">Password Strength:</span>
                            <span class="font-bold" :class="{
                                'text-rose-500': strength <= 1,
                                'text-amber-500': strength == 2,
                                'text-sky-500': strength == 3,
                                'text-emerald-600': strength >= 4
                            }" x-text="strength <= 1 ? 'Weak' : (strength == 2 ? 'Fair' : (strength == 3 ? 'Good' : 'Strong'))"></span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden">
                            <div class="h-1.5 rounded-full transition-all duration-300" :style="'width: ' + (strength * 25) + '%'"
                                 :class="{
                                     'bg-rose-500': strength <= 1,
                                     'bg-amber-500': strength == 2,
                                     'bg-sky-500': strength == 3,
                                     'bg-emerald-500': strength >= 4
                                 }"></div>
                        </div>
                        <p class="text-[10px] text-slate-400">Include uppercase letters, numbers, and symbols for high security.</p>
                    </div>

                    <div class="pt-2 text-right">
                        <button type="submit" class="px-6 py-3 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shadow-md">
                            Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right 1 Col: Session & Security Checklist -->
        <div class="space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="shield-alert" class="w-4 h-4 text-sky-600"></i>
                    Session & Security Audit
                </h2>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Current Access IP</span>
                        <span class="font-mono font-bold text-slate-800">{{ request()->ip() }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">System Role</span>
                        <span class="font-bold text-emerald-600 uppercase">{{ $user->role }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Account Status</span>
                        <span class="font-bold text-slate-800">{{ ucfirst($user->status ?? 'active') }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Last Password Change</span>
                        <span class="font-bold text-slate-800">{{ $user->updated_at->format('d M Y, h:i A') }}</span>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-sky-50/70 border border-sky-100 text-[11px] text-sky-900 space-y-1.5 leading-relaxed">
                    <div class="font-bold flex items-center gap-1.5">
                        <i data-lucide="info" class="w-3.5 h-3.5 text-sky-600"></i>
                        Staff Compliance Notice:
                    </div>
                    <p class="text-slate-600">
                        Staff accounts are bound by FINDEAL data protection standards. Never share your credentials or leave your terminal unattended.
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

