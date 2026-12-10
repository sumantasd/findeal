@extends('layouts.portal')

@section('title', 'Franchise Application Status - FINDEAL')
@section('page_title', 'Franchise Application Status')
@section('breadcrumb', 'Partner Portal / Application Status')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <div class="rounded-2xl bg-gradient-to-r from-[#06345B] to-[#0A4A80] p-6 text-white shadow-lg">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/20 border border-amber-300/40 text-amber-200 text-[11px] font-extrabold uppercase tracking-wider">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i> Verification In Progress
                </span>
                <h2 class="text-xl font-black mt-2">Your Partner Application Is Under Review</h2>
                <p class="text-xs text-slate-200 mt-1">
                    Your registration has been submitted successfully. Your operational Partner Portal access will be activated after Admin verification and approval.
                </p>
            </div>
            @if($application)
                <div class="bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-right shrink-0">
                    <div class="text-[10px] font-bold uppercase text-slate-300">Application ID</div>
                    <div class="text-base font-black text-white">{{ $application->application_no }}</div>
                </div>
            @endif
        </div>
    </div>

    @if($application)
        @if($application->submitted_at === null)
            <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="text-sm font-black text-amber-900">Your Franchise Application is Incomplete</div>
                    <p class="text-xs text-amber-800 mt-0.5">Please complete the remaining onboarding steps (KYC, Agreement, and Franchise Fee) to submit for Admin verification.</p>
                </div>
                <a href="{{ route('register.partner', ['step' => $application->current_step ?: 4]) }}" class="px-5 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-extrabold uppercase tracking-wider shrink-0">
                    Resume Application &rarr;
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-4">
                <div class="text-[11px] font-bold uppercase text-slate-400">Application Status</div>
                <div class="text-sm font-black text-[#06345B] mt-1">{{ $application->application_status }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Submitted: {{ $application->submitted_at?->format('d M Y, h:i A') ?: 'Draft' }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4">
                <div class="text-[11px] font-bold uppercase text-slate-400">KYC Verification</div>
                <div class="text-sm font-black text-[#06345B] mt-1">{{ $application->kyc_status }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Category: {{ $application->applicant_category }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4">
                <div class="text-[11px] font-bold uppercase text-slate-400">Franchise Fee</div>
                <div class="text-sm font-black {{ $application->payment_status === 'Successful' ? 'text-emerald-700' : 'text-amber-700' }} mt-1">
                    {{ $application->payment_status }}
                </div>
                @if($application->successfulPayment)
                    <div class="text-[11px] text-slate-500 mt-0.5">₹{{ number_format((float)$application->successfulPayment->total_amount, 2) }}</div>
                @endif
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4">
                <div class="text-[11px] font-bold uppercase text-slate-400">Partner Code</div>
                <div class="text-sm font-black text-amber-700 mt-1">{{ $partner->partner_code ?: 'Pending Activation' }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Activated by Admin after review</div>
            </div>
        </div>

        @if($application->admin_remarks)
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-slate-800">
                <span class="font-extrabold text-[#06345B]">Admin Remarks:</span> {{ $application->admin_remarks }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h3 class="text-sm font-black text-[#06345B] uppercase tracking-wider">Documents, Agreement &amp; Receipt</h3>
            <div class="flex flex-wrap items-center gap-3">
                @if($application->successfulPayment)
                    <a href="{{ route('partner.franchise.receipt', $application->application_no) }}" class="px-4 py-2.5 rounded-xl bg-[#06345B] text-white text-xs font-bold">
                        Download Franchise Fee Receipt
                    </a>
                @endif
                @if($application->agreement_status === 'Accepted')
                    <a href="{{ route('partner.franchise.agreement.download', $application->application_no) }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-[#06345B] text-xs font-bold hover:bg-slate-50">
                        Download Accepted Agreement Copy
                    </a>
                @endif
            </div>

            @if($application->agreement_status === 'Accepted')
                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div>
                        <span class="font-bold text-slate-700">Agreement Email Dispatch:</span>
                        <span class="px-2 py-0.5 rounded font-bold {{ $application->agreement_email_status === 'sent' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ ucfirst($application->agreement_email_status ?? 'pending') }}
                        </span>
                        <span class="text-slate-500 ml-1">({{ $application->email }})</span>
                    </div>
                    @if($application->agreement_email_status !== 'sent')
                        <form method="POST" action="{{ route('partner.franchise.agreement.retry-email', $application->application_no) }}">
                            @csrf
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#F4511E] text-white font-bold text-xs">
                                Retry Agreement Email
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 p-6 text-center space-y-3">
            <div class="text-sm font-bold text-slate-800">No Franchise Application record linked yet.</div>
            <a href="{{ route('register.partner') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-extrabold uppercase">
                Start Franchise Application
            </a>
        </div>
    @endif

</div>
@endsection
