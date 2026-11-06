@extends('layouts.portal')

@section('portal_title', 'Pending Staff Tasks - FINDEAL Admin')
@section('page_title', 'Staff Operations & Follow-up Desk')

@section('portal_content')
<div x-data="{ 
    addModal: false,
    editModal: false,
    viewModal: false,
    selectedTask: null,
    currentTask: {
        id: '',
        user_id: '',
        lead_id: '',
        application_id: '',
        follow_up_type: 'Phone Call',
        follow_up_date: '{{ date('Y-m-d\TH:i') }}',
        remarks: '',
        status: 'Pending'
    },
    openEdit(t) {
        this.currentTask = {
            id: t.id,
            user_id: t.user_id,
            lead_id: t.lead_id || '',
            application_id: t.application_id || '',
            follow_up_type: t.follow_up_type || 'Phone Call',
            follow_up_date: t.follow_up_date ? t.follow_up_date.replace(' ', 'T').substring(0, 16) : '',
            remarks: t.remarks || '',
            status: t.status || 'Pending'
        };
        this.editModal = true;
    },
    openView(t) {
        this.selectedTask = t;
        this.viewModal = true;
    }
}" class="space-y-6">

    <!-- Breadcrumb & Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#F4511E] transition">Dashboard</a>
                <span>/</span>
                <span>Operations & Tasks</span>
                <span>/</span>
                <span class="text-[#172B45]">Pending Staff Tasks</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Staff Task Management Desk</h1>
            <p class="text-xs text-slate-500 font-medium">Monitor field schedules, document collections, customer follow-ups, and operational action items across branch employees.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <button @click="addModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D83B0D] text-white text-xs font-bold shadow-sm transition">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Create Operational Task
            </button>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Assigned Tasks</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">{{ $metrics['total'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Scheduled Follow-ups</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center shrink-0">
                <i data-lucide="list-todo" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Completed</span>
                <span class="text-2xl font-black text-emerald-600 mt-0.5 block">{{ $metrics['completed'] ?? 0 }}</span>
                <span class="text-[10px] text-emerald-600 font-bold mt-1 inline-flex items-center gap-1">
                    <i data-lucide="check-circle" class="w-3 h-3"></i> Successfully Resolved
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle-2" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Pending Execution</span>
                <span class="text-2xl font-black text-[#064A78] mt-0.5 block">{{ $metrics['pending'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">In Progress & Scheduled</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Overdue Tasks</span>
                <span class="text-2xl font-black text-rose-600 mt-0.5 block">{{ $metrics['overdue'] ?? 0 }}</span>
                <span class="text-[10px] text-rose-600 font-bold mt-1 inline-flex items-center gap-1">
                    <i data-lucide="alert-triangle" class="w-3 h-3"></i> Exceeded Due Time
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs">
        <form method="GET" action="{{ route('admin.operations.tasks') }}" class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search remarks, staff name, or lead details..." 
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:outline-none focus:border-[#064A78] text-[#172B45] placeholder-slate-400">
            </div>

            <div class="flex items-center gap-2 overflow-x-auto">
                <select name="user_id" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                    <option value="">All Assigned Staff</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->user_id }}" {{ request('user_id') == $emp->user_id ? 'selected' : '' }}>{{ $emp->user?->name }} ({{ $emp->employee_code }})</option>
                    @endforeach
                </select>

                <select name="follow_up_type" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                    <option value="">All Task Types</option>
                    <option value="Phone Call" {{ request('follow_up_type') == 'Phone Call' ? 'selected' : '' }}>Phone Call</option>
                    <option value="Document Pickup" {{ request('follow_up_type') == 'Document Pickup' ? 'selected' : '' }}>Document Pickup</option>
                    <option value="KYC Verification" {{ request('follow_up_type') == 'KYC Verification' ? 'selected' : '' }}>KYC Verification</option>
                    <option value="Field Visit" {{ request('follow_up_type') == 'Field Visit' ? 'selected' : '' }}>Field Visit</option>
                    <option value="Status Change" {{ request('follow_up_type') == 'Status Change' ? 'selected' : '' }}>Status Change</option>
                </select>

                <select name="status" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                    <option value="">All Statuses</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                </select>

                <label class="inline-flex items-center gap-1.5 px-3 py-2 bg-rose-50 text-rose-700 text-xs font-bold rounded-xl border border-rose-200 cursor-pointer shrink-0">
                    <input type="checkbox" name="overdue" value="1" {{ request('overdue') ? 'checked' : '' }} class="rounded text-rose-600">
                    <span>Overdue Only</span>
                </label>

                <button type="submit" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition shrink-0 flex items-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply
                </button>

                @if(request()->hasAny(['search', 'user_id', 'follow_up_type', 'status', 'overdue']))
                    <a href="{{ route('admin.operations.tasks') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tasks Table -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-[#172B45]">Staff Task & Follow-up Desk</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Showing scheduled operational action items with assignee SLA deadlines</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                {{ $tasks->total() }} Tasks
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#F8FAFC] text-slate-500 font-bold border-b border-[#E8EDF3] text-[11px] uppercase tracking-wider">
                        <th class="py-3.5 px-4">Task ID & Type</th>
                        <th class="py-3.5 px-4">Related Entity</th>
                        <th class="py-3.5 px-4">Assigned Staff</th>
                        <th class="py-3.5 px-4">Scheduled Due Date</th>
                        <th class="py-3.5 px-4">Description / Notes</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3]">
                    @forelse($tasks as $task)
                        @php
                            $isOverdue = $task->status === 'Pending' && \Carbon\Carbon::parse($task->follow_up_date)->isPast();
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition {{ $isOverdue ? 'bg-rose-50/30' : '' }}">
                            <!-- Task ID & Type -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl flex items-center justify-center font-bold text-xs shrink-0
                                        {{ $task->follow_up_type === 'Phone Call' ? 'bg-blue-50 text-blue-700' : 
                                           ($task->follow_up_type === 'Document Pickup' ? 'bg-amber-50 text-amber-700' : 'bg-purple-50 text-purple-700') }}">
                                        @if($task->follow_up_type === 'Phone Call')
                                            <i data-lucide="phone" class="w-4 h-4"></i>
                                        @elseif($task->follow_up_type === 'Document Pickup')
                                            <i data-lucide="file-text" class="w-4 h-4"></i>
                                        @else
                                            <i data-lucide="check-square" class="w-4 h-4"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <button @click="openView({{ json_encode($task) }})" class="font-extrabold text-[#172B45] hover:text-[#F4511E] text-left block">
                                            {{ $task->follow_up_type }}
                                        </button>
                                        <span class="text-[10px] text-slate-400 font-mono">TSK-{{ str_pad($task->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Related Entity -->
                            <td class="py-3.5 px-4">
                                @if($task->lead)
                                    <div>
                                        <span class="font-bold text-[#06345B] block">{{ $task->lead->name }}</span>
                                        <span class="text-[10px] text-slate-400 font-mono">{{ $task->lead->lead_no }} • Lead</span>
                                    </div>
                                @elseif($task->application)
                                    <div>
                                        <span class="font-bold text-[#06345B] block">{{ $task->application->customer?->user?->name ?? 'Borrower' }}</span>
                                        <span class="text-[10px] text-slate-400 font-mono">{{ $task->application->application_no }} • Loan</span>
                                    </div>
                                @else
                                    <span class="text-slate-400 font-medium">General Task</span>
                                @endif
                            </td>

                            <!-- Assigned Staff -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-[#06345B] text-white text-[10px] font-bold flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($task->user?->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-[#172B45] block">{{ $task->user?->name ?? 'Unassigned' }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $task->user?->email }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Due Date -->
                            <td class="py-3.5 px-4">
                                <div class="font-mono text-[11px] font-bold {{ $isOverdue ? 'text-rose-600' : 'text-slate-700' }}">
                                    {{ \Carbon\Carbon::parse($task->follow_up_date)->format('d M Y, h:i A') }}
                                </div>
                                @if($isOverdue)
                                    <span class="inline-flex items-center gap-1 text-[9px] font-black uppercase tracking-wider text-rose-600">
                                        <i data-lucide="alert-circle" class="w-2.5 h-2.5"></i> Overdue
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-400">Scheduled</span>
                                @endif
                            </td>

                            <!-- Notes -->
                            <td class="py-3.5 px-4 max-w-xs truncate text-slate-600">
                                {{ $task->remarks }}
                            </td>

                            <!-- Status -->
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                    {{ $task->status === 'Completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 
                                       ($task->status === 'In Progress' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                    {{ $task->status }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button @click="openView({{ json_encode($task) }})" title="View Details" class="p-1.5 rounded-lg bg-slate-100 hover:bg-[#06345B] hover:text-white text-slate-600 transition">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </button>

                                    @if($task->status !== 'Completed')
                                        <form action="{{ route('admin.operations.tasks.status', $task->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="Completed">
                                            <button type="submit" title="Mark Completed" class="p-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-600 transition">
                                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <button @click="openEdit({{ json_encode($task) }})" title="Edit / Reassign" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i data-lucide="check-circle" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p class="font-bold text-sm text-slate-600">No staff tasks found</p>
                                <p class="text-xs text-slate-400 mt-0.5">All operational tasks are currently up to date.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tasks->hasPages())
            <div class="p-4 border-t border-[#E8EDF3]">
                {{ $tasks->links() }}
            </div>
        @endif
    </div>

    <!-- Create Task Modal -->
    <div x-show="addModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="addModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-[#F4511E]"></i> Schedule Operational Task
                </h3>
                <button @click="addModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.operations.tasks.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Assign To Employee *</label>
                    <select name="user_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->user_id }}">{{ $emp->user?->name }} ({{ $emp->employee_code }} • {{ $emp->designation }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Task Category / Type *</label>
                        <select name="follow_up_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="Phone Call">Phone Call / Discussion</option>
                            <option value="Document Pickup">Document Pickup & Collection</option>
                            <option value="KYC Verification">KYC & Address Verification</option>
                            <option value="Field Visit">Field Inspection / Valuation</option>
                            <option value="Follow-up">General Customer Follow-up</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Scheduled Date & Time *</label>
                        <input type="datetime-local" name="follow_up_date" value="{{ date('Y-m-d\TH:i') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Link to Lead (Optional)</label>
                        <select name="lead_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="">No linked lead</option>
                            @foreach($leads as $ld)
                                <option value="{{ $ld->id }}">{{ $ld->name }} ({{ $ld->lead_no }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Initial Status *</label>
                        <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Instructions / Internal Remarks *</label>
                    <textarea name="remarks" rows="3" required placeholder="Specify what staff member needs to execute..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="addModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Schedule Task
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Task Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="editModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#064A78]"></i> Edit / Reassign Task #<span x-text="currentTask.id"></span>
                </h3>
                <button @click="editModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/operations/tasks') }}/' + currentTask.id" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Assignee Staff *</label>
                    <select name="user_id" x-model="currentTask.user_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->user_id }}">{{ $emp->user?->name }} ({{ $emp->employee_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Task Category *</label>
                        <select name="follow_up_type" x-model="currentTask.follow_up_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="Phone Call">Phone Call</option>
                            <option value="Document Pickup">Document Pickup</option>
                            <option value="KYC Verification">KYC Verification</option>
                            <option value="Field Visit">Field Visit</option>
                            <option value="Follow-up">General Follow-up</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Due Date & Time *</label>
                        <input type="datetime-local" name="follow_up_date" x-model="currentTask.follow_up_date" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Status *</label>
                    <select name="status" x-model="currentTask.status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Remarks & Status Updates *</label>
                    <textarea name="remarks" x-model="currentTask.remarks" rows="3" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
