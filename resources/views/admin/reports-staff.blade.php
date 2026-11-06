@extends('layouts.portal')

@section('portal_title', 'Staff Productivity Analytics - FINDEAL Admin')
@section('page_title', 'Employee Task Productivity & Turnaround Metrics')

@section('portal_content')
<div class="space-y-6">

    <!-- KPI Summary Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Officers</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1">{{ $data['summary']['total_staff'] }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Active operational personnel</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="users" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Completed Tasks</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1">{{ $data['summary']['total_completed'] }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Finished follow-ups & cases</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pending Execution</p>
                <h3 class="text-2xl font-black text-amber-600 mt-1">{{ $data['summary']['total_pending'] }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Active operational queue</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Overdue Tasks</p>
                <h3 class="text-2xl font-black text-rose-600 mt-1">{{ $data['summary']['total_overdue'] }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Passed SLA threshold</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Employee Productivity & SLA Velocity</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Calculated from actual operational follow-ups, loan verification speed, and completed casework.</p>
        </div>
        <a href="{{ route('admin.reports.exports.generate', ['category' => 'tasks']) }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
            <i data-lucide="download" class="w-4 h-4 text-[#F4511E]"></i> Export Task Metrics
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.reports.staff') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <select name="department_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter Department</button>
                @if(request()->filled('department_id'))
                    <a href="{{ route('admin.reports.staff') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Staff Productivity Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Officer</th>
                        <th class="py-4 px-4">Department</th>
                        <th class="py-4 px-4">Task Completion</th>
                        <th class="py-4 px-4">Completion Rate</th>
                        <th class="py-4 px-4">Avg Turnaround</th>
                        <th class="py-4 px-4">Loan Disbursals</th>
                        <th class="py-4 px-6 text-right">Appraisal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($data['staff'] as $row)
                    @php $emp = $row['employee']; @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#06345B]/10 text-[#06345B] font-extrabold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($emp->user?->name ?? 'S', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-extrabold text-[#172B45] text-xs truncate">{{ $emp->user->name ?? 'Officer' }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono truncate">{{ $emp->employee_code }} • {{ $emp->designation }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-extrabold bg-[#06345B]/10 text-[#06345B]">
                                {{ $emp->departmentRel?->name ?? $emp->department }}
                            </span>
                        </td>
                        <td class="py-4 px-4 font-mono font-bold">
                            <span class="text-emerald-600">{{ $row['completed_tasks'] }} done</span> / 
                            <span class="text-slate-500">{{ $row['assigned_tasks'] }} total</span>
                            @if($row['overdue_tasks'] > 0)
                                <span class="text-rose-600 block text-[10px]">({{ $row['overdue_tasks'] }} overdue)</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-2">
                                <div class="w-16 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $row['completion_rate'] }}%"></div>
                                </div>
                                <span class="font-mono font-bold text-xs">{{ $row['completion_rate'] }}%</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 font-mono text-slate-700">
                            {{ $row['avg_turnaround_hours'] > 0 ? ($row['avg_turnaround_hours'] . ' hrs') : 'Under SLA' }}
                        </td>
                        <td class="py-4 px-4">
                            <div class="font-mono font-bold text-slate-700">{{ $row['disbursed_count'] }} cases</div>
                            <span class="text-[10px] font-mono text-emerald-600 font-semibold">₹{{ number_format($row['disbursed_amount'] / 100000, 2) }}L</span>
                        </td>
                        <td class="py-4 px-6 text-right font-mono font-bold text-[#064A78]">
                            {{ number_format($row['performance_rating'], 1) }} / 5.0
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400 font-semibold">No productivity records found for this criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
