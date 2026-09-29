@extends('layouts.portal')

@section('portal_title', 'Assigned Leads - Employee Portal')
@section('portal_badge', 'EMPLOYEE PORTAL')
@section('page_title', 'Assigned Lead Queue')

@section('sidebar_menu')
<a href="{{ route('employee.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Operations Dashboard
</a>
<a href="{{ route('employee.leads') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="users" class="w-4 h-4"></i> Assigned Leads Queue
</a>
<a href="{{ route('employee.applications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="file-text" class="w-4 h-4"></i> Loan Applications Queue
</a>
@endsection

@section('portal_content')
<div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
    <h3 class="text-lg font-extrabold text-slate-900 mb-6">Leads Assigned to You</h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                <tr>
                    <th class="p-4">Lead Ref</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Contact</th>
                    <th class="p-4">Category</th>
                    <th class="p-4">Amount</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($leads as $lead)
                    <tr>
                        <td class="p-4 font-bold text-slate-900">#{{ $lead->lead_code }}</td>
                        <td class="p-4 font-semibold text-slate-800">{{ $lead->full_name }}</td>
                        <td class="p-4 text-slate-600">{{ $lead->phone }}<span class="block text-xs text-slate-400">{{ $lead->email }}</span></td>
                        <td class="p-4"><span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">{{ $lead->category->name ?? 'Loan' }}</span></td>
                        <td class="p-4 font-black text-emerald-600">₹{{ number_format($lead->requested_amount) }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase">{{ $lead->status }}</span></td>
                        <td class="p-4 text-right">
                            <form action="{{ route('employee.leads.update', $lead->id) }}" method="POST" class="inline-flex gap-2">
                                @csrf
                                <select name="status" class="text-xs p-1.5 rounded-lg border border-slate-300 font-semibold">
                                    <option value="New" {{ $lead->status === 'New' ? 'selected' : '' }}>New</option>
                                    <option value="Contacted" {{ $lead->status === 'Contacted' ? 'selected' : '' }}>Contacted</option>
                                    <option value="Converted" {{ $lead->status === 'Converted' ? 'selected' : '' }}>Converted</option>
                                    <option value="Rejected" {{ $lead->status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-bold">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-8 text-center text-slate-400">No leads assigned.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
