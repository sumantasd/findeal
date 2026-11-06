@extends('layouts.portal')

@section('portal_title', 'Staff Workspace - FINDEAL')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Loan Operations Workspace')

@section('portal_content')
<div class="space-y-6">

    <!-- 1. HERO / WELCOME BANNER (Deep Navy #06345B to #0B0F19) -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#06345B] via-[#064A78] to-[#0B0F19] text-white p-6 sm:p-8 shadow-xl border border-white/10">
        <!-- Subtle background glowing accents -->
        <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-sky-500/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-[#F4511E]/15 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-white text-xs font-bold tracking-wide backdrop-blur-md border border-white/10">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i>
                        {{ $employee->designation ?? 'Operations Officer' }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 text-xs font-bold border border-amber-400/20">
                        <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                        ID: {{ $employee->employee_code ?? 'EMP-1001' }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-400/20 text-sky-200 text-xs font-medium border border-sky-400/20">
                        <i data-lucide="building" class="w-3.5 h-3.5"></i>
                        {{ $employee->department ?? 'Operations' }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight">
                    Welcome back, {{ Auth::user()->name }}
                </h1>
                <p class="text-slate-300 text-xs sm:text-sm max-w-2xl font-normal leading-relaxed">
                    Operations Desk active. Manage assigned borrower leads, verify credit documentation, progress loan underwriting pipelines, and log daily milestones.
                </p>
            </div>

            <!-- Attendance Quick Action in Hero -->
            <div class="shrink-0 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                @if(!$todayAttendance || !$todayAttendance->check_in_at)
                    <form action="{{ route('employee.attendance.checkin') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs shadow-lg shadow-emerald-500/25 transition-all transform hover:-translate-y-0.5">
                            <i data-lucide="log-in" class="w-4 h-4"></i> Check In Today
                        </button>
                    </form>
                @elseif(!$todayAttendance->check_out_at)
                    <div class="flex items-center gap-2">
                        <div class="px-3.5 py-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/10 text-left">
                            <div class="text-[10px] text-slate-300 font-semibold uppercase">Clocked In At</div>
                            <div class="text-xs font-bold text-emerald-400">{{ $todayAttendance->check_in_at->format('h:i A') }}</div>
                        </div>
                        <form action="{{ route('employee.attendance.checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-bold text-xs shadow-md transition">
                                <i data-lucide="log-out" class="w-4 h-4"></i> Clock Out
                            </button>
                        </form>
                    </div>
                @else
                    <div class="px-4 py-2.5 rounded-xl bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-xs font-bold flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400"></i>
                        <span>Shift Completed ({{ $todayAttendance->total_hours }}h)</span>
                    </div>
                @endif

                <a href="{{ route('employee.applications') }}" class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs backdrop-blur-md border border-white/10 transition">
                    <i data-lucide="folder" class="w-4 h-4"></i> View Applications
                </a>
            </div>
        </div>
    </div>

    <!-- 2. KPI METRIC CARDS (6 Grid) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
        <!-- Assigned Leads -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">My Leads</span>
                <div class="w-7 h-7 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                    <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 tracking-tight">{{ $assignedLeadsCount }}</div>
            <div class="text-[11px] text-emerald-600 font-semibold mt-1 flex items-center gap-1">
                <span>+{{ $newLeadsTodayCount }} new today</span>
            </div>
        </div>

        <!-- Active Loan Apps -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Active Apps</span>
                <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 tracking-tight">{{ $activeAppsCount }}</div>
            <div class="text-[11px] text-slate-500 font-medium mt-1">
                {{ $assignedAppsCount }} total assigned
            </div>
        </div>

        <!-- Pending Documents -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pending Docs</span>
                <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="file-check" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-black {{ $pendingDocsCount > 0 ? 'text-amber-600' : 'text-slate-900' }} tracking-tight">
                {{ $pendingDocsCount }}
            </div>
            <div class="text-[11px] text-slate-500 font-medium mt-1">
                Awaiting review
            </div>
        </div>

        <!-- Today's Follow-ups -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Follow-ups</span>
                <div class="w-7 h-7 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 tracking-tight">{{ $todayFollowUpsCount }}</div>
            <div class="text-[11px] {{ $overdueFollowUpsCount > 0 ? 'text-rose-600 font-bold' : 'text-slate-500' }} mt-1 flex items-center gap-1">
                @if($overdueFollowUpsCount > 0)
                    <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $overdueFollowUpsCount }} overdue
                @else
                    <span>On schedule</span>
                @endif
            </div>
        </div>

        <!-- Pending Tasks -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Open Tasks</span>
                <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="check-square" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 tracking-tight">{{ $pendingTasksCount }}</div>
            <div class="text-[11px] text-slate-500 font-medium mt-1">
                Work queue
            </div>
        </div>

        <!-- Performance Score -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Rating</span>
                <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center">
                    <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 tracking-tight">
                {{ number_format($employee->performance_rating ?? 4.5, 1) }}<span class="text-xs text-slate-400 font-normal">/5</span>
            </div>
            <div class="text-[11px] text-emerald-600 font-semibold mt-1">
                Appraisal Score
            </div>
        </div>
    </div>

    <!-- 3. MAIN WORKBENCH: 2 COLUMNS (Applications Pipeline & Today's Agenda) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left 2 Cols: Underwriting Queue -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                        <i data-lucide="clipboard-list" class="w-4 h-4 text-sky-600"></i>
                        Underwriting & Verification Queue
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Assigned applications requiring stage progression</p>
                </div>
                <a href="{{ route('employee.applications') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                    View all <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr>
                            <th>Application</th>
                            <th>Applicant</th>
                            <th>Amount</th>
                            <th>Stage</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentApps as $app)
                            <tr>
                                <td>
                                    <div class="font-extrabold text-slate-900">#{{ $app->application_no }}</div>
                                    <div class="text-[11px] text-slate-500 font-medium">{{ $app->product->name ?? 'Loan Product' }}</div>
                                </td>
                                <td>
                                    <div class="font-bold text-slate-800">{{ $app->customer->user->name ?? 'Customer' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $app->customer->user->phone ?? '—' }}</div>
                                </td>
                                <td>
                                    <div class="font-black text-slate-900">₹{{ number_format($app->requested_amount) }}</div>
                                    <div class="text-[10px] text-slate-400 font-medium">{{ $app->lender->name ?? 'Bank Partner' }}</div>
                                </td>
                                <td>
                                    @php
                                        $badgeColor = match($app->status) {
                                            'Submitted' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'Under Verification' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'Documents Pending' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            'Sanctioned' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'Disbursed' => 'bg-purple-50 text-purple-700 border-purple-200',
                                            'Rejected' => 'bg-slate-100 text-slate-700 border-slate-300',
                                            default => 'bg-slate-50 text-slate-700 border-slate-200'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $badgeColor }}">
                                        {{ $app->status }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('employee.applications.show', $app->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-sky-600 text-white text-xs font-bold transition">
                                        Process <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400 text-xs">
                                    <i data-lucide="inbox" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                    No applications currently assigned to your queue.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right 1 Col: Today's Schedule & Action Items -->
        <div class="space-y-6">

            <!-- Today's Schedule / Follow-ups -->
            <div class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <i data-lucide="calendar-check" class="w-4 h-4 text-purple-600"></i>
                        Today's Agenda
                    </h2>
                    <a href="{{ route('employee.followups') }}" class="text-[11px] font-bold text-purple-600 hover:text-purple-700">
                        View all
                    </a>
                </div>

                <div class="space-y-2.5">
                    @forelse($todayFollowUps as $fu)
                        <div class="p-3 rounded-2xl bg-slate-50/80 border border-slate-100 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded-md bg-purple-100 text-purple-700 text-[9.5px] font-bold uppercase tracking-wider">
                                        {{ $fu->follow_up_type }}
                                    </span>
                                    <span class="text-xs font-bold text-slate-800 truncate">
                                        {{ $fu->lead ? $fu->lead->full_name : ($fu->application ? 'App #' . $fu->application->application_no : 'Client Follow-up') }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">
                                    {{ $fu->remarks ?? 'No notes provided' }}
                                </p>
                            </div>
                            <form action="{{ route('employee.followups.complete', $fu->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-emerald-600 hover:border-emerald-300 transition" title="Mark Done">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 text-xs">
                            <i data-lucide="check-circle-2" class="w-6 h-6 mx-auto text-emerald-400 mb-1"></i>
                            All follow-ups for today are cleared!
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Priority Tasks -->
            <div class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <i data-lucide="check-square" class="w-4 h-4 text-emerald-600"></i>
                        Priority Tasks
                    </h2>
                    <a href="{{ route('employee.tasks') }}" class="text-[11px] font-bold text-emerald-600 hover:text-emerald-700">
                        View tasks
                    </a>
                </div>

                <div class="space-y-2.5">
                    @forelse($urgentTasks as $t)
                        <div class="p-3 rounded-2xl bg-slate-50/80 border border-slate-100 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="px-1.5 py-0.5 rounded text-[9.5px] font-extrabold uppercase {{ $t->priority === 'High' ? 'bg-rose-100 text-rose-700' : 'bg-slate-200 text-slate-700' }}">
                                        {{ $t->priority }}
                                    </span>
                                    <span class="text-xs font-bold text-slate-800 truncate">{{ $t->title }}</span>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1">Due: {{ $t->due_date ? $t->due_date->format('d M') : 'Today' }}</div>
                            </div>
                            <form action="{{ route('employee.tasks.status', $t->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Completed">
                                <button type="submit" class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-emerald-600 hover:border-emerald-300 transition" title="Complete Task">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 text-xs">
                            No open priority tasks.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <!-- 4. RECENT LEADS INQUIRIES QUEUE -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i>
                    Assigned Inbound Leads
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Recently assigned customer leads requiring call qualification</p>
            </div>
            <a href="{{ route('employee.leads') }}" class="text-xs font-bold text-[#F4511E] hover:underline flex items-center gap-1">
                View All Leads <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th>Lead Code</th>
                        <th>Borrower Name</th>
                        <th>Contact</th>
                        <th>City</th>
                        <th>Category</th>
                        <th>Requested</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentLeads as $lead)
                        <tr>
                            <td class="font-extrabold text-slate-900">#{{ $lead->lead_code }}</td>
                            <td class="font-bold text-slate-800">{{ $lead->full_name }}</td>
                            <td>
                                <div class="text-xs font-medium text-slate-700">{{ $lead->phone }}</div>
                                <div class="text-[11px] text-slate-400">{{ $lead->email }}</div>
                            </td>
                            <td class="text-slate-600 font-medium">{{ $lead->city ?? '—' }}</td>
                            <td class="text-slate-700 font-medium">{{ $lead->category->name ?? 'Loan' }}</td>
                            <td class="font-extrabold text-slate-900">₹{{ number_format($lead->requested_amount) }}</td>
                            <td>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $lead->status === 'New' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $lead->status }}
                                </span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('employee.leads', ['search' => $lead->lead_code]) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition">
                                    Contact <i data-lucide="phone-call" class="w-3 h-3 text-[#F4511E]"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400 text-xs">
                                No assigned leads in queue.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
