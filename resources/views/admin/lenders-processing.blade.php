@extends('layouts.portal')

@section('portal_title', 'Lender Processing Tracker - FINDEAL Admin')
@section('page_title', 'Bank & NBFC Application Processing Tracker')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Active Lender Processing Pipeline</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Track applications submitted to partner financial institutions.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">App Ref</th>
                        <th class="p-4">Applicant</th>
                        <th class="p-4">Assigned Lender</th>
                        <th class="p-4">Product</th>
                        <th class="p-4">Loan Amount</th>
                        <th class="p-4">Processing Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($processing as $app)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">{{ $app->application_number ?? 'APP-'.$app->id }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $app->customer->user->name ?? 'Applicant' }}</td>
                        <td class="p-4 font-bold text-[#F4511E]">{{ $app->lender->name ?? 'Bank Partner' }}</td>
                        <td class="p-4 text-slate-700">{{ $app->product->name ?? 'Loan' }}</td>
                        <td class="p-4 font-black">₹{{ number_format($app->amount) }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-blue-50 text-blue-700">{{ $app->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-slate-400 font-semibold">No applications actively in lender processing.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
