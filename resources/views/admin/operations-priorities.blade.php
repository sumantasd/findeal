@extends('layouts.portal')

@section('portal_title', 'Priority Queue - FINDEAL Admin')
@section('page_title', 'Operational Priority & Escalation Queue')

@section('portal_content')
<div x-data="{ 
    escalateModal: false,
    reassignModal: false,
    selectedItem: null,
    escalationRemarks: '',
    reassignUserId: '',
    openEscalate(item) {
        this.selectedItem = item;
        this.escalationRemarks = '';
        this.escalateModal = true;
    },
    openReassign(item) {
        this.selectedItem = item;
        this.reassignUserId = '';
        this.reassignModal = true;
    }
}" class="space-y-6">

    <!-- Header Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#F4511E] transition">Dashboard</a>
                <span>/</span>
                <span>Operations & Tasks</span>
                <span>/</span>
                <span class="text-[#172B45]">Priority Queue</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Operational Priority Escalation Queue</h1>
            <p class="text-xs text-slate-500 font-medium">Unified real-time desk aggregating high-ticket files, overdue follow-ups, pending partner KYCs, and urgent SLA items.</p>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Urgent Queue Items</span>
                <span class="text-2xl font-black text-rose-600 mt-0.5 block">{{ $metrics['total_urgent'] ?? count($items) }}</span>
                <span class="text-[10px] text-rose-600 font-bold mt-1 inline-flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3 h-3"></i> Requires Immediate Action
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
                <i data-lucide="flame" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">High Value Loans (≥10L)</span>
                <span class="text-2xl font-black text-[#06345B] mt-0.5 block">{{ $metrics['high_value'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">VIP Borrower Pipeline</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="banknote" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Overdue Follow-ups</span>
                <span class="text-2xl font-black text-amber-600 mt-0.5 block">{{ $metrics['overdue_tasks'] ?? 0 }}</span>
                <span class="text-[10px] text-amber-600 font-bold mt-1 block">>24 Hours Past Due</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Pending Partner KYC</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">{{ $metrics['pending_kyc'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Partner Onboarding Desk</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center shrink-0">
                <i data-lucide="shield-alert" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs">
        <form method="GET" action="{{ route('admin.operations.priorities') }}" class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search priority records by customer, reference no, or entity..." 
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:outline-none focus:border-[#064A78] text-[#172B45] placeholder-slate-400">
            </div>

            <div class="flex items-center gap-2 overflow-x-auto">
                <select name="category" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                    <option value="">All Priority Categories</option>
                    <option value="High Value Loan" {{ request('category') == 'High Value Loan' ? 'selected' : '' }}>High Value Loans</option>
                    <option value="Overdue Task" {{ request('category') == 'Overdue Task' ? 'selected' : '' }}>Overdue Tasks</option>
                    <option value="Pending Partner KYC" {{ request('category') == 'Pending Partner KYC' ? 'selected' : '' }}>Pending Partner KYC</option>
                </select>

                <select name="priority" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                    <option value="">All Urgency Levels</option>
                    <option value="Critical" {{ request('priority') == 'Critical' ? 'selected' : '' }}>Critical</option>
                    <option value="Urgent" {{ request('priority') == 'Urgent' ? 'selected' : '' }}>Urgent</option>
                    <option value="High" {{ request('priority') == 'High' ? 'selected' : '' }}>High</option>
                </select>

                <button type="submit" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition shrink-0 flex items-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply
                </button>

                @if(request()->hasAny(['search', 'category', 'priority']))
                    <a href="{{ route('admin.operations.priorities') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Priority Queue Table -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-[#172B45]">Active Priority Escalation Items</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Showing real aggregated urgent business items requiring administrative attention</p>
            </div>
            <span class="text-xs font-bold text-rose-600 bg-rose-50 border border-rose-200 px-3 py-1 rounded-full">
                {{ count($items) }} Action Required
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#F8FAFC] text-slate-500 font-bold border-b border-[#E8EDF3] text-[11px] uppercase tracking-wider">
                        <th class="py-3.5 px-4">Queue ID & Type</th>
                        <th class="py-3.5 px-4">Reference Number</th>
                        <th class="py-3.5 px-4">Borrower / FINDEAL Partner</th>
                        <th class="py-3.5 px-4">Urgency Level</th>
                        <th class="py-3.5 px-4">Assigned Staff</th>
                        <th class="py-3.5 px-4">Due Date</th>
                        <th class="py-3.5 px-4">Overdue Duration</th>
                        <th class="py-3.5 px-4">Current Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3]">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4">
                                <span class="font-extrabold text-[#172B45] block">{{ $item->category }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $item->id }}</span>
                            </td>

                            <td class="py-3.5 px-4 font-mono font-bold text-[#06345B]">
                                {{ $item->ref_no }}
                                @if($item->amount > 0)
                                    <span class="text-[10px] text-emerald-600 font-black block">₹{{ number_format($item->amount) }}</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 font-bold text-[#172B45]">
                                {{ $item->name }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                    {{ $item->priority === 'Critical' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 
                                       ($item->priority === 'Urgent' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-blue-50 text-blue-700 border border-blue-200') }}">
                                    {{ $item->priority }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 font-medium text-slate-700">
                                {{ $item->assigned_to }}
                            </td>

                            <td class="py-3.5 px-4 font-mono text-[11px] text-slate-600">
                                {{ $item->due_date ? $item->due_date->format('d M Y') : 'Immediate' }}
                            </td>

                            <td class="py-3.5 px-4">
                                @if($item->overdue_days > 0)
                                    <span class="inline-flex items-center gap-1 font-extrabold text-rose-600 text-xs">
                                        <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i> {{ $item->overdue_days }} Days Overdue
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[11px] font-semibold">On Schedule</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-bold text-[10px]">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ $item->action_url }}" title="Open Related File" class="p-1.5 rounded-lg bg-slate-100 hover:bg-[#06345B] hover:text-white text-slate-600 transition">
                                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                    </a>

                                    <button @click="openEscalate({{ json_encode($item) }})" title="Escalate Priority" class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 transition">
                                        <i data-lucide="chevrons-up" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <button @click="openReassign({{ json_encode($item) }})" title="Reassign Staff" class="p-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-600 transition">
                                        <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <form action="{{ route('admin.operations.priorities.resolve', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" title="Mark Resolved" class="p-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-600 transition">
                                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-400">
                                <i data-lucide="check-circle-2" class="w-8 h-8 mx-auto mb-2 text-emerald-500"></i>
                                <p class="font-bold text-sm text-slate-700">Priority queue is completely clear!</p>
                                <p class="text-xs text-slate-400 mt-0.5">No overdue files or escalated priority tickets pending.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Escalate Modal -->
    <div x-show="escalateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-md w-full p-6 space-y-4" @click.away="escalateModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600"></i> Escalate Item: <span x-text="selectedItem?.id"></span>
                </h3>
                <button @click="escalateModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/operations/priorities') }}/' + selectedItem?.id + '/escalate'" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Escalation Justification / SLA Note *</label>
                    <textarea name="remarks" x-model="escalationRemarks" rows="3" required placeholder="Specify why this file requires immediate executive turnaround..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="escalateModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold">
                        Confirm Escalation
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reassign Modal -->
    <div x-show="reassignModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-md w-full p-6 space-y-4" @click.away="reassignModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="user-check" class="w-5 h-5 text-[#064A78]"></i> Reassign Item: <span x-text="selectedItem?.id"></span>
                </h3>
                <button @click="reassignModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/operations/priorities') }}/' + selectedItem?.id + '/reassign'" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Select Assignee Staff Member *</label>
                    <select name="user_id" x-model="reassignUserId" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->user_id }}">{{ $emp->user?->name }} ({{ $emp->employee_code }} • {{ $emp->designation }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="reassignModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Reassign Now
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
