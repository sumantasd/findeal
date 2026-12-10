@extends('layouts.portal')

@section('portal_title', 'My Applications — FINDEAL Customer Portal')
@section('page_title', 'My Loan Applications')

@section('portal_content')
<div class="space-y-6">

    <!-- Header Section with Quick Apply Button -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#172B45] tracking-tight">My Loan Applications</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">Review active, sanctioned, and draft borrowing requests.</p>
        </div>
        <a href="{{ route('customer.apply') }}" 
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-black text-xs uppercase tracking-wider shadow-sm transition">
            <i data-lucide="plus-circle" class="w-4 h-4"></i> Apply New Loan
        </a>
    </div>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Search & Filter Controls -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-2xs space-y-4">
        
        <!-- Status Tabs Bar -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar border-b border-slate-100">
            @php
                $tabs = [
                    'all' => ['label' => 'All Applications', 'count' => $tabCounts['all']],
                    'draft' => ['label' => 'Drafts', 'count' => $tabCounts['draft']],
                    'submitted' => ['label' => 'Submitted', 'count' => $tabCounts['submitted']],
                    'review' => ['label' => 'Under Review', 'count' => $tabCounts['review']],
                    'query' => ['label' => 'Queries Raised', 'count' => $tabCounts['query']],
                    'approved' => ['label' => 'Sanctioned', 'count' => $tabCounts['approved']],
                    'disbursed' => ['label' => 'Disbursed', 'count' => $tabCounts['disbursed']],
                    'rejected' => ['label' => 'Rejected', 'count' => $tabCounts['rejected']],
                ];
            @endphp

            @foreach($tabs as $tabKey => $tabInfo)
                <a href="{{ route('customer.applications.index', array_merge(request()->query(), ['tab' => $tabKey, 'page' => 1])) }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all flex items-center gap-2
                   {{ $tab === $tabKey ? 'bg-[#06345B] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>{{ $tabInfo['label'] }}</span>
                    <span class="px-1.5 py-0.2 rounded-md text-[10px] font-black {{ $tab === $tabKey ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $tabInfo['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <!-- Search & Date Filter Form -->
        <form action="{{ route('customer.applications.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-2">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <!-- Search field -->
            <div class="sm:col-span-6 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Application No, Category, Lender..."
                       class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
            </div>

            <!-- Start Date -->
            <div class="sm:col-span-2">
                <input type="date" name="start_date" value="{{ request('start_date') }}" title="Start Date"
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#06345B]">
            </div>

            <!-- End Date -->
            <div class="sm:col-span-2">
                <input type="date" name="end_date" value="{{ request('end_date') }}" title="End Date"
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#06345B]">
            </div>

            <!-- Actions -->
            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition flex items-center justify-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Filter
                </button>
                @if(request()->hasAny(['search', 'start_date', 'end_date']))
                    <a href="{{ route('customer.applications.index', ['tab' => $tab]) }}" class="p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition" title="Clear Filters">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>

    </div>

    <!-- Applications List -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-2xs">
        
        @if($applications->isEmpty())
            <div class="py-16 text-center space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <i data-lucide="folder-x" class="w-7 h-7"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-700">No applications match your criteria</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">Try adjusting your filters or submit a new loan application.</p>
                <a href="{{ route('customer.apply') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-bold uppercase tracking-wider shadow-xs hover:bg-[#E64A19] transition">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i> Apply for Loan
                </a>
            </div>
        @else

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-[#F8FAFC] text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-4">Application Reference</th>
                            <th class="py-3 px-4">Loan Category</th>
                            <th class="py-3 px-4">Requested</th>
                            <th class="py-3 px-4">Tenure</th>
                            <th class="py-3 px-4">Partner / Lender</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Applied / Updated</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-semibold text-slate-700">
                        @foreach($applications as $app)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 font-black text-[#172B45]">
                                    #{{ $app->application_no }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center gap-1.5 font-bold text-slate-800">
                                        <i data-lucide="layers" class="w-3.5 h-3.5 text-slate-400"></i>
                                        {{ $app->category?->name ?? 'Loan' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-black text-slate-900">
                                    ₹{{ number_format($app->requested_amount) }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $app->tenure_months ? $app->tenure_months . ' Mos' : 'N/A' }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $app->lender?->name ?? ($app->partner?->company_name ? 'Partner: ' . $app->partner->company_name : 'Under Allocation') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @php
                                        $badgeClass = match($app->status) {
                                            'Draft' => 'bg-slate-100 text-slate-700 border-slate-200',
                                            'Submitted', 'Under Review', 'Processing', 'Documents Received' => 'bg-amber-50 text-amber-800 border-amber-200',
                                            'Query Raised', 'Query', 'Action Required' => 'bg-rose-50 text-rose-800 border-rose-200',
                                            'Sanctioned', 'Approved' => 'bg-blue-50 text-blue-800 border-blue-200',
                                            'Disbursed' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                            'Rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-black uppercase tracking-wider border {{ $badgeClass }}">
                                        {{ $app->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-500">
                                    <span class="block text-slate-700">{{ $app->created_at->format('d M, Y') }}</span>
                                    <span class="block text-[10px] text-slate-400">Upd: {{ $app->updated_at->format('d M, Y') }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if($app->status === 'Draft')
                                            <a href="{{ route('customer.apply', ['draft_id' => $app->id]) }}" 
                                               class="px-2.5 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold transition">
                                                Resume Draft
                                            </a>
                                        @else
                                            <a href="{{ route('customer.applications.show', $app->id) }}" 
                                               class="px-2.5 py-1.5 rounded-lg bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition">
                                                Track Milestone
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile View Cards -->
            <div class="md:hidden space-y-3">
                @foreach($applications as $app)
                    <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-black text-[#172B45] text-sm">#{{ $app->application_no }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase border
                                {{ $app->status === 'Disbursed' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($app->status === 'Sanctioned' ? 'bg-blue-50 text-blue-800 border-blue-200' : 'bg-amber-50 text-amber-800 border-amber-200') }}">
                                {{ $app->status }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs text-slate-600">
                            <div>
                                <span class="block text-[10px] text-slate-400 uppercase font-bold">Category</span>
                                <span class="font-bold text-slate-800">{{ $app->category?->name ?? 'Loan' }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] text-slate-400 uppercase font-bold">Amount</span>
                                <span class="font-black text-slate-900">₹{{ number_format($app->requested_amount) }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] text-slate-400 uppercase font-bold">Tenure</span>
                                <span class="font-medium text-slate-700">{{ $app->tenure_months ? $app->tenure_months . ' Mos' : 'N/A' }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] text-slate-400 uppercase font-bold">Lender</span>
                                <span class="font-medium text-slate-700 truncate">{{ $app->lender?->name ?? 'Under Allocation' }}</span>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-slate-200/80">
                            @if($app->status === 'Draft')
                                <a href="{{ route('customer.apply', ['draft_id' => $app->id]) }}" class="w-full py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition">
                                    <span>Continue & Complete Draft</span>
                                    <i data-lucide="edit" class="w-3.5 h-3.5"></i>
                                </a>
                            @else
                                <a href="{{ route('customer.applications.show', $app->id) }}" class="w-full py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold flex items-center justify-center gap-1.5 transition">
                                    <span>Track Milestone & Details</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6 pt-4 border-t border-slate-100">
                {{ $applications->links() }}
            </div>

        @endif

    </div>

</div>
@endsection

