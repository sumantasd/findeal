@extends('layouts.portal')

@section('title', 'Partner Status Dashboard')
@section('page_title', 'Partner Status Dashboard')
@section('breadcrumb', 'Admin / Partner Status')

@section('content')
<div class="space-y-6 min-w-0 w-full">

    <!-- Header Banner -->
    <div class="rounded-2xl bg-gradient-to-r from-[#06345B] to-[#0A4A80] p-6 text-white shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black tracking-tight">Authorized Loan Service Centre Applications</h2>
            <p class="text-xs text-slate-200 mt-1">Review Franchise Fee payments, KYC documents, OTP-verified Agreements, and activate Partner Codes.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.franchise.payments') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white border border-white/20 transition">
                Payment Ledger
            </a>
            <a href="{{ route('admin.franchise.export', request()->query()) }}" class="px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E64A19] text-xs font-extrabold text-white shadow transition">
                Export CSV
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <!-- 10 KPI Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-3.5 min-w-0">
        <div class="bg-white rounded-2xl border border-slate-200 p-3 sm:p-4 shadow-2xs min-w-0 break-words">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-slate-400 leading-snug">Total Applications</div>
            <div class="text-2xl font-black text-[#06345B] mt-1">{{ $kpis['total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-indigo-200 p-3 sm:p-4 shadow-2xs min-w-0 break-words">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-indigo-600 leading-snug">New Applications</div>
            <div class="text-2xl font-black text-indigo-700 mt-1">{{ $kpis['new_applications'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-amber-200 p-3 sm:p-4 shadow-2xs min-w-0 break-words">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-amber-600 leading-snug">Pending KYC</div>
            <div class="text-2xl font-black text-amber-700 mt-1">{{ $kpis['pending_kyc'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sky-200 p-3 sm:p-4 shadow-2xs min-w-0 break-words">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-sky-600 leading-snug">Agreement Completed</div>
            <div class="text-2xl font-black text-sky-700 mt-1">{{ $kpis['agreement_completed'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200 p-3 sm:p-4 shadow-2xs min-w-0 break-words">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-emerald-600 leading-snug">Payment Successful</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $kpis['paid_count'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-rose-200 p-3 sm:p-4 shadow-2xs min-w-0 break-words">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-rose-600 leading-snug">Payment Failed</div>
            <div class="text-2xl font-black text-rose-700 mt-1">{{ $kpis['payment_failed'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200 p-3 sm:p-4 shadow-2xs min-w-0 break-words">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-emerald-600 leading-snug">Approved Applications</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $kpis['approved'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-rose-200 p-3 sm:p-4 shadow-2xs min-w-0 break-words">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-rose-600 leading-snug">Rejected Applications</div>
            <div class="text-2xl font-black text-rose-700 mt-1">{{ $kpis['rejected'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200 p-3 sm:p-4 shadow-2xs min-w-0 break-words">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-emerald-600 leading-snug">Partner Code Activated</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $kpis['partner_code_activated'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-orange-200 p-3 sm:p-4 shadow-2xs min-w-0 break-words">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-orange-600 leading-snug">Pending Activation</div>
            <div class="text-2xl font-black text-orange-700 mt-1">{{ $kpis['partner_code_pending'] }}</div>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('admin.franchise.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="App ID, Name, Mobile, Business..." class="rounded-xl border-slate-200 text-xs font-medium">
        <select name="applicant_category" class="rounded-xl border-slate-200 text-xs font-medium">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(request('applicant_category') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <input type="text" name="state" value="{{ request('state') }}" placeholder="State" class="rounded-xl border-slate-200 text-xs font-medium">
        <input type="text" name="district" value="{{ request('district') }}" placeholder="District" class="rounded-xl border-slate-200 text-xs font-medium">
        <input type="text" name="block" value="{{ request('block') }}" placeholder="Block" class="rounded-xl border-slate-200 text-xs font-medium">
        <input type="text" name="gram_panchayat" value="{{ request('gram_panchayat') }}" placeholder="Gram Panchayat / Municipality" class="rounded-xl border-slate-200 text-xs font-medium">
        <select name="application_status" class="rounded-xl border-slate-200 text-xs font-medium">
            <option value="">Application Status</option>
            @foreach(['Under Verification', 'Pending Verification', 'Submitted', 'Under Review', 'Approved', 'Correction Required', 'Rejected'] as $lbl)
                <option value="{{ $lbl }}" @selected(request('application_status') === $lbl)>{{ $lbl }}</option>
            @endforeach
        </select>
        <select name="payment_status" class="rounded-xl border-slate-200 text-xs font-medium">
            <option value="">Payment Status</option>
            @foreach(['Successful', 'Pending', 'Failed', 'Cancelled', 'Refunded'] as $ps)
                <option value="{{ $ps }}" @selected(request('payment_status') === $ps)>{{ $ps }}</option>
            @endforeach
        </select>
        <select name="kyc_status" class="rounded-xl border-slate-200 text-xs font-medium">
            <option value="">KYC Status</option>
            @foreach(['Pending', 'Submitted', 'Verified', 'Correction Required', 'Rejected'] as $ks)
                <option value="{{ $ks }}" @selected(request('kyc_status') === $ks)>{{ $ks }}</option>
            @endforeach
        </select>
        <select name="agreement_status" class="rounded-xl border-slate-200 text-xs font-medium">
            <option value="">Agreement Status</option>
            @foreach(['Signed', 'Accepted', 'Pending'] as $as)
                <option value="{{ $as }}" @selected(request('agreement_status') === $as)>{{ $as }}</option>
            @endforeach
        </select>
        <select name="partner_code_status" class="rounded-xl border-slate-200 text-xs font-medium">
            <option value="">Partner Code Status</option>
            <option value="activated" @selected(request('partner_code_status') === 'activated')>Activated</option>
            <option value="pending" @selected(request('partner_code_status') === 'pending')>Pending Activation</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#06345B] text-white text-xs font-bold hover:bg-[#052949]">Filter</button>
            <a href="{{ route('admin.franchise.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Reset</a>
        </div>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-xs">
                <thead class="bg-slate-50 text-slate-500 font-extrabold uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left">Application ID</th>
                        <th class="px-4 py-3 text-left">Applicant / Business</th>
                        <th class="px-4 py-3 text-left">Category & Location</th>
                        <th class="px-4 py-3 text-left">Verification & eSign</th>
                        <th class="px-4 py-3 text-left">Franchise Fee</th>
                        <th class="px-4 py-3 text-left">Status / Partner Code</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($applications as $app)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-black text-[#06345B]">
                                {{ $app->application_no }}
                                <div class="text-[10px] font-medium text-slate-400">{{ $app->submitted_at?->format('d M Y, h:i A') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900">{{ $app->full_name }}</div>
                                <div class="text-slate-500">{{ $app->business_name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $app->phone }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-bold mb-1">{{ $app->applicant_category }}</span>
                                <div class="text-slate-500">{{ $app->block }}, {{ $app->district }}, {{ $app->state }}</div>
                            </td>
                            <td class="px-4 py-3 text-[11px] space-y-1">
                                <div class="font-mono text-slate-600">{{ $app->masked_aadhaar }}</div>
                                <div>
                                    <span class="inline-block px-1.5 py-0.5 rounded font-bold {{ $app->registration_otp_verified_at ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        Mobile: {{ $app->registration_otp_verified_at ? 'Verified' : 'Pending' }}
                                    </span>
                                </div>
                                <div>
                                    <span class="inline-block px-1.5 py-0.5 rounded font-bold {{ $app->isAgreementSigned() ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        eSign: {{ $app->agreement_status ?: 'Pending' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900">₹{{ number_format((float)($app->successfulPayment?->total_amount ?? 0), 2) }}</div>
                                <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $app->payment_status === 'Successful' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $app->payment_status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase
                                    {{ $app->application_status === 'Approved' ? 'bg-emerald-100 text-emerald-800' : ($app->application_status === 'Rejected' ? 'bg-rose-100 text-rose-800' : ($app->application_status === 'Correction Required' ? 'bg-orange-100 text-orange-800' : 'bg-amber-100 text-amber-800')) }}">
                                    {{ $app->application_status }}
                                </span>
                                <div class="text-[11px] font-bold text-[#06345B] mt-1">
                                    {{ $app->partner_code ?? $app->partner?->partner_code ?? 'Pending Activation' }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.franchise.show', $app->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#06345B] text-white font-bold hover:bg-[#052949]">
                                    Review
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-400 font-semibold">No Partner Franchise applications found matching the filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $applications->links() }}
        </div>
    </div>

    <!-- District & Block-wise Franchise Partner Breakdown -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
        <h3 class="text-xs font-black text-[#06345B] uppercase tracking-wider">District &amp; Block-wise Franchise Partner Coverage</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase">
                    <tr>
                        <th class="px-3 py-2 text-left">State</th>
                        <th class="px-3 py-2 text-left">District</th>
                        <th class="px-3 py-2 text-left">Block</th>
                        <th class="px-3 py-2 text-right">Applications</th>
                        <th class="px-3 py-2 text-right">Approved Partners</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($districtBlockStats as $row)
                        <tr>
                            <td class="px-3 py-2 font-semibold text-slate-700">{{ $row->state }}</td>
                            <td class="px-3 py-2 font-bold text-[#06345B]">{{ $row->district }}</td>
                            <td class="px-3 py-2 text-slate-700">{{ $row->block ?: '—' }}</td>
                            <td class="px-3 py-2 text-right font-bold">{{ $row->total_apps }}</td>
                            <td class="px-3 py-2 text-right font-black text-emerald-700">{{ $row->approved_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-4 text-center text-slate-400">No geographic data yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pt-2">
            {{ $districtBlockStats->links() }}
        </div>
    </div>

</div>
@endsection
