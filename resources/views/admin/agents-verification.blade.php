@extends('layouts.portal')

@section('portal_title', 'Partner Verification Queue - FINDEAL Admin')
@section('page_title', 'Partner Verification & Activation')

@section('portal_content')
<div x-data="{ 
    checklistModal: false,
    selectedPartner: null,
    openChecklist(partner) {
        this.selectedPartner = partner;
        this.checklistModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E]/10 text-[#F4511E]">Quality & Compliance</span>
                <span class="text-xs text-slate-400 font-semibold">• Pre-Activation Audit</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Partner Verification & Activation Desk</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Final compliance verification stage evaluating all 7 regulatory criteria before permitting live referral routing and commission payout.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.agents.active') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="users" class="w-3.5 h-3.5 text-slate-500"></i> Active Partners
            </a>
            <a href="{{ route('admin.agents.verification') }}" class="px-3.5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Refresh Queue
            </a>
        </div>
    </div>

    <!-- Quick Verification Metrics -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Total Partners in Queue</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($totalInQueue) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">Profiles</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Pending Activation</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">{{ number_format($pendingVerificationCount) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">Awaiting Action</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Authorized Partners</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">{{ number_format($approvedCount) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">Verified</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Awaiting KYC Approval</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($kycPendingCount) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-rose-50 text-rose-700">Document Desk</span>
            </div>
        </div>
    </div>

    <!-- Search Toolbar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.agents.verification') }}" method="GET" class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="relative w-full sm:w-96">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search partner code, firm, name, phone..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                @if($searchQuery)
                    <a href="{{ route('admin.agents.verification') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition">
                        Reset
                    </a>
                @endif
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Filter Queue
                </button>
            </div>
        </form>
    </div>

    <!-- Verification Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-[#172B45] tracking-tight">Compliance Verification Matrix</h2>
                <p class="text-[11px] text-slate-500 font-medium">Showing {{ $partners->firstItem() ?? 0 }} to {{ $partners->lastItem() ?? 0 }} of {{ $partners->total() }} partner profiles</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">Page {{ $partners->currentPage() }} of {{ $partners->lastPage() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200/80 text-[10px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4">Partner Code</th>
                        <th class="py-3 px-4">Partner Name & Firm</th>
                        <th class="py-3 px-4">Checklist Progress</th>
                        <th class="py-3 px-4">KYC State</th>
                        <th class="py-3 px-4">Settlement Bank</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Audit Checklist</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($partners as $agent)
                    @php
                        $checklist = $agent->checklist ?? [];
                        $passed = $checklist['checks_passed'] ?? 0;
                        $total = $checklist['total_checks'] ?? 7;
                        $percent = round(($passed / $total) * 100);

                        $isReady = $checklist['is_ready'] ?? false;
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <!-- Partner Code -->
                        <td class="py-3.5 px-4 whitespace-nowrap font-mono font-bold text-[#06345B]">
                            {{ $agent->partner_code }}
                        </td>

                        <!-- Name & Agency -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-[#06345B] text-white font-black flex items-center justify-center text-xs shrink-0">
                                    {{ strtoupper(substr($agent->user?->name ?? 'A', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-[#172B45] text-xs truncate">{{ $agent->user?->name ?? 'Agent' }}</p>
                                    <p class="text-[11px] text-slate-500 font-medium truncate">{{ $agent->company_name ?: 'Individual' }} • {{ $agent->user?->phone ?? '—' }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- Checklist Progress Bar -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="space-y-1 w-36">
                                <div class="flex items-center justify-between text-[10px] font-bold">
                                    <span class="{{ $passed === $total ? 'text-emerald-600' : 'text-slate-600' }}">{{ $passed }}/{{ $total }} Criteria</span>
                                    <span class="text-slate-400 font-mono">{{ $percent }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                    <div class="h-1.5 rounded-full {{ $passed === $total ? 'bg-emerald-500' : ($passed >= 5 ? 'bg-[#06345B]' : 'bg-amber-500') }}" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        </td>

                        <!-- KYC State -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($agent->kyc && $agent->kyc->verification_status === 'verified')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    KYC Compliant
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    KYC Incomplete
                                </span>
                            @endif
                        </td>

                        <!-- Settlement Bank -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($agent->bank_name && $agent->account_number)
                                <span class="font-bold text-slate-800 block text-xs">{{ $agent->bank_name }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">•••• {{ substr($agent->account_number, -4) }}</span>
                            @else
                                <span class="text-[11px] text-rose-500 font-semibold italic">Missing Bank IFSC</span>
                            @endif
                        </td>

                        <!-- Status -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase {{ $agent->status === 'Approved' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($agent->status === 'Pending' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                                {{ $agent->status }}
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" 
                                        @click="openChecklist({{ json_encode([
                                            'id' => $agent->id,
                                            'partner_code' => $agent->partner_code,
                                            'name' => $agent->user?->name ?? 'Agent',
                                            'company' => $agent->company_name ?: 'Individual',
                                            'status' => $agent->status,
                                            'checklist' => $checklist,
                                        ]) }})"
                                        class="px-2.5 py-1 rounded-lg border border-slate-200 text-[#06345B] hover:bg-slate-100 font-bold text-xs transition flex items-center gap-1">
                                    <i data-lucide="check-square" class="w-3.5 h-3.5"></i> Checklist
                                </button>

                                @if($agent->status !== 'Approved')
                                    <form action="{{ route('admin.agents.status', $agent->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit" 
                                                class="px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition flex items-center gap-1"
                                                {{ !$isReady ? 'disabled title="Cannot activate until KYC & Bank details are verified."' : '' }}>
                                            <i data-lucide="check" class="w-3.5 h-3.5"></i> Authorize
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 px-4 text-center text-slate-400">
                            <i data-lucide="shield-check" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-bold text-sm text-[#172B45]">No partners found in verification queue.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($partners->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $partners->links() }}
        </div>
        @endif
    </div>

    <!-- CHECKLIST INSPECT MODAL -->
    <div x-cloak x-show="checklistModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden"
             @click.away="checklistModal = false">
            
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded bg-[#F4511E] text-white text-[10px] font-black uppercase tracking-wider" x-text="selectedPartner?.partner_code"></span>
                    <h3 class="font-bold text-sm tracking-tight" x-text="'Pre-Activation Checklist: ' + selectedPartner?.name"></h3>
                </div>
                <button type="button" @click="checklistModal = false" class="text-slate-400 hover:text-white transition p-1">✕</button>
            </div>

            <div class="p-6 space-y-3 text-xs text-slate-700">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between">
                    <span class="font-extrabold text-[#172B45]">Overall Verification Status:</span>
                    <span class="font-bold uppercase px-2 py-0.5 rounded" :class="selectedPartner?.checklist?.is_ready ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'" x-text="selectedPartner?.checklist?.is_ready ? 'Ready For Live Activation' : 'Pending Mandatory Criteria'"></span>
                </div>

                <div class="space-y-2 pt-2">
                    <!-- 1. Personal -->
                    <div class="flex items-center justify-between p-2.5 rounded-lg border border-slate-100 bg-slate-50/50">
                        <span class="font-semibold text-slate-800">1. Personal & Contact Identity (Name & Email)</span>
                        <span :class="selectedPartner?.checklist?.personal_verified ? 'text-emerald-600 font-bold' : 'text-rose-500 font-bold'" x-text="selectedPartner?.checklist?.personal_verified ? '✔ Verified' : '✖ Missing'"></span>
                    </div>

                    <!-- 2. Mobile -->
                    <div class="flex items-center justify-between p-2.5 rounded-lg border border-slate-100 bg-slate-50/50">
                        <span class="font-semibold text-slate-800">2. Primary Phone / Mobile Registration</span>
                        <span :class="selectedPartner?.checklist?.mobile_verified ? 'text-emerald-600 font-bold' : 'text-rose-500 font-bold'" x-text="selectedPartner?.checklist?.mobile_verified ? '✔ Verified' : '✖ Missing'"></span>
                    </div>

                    <!-- 3. Address -->
                    <div class="flex items-center justify-between p-2.5 rounded-lg border border-slate-100 bg-slate-50/50">
                        <span class="font-semibold text-slate-800">3. Business Entity & Agency Address</span>
                        <span :class="selectedPartner?.checklist?.address_verified ? 'text-emerald-600 font-bold' : 'text-rose-500 font-bold'" x-text="selectedPartner?.checklist?.address_verified ? '✔ Verified' : '✖ Missing'"></span>
                    </div>

                    <!-- 4. PAN -->
                    <div class="flex items-center justify-between p-2.5 rounded-lg border border-slate-100 bg-slate-50/50">
                        <span class="font-semibold text-slate-800">4. PAN Card Identification Recorded</span>
                        <span :class="selectedPartner?.checklist?.pan_verified ? 'text-emerald-600 font-bold' : 'text-rose-500 font-bold'" x-text="selectedPartner?.checklist?.pan_verified ? '✔ Verified' : '✖ Missing'"></span>
                    </div>

                    <!-- 5. KYC Status -->
                    <div class="flex items-center justify-between p-2.5 rounded-lg border border-slate-100 bg-slate-50/50">
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-slate-800">5. KYC Documents Approved by Auditor</span>
                            <a :href="'{{ route('admin.agents.kyc') }}?search=' + (selectedPartner?.partner_code || '')" target="_blank" class="px-2 py-0.5 rounded bg-blue-50 text-[#06345B] hover:bg-blue-100 text-[10px] font-bold inline-flex items-center gap-1 transition" title="Open KYC Desk for this partner">
                                <i data-lucide="external-link" class="w-3 h-3"></i> Inspect KYC
                            </a>
                        </div>
                        <span :class="selectedPartner?.checklist?.kyc_verified ? 'text-emerald-600 font-bold' : 'text-rose-500 font-bold'" x-text="selectedPartner?.checklist?.kyc_verified ? '✔ Verified' : '✖ Missing'"></span>
                    </div>

                    <!-- 6. Bank -->
                    <div class="flex items-center justify-between p-2.5 rounded-lg border border-slate-100 bg-slate-50/50">
                        <span class="font-semibold text-slate-800">6. Settlement Bank Details (Bank, A/C, IFSC)</span>
                        <span :class="selectedPartner?.checklist?.bank_verified ? 'text-emerald-600 font-bold' : 'text-rose-500 font-bold'" x-text="selectedPartner?.checklist?.bank_verified ? '✔ Verified' : '✖ Missing'"></span>
                    </div>
                </div>
            </div>

            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                <span class="text-[11px] text-slate-400">All 6 mandatory criteria must pass before activation.</span>
                <button type="button" @click="checklistModal = false" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 font-bold text-xs text-slate-700">
                    Close Checklist
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
