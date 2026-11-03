@extends('layouts.portal')

@section('portal_title', 'Customer Directory - FINDEAL Admin')
@section('page_title', 'Verified Customer Directory')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Verified Customer Profiles</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Customers registered on FINDEAL platform with active accounts.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Customer ID</th>
                        <th class="p-4">Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">PAN Number</th>
                        <th class="p-4">City / State</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($customers as $c)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">CUST-{{ $c->id }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $c->user?->name ?? 'Customer' }}</td>
                        <td class="p-4 text-slate-600">{{ $c->user?->email ?? 'N/A' }}</td>
                        <td class="p-4 font-mono font-bold">{{ $c->pan_number ?? 'N/A' }}</td>
                        <td class="p-4 text-slate-700">{{ $c->city ?? 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No registered customers.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
