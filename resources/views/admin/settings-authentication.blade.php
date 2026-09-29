@extends('layouts.portal')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#172B45]">Authentication & 2FA Settings</h1>
            <p class="text-slate-500 text-sm mt-1">Manage multi-factor authentication, OTP rules, and login access channels</p>
        </div>
        <span class="px-3 py-1 bg-blue-50 text-[#064A78] rounded-full text-xs font-semibold border border-blue-200">OAuth & OTP Active</span>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 text-emerald-700 rounded-xl text-sm font-medium border border-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 space-y-6">
        @csrf
        
        <div class="space-y-4">
            <h3 class="text-lg font-bold text-[#172B45] border-b pb-2">Multi-Factor Authentication (2FA)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">2FA Policy for Admins</label>
                    <select name="admin_2fa_policy" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                        <option value="required" {{ \App\Models\Setting::get('admin_2fa_policy') == 'required' ? 'selected' : '' }}>Mandatory for all Admin roles</option>
                        <option value="optional" {{ \App\Models\Setting::get('admin_2fa_policy') == 'optional' ? 'selected' : '' }}>Optional (User preference)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">OTP Validity Duration (Minutes)</label>
                    <input type="number" name="otp_expiry_minutes" value="{{ \App\Models\Setting::get('otp_expiry_minutes', 10) }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="text-lg font-bold text-[#172B45] border-b pb-2">Login Methods & SSO</h3>
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="enable_email_otp" id="email_otp" value="1" {{ \App\Models\Setting::get('enable_email_otp', '1') ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded">
                    <label for="email_otp" class="text-sm font-medium text-slate-700">Allow Email OTP Verification during Login</label>
                </div>
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="enable_sms_otp" id="sms_otp" value="1" {{ \App\Models\Setting::get('enable_sms_otp', '1') ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded">
                    <label for="sms_otp" class="text-sm font-medium text-slate-700">Allow Mobile SMS OTP for DSA/Agent Login</label>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-[#F4511E] hover:bg-[#d84315] text-white font-semibold text-sm rounded-xl transition shadow-sm">
                Save Authentication Settings
            </button>
        </div>
    </form>
</div>
@endsection
