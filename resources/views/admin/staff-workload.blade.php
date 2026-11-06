@extends('layouts.portal')

@section('portal_title', 'Staff Workload Distribution - FINDEAL Admin')
@section('page_title', 'Workload Allocation & Capacity Monitoring')

@section('portal_content')
<div x-data="{ 
    reassignModal: false, 
    fromOfficer: null,
    toUserId: '',
    openReassign(officer) {
        this.fromOfficer = officer;
        this.toUserId = '';
        this.reassignModal = true;
    }
}" class="space-y-6">

    <!-- KPI Summary Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Assigned Tasks</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1">{{ $workload['summary']['total_assigned'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="check-square" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pending Execution</p>
                <h3 class="text-2xl font-black text-amber-600 mt-1">{{ $workload['summary']['total_pending'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Overdue Tasks</p>
                <h3 class="text-2xl font-black text-rose-600 mt-1">{{ $workload['summary']['total_overdue'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Active Officers</p>
                <h3 class="text-2xl font-black text-[#064A78] mt-1">{{ $workload['summary']['active_officers'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#064A78]/10 text-[#064A78] flex items-center justify-center">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Workload Allocation & Task Queue</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Real-time task allocations from the Operations & Tasks engine, officer capacity thresholds, and task rebalancing.</p>
        </div>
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
        <form action="{{ route('admin.staff.workload') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search officer name, email..." 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div>
                <select name="department_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter</button>
                @if(request()->hasAny(['search', 'department_id']))
                    <a href="{{ route('admin.staff.workload') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Officers Workload Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Officer</th>
                        <th class="py-4 px-4">Department</th>
                        <th class="py-4 px-4">Active Apps</th>
                        <th class="py-4 px-4">Task Breakdown</th>
                        <th class="py-4 px-6">Workload vs Capacity</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($workload['staff'] as $row)
                    @php 
                        $emp = $row['employee'];
                        $isOver = $row['is_overloaded'];
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition {{ $isOver ? 'bg-rose-50/20' : '' }}">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl {{ $isOver ? 'bg-rose-100 text-rose-700' : 'bg-[#06345B]/10 text-[#06345B]' }} font-extrabold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($emp->user?->name ?? 'S', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-extrabold text-[#172B45] text-xs truncate">{{ $emp->user->name ?? 'Staff' }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono truncate">{{ $emp->employee_code }} • {{ $emp->designation }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-extrabold bg-[#06345B]/10 text-[#06345B]">
                                {{ $emp->departmentRel?->name ?? $emp->department }}
                            </span>
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-[#064A78]">
                            {{ $row['active_applications'] }} cases
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3 text-[11px] font-mono">
                                <span class="text-amber-600 font-bold" title="Pending">{{ $row['pending_tasks'] }} P</span>
                                <span class="text-slate-300">|</span>
                                <span class="text-emerald-600 font-bold" title="Completed">{{ $row['completed_tasks'] }} C</span>
                                <span class="text-slate-300">|</span>
                                <span class="text-rose-600 font-black" title="Overdue">{{ $row['overdue_tasks'] }} Overdue</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 min-w-[180px]">
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-[10px]">
                                    <span class="font-bold text-slate-600">{{ $row['pending_tasks'] }} / {{ $row['capacity'] }} cap</span>
                                    <span class="font-mono font-black {{ $isOver ? 'text-rose-600' : ($row['load_percentage'] > 75 ? 'text-amber-600' : 'text-emerald-600') }}">
                                        {{ $row['load_percentage'] }}%
                                    </span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-300 {{ $isOver ? 'bg-rose-500' : ($row['load_percentage'] > 75 ? 'bg-amber-500' : 'bg-emerald-500') }}"
                                         style="width: {{ min($row['load_percentage'], 100) }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-right">
                            @if($row['pending_tasks'] > 0)
                                <button type="button" @click="openReassign({{ json_encode($row) }})" class="px-2.5 py-1.5 rounded-xl border border-slate-200 hover:border-[#06345B] text-[#06345B] hover:bg-slate-50 text-[11px] font-bold shadow-2xs transition inline-flex items-center gap-1">
                                    <i data-lucide="arrow-right-left" class="w-3.5 h-3.5 text-[#F4511E]"></i> Reassign
                                </button>
                            @else
                                <span class="text-[10px] text-slate-400 font-semibold italic">Clear</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400 font-semibold">No active staff workload records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- REASSIGN TASKS MODAL -->
    <div x-show="reassignModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="reassignModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="arrow-right-left" class="w-5 h-5 text-[#F4511E]"></i> Reassign Pending Tasks
                </h3>
                <button @click="reassignModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.staff.workload.reassign') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <input type="hidden" name="from_user_id" :value="fromOfficer ? fromOfficer.employee.user_id : ''">

                <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 space-y-1">
                    <span class="text-[10px] uppercase font-bold text-amber-700 block">Rebalancing Source Officer</span>
                    <p class="font-extrabold text-sm" x-text="fromOfficer ? fromOfficer.employee.user.name : ''"></p>
                    <p class="text-xs" x-text="fromOfficer ? ('Currently holding ' + fromOfficer.pending_tasks + ' pending task(s)') : ''"></p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Target Recipient Officer *</label>
                    <select name="to_user_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="">Select Destination Officer</option>
                        @foreach($employees as $emp)
                            <template x-if="fromOfficer && fromOfficer.employee.id != {{ $emp->id }}">
                                <option value="{{ $emp->user_id }}">{{ $emp->user?->name }} ({{ $emp->employee_code }} • {{ $emp->department }})</option>
                            </template>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" @click="reassignModal = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d44315] text-white font-extrabold shadow-sm transition">Reassign Tasks</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
