@extends('layouts.portal')

@section('portal_title', 'Commission Approvals - FINDEAL Admin')
@section('page_title', 'Partner Commission Maker-Checker Authorization Desk')

@section('portal_content')
<div x-data="{ 
    rejectModal: false,
    selectedComm: null,
    rejectRemarks: '',
    selectedIds: [],
    selectAll: false,
    toggleAll(commissions) {
        if (this.selectAll) {
            this.selectedIds = commissions.map(c => c.id);
        } else {
            this.selectedIds = [];
        }
    },
    openReject(c) {
        this.selectedComm = c;
        this.rejectRemarks = '';
        this.rejectModal = true;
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
                <span class="text-[#172B45]">Commission Approvals</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Commission Authorization Desk</h1>
            <p class="text-xs text-slate-500 font-medium">Dual-control maker-checker verification for partner brokerages prior to bank payout dispatch.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.commissions') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E8EDF3] text-slate-700 text-xs font-bold shadow-xs hover:bg-slate-50 transition">
                <i data-lucide="receipt" class="w-4 h-4 text-[#064A78]"></i> Commission Desk
            </a>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Pending Approvals</span>
                <span class="text-2xl font-black text-amber-600 mt-0.5 block">{{ $metrics['pending_count'] ?? 0 }}</span>
                <span class="text-[10px] text-amber-600 font-bold mt-1 block">Awaiting Verification</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Pending Value (₹)</span>
                <span class="text-xl font-black text-[#F4511E] mt-0.5 block">₹{{ number_format(($metrics['pending_amount'] ?? 0) / 1000, 1) }}K</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Unapproved Incentive</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#F4511E]/10 text-[#F4511E] flex items-center justify-center shrink-0">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Approved Count</span>
                <span class="text-2xl font-black text-emerald-600 mt-0.5 block">{{ $metrics['approved_count'] ?? 0 }}</span>
                <span class="text-[10px] text-emerald-600 font-bold mt-1 block">Maker Authorized</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Approved Value</span>
                <span class="text-xl font-black text-emerald-600 mt-0.5 block">₹{{ number_format(($metrics['approved_amount'] ?? 0) / 100000, 2) }}L</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Ready in Payouts</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="banknote" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between col-span-2 md:col-span-1">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Rejected Count</span>
                <span class="text-2xl font-black text-rose-600 mt-0.5 block">{{ $metrics['rejected_count'] ?? 0 }}</span>
                <span class="text-[10px] text-rose-600 font-bold mt-1 block">Declined Brokerage</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
                <i data-lucide="x-circle" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Bulk Action & Table Container -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <form action="{{ route('admin.finance.commission-approval.bulk') }}" method="POST">
            @csrf
            
            <div class="p-5 border-b border-[#E8EDF3] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-[#F8FAFC]">
                <div>
                    <h3 class="text-sm font-black text-[#172B45]">Pending Commission Authorizations</h3>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Authorizing a commission automatically credits partner ledger and schedules a bank payout instruction entry</p>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" 
                            :disabled="selectedIds.length === 0" 
                            :class="selectedIds.length === 0 ? 'opacity-50 cursor-not-allowed bg-slate-300 text-slate-500' : 'bg-emerald-600 hover:bg-emerald-700 text-white'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                        <i data-lucide="check-check" class="w-4 h-4"></i> Bulk Approve (<span x-text="selectedIds.length"></span>)
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-white text-slate-500 font-bold border-b border-[#E8EDF3] text-[11px] uppercase tracking-wider">
                            <th class="py-3.5 px-4 w-10 text-center">
                                <input type="checkbox" x-model="selectAll" @change="toggleAll({{ json_encode($pendingCommissions->items()) }})" class="rounded text-[#06345B]">
                            </th>
                            <th class="py-3.5 px-4">Commission ID</th>
                            <th class="py-3.5 px-4">FINDEAL Partner</th>
                            <th class="py-3.5 px-4">Application Details</th>
                            <th class="py-3.5 px-4">Disbursed Loan</th>
                            <th class="py-3.5 px-4">Gross Comm.</th>
                            <th class="py-3.5 px-4">Partner Earning (Net)</th>
                            <th class="py-3.5 px-4">Generated Date</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8EDF3]">
                        @forelse($pendingCommissions as $comm)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 text-center">
                                    <input type="checkbox" name="commission_ids[]" value="{{ $comm->id }}" x-model="selectedIds" class="rounded text-[#06345B]">
                                </td>

                                <td class="py-3.5 px-4 font-mono font-bold text-[#06345B]">
                                    COM-{{ str_pad($comm->id, 5, '0', STR_PAD_LEFT) }}
                                </td>

                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-[#172B45] block">{{ $comm->partner?->user?->name ?? 'FINDEAL Partner' }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $comm->partner?->partner_code }}</span>
                                </td>

                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-[#06345B] block">{{ $comm->application?->application_no ?? 'Direct Loan' }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $comm->application?->product?->name }} • {{ $comm->application?->lender?->name }}</span>
                                </td>

                                <td class="py-3.5 px-4 font-bold text-slate-700">
                                    ₹{{ number_format($comm->loan_amount) }}
                                </td>

                                <td class="py-3.5 px-4 font-semibold text-slate-600">
                                    ₹{{ number_format($comm->gross_commission, 2) }}
                                </td>

                                <td class="py-3.5 px-4 font-black text-[#F4511E] text-sm">
                                    ₹{{ number_format($comm->partner_commission, 2) }}
                                </td>

                                <td class="py-3.5 px-4 font-mono text-[10px] text-slate-500">
                                    {{ $comm->created_at->format('d M Y') }}
                                </td>

                                <td class="py-3.5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <form action="{{ route('admin.commissions.approve', $comm->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" title="Authorize Commission" class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-700 font-bold text-[10px] transition flex items-center gap-1">
                                                <i data-lucide="check" class="w-3 h-3"></i> Approve
                                            </button>
                                        </form>

                                        <button type="button" @click="openReject({{ json_encode($comm) }})" title="Reject with Reason" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 font-bold text-[10px] transition">
                                            Reject
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-12 text-center text-slate-400">
                                    <i data-lucide="check-circle-2" class="w-8 h-8 mx-auto mb-2 text-emerald-500"></i>
                                    <p class="font-bold text-sm text-slate-700">No pending commission approvals</p>
                                    <p class="text-xs text-slate-400 mt-0.5">All earned brokerages have been reviewed and authorized.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pendingCommissions->hasPages())
                <div class="p-4 border-t border-[#E8EDF3]">
                    {{ $pendingCommissions->links() }}
                </div>
            @endif
        </form>
    </div>

    <!-- Reject Modal -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-md w-full p-6 space-y-4" @click.away="rejectModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="x-circle" class="w-5 h-5 text-rose-600"></i> Reject Commission: COM-<span x-text="String(selectedComm?.id).padStart(5, '0')"></span>
                </h3>
                <button @click="rejectModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/finance/commission-approval') }}/' + selectedComm?.id + '/reject'" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Reason for Rejection *</label>
                    <textarea name="remarks" x-model="rejectRemarks" rows="3" required placeholder="Specify why this commission cannot be approved (e.g. clawback clause, early closure)..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold">
                        Reject Commission
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
