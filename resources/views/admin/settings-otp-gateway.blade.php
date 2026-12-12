@extends('layouts.portal')

@section('portal_title', 'OTP Gateway Settings — FINDEAL Admin')
@section('page_title', 'Settings → OTP Gateway')

@section('portal_content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-50 text-[#06345B]">MSG91 Integration</span>
                <span class="text-xs text-slate-400 font-semibold">• Security &amp; Verification</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-[#172B45] tracking-tight mt-1">OTP Gateway Configuration</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Configure MSG91 live OTP templates, security limits, and local development test mode.</p>
        </div>
        <form action="{{ route('admin.settings.otp-gateway.test') }}" method="POST">
            @csrf
            <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-extrabold transition shadow-xs flex items-center gap-2 cursor-pointer">
                <i data-lucide="activity" class="w-4 h-4 text-[#FF8533]"></i>
                <span>Test Gateway Connection</span>
            </button>
        </form>
    </div>

    <!-- Flash Feedback -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2.5">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2.5">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
            <div class="flex items-center gap-2 font-black text-rose-900">
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i> Validation Error
            </div>
            @foreach($errors->all() as $err)
                <p class="pl-6">&bull; {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <!-- Status Visibility Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Gateway</span>
            <div class="mt-1.5 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full {{ $status['gateway_enabled'] ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                <span class="text-sm font-black {{ $status['gateway_enabled'] ? 'text-emerald-700' : 'text-slate-700' }}">
                    {{ $status['gateway_enabled'] ? 'Active' : 'Inactive' }}
                </span>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Current OTP Mode</span>
            <div class="mt-1.5">
                @if($status['active_mode'] === 'msg91_live')
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-black">MSG91 Live</span>
                @elseif($status['active_mode'] === 'development_test')
                    <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 text-xs font-black">Development Test</span>
                @else
                    <span class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 text-xs font-black">Service Unavailable</span>
                @endif
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Last Gateway Test Status</span>
            <div class="mt-1.5 text-xs font-extrabold text-[#172B45]">
                {{ $status['last_test_status'] }}
            </div>
            <p class="text-[10px] text-slate-500 mt-0.5 truncate" title="{{ $status['last_test_message'] }}">
                {{ $status['last_tested_at'] ?? 'Never tested' }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Last Configuration Update</span>
            <div class="mt-1.5 text-xs font-extrabold text-[#172B45]">
                {{ $status['last_updated_at'] ?? 'Default Env Config' }}
            </div>
        </div>
    </div>

    <!-- Settings Form -->
    <form action="{{ route('admin.settings.otp-gateway.save') }}" method="POST" class="space-y-6">
        @csrf

        <!-- A. Gateway Control -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-4">
            <h2 class="text-sm font-black text-[#06345B] uppercase tracking-wider">A. Gateway Control</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-slate-50/60 cursor-pointer">
                    <input type="checkbox" name="msg91_enabled" value="1"
                           {{ old('msg91_enabled', $status['gateway_enabled']) ? 'checked' : '' }}
                           class="mt-0.5 rounded border-slate-300 text-[#06345B] focus:ring-[#06345B]">
                    <div>
                        <span class="block text-xs font-black text-[#172B45]">Enable MSG91 Live OTP Gateway</span>
                        <span class="block text-[11px] text-slate-500 mt-0.5">When active, all 5 OTP workflows dispatch and verify via MSG91 API.</span>
                    </div>
                </label>

                <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 {{ $status['is_local_env'] ? 'bg-amber-50/40 cursor-pointer' : 'bg-slate-100 opacity-70 cursor-not-allowed' }}">
                    <input type="checkbox" name="otp_test_mode_enabled" value="1"
                           {{ $status['is_local_env'] ? '' : 'disabled' }}
                           {{ old('otp_test_mode_enabled', $status['test_mode_enabled']) ? 'checked' : '' }}
                           class="mt-0.5 rounded border-slate-300 text-[#F4511E] focus:ring-[#F4511E]">
                    <div>
                        <span class="block text-xs font-black text-[#172B45]">Development Test OTP Mode</span>
                        <span class="block text-[11px] text-slate-500 mt-0.5">
                            @if($status['is_local_env'])
                                Active only in local/development/testing environments when MSG91 is disabled.
                            @else
                                Disabled automatically in production environments for security.
                            @endif
                        </span>
                    </div>
                </label>
            </div>
        </div>

        <!-- B. API Configuration -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-sm font-black text-[#06345B] uppercase tracking-wider">B. MSG91 API Configuration</h2>
                @if($status['has_auth_key'])
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[11px] font-bold">
                        Saved Key (Encrypted): <span class="font-mono">{{ $status['masked_auth_key'] }}</span>
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">MSG91 Auth Key</label>
                    <input type="password" name="msg91_auth_key" autocomplete="new-password"
                           placeholder="{{ $status['has_auth_key'] ? $status['masked_auth_key'] . ' (leave blank to keep existing)' : 'Enter MSG91 Auth Key' }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold focus:outline-none focus:border-[#06345B]">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Sender ID</label>
                    <input type="text" name="msg91_sender_id" maxlength="12"
                           value="{{ old('msg91_sender_id', $status['sender_id']) }}"
                           placeholder="e.g. FNDEAL"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold focus:outline-none focus:border-[#06345B]">
                </div>
            </div>

            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-1">
                <div class="font-black uppercase tracking-wider text-[11px] flex items-center gap-1.5 text-amber-800">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600 shrink-0"></i>
                    <span>Important: Use MSG91 Template IDs (Not STPL DLT Template IDs)</span>
                </div>
                <p class="leading-relaxed text-amber-800/90">
                    The five template fields below require <strong>MSG91's own Template IDs</strong> from your MSG91 Dashboard (OTP / Templates), <strong>not</strong> the 19-digit STPL DLT Template IDs. Link your DLT Template ID inside MSG91 first, then paste the generated MSG91 Template ID here.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                @foreach($purposeLabels as $purposeKey => $purposeLabel)
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">{{ $purposeLabel }} Template ID</label>
                        <input type="text" name="msg91_template_{{ $purposeKey }}"
                               value="{{ old('msg91_template_' . $purposeKey, $status['templates'][$purposeKey] ?? '') }}"
                               placeholder="MSG91 Template ID for {{ $purposeLabel }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono font-semibold focus:outline-none focus:border-[#06345B]">
                    </div>
                @endforeach
            </div>
        </div>

        <!-- C. OTP Security Configuration -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-4">
            <h2 class="text-sm font-black text-[#06345B] uppercase tracking-wider">C. OTP Security Policy</h2>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Expiry (Minutes)</label>
                    <input type="number" name="otp_expiry_minutes" min="1" max="30" required
                           value="{{ old('otp_expiry_minutes', $status['expiry_minutes']) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Resend Cooldown (Sec)</label>
                    <input type="number" name="otp_resend_cooldown_seconds" min="10" max="300" required
                           value="{{ old('otp_resend_cooldown_seconds', $status['resend_cooldown_seconds']) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Max Verify Attempts</label>
                    <input type="number" name="otp_max_attempts" min="1" max="10" required
                           value="{{ old('otp_max_attempts', $status['max_attempts']) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Max Resend Limit</label>
                    <input type="number" name="otp_max_resend_attempts" min="1" max="10" required
                           value="{{ old('otp_max_resend_attempts', $status['max_resend_attempts']) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-black uppercase tracking-wider shadow-md transition cursor-pointer flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Save OTP Gateway Settings</span>
            </button>
        </div>
    </form>

</div>
@endsection
