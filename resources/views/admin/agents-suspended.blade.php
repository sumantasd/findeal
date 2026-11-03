@extends('layouts.portal')

@section('portal_title', 'Suspended Agents - FINDEAL Admin')
@section('page_title', 'Suspended & Blocked Agent Directory')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Suspended Agents</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Agents whose portal access or commission payouts are temporarily suspended.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">DSA Code</th>
                        <th class="p-4">Agent Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Reactivation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($suspendedAgents as $agent)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-slate-500">{{ $agent->dsa_code ?? 'DSA-'.$agent->id }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $agent->user?->name ?? 'Agent' }}</td>
                        <td class="p-4 text-slate-600">{{ $agent->user?->email ?? 'N/A' }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md bg-rose-50 text-rose-700 font-extrabold text-[10px]">Suspended</span></td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.agents.status', $agent->id) }}" method="POST" class="inline-block">
                                @csrf
                                <input type="hidden" name="status" value="Approved">
                                <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-bold hover:bg-emerald-100">Reactivate Agent</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No suspended agents.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
