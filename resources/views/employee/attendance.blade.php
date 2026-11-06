@extends('layouts.portal')

@section('portal_title', 'Attendance & Daily Work Log - Staff Operations')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Attendance & Daily Work Log')

@section('portal_content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Attendance & Work Logs</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Record daily shift check-ins, calculate billable hours, and submit end-of-day work summaries.</p>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold border border-slate-200">
                Today: <strong class="text-slate-900">{{ now()->format('d M Y') }}</strong>
            </span>
        </div>
    </div>

    <!-- 1. LIVE CLOCK & DAILY ATTENDANCE WIDGET -->
    <div class="bg-gradient-to-r from-[#06345B] via-[#064A78] to-[#0B0F19] text-white p-6 sm:p-8 rounded-3xl shadow-xl border border-white/10 relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-white/20 text-white text-xs font-bold backdrop-blur-md">
                        <i data-lucide="clock" class="w-3.5 h-3.5 inline mr-1 text-sky-400"></i> Daily Shift Tracker
                    </span>
                    <span class="text-xs text-slate-300">Office Hours: 09:30 AM - 06:30 PM</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-white">
                    {{ now()->format('l, F j, Y') }}
                </h2>
                <div class="flex items-center gap-4 text-xs text-slate-300 pt-1">
                    <div>
                        Status: 
                        <strong class="text-white font-bold">
                            @if(!$todayAttendance || !$todayAttendance->check_in_at)
                                <span class="text-amber-300">Not Clocked In</span>
                            @elseif(!$todayAttendance->check_out_at)
                                <span class="text-emerald-400">Shift In Progress</span>
                            @else
                                <span class="text-sky-300">Shift Completed</span>
                            @endif
                        </strong>
                    </div>
                    @if($todayAttendance && $todayAttendance->check_in_at)
                        <div>
                            Clocked In: <strong class="text-white">{{ $todayAttendance->check_in_at->format('h:i A') }}</strong>
                        </div>
                    @endif
                    @if($todayAttendance && $todayAttendance->check_out_at)
                        <div>
                            Clocked Out: <strong class="text-white">{{ $todayAttendance->check_out_at->format('h:i A') }}</strong>
                        </div>
                        <div>
                            Duration: <strong class="text-white">{{ $todayAttendance->total_hours }} hrs</strong>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                @if(!$todayAttendance || !$todayAttendance->check_in_at)
                    <form action="{{ route('employee.attendance.checkin') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs shadow-lg shadow-emerald-500/25 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                            <i data-lucide="log-in" class="w-4 h-4"></i> Clock In Now
                        </button>
                    </form>
                @elseif(!$todayAttendance->check_out_at)
                    <form action="{{ route('employee.attendance.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-rose-500 hover:bg-rose-600 text-white font-extrabold text-xs shadow-lg shadow-rose-500/25 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                            <i data-lucide="log-out" class="w-4 h-4"></i> Clock Out Now
                        </button>
                    </form>
                @else
                    <div class="px-5 py-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-emerald-300 font-extrabold text-xs flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i>
                        <span>Day Complete ({{ $todayAttendance->total_hours }}h Logged)</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 2. MONTHLY METRICS (5 Cards) -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3.5">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Days Present</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['present_days'] }}</div>
            <div class="text-[10px] text-emerald-600 font-semibold mt-0.5">On-time shifts</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Late Arrivals</span>
            <div class="text-2xl font-black {{ $stats['late_days'] > 0 ? 'text-amber-600' : 'text-slate-900' }} mt-1">
                {{ $stats['late_days'] }}
            </div>
            <div class="text-[10px] text-slate-400 mt-0.5">After 10:15 AM</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Half Days</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['half_days'] }}</div>
            <div class="text-[10px] text-slate-400 mt-0.5">&lt; 4 hours logged</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Hours</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total_hours'] }}h</div>
            <div class="text-[10px] text-sky-600 font-semibold mt-0.5">This month</div>
        </div>
        <div class="col-span-2 sm:col-span-1 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Avg Daily</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['avg_daily_hours'] }}h</div>
            <div class="text-[10px] text-slate-400 mt-0.5">Per shift average</div>
        </div>
    </div>

    <!-- 3. DAILY WORK SUMMARY LOG SUBMISSION CARD -->
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="clipboard-pen-line" class="w-4 h-4 text-[#F4511E]"></i>
                    Daily Operations Work Log
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Submit your daily operational milestone notes for manager review and compliance records.</p>
            </div>
            <span class="text-xs text-slate-400 font-semibold">Today: {{ now()->format('d M Y') }}</span>
        </div>

        <form action="{{ route('employee.attendance.worklog') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <textarea name="work_summary" rows="3" required
                          placeholder="Summarize your work today (e.g. Qualified 12 customer leads, verified 4 loan files, submitted 2 files to HDFC for sanction approval)..."
                          class="w-full px-4 py-3 text-xs rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#F4511E]/20 leading-relaxed">{{ $todayAttendance->work_summary ?? '' }}</textarea>
            </div>
            <div class="flex items-center justify-between">
                <p class="text-[11px] text-slate-400">
                    {{ $todayAttendance && $todayAttendance->work_summary ? 'Last updated: ' . $todayAttendance->updated_at->diffForHumans() : 'No notes submitted yet today.' }}
                </p>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shadow-xs">
                    Save Daily Work Log
                </button>
            </div>
        </form>
    </div>

    <!-- 4. MONTHLY ATTENDANCE HISTORY TABLE CARD -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden space-y-4 p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="calendar" class="w-4 h-4 text-sky-600"></i>
                    Monthly Attendance & Shift Logs
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">History of check-ins, check-outs, and logged operational notes</p>
            </div>

            <!-- Month Selector -->
            <form method="GET" action="{{ route('employee.attendance') }}" class="flex items-center gap-2">
                <input type="month" name="month" value="{{ $currentMonth }}"
                       onchange="this.form.submit()"
                       class="px-3 py-1.5 text-xs rounded-xl border border-slate-200 bg-white font-bold">
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Clock In</th>
                        <th>Clock Out</th>
                        <th>Total Hours</th>
                        <th>Shift Status</th>
                        <th>IP / Device</th>
                        <th>Work Summary</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr class="hover:bg-slate-50/70 transition text-xs">
                            <td>
                                <div class="font-extrabold text-slate-900">{{ $att->date->format('d M Y') }}</div>
                                <div class="text-[10px] text-slate-400">{{ $att->date->format('l') }}</div>
                            </td>
                            <td>
                                <div class="font-bold text-slate-800">
                                    {{ $att->check_in_at ? $att->check_in_at->format('h:i A') : '—' }}
                                </div>
                            </td>
                            <td>
                                <div class="font-bold text-slate-800">
                                    {{ $att->check_out_at ? $att->check_out_at->format('h:i A') : '—' }}
                                </div>
                            </td>
                            <td>
                                <div class="font-black text-slate-900">
                                    {{ $att->total_hours > 0 ? $att->total_hours . ' hrs' : '—' }}
                                </div>
                            </td>
                            <td>
                                @php
                                    $stClr = match($att->status) {
                                        'Present', 'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Late' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Half Day' => 'bg-purple-50 text-purple-700 border-purple-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200'
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $stClr }}">
                                    {{ $att->status }}
                                </span>
                            </td>
                            <td>
                                <div class="text-[11px] font-mono text-slate-500">
                                    {{ $att->check_in_ip ?? '—' }}
                                </div>
                            </td>
                            <td>
                                <p class="text-xs text-slate-600 max-w-xs line-clamp-2">
                                    {{ $att->work_summary ?? '—' }}
                                </p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i data-lucide="clock-3" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                <p class="text-xs font-bold text-slate-600">No attendance records for this month</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Clock in each working day to build your verified attendance history.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

