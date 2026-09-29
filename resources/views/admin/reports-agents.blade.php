@extends('layouts.portal')

@section('portal_title', 'Agent Performance Reports - FINDEAL Admin')
@section('page_title', 'DSA & Agent Performance Analytics')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Agent Performance & Payout Summary</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Top-earning agents and referral volume analytics.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <span class="text-xs font-bold text-slate-500 uppercase">Total Onboarded Agents</span>
            <div class="text-3xl font-black text-[#06345B]">{{ $totalAgents }}</div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <span class="text-xs font-bold text-slate-500 uppercase">Active Approved Agents</span>
            <div class="text-3xl font-black text-emerald-600">{{ $approvedAgents }}</div>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden p-6 space-y-4">
        <h3 class="font-extrabold text-[#172B45] text-sm">Top 10 Earning Agents</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px]">
                    <tr>
                        <th class="p-3">Agent Name</th>
                        <th class="p-3">DSA Code</th>
                        <th class="p-3">Total Earnings Paid</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($topAgents as $agent)
                    <tr>
                        <td class="p-3 font-bold text-[#064A78]">{{ $agent->user->name ?? 'Agent' }}</td>
                        <td class="p-3 font-mono font-bold">{{ $agent->dsa_code ?? 'DSA-'.$agent->id }}</td>
                        <td class="p-3 font-mono font-black text-[#F4511E]">₹{{ number_format($agent->total_earnings, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="p-4 text-slate-400 font-semibold text-center">No agent payout records available.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
