@extends('layouts.portal')

@section('portal_title', 'Suspended Partners - FINDEAL Admin')
@section('page_title', 'Suspended & Blocked FINDEAL Partners')

@section('portal_content')
<div x-data="{ 
    inspectModal: false,
    reactivateModal: false,
    selectedAgent: null,
    reactivateAgentId: null,
    reactivateAgentCode: '',
    openInspect(agent) {
        this.selectedAgent = agent;
        this.inspectModal = true;
    },
    openReactivate(id, code) {
        this.reactivateAgentId = id;
        this.reactivateAgentCode = code;
        this.reactivateModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-50 text-rose-700">Risk & Compliance</span>
                <span class="text-xs text-slate-400 font-semibold">• Enforcement Desk</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Suspended & Blocked FINDEAL Partners</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Directory of partners whose platform routing, lead submissions, and payout disbursements have been frozen due to compliance or operational review.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.agents.active') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="users" class="w-3.5 h-3.5 text-slate-500"></i> Active Network ({{ $totalActive }})
            </a>
            <a href="{{ route('admin.agents.registrations') }}" class="px-3.5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="user-plus" class="w-3.5 h-3.5 text-[#F4511E]"></i> Registration Desk
            </a>
        </div>
    </div>

    <!-- Quick Metric Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Suspended Partners</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-rose-600">{{ number_format($totalSuspended) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-rose-50 text-rose-700">Deactivated</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Active Partners</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">{{ number_format($totalActive) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">Live Network</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Network Compliance</span>
            <div class="flex items-baseline justify-between mt-1.5">
                @php
                    $totalNetwork = $totalActive + $totalSuspended;
                    $complianceRate = $totalNetwork > 0 ? round(($totalActive / $totalNetwork) * 100, 1) : 100;
                @endphp
                <span class="text-2xl font-black text-[#172B45]">{{ $complianceRate }}%</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">Good Standing</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Reactivation Protocol</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-xs font-bold text-slate-800">Full Audit Required</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-amber-50 text-amber-700">7-Point Check</span>
            </div>
        </div>
    </div>

    <!-- Search & Date Filter Toolbar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.agents.suspended') }}" method="GET" class="flex flex-col md:flex-row items-center justify-between gap-3">
            <div class="relative w-full md:w-96">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search partner code, firm, name, phone, email..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
            </div>

            <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto justify-end">
                <div class="flex items-center gap-1.5 bg-slate-50/80 border border-slate-200 rounded-xl px-2.5 py-1">
                    <span class="text-[11px] font-bold text-slate-400 uppercase">From:</span>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="bg-transparent text-xs text-slate-700 font-semibold focus:outline-none">
                </div>
                <div class="flex items-center gap-1.5 bg-slate-50/80 border border-slate-200 rounded-xl px-2.5 py-1">
                    <span class="text-[11px] font-bold text-slate-400 uppercase">To:</span>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="bg-transparent text-xs text-slate-700 font-semibold focus:outline-none">
                </div>

                <button type="submit" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-2xs">
                    Filter
                </button>
                @if($searchQuery || $dateFrom || $dateTo)
                    <a href="{{ route('admin.agents.suspended') }}" class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Suspended Agents Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-rose-500"></div>
                <h3 class="text-xs font-bold text-[#172B45] uppercase tracking-wider">Suspended Partner Records</h3>
                <span class="text-[11px] font-black px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $suspendedAgents->total() }}</span>
            </div>
            <span class="text-[11px] text-slate-400 font-medium">Reactivation instantly restores portal login and file submission</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/60">
                    <tr>
                        <th class="py-3 px-4">Partner Code</th>
                        <th class="py-3 px-4">Partner / Firm</th>
                        <th class="py-3 px-4">Contact</th>
                        <th class="py-3 px-4">KYC Compliance</th>
                        <th class="py-3 px-4">Suspension Date</th>
                        <th class="py-3 px-4 text-center">Historical Files</th>
                        <th class="py-3 px-4 text-right">Enforcement Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($suspendedAgents as $agent)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3 px-4">
                            <span class="font-mono font-bold text-[#06345B] block">{{ $agent->partner_code ?? 'DSA-'.$agent->id }}</span>
                            <span class="text-[10px] text-slate-400">ID: #{{ $agent->id }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-bold text-[#172B45]">{{ $agent->company_name ?? ($agent->user?->name ?? 'DSA Partner') }}</div>
                            <div class="text-[10px] text-slate-400 flex items-center gap-1.5 mt-0.5">
                                <span>Rep: {{ $agent->user?->name ?? 'N/A' }}</span>
                                <span>•</span>
                                <span>{{ $agent->business_type ?? 'Proprietorship' }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="text-slate-700">{{ $agent->user?->phone ?? 'N/A' }}</div>
                            <div class="text-[10px] text-slate-400">{{ $agent->user?->email ?? 'N/A' }}</div>
                        </td>
                        <td class="py-3 px-4">
                            @php
                                $kycStatus = $agent->kyc?->verification_status ?? 'unsubmitted';
                            @endphp
                            @if($kycStatus === 'verified')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 inline-flex items-center gap-1">
                                    <i data-lucide="shield-check" class="w-3 h-3"></i> KYC Verified
                                </span>
                            @elseif($kycStatus === 'pending')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 inline-flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3 h-3"></i> KYC Pending
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 inline-flex items-center gap-1">
                                    <i data-lucide="alert-triangle" class="w-3 h-3"></i> KYC Missing
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <span class="text-slate-700 font-semibold block">{{ $agent->updated_at->format('M d, Y') }}</span>
                            <span class="text-[10px] text-slate-400">{{ $agent->updated_at->format('h:i A') }}</span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold font-mono">
                                {{ $agent->applications_count ?? $agent->applications()->count() }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" @click="openInspect({{ json_encode($agent) }})"
                                        class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition flex items-center gap-1"
                                        title="Inspect Details">
                                    <i data-lucide="eye" class="w-3.5 h-3.5 text-slate-500"></i> Profile
                                </button>
                                <button type="button" @click="openReactivate({{ $agent->id }}, '{{ $agent->partner_code }}')"
                                        class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition flex items-center gap-1"
                                        title="Reactivate Partner">
                                    <i data-lucide="check-circle" class="w-3.5 h-3.5 text-emerald-600"></i> Reactivate
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 px-4 text-center">
                            <div class="max-w-md mx-auto space-y-3">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                                </div>
                                <h4 class="text-sm font-bold text-[#172B45]">No Suspended Partners</h4>
                                <p class="text-xs text-slate-400 leading-relaxed">
                                    There are currently no partner accounts under suspension. The active partner network is in good standing and routing borrower applications smoothly.
                                </p>
                                <div class="pt-2">
                                    <a href="{{ route('admin.agents.active') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-xs">
                                        <i data-lucide="users" class="w-3.5 h-3.5 text-[#F4511E]"></i> View Active Partners
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($suspendedAgents->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $suspendedAgents->links() }}
        </div>
        @endif
    </div>

    <!-- Inspect Suspended Profile Modal -->
    <div x-show="inspectModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="inspectModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="inspectModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="inspectModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-slate-100">
                
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-black">
                            <i data-lucide="alert-octagon" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#172B45]">Suspended Partner Details</h3>
                            <span class="text-xs font-mono font-bold text-[#06345B]" x-text="selectedAgent?.partner_code"></span>
                        </div>
                    </div>
                    <button type="button" @click="inspectModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="p-6 space-y-5 text-xs text-slate-600">
                    <div class="p-3.5 bg-rose-50/70 border border-rose-200/80 rounded-xl flex items-start gap-3 text-rose-900">
                        <i data-lucide="shield-alert" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                        <div>
                            <div class="font-bold text-xs">Account Under Enforcement Hold</div>
                            <div class="text-[11px] text-rose-700 mt-0.5">
                                This partner cannot submit new loan leads, access borrower confidential documentation, or withdraw commissions while suspended.
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Company / Agency</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedAgent?.company_name || 'N/A'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Authorized Representative</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedAgent?.user?.name || 'N/A'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Primary Phone</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedAgent?.user?.phone || 'N/A'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Email Address</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedAgent?.user?.email || 'N/A'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">PAN Identifier</span>
                            <span class="font-mono font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedAgent?.pan_number || 'Not Submitted'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">GSTIN Registration</span>
                            <span class="font-mono font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedAgent?.gst_number || 'Unregistered'"></span>
                        </div>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/60">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-2">Settlement Bank Coordinates</span>
                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <span class="text-[10px] text-slate-400 block">Bank Name</span>
                                <span class="font-semibold text-slate-800" x-text="selectedAgent?.bank_name || 'N/A'"></span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 block">Account Number</span>
                                <span class="font-mono font-semibold text-slate-800" x-text="selectedAgent?.account_number ? '•••• ' + selectedAgent.account_number.slice(-4) : 'N/A'"></span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 block">IFSC Code</span>
                                <span class="font-mono font-semibold text-slate-800" x-text="selectedAgent?.ifsc_code || 'N/A'"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] text-slate-500 font-medium">To restore access, click Reactivate Partner below.</span>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="inspectModal = false" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                            Close
                        </button>
                        <button type="button" @click="inspectModal = false; openReactivate(selectedAgent?.id, selectedAgent?.partner_code)" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-2xs">
                            Reactivate Partner
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reactivate Confirmation Modal -->
    <div x-show="reactivateModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="reactivateModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="reactivateModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="reactivateModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-100">
                
                <form :action="'{{ url('admin/agents/status') }}/' + reactivateAgentId" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="Approved">

                    <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-emerald-50/50">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-black">
                                <i data-lucide="check-circle" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-[#172B45]">Reactivate FINDEAL Partner</h3>
                                <span class="text-xs font-mono font-bold text-emerald-800" x-text="reactivateAgentCode"></span>
                            </div>
                        </div>
                        <button type="button" @click="reactivateModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4 text-xs text-slate-600">
                        <p class="leading-relaxed">
                            Are you sure you want to lift the suspension for partner <strong class="text-slate-800 font-mono" x-text="reactivateAgentCode"></strong>?
                        </p>
                        <div class="p-3 bg-emerald-50/60 rounded-xl border border-emerald-100 text-emerald-800 text-[11px] leading-relaxed">
                            <i data-lucide="info" class="w-3.5 h-3.5 inline mr-1 text-emerald-600"></i>
                            Upon reactivation, the partner's linked user account will be set to <strong>Active</strong>, allowing full login access to the FINDEAL Partner portal and borrower lead submission.
                        </div>

                        <div>
                            <label class="block text-slate-700 font-bold mb-1.5">Audit Remarks / Justification</label>
                            <textarea name="remarks" rows="3" required placeholder="Specify compliance verification resolution or rationale for lifting suspension..."
                                      class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-emerald-500 text-slate-700"></textarea>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                        <button type="button" @click="reactivateModal = false" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm flex items-center gap-1.5">
                            <i data-lucide="check" class="w-4 h-4"></i> Confirm Reactivation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
