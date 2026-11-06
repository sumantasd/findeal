@extends('layouts.portal')

@section('portal_title', 'Application Status Timeline - FINDEAL Admin')
@section('page_title', 'Application Audit Stream & Timeline')

@section('portal_content')
<div x-data="{ 
    inspectModal: false, 
    activeEvent: {
        id: '',
        app_no: '',
        applicant: '',
        product: '',
        from_status: '',
        to_status: '',
        user: '',
        remarks: '',
        created_at: ''
    },
    openInspect(item) {
        this.activeEvent = { ...item };
        this.inspectModal = true;
    }
}" class="space-y-6">

    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold mb-2">
                <span class="w-2 h-2 rounded-full bg-[#06345B] animate-pulse"></span>
                Credit Underwriting &bull; Real-time Audit Trail
            </div>
            <h2 class="text-2xl font-black text-[#172B45] tracking-tight">Application Status Timeline</h2>
            <p class="text-xs text-slate-500 font-medium mt-1">Chronological audit ledger documenting every state transition, credit decision, and operational remark across all loan files.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.applications') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                <i data-lucide="layers" class="w-4 h-4 text-[#06345B]"></i> All Applications
            </a>
            <a href="{{ route('admin.loans.timeline') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                <i data-lucide="refresh-cw" class="w-4 h-4 text-[#F4511E]"></i> Live Stream
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Transitions</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1">{{ number_format($totalTransitions) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Lifetime state changes</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#06345B] flex items-center justify-center">
                <i data-lucide="git-commit" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Activity Today</p>
                <h3 class="text-2xl font-black text-[#F4511E] mt-1">{{ number_format($transitionsToday) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Updated since midnight</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sanctions Logged</p>
                <h3 class="text-2xl font-black text-emerald-700 mt-1">{{ number_format($sanctionedEvents) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Underwriting approvals</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="check-check" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Disbursements Logged</p>
                <h3 class="text-2xl font-black text-indigo-700 mt-1">{{ number_format($disbursedEvents) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Payout transitions</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <i data-lucide="banknote" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <!-- Search & Filter Controls -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
        <form action="{{ route('admin.loans.timeline') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                    <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search App Ref, borrower name, remark..." 
                           class="w-full text-xs pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                </div>
            </div>
            <div>
                <select name="to_status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Target Statuses</option>
                    @foreach(['Draft', 'Submitted', 'Under Review', 'Verified', 'Sanctioned', 'Disbursed', 'Rejected'] as $st)
                        <option value="{{ $st }}" {{ $selectedStatus === $st ? 'selected' : '' }}>To: {{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="date" name="date_from" value="{{ $dateFrom }}" placeholder="Date From" 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1 flex items-center justify-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply
                </button>
                @if($searchQuery || $selectedStatus || $dateFrom)
                    <a href="{{ route('admin.loans.timeline') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition" title="Clear Filters">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Timeline Audit Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Timestamp & Date</th>
                        <th class="p-4">Application Details</th>
                        <th class="p-4">Borrower & Product</th>
                        <th class="p-4">State Transition</th>
                        <th class="p-4">Updated By</th>
                        <th class="p-4">Operational Remarks</th>
                        <th class="p-4 text-right">Inspect</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($timelines as $t)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 whitespace-nowrap">
                            <div class="font-bold text-[#172B45]">{{ $t->created_at->format('d M Y, h:i A') }}</div>
                            <div class="text-[10px] text-slate-400 font-medium">{{ $t->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <a href="{{ route('admin.applications', ['search' => $t->application?->application_no]) }}" class="font-mono font-bold text-[#064A78] hover:underline flex items-center gap-1.5">
                                <i data-lucide="file-text" class="w-3.5 h-3.5 text-slate-400"></i>
                                {{ $t->application?->application_no ?? ('APP-' . $t->application_id) }}
                            </a>
                            <div class="text-[10px] text-slate-500 font-medium">Ref #{{ $t->id }}</div>
                        </td>
                        <td class="p-4">
                            <div class="font-bold text-[#172B45]">{{ $t->application?->customer?->user?->name ?? 'Direct Customer' }}</div>
                            <div class="text-[11px] text-slate-500 font-semibold">{{ $t->application?->product?->name ?? 'Loan Product' }}</div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 bg-slate-50 px-2.5 py-1 rounded-lg border border-slate-200">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ 
                                    $t->from_status === 'Sanctioned' ? 'bg-emerald-100 text-emerald-800' : 
                                    ($t->from_status === 'Disbursed' ? 'bg-indigo-100 text-indigo-800' : 
                                    ($t->from_status === 'Rejected' ? 'bg-rose-100 text-rose-800' : 'bg-slate-200 text-slate-700')) 
                                }}">{{ $t->from_status ?? 'Initial' }}</span>
                                <i data-lucide="arrow-right" class="w-3 h-3 text-slate-400"></i>
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase {{ 
                                    $t->to_status === 'Sanctioned' ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 
                                    ($t->to_status === 'Disbursed' ? 'bg-indigo-100 text-indigo-800 border border-indigo-300' : 
                                    ($t->to_status === 'Rejected' ? 'bg-rose-100 text-rose-800 border border-rose-300' : 
                                    ($t->to_status === 'Under Review' ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-blue-100 text-[#06345B] border border-blue-300'))) 
                                }}">{{ $t->to_status }}</span>
                            </div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-[#06345B]/10 text-[#06345B] flex items-center justify-center font-black text-[10px]">
                                    {{ strtoupper(substr($t->user?->name ?? 'SYS', 0, 2)) }}
                                </div>
                                <span class="font-semibold text-slate-700">{{ $t->user?->name ?? 'System Automated' }}</span>
                            </div>
                        </td>
                        <td class="p-4 max-w-xs">
                            <p class="text-slate-600 truncate text-xs" title="{{ $t->remarks }}">
                                {{ $t->remarks ?: 'No specific remark recorded for this status change.' }}
                            </p>
                        </td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <button @click="openInspect({
                                id: '{{ $t->id }}',
                                app_no: '{{ $t->application?->application_no ?? ('APP-' . $t->application_id) }}',
                                applicant: '{{ addslashes($t->application?->customer?->user?->name ?? 'Direct Customer') }}',
                                product: '{{ addslashes($t->application?->product?->name ?? 'Loan Product') }}',
                                from_status: '{{ $t->from_status ?? 'Initial' }}',
                                to_status: '{{ $t->to_status }}',
                                user: '{{ addslashes($t->user?->name ?? 'System Automated') }}',
                                remarks: '{{ addslashes($t->remarks ?? 'None') }}',
                                created_at: '{{ $t->created_at->format('d M Y, h:i:s A') }}'
                            })" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-[#06345B] hover:text-white text-slate-700 text-xs font-bold transition">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-slate-400 font-semibold">
                            <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                                <i data-lucide="git-commit" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-600">No application timeline events recorded yet</p>
                            <p class="text-xs text-slate-400 mt-1">Status changes from underwriter actions will appear chronologically here.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($timelines->hasPages())
        <div class="p-4 border-t border-slate-100 bg-[#F8FAFC]">
            {{ $timelines->links() }}
        </div>
        @endif
    </div>

    <!-- Inspector Modal -->
    <div x-show="inspectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="inspectModal = false" class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-slate-200 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-[#06345B] text-white flex items-center justify-center font-bold">
                        <i data-lucide="file-clock" class="w-5 h-5 text-[#F4511E]"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-[#172B45]">Audit Event #<span x-text="activeEvent.id"></span></h3>
                        <p class="text-xs text-slate-500 font-medium">Logged on <span x-text="activeEvent.created_at"></span></p>
                    </div>
                </div>
                <button @click="inspectModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-200">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="p-6 space-y-4 text-xs">
                <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                    <div>
                        <span class="text-slate-400 font-bold block">Application Number:</span>
                        <span class="font-mono font-bold text-[#06345B] text-sm" x-text="activeEvent.app_no"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold block">Borrower Name:</span>
                        <span class="font-bold text-[#172B45] text-sm" x-text="activeEvent.applicant"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold block">Loan Product:</span>
                        <span class="font-semibold text-slate-700" x-text="activeEvent.product"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold block">Updated By User:</span>
                        <span class="font-semibold text-slate-700" x-text="activeEvent.user"></span>
                    </div>
                </div>

                <div class="p-4 bg-blue-50/50 rounded-2xl border border-blue-100 text-center">
                    <span class="text-slate-500 font-bold block mb-1.5 uppercase text-[10px] tracking-wider">Status Flow Transition</span>
                    <div class="inline-flex items-center gap-3">
                        <span class="px-3 py-1 rounded-lg bg-white border border-slate-200 font-bold text-slate-600 text-xs" x-text="activeEvent.from_status"></span>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-[#F4511E]"></i>
                        <span class="px-3 py-1 rounded-lg bg-[#06345B] font-black text-white text-xs" x-text="activeEvent.to_status"></span>
                    </div>
                </div>

                <div>
                    <label class="font-bold text-slate-700 block mb-1">Operational Remarks / Assessment Notes:</label>
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 text-slate-700 leading-relaxed font-medium" x-text="activeEvent.remarks"></div>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button @click="inspectModal = false" class="px-5 py-2 rounded-xl bg-[#06345B] text-white text-xs font-bold hover:bg-[#064A78]">
                    Close
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
