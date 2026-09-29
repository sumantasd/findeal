@extends('layouts.portal')

@section('portal_title', 'Loan Sanctions - FINDEAL Admin')
@section('page_title', 'Loan Sanctions & Approval Letters')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Bank Loan Sanction Records</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Approved loan sanctions with sanctioned amounts and interest rates.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Sanction Ref</th>
                        <th class="p-4">Applicant</th>
                        <th class="p-4">Lender Bank</th>
                        <th class="p-4">Sanctioned Amount</th>
                        <th class="p-4">Approved Rate</th>
                        <th class="p-4">Sanction Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($sanctions as $sanc)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">{{ $sanc->sanction_letter_number ?? 'SNC-'.$sanc->id }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $sanc->application->customer->user->name ?? 'Customer' }}</td>
                        <td class="p-4 font-bold text-[#F4511E]">{{ $sanc->application->lender->name ?? 'Bank' }}</td>
                        <td class="p-4 font-black text-[#06345B]">₹{{ number_format($sanc->sanctioned_amount, 2) }}</td>
                        <td class="p-4 font-mono font-bold">{{ $sanc->interest_rate }}% p.a.</td>
                        <td class="p-4 text-slate-500 font-mono">{{ $sanc->sanctioned_at }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-slate-400 font-semibold">No sanction letters recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
