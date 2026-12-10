@extends('layouts.portal')

@section('portal_title', 'Lead Assignment Desk - FINDEAL Admin')
@section('page_title', 'Lead Routing & Staff Assignment')

@section('portal_content')
<div x-data="{ 
    selectedTab: 'unassigned',
    selectedLeads: [],
    selectAll: false,
    bulkModal: false,
    toggleAll() {
        if (this.selectAll) {
            this.selectedLeads = {{ json_encode($unassignedLeads->pluck('id')) }};
        } else {
            this.selectedLeads = [];
        }
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E]/10 text-[#F4511E]">Workload Management</span>
                <span class="text-xs text-slate-400 font-semibold">• Lead Distribution</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Lead Assignment & Workload Desk</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Allocate inbound borrower leads, balance officer pipeline workloads, and track conversion velocities.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.leads') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="list" class="w-3.5 h-3.5 text-slate-500"></i> All Leads
            </a>
            <a href="{{ route('admin.leads.assignment') }}" class="px-3.5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Refresh Queue
            </a>
        </div>
    </div>

    <!-- Quick Metric Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Unassigned Queue</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">{{ number_format($totalUnassigned) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">Needs Officer</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Assigned to Staff</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">{{ number_format($totalAssigned) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-[#06345B]">In Hand</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Overdue Follow-ups</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-rose-600">{{ number_format($overdueFollowUps) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-rose-50 text-rose-700">Delayed</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Active Loan Officers</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format(count($activeEmployees)) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">Available</span>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-2 border-b border-slate-200">
        <button @click="selectedTab = 'unassigned'" 
                :class="selectedTab === 'unassigned' ? 'border-[#F4511E] text-[#F4511E] font-bold' : 'border-transparent text-slate-500 hover:text-slate-800 font-semibold'"
                class="py-3 px-4 text-xs border-b-2 transition flex items-center gap-2">
            <i data-lucide="inbox" class="w-4 h-4"></i>
            <span>Unassigned Queue ({{ $totalUnassigned }})</span>
        </button>
        <button @click="selectedTab = 'workload'" 
                :class="selectedTab === 'workload' ? 'border-[#F4511E] text-[#F4511E] font-bold' : 'border-transparent text-slate-500 hover:text-slate-800 font-semibold'"
                class="py-3 px-4 text-xs border-b-2 transition flex items-center gap-2">
            <i data-lucide="users" class="w-4 h-4"></i>
            <span>Officer Workload Distribution</span>
        </button>
        <button @click="selectedTab = 'dsa'" 
                :class="selectedTab === 'dsa' ? 'border-[#F4511E] text-[#F4511E] font-bold' : 'border-transparent text-slate-500 hover:text-slate-800 font-semibold'"
                class="py-3 px-4 text-xs border-b-2 transition flex items-center gap-2">
            <i data-lucide="handshake" class="w-4 h-4"></i>
            <span>Partner Sourced Allocation</span>
        </button>
    </div>

    <!-- TAB 1: UNASSIGNED QUEUE -->
    <div x-show="selectedTab === 'unassigned'" class="space-y-4">
        
        <!-- Bulk Action Floating Bar -->
        <div x-show="selectedLeads.length > 0" x-cloak 
             class="bg-[#06345B] text-white p-4 rounded-2xl flex items-center justify-between shadow-lg transition transform">
            <div class="flex items-center gap-3">
                <span class="w-7 h-7 rounded-lg bg-[#F4511E] text-white font-bold flex items-center justify-center text-xs" x-text="selectedLeads.length"></span>
                <span class="text-xs font-semibold">Leads selected for bulk officer delegation</span>
            </div>
            <button type="button" @click="bulkModal = true" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#E64A19] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="user-check" class="w-4 h-4"></i> Assign Selected Leads
            </button>
        </div>

        <!-- Table Container -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-orange-500"></div>
                    <h3 class="text-xs font-bold text-[#172B45] uppercase tracking-wider">Unassigned Borrower Inquiries</h3>
                    <span class="text-[11px] font-black px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $unassignedLeads->total() }}</span>
                </div>
                <span class="text-[11px] text-slate-400 font-medium">Select multiple leads to bulk-delegate to a relationship officer</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F8FAFC] text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/60">
                        <tr>
                            <th class="py-3 px-4 w-10">
                                <input type="checkbox" x-model="selectAll" @change="toggleAll()" class="rounded border-slate-300 text-[#F4511E] focus:ring-[#F4511E]">
                            </th>
                            <th class="py-3 px-4">Lead Code</th>
                            <th class="py-3 px-4">Borrower Details</th>
                            <th class="py-3 px-4">Product & Requirement</th>
                            <th class="py-3 px-4">Inquiry Source</th>
                            <th class="py-3 px-4">Submitted Date</th>
                            <th class="py-3 px-4 text-right">Delegate Officer</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @forelse($unassignedLeads as $lead)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4">
                                <input type="checkbox" :value="{{ $lead->id }}" x-model="selectedLeads" class="rounded border-slate-300 text-[#F4511E] focus:ring-[#F4511E]">
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-mono font-bold text-[#06345B] block">{{ $lead->lead_code }}</span>
                                <span class="text-[10px] text-slate-400">#{{ $lead->id }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-[#172B45]">{{ $lead->full_name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $lead->phone }} • {{ $lead->email }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-extrabold text-[#172B45]">₹{{ number_format($lead->requested_amount, 2) }}</div>
                                <span class="text-[10px] font-semibold text-slate-500">{{ $lead->category?->name ?? 'General' }}</span>
                            </td>
                            <td class="py-3 px-4">
                                @if($lead->partner)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700">
                                        {{ $lead->partner->partner_code }}
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700">
                                        {{ $lead->source ?: 'Website' }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-500">
                                {{ $lead->created_at ? $lead->created_at->format('M d, Y h:i A') : 'N/A' }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <form action="{{ route('admin.leads.assign', $lead->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    <select name="employee_id" required class="px-2.5 py-1 text-xs rounded-lg border border-slate-200 text-slate-700 bg-white font-medium">
                                        <option value="">Choose Officer</option>
                                        @foreach($activeEmployees as $emp)
                                            <option value="{{ $emp->id }}">{{ $emp->user->name ?? 'Staff #'.$emp->id }} ({{ $emp->department }})</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-2xs">
                                        Assign
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center">
                                <div class="max-w-md mx-auto space-y-3">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-[#172B45]">All Leads Assigned</h4>
                                    <p class="text-xs text-slate-400 leading-relaxed">
                                        There are currently no unassigned borrower inquiries. All incoming pipeline files are assigned to active loan officers.
                                    </p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($unassignedLeads->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $unassignedLeads->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- TAB 2: OFFICER WORKLOAD -->
    <div x-show="selectedTab === 'workload'" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100">
            <h3 class="text-xs font-bold text-[#172B45] uppercase tracking-wider">Loan Officer Capacity & Conversion Velocity</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/60">
                    <tr>
                        <th class="py-3 px-4">Officer Code</th>
                        <th class="py-3 px-4">Staff Member</th>
                        <th class="py-3 px-4">Department / Role</th>
                        <th class="py-3 px-4 text-center">Active Leads Assigned</th>
                        <th class="py-3 px-4 text-center">Converted to Loans</th>
                        <th class="py-3 px-4 text-right">Conversion Ratio</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @foreach($employeeWorkload as $emp)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3 px-4 font-mono font-bold text-[#06345B]">{{ $emp['code'] }}</td>
                        <td class="py-3 px-4">
                            <div class="font-bold text-[#172B45]">{{ $emp['name'] }}</div>
                            <div class="text-[10px] text-slate-400">{{ $emp['email'] }}</div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="text-slate-800 font-semibold">{{ $emp['department'] }}</span>
                            <span class="text-[10px] text-slate-400 block">{{ $emp['designation'] }}</span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-mono font-bold text-xs">
                                {{ $emp['active_leads'] }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-mono font-bold text-xs">
                                {{ $emp['converted_leads'] }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <span class="font-bold text-[#172B45]">{{ $emp['conversion_rate'] }}%</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 3: DSA ALLOCATION -->
    <div x-show="selectedTab === 'dsa'" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100">
            <h3 class="text-xs font-bold text-[#172B45] uppercase tracking-wider">FINDEAL Partner Sourcing Allocation</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/60">
                    <tr>
                        <th class="py-3 px-4">Partner Code</th>
                        <th class="py-3 px-4">Agency / Firm</th>
                        <th class="py-3 px-4">Representative</th>
                        <th class="py-3 px-4 text-center">Total Files Submitted</th>
                        <th class="py-3 px-4 text-center">Converted</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @foreach($dsaPipeline as $dsa)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3 px-4 font-mono font-bold text-purple-700">{{ $dsa['code'] }}</td>
                        <td class="py-3 px-4 font-bold text-[#172B45]">{{ $dsa['company'] }}</td>
                        <td class="py-3 px-4">
                            <div>{{ $dsa['rep_name'] }}</div>
                            <div class="text-[10px] text-slate-400">{{ $dsa['phone'] }}</div>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 font-mono font-bold text-xs">
                                {{ $dsa['submitted_leads'] }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-mono font-bold text-xs">
                                {{ $dsa['converted_leads'] }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bulk Assign Confirmation Modal -->
    <div x-show="bulkModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="bulkModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="bulkModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="bulkModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-100">
                
                <form action="{{ route('admin.leads.bulk-assign') }}" method="POST">
                    @csrf
                    <!-- Hidden Selected Leads -->
                    <template x-for="id in selectedLeads" :key="id">
                        <input type="hidden" name="lead_ids[]" :value="id">
                    </template>

                    <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-black">
                                <i data-lucide="layers" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-[#172B45]">Bulk Delegate Leads</h3>
                                <p class="text-xs text-slate-500 font-medium">Assign <strong x-text="selectedLeads.length"></strong> leads in one action.</p>
                            </div>
                        </div>
                        <button type="button" @click="bulkModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4 text-xs text-slate-600">
                        <div>
                            <label class="block text-slate-700 font-bold mb-1">Target Loan Officer *</label>
                            <select name="employee_id" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                                <option value="">Select Officer</option>
                                @foreach($activeEmployees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->user->name ?? 'Staff #'.$emp->id }} ({{ $emp->department }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-slate-700 font-bold mb-1">Assignment Remarks</label>
                            <textarea name="remarks" rows="2" placeholder="e.g. Assigned via bulk operation..."
                                      class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700"></textarea>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                        <button type="button" @click="bulkModal = false" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-sm flex items-center gap-1.5">
                            <i data-lucide="check" class="w-4 h-4 text-[#F4511E]"></i> Confirm Bulk Assignment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
