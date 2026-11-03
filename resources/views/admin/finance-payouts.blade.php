@extends('layouts.portal')

@section('portal_title', 'Agent Payouts - FINDEAL Admin')
@section('page_title', 'Agent Payout Ledger & Transaction Tracking')

@section('portal_content')
<div x-data="{ 
    rejectModal: false, 
    currentPayoutId: null, 
    openReject(id) { 
        this.currentPayoutId = id; 
        this.rejectModal = true; 
    } 
}" class="space-y-6">

    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Agent Payout Settlements</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Track bank transfer reference numbers, payout statuses, commission settlements, and ledger entries.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.reports.exports.financials') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                <i data-lucide="download" class="w-4 h-4 text-[#064A78]"></i> Export CSV
            </a>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.finance.payouts') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Payout ID, UTR, partner name..." 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Settlement Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.finance.payouts') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Payout Ref</th>
                        <th class="p-4">Agent Name</th>
                        <th class="p-4">Gross / Net Amount</th>
                        <th class="p-4">Bank Transaction Ref</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Settlement Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($payouts as $p)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-mono font-bold text-[#064A78]">
                            {{ $p->payout_no ?? ('PAY-' . $p->id) }}
                        </td>
                        <td class="p-4">
                            <p class="font-bold text-[#172B45]">{{ $p->partner->user->name ?? 'Agent' }}</p>
                            <p class="text-[10px] text-slate-400 font-mono">{{ $p->partner->partner_code ?? 'AG-DSA' }}</p>
                        </td>
                        <td class="p-4 font-black text-[#F4511E] text-sm">
                            ₹{{ number_format($p->net_amount ?? $p->amount, 2) }}
                        </td>
                        <td class="p-4 font-mono text-slate-600">
                            {{ $p->reference_no ?? $p->transaction_reference ?? 'Pending Transfer' }}
                        </td>
                        <td class="p-4">
                            @if($p->status === 'Paid')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Paid / Settled
                                </span>
                            @elseif($p->status === 'Rejected')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-rose-50 text-rose-700 border border-rose-200" title="{{ $p->remarks }}">
                                    Rejected
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ $p->status }}
                                </span>
                            @endif
                        </td>
                        <td class="p-4 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                @if(!in_array($p->status, ['Paid', 'Rejected']))
                                    <form action="{{ route('admin.finance.payouts.process', $p->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-[11px] shadow-xs transition">
                                            Process
                                        </button>
                                    </form>

                                    <button type="button" @click="openReject({{ $p->id }})" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-[11px] transition">
                                        Reject
                                    </button>
                                @elseif($p->status === 'Paid')
                                    <span class="text-xs font-bold text-emerald-600 inline-flex items-center gap-1">
                                        <i data-lucide="check-circle-2" class="w-4 h-4"></i> Settled
                                    </span>
                                @else
                                    <span class="text-xs font-bold text-rose-600 inline-flex items-center gap-1">
                                        <i data-lucide="x-circle" class="w-4 h-4"></i> Declined
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400 font-semibold">No payout requests in ledger.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payouts->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $payouts->links() }}
        </div>
        @endif
    </div>

    <!-- REJECT PAYOUT MODAL -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="rejectModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="alert-octagon" class="w-5 h-5 text-rose-600"></i> Reject Payout Request
                </h3>
                <button @click="rejectModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/finance/payouts') }}/' + currentPayoutId + '/reject'" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Reason for Rejection *</label>
                    <textarea name="remarks" required rows="3" placeholder="e.g. Bank IFSC code mismatch or TDS documentation pending" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-rose-600"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold shadow-xs">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
