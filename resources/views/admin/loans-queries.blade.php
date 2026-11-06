@extends('layouts.portal')

@section('portal_title', 'Underwriter Queries - FINDEAL Admin')
@section('page_title', 'Underwriting Queries & Clarifications Desk')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    threadModal: false,
    activeQuery: {
        id: '',
        ticket_no: '',
        app_no: '',
        applicant: '',
        subject: '',
        priority: '',
        status: '',
        due_date: '',
        messages: []
    },
    openThread(query) {
        this.activeQuery = { ...query };
        this.threadModal = true;
    }
}" class="space-y-6">

    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold mb-2">
                <span class="w-2 h-2 rounded-full bg-[#06345B] animate-pulse"></span>
                Credit Assessment &bull; Clarification Communication Hub
            </div>
            <h2 class="text-2xl font-black text-[#172B45] tracking-tight">Underwriter Queries Desk</h2>
            <p class="text-xs text-slate-500 font-medium mt-1">Manage borrower clarification inquiries, request updated financial documents, and log credit committee questions.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="createModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                <i data-lucide="plus-circle" class="w-4 h-4 text-[#F4511E]"></i> Raise Query
            </button>
            <a href="{{ route('admin.applications') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                <i data-lucide="layers" class="w-4 h-4 text-[#06345B]"></i> Applications
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Queries</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1">{{ number_format($totalQueries) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Raised across applications</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#06345B] flex items-center justify-center">
                <i data-lucide="help-circle" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Open Tickets</p>
                <h3 class="text-2xl font-black text-blue-600 mt-1">{{ number_format($openQueries) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Awaiting first response</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <i data-lucide="inbox" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">In Progress</p>
                <h3 class="text-2xl font-black text-[#F4511E] mt-1">{{ number_format($inProgressQueries) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Active investigation</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Resolved / Closed</p>
                <h3 class="text-2xl font-black text-emerald-700 mt-1">{{ number_format($resolvedQueries) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Clarifications cleared</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="check-check" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
        <form action="{{ route('admin.loans.queries') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                    <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search Query ID, borrower, subject..." 
                           class="w-full text-xs pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                </div>
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Statuses</option>
                    @foreach(['Open', 'In Progress', 'Awaiting Response', 'Resolved', 'Closed'] as $st)
                        <option value="{{ $st }}" {{ $selectedStatus === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="priority" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Priorities</option>
                    @foreach(['Low', 'Medium', 'High', 'Urgent'] as $pr)
                        <option value="{{ $pr }}" {{ $selectedPriority === $pr ? 'selected' : '' }}>Priority: {{ $pr }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1 flex items-center justify-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply
                </button>
                @if($searchQuery || $selectedStatus || $selectedPriority)
                    <a href="{{ route('admin.loans.queries') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition" title="Clear Filters">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Queries Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Ticket ID & Date</th>
                        <th class="p-4">Application Details</th>
                        <th class="p-4">Borrower / Initiator</th>
                        <th class="p-4">Query Subject & Thread</th>
                        <th class="p-4">Priority</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Assigned Officer</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($queries as $q)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 whitespace-nowrap">
                            <span class="font-mono font-bold text-[#064A78] text-xs">{{ $q->ticket_no }}</span>
                            <div class="text-[10px] text-slate-400 font-medium mt-0.5">{{ $q->created_at->format('d M Y') }} &bull; {{ $q->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            @if($q->application)
                                <a href="{{ route('admin.applications', ['search' => $q->application->application_no]) }}" class="font-mono font-bold text-[#064A78] hover:underline flex items-center gap-1.5">
                                    <i data-lucide="layers" class="w-3.5 h-3.5 text-slate-400"></i>
                                    {{ $q->application->application_no }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-medium">{{ $q->application->product?->name ?? 'Loan Product' }}</div>
                            @else
                                <span class="text-slate-400 text-xs italic">General Inquiry</span>
                            @endif
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <div class="font-bold text-[#172B45]">{{ $q->user?->name ?? 'Borrower' }}</div>
                            <div class="text-[10px] text-slate-400">{{ $q->user?->email ?? 'N/A' }}</div>
                        </td>
                        <td class="p-4 max-w-xs">
                            <div class="font-bold text-[#172B45] truncate" title="{{ $q->subject }}">{{ $q->subject }}</div>
                            <div class="inline-flex items-center gap-1 text-[10px] text-slate-500 font-semibold mt-0.5">
                                <i data-lucide="message-square" class="w-3 h-3 text-[#06345B]"></i>
                                <span>{{ $q->messages->count() }} Message(s)</span>
                            </div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            @if(in_array($q->priority, ['High', 'Urgent']))
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-rose-50 text-rose-700 border border-rose-200">
                                    {{ $q->priority }}
                                </span>
                            @elseif($q->priority === 'Medium')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-50 text-amber-700 border border-amber-200">
                                    Medium
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-600">
                                    Low
                                </span>
                            @endif
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            @if(in_array($q->status, ['Resolved', 'Closed']))
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $q->status }}
                                </span>
                            @elseif($q->status === 'In Progress')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-50 text-amber-700 border border-amber-200">
                                    In Progress
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ $q->status }}
                                </span>
                            @endif
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            @if($q->assignedEmployee)
                                <div class="font-bold text-slate-800 text-xs">{{ $q->assignedEmployee->user?->name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $q->assignedEmployee->employee_code }}</div>
                            @else
                                <span class="text-slate-400 text-xs italic">Unassigned</span>
                            @endif
                        </td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <button @click="openThread({
                                id: '{{ $q->id }}',
                                ticket_no: '{{ $q->ticket_no }}',
                                app_no: '{{ $q->application?->application_no ?? 'N/A' }}',
                                applicant: '{{ addslashes($q->user?->name ?? 'Borrower') }}',
                                subject: '{{ addslashes($q->subject) }}',
                                priority: '{{ $q->priority }}',
                                status: '{{ $q->status }}',
                                due_date: '{{ $q->due_date ? \Carbon\Carbon::parse($q->due_date)->format('d M Y') : 'Not Set' }}',
                                messages: {{ json_encode($q->messages->map(function($m) {
                                    return [
                                        'user' => $m->user?->name ?? 'System',
                                        'message' => $m->message,
                                        'created_at' => $m->created_at->format('d M Y, h:i A')
                                    ];
                                })) }}
                            })" class="px-3 py-1.5 rounded-lg bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition flex items-center gap-1.5 ml-auto">
                                <i data-lucide="message-square" class="w-3.5 h-3.5 text-[#F4511E]"></i>
                                <span>Thread</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-12 text-center text-slate-400 font-semibold">
                            <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                                <i data-lucide="help-circle" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-700">No underwriter queries found</p>
                            <p class="text-xs text-slate-400 mt-1">Raise a query when underwriting needs clarification or additional borrower documents.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($queries->hasPages())
        <div class="p-4 border-t border-slate-100 bg-[#F8FAFC]">
            {{ $queries->links() }}
        </div>
        @endif
    </div>

    <!-- Create Query Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="createModal = false" class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-slate-200 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <form action="{{ route('admin.loans.queries.store') }}" method="POST">
                @csrf
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#06345B] text-white flex items-center justify-center font-bold">
                            <i data-lucide="help-circle" class="w-5 h-5 text-[#F4511E]"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#172B45]">Raise Underwriter Query</h3>
                            <p class="text-xs text-slate-500 font-medium">Request applicant clarification or missing documents</p>
                        </div>
                    </div>
                    <button type="button" @click="createModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="p-6 space-y-4 text-xs">
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Target Application *</label>
                        <select name="application_id" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                            <option value="">-- Choose Application --</option>
                            @foreach($applications as $app)
                                <option value="{{ $app->id }}">
                                    {{ $app->application_no }} &bull; {{ $app->customer?->user?->name }} (₹{{ number_format($app->requested_amount) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Query Subject *</label>
                        <input type="text" name="subject" required placeholder="e.g. Bank Statement page missing, Form 16 mismatch, ITR clarification"
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="font-bold text-slate-700 block mb-1">Priority Level *</label>
                            <select name="priority" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                                <option value="Medium">Medium</option>
                                <option value="Low">Low</option>
                                <option value="High">High</option>
                                <option value="Urgent">Urgent</option>
                            </select>
                        </div>
                        <div>
                            <label class="font-bold text-slate-700 block mb-1">Resolution Due Date</label>
                            <input type="date" name="due_date" value="{{ now()->addDays(3)->format('Y-m-d') }}"
                                   class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                        </div>
                    </div>

                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Assigned Credit Officer</label>
                        <select name="assigned_employee_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                            <option value="">-- Auto-assign or Select Officer --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->user?->name }} ({{ $emp->employee_code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Detailed Inquiry Message *</label>
                        <textarea name="message" rows="4" required placeholder="Detail the exact discrepancy, document page needed, or explanation required..."
                                  class="w-full text-xs p-3.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]"></textarea>
                    </div>
                </div>
                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2.5 rounded-xl bg-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-300">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs">
                        Submit Query
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Thread & Response Modal -->
    <div x-show="threadModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="threadModal = false" class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[85vh] animate-in fade-in zoom-in-95 duration-150">
            <!-- Modal Header -->
            <div class="p-5 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-bold text-[#06345B] text-sm" x-text="activeQuery.ticket_no"></span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase" :class="{
                            'bg-blue-100 text-blue-700': activeQuery.status === 'Open',
                            'bg-amber-100 text-amber-700': activeQuery.status === 'In Progress',
                            'bg-emerald-100 text-emerald-700': activeQuery.status === 'Resolved' || activeQuery.status === 'Closed'
                        }" x-text="activeQuery.status"></span>
                    </div>
                    <h3 class="text-sm font-black text-[#172B45] mt-0.5" x-text="activeQuery.subject"></h3>
                    <p class="text-[11px] text-slate-500 font-medium">Application <span class="font-mono font-bold text-[#06345B]" x-text="activeQuery.app_no"></span> &bull; Borrower: <span class="font-bold text-slate-700" x-text="activeQuery.applicant"></span></p>
                </div>
                <button type="button" @click="threadModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-200">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Messages Stream -->
            <div class="p-5 overflow-y-auto space-y-4 flex-1 bg-slate-50/50">
                <template x-for="(msg, index) in activeQuery.messages" :key="index">
                    <div class="p-4 bg-white rounded-2xl border border-slate-200 shadow-2xs space-y-2">
                        <div class="flex items-center justify-between text-[11px]">
                            <div class="flex items-center gap-2 font-bold text-slate-800">
                                <div class="w-6 h-6 rounded-full bg-[#06345B] text-white flex items-center justify-center font-bold text-[10px]">
                                    <span x-text="msg.user.substring(0, 2).toUpperCase()"></span>
                                </div>
                                <span x-text="msg.user"></span>
                            </div>
                            <span class="text-slate-400 text-[10px]" x-text="msg.created_at"></span>
                        </div>
                        <div class="text-xs text-slate-700 font-medium leading-relaxed" x-text="msg.message"></div>
                    </div>
                </template>
                <div x-show="activeQuery.messages.length === 0" class="text-center py-6 text-slate-400 text-xs">
                    No replies recorded in this thread yet.
                </div>
            </div>

            <!-- Reply Form & Status Control -->
            <div class="p-4 border-t border-slate-100 bg-white space-y-3">
                <form :action="'{{ url('/admin/loans/queries') }}/' + activeQuery.id + '/reply'" method="POST" class="space-y-2">
                    @csrf
                    <textarea name="message" rows="2" required placeholder="Type your response or update to this inquiry..."
                              class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]"></textarea>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] font-bold text-slate-500">Quick Actions:</span>
                            <button type="button" @click="activeQuery.status = 'Resolved'" class="text-[10px] text-emerald-700 font-bold hover:underline">Mark Resolved</button>
                        </div>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition flex items-center gap-1.5">
                            <i data-lucide="send" class="w-3.5 h-3.5 text-[#F4511E]"></i> Reply
                        </button>
                    </div>
                </form>

                <!-- Update Status Inline Form -->
                <form :action="'{{ url('/admin/loans/queries') }}/' + activeQuery.id + '/status'" method="POST" class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                    @csrf
                    <div class="flex items-center gap-2">
                        <label class="font-bold text-slate-600 text-[11px]">Update Status:</label>
                        <select name="status" class="text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 font-bold">
                            <option value="Open">Open</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Awaiting Response">Awaiting Response</option>
                            <option value="Resolved">Resolved</option>
                            <option value="Closed">Closed</option>
                        </select>
                    </div>
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        Save Status
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
