@extends('layouts.portal')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#172B45]">Security Settings</h1>
            <p class="text-slate-500 text-sm mt-1">Configure session policies, password strength, and platform protection rules</p>
        </div>
        <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-xs font-semibold border border-emerald-200">System Protected</span>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 text-emerald-700 rounded-xl text-sm font-medium border border-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 space-y-6">
        @csrf
        
        <div class="space-y-4">
            <h3 class="text-lg font-bold text-[#172B45] border-b pb-2">Session & Access Control</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Session Lifetime (Minutes)</label>
                    <input type="number" name="session_lifetime" value="{{ \App\Models\Setting::get('session_lifetime', 120) }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Max Failed Login Attempts</label>
                    <input type="number" name="max_login_attempts" value="{{ \App\Models\Setting::get('max_login_attempts', 5) }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="text-lg font-bold text-[#172B45] border-b pb-2">Password Policy</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Minimum Password Length</label>
                    <input type="number" name="min_password_length" value="{{ \App\Models\Setting::get('min_password_length', 8) }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Password Expiry (Days, 0 to Disable)</label>
                    <input type="number" name="password_expiry_days" value="{{ \App\Models\Setting::get('password_expiry_days', 90) }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" name="require_special_chars" id="req_spec" value="1" {{ \App\Models\Setting::get('require_special_chars', '1') ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded">
                <label for="req_spec" class="text-sm font-medium text-slate-700">Require numbers and special characters in passwords</label>
            </div>
        </div>

        <div class="pt-4 border-t flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-[#F4511E] hover:bg-[#d84315] text-white font-semibold text-sm rounded-xl transition shadow-sm">
                Save Security Settings
            </button>
        </div>
    </form>
</div>
@endsection
