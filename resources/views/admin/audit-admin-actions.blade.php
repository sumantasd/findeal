@extends('layouts.portal')

@section('portal_title', 'Admin Activity Logs - FINDEAL Central Admin')
@section('page_title', 'Centralized Admin Activity & Audit Trail')

@section('portal_content')
<div class="space-y-6" x-data="{
    detailModalOpen: false,
    selectedLog: null,
    showDetails(log) {
        this.selectedLog = log;
        this.detailModalOpen = true;
    }
}">
    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#06345B]/10 text-[#06345B]">
                    Security & Compliance
                </span>
                <span class="flex items-center gap-1 text-xs text-emerald-600 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Immutable Ledger Active
                </span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45] mt-1">Admin Activity Logs</h1>
            <p class="text-sm text-[#64748B] mt-0.5">Comprehensive audit trail capturing all administrative operations, entity changes, and sensitive security events.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.audit.admin-actions.export', request()->all()) }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E8EDF3] text-sm font-bold text-[#172B45] hover:bg-[#F5F7FA] transition shadow-xs">
                <i data-lucide="download" class="w-4 h-4 text-[#F4511E]"></i> Export CSV
            </a>
        </div>
    </div>

    <!-- KPI Statistics -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-[#E8EDF3] shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-[#64748B] uppercase tracking-wider">Total Operations</span>
                <div class="w-8 h-8 rounded-lg bg-[#06345B]/10 flex items-center justify-center text-[#06345B]">
                    <i data-lucide="activity" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-[#172B45] mt-2">{{ number_format($stats['total_actions']) }}</p>
            <p class="text-xs text-[#64748B] mt-1 font-medium">Recorded in immutable audit table</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#E8EDF3] shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-[#64748B] uppercase tracking-wider">Today's Actions</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-emerald-600 mt-2">{{ number_format($stats['today_actions']) }}</p>
            <p class="text-xs text-[#64748B] mt-1 font-medium">Logged in last 24 hours</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#E8EDF3] shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-[#64748B] uppercase tracking-wider">Sensitive Operations</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center text-amber-600">
                    <i data-lucide="shield-alert" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-amber-600 mt-2">{{ number_format($stats['sensitive_actions']) }}</p>
            <p class="text-xs text-[#64748B] mt-1 font-medium">Payouts, commissions, roles, TDS</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#E8EDF3] shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-[#64748B] uppercase tracking-wider">Active Actors</span>
                <div class="w-8 h-8 rounded-lg bg-[#064A78]/10 flex items-center justify-center text-[#064A78]">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-[#064A78] mt-2">{{ number_format($stats['unique_users']) }}</p>
            <p class="text-xs text-[#64748B] mt-1 font-medium">Distinct user accounts</p>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="bg-white p-5 rounded-2xl border border-[#E8EDF3] shadow-xs">
        <form method="GET" action="{{ route('admin.audit.admin-actions') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-[#172B45] mb-1">Search Keywords</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" 
                           placeholder="Search action, description, IP..." 
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] focus:ring-1 focus:ring-[#F4511E] outline-none">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] mb-1">Module</label>
                <select name="module" class="w-full py-2 px-3 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
                    <option value="">All Modules</option>
                    <option value="finance" {{ ($filters['module'] ?? '') === 'finance' ? 'selected' : '' }}>Finance & Payouts</option>
                    <option value="documents" {{ ($filters['module'] ?? '') === 'documents' ? 'selected' : '' }}>Documents & KYC</option>
                    <option value="security" {{ ($filters['module'] ?? '') === 'security' ? 'selected' : '' }}>Security & Auth</option>
                    <option value="staff" {{ ($filters['module'] ?? '') === 'staff' ? 'selected' : '' }}>Staff & Operations</option>
                    <option value="loans" {{ ($filters['module'] ?? '') === 'loans' ? 'selected' : '' }}>Loan Applications</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] mb-1">Actor User</label>
                <select name="user_id" class="w-full py-2 px-3 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
                    <option value="">All Users</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ ($filters['user_id'] ?? '') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ strtoupper($u->role) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] mb-1">From Date</label>
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" 
                       class="w-full py-2 px-3 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] mb-1">To Date</label>
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" 
                       class="w-full py-2 px-3 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 px-3 bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs rounded-xl transition">
                    Filter
                </button>
                <a href="{{ route('admin.audit.admin-actions') }}" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl transition" title="Reset Filters">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Logs Table Card -->
    <div class="bg-white rounded-2xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-4 border-b border-[#E8EDF3] flex items-center justify-between">
            <h3 class="font-bold text-[#172B45] text-sm flex items-center gap-2">
                <i data-lucide="list" class="w-4 h-4 text-[#F4511E]"></i> Activity Records
                <span class="text-xs font-normal text-[#64748B]">({{ $logs->total() }} matching events)</span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F7FA] text-[#64748B] font-bold uppercase text-[10px] tracking-wider border-b border-[#E8EDF3]">
                    <tr>
                        <th class="p-4">Timestamp</th>
                        <th class="p-4">Actor</th>
                        <th class="p-4">Action</th>
                        <th class="p-4">Target Entity</th>
                        <th class="p-4">Description</th>
                        <th class="p-4">IP & Device</th>
                        <th class="p-4 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3] font-medium text-[#172B45]">
                    @forelse($logs as $log)
                    @php
                        $isSensitive = str_contains($log->action, 'payout') || str_contains($log->action, 'commission') || str_contains($log->action, 'tds') || str_contains($log->action, 'role') || str_contains($log->action, 'session');
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-mono text-[11px] text-[#64748B] whitespace-nowrap">
                            <span class="font-bold text-[#172B45] block">{{ $log->created_at->format('Y-m-d H:i') }}</span>
                            <span class="text-[10px] text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-slate-100 flex items-center justify-center font-bold text-xs text-[#06345B]">
                                    {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-[#172B45]">{{ $log->user?->name ?? 'System' }}</p>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded font-extrabold uppercase {{ ($log->user?->role === 'super_admin') ? 'bg-[#06345B] text-white' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $log->user?->role ?? 'automated' }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-md text-[11px] font-bold inline-block {{ $isSensitive ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-[#06345B]/10 text-[#06345B]' }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            @if($log->entity_type)
                                <span class="text-[11px] font-mono text-[#064A78] font-bold">
                                    {{ class_basename($log->entity_type) }} #{{ $log->entity_id }}
                                </span>
                            @else
                                <span class="text-slate-400 italic">None</span>
                            @endif
                        </td>
                        <td class="p-4 max-w-xs truncate text-[#64748B]" title="{{ $log->description }}">
                            {{ $log->description }}
                        </td>
                        <td class="p-4 text-[11px] text-[#64748B] whitespace-nowrap">
                            <div class="font-mono text-slate-700">{{ $log->ip_address ?: '127.0.0.1' }}</div>
                            <div class="text-[10px] text-slate-400 truncate max-w-[140px]" title="{{ $log->user_agent }}">
                                {{ $log->user_agent ? substr($log->user_agent, 0, 25) . '...' : 'Unknown' }}
                            </div>
                        </td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <button @click="showDetails({{ json_encode([
                                'id' => $log->id,
                                'action' => $log->action,
                                'description' => $log->description,
                                'user_name' => $log->user?->name ?? 'System',
                                'user_role' => $log->user?->role ?? 'N/A',
                                'ip_address' => $log->ip_address,
                                'user_agent' => $log->user_agent,
                                'entity_type' => $log->entity_type,
                                'entity_id' => $log->entity_id,
                                'properties' => $log->properties,
                                'timestamp' => $log->created_at->format('Y-m-d H:i:s'),
                            ]) }})" 
                            class="px-2.5 py-1.5 rounded-lg border border-[#E8EDF3] hover:bg-[#F5F7FA] text-xs font-bold text-[#06345B] transition">
                                Inspect
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-[#64748B]">
                            <i data-lucide="shield-check" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-bold">No activity logs matching the criteria.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
        <div class="p-4 border-t border-[#E8EDF3] bg-white">
            {{ $logs->links() }}
        </div>
        @endif
    </div>

    <!-- Activity Detail Modal -->
    <div x-show="detailModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-[#E8EDF3] space-y-4" @click.away="detailModalOpen = false">
            <div class="flex items-center justify-between border-b pb-3 border-[#E8EDF3]">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-[#06345B]/10 flex items-center justify-center text-[#06345B]">
                        <i data-lucide="info" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-[#172B45] text-base">Activity Record Inspection</h4>
                        <p class="text-[11px] text-[#64748B]">Log Entry #<span x-text="selectedLog?.id"></span></p>
                    </div>
                </div>
                <button @click="detailModalOpen = false" class="p-1 rounded-lg hover:bg-slate-100 text-slate-400">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="space-y-3 text-xs text-[#172B45]">
                <div class="grid grid-cols-2 gap-2 p-3 bg-[#F5F7FA] rounded-xl border border-[#E8EDF3]">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400">Action</span>
                        <p class="font-bold text-[#06345B]" x-text="selectedLog?.action"></p>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400">Timestamp</span>
                        <p class="font-bold text-[#172B45]" x-text="selectedLog?.timestamp"></p>
                    </div>
                    <div class="mt-2">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Actor</span>
                        <p class="font-bold text-[#172B45]" x-text="selectedLog?.user_name + ' (' + selectedLog?.user_role + ')'"></p>
                    </div>
                    <div class="mt-2">
                        <span class="text-[10px] uppercase font-bold text-slate-400">IP Address</span>
                        <p class="font-mono text-[#172B45]" x-text="selectedLog?.ip_address || '127.0.0.1'"></p>
                    </div>
                </div>

                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400">Description</span>
                    <p class="p-3 bg-white border border-[#E8EDF3] rounded-xl mt-1 text-[#172B45]" x-text="selectedLog?.description"></p>
                </div>

                <template x-if="selectedLog?.entity_type">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400">Target Entity</span>
                        <p class="p-2 bg-slate-50 border border-[#E8EDF3] rounded-lg mt-1 font-mono text-[11px] text-[#064A78]">
                            <span x-text="selectedLog?.entity_type"></span> (ID: <span x-text="selectedLog?.entity_id"></span>)
                        </p>
                    </div>
                </template>

                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400">Client Agent</span>
                    <p class="p-2 bg-slate-50 border border-[#E8EDF3] rounded-lg mt-1 font-mono text-[10px] text-slate-600 truncate" x-text="selectedLog?.user_agent"></p>
                </div>

                <template x-if="selectedLog?.properties && Object.keys(selectedLog.properties).length > 0">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400">Captured Properties</span>
                        <pre class="p-2.5 bg-slate-900 text-emerald-400 rounded-xl mt-1 text-[10px] overflow-x-auto max-h-40" x-text="JSON.stringify(selectedLog?.properties, null, 2)"></pre>
                    </div>
                </template>
            </div>

            <div class="pt-2 border-t border-[#E8EDF3] flex justify-end">
                <button @click="detailModalOpen = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
