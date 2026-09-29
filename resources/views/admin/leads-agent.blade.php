@extends('layouts.portal')

@section('portal_title', 'Agent-Referred Leads - FINDEAL Admin')
@section('page_title', 'Agent-Referred Leads Directory')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Agent & DSA Submitted Leads</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Leads referred by active DSA agents and partner network members.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Lead Code</th>
                        <th class="p-4">Customer Name</th>
                        <th class="p-4">Referring Agent</th>
                        <th class="p-4">Requested Amount</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($leads as $lead)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">{{ $lead->lead_code }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $lead->full_name }}</td>
                        <td class="p-4 font-bold text-[#F4511E]">{{ $lead->partner->user->name ?? 'Agent Partner' }}</td>
                        <td class="p-4 font-black">₹{{ number_format($lead->requested_amount) }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-emerald-50 text-emerald-700">{{ $lead->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No agent-referred leads submitted yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
