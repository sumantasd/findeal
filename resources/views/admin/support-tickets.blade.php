@extends('layouts.portal')

@section('portal_title', 'Support Helpdesk Tickets - FINDEAL Admin')
@section('page_title', 'Helpdesk Tickets & Inquiries Desk')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    threadModal: false, 
    statusModal: false,
    assignModal: false,
    activeTicket: {},
    openThread(t) {
        this.activeTicket = t;
        this.threadModal = true;
    },
    openStatus(t) {
        this.activeTicket = t;
        this.statusModal = true;
    },
    openAssign(t) {
        this.activeTicket = t;
        this.assignModal = true;
    }
}" class="space-y-6">

    <!-- KPI Summary Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Inquiries</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1">{{ $metrics['total'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="headphones" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Open Tickets</p>
                <h3 class="text-2xl font-black text-rose-600 mt-1">{{ $metrics['open'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <i data-lucide="inbox" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">In Progress</p>
                <h3 class="text-2xl font-black text-amber-600 mt-1">{{ $metrics['in_progress'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="loader" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Resolved Cases</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1">{{ $metrics['resolved'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Central Helpdesk Operations</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage customer inquiries, underwriting escalations, internal staff notes, and resolution SLAs.</p>
        </div>
        <button @click="createModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
            <i data-lucide="plus-circle" class="w-4 h-4 text-[#F4511E]"></i> Open New Ticket
        </button>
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

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.support.tickets') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ticket #, subject, user..." 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Statuses</option>
                    <option value="Open" {{ request('status') === 'Open' ? 'selected' : '' }}>Open</option>
                    <option value="Assigned" {{ request('status') === 'Assigned' ? 'selected' : '' }}>Assigned</option>
                    <option value="In Progress" {{ request('status') === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="Waiting for Customer" {{ request('status') === 'Waiting for Customer' ? 'selected' : '' }}>Waiting for Customer</option>
                    <option value="Resolved" {{ request('status') === 'Resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="Closed" {{ request('status') === 'Closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div>
                <select name="priority" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Priorities</option>
                    <option value="Low" {{ request('priority') === 'Low' ? 'selected' : '' }}>Low</option>
                    <option value="Medium" {{ request('priority') === 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="High" {{ request('priority') === 'High' ? 'selected' : '' }}>High</option>
                    <option value="Urgent" {{ request('priority') === 'Urgent' ? 'selected' : '' }}>Urgent</option>
                </select>
            </div>
            <div>
                <select name="assigned_employee_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Assignees</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('assigned_employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->user?->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter</button>
                @if(request()->hasAny(['search', 'status', 'priority', 'assigned_employee_id']))
                    <a href="{{ route('admin.support.tickets') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tickets Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Ticket Reference</th>
                        <th class="py-4 px-4">Subject & Category</th>
                        <th class="py-4 px-4">Submitted By</th>
                        <th class="py-4 px-4">Assigned Officer</th>
                        <th class="py-4 px-4">Priority</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($tickets as $t)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <span class="font-mono font-bold text-[#064A78] block">{{ $t->ticket_no }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $t->created_at?->diffForHumans() }}</span>
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-extrabold text-[#172B45] text-xs">{{ $t->subject }}</p>
                            <span class="inline-flex items-center text-[10px] text-slate-400 font-semibold mt-0.5">
                                {{ $t->category }}
                                @if($t->application)
                                    • <span class="text-[#06345B] font-mono ml-1">{{ $t->application->application_no }}</span>
                                @endif
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="font-bold text-slate-700">{{ $t->user?->name ?? 'Customer' }}</div>
                            <span class="text-[10px] text-slate-400 font-mono block">{{ $t->user?->email }}</span>
                        </td>
                        <td class="py-4 px-4">
                            @if($t->assignedEmployee)
                                <span class="font-bold text-[#06345B]">{{ $t->assignedEmployee->user?->name }}</span>
                                <span class="text-[10px] text-slate-400 font-mono block">{{ $t->assignedEmployee->employee_code }}</span>
                            @else
                                <span class="text-amber-600 font-semibold italic text-[11px]">Unassigned</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            @php
                                $pStyles = [
                                    'Urgent' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'High' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'Medium' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'Low' => 'bg-slate-100 text-slate-600 border-slate-200',
                                ];
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase border {{ $pStyles[$t->priority] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ $t->priority }}
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            @php
                                $sStyles = [
                                    'Open' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'Assigned' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'In Progress' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'Waiting for Customer' => 'bg-purple-50 text-purple-700 border-purple-200',
                                    'Resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'Closed' => 'bg-slate-100 text-slate-600 border-slate-200',
                                ];
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase border {{ $sStyles[$t->status] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ $t->status }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" @click="openThread({{ json_encode($t->load(['messages.user', 'assignedEmployee.user', 'user', 'application'])) }})" class="px-2.5 py-1.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-[11px] font-bold shadow-2xs transition inline-flex items-center gap-1" title="Open Conversation Thread">
                                    <i data-lucide="message-square" class="w-3.5 h-3.5 text-[#F4511E]"></i> Thread
                                </button>
                                <button type="button" @click="openStatus({{ json_encode($t) }})" class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition" title="Update Status">
                                    <i data-lucide="check-square" class="w-3.5 h-3.5"></i>
                                </button>
                                <button type="button" @click="openAssign({{ json_encode($t) }})" class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition" title="Assign Officer">
                                    <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400 font-semibold">No support tickets found matching criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tickets->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $tickets->links() }}
        </div>
        @endif
    </div>

    <!-- CONVERSATION THREAD MODAL (WITH INTERNAL STAFF NOTES TOGGLE) -->
    <div x-show="threadModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="threadModal = false" class="bg-white rounded-3xl max-w-2xl w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-bold text-xs px-2 py-0.5 rounded-md bg-[#06345B]/10 text-[#06345B]" x-text="activeTicket.ticket_no"></span>
                        <h3 class="text-base font-black text-[#172B45]" x-text="activeTicket.subject"></h3>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5" x-text="'Category: ' + (activeTicket.category || 'General') + ' • Requester: ' + (activeTicket.user ? activeTicket.user.name : 'User')"></p>
                </div>
                <button @click="threadModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <!-- Messages Stream -->
            <div class="max-h-80 overflow-y-auto space-y-3 p-1">
                <template x-for="msg in (activeTicket.messages || [])" :key="msg.id">
                    <div class="p-4 rounded-2xl border text-xs space-y-2 transition"
                         :class="msg.is_internal ? 'bg-amber-50/70 border-amber-200' : 'bg-slate-50 border-slate-200/80'">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="font-extrabold text-[#172B45]" x-text="msg.user ? msg.user.name : 'User'"></span>
                                <template x-if="msg.is_internal">
                                    <span class="px-2 py-0.5 rounded-md text-[9px] font-black uppercase bg-amber-200 text-amber-900 border border-amber-300">
                                        Internal Staff Note (Confidential)
                                    </span>
                                </template>
                            </div>
                            <span class="text-[10px] text-slate-400 font-mono" x-text="new Date(msg.created_at).toLocaleString()"></span>
                        </div>
                        <p class="text-slate-700 leading-relaxed font-medium whitespace-pre-wrap" x-text="msg.message"></p>
                        <template x-if="msg.attachment_path">
                            <div class="pt-1">
                                <a :href="'/storage/' + msg.attachment_path" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-[#064A78] hover:underline">
                                    <i data-lucide="paperclip" class="w-3.5 h-3.5"></i> View Attachment
                                </a>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Reply Form -->
            <form :action="'{{ url('/admin/support/tickets') }}/' + activeTicket.id + '/reply'" method="POST" enctype="multipart/form-data" class="space-y-3 pt-3 border-t border-slate-100 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Compose Message / Note</label>
                    <textarea name="message" required rows="3" placeholder="Type official response or internal staff consultation note..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-4">
                        <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                            <input type="checkbox" name="is_internal" value="1" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                            <span>Internal Staff Note (Hidden from Customer)</span>
                        </label>
                        <label class="flex items-center gap-1 cursor-pointer text-slate-500 hover:text-slate-800">
                            <i data-lucide="paperclip" class="w-4 h-4"></i>
                            <input type="file" name="attachment" class="hidden">
                            <span>Attach File</span>
                        </label>
                    </div>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold shadow-sm transition">Send Message</button>
                </div>
            </form>
        </div>
    </div>

    <!-- UPDATE STATUS MODAL -->
    <div x-show="statusModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="statusModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="check-square" class="w-5 h-5 text-[#F4511E]"></i> Transition Ticket Status
                </h3>
                <button @click="statusModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('/admin/support/tickets') }}/' + activeTicket.id + '/status'" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Select Lifecycle Status *</label>
                    <select name="status" :value="activeTicket.status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="Open">Open</option>
                        <option value="Assigned">Assigned</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Waiting for Customer">Waiting for Customer</option>
                        <option value="Resolved">Resolved</option>
                        <option value="Closed">Closed</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Resolution Summary / Notes</label>
                    <textarea name="resolution_notes" rows="3" placeholder="Enter closure summary or action taken" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" @click="statusModal = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold shadow-sm transition">Update Status</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ASSIGN TICKET MODAL -->
    <div x-show="assignModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="assignModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="user-check" class="w-5 h-5 text-[#F4511E]"></i> Assign Support Officer
                </h3>
                <button @click="assignModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('/admin/support/tickets') }}/' + activeTicket.id + '/assign'" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Responsible Officer</label>
                    <select name="assigned_employee_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="">Unassign / Reset to Open</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" :selected="activeTicket.assigned_employee_id == {{ $emp->id }}">{{ $emp->user?->name }} ({{ $emp->employee_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" @click="assignModal = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold shadow-sm transition">Save Assignment</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CREATE NEW TICKET MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-[#F4511E]"></i> Open Helpdesk Ticket
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.support.tickets.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Ticket Subject *</label>
                    <input type="text" name="subject" required placeholder="Concise summary of inquiry" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Category *</label>
                        <select name="category" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="General">General Inquiry</option>
                            <option value="Underwriter Query">Underwriter Query</option>
                            <option value="Disbursement Escalation">Disbursement Escalation</option>
                            <option value="Commission Dispute">Commission Dispute</option>
                            <option value="KYC Verification">KYC Verification</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Priority *</label>
                        <select name="priority" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="Low">Low</option>
                            <option value="Medium" selected>Medium</option>
                            <option value="High">High</option>
                            <option value="Urgent">Urgent</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Associated Borrower / User</label>
                        <select name="user_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="">Admin Internal</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->user_id }}">{{ $c->user?->name }} ({{ $c->user?->phone }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Loan Application Ref (Optional)</label>
                        <select name="application_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="">None</option>
                            @foreach($applications as $app)
                                <option value="{{ $app->id }}">{{ $app->application_no }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Assign Officer</label>
                        <select name="assigned_employee_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="">Unassigned</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->user?->name }} ({{ $emp->employee_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">SLA Due Date</label>
                        <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+2 days')) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Initial Description *</label>
                    <textarea name="message" required rows="3" placeholder="Provide complete details..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Supporting Document / File</label>
                    <input type="file" name="attachment" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#06345B]/10 file:text-[#06345B] hover:file:bg-[#06345B]/20">
                </div>

                <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d44315] text-white font-extrabold shadow-sm transition">Create Ticket</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
