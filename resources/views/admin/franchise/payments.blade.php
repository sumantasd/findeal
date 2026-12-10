@extends('layouts.portal')

@section('title', 'Franchise Fee Payments & Refunds')
@section('page_title', 'Franchise Fee Payments & Refunds')
@section('breadcrumb', 'Partners / Franchise Payments')

@section('content')
<div class="space-y-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-emerald-200 p-5 shadow-2xs">
            <div class="text-xs font-bold uppercase text-emerald-600">Total Franchise Fee Collected</div>
            <div class="text-3xl font-black text-emerald-700 mt-1">₹{{ number_format($totalPaid, 2) }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-rose-200 p-5 shadow-2xs">
            <div class="text-xs font-bold uppercase text-rose-600">Total Refunded</div>
            <div class="text-3xl font-black text-rose-700 mt-1">₹{{ number_format($totalRefunded, 2) }}</div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.franchise.payments') }}" class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Order ID, Payment ID, Application ID..." class="flex-1 min-w-[220px] rounded-xl border-slate-200 text-xs">
        <select name="status" class="rounded-xl border-slate-200 text-xs">
            <option value="">All Payment Statuses</option>
            @foreach(['created', 'successful', 'failed', 'refunded'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#06345B] text-white text-xs font-bold">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-xs">
            <thead class="bg-slate-50 text-slate-500 font-extrabold uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Application</th>
                    <th class="px-4 py-3 text-left">Razorpay Order / Payment</th>
                    <th class="px-4 py-3 text-left">Purpose & Amount</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Refund Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($payments as $pay)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-black text-[#06345B]">{{ $pay->franchiseApplication?->application_no ?? '—' }}</div>
                            <div class="text-slate-500">{{ $pay->franchiseApplication?->full_name }}</div>
                        </td>
                        <td class="px-4 py-3 font-mono">
                            <div>Order: {{ $pay->razorpay_order_id }}</div>
                            <div class="text-slate-500">Pay: {{ $pay->razorpay_payment_id ?: '—' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-slate-800">{{ $pay->purpose }}</div>
                            <div class="font-black text-[#06345B]">₹{{ number_format((float)$pay->total_amount, 2) }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase
                                {{ $pay->status === 'successful' ? 'bg-emerald-100 text-emerald-800' : ($pay->status === 'refunded' ? 'bg-purple-100 text-purple-800' : ($pay->status === 'failed' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                                {{ $pay->status }}
                            </span>
                            @if($pay->refund_reference)
                                <div class="text-[10px] font-mono text-purple-700 mt-1">{{ $pay->refund_reference }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if($pay->status === 'successful' && $pay->razorpay_payment_id)
                                <form method="POST" action="{{ route('admin.franchise.refund', $pay->id) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    <input type="text" name="reason" required placeholder="Refund reason" class="rounded-lg border-slate-200 text-xs w-36">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs">Refund</button>
                                </form>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No Franchise Fee payment records found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $payments->links() }}</div>
    </div>

</div>
@endsection
