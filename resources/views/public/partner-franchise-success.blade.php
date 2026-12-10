@extends('layouts.app')

@section('title', 'Application Submitted - FINDEAL')

@section('content')
<div class="py-10 bg-[#F4F7FB] min-h-[80vh]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 space-y-6">

        <!-- 7-Step Stepper Header (Step 7 of 7 Completed) -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                <div>
                    <span class="text-[11px] font-black uppercase tracking-widest text-[#F4511E]">Authorized Loan Service Centre</span>
                    <h1 class="text-2xl sm:text-3xl font-black text-[#06345B]">Partner Franchise Application</h1>
                </div>
                <span class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-extrabold self-start sm:self-auto">
                    Step 7 of 7 &bull; Finish
                </span>
            </div>
            <div class="w-full h-1.5 bg-emerald-500 rounded-full mb-4"></div>
            <div class="flex overflow-x-auto no-scrollbar sm:grid sm:grid-cols-7 gap-1.5 sm:gap-2 text-center pb-1 sm:pb-0">
                @foreach([1 => 'Details', 2 => 'Category', 3 => 'Mobile OTP', 4 => 'KYC Docs', 5 => 'Agreement', 6 => 'Submit', 7 => 'Finish'] as $num => $lbl)
                    <div class="shrink-0 min-w-[92px] sm:min-w-0 py-2.5 px-2 sm:px-1 rounded-xl text-[11px] sm:text-xs font-extrabold flex items-center justify-center gap-1 {{ $num === 7 ? 'bg-[#06345B] text-white shadow-sm ring-2 ring-[#F4511E]/40' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                        <span class="inline-flex items-center justify-center w-4 h-4 rounded-full bg-emerald-600 text-white text-[10px] shrink-0">&#10003;</span>
                        <span>{{ $lbl }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="max-w-2xl mx-auto bg-white rounded-3xl p-8 sm:p-10 border border-slate-200 shadow-sm text-center space-y-6">
            <div class="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto">
                <i data-lucide="check-circle-2" class="w-9 h-9"></i>
            </div>

            <div class="space-y-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-black uppercase tracking-widest">
                    Congratulations!
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#06345B]">Application Submitted Successfully</h2>
                <p class="text-sm text-slate-600">
                    Your FINDEAL Authorized Franchise Partner application (<strong>{{ $application->application_no }}</strong>) has been submitted and is currently <strong>{{ $application->application_status }}</strong>. Operational Partner Portal access will unlock after Admin verification and Partner Code activation.
                </p>
            </div>

            <div class="p-5 rounded-2xl bg-[#F8FAFC] border border-slate-200 text-xs text-left space-y-2.5">
                <div class="flex justify-between"><span class="text-slate-500 font-semibold">Application ID</span><span class="font-black text-[#06345B]">{{ $application->application_no }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500 font-semibold">Applicant Name</span><span class="font-bold text-slate-900">{{ $application->full_name }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500 font-semibold">Category</span><span class="font-bold text-slate-900">{{ $application->applicant_category }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500 font-semibold">Submitted Date &amp; Time</span><span class="font-bold text-slate-900">{{ $application->submitted_at?->format('d M Y, h:i A') }}</span></div>
                <div class="flex justify-between pt-2 border-t border-slate-200"><span class="text-slate-500 font-bold">Application Status</span><span class="font-black text-[#F4511E]">{{ $application->application_status }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500 font-bold">Documents / KYC Status</span><span class="font-bold text-[#06345B]">{{ $application->kyc_status }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500 font-bold">Agreement Status</span><span class="font-bold text-emerald-700">{{ $application->agreement_status }}</span></div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-bold">Payment Status</span>
                    <span class="font-bold {{ $application->payment_status === 'Successful' ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ $application->payment_status }}
                        @if($application->successfulPayment)
                            (₹{{ number_format((float)$application->successfulPayment->total_amount, 2) }})
                        @endif
                    </span>
                </div>
                <div class="flex justify-between"><span class="text-slate-500 font-bold">Agreement Email</span><span class="font-bold {{ $application->agreement_email_status === 'sent' ? 'text-emerald-700' : 'text-amber-700' }}">{{ ucfirst($application->agreement_email_status ?? 'pending') }}</span></div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                @if($application->successfulPayment)
                    <a href="{{ route('partner.franchise.receipt', $application->application_no) }}"
                       class="px-5 py-2.5 rounded-xl border border-slate-300 text-xs font-extrabold text-[#06345B] hover:bg-slate-50">
                        Download Payment Receipt
                    </a>
                @endif
                <a href="{{ route('partner.franchise.agreement.download', $application->application_no) }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-300 text-xs font-extrabold text-[#06345B] hover:bg-slate-50">
                    Download Accepted Agreement
                </a>
                <a href="{{ route('partner.application-status') }}"
                   class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-black uppercase tracking-wider shadow-sm">
                    Track Application Status &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
