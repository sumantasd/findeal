@extends('layouts.portal')

@section('portal_title', 'Partner Commissions - FINDEAL Admin')
@section('page_title', 'Partner Commission Management & Ledger')

@section('portal_content')
<div x-data="{ 
    calcModal: false,
    viewModal: false,
    selectedCommission: null,
    selectedAppId: '{{ $disbursedApplications->first()?->id ?? '' }}',
    appsData: {
        @foreach($disbursedApplications as $da)
            '{{ $da->id }}': {
                id: {{ $da->id }},
                app_no: '{{ $da->application_no }}',
                customer: '{{ addslashes($da->customer?->user?->name ?? 'Customer') }}',
                partner: '{{ addslashes($da->partner?->user?->name ?? 'None') }}',
                partner_id: '{{ $da->partner_id }}',
                lender: '{{ addslashes($da->lender?->name ?? 'Bank') }}',
                product: '{{ addslashes($da->product?->name ?? 'Loan') }}',
                sanctioned: {{ (float) ($da->sanctioned_amount ?: $da->requested_amount) }},
                disbursed: {{ (float) $da->totalDisbursedAmount() }},
                verified_disbursed: {{ (float) $da->totalVerifiedDisbursedAmount() }},
                is_eligible: {{ $da->isCommissionEligible() ? 'true' : 'false' }},
                ineligibility_reason: '{{ addslashes($da->getCommissionIneligibilityReason() ?? '') }}',
                disb_status: '{{ $da->disbursement_status ?? 'Pending' }}'
            },
        @endforeach
    },
    get currentApp() {
        return this.appsData[this.selectedAppId] || null;
    },
    openView(c) {
        this.selectedCommission = c;
        this.viewModal = true;
    }
}" class="space-y-6">

    <!-- Header Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#F4511E] transition">Dashboard</a>
                <span>/</span>
                <span>Commissions & Payouts</span>
                <span>/</span>
                <span class="text-[#172B45]">Partner Commissions</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Partner Commissions & Earning Desk</h1>
            <p class="text-xs text-slate-500 font-medium">Review disbursal-verified partner commissions, statutory TDS withholding, and maker-checker approvals.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.finance.commission-approval') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E8EDF3] text-slate-700 text-xs font-bold shadow-xs hover:bg-slate-50 transition">
                <i data-lucide="check-square" class="w-4 h-4 text-[#064A78]"></i> Approval Desk
            </a>
            <button @click="calcModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D83B0D] text-white text-xs font-bold shadow-sm transition">
                <i data-lucide="calculator" class="w-4 h-4"></i> Calculate Commission
            </button>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Generated</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">{{ $metrics['total_count'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Incentive Records</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center shrink-0">
                <i data-lucide="receipt" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Pending Review</span>
                <span class="text-2xl font-black text-amber-600 mt-0.5 block">{{ $metrics['pending_count'] ?? 0 }}</span>
                <span class="text-[10px] text-amber-600 font-bold mt-1 block">Awaiting Approval</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Approved & Payable</span>
                <span class="text-2xl font-black text-[#064A78] mt-0.5 block">{{ $metrics['approved_count'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Scheduled in Payouts</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Disbursed Paid</span>
                <span class="text-2xl font-black text-emerald-600 mt-0.5 block">{{ $metrics['paid_count'] ?? 0 }}</span>
                <span class="text-[10px] text-emerald-600 font-bold mt-1 block">Settled to Partners</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <i data-lucide="banknote" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between col-span-2 md:col-span-1">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Partner Share (₹)</span>
                <span class="text-xl font-black text-[#F4511E] mt-0.5 block">₹{{ number_format(($metrics['partner_volume'] ?? 0) / 100000, 2) }}L</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Cumulative Pool</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#F4511E]/10 text-[#F4511E] flex items-center justify-center shrink-0">
                <i data-lucide="trending-up" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs">
        <form method="GET" action="{{ route('admin.commissions') }}" class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by partner name, partner code, or application number..." 
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:outline-none focus:border-[#064A78] text-[#172B45] placeholder-slate-400">
            </div>

            <div class="flex items-center gap-2 overflow-x-auto">
                <select name="status" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                    <option value="">All Statuses</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Partially Paid" {{ request('status') == 'Partially Paid' ? 'selected' : '' }}>Partially Paid</option>
                    <option value="Paid" {{ request('status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                    <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>

                <button type="submit" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition shrink-0 flex items-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply
                </button>

                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.commissions') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Commissions Table -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-[#172B45]">Commission Disbursals Ledger</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Showing verified disbursal-linked brokerages, TDS deductions, and partner payouts</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                {{ $commissions->total() }} Records
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#F8FAFC] text-slate-500 font-bold border-b border-[#E8EDF3] text-[11px] uppercase tracking-wider">
                        <th class="py-3.5 px-4">Commission ID</th>
                        <th class="py-3.5 px-4">FINDEAL Partner</th>
                        <th class="py-3.5 px-4">Application Details</th>
                        <th class="py-3.5 px-4">Disbursed (₹)</th>
                        <th class="py-3.5 px-4">Rate & Gross</th>
                        <th class="py-3.5 px-4">TDS (5%)</th>
                        <th class="py-3.5 px-4">Net Payable</th>
                        <th class="py-3.5 px-4">Paid</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3]">
                    @forelse($commissions as $comm)
                        @php
                            $netPayable = $comm->net_payable ?: ($comm->partner_commission * (1 - (($comm->tds_rate ?: 5.00) / 100)));
                            $tdsAmt = $comm->tds_amount ?: ($comm->partner_commission * (($comm->tds_rate ?: 5.00) / 100));
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#06345B]">
                                COM-{{ str_pad($comm->id, 5, '0', STR_PAD_LEFT) }}
                                <span class="text-[9px] text-slate-400 block font-normal">{{ $comm->created_at->format('d M Y') }}</span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-[#172B45] block">{{ $comm->partner?->user?->name ?? 'FINDEAL Partner' }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $comm->partner?->partner_code }}</span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-[#06345B] block">{{ $comm->application?->application_no ?? 'Direct Loan' }}</span>
                                <span class="text-[10px] text-slate-500">{{ $comm->application?->product?->name ?? 'Loan' }} • <strong class="text-[#064A78]">{{ $comm->application?->lender?->name ?? 'Bank' }}</strong></span>
                            </td>

                            <td class="py-3.5 px-4 font-bold text-slate-700">
                                ₹{{ number_format($comm->loan_amount) }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-700 block">₹{{ number_format($comm->gross_commission, 2) }}</span>
                                <span class="text-[10px] text-slate-400">@ {{ $comm->commission_rate ? $comm->commission_rate . '%' : 'Slab Rate' }}</span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-rose-600 block">-₹{{ number_format($tdsAmt, 2) }}</span>
                                <span class="text-[9px] text-slate-400">TDS {{ number_format($comm->tds_rate ?: 5.0, 1) }}%</span>
                            </td>

                            <td class="py-3.5 px-4 font-black text-[#F4511E] text-sm">
                                ₹{{ number_format($netPayable, 2) }}
                            </td>

                            <td class="py-3.5 px-4 font-semibold text-emerald-700">
                                ₹{{ number_format($comm->paid_amount ?? 0, 2) }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                    {{ $comm->status === 'Paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 
                                       ($comm->status === 'Partially Paid' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 
                                       ($comm->status === 'Approved' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 
                                       ($comm->status === 'Rejected' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200'))) }}">
                                    {{ $comm->status }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button @click="openView({{ json_encode($comm->load('application.product', 'application.lender', 'partner.user', 'calculatedByUser', 'approvedByUser')) }})" title="View Details" class="p-1.5 rounded-lg bg-slate-100 hover:bg-[#06345B] hover:text-white text-slate-600 transition">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </button>

                                    @if($comm->status === 'Pending')
                                        <form action="{{ route('admin.commissions.approve', $comm->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" title="Approve Commission" class="p-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-600 transition">
                                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-12 text-center text-slate-400">
                                <i data-lucide="receipt" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p class="font-bold text-sm text-slate-600">No commission records found</p>
                                <p class="text-xs text-slate-400 mt-0.5">Use the Calculate Commission button to generate earnings for fully disbursed & verified applications.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($commissions->hasPages())
            <div class="p-4 border-t border-[#E8EDF3]">
                {{ $commissions->links() }}
            </div>
        @endif
    </div>

    <!-- Calculate Commission Modal -->
    <div x-show="calcModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="calcModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="calculator" class="w-5 h-5 text-[#F4511E]"></i> Calculate Commission for Disbursal
                </h3>
                <button @click="calcModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Approved Policy Notice -->
            <div class="bg-amber-50/70 border border-amber-200 rounded-2xl p-3 text-xs text-amber-900">
                <span class="font-black flex items-center gap-1.5 text-amber-800">
                    <i data-lucide="shield-alert" class="w-4 h-4 text-amber-600"></i> Approved Business Policy Notice
                </span>
                <p class="mt-1 text-[11px] leading-relaxed text-slate-700">
                    Partner Commission is earned <strong>ONLY after the loan has been completely disbursed and the complete disbursement has been verified</strong>. Commissions cannot be earned on leads, submissions, approvals, sanctions, partial disbursements, or unverified disbursements.
                </p>
            </div>

            <form action="{{ route('admin.commissions.calculate') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Select Application *</label>
                    <select name="application_id" x-model="selectedAppId" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="">-- Choose Application --</option>
                        @foreach($disbursedApplications as $da)
                            <option value="{{ $da->id }}">
                                {{ $da->application_no }} • {{ $da->customer?->user?->name }} ({{ $da->product?->name }} • {{ $da->lender?->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Live Eligibility Inspection Card -->
                <template x-if="currentApp">
                    <div class="p-3.5 rounded-2xl border space-y-2 text-xs"
                         :class="currentApp.is_eligible ? 'bg-emerald-50/60 border-emerald-200' : 'bg-rose-50/60 border-rose-200'">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-700">Disbursement Status:</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
                                  :class="currentApp.is_eligible ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'"
                                  x-text="currentApp.disb_status">
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Sanctioned Amount:</span>
                            <span class="font-bold text-slate-800" x-text="'₹' + Number(currentApp.sanctioned).toLocaleString('en-IN')"></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Total Verified Disbursed:</span>
                            <span class="font-bold" :class="currentApp.is_eligible ? 'text-emerald-700' : 'text-rose-700'" x-text="'₹' + Number(currentApp.verified_disbursed).toLocaleString('en-IN')"></span>
                        </div>
                        <div class="pt-2 border-t border-slate-200">
                            <template x-if="currentApp.is_eligible">
                                <div class="flex items-center gap-1.5 text-emerald-700 font-bold text-[11px]">
                                    <i data-lucide="check-circle" class="w-4 h-4"></i> Fully Disbursed & Verified — Eligible for Calculation
                                </div>
                            </template>
                            <template x-if="!currentApp.is_eligible">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-1.5 text-rose-700 font-bold text-[11px]">
                                        <i data-lucide="alert-octagon" class="w-4 h-4"></i> Calculation Blocked: Ineligible Application
                                    </div>
                                    <p class="text-[10px] text-rose-600 font-medium" x-text="currentApp.ineligibility_reason"></p>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="calcModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" 
                            :disabled="!currentApp || !currentApp.is_eligible"
                            :class="(!currentApp || !currentApp.is_eligible) ? 'opacity-50 cursor-not-allowed bg-slate-300 text-slate-500' : 'bg-[#06345B] hover:bg-[#064A78] text-white'"
                            class="px-5 py-2 rounded-xl font-bold transition">
                        Execute Calculation
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Commission Details Modal -->
    <div x-show="viewModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="viewModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="receipt" class="w-5 h-5 text-[#064A78]"></i> Commission Breakdown: COM-<span x-text="String(selectedCommission?.id).padStart(5, '0')"></span>
                </h3>
                <button @click="viewModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="space-y-4 text-xs">
                <div class="bg-[#F8FAFC] p-4 rounded-2xl border border-[#E8EDF3] space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 font-semibold">FINDEAL Partner:</span>
                        <span class="font-extrabold text-[#172B45]" x-text="selectedCommission?.partner?.user?.name || 'Partner'"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 font-semibold">Partner Code:</span>
                        <span class="font-mono font-bold text-[#06345B]" x-text="selectedCommission?.partner?.partner_code"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 font-semibold">Application Number:</span>
                        <span class="font-mono font-bold text-slate-700" x-text="selectedCommission?.application?.application_no"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 font-semibold">Lender / Bank:</span>
                        <span class="font-bold text-[#064A78]" x-text="selectedCommission?.application?.lender?.name || 'Default'"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 font-semibold">Verified Disbursed Amount:</span>
                        <span class="font-extrabold text-[#172B45]" x-text="'₹' + Number(selectedCommission?.loan_amount || 0).toLocaleString('en-IN')"></span>
                    </div>
                </div>

                <div class="bg-amber-50/50 p-4 rounded-2xl border border-amber-200 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600 font-semibold">Gross Commission Calculated:</span>
                        <span class="font-extrabold text-slate-800" x-text="'₹' + Number(selectedCommission?.gross_commission || 0).toLocaleString('en-IN')"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600 font-semibold">FINDEAL Margin Spread:</span>
                        <span class="font-bold text-[#06345B]" x-text="'₹' + Number(selectedCommission?.company_commission || 0).toLocaleString('en-IN')"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600 font-semibold">Gross Partner Brokerage:</span>
                        <span class="font-bold text-slate-800" x-text="'₹' + Number(selectedCommission?.partner_commission || 0).toLocaleString('en-IN')"></span>
                    </div>
                    <div class="flex items-center justify-between text-rose-600">
                        <span class="font-semibold">Statutory TDS Withholding (<span x-text="(selectedCommission?.tds_rate || 5.0) + '%'"></span>):</span>
                        <span class="font-bold" x-text="'-₹' + Number(selectedCommission?.tds_amount || (selectedCommission?.partner_commission * (selectedCommission?.tds_rate || 5.0)/100)).toLocaleString('en-IN')"></span>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-amber-200">
                        <span class="font-black text-[#172B45]">Net Payable to Partner:</span>
                        <span class="font-black text-xl text-[#F4511E]" x-text="'₹' + Number(selectedCommission?.net_payable || (selectedCommission?.partner_commission - (selectedCommission?.tds_amount || (selectedCommission?.partner_commission * 0.05)))).toLocaleString('en-IN')"></span>
                    </div>
                    <div class="flex items-center justify-between pt-1 text-slate-500">
                        <span>Paid to Date:</span>
                        <span class="font-bold text-emerald-700" x-text="'₹' + Number(selectedCommission?.paid_amount || 0).toLocaleString('en-IN')"></span>
                    </div>
                </div>

                <!-- Audit Maker / Checker Details -->
                <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 space-y-1.5 text-[11px] text-slate-600">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Maker (Calculated By):</span>
                        <span class="font-semibold" x-text="selectedCommission?.calculated_by_user?.name || 'System / Admin'"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Checker (Authorized By):</span>
                        <span class="font-semibold" x-text="selectedCommission?.approved_by_user?.name || (selectedCommission?.status === 'Approved' ? 'Admin' : 'Pending')"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Status:</span>
                        <span class="font-bold uppercase tracking-wider" x-text="selectedCommission?.status"></span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end pt-3 border-t border-[#E8EDF3]">
                <button type="button" @click="viewModal = false" class="px-5 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs">
                    Close Details
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
