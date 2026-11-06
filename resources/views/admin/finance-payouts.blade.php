@extends('layouts.portal')

@section('portal_title', 'Disbursement Payouts - FINDEAL Admin')
@section('page_title', 'Partner Disbursement Payout Ledger')

@section('portal_content')
<div x-data="{ 
    processModal: false,
    rejectModal: false,
    receiptModal: false,
    selectedPayout: null,
    processTxnRef: '',
    processMode: 'NEFT',
    rejectReason: '',
    openProcess(p) {
        this.selectedPayout = p;
        this.processTxnRef = 'TXN-' + new Date().toISOString().slice(0,10).replace(/-/g,'') + '-' + Math.floor(100000 + Math.random() * 900000);
        this.processMode = p.payment_mode || 'NEFT';
        this.processModal = true;
    },
    openReject(p) {
        this.selectedPayout = p;
        this.rejectReason = '';
        this.rejectModal = true;
    },
    openReceipt(p) {
        this.selectedPayout = p;
        this.receiptModal = true;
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
                <span class="text-[#172B45]">Disbursement Payouts</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Partner Banking Payouts Desk</h1>
            <p class="text-xs text-slate-500 font-medium">Statutory TDS compliant payout ledger, automated NEFT/RTGS batch processing, and reconciliation records.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.commissions') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E8EDF3] text-slate-700 text-xs font-bold shadow-xs hover:bg-slate-50 transition">
                <i data-lucide="receipt" class="w-4 h-4 text-[#064A78]"></i> Commission Desk
            </a>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Scheduled</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">₹{{ number_format(($metrics['total_payouts'] ?? 0) / 100000, 2) }}L</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Cumulative Payouts</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center shrink-0">
                <i data-lucide="wallet" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Pending Approval</span>
                <span class="text-2xl font-black text-amber-600 mt-0.5 block">₹{{ number_format(($metrics['pending_payouts'] ?? 0) / 100000, 2) }}L</span>
                <span class="text-[10px] text-amber-600 font-bold mt-1 block">Awaiting Authorization</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Approved / Ready</span>
                <span class="text-2xl font-black text-[#064A78] mt-0.5 block">₹{{ number_format(($metrics['approved_payouts'] ?? 0) / 100000, 2) }}L</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Ready for Bank Transfer</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="send" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Completed Paid</span>
                <span class="text-2xl font-black text-emerald-600 mt-0.5 block">₹{{ number_format(($metrics['paid_payouts'] ?? 0) / 100000, 2) }}L</span>
                <span class="text-[10px] text-emerald-600 font-bold mt-1 inline-flex items-center gap-1">
                    <i data-lucide="check-circle" class="w-3 h-3"></i> Settled Successfully
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle-2" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs">
        <form method="GET" action="{{ route('admin.finance.payouts') }}" class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Payout #, Transaction Reference, Partner Name..." 
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:outline-none focus:border-[#064A78] text-[#172B45] placeholder-slate-400">
            </div>

            <div class="flex items-center gap-2 overflow-x-auto">
                <select name="status" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                    <option value="">All Payout Statuses</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Processing" {{ request('status') == 'Processing' ? 'selected' : '' }}>Processing</option>
                    <option value="Paid" {{ request('status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                    <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>

                <button type="submit" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition shrink-0 flex items-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply
                </button>

                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.finance.payouts') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Payouts Table -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-[#172B45]">Partner Banking Disbursements</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Showing scheduled electronic bank transfers with statutory TDS withholding</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                {{ $payouts->total() }} Payouts
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#F8FAFC] text-slate-500 font-bold border-b border-[#E8EDF3] text-[11px] uppercase tracking-wider">
                        <th class="py-3.5 px-4">Payout ID / No</th>
                        <th class="py-3.5 px-4">Partner Beneficiary</th>
                        <th class="py-3.5 px-4">Gross Brokerage</th>
                        <th class="py-3.5 px-4">TDS (5%)</th>
                        <th class="py-3.5 px-4">Net Payout (₹)</th>
                        <th class="py-3.5 px-4">Bank & Mode</th>
                        <th class="py-3.5 px-4">Txn Reference</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3]">
                    @forelse($payouts as $payout)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#06345B]">
                                {{ $payout->payout_no }}
                                <span class="text-[10px] text-slate-400 block font-normal">{{ $payout->created_at->format('d M Y') }}</span>
                                @if($payout->commission_id)
                                    <span class="text-[9px] text-[#064A78] font-bold block">Linked: COM-{{ str_pad($payout->commission_id, 5, '0', STR_PAD_LEFT) }}</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-[#172B45] block">{{ $payout->partner?->user?->name ?? 'Partner' }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $payout->partner?->partner_code }}</span>
                            </td>

                            <td class="py-3.5 px-4 font-semibold text-slate-600">
                                ₹{{ number_format($payout->amount, 2) }}
                            </td>

                            <td class="py-3.5 px-4 font-semibold text-rose-600">
                                -₹{{ number_format($payout->tds_amount ?? ($payout->amount * 0.05), 2) }}
                            </td>

                            <td class="py-3.5 px-4 font-black text-emerald-600 text-sm">
                                ₹{{ number_format($payout->net_amount ?? ($payout->amount * 0.95), 2) }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-700 block">{{ $payout->payment_mode ?? 'NEFT' }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">A/C: •••• •••• 4092</span>
                            </td>

                            <td class="py-3.5 px-4 font-mono text-[11px] text-[#064A78]">
                                {{ $payout->reference_no ?? 'Pending Process' }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                    {{ $payout->status === 'Paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 
                                       ($payout->status === 'Approved' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 
                                       ($payout->status === 'Rejected' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200')) }}">
                                    {{ $payout->status }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($payout->status === 'Pending')
                                        <form action="{{ route('admin.finance.payouts.approve', $payout->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" title="Authorize Payout" class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-700 font-bold text-[10px] transition">
                                                Approve
                                            </button>
                                        </form>

                                        <button @click="openReject({{ json_encode($payout) }})" title="Reject Payout" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 font-bold text-[10px] transition">
                                            Reject
                                        </button>
                                    @elseif($payout->status === 'Approved')
                                        <button @click="openProcess({{ json_encode($payout) }})" title="Execute Payout" class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-700 font-bold text-[10px] transition flex items-center gap-1">
                                            <i data-lucide="send" class="w-3 h-3"></i> Pay Now
                                        </button>
                                    @else
                                        <button @click="openReceipt({{ json_encode($payout) }})" title="View Bank Voucher Receipt" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition">
                                            <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-400">
                                <i data-lucide="wallet" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p class="font-bold text-sm text-slate-600">No partner payouts found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payouts->hasPages())
            <div class="p-4 border-t border-[#E8EDF3]">
                {{ $payouts->links() }}
            </div>
        @endif
    </div>

    <!-- Process Payout Modal -->
    <div x-show="processModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-md w-full p-6 space-y-4" @click.away="processModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="send" class="w-5 h-5 text-emerald-600"></i> Process Banking Payout
                </h3>
                <button @click="processModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/finance/payouts') }}/' + selectedPayout?.id + '/process'" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="bg-[#F8FAFC] p-3.5 rounded-2xl border border-[#E8EDF3] space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 font-semibold">Beneficiary:</span>
                        <span class="font-bold text-[#172B45]" x-text="selectedPayout?.partner?.user?.name"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 font-semibold">Scheduled Net Amount:</span>
                        <span class="font-black text-base text-emerald-600" x-text="'₹' + Number(selectedPayout?.net_amount || selectedPayout?.amount * 0.95).toLocaleString('en-IN')"></span>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Disbursed Amount to Settle (₹) *</label>
                    <input type="number" step="0.01" name="amount_paid" :value="selectedPayout?.net_amount || (selectedPayout?.amount * 0.95)" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono font-bold focus:outline-none focus:border-[#064A78]">
                    <span class="text-[10px] text-slate-400 mt-1 block">Full settlement defaults to total net payable. Partial payment will leave remaining balance on commission ledger.</span>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Banking Payment Mode *</label>
                    <select name="payment_mode" x-model="processMode" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="NEFT">NEFT (National Electronic Funds Transfer)</option>
                        <option value="RTGS">RTGS (Real Time Gross Settlement)</option>
                        <option value="IMPS">IMPS (Immediate Payment Service)</option>
                        <option value="UPI">UPI Direct Transfer</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Bank Transaction Reference / UTR Number *</label>
                    <input type="text" name="reference_no" x-model="processTxnRef" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono font-bold focus:outline-none focus:border-[#064A78]">
                    <span class="text-[10px] text-slate-400 mt-1 block">Enter official bank transaction identifier for audit reconciliation.</span>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="processModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">
                        Confirm Transfer (Mark Paid)
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reject Payout Modal -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-md w-full p-6 space-y-4" @click.away="rejectModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="x-circle" class="w-5 h-5 text-rose-600"></i> Reject Payout Request
                </h3>
                <button @click="rejectModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/finance/payouts') }}/' + selectedPayout?.id + '/reject'" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="bg-amber-50 p-3 rounded-xl border border-amber-200 text-amber-800 text-[11px] mb-2">
                    <p class="font-bold flex items-center gap-1">
                        <i data-lucide="shield-alert" class="w-3.5 h-3.5 text-amber-600"></i> Balance Preservation Guarantee:
                    </p>
                    <p class="mt-0.5">Rejecting a payout marks the payout request as Rejected and does NOT corrupt partner's earned balance.</p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Reason for Rejection *</label>
                    <textarea name="remarks" x-model="rejectReason" rows="3" required placeholder="Specify why this payout is rejected (e.g. invalid bank IFSC, tax document discrepancy)..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold">
                        Reject Payout
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Payout Receipt Modal -->
    <div x-show="receiptModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-lg w-full p-6 space-y-4" @click.away="receiptModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="file-check" class="w-5 h-5 text-emerald-600"></i> Official Payout Receipt
                </h3>
                <button @click="receiptModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-4 rounded-2xl border border-slate-200 bg-[#F8FAFC] space-y-3 text-xs">
                <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                    <div>
                        <span class="font-black text-[#172B45] text-sm block">FINDEAL Financial Services</span>
                        <span class="text-[10px] text-slate-400 font-mono">PAN: AAACF1234D • TAN: CALF09876E</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-black text-[9px] uppercase border border-emerald-200">
                        Paid & Settled
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="text-slate-400 font-semibold block text-[10px]">Beneficiary Name:</span>
                        <span class="font-extrabold text-[#172B45]" x-text="selectedPayout?.partner?.user?.name"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[10px]">Payout Voucher:</span>
                        <span class="font-mono font-bold text-[#06345B]" x-text="selectedPayout?.payout_no"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[10px]">Payment Mode:</span>
                        <span class="font-semibold text-slate-700" x-text="selectedPayout?.payment_mode"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[10px]">Bank UTR Reference:</span>
                        <span class="font-mono font-bold text-emerald-600" x-text="selectedPayout?.reference_no"></span>
                    </div>
                </div>

                <div class="p-3 bg-white rounded-xl border border-slate-200 space-y-1.5 font-mono">
                    <div class="flex justify-between text-slate-500">
                        <span>Gross Brokerage Earned:</span>
                        <span x-text="'₹' + Number(selectedPayout?.amount || 0).toLocaleString('en-IN', {minimumFractionDigits: 2})"></span>
                    </div>
                    <div class="flex justify-between text-rose-600">
                        <span>Statutory TDS Withholding (5%):</span>
                        <span x-text="'-₹' + Number(selectedPayout?.tds_amount || (selectedPayout?.amount * 0.05)).toLocaleString('en-IN', {minimumFractionDigits: 2})"></span>
                    </div>
                    <div class="flex justify-between font-bold text-[#172B45] pt-1 border-t border-slate-100 text-sm">
                        <span>Net Bank Transfer Credit:</span>
                        <span class="text-emerald-700" x-text="'₹' + Number(selectedPayout?.net_amount || (selectedPayout?.amount * 0.95)).toLocaleString('en-IN', {minimumFractionDigits: 2})"></span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end pt-3 border-t border-[#E8EDF3]">
                <button type="button" @click="receiptModal = false" class="px-5 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs">
                    Close Receipt
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
