@extends('layouts.portal')

@section('portal_title', 'Agent / DSA Registrations - FINDEAL Admin')
@section('page_title', 'Agent / DSA Registration Directory')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex justify-between items-center">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Direct Selling Agents (DSA) & Partners</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage registered referral partners, agent profiles, and onboardings.</p>
        </div>
        <a href="{{ route('admin.agents.verification') }}" class="px-4 py-2.5 rounded-xl bg-[#06345B] text-white font-extrabold text-xs">
            Review Pending Queue
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Agent Code</th>
                        <th class="p-4">Name / Entity</th>
                        <th class="p-4">Contact Details</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">KYC State</th>
                        <th class="p-4">Earnings</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($agents as $agent)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">{{ $agent->dsa_code ?? 'DSA-'.$agent->id }}</td>
                        <td class="p-4">
                            <span class="font-bold block text-[#172B45]">{{ $agent->user->name ?? 'Partner' }}</span>
                            <span class="text-[11px] text-slate-500">{{ $agent->company_name ?? 'Individual' }}</span>
                        </td>
                        <td class="p-4">
                            <span class="block text-slate-700 font-semibold">{{ $agent->user->email ?? '' }}</span>
                            <span class="text-[11px] text-slate-500">{{ $agent->user->phone ?? 'N/A' }}</span>
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase {{ $agent->status === 'Approved' ? 'bg-emerald-50 text-emerald-700' : ($agent->status === 'Pending' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                {{ $agent->status }}
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase {{ $agent->kyc_status === 'Approved' ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $agent->kyc_status ?? 'Pending' }}
                            </span>
                        </td>
                        <td class="p-4 font-black text-[#F4511E]">₹{{ number_format($agent->total_earnings ?? 0, 2) }}</td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.agents.status', $agent->id) }}" method="POST" class="inline-flex gap-1">
                                @csrf
                                <input type="hidden" name="status" value="{{ $agent->status === 'Approved' ? 'Suspended' : 'Approved' }}">
                                <button type="submit" class="px-3 py-1 rounded-lg text-[11px] font-bold {{ $agent->status === 'Approved' ? 'bg-rose-50 text-rose-700 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                    {{ $agent->status === 'Approved' ? 'Suspend' : 'Approve' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="p-6 text-center text-slate-400 font-semibold">No agent registrations found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($agents->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $agents->links() }}</div>
        @endif
    </div>
</div>
@endsection
