@extends('layouts.portal')

@section('portal_title', 'Loan Disbursements - FINDEAL Admin')
@section('page_title', 'Disbursements Audit & Tracking')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Loan Disbursal Ledger</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Verified loan disbursements executed by partner banks and NBFCs.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Disbursal Ref</th>
                        <th class="p-4">Applicant</th>
                        <th class="p-4">Lender</th>
                        <th class="p-4">Disbursed Amount</th>
                        <th class="p-4">Disbursal Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($disbursements as $disb)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">{{ $disb->reference_number ?? 'DISB-'.$disb->id }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $disb->application->customer->user->name ?? 'Customer' }}</td>
                        <td class="p-4 font-bold text-[#F4511E]">{{ $disb->application->lender->name ?? 'Bank' }}</td>
                        <td class="p-4 font-black text-emerald-600">₹{{ number_format($disb->disbursed_amount, 2) }}</td>
                        <td class="p-4 text-slate-500 font-mono">{{ $disb->disbursed_at }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No disbursement records logged yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
