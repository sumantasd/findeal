@extends('layouts.portal')

@section('portal_title', 'Payout Requests & History - FINDEAL')
@section('portal_badge', 'DSA PARTNER PORTAL')

@section('portal_content')
<div class="space-y-6" x-data="{ payoutModal: false }">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Payout Requests & History</h1>
            <p class="text-slate-500 text-sm">Request withdrawal payouts from your approved commission balances.</p>
        </div>
        <button @click="payoutModal = true" class="px-5 py-3 rounded-2xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-extrabold text-xs tracking-wider uppercase shadow-md transition flex items-center gap-2">
            <i data-lucide="wallet" class="w-4 h-4"></i> Request Payout Withdrawal
        </button>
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
            <div class="text-2xl font-black text-slate-900 mt-1">₹{{ number_format($approvedCommission) }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-emerald-200 bg-emerald-50/30 shadow-xs">
            <span class="text-emerald-700 font-bold uppercase tracking-wider block text-[10px]">Available for Payout Request</span>
            <div class="text-2xl font-black text-emerald-600 mt-1">₹{{ number_format($availableForPayout) }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-sky-200 bg-sky-50/30 shadow-xs">
            <span class="text-sky-700 font-bold uppercase tracking-wider block text-[10px]">Total Paid Out</span>
            <div class="text-2xl font-black text-sky-600 mt-1">₹{{ number_format($paidPayout) }}</div>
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
                                <span class="text-[10px] text-slate-400 font-mono">{{ $p->remarks ?? 'DSA Payout' }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ \Carbon\Carbon::parse($p->payout_date)->format('d M Y, h:i A') }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800">
                                ₹{{ number_format($p->amount) }}
                            </td>
                            <td class="px-6 py-4 font-black text-emerald-600 text-sm">
                                ₹{{ number_format($p->net_amount ?? $p->amount) }}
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

            <div class="p-3 bg-emerald-50 rounded-2xl border border-emerald-200 text-xs">
                <span class="text-slate-500 block">Available Approved Balance:</span>
                <span class="text-emerald-700 font-black text-lg">₹{{ number_format($availableForPayout, 2) }}</span>
            </div>

            <form action="{{ route('partner.payouts.request') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Requested Amount (INR) *</label>
                    <input type="number" name="amount" max="{{ $availableForPayout }}" min="100" step="100" required placeholder="Enter amount to withdraw" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-900 text-sm focus:ring-2 focus:ring-[#064A78]">
                </div>

                <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100 space-y-1">
                    <span class="font-bold text-slate-700 block text-[11px]">Payout Bank Account Info:</span>
                    <span class="text-slate-800 font-extrabold block">{{ $partner->bank_name ?? 'Bank' }} - A/C {{ $partner->account_number ?? 'N/A' }}</span>
                    <span class="text-slate-400 text-[10px] block">IFSC: {{ $partner->ifsc_code ?? 'N/A' }}</span>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Remarks / Note</label>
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
