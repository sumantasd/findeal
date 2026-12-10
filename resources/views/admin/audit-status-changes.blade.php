@extends('layouts.portal')

@section('portal_title', 'Status Change Trail - FINDEAL Central Admin')
@section('page_title', 'Entity Lifecycle & Status Change Audit Trail')

@section('portal_content')
<div class="space-y-6" x-data="{
    detailModalOpen: false,
    selectedItem: null,
    showDetails(item) {
        this.selectedItem = item;
        this.detailModalOpen = true;
    }
}">
    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#06345B]/10 text-[#06345B]">
                    Lifecycle Audit
                </span>
                <span class="flex items-center gap-1 text-xs text-emerald-600 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Complete Historical Trace
                </span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45] mt-1">Status Change Trail</h1>
            <p class="text-sm text-[#64748B] mt-0.5">Chronological record of state transitions across loans, partner accounts, employees, verifications, and financial entities.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.audit.status-changes.export', request()->all()) }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E8EDF3] text-sm font-bold text-[#172B45] hover:bg-[#F5F7FA] transition shadow-xs">
                <i data-lucide="download" class="w-4 h-4 text-[#F4511E]"></i> Export CSV
            </a>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="bg-white p-5 rounded-2xl border border-[#E8EDF3] shadow-xs">
        <form method="GET" action="{{ route('admin.audit.status-changes') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-[#172B45] mb-1">Search Reference / Notes</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" 
                           placeholder="Search reference, reason, status..." 
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] focus:ring-1 focus:ring-[#F4511E] outline-none">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] mb-1">Domain Module</label>
                <select name="module" class="w-full py-2 px-3 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
                    <option value="">All Modules</option>
                    <option value="loans" {{ ($filters['module'] ?? '') === 'loans' ? 'selected' : '' }}>Loan Applications</option>
                    <option value="agents" {{ ($filters['module'] ?? '') === 'agents' ? 'selected' : '' }}>FINDEAL Partners</option>
                    <option value="staff" {{ ($filters['module'] ?? '') === 'staff' ? 'selected' : '' }}>Staff & Operations</option>
                    <option value="finance" {{ ($filters['module'] ?? '') === 'finance' ? 'selected' : '' }}>Commissions & Payouts</option>
                    <option value="support" {{ ($filters['module'] ?? '') === 'support' ? 'selected' : '' }}>Support Tickets</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] mb-1">Changed By</label>
                <select name="changed_by" class="w-full py-2 px-3 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
                    <option value="">All Users</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ ($filters['changed_by'] ?? '') == $u->id ? 'selected' : '' }}>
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
                <a href="{{ route('admin.audit.status-changes') }}" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl transition" title="Reset Filters">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Status Changes Table Card -->
    <div class="bg-white rounded-2xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-4 border-b border-[#E8EDF3] flex items-center justify-between">
            <h3 class="font-bold text-[#172B45] text-sm flex items-center gap-2">
                <i data-lucide="git-commit" class="w-4 h-4 text-[#F4511E]"></i> Status Transitions
                <span class="text-xs font-normal text-[#64748B]">({{ $changes->total() }} recorded transitions)</span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F7FA] text-[#64748B] font-bold uppercase text-[10px] tracking-wider border-b border-[#E8EDF3]">
                    <tr>
                        <th class="p-4">Timestamp</th>
                        <th class="p-4">Entity Reference</th>
                        <th class="p-4">Module</th>
                        <th class="p-4">Transition Flow</th>
                        <th class="p-4">Modified By</th>
                        <th class="p-4">Reason / Remarks</th>
                        <th class="p-4 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3] font-medium text-[#172B45]">
                    @forelse($changes as $chg)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-mono text-[11px] text-[#64748B] whitespace-nowrap">
                            <span class="font-bold text-[#172B45] block">{{ $chg->created_at->format('Y-m-d H:i') }}</span>
                            <span class="text-[10px] text-slate-400">{{ $chg->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="p-4 whitespace-nowrap font-mono">
                            <span class="font-bold text-[#064A78]">{{ $chg->reference_no ?? ('ID-' . $chg->record_id) }}</span>
                            <span class="block text-[10px] text-slate-400">{{ $chg->record_type }}</span>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700">
                                {{ $chg->module }}
                            </span>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-500 font-semibold text-[11px]">
                                    {{ $chg->previous_status ?: 'Initial' }}
                                </span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-slate-400"></i>
                                <span class="px-2 py-0.5 rounded font-bold text-[11px] {{ in_array(strtolower($chg->new_status), ['approved', 'disbursed', 'active', 'resolved', 'paid']) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : (in_array(strtolower($chg->new_status), ['rejected', 'cancelled', 'suspended']) ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-blue-50 text-blue-700 border border-blue-200') }}">
                                    {{ $chg->new_status }}
                                </span>
                            </div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <p class="font-bold text-[#172B45]">{{ $chg->user?->name ?? 'System' }}</p>
                            <span class="text-[10px] text-slate-400 uppercase font-bold">{{ $chg->user_role ?? 'Automated' }}</span>
                        </td>
                        <td class="p-4 max-w-xs truncate text-[#64748B]" title="{{ $chg->change_reason }}">
                            {{ $chg->change_reason ?: 'Standard workflow transition' }}
                        </td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <button @click="showDetails({{ json_encode([
                                'id' => $chg->id,
                                'reference' => $chg->reference_no ?? ('ID-' . $chg->record_id),
                                'record_type' => $chg->record_type,
                                'module' => $chg->module,
                                'previous_status' => $chg->previous_status ?: 'Initial',
                                'new_status' => $chg->new_status,
                                'user_name' => $chg->user?->name ?? 'System',
                                'user_role' => $chg->user_role ?? 'Automated',
                                'change_reason' => $chg->change_reason,
                                'timestamp' => $chg->created_at->format('Y-m-d H:i:s'),
                            ]) }})" 
                            class="px-2.5 py-1.5 rounded-lg border border-[#E8EDF3] hover:bg-[#F5F7FA] text-xs font-bold text-[#06345B] transition">
                                Inspect
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-[#64748B]">
                            <i data-lucide="git-commit" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-bold">No status transitions matching the filter.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($changes->hasPages())
        <div class="p-4 border-t border-[#E8EDF3] bg-white">
            {{ $changes->links() }}
        </div>
        @endif
    </div>

    <!-- Transition Detail Modal -->
    <div x-show="detailModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-[#E8EDF3] space-y-4" @click.away="detailModalOpen = false">
            <div class="flex items-center justify-between border-b pb-3 border-[#E8EDF3]">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-[#06345B]/10 flex items-center justify-center text-[#06345B]">
                        <i data-lucide="git-commit" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-[#172B45] text-base">Transition Record Inspection</h4>
                        <p class="text-[11px] text-[#64748B]">Transition Log #<span x-text="selectedItem?.id"></span></p>
                    </div>
                </div>
                <button @click="detailModalOpen = false" class="p-1 rounded-lg hover:bg-slate-100 text-slate-400">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="space-y-3 text-xs text-[#172B45]">
                <div class="p-3 bg-[#F5F7FA] rounded-xl border border-[#E8EDF3] flex items-center justify-between">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400">Entity</span>
                        <p class="font-bold text-[#06345B] text-sm" x-text="selectedItem?.reference"></p>
                        <p class="text-[10px] text-slate-500" x-text="selectedItem?.record_type + ' (' + selectedItem?.module + ')'"></p>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Recorded At</span>
                        <p class="font-bold text-[#172B45]" x-text="selectedItem?.timestamp"></p>
                    </div>
                </div>

                <div class="p-3 bg-white border border-[#E8EDF3] rounded-xl">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1">Status Shift</span>
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-lg bg-slate-100 text-slate-600 font-bold flex-1 text-center" x-text="selectedItem?.previous_status"></div>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-slate-400"></i>
                        <div class="p-2 rounded-lg bg-[#06345B] text-white font-bold flex-1 text-center" x-text="selectedItem?.new_status"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div class="p-3 bg-slate-50 rounded-xl border border-[#E8EDF3]">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Actor</span>
                        <p class="font-bold text-[#172B45] mt-1" x-text="selectedItem?.user_name"></p>
                        <p class="text-[10px] text-slate-500 uppercase font-semibold" x-text="selectedItem?.user_role"></p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-[#E8EDF3]">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Domain</span>
                        <p class="font-bold text-[#06345B] uppercase mt-1" x-text="selectedItem?.module"></p>
                        <p class="text-[10px] text-slate-500">Automated Audit Tracker</p>
                    </div>
                </div>

                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400">Remarks / Reason</span>
                    <p class="p-3 bg-white border border-[#E8EDF3] rounded-xl mt-1 text-[#172B45]" x-text="selectedItem?.change_reason || 'No specific remarks provided.'"></p>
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
