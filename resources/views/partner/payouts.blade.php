@extends('layouts.portal')

@section('portal_title', 'Payout Requests & History - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="space-y-6" x-data="{ payoutModal: false, reqAmount: '' }">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Payout Requests & History</h1>
            <p class="text-slate-500 text-sm">Request withdrawal payouts from your approved commission balances.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('partner.payouts.export', request()->query()) }}" class="px-4 py-3 rounded-2xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs tracking-wider uppercase shadow-xs transition flex items-center gap-2">
                <i data-lucide="download" class="w-4 h-4 text-[#064A78]"></i> Export CSV
            </a>
            <button @click="payoutModal = true" class="px-5 py-3 rounded-2xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-extrabold text-xs tracking-wider uppercase shadow-md transition flex items-center gap-2">
                <i data-lucide="wallet" class="w-4 h-4"></i> Request Payout Withdrawal
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600"></i>
                <span>{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-600"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif

    <!-- Balance Summary Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px]">Total Approved Commission</span>
            <div class="text-2xl font-black text-slate-900 mt-1">₹{{ number_format($approvedCommission, 2) }}</div>
            <span class="text-slate-400 block text-[10px] mt-1">Gross approved commission pool</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-emerald-200 bg-emerald-50/30 shadow-xs">
            <span class="text-emerald-700 font-bold uppercase tracking-wider block text-[10px]">Available for Payout Request</span>
            <div class="text-2xl font-black text-emerald-600 mt-1">₹{{ number_format($availableForPayout, 2) }}</div>
            <span class="text-emerald-700/80 block text-[10px] mt-1">Net payable balance (TDS applicable on release)</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-sky-200 bg-sky-50/30 shadow-xs">
            <span class="text-sky-700 font-bold uppercase tracking-wider block text-[10px]">Total Paid Out</span>
            <div class="text-2xl font-black text-sky-600 mt-1">₹{{ number_format($paidPayout, 2) }}</div>
            <span class="text-sky-700/80 block text-[10px] mt-1">Successfully settled to bank</span>
        </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs space-y-3">
        <form action="{{ route('partner.payouts') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 text-xs">
            <div class="md:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Payout No or Ref..." 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78] focus:outline-none">
            </div>
            <div>
                <input type="date" name="start_date" value="{{ request('start_date') }}" placeholder="From Date" 
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-slate-700 focus:ring-2 focus:ring-[#064A78] focus:outline-none">
            </div>
            <div>
                <input type="date" name="end_date" value="{{ request('end_date') }}" placeholder="To Date" 
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-slate-700 focus:ring-2 focus:ring-[#064A78] focus:outline-none">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 bg-[#06345B] hover:bg-[#064A78] text-white rounded-xl font-bold transition">
                    Filter
                </button>
                <a href="{{ route('partner.payouts') }}" class="py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition">
                    Reset
                </a>
            </div>
        </form>

        <!-- Quick Status Filter Pills -->
        <div class="flex flex-wrap items-center gap-1.5 pt-2 border-t border-slate-100 text-xs">
            <span class="text-slate-400 font-bold text-[11px] mr-1">Status:</span>
            <a href="{{ route('partner.payouts', array_merge(request()->except('page'), ['status' => ''])) }}" class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition {{ !request('status') ? 'bg-[#06345B] text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">All</a>
            <a href="{{ route('partner.payouts', array_merge(request()->except('page'), ['status' => 'Pending'])) }}" class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition {{ request('status') === 'Pending' ? 'bg-amber-500 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Pending</a>
            <a href="{{ route('partner.payouts', array_merge(request()->except('page'), ['status' => 'Paid'])) }}" class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition {{ request('status') === 'Paid' ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Paid</a>
            <a href="{{ route('partner.payouts', array_merge(request()->except('page'), ['status' => 'Rejected'])) }}" class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition {{ request('status') === 'Rejected' ? 'bg-rose-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Rejected</a>
        </div>
    </div>

    <!-- Payout Requests Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-extrabold uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Payout No.</th>
                        <th class="px-6 py-4">Requested Date</th>
                        <th class="px-6 py-4">Gross Amount</th>
                        <th class="px-6 py-4">Net Amount</th>
                        <th class="px-6 py-4">Payment Mode</th>
                        <th class="px-6 py-4">Bank Ref No.</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($payouts as $p)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4">
                                <span class="font-extrabold text-slate-900 block text-sm">{{ $p->payout_no }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $p->remarks ?? 'Partner Payout' }}</span>
                                @if($p->status === 'Rejected' && ($p->rejection_reason ?? $p->remarks))
                                    <span class="text-[10px] text-rose-600 font-bold block mt-0.5">Reason: {{ $p->rejection_reason ?? $p->remarks }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ \Carbon\Carbon::parse($p->payout_date)->format('d M Y, h:i A') }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800">
                                ₹{{ number_format($p->amount, 2) }}
                            </td>
                            <td class="px-6 py-4 font-black text-emerald-600 text-sm">
                                ₹{{ number_format($p->net_amount ?? $p->amount, 2) }}
                            </td>
                            <td class="px-6 py-4 capitalize font-bold text-slate-700">
                                {{ $p->payment_mode ?? 'Bank Transfer' }}
                            </td>
                            <td class="px-6 py-4 text-slate-500 font-mono text-[11px]">
                                {{ $p->reference_no ?? 'Processing' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider inline-block
                                    @if($p->status === 'Paid') bg-emerald-100 text-emerald-800
                                    @elseif($p->status === 'Pending') bg-amber-100 text-amber-800
                                    @elseif($p->status === 'Rejected') bg-rose-100 text-rose-800
                                    @else bg-sky-100 text-sky-800 @endif">
                                    {{ $p->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                <i data-lucide="wallet" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
                                <p class="text-sm font-bold">No payout requests recorded.</p>
                                <p class="text-xs text-slate-400 mt-1">Request a payout when you have approved commission balance.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $payouts->appends(request()->query())->links() }}
        </div>
    </div>

    <!-- Request Payout Modal -->
    <div x-show="payoutModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4">
        <div @click.away="payoutModal = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-sm text-slate-900 flex items-center gap-2">
                    <i data-lucide="wallet" class="w-5 h-5 text-[#F4511E]"></i> Request Payout Withdrawal
                </h3>
                <button @click="payoutModal = false" class="text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <div class="p-3.5 bg-emerald-50 rounded-2xl border border-emerald-200 text-xs space-y-1">
                <span class="text-slate-500 block">Available Approved Balance:</span>
                <span class="text-emerald-700 font-black text-xl">₹{{ number_format($availableForPayout, 2) }}</span>
                <span class="text-[10px] text-slate-400 block">Minimum withdrawal: ₹100 &bull; Statutory 5% TDS deducted at disbursement</span>
            </div>

            <form action="{{ route('partner.payouts.request') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Requested Gross Amount (INR) *</label>
                    <input type="number" name="amount" x-model="reqAmount" max="{{ $availableForPayout }}" min="100" step="100" required placeholder="Enter amount to withdraw (min ₹100)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-900 text-sm focus:ring-2 focus:ring-[#064A78]">
                </div>

                <!-- Live Net Receivable Preview -->
                <div x-show="reqAmount >= 100" class="p-3 bg-sky-50/70 rounded-xl border border-sky-100 space-y-1 text-[11px]">
                    <div class="flex justify-between text-slate-600">
                        <span>Gross Request:</span>
                        <span class="font-bold">₹<span x-text="Number(reqAmount).toLocaleString('en-IN')"></span></span>
                    </div>
                    <div class="flex justify-between text-amber-700 font-medium">
                        <span>Statutory TDS (5%):</span>
                        <span>-₹<span x-text="(reqAmount * 0.05).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span></span>
                    </div>
                    <div class="flex justify-between text-emerald-800 font-extrabold border-t border-sky-200/60 pt-1">
                        <span>Estimated Bank Credit:</span>
                        <span>₹<span x-text="(reqAmount * 0.95).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span></span>
                    </div>
                </div>

                <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100 space-y-1">
                    <span class="font-bold text-slate-700 block text-[11px]">Payout Bank Account Info:</span>
                    <span class="text-slate-800 font-extrabold block">{{ $partner->bank_name ?? 'Bank' }} - A/C {{ $partner->account_number ?? 'N/A' }}</span>
                    <span class="text-slate-400 text-[10px] block">IFSC: {{ $partner->ifsc_code ?? 'N/A' }}</span>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Remarks / Note (Optional)</label>
                    <textarea name="remarks" rows="2" placeholder="Withdrawal notes for finance team..." class="w-full px-3 py-2 rounded-xl border border-slate-200"></textarea>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="payoutModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] text-white font-extrabold uppercase tracking-wider shadow-md">Submit Payout Request</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
