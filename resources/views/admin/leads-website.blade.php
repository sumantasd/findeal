@extends('layouts.portal')

@section('portal_title', 'Website Inquiries - FINDEAL Admin')
@section('page_title', 'Direct Website Inquiries & Submissions')

@section('portal_content')
<div x-data="{ 
    detailsModal: false,
    assignModal: false,
    selectedInquiry: null,
    assignInquiryId: null,
    openDetails(inquiry) {
        this.selectedInquiry = inquiry;
        this.detailsModal = true;
    },
    openAssign(id) {
        this.assignInquiryId = id;
        this.assignModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-50 text-blue-700">Digital Inbound</span>
                <span class="text-xs text-slate-400 font-semibold">• Website Inquiries</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Direct Website Inquiries</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Real-time borrower requests captured directly from the FINDEAL public website, loan product pages, and contact forms.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.leads.assignment') }}" class="px-3.5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="user-check" class="w-3.5 h-3.5 text-[#F4511E]"></i> Assign Staff
            </a>
            <a href="{{ route('admin.leads') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="users" class="w-3.5 h-3.5 text-slate-500"></i> All Leads
            </a>
        </div>
    </div>

    <!-- Quick Metric Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Total Website Submissions</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($totalInquiries) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-blue-700">Online Forms</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">New Inquiries</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">{{ number_format($newInquiries) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">Action Required</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Under Follow-up</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">{{ number_format($inProgressInquiries) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">Active</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Converted to Loan</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-emerald-600">{{ number_format($convertedInquiries) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">Files Created</span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.leads.website') }}" method="GET" class="flex flex-col md:flex-row items-center justify-between gap-3">
            <div class="relative w-full md:w-96">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search inquiry ID, name, email, phone..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
            </div>

            <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto justify-end">
                <select name="status" class="px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 bg-slate-50/50 font-medium">
                    <option value="">All Statuses</option>
                    <option value="New" {{ $selectedStatus === 'New' ? 'selected' : '' }}>New</option>
                    <option value="In Progress" {{ $selectedStatus === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="Converted" {{ $selectedStatus === 'Converted' ? 'selected' : '' }}>Converted</option>
                    <option value="Rejected" {{ $selectedStatus === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>

                <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase">From:</span>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="bg-transparent text-xs text-slate-700 font-semibold focus:outline-none">
                </div>
                <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase">To:</span>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="bg-transparent text-xs text-slate-700 font-semibold focus:outline-none">
                </div>

                <button type="submit" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-2xs">
                    Filter
                </button>
                @if($searchQuery || $selectedStatus || $dateFrom || $dateTo)
                    <a href="{{ route('admin.leads.website') }}" class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Inquiries Table Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-blue-500"></div>
                <h3 class="text-xs font-bold text-[#172B45] uppercase tracking-wider">Website Inquiries Queue</h3>
                <span class="text-[11px] font-black px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $inquiries->total() }}</span>
            </div>
            <span class="text-[11px] text-slate-400 font-medium">Direct inquiries from FINDEAL.in</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/60">
                    <tr>
                        <th class="py-3 px-4">Inquiry Ref</th>
                        <th class="py-3 px-4">Borrower Details</th>
                        <th class="py-3 px-4">Product & Requirement</th>
                        <th class="py-3 px-4">Submission Date</th>
                        <th class="py-3 px-4">Assigned Staff</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($inquiries as $inquiry)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3 px-4">
                            <span class="font-mono font-bold text-[#06345B] block">{{ $inquiry->lead_code }}</span>
                            <span class="text-[10px] text-slate-400">ID: #{{ $inquiry->id }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-bold text-[#172B45]">{{ $inquiry->customer?->user?->name ?? ($inquiry->full_name ?: 'Guest Eligibility Lead') }}</div>
                            <div class="text-[10px] text-slate-400 flex flex-wrap items-center gap-1.5 mt-0.5">
                                <span>{{ $inquiry->phone }}</span>
                                @if($inquiry->customer?->user?->email ?? $inquiry->email)
                                    <span>•</span>
                                    <span>{{ $inquiry->customer?->user?->email ?? $inquiry->email }}</span>
                                @endif
                            </div>
                            <div class="mt-1">
                                @if($inquiry->customer_id)
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                        Customer #{{ $inquiry->customer_id }} Linked
                                        @if($inquiry->loanApplication)
                                            &bull; {{ $inquiry->loanApplication->application_no }}
                                        @endif
                                    </span>
                                @elseif($inquiry->auth_status === 'pending_auth')
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-50 text-amber-700 border border-amber-200/70">
                                        Pending Customer Auth
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-extrabold text-[#172B45]">₹{{ number_format($inquiry->requested_amount, 2) }}</div>
                            <div class="text-[10px] text-slate-500 mt-0.5 font-semibold">
                                {{ $inquiry->category?->name ?? 'General Inquiry' }}
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="text-slate-700 font-semibold block">{{ $inquiry->created_at ? $inquiry->created_at->format('M d, Y') : 'N/A' }}</span>
                            <span class="text-[10px] text-slate-400">{{ $inquiry->created_at ? $inquiry->created_at->format('h:i A') : '' }}</span>
                        </td>
                        <td class="py-3 px-4">
                            @if($inquiry->employee?->user)
                                <div class="flex items-center gap-1.5">
                                    <div class="w-5 h-5 rounded-full bg-[#06345B] text-white flex items-center justify-center text-[9px] font-black">
                                        {{ strtoupper(substr($inquiry->employee->user->name, 0, 1)) }}
                                    </div>
                                    <span class="text-xs font-semibold text-slate-700">{{ $inquiry->employee->user->name }}</span>
                                </div>
                            @else
                                <button type="button" @click="openAssign({{ $inquiry->id }})" 
                                        class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 hover:bg-amber-100 transition inline-flex items-center gap-1">
                                    <i data-lucide="user-plus" class="w-3 h-3"></i> Assign Officer
                                </button>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            @if($inquiry->status === 'Converted')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 inline-flex items-center gap-1">
                                    <i data-lucide="check" class="w-3 h-3"></i> Converted
                                </span>
                            @elseif($inquiry->status === 'In Progress' || $inquiry->status === 'Contacted')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 inline-flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3 h-3"></i> In Progress
                                </span>
                            @elseif($inquiry->status === 'New')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-orange-50 text-[#F4511E] inline-flex items-center gap-1">
                                    <i data-lucide="sparkles" class="w-3 h-3"></i> New
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 inline-flex items-center gap-1">
                                    {{ $inquiry->status }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" @click="openDetails({{ json_encode($inquiry) }})"
                                        class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition flex items-center gap-1">
                                    <i data-lucide="eye" class="w-3.5 h-3.5 text-slate-500"></i> Details
                                </button>
                                @if($inquiry->status !== 'Converted')
                                    <form action="{{ route('admin.leads.convert', $inquiry->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Convert this inquiry into a loan application?');">
                                        @csrf
                                        <button type="submit" class="px-2 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition">
                                            Convert
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 px-4 text-center">
                            <div class="max-w-md mx-auto space-y-3">
                                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto">
                                    <i data-lucide="globe" class="w-6 h-6"></i>
                                </div>
                                <h4 class="text-sm font-bold text-[#172B45]">No Website Inquiries Found</h4>
                                <p class="text-xs text-slate-400 leading-relaxed">
                                    No website inquiry records match your search or filter options.
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($inquiries->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $inquiries->links() }}
        </div>
        @endif
    </div>

    <!-- Inquiry Details Modal -->
    <div x-show="detailsModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="detailsModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="detailsModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="detailsModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full border border-slate-100">
                
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-black">
                            <i data-lucide="globe" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#172B45]">Website Inquiry Details</h3>
                            <span class="text-xs font-mono font-bold text-blue-700" x-text="selectedInquiry?.lead_code"></span>
                        </div>
                    </div>
                    <button type="button" @click="detailsModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="p-6 space-y-4 text-xs text-slate-600">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Full Name</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedInquiry?.customer?.user?.name || selectedInquiry?.full_name || 'Guest (Pending Registration)'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Mobile Number</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedInquiry?.phone"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Email Address</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedInquiry?.customer?.user?.email || selectedInquiry?.email || 'Not Provided Yet'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Customer Account Status</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedInquiry?.customer_id ? ('Linked (Customer #' + selectedInquiry.customer_id + ' • ' + (selectedInquiry.auth_status || 'authenticated') + ')') : (selectedInquiry?.auth_status || 'pending_auth')"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Loan Category</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedInquiry?.category?.name || 'General'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Requested Amount</span>
                            <span class="font-black text-[#172B45] text-sm mt-0.5 block" x-text="'₹' + Number(selectedInquiry?.requested_amount || 0).toLocaleString()"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl col-span-2">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Submission Channel</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedInquiry?.source || 'Website Form'"></span>
                        </div>
                    </div>

                    <template x-if="selectedInquiry?.form_payload && Object.keys(selectedInquiry.form_payload).length > 0">
                        <div class="p-3.5 bg-blue-50/50 rounded-xl border border-blue-200/60">
                            <span class="text-[10px] font-bold text-[#06345B] uppercase tracking-wider block mb-2">Submitted Loan-Specific Details</span>
                            <div class="grid grid-cols-2 gap-2">
                                <template x-for="[key, val] in Object.entries(selectedInquiry.form_payload)" :key="key">
                                    <div class="text-[11px] bg-white px-2.5 py-1.5 rounded-lg border border-slate-200/70">
                                        <span class="text-slate-400 font-bold uppercase text-[9px] block" x-text="key.replace(/_/g, ' ')"></span>
                                        <span class="font-bold text-slate-800" x-text="val"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/60">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Message / Notes Submitted</span>
                        <p class="text-xs text-slate-700 leading-relaxed" x-text="selectedInquiry?.remarks || 'No additional remarks submitted.'"></p>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end">
                    <button type="button" @click="detailsModal = false" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold transition">
                        Close Details
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Assign Staff Modal -->
    <div x-show="assignModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="assignModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="assignModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="assignModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-100">
                
                <form :action="'{{ url('admin/leads') }}/' + assignInquiryId + '/assign'" method="POST">
                    @csrf
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#06345B] flex items-center justify-center font-black">
                                <i data-lucide="user-plus" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-[#172B45]">Assign Loan Officer</h3>
                                <p class="text-xs text-slate-500 font-medium">Delegate this website inquiry to a relationship manager.</p>
                            </div>
                        </div>
                        <button type="button" @click="assignModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4 text-xs text-slate-600">
                        <div>
                            <label class="block text-slate-700 font-bold mb-1">Select Employee / Officer *</label>
                            <select name="employee_id" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                                <option value="">Choose Staff Member</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->user->name ?? 'Emp #'.$emp->id }} ({{ $emp->department }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-slate-700 font-bold mb-1">Assignment Instructions / Notes</label>
                            <textarea name="remarks" rows="2" placeholder="e.g. Call borrower regarding Home Loan eligibility..."
                                      class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700"></textarea>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                        <button type="button" @click="assignModal = false" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-sm">
                            Confirm Assignment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
