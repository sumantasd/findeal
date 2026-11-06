@extends('layouts.portal')

@section('portal_title', 'Super Config (ROOT) - FINDEAL Central Admin')
@section('page_title', 'Root Super Administrator Control & Platform Diagnostics')

@section('portal_content')
<div class="space-y-6 max-w-6xl">
    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-[#06345B] via-[#064A78] to-[#0B0F19] text-white p-7 rounded-3xl shadow-lg border border-white/10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full bg-[#F4511E] text-white text-xs font-black uppercase tracking-wider shadow-xs">
                    ROOT Authority Only
                </span>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-bold border border-emerald-500/30">
                    Super Admin Layer Active
                </span>
            </div>
            <h1 class="text-3xl font-black text-white mt-2">Super Admin Platform Configuration</h1>
            <p class="text-sm text-slate-200 mt-1">Global feature flags, platform availability kill-switches, runtime diagnostics, and emergency cache governance.</p>
        </div>
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.super-config.clear-cache') }}" method="POST" onsubmit="return confirm('Clear application view templates and settings cache?');">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs transition flex items-center gap-2 backdrop-blur-xs">
                    <i data-lucide="refresh-cw" class="w-4 h-4 text-[#F4511E]"></i> Flush Cache
                </button>
            </form>

            @if($failedJobsCount > 0)
                <form action="{{ route('admin.super-config.purge-jobs') }}" method="POST" onsubmit="return confirm('Purge {{ $failedJobsCount }} failed queue jobs?');">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-500/80 hover:bg-rose-600 text-white font-bold text-xs transition flex items-center gap-2">
                        <i data-lucide="trash-2" class="w-4 h-4"></i> Purge Failed Jobs ({{ $failedJobsCount }})
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- SECTION 1: GLOBAL PLATFORM FEATURE FLAGS FORM -->
    <form action="{{ route('admin.super-config.update') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-6">
            <div class="flex items-center justify-between border-b pb-3 border-[#E8EDF3]">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center font-bold">
                        <i data-lucide="toggle-right" class="w-5 h-5 text-[#F4511E]"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-[#172B45]">Global Module Enable/Disable Controls</h3>
                        <p class="text-xs text-[#64748B]">Real-time operational switches taking immediate effect across user-facing portals.</p>
                    </div>
                </div>
                <span class="text-xs font-bold text-slate-500 font-mono">Real Backend Effect</span>
            </div>

            <!-- Maintenance Mode Control -->
            <div class="p-4 rounded-xl border border-amber-200 bg-amber-50/60 space-y-3">
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="maintenance_mode" value="1" {{ ($platformFlags['maintenance_mode'] ?? '0') == '1' ? 'checked' : '' }} class="w-5 h-5 text-amber-600 rounded">
                        <div>
                            <span class="text-sm font-black text-amber-900 block">Platform Maintenance Mode</span>
                            <span class="text-xs text-amber-700 block">Redirect all non-admin traffic to the maintenance advisory notice.</span>
                        </div>
                    </label>
                    <span class="px-2.5 py-1 rounded text-[11px] font-bold uppercase {{ ($platformFlags['maintenance_mode'] ?? '0') == '1' ? 'bg-amber-600 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ ($platformFlags['maintenance_mode'] ?? '0') == '1' ? 'Active' : 'Offline' }}
                    </span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-amber-900 mb-1">Public Maintenance Advisory Message</label>
                    <input type="text" name="maintenance_message" value="{{ $platformFlags['maintenance_message'] ?? 'FINDEAL platform is undergoing scheduled maintenance. Please check back shortly.' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-amber-300 focus:outline-none bg-white">
                </div>
            </div>

            <!-- Feature Flags Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl border border-[#E8EDF3] bg-slate-50/50 flex items-start justify-between gap-4">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="dsa_registration_enabled" value="1" {{ ($platformFlags['dsa_registration_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded mt-0.5">
                        <div>
                            <span class="text-xs font-bold text-[#172B45] block">DSA Partner Self-Registration</span>
                            <span class="text-[11px] text-[#64748B] block mt-0.5">Allow loan agents to register new accounts via the public portal.</span>
                        </div>
                    </label>
                </div>

                <div class="p-4 rounded-xl border border-[#E8EDF3] bg-slate-50/50 flex items-start justify-between gap-4">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="customer_applications_enabled" value="1" {{ ($platformFlags['customer_applications_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded mt-0.5">
                        <div>
                            <span class="text-xs font-bold text-[#172B45] block">Customer Online Applications</span>
                            <span class="text-[11px] text-[#64748B] block mt-0.5">Accept direct consumer inbound loan applications.</span>
                        </div>
                    </label>
                </div>

                <div class="p-4 rounded-xl border border-[#E8EDF3] bg-slate-50/50 flex items-start justify-between gap-4">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="auto_commission_calculation" value="1" {{ ($platformFlags['auto_commission_calculation'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded mt-0.5">
                        <div>
                            <span class="text-xs font-bold text-[#172B45] block">Auto Commission Engine</span>
                            <span class="text-[11px] text-[#64748B] block mt-0.5">Automatically trigger rule engine on verified disbursement.</span>
                        </div>
                    </label>
                </div>

                <div class="p-4 rounded-xl border border-[#E8EDF3] bg-slate-50/50 flex items-start justify-between gap-4">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="instant_kyc_verification" value="1" {{ ($platformFlags['instant_kyc_verification'] ?? '0') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded mt-0.5">
                        <div>
                            <span class="text-xs font-bold text-[#172B45] block">Instant Automated KYC</span>
                            <span class="text-[11px] text-[#64748B] block mt-0.5">Automated document verification without officer sign-off.</span>
                        </div>
                    </label>
                </div>

                <div class="p-4 rounded-xl border border-[#E8EDF3] bg-slate-50/50 flex items-start justify-between gap-4">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="public_website_enabled" value="1" {{ ($platformFlags['public_website_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded mt-0.5">
                        <div>
                            <span class="text-xs font-bold text-[#172B45] block">Public Marketing Website</span>
                            <span class="text-[11px] text-[#64748B] block mt-0.5">Serve frontend landing, loan discovery, and article pages.</span>
                        </div>
                    </label>
                </div>

                <div class="p-4 rounded-xl border border-[#E8EDF3] bg-slate-50/50 flex items-start justify-between gap-4">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="sms_simulation_mode" value="1" {{ ($platformFlags['sms_simulation_mode'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded mt-0.5">
                        <div>
                            <span class="text-xs font-bold text-[#172B45] block">SMS Simulation Mode</span>
                            <span class="text-[11px] text-[#64748B] block mt-0.5">Block live cellular SMS dispatch in local development.</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="flex justify-end pt-3 border-t border-[#E8EDF3]">
                <button type="submit" class="px-6 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex items-center gap-2 shadow-xs">
                    <i data-lucide="save" class="w-4 h-4 text-[#F4511E]"></i> Save Root Feature Flags
                </button>
            </div>
        </div>
    </form>

    <!-- SECTION 2: RUNTIME DIAGNOSTICS & SYSTEM ENVIRONMENT -->
    <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b pb-3 border-[#E8EDF3]">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-slate-100 text-[#06345B] flex items-center justify-center font-bold">
                    <i data-lucide="cpu" class="w-5 h-5 text-[#06345B]"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-[#172B45]">Server & Runtime Environment Diagnostics</h3>
                    <p class="text-xs text-[#64748B]">Host configuration, framework version, drivers, and process resource allocations.</p>
                </div>
            </div>
            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 font-bold text-xs rounded-lg border border-emerald-200">
                PHP {{ $diagnostics['php_version'] }} &bull; Laravel {{ $diagnostics['laravel_version'] }}
            </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 text-xs">
            <div class="p-3 bg-slate-50 rounded-xl border border-[#E8EDF3]">
                <span class="text-[10px] uppercase font-bold text-[#64748B]">Operating System</span>
                <p class="font-bold text-[#172B45] mt-1 truncate" title="{{ $diagnostics['server_os'] }}">{{ $diagnostics['server_os'] }}</p>
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-[#E8EDF3]">
                <span class="text-[10px] uppercase font-bold text-[#64748B]">Environment</span>
                <p class="font-bold text-[#06345B] uppercase mt-1">{{ $diagnostics['app_env'] }}</p>
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-[#E8EDF3]">
                <span class="text-[10px] uppercase font-bold text-[#64748B]">Database</span>
                <p class="font-bold text-[#172B45] mt-1">{{ $diagnostics['db_name'] }} ({{ $diagnostics['db_connection'] }})</p>
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-[#E8EDF3]">
                <span class="text-[10px] uppercase font-bold text-[#64748B]">Cache Driver</span>
                <p class="font-bold text-[#172B45] mt-1 font-mono uppercase">{{ $diagnostics['cache_driver'] }}</p>
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-[#E8EDF3]">
                <span class="text-[10px] uppercase font-bold text-[#64748B]">Session Driver</span>
                <p class="font-bold text-[#172B45] mt-1 font-mono uppercase">{{ $diagnostics['session_driver'] }}</p>
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-[#E8EDF3]">
                <span class="text-[10px] uppercase font-bold text-[#64748B]">Queue Driver</span>
                <p class="font-bold text-[#172B45] mt-1 font-mono uppercase">{{ $diagnostics['queue_connection'] }}</p>
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-[#E8EDF3]">
                <span class="text-[10px] uppercase font-bold text-[#64748B]">Memory Limit</span>
                <p class="font-bold text-[#172B45] mt-1 font-mono">{{ $diagnostics['memory_limit'] }}</p>
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-[#E8EDF3]">
                <span class="text-[10px] uppercase font-bold text-[#64748B]">Max Execution Time</span>
                <p class="font-bold text-[#172B45] mt-1 font-mono">{{ $diagnostics['max_execution_time'] }}</p>
            </div>
        </div>
    </div>

    <!-- SECTION 3: ROOT ADMINISTRATORS -->
    <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b pb-3 border-[#E8EDF3]">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center font-bold">
                    <i data-lucide="crown" class="w-5 h-5 text-amber-500"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-[#172B45]">Active Root Administrators (Super Admins)</h3>
                    <p class="text-xs text-[#64748B]">User accounts granted unrestricted root privileges across the entire platform.</p>
                </div>
            </div>
            <span class="px-2.5 py-1 bg-slate-100 text-slate-700 font-bold text-xs rounded-lg">
                {{ count($superAdmins) }} Root Accounts
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($superAdmins as $sa)
                <div class="p-4 bg-slate-50 rounded-xl border border-[#E8EDF3] flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#06345B] to-[#0B0F19] text-white flex items-center justify-center font-black text-sm">
                            {{ strtoupper(substr($sa->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-bold text-xs text-[#172B45]">{{ $sa->name }}</p>
                            <p class="text-[11px] text-[#64748B] font-mono">{{ $sa->email }}</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                        Root Super Admin
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- SECTION 4: RECENT ROOT ACTIVITY AUDIT -->
    <div class="bg-white rounded-2xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-4 border-b border-[#E8EDF3] flex items-center justify-between">
            <h3 class="font-bold text-[#172B45] text-sm flex items-center gap-2">
                <i data-lucide="shield" class="w-4 h-4 text-[#F4511E]"></i> Root Security Audit Trail
            </h3>
            <span class="text-xs text-[#64748B]">Last 20 Platform Events</span>
        </div>

        <div class="divide-y divide-[#E8EDF3] text-xs">
            @forelse($recentLogs as $log)
                <div class="p-4 flex items-center justify-between hover:bg-slate-50/50 transition">
                    <div>
                        <span class="font-bold text-[#172B45]">{{ $log->action }}</span>
                        <span class="block text-[11px] text-[#64748B]">{{ $log->description }}</span>
                        <span class="text-[10px] text-slate-400 mt-0.5 block">Actor: {{ $log->user?->name ?? 'System' }} &bull; IP: {{ $log->ip_address ?: '127.0.0.1' }}</span>
                    </div>
                    <span class="text-[11px] font-mono text-slate-500 whitespace-nowrap">{{ $log->created_at->format('M d, Y - h:i A') }}</span>
                </div>
            @empty
                <div class="p-8 text-center text-slate-400 text-xs">No activity logs recorded yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
