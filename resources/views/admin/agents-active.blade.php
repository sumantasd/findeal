@extends('layouts.portal')

@section('portal_title', 'Active Agents - FINDEAL Admin')
@section('page_title', 'Active Agent Network Directory')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Active Approved Agents</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Agents currently authorized to submit loan leads and earn commissions.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">DSA Code</th>
                        <th class="p-4">Agent Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Total Earnings</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($activeAgents as $agent)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">{{ $agent->dsa_code ?? 'DSA-'.$agent->id }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $agent->user?->name ?? 'Agent' }}</td>
                        <td class="p-4 text-slate-600">{{ $agent->user?->email ?? 'N/A' }}</td>
                        <td class="p-4 font-black text-[#F4511E]">₹{{ number_format($agent->total_earnings ?? 0, 2) }}</td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.agents.status', $agent->id) }}" method="POST" class="inline-block">
                                @csrf
                                <input type="hidden" name="status" value="Suspended">
                                <button type="submit" class="px-3 py-1 rounded-lg bg-rose-50 text-rose-700 font-bold hover:bg-rose-100">Suspend Access</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No active agents in directory.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
