@extends('layouts.portal')

@section('portal_title', 'My Commission Ledger - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">My Commission Ledger</h1>
            <p class="text-slate-500 text-sm">Transparent earnings statement linked to verified disbursed loan applications.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('partner.commissions.export', request()->query()) }}" class="px-4 py-3 rounded-2xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs tracking-wider uppercase shadow-xs transition flex items-center gap-2">
                <i data-lucide="download" class="w-4 h-4 text-[#064A78]"></i> Export CSV
            </a>
            <a href="{{ route('partner.payouts') }}" class="px-5 py-3 rounded-2xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-xs tracking-wider uppercase shadow-md transition flex items-center gap-2">
                <i data-lucide="wallet" class="w-4 h-4 text-[#F4511E]"></i> Request Payout →
            </a>
        </div>
    </div>

    <!-- Summary Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px]">Total Gross Commission</span>
            <div class="text-2xl font-black text-slate-900 mt-1">₹{{ number_format($totalCommission, 2) }}</div>
            <span class="text-slate-400 block text-[10px] mt-1">Earned on disbursed loans</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-amber-200 bg-amber-50/20 shadow-xs">
            <span class="text-amber-700 font-bold uppercase tracking-wider block text-[10px]">Statutory TDS Deducted (5%)</span>
            <div class="text-2xl font-black text-amber-600 mt-1">₹{{ number_format($totalTds ?? ($totalCommission * 0.05), 2) }}</div>
            <span class="text-amber-800/70 block text-[10px] mt-1">Section 194H statutory tax</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-emerald-200 bg-emerald-50/20 shadow-xs">
            <span class="text-emerald-700 font-bold uppercase tracking-wider block text-[10px]">Net Payable Available</span>
            <div class="text-2xl font-black text-emerald-600 mt-1">₹{{ number_format($netPayableAvailable ?? ($approvedCommission * 0.95), 2) }}</div>
            <span class="text-emerald-700/80 block text-[10px] mt-1">Approved & eligible for withdrawal</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-sky-200 bg-sky-50/20 shadow-xs">
            <span class="text-sky-700 font-bold uppercase tracking-wider block text-[10px]">Total Paid Out</span>
            <div class="text-2xl font-black text-sky-600 mt-1">₹{{ number_format($paidCommission, 2) }}</div>
            <span class="text-sky-700/80 block text-[10px] mt-1">Disbursed to your bank</span>
        </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs space-y-3">
        <form action="{{ route('partner.commissions') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 text-xs">
            <div class="md:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search App No or Customer..." 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78] focus:outline-none">
            </div>
            <div>
                <input type="date" name="start_date" value="{{ request('start_date') }}" placeholder="From Date" 
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-slate-700 focus:ring-2 focus:ring-[#064A78] focus:outline-none">
            </div>
            <div>
                <input type="date" name="end_date" value="{{ request('end_date') }}" placeholder="To Date" 
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-slate-700 focus:ring-2 focus:ring-[#064A78] focus:outline-none">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 bg-[#06345B] hover:bg-[#064A78] text-white rounded-xl font-bold transition">
                    Filter
                </button>
                <a href="{{ route('partner.commissions') }}" class="py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition">
                    Reset
                </a>
            </div>
        </form>

        <!-- Quick Status Pills -->
        <div class="flex flex-wrap items-center gap-1.5 pt-2 border-t border-slate-100 text-xs">
            <span class="text-slate-400 font-bold text-[11px] mr-1">Status:</span>
            <a href="{{ route('partner.commissions', array_merge(request()->except('page'), ['status' => ''])) }}" class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition {{ !request('status') ? 'bg-[#06345B] text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">All</a>
            <a href="{{ route('partner.commissions', array_merge(request()->except('page'), ['status' => 'Pending'])) }}" class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition {{ request('status') === 'Pending' ? 'bg-amber-500 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Pending</a>
            <a href="{{ route('partner.commissions', array_merge(request()->except('page'), ['status' => 'Approved'])) }}" class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition {{ request('status') === 'Approved' ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Approved</a>
            <a href="{{ route('partner.commissions', array_merge(request()->except('page'), ['status' => 'Paid'])) }}" class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition {{ request('status') === 'Paid' ? 'bg-sky-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Paid</a>
        </div>
    </div>

    <!-- Commission Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-extrabold uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Application No.</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Loan Category & Lender</th>
                        <th class="px-6 py-4">Disbursed Amount</th>
                        <th class="px-6 py-4">Gross Partner Comm.</th>
                        <th class="px-6 py-4">TDS (5%)</th>
                        <th class="px-6 py-4">Net Payable</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($commissions as $comm)
                        @php
                            $gross = (float)$comm->partner_commission;
                            $tds = round($gross * 0.05, 2);
                            $net = round($gross - $tds, 2);
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4">
                                @if($comm->application)
                                    <a href="{{ route('partner.applications.show', $comm->application->id) }}" class="font-extrabold text-[#064A78] hover:underline block text-sm">
                                        {{ $comm->application->application_no }}
                                    </a>
                                @else
                                    <span class="font-bold text-slate-800">N/A</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-900 block text-sm">{{ $comm->application->customer->user->name ?? 'Customer' }}</span>
                                <span class="text-slate-400 text-[11px]">{{ $comm->application->customer->user->phone ?? '' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800 block">{{ $comm->application->category->name ?? 'Loan' }}</span>
                                <span class="text-slate-400 text-[11px]">{{ $comm->application->lender->name ?? 'Findeal Direct' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-900">₹{{ number_format($comm->loan_amount ?? $comm->application->disbursed_amount ?? 0) }}</span>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">
                                ₹{{ number_format($gross, 2) }}
                            </td>
                            <td class="px-6 py-4 font-bold text-amber-700">
                                -₹{{ number_format($tds, 2) }}
                            </td>
                            <td class="px-6 py-4 font-black text-emerald-600 text-sm">
                                ₹{{ number_format($net, 2) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider inline-block
                                    @if($comm->status === 'Paid') bg-sky-100 text-sky-800
                                    @elseif($comm->status === 'Approved') bg-emerald-100 text-emerald-800
                                    @elseif($comm->status === 'Pending') bg-amber-100 text-amber-800
                                    @else bg-slate-100 text-slate-800 @endif">
                                    {{ $comm->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-400 font-mono text-[11px]">
                                {{ $comm->created_at->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-slate-400">
                                <i data-lucide="coins" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
                                <p class="text-sm font-bold">No commission entries found.</p>
                                <p class="text-xs text-slate-400 mt-1">Commission is earned automatically once sourced loan applications reach verified disbursement status.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $commissions->appends(request()->query())->links() }}
        </div>
    </div>

</div>
@endsection
