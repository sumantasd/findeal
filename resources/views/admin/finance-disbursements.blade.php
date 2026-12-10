@extends('layouts.portal')

@section('portal_title', 'Disbursements - FINDEAL Admin')
@section('page_title', 'Loan Disbursement & Transaction Desk')

@section('portal_content')
<div x-data="{ 
    recordModal: false,
    viewModal: false,
    reverseModal: false,
    selectedDisb: null,
    reverseReason: '',
    openView(d) {
        this.selectedDisb = d;
        this.viewModal = true;
    },
    openReverse(d) {
        this.selectedDisb = d;
        this.reverseReason = '';
        this.reverseModal = true;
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
                <span class="text-[#172B45]">Loan Disbursements</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Loan Disbursement Ledger</h1>
            <p class="text-xs text-slate-500 font-medium">Record institutional bank fund transfers, multi-tranche tracking, verification approvals, and audited reversals.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <button @click="recordModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D83B0D] text-white text-xs font-bold shadow-sm transition">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Record New Disbursement
            </button>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Disbursed</span>
                <span class="text-2xl font-black text-emerald-600 mt-0.5 block">₹{{ number_format(($metrics['total_disbursed'] ?? 0) / 100000, 2) }}L</span>
                <span class="text-[10px] text-emerald-600 font-bold mt-1 inline-flex items-center gap-1">
                    <i data-lucide="check-circle" class="w-3 h-3"></i> Capital Released
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <i data-lucide="banknote" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Disbursal Count</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">{{ $metrics['disbursed_count'] ?? count($disbursements) }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Executed Tranches</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center shrink-0">
                <i data-lucide="receipt" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Deductions</span>
                <span class="text-2xl font-black text-rose-600 mt-0.5 block">₹{{ number_format(($metrics['total_deductions'] ?? 0) / 1000, 1) }}K</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Fees & Pre-EMIs</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
                <i data-lucide="scissors" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Net Disbursed</span>
                <span class="text-2xl font-black text-[#06345B] mt-0.5 block">₹{{ number_format(($metrics['net_disbursed'] ?? 0) / 100000, 2) }}L</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Direct to Customer</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="arrow-down-right" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs">
        <form method="GET" action="{{ route('admin.finance.disbursements') }}" class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Disbursement #, Reference UTR, Application No..." 
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:outline-none focus:border-[#064A78] text-[#172B45] placeholder-slate-400">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition shrink-0 flex items-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply
                </button>

                @if(request()->filled('search'))
                    <a href="{{ route('admin.finance.disbursements') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Disbursements Table -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-[#172B45]">Loan Disbursals Directory</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Showing completed fund releases with tranche tracking, verification proof, and audit controls</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                {{ $disbursements->total() }} Records
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#F8FAFC] text-slate-500 font-bold border-b border-[#E8EDF3] text-[11px] uppercase tracking-wider">
                        <th class="py-3.5 px-4">Disbursement No</th>
                        <th class="py-3.5 px-4">Tranche</th>
                        <th class="py-3.5 px-4">Application Details</th>
                        <th class="py-3.5 px-4">Gross Disbursed</th>
                        <th class="py-3.5 px-4">Net to Borrower</th>
                        <th class="py-3.5 px-4">Bank Ref / UTR</th>
                        <th class="py-3.5 px-4">Verification</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3]">
                    @forelse($disbursements as $disb)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#06345B]">
                                {{ $disb->disbursement_no }}
                                <span class="text-[10px] text-slate-400 block font-normal">{{ $disb->disbursement_date }}</span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 font-bold text-slate-700 text-[11px]">
                                    Tranche #{{ $disb->tranche_no ?? 1 }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-[#172B45] block">{{ $disb->application?->application_no }}</span>
                                <span class="text-[10px] text-slate-500 font-medium">{{ $disb->application?->customer?->user?->name ?? 'Borrower' }} • {{ $disb->application?->lender?->name }}</span>
                            </td>

                            <td class="py-3.5 px-4 font-bold text-slate-700">
                                ₹{{ number_format($disb->disbursed_amount) }}
                            </td>

                            <td class="py-3.5 px-4 font-black text-emerald-600 text-sm">
                                ₹{{ number_format($disb->net_disbursed_amount ?? $disb->disbursed_amount) }}
                            </td>

                            <td class="py-3.5 px-4 font-mono font-bold text-[#064A78]">
                                {{ $disb->reference_no }}
                            </td>

                            <td class="py-3.5 px-4">
                                @if($disb->status === 'Reversed')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200">
                                        Reversed
                                    </span>
                                @elseif($disb->verified_at)
                                    <div>
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 inline-flex items-center gap-1">
                                            <i data-lucide="check" class="w-3 h-3"></i> Verified
                                        </span>
                                        <span class="text-[9px] text-slate-400 block mt-0.5">{{ \Carbon\Carbon::parse($disb->verified_at)->format('d M, H:i') }}</span>
                                    </div>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200 inline-flex items-center gap-1">
                                        <i data-lucide="clock" class="w-3 h-3"></i> Pending Verification
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button @click="openView({{ json_encode($disb->load('application.customer.user', 'application.lender', 'verifier', 'reverser')) }})" title="View Details" class="p-1.5 rounded-lg bg-slate-100 hover:bg-[#06345B] hover:text-white text-slate-600 transition">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </button>

                                    @if(!$disb->verified_at && $disb->status !== 'Reversed')
                                        <form action="{{ route('admin.finance.disbursements.verify', $disb->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" title="Verify Fund Release" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-700 font-bold text-[10px] transition flex items-center gap-1">
                                                <i data-lucide="check" class="w-3 h-3"></i> Verify
                                            </button>
                                        </form>
                                    @endif

                                    @if($disb->status !== 'Reversed')
                                        <button @click="openReverse({{ json_encode($disb) }})" title="Reverse / Adjust Disbursement" class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 transition">
                                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                <i data-lucide="banknote" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p class="font-bold text-sm text-slate-600">No disbursements recorded yet</p>
                                <p class="text-xs text-slate-400 mt-0.5">Record fund releases using the Record New Disbursement button above.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($disbursements->hasPages())
            <div class="p-4 border-t border-[#E8EDF3]">
                {{ $disbursements->links() }}
            </div>
        @endif
    </div>

    <!-- Record Disbursement Modal -->
    <div x-show="recordModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="recordModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-[#F4511E]"></i> Record Loan Disbursement Tranche
                </h3>
                <button @click="recordModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.finance.disbursements.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Sanctioned Application *</label>
                    <select name="application_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        @foreach($sanctionedApplications as $sapp)
                            <option value="{{ $sapp->id }}">
                                {{ $sapp->application_no }} • {{ $sapp->customer?->user?->name }} (Sanctioned: ₹{{ number_format($sapp->sanctioned_amount ?: $sapp->requested_amount) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Tranche Number *</label>
                        <input type="number" name="tranche_no" min="1" max="20" required value="1" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Disbursed Amount (₹) *</label>
                        <input type="number" name="disbursed_amount" required value="1000000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Deduction / Fees (₹)</label>
                        <input type="number" name="deduction_amount" value="0" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Disbursement Date *</label>
                        <input type="date" name="disbursement_date" required value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Bank UTR / Transaction Reference *</label>
                    <input type="text" name="reference_no" required value="UTR-HDFC-{{ rand(10000000, 99999999) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono focus:outline-none focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Disbursement Proof Document (Optional PDF / Image)</label>
                    <input type="file" name="proof_document" accept=".pdf,.png,.jpg,.jpeg" class="w-full text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Remarks</label>
                    <textarea name="remarks" rows="2" placeholder="Bank credit advice, payment tranche details..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <!-- Verification Toggle -->
                <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="verify_now" value="1" checked class="rounded text-[#06345B]">
                        <span class="font-bold text-slate-800 text-xs">Verify this disbursement tranche immediately</span>
                    </label>
                    <p class="text-[10px] text-slate-500 mt-1 pl-5">If unchecked, the tranche remains in 'Pending Verification' state and will not count toward commission eligibility until confirmed by an authorized admin.</p>
                </div>

                <div class="bg-blue-50/70 p-3 rounded-xl border border-blue-200 text-[11px] text-[#06345B]">
                    <p class="font-bold flex items-center gap-1.5">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#064A78]"></i> Business Policy Safeguard:
                    </p>
                    <p class="mt-0.5 text-slate-600">Partner Commission is earned <strong>ONLY after the loan has been completely disbursed and the complete disbursement has been verified</strong>. Partial or unverified disbursements will hold the application in 'Partially Disbursed' or 'Pending Verification' state.</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="recordModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Record Tranche
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reverse / Adjust Modal -->
    <div x-show="reverseModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-md w-full p-6 space-y-4" @click.away="reverseModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-rose-600 flex items-center gap-2">
                    <i data-lucide="rotate-ccw" class="w-5 h-5"></i> Reverse Disbursement Tranche
                </h3>
                <button @click="reverseModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/finance/disbursements') }}/' + selectedDisb?.id + '/reverse'" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="bg-rose-50 p-3.5 rounded-2xl border border-rose-200 text-rose-800 space-y-1">
                    <p class="font-bold flex items-center gap-1.5">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i> Critical Action Warning
                    </p>
                    <p class="text-[11px] leading-relaxed">
                        Reversing disbursement <strong class="font-mono" x-text="selectedDisb?.disbursement_no"></strong> of <strong x-text="'₹' + Number(selectedDisb?.disbursed_amount || 0).toLocaleString('en-IN')"></strong> will mark this record as Reversed and automatically recalculate the loan application's disbursement status.
                    </p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Mandatory Reversal / Adjustment Reason *</label>
                    <textarea name="reversal_reason" x-model="reverseReason" rows="3" required placeholder="Specify why this disbursement is being reversed (e.g., bank transfer bounce, duplicate tranche entry, customer cancellation)..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-rose-600"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="reverseModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold">
                        Confirm Reversal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Details Modal -->
    <div x-show="viewModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-md w-full p-6 space-y-4" @click.away="viewModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="file-text" class="w-5 h-5 text-[#064A78]"></i> Disbursement: <span x-text="selectedDisb?.disbursement_no"></span>
                </h3>
                <button @click="viewModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="space-y-3 text-xs">
                <div class="bg-[#F8FAFC] p-3.5 rounded-2xl border border-[#E8EDF3] space-y-2">
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-semibold">Tranche Number:</span>
                        <span class="font-extrabold text-[#172B45]" x-text="'Tranche #' + (selectedDisb?.tranche_no || 1)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-semibold">Borrower:</span>
                        <span class="font-extrabold text-[#172B45]" x-text="selectedDisb?.application?.customer?.user?.name || 'Customer'"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-semibold">Bank / Lender:</span>
                        <span class="font-bold text-[#06345B]" x-text="selectedDisb?.application?.lender?.name || 'Bank'"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-semibold">Bank UTR Reference:</span>
                        <span class="font-mono font-bold text-[#064A78]" x-text="selectedDisb?.reference_no"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-semibold">Disbursement Date:</span>
                        <span class="font-mono text-slate-700" x-text="selectedDisb?.disbursement_date"></span>
                    </div>
                </div>

                <div class="bg-emerald-50/50 p-3.5 rounded-2xl border border-emerald-200 space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-slate-600">Gross Disbursed Amount:</span>
                        <span class="font-bold text-slate-800" x-text="'₹' + Number(selectedDisb?.disbursed_amount || 0).toLocaleString('en-IN')"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Deductions / Pre-EMIs:</span>
                        <span class="font-bold text-rose-600" x-text="'-₹' + Number(selectedDisb?.deduction_amount || 0).toLocaleString('en-IN')"></span>
                    </div>
                    <div class="flex justify-between pt-1 border-t border-emerald-200 font-black">
                        <span class="text-[#172B45]">Net Transferred to Borrower:</span>
                        <span class="text-emerald-600 text-sm" x-text="'₹' + Number(selectedDisb?.net_disbursed_amount || selectedDisb?.disbursed_amount).toLocaleString('en-IN')"></span>
                    </div>
                </div>

                <!-- Verification / Reversal Audit details -->
                <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-1 text-[11px] text-slate-600">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Verification Status:</span>
                        <span class="font-bold" :class="selectedDisb?.verified_at ? 'text-emerald-700' : 'text-amber-700'" x-text="selectedDisb?.verified_at ? 'Verified' : 'Pending Verification'"></span>
                    </div>
                    <template x-if="selectedDisb?.verified_by_user">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Verified By:</span>
                            <span class="font-semibold" x-text="selectedDisb?.verified_by_user?.name"></span>
                        </div>
                    </template>
                    <template x-if="selectedDisb?.status === 'Reversed'">
                        <div class="pt-1.5 border-t border-slate-200 text-rose-700 space-y-1">
                            <div class="flex justify-between font-bold">
                                <span>Reversed By:</span>
                                <span x-text="selectedDisb?.reverser?.name || 'Admin'"></span>
                            </div>
                            <div>
                                <span class="font-bold">Reason:</span>
                                <span class="italic" x-text="selectedDisb?.reversal_reason"></span>
                            </div>
                        </div>
                    </template>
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
