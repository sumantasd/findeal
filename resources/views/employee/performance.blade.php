@extends('layouts.portal')

@section('portal_title', 'Performance & Goals - Staff Operations')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Operational Performance & Appraisal')

@section('portal_content')
<div class="space-y-6">

    <!-- Hero Card with Official Performance Rating -->
    <div class="bg-gradient-to-r from-[#06345B] via-[#064A78] to-[#0B0F19] text-white p-6 sm:p-8 rounded-3xl shadow-xl border border-white/10 relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 text-xs font-bold border border-amber-400/30">
                    <i data-lucide="award" class="w-3.5 h-3.5 inline mr-1"></i> Quarterly Appraisal
                </span>
                <span class="text-xs text-slate-300">Employee ID: {{ $employee->employee_code ?? 'EMP-1001' }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">
                Performance Scorecard
            </h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-xl">
                Evaluated against lead conversions, credit underwriting speed, document verification turnaround, and task resolution.
            </p>
        </div>

        <div class="flex items-center gap-4 bg-white/10 backdrop-blur-md p-5 rounded-3xl border border-white/10 shrink-0">
            <div class="w-14 h-14 rounded-2xl bg-amber-400/20 border border-amber-400/30 flex items-center justify-center text-amber-300">
                <i data-lucide="star" class="w-7 h-7 fill-amber-400 text-amber-400"></i>
            </div>
            <div>
                <div class="text-[10px] uppercase font-bold text-slate-300">Appraisal Score</div>
                <div class="text-3xl font-black text-white">
                    {{ number_format($metrics['rating'], 1) }}<span class="text-xs text-slate-300 font-normal"> / 5.0</span>
                </div>
                <div class="text-[11px] text-emerald-400 font-bold mt-0.5">Top Operations Tier</div>
            </div>
        </div>
    </div>

    <!-- 4 Key Operational Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Leads & Conversion -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs space-y-2">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Lead Conversion</span>
                <i data-lucide="user-plus" class="w-4 h-4 text-sky-600"></i>
            </div>
            <div class="text-2xl font-black text-slate-900">{{ $metrics['conversion_rate'] }}%</div>
            <div class="text-xs text-slate-500 font-medium">
                {{ $metrics['converted_leads'] }} converted from {{ $metrics['total_leads'] }} assigned
            </div>
        </div>

        <!-- Loans & Volume -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs space-y-2">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Loan Cases Processed</span>
                <i data-lucide="file-text" class="w-4 h-4 text-emerald-600"></i>
            </div>
            <div class="text-2xl font-black text-slate-900">{{ $metrics['total_apps'] }}</div>
            <div class="text-xs text-slate-500 font-medium">
                {{ $metrics['sanctioned_apps'] }} Sanctioned &bull; ₹{{ number_format($metrics['disbursed_volume']) }} Disbursed
            </div>
        </div>

        <!-- Document Verification -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs space-y-2">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Documents Verified</span>
                <i data-lucide="shield-check" class="w-4 h-4 text-purple-600"></i>
            </div>
            <div class="text-2xl font-black text-slate-900">{{ $metrics['verified_docs'] }}</div>
            <div class="text-xs text-slate-500 font-medium">
                KYC and financial proofs authenticated
            </div>
        </div>

        <!-- Follow-up Resolution -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs space-y-2">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Follow-up SLA</span>
                <i data-lucide="check-circle" class="w-4 h-4 text-[#F4511E]"></i>
            </div>
            <div class="text-2xl font-black text-slate-900">{{ $metrics['followup_rate'] }}%</div>
            <div class="text-xs text-slate-500 font-medium">
                {{ $metrics['completed_followups'] }} / {{ $metrics['total_followups'] }} completed on schedule
            </div>
        </div>
    </div>

    <!-- Official Appraisal Reviews Table -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="history" class="w-4 h-4 text-slate-700"></i>
                    Formal Appraisal History & Manager Feedback
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Dual-control performance evaluations logged by Department Supervisors and Admin</p>
            </div>
            <span class="text-xs font-bold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">
                {{ $reviews->count() }} Appraisals
            </span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($reviews as $rev)
                <div class="py-4 space-y-2 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="font-black text-slate-900 text-sm">Period: {{ $rev->review_period }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200 uppercase">
                                {{ $rev->period_type ?? 'Quarterly' }}
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $rev->status === 'Approved' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                {{ $rev->status }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-slate-400">Score:</span>
                            <span class="font-black text-slate-900 text-sm">{{ number_format($rev->performance_score, 1) }} / 5.0</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 p-3 rounded-2xl bg-slate-50 border border-slate-100 text-[11.5px]">
                        <div>
                            <span class="text-slate-400 block text-[10.5px]">Evaluator / Reviewer</span>
                            <span class="font-bold text-slate-800">{{ $rev->reviewer->name ?? 'Admin Management' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10.5px]">Disbursed Target / Achieved</span>
                            <span class="font-bold text-slate-800">
                                ₹{{ number_format($rev->achieved_metric) }} / ₹{{ number_format($rev->target_metric) }}
                            </span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10.5px]">Task Completion Rate</span>
                            <span class="font-bold text-emerald-600">{{ $rev->task_completion_rate }}%</span>
                        </div>
                    </div>

                    @if($rev->manager_feedback)
                        <div class="p-3 rounded-2xl bg-amber-50/60 border border-amber-100 text-[11.5px]">
                            <span class="font-bold text-amber-900 block text-[10.5px] uppercase">Manager Feedback & Commendation</span>
                            <p class="text-slate-700 mt-0.5 leading-relaxed">{{ $rev->manager_feedback }}</p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="py-8 text-center text-slate-400 text-xs">
                    <i data-lucide="award" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                    No formal performance appraisal records logged yet. Your baseline score is <strong>{{ number_format($metrics['rating'], 1) }} / 5.0</strong>.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection

