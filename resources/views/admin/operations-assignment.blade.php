@extends('layouts.portal')

@section('portal_title', 'Task Delegation & Workload - FINDEAL Admin')
@section('page_title', 'Staff Task Delegation & Workload Allocation')

@section('portal_content')
<div x-data="{ 
    delegateModal: false,
    rejectModal: false,
    selectedTask: null,
    rejectReason: '',
    openReject(t) {
        this.selectedTask = t;
        this.rejectReason = '';
        this.rejectModal = true;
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
                <span class="text-[#172B45]">Task Delegation</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Workload Balancing & Delegation Desk</h1>
            <p class="text-xs text-slate-500 font-medium">Equitably balance team bandwidth, delegate high-priority customer files, and monitor staff turnaround execution.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <button @click="delegateModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D83B0D] text-white text-xs font-bold shadow-sm transition">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Delegate Assignment
            </button>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Active Officers</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">{{ $metrics['total_staff'] ?? count($staff) }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Operations & Underwriting</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center shrink-0">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Unassigned Inbound Leads</span>
                <span class="text-2xl font-black text-amber-600 mt-0.5 block">{{ $metrics['unassigned_leads'] ?? 0 }}</span>
                <span class="text-[10px] text-amber-600 font-bold mt-1 inline-flex items-center gap-1">
                    <i data-lucide="alert-triangle" class="w-3 h-3"></i> Ready for Delegation
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                <i data-lucide="user-x" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Unassigned Applications</span>
                <span class="text-2xl font-black text-[#064A78] mt-0.5 block">{{ $metrics['unassigned_apps'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Awaiting Credit Underwriter</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="file-question" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Active Delegations</span>
                <span class="text-2xl font-black text-emerald-600 mt-0.5 block">{{ $metrics['active_delegations'] ?? 0 }}</span>
                <span class="text-[10px] text-emerald-600 font-bold mt-1 inline-flex items-center gap-1">
                    <i data-lucide="check-circle" class="w-3 h-3"></i> In-Flight Execution
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <i data-lucide="send" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Staff Workload Balancing Overview -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs p-5 space-y-4">
        <h3 class="text-sm font-black text-[#172B45] flex items-center justify-between">
            <span class="flex items-center gap-2">
                <i data-lucide="gauge" class="w-4 h-4 text-[#06345B]"></i> Real-time Team Workload Distribution
            </span>
            <span class="text-xs text-slate-400 font-bold">{{ count($staff) }} Active Officers</span>
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($staff as $emp)
                <div class="p-4 rounded-2xl border border-[#E8EDF3] bg-[#F8FAFC] space-y-3 hover:shadow-xs transition">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#06345B] text-white font-black text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($emp->user?->name ?? 'S', 0, 1)) }}
                        </div>
                        <div class="overflow-hidden">
                            <h4 class="font-extrabold text-[#172B45] text-xs truncate">{{ $emp->user?->name }}</h4>
                            <span class="text-[10px] text-slate-400 block font-mono">{{ $emp->employee_code }} • {{ $emp->designation }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-1 pt-2 border-t border-slate-200 text-center">
                        <div>
                            <span class="text-[9px] text-slate-400 font-bold uppercase block">Pending</span>
                            <span class="text-xs font-black text-[#F4511E]">{{ $emp->active_tasks_count ?? 0 }}</span>
                        </div>
                        <div>
                            <span class="text-[9px] text-slate-400 font-bold uppercase block">Leads</span>
                            <span class="text-xs font-black text-[#06345B]">{{ $emp->assigned_leads_count ?? 0 }}</span>
                        </div>
                        <div>
                            <span class="text-[9px] text-slate-400 font-bold uppercase block">Done</span>
                            <span class="text-xs font-black text-emerald-600">{{ $emp->completed_tasks_count ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-6 text-slate-400">
                    No active staff accounts found.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Active Task Delegations Desk -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-[#172B45]">Active Task Delegations Directory</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Showing assigned cases, delegated tasks, and hand-off acceptance status</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                {{ count($delegatedTasks) }} Delegations
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#F8FAFC] text-slate-500 font-bold border-b border-[#E8EDF3] text-[11px] uppercase tracking-wider">
                        <th class="py-3.5 px-4">Task / Delegation ID</th>
                        <th class="py-3.5 px-4">Task Category</th>
                        <th class="py-3.5 px-4">Assigned Officer</th>
                        <th class="py-3.5 px-4">Related Borrower / Lead</th>
                        <th class="py-3.5 px-4">Due Date</th>
                        <th class="py-3.5 px-4">Delegation Remarks</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3]">
                    @forelse($delegatedTasks as $task)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#06345B]">
                                DEL-{{ str_pad($task->id, 5, '0', STR_PAD_LEFT) }}
                            </td>

                            <td class="py-3.5 px-4 font-extrabold text-[#172B45]">
                                {{ $task->follow_up_type }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-[#172B45] block">{{ $task->user?->name ?? 'Unassigned' }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $task->user?->employee?->employee_code ?? 'EMP' }}</span>
                            </td>

                            <td class="py-3.5 px-4">
                                @if($task->lead)
                                    <span class="font-bold text-[#064A78] block">{{ $task->lead->name }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $task->lead->lead_no }}</span>
                                @else
                                    <span class="text-slate-400 font-medium">General Assignment</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 font-mono text-[11px] text-slate-700 font-semibold">
                                {{ \Carbon\Carbon::parse($task->follow_up_date)->format('d M Y, h:i A') }}
                            </td>

                            <td class="py-3.5 px-4 max-w-xs truncate text-slate-600">
                                {{ $task->remarks }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                    {{ $task->status === 'Completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 
                                       ($task->status === 'In Progress' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 
                                       ($task->status === 'Cancelled' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200')) }}">
                                    {{ $task->status }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($task->status === 'Pending')
                                        <form action="{{ route('admin.operations.assignment.status', $task->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="action" value="accept">
                                            <button type="submit" title="Accept Assignment" class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-700 font-bold text-[10px] transition">
                                                Accept
                                            </button>
                                        </form>

                                        <button @click="openReject({{ json_encode($task) }})" title="Reject with Reason" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 font-bold text-[10px] transition">
                                            Reject
                                        </button>
                                    @elseif($task->status === 'In Progress')
                                        <form action="{{ route('admin.operations.assignment.status', $task->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="action" value="complete">
                                            <button type="submit" title="Mark Done" class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-700 font-bold text-[10px] transition">
                                                Complete
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-400 text-[11px] font-semibold">Done</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                <p class="font-bold">No active task delegations.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Delegate Task Modal -->
    <div x-show="delegateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="delegateModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5 text-[#F4511E]"></i> Delegate File to Staff Member
                </h3>
                <button @click="delegateModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.operations.assignment.delegate') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Select Assignee Staff Member *</label>
                    <select name="employee_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        @foreach($staff as $s)
                            <option value="{{ $s->id }}">{{ $s->user?->name }} ({{ $s->employee_code }} • {{ $s->department }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Delegation Type *</label>
                        <select name="task_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="Lead Verification">Lead Verification & Contact</option>
                            <option value="Document Pickup">Document Collection / Pick-up</option>
                            <option value="Credit Appraisal">Credit Underwriting Appraisal</option>
                            <option value="Banking Follow-up">Banking Sanction Follow-up</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Due Date & Time *</label>
                        <input type="datetime-local" name="due_date" value="{{ date('Y-m-d\TH:i', strtotime('+1 day')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Assign Unassigned Lead (Optional)</label>
                    <select name="lead_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="">No unassigned lead</option>
                        @foreach($unassignedLeads as $ul)
                            <option value="{{ $ul->id }}">{{ $ul->name }} ({{ $ul->lead_no }} • ₹{{ number_format($ul->requested_amount) }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Assign Unassigned Loan Application (Optional)</label>
                    <select name="application_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="">No unassigned application</option>
                        @foreach($unassignedApps as $ua)
                            <option value="{{ $ua->id }}">{{ $ua->customer?->user?->name ?? 'Borrower' }} ({{ $ua->application_no }} • {{ $ua->product?->name }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Delegation Instructions *</label>
                    <textarea name="remarks" rows="3" required placeholder="Specific SLA tasks, escalation notes, and handoff criteria..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="delegateModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Delegate File
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reject Delegation Modal -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-md w-full p-6 space-y-4" @click.away="rejectModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="x-circle" class="w-5 h-5 text-rose-600"></i> Reject Task Delegation
                </h3>
                <button @click="rejectModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/operations/assignment') }}/' + selectedTask?.id + '/status'" method="POST" class="space-y-4 text-xs">
                @csrf
                <input type="hidden" name="action" value="reject">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Reason for Rejection *</label>
                    <textarea name="reason" x-model="rejectReason" rows="3" required placeholder="Specify why the officer cannot take this case (e.g. at capacity, out of territory)..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold">
                        Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
