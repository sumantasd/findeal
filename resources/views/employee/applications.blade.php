@extends('layouts.portal')

@section('portal_title', 'Applications Queue - Employee Portal')
@section('portal_badge', 'EMPLOYEE PORTAL')
@section('page_title', 'Application Processing Queue')

@section('sidebar_menu')
<a href="{{ route('employee.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Operations Dashboard
</a>
<a href="{{ route('employee.leads') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="users" class="w-4 h-4"></i> Assigned Leads Queue
</a>
<a href="{{ route('employee.applications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="file-text" class="w-4 h-4"></i> Loan Applications Queue
</a>
@endsection

@section('portal_content')
<div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
    <h3 class="text-lg font-extrabold text-slate-900 mb-6">Assigned Applications Queue</h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                <tr>
                    <th class="p-4">App No</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Product / Lender</th>
                    <th class="p-4">Requested</th>
                    <th class="p-4">Stage</th>
                    <th class="p-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($applications as $app)
                    <tr>
                        <td class="p-4 font-bold text-slate-900">#{{ $app->application_no }}</td>
                        <td class="p-4 font-semibold text-slate-800">{{ $app->customer->user->name ?? 'Customer' }}</td>
                        <td class="p-4 text-slate-700">{{ $app->product->name ?? 'Loan' }} &bull; {{ $app->lender->name ?? 'TBD' }}</td>
                        <td class="p-4 font-extrabold text-slate-900">₹{{ number_format($app->requested_amount) }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs uppercase">{{ $app->status }}</span></td>
                        <td class="p-4 text-right">
                            <a href="{{ route('employee.applications.show', $app->id) }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs transition">
                                Process Documents & Status
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-8 text-center text-slate-400">No applications assigned.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
