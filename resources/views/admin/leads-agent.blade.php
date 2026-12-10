@extends('layouts.portal')

@section('portal_title', 'Partner Submitted Leads - FINDEAL Admin')
@section('page_title', 'Partner Submitted Leads')

@section('portal_content')
<div x-data="{ 
    detailsModal: false,
    selectedLead: null,
    openDetails(lead) {
        this.selectedLead = lead;
        this.detailsModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-purple-50 text-purple-700">Partner Network</span>
                <span class="text-xs text-slate-400 font-semibold">• Partner Pipeline</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Partner Submitted Leads</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">FINDEAL Partner sourced borrower files awaiting internal review, assignment, and banking submission.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.agents.active') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="handshake" class="w-3.5 h-3.5 text-slate-500"></i> Active Partner Network
            </a>
            <a href="{{ route('admin.leads') }}" class="px-3.5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="list" class="w-3.5 h-3.5 text-[#F4511E]"></i> All Leads
            </a>
        </div>
    </div>

    <!-- Quick Metric Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Total Partner Leads</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($totalAgentLeads) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-purple-50 text-purple-700">Brokered</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Awaiting Review</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">{{ number_format($newAgentLeads) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">New Files</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Converted to Loans</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-emerald-600">{{ number_format($convertedAgentLeads) }}</span>
                @php
                    $dsaRate = $totalAgentLeads > 0 ? round(($convertedAgentLeads / $totalAgentLeads) * 100, 1) : 0;
                @endphp
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">{{ $dsaRate }}% Ratio</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Sourced Pipeline Volume</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">₹{{ number_format($totalAgentVolume / 100000, 1) }}L</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">INR</span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.leads.agent') }}" method="GET" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                <div class="relative md:col-span-2">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search lead code, applicant name, phone, partner code..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                </div>

                <div>
                    <select name="partner_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 bg-slate-50/50 font-medium">
                        <option value="">All FINDEAL Partners</option>
                        @foreach($partners as $ptr)
                            <option value="{{ $ptr->id }}" {{ $selectedPartner == $ptr->id ? 'selected' : '' }}>
                                {{ $ptr->partner_code }} - {{ $ptr->company_name ?? ($ptr->user->name ?? 'Partner') }}
                            </option>
                        @endforeach
                    </select>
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
                        Filter Leads
                    </button>
                    @if($searchQuery || $selectedPartner || $selectedStatus || $dateFrom || $dateTo)
                        <a href="{{ route('admin.leads.agent') }}" class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Agent Leads Table Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-purple-500"></div>
                <h3 class="text-xs font-bold text-[#172B45] uppercase tracking-wider">Partner Sourced Borrower Leads</h3>
                <span class="text-[11px] font-black px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $leads->total() }}</span>
            </div>
            <span class="text-[11px] text-slate-400 font-medium">Partner ownership and referral codes preserved</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/60">
                    <tr>
                        <th class="py-3 px-4">Lead Code</th>
                        <th class="py-3 px-4">Applicant & Contact</th>
                        <th class="py-3 px-4">Requirement</th>
                        <th class="py-3 px-4">Referring FINDEAL Partner</th>
                        <th class="py-3 px-4">Assigned Staff</th>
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
                            <div class="text-[10px] text-slate-400 flex items-center gap-1 mt-0.5">
                                <span>{{ $lead->phone }}</span>
                                <span>•</span>
                                <span>{{ $lead->city ?: 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-extrabold text-[#172B45]">₹{{ number_format($lead->requested_amount, 2) }}</div>
                            <span class="text-[10px] font-semibold text-slate-500">{{ $lead->category?->name ?? 'General Loan' }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-bold text-purple-800 font-mono text-[11px]">{{ $lead->partner?->partner_code ?? 'N/A' }}</div>
                            <div class="text-[10px] text-slate-500 truncate max-w-[140px]">{{ $lead->partner?->company_name ?? ($lead->partner?->user?->name ?? 'FINDEAL Partner') }}</div>
                        </td>
                        <td class="py-3 px-4">
                            @if($lead->employee?->user)
                                <div class="flex items-center gap-1.5">
                                    <div class="w-5 h-5 rounded-full bg-[#06345B] text-white flex items-center justify-center text-[9px] font-black">
                                        {{ strtoupper(substr($lead->employee->user->name, 0, 1)) }}
                                    </div>
                                    <span class="text-xs font-semibold text-slate-700">{{ $lead->employee->user->name }}</span>
                                </div>
                            @else
                                <span class="text-[11px] text-amber-600 font-bold bg-amber-50 px-2 py-0.5 rounded">Unassigned</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            @if($lead->status === 'Converted')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 inline-flex items-center gap-1">
                                    <i data-lucide="check-circle" class="w-3 h-3"></i> Converted
                                </span>
                            @elseif($lead->status === 'In Progress' || $lead->status === 'Contacted')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 inline-flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3 h-3"></i> In Progress
                                </span>
                            @elseif($lead->status === 'New')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-orange-50 text-[#F4511E] inline-flex items-center gap-1">
                                    <i data-lucide="sparkles" class="w-3 h-3"></i> New
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600">
                                    {{ $lead->status }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" @click="openDetails({{ json_encode($lead) }})"
                                        class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition flex items-center gap-1">
                                    <i data-lucide="eye" class="w-3.5 h-3.5 text-slate-500"></i> Details
                                </button>
                                @if($lead->status !== 'Converted')
                                    <form action="{{ route('admin.leads.convert', $lead->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Convert this partner lead into a loan application?');">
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
                                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center mx-auto">
                                    <i data-lucide="handshake" class="w-6 h-6"></i>
                                </div>
                                <h4 class="text-sm font-bold text-[#172B45]">No Partner Leads Found</h4>
                                <p class="text-xs text-slate-400 leading-relaxed">
                                    No leads submitted by FINDEAL Partners match the active filter criteria.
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

    <!-- Agent Lead Details Modal -->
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
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center font-black">
                            <i data-lucide="handshake" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#172B45]">Partner Lead Details</h3>
                            <span class="text-xs font-mono font-bold text-purple-800" x-text="selectedLead?.lead_code"></span>
                        </div>
                    </div>
                    <button type="button" @click="detailsModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="p-6 space-y-4 text-xs text-slate-600">
                    <div class="p-3 bg-purple-50/70 border border-purple-200/60 rounded-xl flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-purple-700 uppercase tracking-wider block">Referring FINDEAL Partner</span>
                            <span class="font-bold text-purple-950 text-xs mt-0.5 block" x-text="(selectedLead?.partner?.company_name || selectedLead?.partner?.user?.name || 'FINDEAL Partner') + ' (' + (selectedLead?.partner?.partner_code || 'N/A') + ')'"></span>
                        </div>
                        <span class="px-2.5 py-1 rounded bg-white text-purple-800 font-mono font-bold text-xs border border-purple-200">
                            Code: <span x-text="selectedLead?.partner?.partner_code"></span>
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Borrower Name</span>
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
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Loan Category</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedLead?.category?.name || 'General'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Requested Amount</span>
                            <span class="font-black text-[#172B45] text-sm mt-0.5 block" x-text="'₹' + Number(selectedLead?.requested_amount || 0).toLocaleString()"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Assigned Officer</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedLead?.employee?.user?.name || 'Unassigned'"></span>
                        </div>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/60">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Partner Submission Remarks</span>
                        <p class="text-xs text-slate-700 leading-relaxed" x-text="selectedLead?.remarks || 'No specific remarks provided by referring partner.'"></p>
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

</div>
@endsection
