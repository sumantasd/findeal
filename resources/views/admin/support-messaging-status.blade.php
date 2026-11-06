@extends('layouts.portal')

@section('portal_title', 'SMS & Messaging Gateway Status - FINDEAL Admin')
@section('page_title', 'SmartPing SMS Gateway & OTP Messaging Monitor')

@section('portal_content')
<div class="space-y-6">

    <!-- KPI Summary Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Carrier Gateway</p>
                <h3 class="text-base font-black text-[#172B45] mt-1">SmartPing DLT</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Telecom Regulatory Compliant</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="radio" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Operating Mode</p>
                <h3 class="text-base font-black {{ $status['status'] === 'LIVE_READY' ? 'text-emerald-600' : 'text-amber-600' }} mt-1">
                    {{ str_replace('_', ' ', $status['status']) }}
                </h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Driver: {{ $status['active_driver'] }}</span>
            </div>
            <div class="w-11 h-11 rounded-2xl {{ $status['status'] === 'LIVE_READY' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }} flex items-center justify-center">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Dispatches</p>
                <h3 class="text-2xl font-black text-[#06345B] mt-1">{{ $status['stats']['total_dispatches'] }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">{{ $status['stats']['simulated_dispatches'] }} simulated runs</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="send" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sender ID (DLT)</p>
                <h3 class="text-2xl font-black text-[#F4511E] mt-1 font-mono">{{ $status['sender_id'] }}</h3>
                <span class="text-[10px] text-emerald-700/80 font-semibold block mt-0.5">Whitelisted Header</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#F4511E]/10 text-[#F4511E] flex items-center justify-center">
                <i data-lucide="message-square" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">SMS & OTP Carrier Gateway Diagnostic Desk</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Monitoring SmartPing enterprise routing, rate limits, masked credential security, and transactional OTP logs.</p>
        </div>
        <form action="{{ route('admin.support.messaging-status.test') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                <i data-lucide="activity" class="w-4 h-4 text-[#F4511E]"></i> Run Gateway Health Ping
            </button>
        </form>
    </div>

    <!-- Feedback Alerts -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- Gateway Configuration & OTP Security Parameters -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Masked Carrier Credentials -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-[#172B45] flex items-center gap-2">
                    <i data-lucide="key" class="w-4 h-4 text-[#F4511E]"></i> SmartPing Gateway Integration
                </h3>
                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-md border border-emerald-200">
                    <i data-lucide="lock" class="w-3 h-3"></i> Redacted In Transit
                </span>
            </div>

            <div class="divide-y divide-slate-100 text-xs">
                <div class="py-2.5 flex items-center justify-between">
                    <span class="font-bold text-slate-500">API Endpoint URL</span>
                    <span class="font-mono text-slate-700">{{ $status['api_url'] }}</span>
                </div>
                <div class="py-2.5 flex items-center justify-between">
                    <span class="font-bold text-slate-500">Carrier Username</span>
                    <span class="font-mono font-bold text-[#06345B]">{{ $status['masked_username'] }}</span>
                </div>
                <div class="py-2.5 flex items-center justify-between">
                    <span class="font-bold text-slate-500">Carrier API Token / Password</span>
                    <span class="font-mono text-slate-400">{{ $status['masked_password'] }}</span>
                </div>
                <div class="py-2.5 flex items-center justify-between">
                    <span class="font-bold text-slate-500">Sender ID / Header</span>
                    <span class="font-mono font-black text-[#F4511E]">{{ $status['sender_id'] }}</span>
                </div>
                <div class="py-2.5 flex items-center justify-between">
                    <span class="font-bold text-slate-500">DLT Principal Entity ID</span>
                    <span class="font-mono {{ $status['entity_id_configured'] ? 'text-emerald-600 font-bold' : 'text-slate-400' }}">
                        {{ $status['entity_id_configured'] ? 'Configured (In Environment)' : 'Not Set' }}
                    </span>
                </div>
                <div class="py-2.5 flex items-center justify-between">
                    <span class="font-bold text-slate-500">Registered DLT Template ID</span>
                    <span class="font-mono {{ $status['template_id_configured'] ? 'text-emerald-600 font-bold' : 'text-slate-400' }}">
                        {{ $status['template_id_configured'] ? 'Configured' : 'Not Set' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- OTP Security Policy -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-extrabold text-[#172B45] flex items-center gap-2">
                <i data-lucide="shield" class="w-4 h-4 text-[#F4511E]"></i> OTP Security Governance
            </h3>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-0.5">
                    <span class="text-[10px] uppercase font-bold text-slate-400">PIN Code Length</span>
                    <div class="text-lg font-black text-[#06345B] font-mono">{{ $status['otp_policy']['length'] }} Digits</div>
                    <span class="text-[10px] text-slate-400">Cryptographic random</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-0.5">
                    <span class="text-[10px] uppercase font-bold text-slate-400">Token Lifetime</span>
                    <div class="text-lg font-black text-emerald-600 font-mono">{{ $status['otp_policy']['expiry_minutes'] }} Minutes</div>
                    <span class="text-[10px] text-slate-400">Auto-invalidation window</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-0.5">
                    <span class="text-[10px] uppercase font-bold text-slate-400">Max Validation Attempts</span>
                    <div class="text-lg font-black text-rose-600 font-mono">{{ $status['otp_policy']['max_attempts'] }} Retries</div>
                    <span class="text-[10px] text-slate-400">Locks on 5 failed tries</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-0.5">
                    <span class="text-[10px] uppercase font-bold text-slate-400">Resend Cooldown</span>
                    <div class="text-lg font-black text-[#F4511E] font-mono">{{ $status['otp_policy']['resend_cooldown_seconds'] }} Sec</div>
                    <span class="text-[10px] text-slate-400">Prevents flood attacks</span>
                </div>
            </div>

            <div class="p-3.5 rounded-2xl bg-blue-50/60 border border-blue-200/60 text-blue-900 text-[11px] leading-relaxed">
                <strong>Local Development Safeguard:</strong> The system runs with default driver <code class="bg-blue-100 px-1 py-0.5 rounded text-blue-800">test</code>. Live SMS dispatches are locked to prevent inadvertent carrier billing or real dispatches during local development.
            </div>
        </div>
    </div>

    <!-- Recent SMS Transmission Audit Logs -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-extrabold text-[#172B45]">Carrier Dispatch Log (Masked Data Stream)</h3>
                <p class="text-xs text-slate-400 font-medium mt-0.5">All mobile numbers are masked to maintain customer confidentiality and privacy compliance.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-[#06345B]/10 text-[#06345B]">
                {{ $status['stats']['successful_dispatches'] }} Dispatches Logged
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Timestamp</th>
                        <th class="py-4 px-4">Recipient Phone</th>
                        <th class="py-4 px-4">Message Type</th>
                        <th class="py-4 px-4">Gateway</th>
                        <th class="py-4 px-4">Message ID</th>
                        <th class="py-4 px-4">Delivery Status</th>
                        <th class="py-4 px-6 text-right">Simulation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($status['recent_logs'] as $log)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6 font-mono text-slate-500">
                            {{ $log->created_at?->format('d M Y, H:i:s') }}
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-slate-700">
                            {{ $log->masked_phone }}
                        </td>
                        <td class="py-4 px-4 font-bold text-[#06345B] capitalize">
                            {{ str_replace('_', ' ', $log->message_type) }}
                        </td>
                        <td class="py-4 px-4 font-mono text-slate-600">
                            {{ $log->gateway }}
                        </td>
                        <td class="py-4 px-4 font-mono text-slate-500 text-[11px]">
                            {{ $log->gateway_message_id ?? 'N/A' }}
                        </td>
                        <td class="py-4 px-4">
                            @if(in_array($log->status, ['DELIVERED_TO_GATEWAY', 'SIMULATED']))
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $log->status }}
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-rose-50 text-rose-700 border border-rose-200">
                                    {{ $log->status }}
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            @if($log->is_simulation)
                                <span class="inline-flex items-center gap-1 text-[10px] font-extrabold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200">
                                    <i data-lucide="shield" class="w-3 h-3"></i> Simulated
                                </span>
                            @else
                                <span class="text-[10px] font-bold text-emerald-700">Carrier Dispatched</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400 font-semibold">No SMS carrier dispatches logged. Run a health ping above to record an audit check.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
