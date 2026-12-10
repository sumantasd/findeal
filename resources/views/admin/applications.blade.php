@extends('layouts.portal')

@section('portal_title', 'All Loan Applications - FINDEAL Admin')
@section('page_title', 'Central Loan Applications Master')

@section('portal_content')
<div x-data="{ 
    detailModal: false, 
    statusModal: false,
    selectedApp: null,
    statusAppId: null,
    statusAppNo: '',
    statusCurrent: '',
    openDetails(app) {
        this.selectedApp = app;
        this.detailModal = true;
    },
    openStatus(id, appNo, status) {
        this.statusAppId = id;
        this.statusAppNo = appNo;
        this.statusCurrent = status;
        this.statusModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E]/10 text-[#F4511E]">Credit & Lending</span>
                <span class="text-xs text-slate-400 font-semibold">• Master Pipeline</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Loan Applications Repository</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Central processing pipeline, credit underwriting review, banking institution mapping, and payout disbursement tracking.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.applications', array_merge(request()->query(), ['export' => 'csv'])) }}" 
               class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="download" class="w-3.5 h-3.5 text-slate-500"></i> Export Applications (CSV)
            </a>
            <a href="{{ route('admin.loans.documents') }}" class="px-3.5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="file-check" class="w-3.5 h-3.5 text-[#F4511E]"></i> Document Desk
            </a>
        </div>
    </div>

    <!-- Quick Metric Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Total Application Files</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($totalApplications) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">Files Sourced</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Under Credit Review</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">{{ number_format($underReviewCount) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">In Underwriting</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Sanctioned Offers</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">{{ number_format($sanctionedCount) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-[#06345B]">Approved</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Disbursed Volume</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-emerald-600">₹{{ number_format($totalDisbursedVolume / 100000, 1) }}L</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">{{ $disbursedCount }} Disbursed</span>
            </div>
        </div>
    </div>

    <!-- Search & Multi-filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.applications') }}" method="GET" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                <div class="relative md:col-span-2">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search Application No, borrower, phone, Partner code..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                </div>

                <div>
                    <select name="status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 bg-slate-50/50 font-medium">
                        <option value="">All Statuses</option>
                        <option value="Submitted" {{ $selectedStatus === 'Submitted' ? 'selected' : '' }}>Submitted</option>
                        <option value="Under Review" {{ $selectedStatus === 'Under Review' ? 'selected' : '' }}>Under Review</option>
                        <option value="Sanctioned" {{ $selectedStatus === 'Sanctioned' ? 'selected' : '' }}>Sanctioned</option>
                        <option value="Disbursed" {{ $selectedStatus === 'Disbursed' ? 'selected' : '' }}>Disbursed</option>
                        <option value="Draft" {{ $selectedStatus === 'Draft' ? 'selected' : '' }}>Draft</option>
                        <option value="Rejected" {{ $selectedStatus === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div>
                    <select name="product_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 bg-slate-50/50 font-medium">
                        <option value="">All Loan Products</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}" {{ $selectedProduct == $prod->id ? 'selected' : '' }}>{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select name="lender_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 bg-slate-50/50 font-medium">
                        <option value="">All Lenders / Banks</option>
                        @foreach($lenders as $lender)
                            <option value="{{ $lender->id }}" {{ $selectedLender == $lender->id ? 'selected' : '' }}>{{ $lender->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-1 border-t border-slate-100">
                <div class="flex items-center gap-2">
                    <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">From:</span>
                        <input type="date" name="date_from" value="{{ $dateFrom }}" class="bg-transparent text-xs text-slate-700 font-semibold focus:outline-none">
                    </div>
                    <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">To:</span>
                        <input type="date" name="date_to" value="{{ $dateTo }}" class="bg-transparent text-xs text-slate-700 font-semibold focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-2xs">
                        Filter Applications
                    </button>
                    @if($searchQuery || $selectedStatus || $selectedProduct || $selectedLender || $dateFrom || $dateTo)
                        <a href="{{ route('admin.applications') }}" class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Applications Table Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-[#F4511E]"></div>
                <h3 class="text-xs font-bold text-[#172B45] uppercase tracking-wider">Loan Application Files</h3>
                <span class="text-[11px] font-black px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $applications->total() }}</span>
            </div>
            <span class="text-[11px] text-slate-400 font-medium">Click Details to view 18-section detailed audit</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/60">
                    <tr>
                        <th class="py-3 px-4">Application No</th>
                        <th class="py-3 px-4">Customer Details</th>
                        <th class="py-3 px-4">Product & Lender</th>
                        <th class="py-3 px-4">Financials (Req / Sanc / Disb)</th>
                        <th class="py-3 px-4">Sourcing Partner</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($applications as $app)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3 px-4">
                            <span class="font-mono font-bold text-[#06345B] block">{{ $app->application_no }}</span>
                            <span class="text-[10px] text-slate-400">{{ $app->created_at ? $app->created_at->format('M d, Y') : 'N/A' }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-bold text-[#172B45]">{{ $app->customer?->user?->name ?? 'Customer' }}</div>
                            <div class="text-[10px] text-slate-400 flex items-center gap-1.5 mt-0.5">
                                <span>{{ $app->customer?->user?->phone ?? 'N/A' }}</span>
                                <span>•</span>
                                <span>{{ $app->customer?->city ?: 'India' }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-bold text-[#172B45]">{{ $app->product?->name ?? ($app->category?->name ?? 'Loan File') }}</div>
                            <div class="text-[10px] text-slate-500 flex items-center gap-1 mt-0.5 font-medium">
                                <i data-lucide="landmark" class="w-3 h-3 text-slate-400"></i>
                                <span>{{ $app->lender?->name ?? 'Lender Unassigned' }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-extrabold text-[#172B45]">₹{{ number_format($app->requested_amount, 2) }}</div>
                            <div class="text-[10px] text-slate-400 flex items-center gap-1.5 mt-0.5 font-mono">
                                <span class="text-blue-700 font-bold" title="Sanctioned">S: ₹{{ number_format($app->sanctioned_amount ?? 0) }}</span>
                                <span>•</span>
                                <span class="text-emerald-700 font-bold" title="Disbursed">D: ₹{{ number_format($app->disbursed_amount ?? 0) }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            @if($app->partner)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 font-mono block max-w-max">
                                    {{ $app->partner->partner_code }}
                                </span>
                                <span class="text-[9.5px] text-slate-400 truncate max-w-[120px] block mt-0.5">
                                    {{ $app->partner->company_name ?? ($app->partner->user?->name ?? 'FINDEAL Partner') }}
                                </span>
                            @else
                                <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">Direct Customer</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            @if($app->status === 'Disbursed')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200/60 inline-flex items-center gap-1">
                                    <i data-lucide="check-circle-2" class="w-3 h-3"></i> Disbursed
                                </span>
                            @elseif($app->status === 'Sanctioned')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-blue-50 text-blue-700 border border-blue-200/60 inline-flex items-center gap-1">
                                    <i data-lucide="award" class="w-3 h-3"></i> Sanctioned
                                </span>
                            @elseif($app->status === 'Under Review')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-orange-50 text-[#F4511E] border border-orange-200/60 inline-flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3 h-3"></i> Under Review
                                </span>
                            @elseif($app->status === 'Submitted')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-slate-100 text-slate-700 inline-flex items-center gap-1">
                                    <i data-lucide="send" class="w-3 h-3"></i> Submitted
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-slate-100 text-slate-600">
                                    {{ $app->status }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" @click="openDetails({{ json_encode($app) }})"
                                        class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition flex items-center gap-1"
                                        title="View Master Details">
                                    <i data-lucide="eye" class="w-3.5 h-3.5 text-slate-500"></i> Details
                                </button>
                                <button type="button" @click="openStatus({{ $app->id }}, '{{ $app->application_no }}', '{{ $app->status }}')"
                                        class="px-2.5 py-1.5 rounded-lg bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-1"
                                        title="Update Status">
                                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-[#F4511E]"></i> Status
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 px-4 text-center">
                            <div class="max-w-md mx-auto space-y-3">
                                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-[#F4511E] flex items-center justify-center mx-auto">
                                    <i data-lucide="file-text" class="w-6 h-6"></i>
                                </div>
                                <h4 class="text-sm font-bold text-[#172B45]">No Loan Applications Found</h4>
                                <p class="text-xs text-slate-400 leading-relaxed">
                                    No application files match the active filters or search criteria.
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $applications->links() }}
        </div>
        @endif
    </div>

    <!-- Master Application Details Modal -->
    <div x-show="detailModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="detailModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="detailModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="detailModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full border border-slate-100">
                
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-black">
                            <i data-lucide="file-check-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#172B45]">Master Application Details</h3>
                            <span class="text-xs font-mono font-bold text-[#06345B]" x-text="selectedApp?.application_no"></span>
                        </div>
                    </div>
                    <button type="button" @click="detailModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="p-6 space-y-4 text-xs text-slate-600 max-h-[70vh] overflow-y-auto">
                    <div class="grid grid-cols-3 gap-3">
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Customer Name</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedApp?.customer?.user?.name || 'N/A'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Customer Mobile</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedApp?.customer?.user?.phone || 'N/A'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Borrower Email</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedApp?.customer?.user?.email || 'N/A'"></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Loan Product</span>
                            <span class="font-bold text-[#172B45] text-xs mt-0.5 block" x-text="selectedApp?.product?.name || selectedApp?.category?.name || 'Loan'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Banking Institution</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedApp?.lender?.name || 'Unassigned'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Current Status</span>
                            <span class="font-black text-[#F4511E] text-xs mt-0.5 block" x-text="selectedApp?.status"></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="p-3.5 bg-blue-50/50 rounded-xl border border-blue-100">
                            <span class="text-[10px] font-bold text-blue-700 uppercase tracking-wider block">Requested Amount</span>
                            <span class="font-black text-blue-950 text-sm mt-0.5 block" x-text="'₹' + Number(selectedApp?.requested_amount || 0).toLocaleString()"></span>
                        </div>
                        <div class="p-3.5 bg-purple-50/50 rounded-xl border border-purple-100">
                            <span class="text-[10px] font-bold text-purple-700 uppercase tracking-wider block">Sanctioned Amount</span>
                            <span class="font-black text-purple-950 text-sm mt-0.5 block" x-text="'₹' + Number(selectedApp?.sanctioned_amount || 0).toLocaleString()"></span>
                        </div>
                        <div class="p-3.5 bg-emerald-50/50 rounded-xl border border-emerald-100">
                            <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider block">Disbursed Amount</span>
                            <span class="font-black text-emerald-950 text-sm mt-0.5 block" x-text="'₹' + Number(selectedApp?.disbursed_amount || 0).toLocaleString()"></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Sourced by FINDEAL Partner</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="(selectedApp?.partner?.partner_code || 'Direct Customer') + ' • ' + (selectedApp?.partner?.company_name || '')"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Assigned Relationship Officer</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedApp?.employee?.user?.name || 'Unassigned'"></span>
                        </div>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/60">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Underwriter Remarks</span>
                        <p class="text-xs text-slate-700 leading-relaxed" x-text="selectedApp?.remarks || 'No notes on file.'"></p>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">Application File: <strong class="text-slate-700 font-mono" x-text="selectedApp?.application_no"></strong></span>
                    <button type="button" @click="detailModal = false" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold transition">
                        Close Details
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Change Modal -->
    <div x-show="statusModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="statusModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="statusModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="statusModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-100">
                
                <form :action="'{{ url('admin/loans/applications') }}/' + statusAppId + '/status'" method="POST">
                    @csrf
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-black">
                                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-[#172B45]">Update Credit Status</h3>
                                <span class="text-xs font-mono font-bold text-[#06345B]" x-text="statusAppNo"></span>
                            </div>
                        </div>
                        <button type="button" @click="statusModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4 text-xs text-slate-600" x-data="{ targetStatus: '' }">
                        <div>
                            <label class="block text-slate-700 font-bold mb-1">Target Application Status *</label>
                            <select name="status" x-model="targetStatus" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                                <option value="Under Review">Under Review</option>
                                <option value="Sanctioned">Sanctioned</option>
                                <option value="Disbursed">Disbursed</option>
                                <option value="Rejected">Rejected</option>
                                <option value="Draft">Draft</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-slate-700 font-bold mb-1">Select Lending Institution</label>
                            <select name="lender_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                                <option value="">Keep Existing / None</option>
                                @foreach($lenders as $lender)
                                    <option value="{{ $lender->id }}">{{ $lender->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div x-show="targetStatus === 'Sanctioned'">
                            <label class="block text-slate-700 font-bold mb-1">Sanctioned Loan Amount (₹)</label>
                            <input type="number" name="sanctioned_amount" placeholder="e.g. 500000"
                                   class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                        </div>

                        <div x-show="targetStatus === 'Disbursed'">
                            <label class="block text-slate-700 font-bold mb-1">Disbursed Amount (₹)</label>
                            <input type="number" name="disbursed_amount" placeholder="e.g. 500000"
                                   class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                        </div>

                        <div>
                            <label class="block text-slate-700 font-bold mb-1">Underwriter Remarks</label>
                            <textarea name="remarks" rows="2" placeholder="Specify approval rationale or status note..."
                                      class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700"></textarea>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                        <button type="button" @click="statusModal = false" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-sm">
                            Apply Transition
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
