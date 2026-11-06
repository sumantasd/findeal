@extends('layouts.portal')

@section('portal_title', 'Task Management - Staff Operations')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Operational Work Tasks')

@section('portal_content')
<div class="space-y-6" x-data="{ 
    createModalOpen: false, 
    updateModalOpen: false,
    activeTask: null,
    taskStatusVal: 'Completed',
    completionRemarks: '',
    openUpdateModal(task) {
        this.activeTask = task;
        this.taskStatusVal = task.status;
        this.completionRemarks = task.completion_remarks || '';
        this.updateModalOpen = true;
    }
}">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">My Work Tasks</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Organize daily operational activities, credit verification tasks, and case follow-ups.</p>
        </div>

        <button type="button" @click="createModalOpen = true"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-extrabold text-xs shadow-md transition">
            <i data-lucide="plus" class="w-4 h-4"></i> Create New Task
        </button>
    </div>

    <!-- Status Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1" style="scrollbar-width: thin;">
        @php
            $taskTabs = [
                '' => ['label' => 'All Tasks', 'count' => $counts['all']],
                'Pending' => ['label' => 'Pending Queue', 'count' => $counts['Pending']],
                'In Progress' => ['label' => 'In Progress', 'count' => $counts['In Progress']],
                'Completed' => ['label' => 'Completed', 'count' => $counts['Completed']],
            ];
            $currentStatus = request('status', '');
        @endphp

        @foreach($taskTabs as $tKey => $meta)
            <a href="{{ route('employee.tasks', array_merge(request()->query(), ['status' => $tKey, 'page' => 1])) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap flex items-center gap-2 {{ $currentStatus === $tKey ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
                <span>{{ $meta['label'] }}</span>
                <span class="px-1.5 py-0.2 rounded-md text-[10px] {{ $currentStatus === $tKey ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $meta['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-xs">
        <form method="GET" action="{{ route('employee.tasks') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <div class="sm:col-span-3 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by task title, description..."
                       class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#F4511E]/20">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center justify-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Search
                </button>
                @if(request()->hasAny(['search', 'status', 'priority']))
                    <a href="{{ route('employee.tasks') }}" class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition" title="Clear">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tasks Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th>Task Information</th>
                        <th>Type & Priority</th>
                        <th>Due Date</th>
                        <th>Related Case</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td>
                                <div class="font-bold text-slate-900">{{ $task->title }}</div>
                                @if($task->description)
                                    <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">{{ $task->description }}</p>
                                @endif
                                @if($task->completed_at)
                                    <div class="text-[10px] text-emerald-600 font-semibold mt-1">
                                        Completed on {{ $task->completed_at->format('d M Y, h:i A') }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold">
                                        {{ $task->task_type }}
                                    </span>
                                    @php
                                        $pBadge = match($task->priority) {
                                            'High' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            'Medium' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            default => 'bg-slate-50 text-slate-700 border-slate-200'
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold border {{ $pBadge }}">
                                        {{ $task->priority }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="text-xs font-bold text-slate-800">
                                    {{ $task->due_date ? $task->due_date->format('d M Y') : 'No deadline' }}
                                </div>
                                @if($task->due_date && $task->status !== 'Completed')
                                    <div class="text-[10px] {{ $task->due_date->isPast() ? 'text-rose-600 font-bold' : 'text-slate-400' }}">
                                        {{ $task->due_date->diffForHumans() }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($task->lead)
                                    <div class="text-xs font-bold text-slate-800">{{ $task->lead->full_name }}</div>
                                    <div class="text-[11px] text-sky-600 font-semibold">Lead #{{ $task->lead->lead_code }}</div>
                                @elseif($task->application)
                                    <div class="text-xs font-bold text-slate-800">{{ $task->application->customer->user->name ?? 'Borrower' }}</div>
                                    <div class="text-[11px] text-sky-600 font-semibold">App #{{ $task->application->application_no }}</div>
                                @else
                                    <span class="text-slate-400 italic text-xs">General Task</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $sColor = match($task->status) {
                                        'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'In Progress' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'Cancelled' => 'bg-slate-100 text-slate-600 border-slate-300',
                                        default => 'bg-amber-50 text-amber-700 border-amber-200'
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $sColor }}">
                                    {{ $task->status }}
                                </span>
                            </td>
                            <td class="text-right">
                                <button type="button" @click="openUpdateModal({{ json_encode($task) }})"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-[#F4511E] text-white text-xs font-bold transition shadow-xs">
                                    <i data-lucide="edit-2" class="w-3.5 h-3.5"></i> Update
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <i data-lucide="check-square" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                <p class="text-xs font-bold text-slate-600">No tasks in this category</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Click "Create New Task" to plan your upcoming work milestones.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tasks->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $tasks->links() }}
            </div>
        @endif
    </div>

    <!-- CREATE TASK MODAL -->
    <div x-show="createModalOpen" 
         x-transition
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        <div @click.away="createModalOpen = false" class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-5 bg-gradient-to-r from-[#06345B] to-[#064A78] text-white flex items-center justify-between">
                <h3 class="text-base font-extrabold flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-[#F4511E]"></i>
                    Create Operational Task
                </h3>
                <button type="button" @click="createModalOpen = false" class="text-slate-300 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form action="{{ route('employee.tasks.store') }}" method="POST" class="p-6 space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Task Title <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="title" required placeholder="e.g. Verify salary slips for App #LA-2026-101"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Task Type</label>
                        <select name="task_type" class="w-full px-2.5 py-2 rounded-xl border border-slate-200 bg-white">
                            <option value="Verification">Verification</option>
                            <option value="Follow-up">Follow-up</option>
                            <option value="Underwriting">Underwriting</option>
                            <option value="Documentation">Documentation</option>
                            <option value="Customer Contact">Customer Contact</option>
                            <option value="General">General</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Priority</label>
                        <select name="priority" class="w-full px-2.5 py-2 rounded-xl border border-slate-200 bg-white">
                            <option value="High">High</option>
                            <option value="Medium" selected>Medium</option>
                            <option value="Normal">Normal</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Due Date <span class="text-rose-500">*</span></label>
                        <input type="date" name="due_date" required min="{{ date('Y-m-d') }}"
                               class="w-full px-2.5 py-2 rounded-xl border border-slate-200 bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Link to Lead</label>
                        <select name="lead_id" class="w-full px-2.5 py-2 rounded-xl border border-slate-200 bg-white">
                            <option value="">-- Optional Lead --</option>
                            @foreach($myLeads as $l)
                                <option value="{{ $l->id }}">#{{ $l->lead_code }} • {{ $l->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Link to Loan App</label>
                        <select name="application_id" class="w-full px-2.5 py-2 rounded-xl border border-slate-200 bg-white">
                            <option value="">-- Optional Application --</option>
                            @foreach($myApps as $a)
                                <option value="{{ $a->id }}">App #{{ $a->application_no }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Description / Instructions</label>
                    <textarea name="description" rows="2.5" placeholder="Operational instructions or context..."
                              class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:outline-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="createModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#F4511E] text-white font-bold hover:bg-[#E64A19] shadow-md">
                        Save Task
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- UPDATE TASK STATUS MODAL -->
    <div x-show="updateModalOpen" 
         x-transition
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        <div @click.away="updateModalOpen = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <h3 class="text-sm font-extrabold flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-4 h-4 text-emerald-400"></i> Update Task Status
                </h3>
                <button type="button" @click="updateModalOpen = false" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form :action="'{{ url('employee/tasks') }}/' + (activeTask ? activeTask.id : '') + '/status'" method="POST" class="p-6 space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Status <span class="text-rose-500">*</span></label>
                    <select name="status" x-model="taskStatusVal" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold bg-white">
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Completion Remarks / Notes</label>
                    <textarea name="completion_remarks" x-model="completionRemarks" rows="3"
                              placeholder="Summary of outcome or progress note..."
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" @click="updateModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

