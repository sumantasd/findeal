@extends('layouts.portal')

@section('portal_title', 'Website Leads - FINDEAL Admin')
@section('page_title', 'Direct Website Enquiries & Leads')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex justify-between items-center">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Direct Website Inquiries</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Leads generated automatically from homepage forms and product application forms.</p>
        </div>
        <a href="{{ route('admin.leads.assignment') }}" class="px-4 py-2.5 rounded-xl bg-[#F4511E] text-white font-extrabold text-xs">
            Assign Staff
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Lead Code</th>
                        <th class="p-4">Customer Name</th>
                        <th class="p-4">Contact Details</th>
                        <th class="p-4">Product Category</th>
                        <th class="p-4">Requested Amount</th>
                        <th class="p-4">Assigned Staff</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($leads as $lead)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">{{ $lead->lead_code }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $lead->full_name }}</td>
                        <td class="p-4">
                            <span class="block font-bold text-slate-700">{{ $lead->phone }}</span>
                            <span class="text-[11px] text-slate-500">{{ $lead->email }}</span>
                        </td>
                        <td class="p-4 font-semibold">{{ $lead->category->name ?? 'General' }}</td>
                        <td class="p-4 font-black text-[#F4511E]">₹{{ number_format($lead->requested_amount) }}</td>
                        <td class="p-4 text-slate-700">{{ $lead->employee->user->name ?? 'Unassigned' }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-blue-50 text-blue-700">
                                {{ $lead->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="p-6 text-center text-slate-400 font-semibold">No website leads recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leads->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $leads->links() }}</div>
        @endif
    </div>
</div>
@endsection
