@extends('layouts.portal')

@section('portal_title', 'Loan Applications Queue - Staff Operations')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Assigned Loan Applications Queue')

@section('portal_content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Loan Applications Queue</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Underwrite, verify documents, record committee remarks, and progress loan files to sanction.</p>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold border border-slate-200">
                Total Files: <strong class="text-slate-900">{{ $stageCounts['all'] }}</strong>
            </span>
        </div>
    </div>

    <!-- Stage Navigation Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1" style="scrollbar-width: thin;">
        @php
            $stages = [
                '' => ['label' => 'All Applications', 'count' => $stageCounts['all']],
                'Submitted' => ['label' => 'New Submitted', 'count' => $stageCounts['Submitted']],
                'Under Verification' => ['label' => 'Under Verification', 'count' => $stageCounts['Under Verification']],
                'Documents Pending' => ['label' => 'Docs Pending', 'count' => $stageCounts['Documents Pending']],
                'Underwriter Review' => ['label' => 'Underwriter Review', 'count' => $stageCounts['Underwriter Review']],
                'Sanctioned' => ['label' => 'Sanctioned', 'count' => $stageCounts['Sanctioned']],
                'Disbursed' => ['label' => 'Disbursed', 'count' => $stageCounts['Disbursed']],
                'Rejected' => ['label' => 'Rejected', 'count' => $stageCounts['Rejected']],
            ];
            $currentStatus = request('status', '');
        @endphp

        @foreach($stages as $key => $meta)
            <a href="{{ route('employee.applications', array_merge(request()->query(), ['status' => $key, 'page' => 1])) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap flex items-center gap-2 {{ $currentStatus === $key ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
                <span>{{ $meta['label'] }}</span>
                <span class="px-1.5 py-0.2 rounded-md text-[10px] {{ $currentStatus === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $meta['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Search & Filter Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-xs">
        <form method="GET" action="{{ route('employee.applications') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <div class="sm:col-span-3 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by application number, applicant name, phone, email..."
                       class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#F4511E]/20">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center justify-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Filter Queue
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('employee.applications') }}" class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition" title="Clear Filters">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Applications Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th>Application No</th>
                        <th>Applicant Details</th>
                        <th>Product & Lender</th>
                        <th>Amount & Terms</th>
                        <th>Docs Verification</th>
                        <th>Current Stage</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $app)
                        @php
                            $totalDocs = $app->documents->count();
                            $verifiedDocs = $app->documents->whereIn('verification_status', ['Verified', 'Approved'])->count();
                            $pendingDocs = $app->documents->where('verification_status', 'Pending')->count();
                            $rejectedDocs = $app->documents->where('verification_status', 'Rejected')->count();
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td>
                                <div class="font-black text-slate-900">#{{ $app->application_no }}</div>
                                <div class="text-[11px] text-slate-500">Submitted {{ $app->created_at->format('d M Y') }}</div>
                                @if($app->partner)
                                    <div class="text-[10px] text-sky-600 font-semibold mt-0.5">
                                        Partner: {{ $app->partner->partner_code ?? 'Partner' }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="font-bold text-slate-800">{{ $app->customer->user->name ?? 'Applicant' }}</div>
                                <div class="text-xs text-slate-600 flex items-center gap-1 mt-0.5">
                                    <i data-lucide="phone" class="w-3 h-3 text-slate-400"></i> {{ $app->customer->user->phone ?? '—' }}
                                </div>
                                <div class="text-[11px] text-slate-400 truncate max-w-[150px]">{{ $app->customer->user->email ?? '—' }}</div>
                            </td>
                            <td>
                                <div class="font-bold text-slate-800">{{ $app->product->name ?? 'Loan Product' }}</div>
                                <div class="text-[11px] text-slate-500 font-medium mt-0.5 flex items-center gap-1">
                                    <i data-lucide="landmark" class="w-3 h-3 text-slate-400"></i>
                                    {{ $app->lender->name ?? 'Direct Sanction' }}
                                </div>
                            </td>
                            <td>
                                <div class="font-black text-slate-900">₹{{ number_format($app->requested_amount) }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    {{ $app->tenure_months ? $app->tenure_months . ' mos' : '—' }}
                                    @if($app->interest_rate)
                                        • {{ $app->interest_rate }}%
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($totalDocs > 0)
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                            <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ ($verifiedDocs / $totalDocs) * 100 }}%"></div>
                                        </div>
                                        <span class="text-[11px] font-bold text-slate-700">{{ $verifiedDocs }}/{{ $totalDocs }}</span>
                                    </div>
                                    @if($rejectedDocs > 0)
                                        <div class="text-[10px] text-rose-600 font-bold mt-0.5">{{ $rejectedDocs }} doc(s) rejected</div>
                                    @endif
                                @else
                                    <span class="text-[11px] text-slate-400 italic">No docs uploaded</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $stageColor = match($app->status) {
                                        'Submitted' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'Under Verification' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Documents Pending' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        'Underwriter Review' => 'bg-purple-50 text-purple-700 border-purple-200',
                                        'Sanctioned' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Disbursed' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                        'Rejected' => 'bg-slate-100 text-slate-600 border-slate-300',
                                        default => 'bg-slate-50 text-slate-700 border-slate-200'
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $stageColor }}">
                                    {{ $app->status }}
                                </span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('employee.applications.show', $app->id) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-[#F4511E] text-white text-xs font-bold transition shadow-xs">
                                    <span>Process</span>
                                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i data-lucide="folder" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                <p class="text-xs font-bold text-slate-600">No applications found in this queue</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Files assigned to your officer account will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $applications->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
