@extends('layouts.portal')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#172B45]">Global System Configuration</h1>
            <p class="text-slate-500 text-sm mt-1">Manage core application parameters, branding titles, contact metadata, and locale settings</p>
        </div>
        <span class="px-3 py-1 bg-blue-50 text-[#064A78] rounded-full text-xs font-semibold border border-blue-200">Production Mode</span>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 text-emerald-700 rounded-xl text-sm font-medium border border-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 space-y-6">
        @csrf
        
        <div class="space-y-4">
            <h3 class="text-lg font-bold text-[#172B45] border-b pb-2">General Metadata</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Platform Name</label>
                    <input type="text" name="site_name" value="{{ \App\Models\Setting::get('site_name', 'FINDEAL') }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Support Email Address</label>
                    <input type="email" name="support_email" value="{{ \App\Models\Setting::get('support_email', 'support@findeal.in') }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Support Phone Helpline</label>
                    <input type="text" name="support_phone" value="{{ \App\Models\Setting::get('support_phone', '+91 1800 123 4567') }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Default Currency Symbol</label>
                    <input type="text" name="currency_symbol" value="{{ \App\Models\Setting::get('currency_symbol', '₹') }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="text-lg font-bold text-[#172B45] border-b pb-2">Operational Defaults</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Default Loan Application Commission %</label>
                    <input type="text" name="default_commission_pct" value="{{ \App\Models\Setting::get('default_commission_pct', '1.5') }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Auto-Assign Leads to Operations</label>
                    <select name="auto_assign_leads" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                        <option value="1" {{ \App\Models\Setting::get('auto_assign_leads', '1') ? 'selected' : '' }}>Enabled (Round-Robin Distribution)</option>
                        <option value="0" {{ \App\Models\Setting::get('auto_assign_leads', '1') ? '' : 'selected' }}>Disabled (Manual Queue)</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-[#F4511E] hover:bg-[#d84315] text-white font-semibold text-sm rounded-xl transition shadow-sm">
                Save System Configuration
            </button>
        </div>
    </form>
</div>
@endsection
