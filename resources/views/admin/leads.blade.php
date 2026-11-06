@extends('layouts.portal')

@section('portal_title', 'All Leads - FINDEAL Admin')
@section('page_title', 'All Inbound & Sourced Leads')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    editModal: false,
    detailsModal: false,
    selectedLead: null,
    currentLead: { id: '', lead_code: '', full_name: '', email: '', phone: '', city: '', requested_amount: '', loan_category_id: '', employment_type: '', monthly_income: '', status: '', employee_id: '', partner_id: '', remarks: '' },
    openDetails(lead) {
        this.selectedLead = lead;
        this.detailsModal = true;
    },
    openEdit(lead) {
        this.currentLead = { ...lead };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E]/10 text-[#F4511E]">Leads & Customers</span>
                <span class="text-xs text-slate-400 font-semibold">• Inbound Clearinghouse</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">All Inbound & Sourced Leads</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Central repository for borrower inquiries, loan requirements, credit qualification, and conversion to active loan files.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.leads', array_merge(request()->query(), ['export' => 'csv'])) }}" 
               class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="download" class="w-3.5 h-3.5 text-slate-500"></i> Export Leads (CSV)
            </a>
            <button @click="createModal = true" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-2 shadow-sm">
                <i data-lucide="plus-circle" class="w-4 h-4 text-[#F4511E]"></i> Create Inbound Lead
            </button>
        </div>
    </div>

    <!-- Quick Metric Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Total Pipeline Leads</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($totalLeads) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">All Sources</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">New Inbound</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">{{ number_format($newLeads) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">Needs Contact</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">In Qualification</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">{{ number_format($inProgressLeads) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-[#06345B]">Follow-up Active</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Converted to Loans</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-emerald-600">{{ number_format($convertedLeads) }}</span>
                @php
                    $rate = $totalLeads > 0 ? round(($convertedLeads / $totalLeads) * 100, 1) : 0;
                @endphp
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">{{ $rate }}% Ratio</span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.leads') }}" method="GET" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                <div class="relative md:col-span-2">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search code, name, phone, email, city..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                </div>

                <div>
                    <select name="status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 bg-slate-50/50 font-medium">
                        <option value="">All Statuses</option>
                        <option value="New" {{ $selectedStatus === 'New' ? 'selected' : '' }}>New</option>
                        <option value="In Progress" {{ $selectedStatus === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="Converted" {{ $selectedStatus === 'Converted' ? 'selected' : '' }}>Converted</option>
                        <option value="Rejected" {{ $selectedStatus === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div>
                    <select name="source" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 bg-slate-50/50 font-medium">
                        <option value="">All Sources</option>
                        <option value="Website" {{ $selectedSource === 'Website' ? 'selected' : '' }}>Website</option>
                        <option value="Partner Portal" {{ $selectedSource === 'Partner Portal' ? 'selected' : '' }}>Partner Portal</option>
                        <option value="Admin Direct" {{ $selectedSource === 'Admin Direct' ? 'selected' : '' }}>Admin Direct</option>
                    </select>
                </div>

                <div>
                    <select name="category_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 bg-slate-50/50 font-medium">
                        <option value="">All Products</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $selectedCategory == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-1 border-t border-slate-100">
                <div class="flex flex-wrap items-center gap-2">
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
                        Apply Filters
                    </button>
                    @if($searchQuery || $selectedStatus || $selectedSource || $selectedCategory || $dateFrom || $dateTo)
                        <a href="{{ route('admin.leads') }}" class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Leads Table Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-[#F4511E]"></div>
                <h3 class="text-xs font-bold text-[#172B45] uppercase tracking-wider">Active Inbound Leads</h3>
                <span class="text-[11px] font-black px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $leads->total() }}</span>
            </div>
            <span class="text-[11px] text-slate-400 font-medium">Click Convert to immediately create an active Loan Application</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/60">
                    <tr>
                        <th class="py-3 px-4">Lead Ref</th>
                        <th class="py-3 px-4">Applicant & Contact</th>
                        <th class="py-3 px-4">Loan Requirement</th>
                        <th class="py-3 px-4">Lead Origin</th>
                        <th class="py-3 px-4">Assigned Officer</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($leads as $lead)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3 px-4">
                            <span class="font-mono font-bold text-[#06345B] block">{{ $lead->lead_code }}</span>
                            <span class="text-[10px] text-slate-400">{{ $lead->created_at ? $lead->created_at->format('M d, Y') : 'N/A' }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-bold text-[#172B45]">{{ $lead->full_name }}</div>
                            <div class="text-[10px] text-slate-400 flex items-center gap-1.5 mt-0.5">
                                <span>{{ $lead->phone }}</span>
                                <span>•</span>
                                <span>{{ $lead->city ?: 'India' }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-extrabold text-[#172B45]">₹{{ number_format($lead->requested_amount, 2) }}</div>
                            <div class="text-[10px] text-slate-500 mt-0.5">
                                <span class="px-1.5 py-0.2 rounded bg-slate-100 font-semibold">{{ $lead->category?->name ?? 'General Loan' }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            @if($lead->partner)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 inline-flex items-center gap-1">
                                    <i data-lucide="handshake" class="w-3 h-3"></i> {{ $lead->partner->partner_code }}
                                </span>
                            @elseif($lead->source === 'Website')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 inline-flex items-center gap-1">
                                    <i data-lucide="globe" class="w-3 h-3"></i> Website
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 inline-flex items-center gap-1">
                                    <i data-lucide="user" class="w-3 h-3"></i> {{ $lead->source ?: 'Direct' }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            @if($lead->employee?->user)
                                <div class="flex items-center gap-1.5">
                                    <div class="w-5 h-5 rounded-full bg-[#06345B] text-white flex items-center justify-center text-[9px] font-black">
                                        {{ strtoupper(substr($lead->employee->user->name, 0, 1)) }}
                                    </div>
                                    <span class="text-xs font-semibold text-slate-700 truncate max-w-[110px]">{{ $lead->employee->user->name }}</span>
                                </div>
                            @else
                                <span class="text-[11px] text-amber-600 font-bold bg-amber-50 px-2 py-0.5 rounded">Unassigned</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            @if($lead->status === 'Converted')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200/60 inline-flex items-center gap-1">
                                    <i data-lucide="check-circle" class="w-3 h-3"></i> Converted
                                </span>
                            @elseif($lead->status === 'In Progress' || $lead->status === 'Contacted')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-blue-50 text-[#06345B] border border-blue-200/60 inline-flex items-center gap-1">
                                    <i data-lucide="phone-call" class="w-3 h-3"></i> In Progress
                                </span>
                            @elseif($lead->status === 'New')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-orange-50 text-[#F4511E] border border-orange-200/60 inline-flex items-center gap-1">
                                    <i data-lucide="sparkles" class="w-3 h-3"></i> New
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-rose-50 text-rose-700 border border-rose-200/60 inline-flex items-center gap-1">
                                    <i data-lucide="x" class="w-3 h-3"></i> {{ $lead->status }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" @click="openDetails({{ json_encode($lead) }})" 
                                        class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition flex items-center gap-1"
                                        title="View Details">
                                    <i data-lucide="eye" class="w-3.5 h-3.5 text-slate-500"></i> Details
                                </button>
                                <button type="button" @click="openEdit({{ json_encode($lead) }})"
                                        class="px-2 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1"
                                        title="Edit Lead">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                </button>
                                @if($lead->status !== 'Converted')
                                    <form action="{{ route('admin.leads.convert', $lead->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Convert this lead into an active loan application?');">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition flex items-center gap-1" title="Convert to Application">
                                            <i data-lucide="arrow-right-circle" class="w-3.5 h-3.5 text-emerald-600"></i> Convert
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
                                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-[#F4511E] flex items-center justify-center mx-auto">
                                    <i data-lucide="inbox" class="w-6 h-6"></i>
                                </div>
                                <h4 class="text-sm font-bold text-[#172B45]">No Matching Leads Found</h4>
                                <p class="text-xs text-slate-400 leading-relaxed">
                                    No inbound borrower leads match the selected search criteria or filters.
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leads->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $leads->links() }}
        </div>
        @endif
    </div>

    <!-- Create Lead Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="createModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="createModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="createModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-slate-100">
                
                <form action="{{ route('admin.leads.store') }}" method="POST">
                    @csrf
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-black">
                                <i data-lucide="user-plus" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-[#172B45]">Create Inbound Lead</h3>
                                <p class="text-xs text-slate-500 font-medium">Capture a borrower requirement directly into the sales pipeline.</p>
                            </div>
                        </div>
                        <button type="button" @click="createModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4 text-xs text-slate-600">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Borrower Full Name *</label>
                                <input type="text" name="full_name" required placeholder="e.g. Ramesh Kumar"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Mobile Number (10 Digits) *</label>
                                <input type="text" name="phone" required placeholder="e.g. 9876543210"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Email Address *</label>
                                <input type="email" name="email" required placeholder="ramesh@example.com"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">City / Location</label>
                                <input type="text" name="city" placeholder="e.g. Mumbai, Maharashtra"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Loan Product *</label>
                                <select name="loan_category_id" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Requested Amount (₹) *</label>
                                <input type="number" name="requested_amount" required min="1000" step="5000" placeholder="500000"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Employment Type</label>
                                <select name="employment_type" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                                    <option value="Salaried">Salaried</option>
                                    <option value="Self-Employed Professional">Self-Employed Professional</option>
                                    <option value="Business Owner">Business Owner</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Monthly Income (₹)</label>
                                <input type="number" name="monthly_income" placeholder="75000"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Lead Source</label>
                                <select name="source" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                                    <option value="Website">Website</option>
                                    <option value="Admin Direct">Admin Direct</option>
                                    <option value="Partner Portal">Partner Portal</option>
                                    <option value="Direct Call">Direct Call</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Assign Loan Officer</label>
                                <select name="employee_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                                    <option value="">Leave Unassigned</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}">{{ $emp->user->name ?? 'Emp #'.$emp->id }} ({{ $emp->department }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-slate-700 font-bold mb-1">Borrower Notes & Remarks</label>
                            <textarea name="remarks" rows="2" placeholder="Specify requirements, preferred tenure, or specific banking preferences..."
                                      class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700"></textarea>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                        <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-sm flex items-center gap-1.5">
                            <i data-lucide="check" class="w-4 h-4 text-[#F4511E]"></i> Save Inbound Lead
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Lead Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="editModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="editModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="editModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full border border-slate-100">
                
                <form :action="'{{ url('admin/leads') }}/' + currentLead.id" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#06345B] flex items-center justify-center font-black">
                                <i data-lucide="edit" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-[#172B45]">Update Lead Details</h3>
                                <span class="text-xs font-mono font-bold text-[#F4511E]" x-text="currentLead.lead_code"></span>
                            </div>
                        </div>
                        <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4 text-xs text-slate-600">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Borrower Name</label>
                                <input type="text" name="full_name" x-model="currentLead.full_name" required
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Mobile Number</label>
                                <input type="text" name="phone" x-model="currentLead.phone" required
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Email</label>
                                <input type="email" name="email" x-model="currentLead.email" required
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Requested Amount (₹)</label>
                                <input type="number" name="requested_amount" x-model="currentLead.requested_amount" required
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Lead Status</label>
                                <select name="status" x-model="currentLead.status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                                    <option value="New">New</option>
                                    <option value="In Progress">In Progress</option>
                                    <option value="Converted">Converted</option>
                                    <option value="Rejected">Rejected</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Assign Loan Officer</label>
                                <select name="employee_id" x-model="currentLead.employee_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                                    <option value="">Unassigned</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}">{{ $emp->user->name ?? 'Emp #'.$emp->id }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-slate-700 font-bold mb-1">Status Remarks / Update Notes</label>
                            <textarea name="remarks" x-model="currentLead.remarks" rows="2"
                                      class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700"></textarea>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                        <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-sm">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Lead Details Modal -->
    <div x-show="detailsModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="detailsModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="detailsModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="detailsModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-slate-100">
                
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-black">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#172B45]">Lead Details</h3>
                            <span class="text-xs font-mono font-bold text-[#06345B]" x-text="selectedLead?.lead_code"></span>
                        </div>
                    </div>
                    <button type="button" @click="detailsModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="p-6 space-y-4 text-xs text-slate-600">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Applicant Name</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedLead?.full_name"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Contact Phone</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedLead?.phone"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Email Address</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedLead?.email"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">City / State</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedLead?.city || 'Not Provided'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Requested Amount</span>
                            <span class="font-extrabold text-[#172B45] text-sm mt-0.5 block" x-text="'₹' + Number(selectedLead?.requested_amount || 0).toLocaleString()"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Loan Category</span>
                            <span class="font-semibold text-slate-800 text-xs mt-0.5 block" x-text="selectedLead?.category?.name || 'General'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Employment Type</span>
                            <span class="font-semibold text-slate-800 text-xs mt-0.5 block" x-text="selectedLead?.employment_type || 'N/A'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Monthly Income</span>
                            <span class="font-semibold text-slate-800 text-xs mt-0.5 block" x-text="'₹' + Number(selectedLead?.monthly_income || 0).toLocaleString()"></span>
                        </div>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/60">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Administrative Notes</span>
                        <p class="text-xs text-slate-700" x-text="selectedLead?.remarks || 'No notes currently recorded.'"></p>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">Created: <span x-text="selectedLead?.created_at ? new Date(selectedLead.created_at).toLocaleDateString() : 'N/A'"></span></span>
                    <button type="button" @click="detailsModal = false" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold transition">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
