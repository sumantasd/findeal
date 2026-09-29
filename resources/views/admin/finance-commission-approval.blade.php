@extends('layouts.portal')

@section('portal_title', 'Commission Approval Queue - FINDEAL Admin')
@section('page_title', 'Commission Review & Approval Queue')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Pending Commission Approvals</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Verify and approve agent commission payouts for disbursed loan cases.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">App Ref</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Agent / Partner</th>
                        <th class="p-4">Gross Bank Commission</th>
                        <th class="p-4">Agent Payout Amount</th>
                        <th class="p-4 text-right">Approval Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($pendingCommissions as $comm)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">APP-{{ $comm->application_id }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $comm->application->customer->user->name ?? 'Customer' }}</td>
                        <td class="p-4 font-bold text-[#F4511E]">{{ $comm->partner->user->name ?? 'Agent Partner' }}</td>
                        <td class="p-4 font-black">₹{{ number_format($comm->gross_commission, 2) }}</td>
                        <td class="p-4 font-black text-emerald-600">₹{{ number_format($comm->partner_commission, 2) }}</td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.commissions.approve', $comm->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="px-4 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs">Approve & Credit Ledger</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-slate-400 font-semibold">No pending commissions awaiting approval.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
