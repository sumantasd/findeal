@extends('layouts.portal')

@section('portal_title', 'My Commission Ledger - FINDEAL')
@section('portal_badge', 'DSA PARTNER PORTAL')

@section('portal_content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">My Commission Ledger</h1>
            <p class="text-slate-500 text-sm">Transparent earnings statement linked to your disbursed loan applications.</p>
        </div>
        <a href="{{ route('partner.payouts') }}" class="px-5 py-3 rounded-2xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-xs tracking-wider uppercase shadow-md transition flex items-center gap-2">
            <i data-lucide="wallet" class="w-4 h-4 text-[#F4511E]"></i> Request Payout →
        </a>
    </div>

    <!-- Summary Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px]">Total Earned Commission</span>
            <div class="text-2xl font-black text-slate-900 mt-1">₹{{ number_format($totalCommission) }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-amber-200 bg-amber-50/20 shadow-xs">
            <span class="text-amber-700 font-bold uppercase tracking-wider block text-[10px]">Pending Approval</span>
            <div class="text-2xl font-black text-amber-600 mt-1">₹{{ number_format($pendingCommission) }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-emerald-200 bg-emerald-50/20 shadow-xs">
            <span class="text-emerald-700 font-bold uppercase tracking-wider block text-[10px]">Approved & Available</span>
            <div class="text-2xl font-black text-emerald-600 mt-1">₹{{ number_format($approvedCommission) }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-sky-200 bg-sky-50/20 shadow-xs">
            <span class="text-sky-700 font-bold uppercase tracking-wider block text-[10px]">Total Paid Commission</span>
            <div class="text-2xl font-black text-sky-600 mt-1">₹{{ number_format($paidCommission) }}</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex justify-between items-center text-xs">
        <div class="flex items-center gap-2">
            <span class="font-bold text-slate-700">Filter Status:</span>
            <a href="{{ route('partner.commissions') }}" class="px-3 py-1.5 rounded-xl {{ !request('status') ? 'bg-[#06345B] text-white font-bold' : 'bg-slate-100 text-slate-600 font-medium' }}">All</a>
            <a href="{{ route('partner.commissions', ['status' => 'Pending']) }}" class="px-3 py-1.5 rounded-xl {{ request('status') === 'Pending' ? 'bg-amber-500 text-white font-bold' : 'bg-slate-100 text-slate-600 font-medium' }}">Pending</a>
            <a href="{{ route('partner.commissions', ['status' => 'Approved']) }}" class="px-3 py-1.5 rounded-xl {{ request('status') === 'Approved' ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 text-slate-600 font-medium' }}">Approved</a>
            <a href="{{ route('partner.commissions', ['status' => 'Paid']) }}" class="px-3 py-1.5 rounded-xl {{ request('status') === 'Paid' ? 'bg-sky-600 text-white font-bold' : 'bg-slate-100 text-slate-600 font-medium' }}">Paid</a>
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
                        <th class="px-6 py-4">Gross Comm.</th>
                        <th class="px-6 py-4">DSA Share Comm.</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($commissions as $comm)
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
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-500">₹{{ number_format($comm->gross_commission) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-black text-emerald-600 text-sm">₹{{ number_format($comm->partner_commission) }}</span>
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
                            <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                                <i data-lucide="coins" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
                                <p class="text-sm font-bold">No commission entries found.</p>
                                <p class="text-xs text-slate-400 mt-1">Commission is generated automatically when your sourced loan applications reach disbursement stage.</p>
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
