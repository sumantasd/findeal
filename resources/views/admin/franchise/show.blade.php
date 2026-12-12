@extends('layouts.portal')

@section('title', 'Review Franchise Application - ' . $application->application_no)
@section('page_title', 'Franchise Application: ' . $application->application_no)
@section('breadcrumb', 'Partners / Franchise Applications / Review')

@section('content')
<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.franchise.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#06345B] hover:underline">
            ← Back to Franchise Applications
        </a>
        <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase
            {{ $application->application_status === 'Approved' ? 'bg-emerald-100 text-emerald-800' : ($application->application_status === 'Rejected' ? 'bg-rose-100 text-rose-800' : ($application->application_status === 'Correction Required' ? 'bg-orange-100 text-orange-800' : 'bg-amber-100 text-amber-800')) }}">
            Status: {{ $application->application_status }}
        </span>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left 2 Columns -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Personal & Business Details -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                <h3 class="text-sm font-black text-[#06345B] uppercase tracking-wider border-b border-slate-100 pb-2">Applicant & Business Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div><span class="text-slate-400 block">Full Name</span><span class="font-bold text-slate-900">{{ $application->full_name }}</span></div>
                    <div><span class="text-slate-400 block">Father's Name</span><span class="font-bold text-slate-900">{{ $application->father_name }}</span></div>
                    <div><span class="text-slate-400 block">Date of Birth / Gender</span><span class="font-bold text-slate-900">{{ $application->dob?->format('d/m/Y') }} ({{ $application->gender }})</span></div>
                    <div><span class="text-slate-400 block">Applicant Category</span><span class="font-bold text-[#F4511E]">{{ $application->applicant_category }}</span></div>
                    <div><span class="text-slate-400 block">Mobile Number</span><span class="font-bold text-slate-900">{{ $application->phone }}</span></div>
                    <div><span class="text-slate-400 block">Alternate Mobile</span><span class="font-bold text-slate-900">{{ $application->alternate_phone ?: '—' }}</span></div>
                    <div><span class="text-slate-400 block">Email Address</span><span class="font-bold text-slate-900">{{ $application->email }}</span></div>
                    <div><span class="text-slate-400 block">Business / Centre Name</span><span class="font-bold text-slate-900">{{ $application->business_name }}</span></div>
                    <div class="sm:col-span-2"><span class="text-slate-400 block">Business Address</span><span class="font-semibold text-slate-800">{{ $application->business_address }}</span></div>
                    <div class="sm:col-span-2"><span class="text-slate-400 block">Residential Address</span>
                        <span class="font-semibold text-slate-800">
                            {{ $application->residential_address }}, {{ $application->village_town }}, GP / Municipality: {{ $application->gram_panchayat }}, @if($application->block)Block: {{ $application->block }}, @endif District: {{ $application->district }}, {{ $application->state }} — {{ $application->pincode }}
                        </span>
                    </div>
                    <div><span class="text-slate-400 block">PAN Number</span><span class="font-mono font-bold text-slate-900">{{ $application->pan_number ?: '—' }}</span></div>
                    <div><span class="text-slate-400 block">Aadhaar Number</span><span class="font-mono font-bold text-slate-900">{{ $application->masked_aadhaar }}</span></div>
                </div>
            </div>

            <!-- KYC Documents -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                <h3 class="text-sm font-black text-[#06345B] uppercase tracking-wider border-b border-slate-100 pb-2">Private KYC Documents</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    @php
                        $docs = [
                            'pan_doc' => ['label' => 'PAN Card', 'path' => $application->pan_doc_path, 'restricted' => false],
                            'aadhaar_doc' => ['label' => 'Aadhaar Card', 'path' => $application->aadhaar_doc_path, 'restricted' => !$canViewFullAadhaar],
                            'selfie_doc' => ['label' => 'Applicant Selfie / Photo', 'path' => $application->selfie_doc_path, 'restricted' => false],
                            'bank_proof_doc' => ['label' => 'Cancelled Cheque / Bank Proof', 'path' => $application->bank_proof_doc_path, 'restricted' => false],
                            'trade_license_doc' => ['label' => 'Trade License (Optional)', 'path' => $application->trade_license_doc_path, 'restricted' => false],
                            'gst_certificate_doc' => ['label' => 'GST Certificate (Optional)', 'path' => $application->gst_certificate_doc_path, 'restricted' => false],
                        ];
                    @endphp
                    @foreach($docs as $key => $doc)
                        <div class="p-3.5 rounded-xl border border-slate-200 flex items-center justify-between gap-2">
                            <div>
                                <div class="font-bold text-slate-800">{{ $doc['label'] }}</div>
                                <div class="text-[11px] {{ $doc['path'] ? 'text-emerald-600' : 'text-slate-400' }}">
                                    {{ $doc['path'] ? 'Uploaded (Private Storage)' : 'Not uploaded' }}
                                </div>
                            </div>
                            @if($doc['path'])
                                @if($doc['restricted'])
                                    <span class="px-2.5 py-1 rounded bg-slate-100 text-slate-500 text-[10px] font-bold">Restricted</span>
                                @else
                                    <div class="flex items-center gap-1.5">
                                        <a href="{{ route('admin.franchise.document', [$application->id, $key, 'preview' => 1]) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-[#06345B] font-bold">Preview</a>
                                        <a href="{{ route('admin.franchise.document', [$application->id, $key]) }}" class="px-2.5 py-1 rounded-lg bg-[#06345B] text-white font-bold">Download</a>
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Agreement & Payment -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                <h3 class="text-sm font-black text-[#06345B] uppercase tracking-wider border-b border-slate-100 pb-2">Franchise Agreement & Fee Payment</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-[#06345B]">Digital Agreement ({{ $application->agreement_version ?: '—' }})</div>
                        <div class="mt-1 text-slate-600">eSign Status: <strong>{{ $application->agreement_status }}</strong> @if($application->esign_provider) ({{ ucfirst($application->esign_provider) }}) @endif</div>
                        <div class="text-slate-500">Signed / Accepted At: {{ ($application->esign_signed_at ?? $application->agreementConfirmation?->confirmed_at)?->format('d M Y, h:i A') ?: '—' }}</div>
                        @if($application->esign_document_id)
                            <div class="text-slate-500 font-mono">eSign Doc ID: {{ $application->esign_document_id }}</div>
                        @endif
                        <div class="text-slate-500">Mobile Verified: <strong>{{ $application->registration_otp_verified_at ? 'Verified (' . $application->registration_otp_verified_at->format('d M Y, h:i A') . ')' : 'Pending' }}</strong></div>
                        <div class="text-slate-500">Final Submitted At: <strong>{{ $application->submitted_at?->format('d M Y, h:i A') ?: 'Not Submitted' }}</strong></div>
                        <div class="text-slate-500">Email Dispatch: <strong>{{ ucfirst($application->agreement_email_status ?? 'pending') }}</strong></div>
                        <div class="text-slate-500">IP: {{ $application->agreementConfirmation?->ip_address ?: '—' }}</div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-[#06345B]">Franchise Fee Breakdown</div>
                        <div class="mt-1 text-slate-600">Base: ₹{{ number_format((float)($application->successfulPayment?->base_amount ?? 0), 2) }} + GST ({{ $application->successfulPayment?->gst_rate ?? 18 }}%): ₹{{ number_format((float)($application->successfulPayment?->gst_amount ?? 0), 2) }}</div>
                        <div class="font-black text-emerald-700 mt-0.5">Total Paid: ₹{{ number_format((float)($application->successfulPayment?->total_amount ?? 0), 2) }} ({{ $application->payment_status }})</div>
                    </div>
                </div>
                @if($application->payments->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-xs border border-slate-200 rounded-xl overflow-hidden">
                            <thead class="bg-slate-50 text-slate-500 font-bold">
                                <tr>
                                    <th class="px-3 py-2 text-left">Order ID</th>
                                    <th class="px-3 py-2 text-left">Payment ID</th>
                                    <th class="px-3 py-2 text-left">Amount</th>
                                    <th class="px-3 py-2 text-left">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($application->payments as $pay)
                                    <tr>
                                        <td class="px-3 py-2 font-mono">{{ $pay->razorpay_order_id }}</td>
                                        <td class="px-3 py-2 font-mono">{{ $pay->razorpay_payment_id ?: '—' }}</td>
                                        <td class="px-3 py-2 font-bold">₹{{ number_format((float)$pay->total_amount, 2) }}</td>
                                        <td class="px-3 py-2 uppercase font-bold">{{ $pay->status }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column: Partner Code Activation & Admin Actions -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                <h3 class="text-sm font-black text-[#06345B] uppercase tracking-wider border-b border-slate-100 pb-2">Partner Code Activation</h3>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center">
                    <div class="text-[11px] font-bold uppercase text-slate-400">Assigned Partner Code</div>
                    <div class="text-xl font-black text-[#06345B] mt-1">
                        {{ $application->partner?->partner_code ?: 'Not Activated Yet' }}
                    </div>
                    @if($application->partner?->partner_code_activated_at)
                        <div class="text-[11px] text-emerald-700 mt-1">Activated {{ $application->partner->partner_code_activated_at->format('d M Y, h:i A') }}</div>
                    @endif
                </div>

                @if($application->application_status !== 'Approved')
                <form method="POST" action="{{ route('admin.franchise.approve', $application->id) }}" class="space-y-3">
                    @csrf
                    <textarea name="remarks" rows="2" placeholder="Optional approval remarks..." class="w-full rounded-xl border-slate-200 text-xs"></textarea>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs uppercase tracking-wider shadow">
                        Approve & Activate Partner Code
                    </button>
                </form>
                @endif

                <form method="POST" action="{{ route('admin.franchise.correction', $application->id) }}" class="space-y-2 pt-3 border-t border-slate-100">
                    @csrf
                    <textarea name="remarks" rows="2" required placeholder="Specify correction required..." class="w-full rounded-xl border-slate-200 text-xs"></textarea>
                    <button type="submit" class="w-full py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs">
                        Request Correction
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.franchise.reject', $application->id) }}" class="space-y-2 pt-3 border-t border-slate-100">
                    @csrf
                    <textarea name="remarks" rows="2" required placeholder="Rejection reason..." class="w-full rounded-xl border-slate-200 text-xs"></textarea>
                    <button type="submit" class="w-full py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs">
                        Reject Application
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
