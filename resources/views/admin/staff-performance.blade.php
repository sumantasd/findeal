@extends('layouts.portal')

@section('portal_title', 'Staff Performance & Appraisals - FINDEAL Admin')
@section('page_title', 'Employee Performance & Appraisal Reviews')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    viewModal: false,
    currentReview: {},
    openView(r) {
        this.currentReview = r;
        this.viewModal = true;
    }
}" class="space-y-6">

    <!-- KPI Summary Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Appraisals</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1">{{ $kpis['total_reviews'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="award" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Approved Reviews</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1">{{ $kpis['approved_reviews'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="check-circle-2" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pending Checker Sign-off</p>
                <h3 class="text-2xl font-black text-amber-600 mt-1">{{ $kpis['pending_approval'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Average Rating</p>
                <h3 class="text-2xl font-black text-[#064A78] mt-1">{{ $kpis['average_score'] ?? '0.0' }} / 100</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#064A78]/10 text-[#064A78] flex items-center justify-center">
                <i data-lucide="star" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Employee Performance Tracking</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Dual-control appraisal reviews, target vs achievement, and automated operational task metrics.</p>
        </div>
        <button @click="createModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
            <i data-lucide="plus-circle" class="w-4 h-4 text-[#F4511E]"></i> Evaluate Appraisal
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

    <!-- Department Conversion Performance Benchmarks -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-extrabold text-[#172B45] flex items-center gap-2">
                <i data-lucide="bar-chart-2" class="w-4 h-4 text-[#F4511E]"></i> Department Disbursal Performance
            </h3>
            <span class="text-[11px] font-bold text-slate-400">Automated metrics calculated from completed loan disbursements</span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach($departmentPerformance as $dp)
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                <span class="text-[10px] uppercase font-bold text-slate-400 truncate block">{{ $dp['department']->name }}</span>
                <div class="text-base font-black text-[#06345B]">{{ $dp['disbursed_count'] }} Disbursed</div>
                <div class="text-[11px] font-mono text-emerald-600 font-bold">₹{{ number_format($dp['disbursed_amount'] / 100000, 2) }}L</div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.staff.performance') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <select name="employee_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Employees</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>
                            {{ $emp->user?->name }} ({{ $emp->employee_code }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="text" name="period" value="{{ request('period') }}" placeholder="Period (e.g. 2026-Q1, 2026-11)" 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Review Statuses</option>
                    <option value="Approved" {{ request('status') === 'Approved' ? 'selected' : '' }}>Approved Only</option>
                    <option value="Submitted" {{ request('status') === 'Submitted' ? 'selected' : '' }}>Submitted (Pending Approval)</option>
                    <option value="Draft" {{ request('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter</button>
                @if(request()->hasAny(['employee_id', 'period', 'status']))
                    <a href="{{ route('admin.staff.performance') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Performance Reviews Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Employee</th>
                        <th class="py-4 px-4">Period</th>
                        <th class="py-4 px-4">Appraisal Score</th>
                        <th class="py-4 px-4">Target vs Achieved</th>
                        <th class="py-4 px-4">Evaluated By</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($reviews as $rev)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#06345B]/10 text-[#06345B] font-extrabold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($rev->employee?->user?->name ?? 'E', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-extrabold text-[#172B45] text-xs truncate">{{ $rev->employee?->user?->name ?? 'Officer' }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono truncate">{{ $rev->employee?->departmentRel?->name ?? $rev->employee?->department }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-[#064A78]">
                            {{ $rev->review_period }}
                            <span class="block text-[10px] text-slate-400 font-sans uppercase font-medium">{{ $rev->period_type }}</span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-sm font-black text-[#172B45]">{{ number_format($rev->performance_score, 1) }}</span>
                                <span class="text-[10px] text-slate-400">/ 100</span>
                            </div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">Task Rate: {{ $rev->task_completion_rate }}%</span>
                        </td>
                        <td class="py-4 px-4 text-slate-700">
                            <div>Target: <span class="font-mono font-bold">₹{{ number_format($rev->target_metric) }}</span></div>
                            <div class="text-[11px] text-emerald-600 font-bold">Achieved: ₹{{ number_format($rev->achieved_metric) }}</div>
                        </td>
                        <td class="py-4 px-4">
                            <div class="font-semibold text-slate-700">{{ $rev->reviewer?->name ?? 'Manager' }}</div>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $rev->created_at?->format('d M Y') }}</span>
                        </td>
                        <td class="py-4 px-4">
                            @if($rev->status === 'Approved')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Approved
                                </span>
                                @if($rev->approver)
                                    <span class="text-[10px] text-slate-400 block mt-1">By: {{ $rev->approver?->name }}</span>
                                @endif
                            @elseif($rev->status === 'Submitted')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-50 text-amber-700 border border-amber-200">
                                    Submitted
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-slate-100 text-slate-600 border border-slate-200">
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" @click="openView({{ json_encode($rev) }})" class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition" title="View Review Details">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                </button>
                                @if($rev->status !== 'Approved')
                                    <form action="{{ route('admin.staff.performance.approve', $rev->id) }}" method="POST" class="inline" onsubmit="return confirm('Sign off and approve this performance appraisal as Checker?');">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] flex items-center gap-1 shadow-xs transition" title="Approve Review">
                                            <i data-lucide="check" class="w-3 h-3"></i> Approve
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400 font-semibold">No performance appraisals found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reviews->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $reviews->links() }}
        </div>
        @endif
    </div>

    <!-- VIEW REVIEW DETAILS MODAL -->
    <div x-show="viewModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="viewModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-black text-[#172B45]">Appraisal Assessment Breakdown</h3>
                    <p class="text-xs text-slate-400 font-mono" x-text="currentReview.review_period + ' (' + (currentReview.period_type || 'Monthly') + ')'"></p>
                </div>
                <button @click="viewModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Evaluated Score (Appraisal)</span>
                    <span class="text-lg font-black text-[#06345B]" x-text="currentReview.performance_score + ' / 100'"></span>
                    <span class="text-[9.5px] text-slate-400 block mt-0.5">Manually evaluated score</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Task Completion Rate</span>
                    <span class="text-lg font-black text-emerald-600" x-text="currentReview.task_completion_rate + '%'"></span>
                    <span class="text-[9.5px] text-slate-400 block mt-0.5">Automated task metric</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 col-span-2">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Target vs Achieved Disbursal Volume</span>
                    <div class="flex items-center justify-between mt-1">
                        <span class="font-mono text-slate-700">Target: ₹<span x-text="Number(currentReview.target_metric || 0).toLocaleString('en-IN')"></span></span>
                        <span class="font-mono font-black text-emerald-700">Achieved: ₹<span x-text="Number(currentReview.achieved_metric || 0).toLocaleString('en-IN')"></span></span>
                    </div>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 col-span-2">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Manager Evaluator Feedback</span>
                    <p class="text-slate-700 mt-1 font-medium leading-relaxed" x-text="currentReview.manager_feedback || 'No written feedback entered'"></p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 col-span-2">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Improvement Action Items</span>
                    <p class="text-slate-700 mt-1 font-medium leading-relaxed" x-text="currentReview.improvement_notes || 'Standard continuous development plan'"></p>
                </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-100">
                <button type="button" @click="viewModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">Close</button>
            </div>
        </div>
    </div>

    <!-- CREATE REVIEW MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="award" class="w-5 h-5 text-[#F4511E]"></i> Record Performance Review
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.staff.performance.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Employee Officer *</label>
                        <select name="employee_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="">Select Employee</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->user?->name }} ({{ $emp->employee_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Review Period *</label>
                        <input type="text" name="review_period" required value="{{ date('Y-m') }}" placeholder="e.g. 2026-11, 2026-Q1" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Period Type</label>
                        <select name="period_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="monthly">Monthly</option>
                            <option value="quarterly">Quarterly</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Appraisal Score (0-100) *</label>
                        <input type="number" step="0.1" name="performance_score" required placeholder="85.0" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Task Rate (%)</label>
                        <input type="number" step="0.1" name="task_completion_rate" placeholder="Auto / %" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Target Metric Volume (₹)</label>
                        <input type="number" name="target_metric" placeholder="e.g. 2500000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Achieved Volume (₹)</label>
                        <input type="number" name="achieved_metric" placeholder="Leave blank for auto-pull" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Evaluator Feedback</label>
                    <textarea name="manager_feedback" rows="2" placeholder="Appraisal comments and performance evaluation" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Improvement Notes</label>
                    <textarea name="improvement_notes" rows="2" placeholder="Actionable improvement areas" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold shadow-sm transition">Submit Appraisal</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
