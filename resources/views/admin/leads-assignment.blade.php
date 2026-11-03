@extends('layouts.portal')

@section('portal_title', 'Lead Assignment Queue - FINDEAL Admin')
@section('page_title', 'Lead Staff Assignment Queue')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Unassigned Leads Queue</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Assign incoming unassigned leads to authorized loan officers and staff members.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Lead Details</th>
                        <th class="p-4">Requested Amount</th>
                        <th class="p-4">Date Inquired</th>
                        <th class="p-4 text-right">Assign Officer</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($unassignedLeads as $lead)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4">
                            <span class="font-bold text-[#172B45] block">{{ $lead->full_name }} ({{ $lead->phone }})</span>
                            <span class="text-[11px] text-slate-500">{{ $lead->email }}</span>
                        </td>
                        <td class="p-4 font-black text-[#F4511E]">₹{{ number_format($lead->requested_amount) }}</td>
                        <td class="p-4 text-slate-500 font-mono">{{ $lead->created_at->format('Y-m-d H:i') }}</td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.leads.assign', $lead->id) }}" method="POST" class="inline-flex gap-2">
                                @csrf
                                <select name="employee_id" required class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold bg-white">
                                    <option value="">Select Staff</option>
                                    @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->user?->name ?? ('Staff #' . $emp->id) }} ({{ $emp->department }})</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#06345B] text-white font-bold text-xs">Assign</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-6 text-center text-slate-400 font-semibold">No unassigned leads in queue.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
