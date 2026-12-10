@extends('layouts.portal')

@section('portal_title', 'My Loan Applications - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">My Loan Applications</h1>
            <p class="text-slate-500 text-sm">Track real-time underwriting status, document verification, queries, and disbursements.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('partner.applications.export', request()->query()) }}" class="px-4 py-3 rounded-2xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs tracking-wider uppercase shadow-xs transition flex items-center gap-2">
                <i data-lucide="download" class="w-4 h-4 text-[#064A78]"></i> Export CSV
            </a>
            <a href="{{ route('partner.applications.apply') }}" class="px-5 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs tracking-wider uppercase shadow-md transition flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> New Loan Application
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
        <form action="{{ route('partner.applications') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search App No, Customer name/phone..." 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#064A78] focus:outline-none">
            </div>
            <div>
                <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#064A78] focus:outline-none">
                    <option value="">All Statuses</option>
                    <option value="Submitted" {{ request('status') === 'Submitted' ? 'selected' : '' }}>Submitted</option>
                    <option value="Under Verification" {{ request('status') === 'Under Verification' ? 'selected' : '' }}>Under Verification</option>
                    <option value="Query Raised" {{ request('status') === 'Query Raised' ? 'selected' : '' }}>Query Raised</option>
                    <option value="Sanctioned" {{ request('status') === 'Sanctioned' ? 'selected' : '' }}>Sanctioned</option>
                    <option value="Disbursed" {{ request('status') === 'Disbursed' ? 'selected' : '' }}>Disbursed</option>
                    <option value="Rejected" {{ request('status') === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div>
                <select name="category_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#064A78] focus:outline-none">
                    <option value="">All Loan Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 bg-[#06345B] hover:bg-[#064A78] text-white rounded-xl text-xs font-bold transition">
                    Filter
                </button>
                <a href="{{ route('partner.applications') }}" class="py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition">
                    Reset
                </a>
            </div>
        </form>

        <!-- Quick Status Filter Pills -->
        <div class="flex flex-wrap items-center gap-1.5 pt-3 mt-3 border-t border-slate-100 text-xs">
            <span class="text-slate-400 font-bold text-[11px] mr-1">Status:</span>
            @php
                $appStatusPills = ['' => 'All Applications', 'Draft' => 'Draft', 'Submitted' => 'Submitted', 'Under Verification' => 'Under Verification', 'Query Raised' => 'Query Raised', 'Sanctioned' => 'Sanctioned', 'Disbursed' => 'Disbursed', 'Rejected' => 'Rejected'];
            @endphp
            @foreach($appStatusPills as $val => $lbl)
                <a href="{{ route('partner.applications', array_merge(request()->except('page'), ['status' => $val])) }}"
                   class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition {{ request('status', '') === $val ? 'bg-[#06345B] text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $lbl }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Applications Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-extrabold uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">App No. & Date</th>
                        <th class="px-6 py-4">Customer Name</th>
                        <th class="px-6 py-4">Loan Category & Product</th>
                        <th class="px-6 py-4">Req. Amount</th>
                        <th class="px-6 py-4">Lender</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($applications as $app)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4">
                                <a href="{{ route('partner.applications.show', $app->id) }}" class="font-extrabold text-[#064A78] hover:underline block text-sm">
                                    {{ $app->application_no }}
                                </a>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $app->created_at->format('d M Y, h:i A') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-900 block text-sm">{{ $app->customer->user->name ?? 'Customer' }}</span>
                                <span class="text-slate-400 text-[11px]">{{ $app->customer->user->phone ?? '' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800 block">{{ $app->category->name ?? 'Loan' }}</span>
                                <span class="text-slate-400 text-[11px]">{{ $app->product->name ?? 'General Product' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-black text-slate-900 text-sm">₹{{ number_format($app->requested_amount) }}</span>
                                <span class="block text-[10px] text-slate-400 font-medium">{{ $app->tenure_months }} Months</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-700">{{ $app->lender->name ?? 'Under Allocation' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider inline-block
                                    @if($app->status === 'Disbursed') bg-emerald-100 text-emerald-800
                                    @elseif($app->status === 'Sanctioned') bg-teal-100 text-teal-800
                                    @elseif($app->status === 'Query Raised') bg-amber-100 text-amber-800
                                    @elseif($app->status === 'Rejected') bg-rose-100 text-rose-800
                                    @elseif($app->status === 'Under Verification') bg-indigo-100 text-indigo-800
                                    @else bg-sky-100 text-sky-800 @endif">
                                    {{ $app->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('partner.applications.show', $app->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs transition">
                                    Track Details →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                <i data-lucide="file-x" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
                                <p class="text-sm font-bold">No applications submitted yet.</p>
                                <p class="text-xs text-slate-400 mt-1">Convert a lead or click "New Loan Application" to get started.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $applications->appends(request()->query())->links() }}
        </div>
    </div>

</div>
@endsection
