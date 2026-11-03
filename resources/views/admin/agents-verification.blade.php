@extends('layouts.portal')

@section('portal_title', 'Agent Verification Queue - FINDEAL Admin')
@section('page_title', 'Agent Onboarding Verification Queue')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Pending Agent Approvals</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Agents waiting for identity and document validation.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Applicant Name</th>
                        <th class="p-4">Contact</th>
                        <th class="p-4">Registered Date</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($pendingAgents as $agent)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-bold text-[#064A78]">{{ $agent->user?->name ?? 'Applicant' }}</td>
                        <td class="p-4">{{ $agent->user?->email ?? 'N/A' }} | {{ $agent->user?->phone ?? 'N/A' }}</td>
                        <td class="p-4 text-slate-500 font-mono">{{ $agent->created_at->format('Y-m-d') }}</td>
                        <td class="p-4">
                            <form action="{{ route('admin.agents.status', $agent->id) }}" method="POST" class="inline-block">
                                @csrf
                                <input type="hidden" name="status" value="Approved">
                                <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#F4511E] text-white font-extrabold text-xs">Approve Agent</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-6 text-center text-slate-400 font-semibold">No pending agent verification requests.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
