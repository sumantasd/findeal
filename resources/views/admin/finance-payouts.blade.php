@extends('layouts.portal')

@section('portal_title', 'Agent Payouts - FINDEAL Admin')
@section('page_title', 'Agent Payout Ledger & Transaction Tracking')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Agent Payout Settlements</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Track bank transfer reference numbers, payout statuses, and settled balances.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Payout Ref</th>
                        <th class="p-4">Agent Name</th>
                        <th class="p-4">Amount</th>
                        <th class="p-4">Bank Transaction Ref</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Settlement Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($payouts as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">PAY-{{ $p->id }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $p->partner->user->name ?? 'Agent' }}</td>
                        <td class="p-4 font-black text-[#F4511E]">₹{{ number_format($p->amount, 2) }}</td>
                        <td class="p-4 font-mono text-slate-600">{{ $p->transaction_reference ?? 'Pending Transfer' }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase {{ $p->status === 'Paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $p->status }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            @if($p->status !== 'Paid')
                            <form action="{{ route('admin.finance.payouts.process', $p->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="px-3 py-1 rounded-lg bg-[#06345B] text-white font-bold text-[11px]">Process Settlement</button>
                            </form>
                            @else
                            <span class="text-xs font-bold text-emerald-600 flex items-center justify-end gap-1"><i data-lucide="check-circle-2" class="w-4 h-4"></i> Settled</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-slate-400 font-semibold">No payout requests in ledger.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
