@extends('layouts.portal')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto pb-12" x-data="{ activeTab: 'password' }">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#F4511E] transition">Dashboard</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <a href="{{ route('admin.profile') }}" class="hover:text-[#F4511E] transition">Account</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <span class="text-[#172B45] font-semibold">Security Settings</span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45] tracking-tight">Security & Session Management</h1>
            <p class="text-slate-500 text-sm mt-0.5">Manage administrative credentials, active browser sessions, access logs and platform policies</p>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-3.5 py-1.5 bg-emerald-50 text-emerald-700 rounded-xl text-xs font-bold border border-emerald-200 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Account Protected</span>
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <div class="flex items-center gap-2 font-bold mb-1">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i>
                <span>Security alerts encountered:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5 pl-2">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-2 border-b border-slate-200/80 pb-2">
        <button @click="activeTab = 'password'" 
                :class="activeTab === 'password' ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
            <i data-lucide="key" class="w-4 h-4"></i>
            <span>Password Security</span>
        </button>

        <button @click="activeTab = 'sessions'" 
                :class="activeTab === 'sessions' ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
            <i data-lucide="monitor" class="w-4 h-4"></i>
            <span>Active Sessions ({{ count($sessions ?? []) }})</span>
        </button>

        <button @click="activeTab = 'logs'" 
                :class="activeTab === 'logs' ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
            <i data-lucide="shield" class="w-4 h-4"></i>
            <span>Security History</span>
        </button>

        @if(Auth::user()->isSuperAdmin())
            <button @click="activeTab = 'policy'" 
                    :class="activeTab === 'policy' ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
                <i data-lucide="sliders" class="w-4 h-4"></i>
                <span>Platform Policies</span>
            </button>
        @endif
    </div>

    <!-- TAB 1: PASSWORD SECURITY -->
    <div x-show="activeTab === 'password'" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Password Form -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <div class="flex items-center gap-3 pb-4 mb-6 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center">
                        <i data-lucide="lock" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-[#172B45]">Change Administrator Password</h2>
                        <p class="text-xs text-slate-500">Ensure your account is protected with a unique, high-entropy password</p>
                    </div>
                </div>

                <form action="{{ route('admin.settings.security.password') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Current Password <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" name="current_password" required placeholder="••••••••••••"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition">
                        <span class="block text-[11px] text-slate-400 mt-1">Required to verify your authorized identity.</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                New Password <span class="text-rose-500">*</span>
                            </label>
                            <input type="password" name="password" required minlength="8" placeholder="••••••••••••"
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition">
                            <span class="block text-[11px] text-slate-400 mt-1">Minimum 8 characters.</span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Confirm New Password <span class="text-rose-500">*</span>
                            </label>
                            <input type="password" name="password_confirmation" required minlength="8" placeholder="••••••••••••"
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition">
                            <span class="block text-[11px] text-slate-400 mt-1">Must match new password exactly.</span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                        <button type="submit" class="px-6 py-2.5 bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-bold uppercase tracking-wider rounded-xl transition shadow-sm flex items-center gap-2">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                            <span>Update Password Securely</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Password Tips & Best Practices -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2 text-xs font-bold text-[#06345B] uppercase tracking-wider">
                    <i data-lucide="info" class="w-4 h-4"></i>
                    <span>Password Standard</span>
                </div>

                <ul class="text-xs text-slate-600 space-y-3">
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i>
                        <span>At least 8 characters in length</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i>
                        <span>Mix of uppercase and lowercase letters</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i>
                        <span>Includes numbers and special symbols</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i>
                        <span>Never reused across other platforms</span>
                    </li>
                </ul>

                <div class="pt-4 border-t border-slate-100 text-xs text-slate-500">
                    <p class="font-semibold text-slate-700 mb-1">Session Invalidation</p>
                    <p class="text-[11px] leading-relaxed">Updating your password will keep your current browser active while allowing you to invalidate other active sessions.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: ACTIVE SESSIONS -->
    <div x-show="activeTab === 'sessions'" class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 mb-6 border-b border-slate-100 gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#06345B] flex items-center justify-center">
                        <i data-lucide="monitor" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-[#172B45]">Active Browser Sessions</h2>
                        <p class="text-xs text-slate-500">Manage device sessions currently authenticated to your account</p>
                    </div>
                </div>

                @if(count($sessions ?? []) > 1)
                    <form action="{{ route('admin.settings.security.session.revoke') }}" method="POST" onsubmit="return confirm('Terminate all other active sessions?');">
                        @csrf
                        <input type="hidden" name="session_id" value="all_others">
                        <button type="submit" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold rounded-xl border border-rose-200 transition flex items-center gap-2">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            <span>Revoke All Other Sessions</span>
                        </button>
                    </form>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-3 px-4">Device & Browser</th>
                            <th class="py-3 px-4">IP Address</th>
                            <th class="py-3 px-4">Last Active</th>
                            <th class="py-3 px-4">Session Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($sessions ?? [] as $s)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                            @if(str_contains(strtolower($s->user_agent ?? ''), 'mobile'))
                                                <i data-lucide="smartphone" class="w-4 h-4"></i>
                                            @else
                                                <i data-lucide="laptop" class="w-4 h-4"></i>
                                            @endif
                                        </div>
                                        <div class="max-w-md truncate">
                                            <p class="font-bold text-slate-800 truncate" title="{{ $s->user_agent }}">{{ $s->user_agent ?? 'Unknown Client' }}</p>
                                            <p class="text-[11px] text-slate-400 font-mono">ID: {{ substr($s->id, 0, 16) }}...</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-medium text-slate-700">
                                    {{ $s->ip_address ?? '127.0.0.1' }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $s->last_active_human ?? 'Just now' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($s->is_current)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase tracking-wider">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            Current Device
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[10px] font-bold uppercase tracking-wider">
                                            Active
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    @if($s->is_current)
                                        <span class="text-[11px] text-slate-400 font-medium italic">Active Now</span>
                                    @else
                                        <form action="{{ route('admin.settings.security.session.revoke') }}" method="POST" class="inline-block" onsubmit="return confirm('Revoke this session?');">
                                            @csrf
                                            <input type="hidden" name="session_id" value="{{ $s->id }}">
                                            <button type="submit" class="px-3 py-1 bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-700 rounded-lg text-xs font-semibold transition">
                                                Revoke
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">
                                    <i data-lucide="shield-alert" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                    <p>No active database sessions found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 3: SECURITY HISTORY -->
    <div x-show="activeTab === 'logs'" class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center">
                        <i data-lucide="shield" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-[#172B45]">Security Audit Trail</h2>
                        <p class="text-xs text-slate-500">Record of authentication events, password updates, and session changes</p>
                    </div>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg">Recent Security Events</span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($loginHistory ?? [] as $log)
                    <div class="py-3.5 flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#06345B] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="shield-check" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ $log->description ?? $log->action }}</p>
                                <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-0.5">
                                    <span class="font-mono bg-slate-100 px-1.5 py-0.5 rounded text-slate-600">{{ $log->action }}</span>
                                    <span>•</span>
                                    <span>IP: {{ $log->ip_address ?? '127.0.0.1' }}</span>
                                </div>
                            </div>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-500 whitespace-nowrap">{{ $log->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-xs">
                        <i data-lucide="shield-off" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                        <p>No recent security logs found for this account.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- TAB 4: PLATFORM POLICIES (Super Admin Only) -->
    @if(Auth::user()->isSuperAdmin())
        <div x-show="activeTab === 'policy'" class="space-y-6">
            <form action="{{ route('admin.settings.security.policy') }}" method="POST" class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200/80 space-y-6">
                @csrf
                
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-slate-100 text-[#06345B] flex items-center justify-center">
                        <i data-lucide="sliders" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-[#172B45]">Platform Access & Session Policies</h2>
                        <p class="text-xs text-slate-500">Configure global session timeout, concurrent login policies, and lockout rules</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Session Lifetime (Minutes)</label>
                        <input type="number" name="session_lifetime_minutes" value="{{ $securitySettings['session_lifetime_minutes'] ?? 120 }}" class="w-full px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                        <span class="text-[11px] text-slate-400 mt-1 block">Max duration of active authenticated session</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Inactivity Timeout (Minutes)</label>
                        <input type="number" name="session_inactivity_timeout" value="{{ $securitySettings['session_inactivity_timeout'] ?? 30 }}" class="w-full px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                        <span class="text-[11px] text-slate-400 mt-1 block">Idle duration before automatic session expiration</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Max Failed Login Retries</label>
                        <input type="number" name="max_login_attempts" value="{{ $securitySettings['max_login_attempts'] ?? 5 }}" class="w-full px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                        <span class="text-[11px] text-slate-400 mt-1 block">Failed attempts threshold before lockout</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Account Lockout Duration (Minutes)</label>
                        <input type="number" name="lockout_duration_minutes" value="{{ $securitySettings['lockout_duration_minutes'] ?? 15 }}" class="w-full px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Minimum Password Length</label>
                        <input type="number" name="min_password_length" value="{{ $securitySettings['min_password_length'] ?? 8 }}" class="w-full px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Password Expiry (Days)</label>
                        <input type="number" name="password_expiry_days" value="{{ $securitySettings['password_expiry_days'] ?? 90 }}" class="w-full px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Whitelisted Admin IP Addresses (Comma-separated, leave blank for any)</label>
                        <input type="text" name="ip_whitelist" value="{{ $securitySettings['ip_whitelist'] ?? '' }}" placeholder="e.g. 192.168.1.1, 10.0.0.1" class="w-full px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B] font-mono">
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 pt-2">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-slate-700">
                        <input type="checkbox" name="concurrent_sessions_allowed" value="1" {{ ($securitySettings['concurrent_sessions_allowed'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded">
                        <span>Allow Concurrent Browser Sessions for Same User</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-slate-700">
                        <input type="checkbox" name="require_numeric_password" value="1" {{ ($securitySettings['require_numeric_password'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded">
                        <span>Require Numbers in Passwords</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-slate-700">
                        <input type="checkbox" name="require_special_char_password" value="1" {{ ($securitySettings['require_special_char_password'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded">
                        <span>Require Special Characters</span>
                    </label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs rounded-xl transition flex items-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i> Save Security Policies
                    </button>
                </div>
            </form>

            <!-- Platform-Wide Active Sessions & Force Logout -->
            @if(!empty($allActiveSessions) && count($allActiveSessions) > 0)
                <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 p-6 space-y-4">
                    <div class="flex items-center justify-between border-b pb-3 border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-[#172B45]">Platform-Wide Active User Sessions</h3>
                            <p class="text-xs text-slate-500">Live authenticated sessions across all administrative and staff accounts</p>
                        </div>
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-700 font-bold text-xs rounded-lg">
                            {{ count($allActiveSessions) }} Live Sessions
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px]">
                                <tr>
                                    <th class="p-3">User</th>
                                    <th class="p-3">Role</th>
                                    <th class="p-3">IP Address</th>
                                    <th class="p-3">Last Activity</th>
                                    <th class="p-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @foreach($allActiveSessions as $sess)
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="p-3 font-bold text-[#172B45]">{{ $sess->user_name ?? 'User' }}</td>
                                        <td class="p-3">
                                            <span class="px-2 py-0.5 rounded text-[10px] uppercase font-bold bg-slate-100 text-slate-700">
                                                {{ $sess->user_role ?? 'staff' }}
                                            </span>
                                        </td>
                                        <td class="p-3 font-mono text-slate-600">{{ $sess->ip_address ?: '127.0.0.1' }}</td>
                                        <td class="p-3 text-slate-500">{{ $sess->last_active_human }}</td>
                                        <td class="p-3 text-right">
                                            @if(!$sess->is_current)
                                                <form action="{{ route('admin.settings.security.force-logout') }}" method="POST" onsubmit="return confirm('Are you sure you want to force terminate all sessions for this account?');">
                                                    @csrf
                                                    <input type="hidden" name="user_id" value="{{ $sess->user_id }}">
                                                    <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-xs font-bold transition">
                                                        Force Logout
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs font-bold text-emerald-600">Current Session</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
