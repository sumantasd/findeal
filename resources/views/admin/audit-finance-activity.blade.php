@extends('layouts.portal')

@section('portal_title', 'Finance Audit Log - FINDEAL Central Admin')
@section('page_title', 'Financial Operations & Ledger Audit Log')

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
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#F4511E]/10 text-[#F4511E]">
                    Financial Remediation Trail
                </span>
                <span class="flex items-center gap-1 text-xs text-emerald-600 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Maker-Checker Enforced
                </span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45] mt-1">Finance Audit Log</h1>
            <p class="text-sm text-[#64748B] mt-0.5">Strictly audited ledger of disbursements, commission approvals, payouts, reversals, and TDS policy actions.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.audit.finance-activity.export', request()->all()) }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E8EDF3] text-sm font-bold text-[#172B45] hover:bg-[#F5F7FA] transition shadow-xs">
                <i data-lucide="download" class="w-4 h-4 text-[#F4511E]"></i> Export CSV
            </a>
        </div>
    </div>

    <!-- Security & Integrity Advisory Alert -->
    <div class="bg-[#06345B]/5 border border-[#06345B]/15 rounded-2xl p-4 flex items-start gap-3">
        <div class="w-8 h-8 rounded-xl bg-[#06345B] text-white flex items-center justify-center shrink-0 mt-0.5">
            <i data-lucide="shield-check" class="w-4 h-4"></i>
        </div>
        <div class="text-xs text-[#172B45]">
            <span class="font-extrabold text-[#06345B] uppercase tracking-wider block mb-0.5">Statutory & Audit Guardrail Active</span>
            Financial events displayed below reflect permanent snapshots created during verified business operations. Records are immutable, read-only, and protected from ad-hoc modification or recalculation. Banking credentials and payment tokens are strictly masked.
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="bg-white p-5 rounded-2xl border border-[#E8EDF3] shadow-xs">
        <form method="GET" action="{{ route('admin.audit.finance-activity') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-[#172B45] mb-1">Search Keyword / Entity</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" 
                           placeholder="Search action, description, ID..." 
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] focus:ring-1 focus:ring-[#F4511E] outline-none">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] mb-1">Financial Operation</label>
                <select name="action" class="w-full py-2 px-3 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
                    <option value="">All Operations</option>
                    <option value="disbursement_verified" {{ ($filters['action'] ?? '') === 'disbursement_verified' ? 'selected' : '' }}>Disbursement Verified</option>
                    <option value="disbursement_reversed" {{ ($filters['action'] ?? '') === 'disbursement_reversed' ? 'selected' : '' }}>Disbursement Reversed</option>
                    <option value="commission_calculated" {{ ($filters['action'] ?? '') === 'commission_calculated' ? 'selected' : '' }}>Commission Calculated</option>
                    <option value="commission_approved" {{ ($filters['action'] ?? '') === 'commission_approved' ? 'selected' : '' }}>Commission Approved</option>
                    <option value="payout_processed" {{ ($filters['action'] ?? '') === 'payout_processed' ? 'selected' : '' }}>Payout Processed</option>
                    <option value="payout_rejected" {{ ($filters['action'] ?? '') === 'payout_rejected' ? 'selected' : '' }}>Payout Rejected</option>
                    <option value="tds_setting_approved" {{ ($filters['action'] ?? '') === 'tds_setting_approved' ? 'selected' : '' }}>TDS Rate Approved</option>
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
                <a href="{{ route('admin.audit.finance-activity') }}" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl transition" title="Reset Filters">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Financial Logs Table Card -->
    <div class="bg-white rounded-2xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-4 border-b border-[#E8EDF3] flex items-center justify-between">
            <h3 class="font-bold text-[#172B45] text-sm flex items-center gap-2">
                <i data-lucide="wallet" class="w-4 h-4 text-[#F4511E]"></i> Financial Operations Log
                <span class="text-xs font-normal text-[#64748B]">({{ $financeLogs->total() }} events recorded)</span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F7FA] text-[#64748B] font-bold uppercase text-[10px] tracking-wider border-b border-[#E8EDF3]">
                    <tr>
                        <th class="p-4">Timestamp</th>
                        <th class="p-4">Operation</th>
                        <th class="p-4">Reference ID</th>
                        <th class="p-4">Loan & Partner</th>
                        <th class="p-4 text-right">Financial Ledger (₹)</th>
                        <th class="p-4">Maker / Checker</th>
                        <th class="p-4">Description</th>
                        <th class="p-4 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3] font-medium text-[#172B45]">
                    @forelse($financeLogs as $log)
                    @php
                        $ctx = $log->financial_context ?? [];
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-mono text-[11px] text-[#64748B] whitespace-nowrap">
                            <span class="font-bold text-[#172B45] block">{{ $log->created_at->format('Y-m-d H:i') }}</span>
                            <span class="text-[10px] text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-md text-[11px] font-bold inline-block {{ str_contains($log->action, 'reversed') || str_contains($log->action, 'rejected') ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                {{ ucwords(str_replace('_', ' ', $log->action)) }}
                            </span>
                        </td>
                        <td class="p-4 whitespace-nowrap font-mono">
                            <span class="font-bold text-[#064A78]">{{ $ctx['reference_id'] ?? ("REF-" . $log->entity_id) }}</span>
                            <span class="block text-[10px] text-slate-400">{{ class_basename($log->entity_type) }}</span>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            @if(!empty($ctx['application_no']))
                                <span class="font-bold text-[#172B45] block">{{ $ctx['application_no'] }}</span>
                            @endif
                            @if(!empty($ctx['partner_name']))
                                <span class="text-[11px] text-[#64748B] flex items-center gap-1">
                                    <i data-lucide="user-check" class="w-3 h-3 text-[#F4511E]"></i> {{ $ctx['partner_name'] }}
                                </span>
                            @else
                                <span class="text-slate-400 italic">Direct / Platform</span>
                            @endif
                        </td>
                        <td class="p-4 text-right whitespace-nowrap font-mono">
                            @if(isset($ctx['gross_amount']))
                                <div class="font-bold text-[#172B45]">₹{{ number_format($ctx['gross_amount'], 2) }}</div>
                                @if(!empty($ctx['tds_amount']))
                                    <div class="text-[10px] text-rose-600 font-semibold">TDS: -₹{{ number_format($ctx['tds_amount'], 2) }}</div>
                                @endif
                                @if(!empty($ctx['net_amount']))
                                    <div class="text-[10px] text-emerald-600 font-bold">Net: ₹{{ number_format($ctx['net_amount'], 2) }}</div>
                                @endif
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <div class="text-[11px]">
                                <span class="text-slate-500 font-bold">By:</span> {{ $log->user?->name ?? 'System' }}
                            </div>
                            @if(!empty($ctx['checker']))
                                <div class="text-[10px] text-emerald-600 font-bold">
                                    <span>Sign-off:</span> {{ $ctx['checker'] }}
                                </div>
                            @endif
                        </td>
                        <td class="p-4 max-w-xs truncate text-[#64748B]" title="{{ $log->description }}">
                            {{ $log->description }}
                        </td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <button @click="showDetails({{ json_encode([
                                'id' => $log->id,
                                'action' => $log->action,
                                'reference' => $ctx['reference_id'] ?? ("REF-" . $log->entity_id),
                                'description' => $log->description,
                                'performed_by' => $log->user?->name ?? 'System',
                                'checker' => $ctx['checker'] ?? 'N/A',
                                'gross' => isset($ctx['gross_amount']) ? number_format($ctx['gross_amount'], 2) : null,
                                'tds' => isset($ctx['tds_amount']) ? number_format($ctx['tds_amount'], 2) : null,
                                'net' => isset($ctx['net_amount']) ? number_format($ctx['net_amount'], 2) : null,
                                'ip_address' => $log->ip_address,
                                'timestamp' => $log->created_at->format('Y-m-d H:i:s'),
                            ]) }})" 
                            class="px-2.5 py-1.5 rounded-lg border border-[#E8EDF3] hover:bg-[#F5F7FA] text-xs font-bold text-[#06345B] transition">
                                Inspect
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-[#64748B]">
                            <i data-lucide="wallet" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-bold">No financial operations found matching criteria.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($financeLogs->hasPages())
        <div class="p-4 border-t border-[#E8EDF3] bg-white">
            {{ $financeLogs->links() }}
        </div>
        @endif
    </div>

    <!-- Financial Inspection Modal -->
    <div x-show="detailModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-[#E8EDF3] space-y-4" @click.away="detailModalOpen = false">
            <div class="flex items-center justify-between border-b pb-3 border-[#E8EDF3]">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-[#F4511E]/10 flex items-center justify-center text-[#F4511E]">
                        <i data-lucide="receipt" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-[#172B45] text-base">Financial Event Audit Trail</h4>
                        <p class="text-[11px] text-[#64748B]">Event Ref: <span class="font-mono font-bold" x-text="selectedLog?.reference"></span></p>
                    </div>
                </div>
                <button @click="detailModalOpen = false" class="p-1 rounded-lg hover:bg-slate-100 text-slate-400">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="space-y-3 text-xs text-[#172B45]">
                <div class="p-3 bg-[#F5F7FA] rounded-xl border border-[#E8EDF3] flex items-center justify-between">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400">Operation</span>
                        <p class="font-bold text-[#06345B] text-sm" x-text="selectedLog?.action"></p>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Timestamp</span>
                        <p class="font-bold text-[#172B45]" x-text="selectedLog?.timestamp"></p>
                    </div>
                </div>

                <template x-if="selectedLog?.gross">
                    <div class="grid grid-cols-3 gap-2 p-3 bg-slate-50 rounded-xl border border-[#E8EDF3] text-center font-mono">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400">Gross</span>
                            <p class="font-bold text-[#172B45] mt-1" x-text="'₹' + selectedLog?.gross"></p>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400">TDS</span>
                            <p class="font-bold text-rose-600 mt-1" x-text="selectedLog?.tds ? ('₹' + selectedLog?.tds) : '₹0.00'"></p>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400">Net Payable</span>
                            <p class="font-bold text-emerald-600 mt-1" x-text="selectedLog?.net ? ('₹' + selectedLog?.net) : ('₹' + selectedLog?.gross)"></p>
                        </div>
                    </div>
                </template>

                <div class="grid grid-cols-2 gap-2">
                    <div class="p-3 bg-white border border-[#E8EDF3] rounded-xl">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Maker (Initiator)</span>
                        <p class="font-bold text-[#172B45] mt-1" x-text="selectedLog?.performed_by"></p>
                    </div>
                    <div class="p-3 bg-white border border-[#E8EDF3] rounded-xl">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Checker (Sign-off)</span>
                        <p class="font-bold text-emerald-700 mt-1" x-text="selectedLog?.checker || 'N/A'"></p>
                    </div>
                </div>

                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400">Audit Description</span>
                    <p class="p-3 bg-white border border-[#E8EDF3] rounded-xl mt-1 text-[#172B45]" x-text="selectedLog?.description"></p>
                </div>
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
