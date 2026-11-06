@extends('layouts.portal')

@section('portal_title', 'Customer Directory - Staff Operations')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Assigned Customer Profiles')

@section('portal_content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Customer Directory</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Borrower accounts linked to your assigned loan cases with masked compliance protection.</p>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold border border-slate-200">
                Total Borrowers: <strong class="text-slate-900">{{ $customers->total() }}</strong>
            </span>
        </div>
    </div>

    <!-- Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-xs">
        <form method="GET" action="{{ route('employee.customers') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-3 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by customer name, email, phone, city..."
                       class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#F4511E]/20">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center justify-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Search
                </button>
                @if(request('search'))
                    <a href="{{ route('employee.customers') }}" class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition" title="Clear">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Customers Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Contact Information</th>
                        <th>Location & Employment</th>
                        <th>Identity (Masked)</th>
                        <th>Assigned Cases</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#06345B] to-[#064A78] text-white font-extrabold flex items-center justify-center text-xs">
                                        {{ strtoupper(substr($customer->user->name ?? 'C', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-slate-900">{{ $customer->user->name ?? 'Customer' }}</div>
                                        <div class="text-[11px] text-slate-400">ID: CUST-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                                    <i data-lucide="phone" class="w-3 h-3 text-slate-400"></i>
                                    {{ $customer->user->phone ?? '—' }}
                                </div>
                                <div class="text-[11px] text-slate-400 truncate max-w-[160px]">{{ $customer->user->email ?? '—' }}</div>
                            </td>
                            <td>
                                <div class="text-xs font-bold text-slate-700">{{ $customer->city ?? 'Location N/A' }}</div>
                                <div class="text-[11px] text-slate-500 font-medium">
                                    {{ $customer->employment_type ?? 'Salaried' }}
                                    @if($customer->monthly_income)
                                        &bull; ₹{{ number_format($customer->monthly_income) }}/mo
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="text-xs font-mono font-bold text-slate-700">
                                    PAN: {{ $customer->pan_number ? substr($customer->pan_number, 0, 2) . 'XXXX' . substr($customer->pan_number, -2) : '—' }}
                                </div>
                                <div class="text-[11px] font-mono text-slate-400">
                                    UID: {{ $customer->aadhaar_number ? 'XXXX-XXXX-' . substr($customer->aadhaar_number, -4) : '—' }}
                                </div>
                            </td>
                            <td>
                                <span class="px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-bold border border-sky-200">
                                    {{ $customer->applications->count() }} Loan Application(s)
                                </span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('employee.customers.show', $customer->id) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-[#F4511E] text-white text-xs font-bold transition shadow-xs">
                                    <span>Dossier</span>
                                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <i data-lucide="users" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                <p class="text-xs font-bold text-slate-600">No customer profiles found</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Borrowers with active loans assigned to your desk will be listed here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $customers->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

