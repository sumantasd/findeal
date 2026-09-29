@extends('layouts.portal')

@section('portal_title', 'Loan Application Queries - FINDEAL Admin')
@section('page_title', 'Applicant Queries & Clarifications')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Loan Applicant Inquiries</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Applicant inquiries regarding loan approval, documentation, and interest rates.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Ticket ID</th>
                        <th class="p-4">User</th>
                        <th class="p-4">Subject</th>
                        <th class="p-4">Priority</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($queries as $q)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">{{ $q->ticket_code }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $q->user->name ?? 'User' }}</td>
                        <td class="p-4 font-semibold text-slate-700">{{ $q->subject }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-amber-50 text-amber-700">{{ $q->priority }}</span></td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-blue-50 text-blue-700">{{ $q->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No open loan queries recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
