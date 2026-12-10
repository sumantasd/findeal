@extends('layouts.portal')

@section('portal_title', 'Process Application #' . $application->application_no . ' - Staff Operations')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Loan Application Processor')

@section('portal_content')
<div class="space-y-6" x-data="{ 
    rejectModalOpen: false, 
    activeDoc: null, 
    rejectionReason: '',
    selectedStage: '{{ $application->status }}',
    openRejectModal(doc) {
        this.activeDoc = doc;
        this.rejectionReason = '';
        this.rejectModalOpen = true;
    }
}">

    <!-- Top Navigation Bar -->
    <div class="flex items-center justify-between">
        <a href="{{ route('employee.applications') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Applications Queue</span>
        </a>

        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500 font-semibold">Assigned Officer:</span>
            <span class="px-2.5 py-1 rounded-full bg-slate-900 text-white text-xs font-bold">
                {{ $employee->employee_code ?? 'EMP-1001' }}
            </span>
        </div>
    </div>

    <!-- Application Case Hero Header -->
    <div class="bg-gradient-to-r from-[#06345B] via-[#064A78] to-[#0B0F19] text-white p-6 sm:p-8 rounded-3xl shadow-xl border border-white/10 relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="px-3 py-1 rounded-full bg-white/20 text-white text-xs font-bold backdrop-blur-md">
                        #{{ $application->application_no }}
                    </span>
                    @php
                        $stBadge = match($application->status) {
                            'Submitted' => 'bg-blue-500/20 text-blue-300 border-blue-400/30',
                            'Under Verification' => 'bg-amber-500/20 text-amber-300 border-amber-400/30',
                            'Documents Pending' => 'bg-rose-500/20 text-rose-300 border-rose-400/30',
                            'Sanctioned' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30',
                            'Disbursed' => 'bg-purple-500/20 text-purple-300 border-purple-400/30',
                            'Rejected' => 'bg-slate-500/20 text-slate-300 border-slate-400/30',
                            default => 'bg-white/20 text-white'
                        };
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold border {{ $stBadge }}">
                        {{ $application->status }}
                    </span>
                    <span class="text-xs text-slate-300">
                        Submitted {{ $application->created_at->format('d M Y, h:i A') }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-white">
                    {{ $application->customer->user->name ?? 'Borrower Application' }}
                </h1>
                <p class="text-slate-300 text-xs sm:text-sm mt-1">
                    {{ $application->product->name ?? 'Loan Product' }} &bull; Lender: <strong class="text-white">{{ $application->lender->name ?? 'Direct Underwriting' }}</strong>
                </p>
            </div>

            <div class="flex items-center gap-4 bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10">
                <div class="text-right">
                    <div class="text-[10px] uppercase font-bold text-slate-300">Requested Loan</div>
                    <div class="text-2xl font-black text-white">₹{{ number_format($application->requested_amount) }}</div>
                    @if($application->sanctioned_amount)
                        <div class="text-[11px] text-emerald-400 font-bold mt-0.5">
                            Sanctioned: ₹{{ number_format($application->sanctioned_amount) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- 3-Column Layout: Details + Document Checklist + Stage Controller -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Column 1 & 2: Borrower Profile, Documents Checklist, Internal Notes -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Borrower Profile Card -->
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="user-check" class="w-4 h-4 text-sky-600"></i>
                    Borrower Dossier & Eligibility
                </h2>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Primary Contact</span>
                        <span class="font-bold text-slate-800">{{ $application->customer->user->phone ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Email Address</span>
                        <span class="font-bold text-slate-800 truncate block">{{ $application->customer->user->email ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">PAN Card</span>
                        <span class="font-bold text-slate-800 tracking-wider">
                            @if($application->customer?->pan_number)
                                {{ substr($application->customer->pan_number, 0, 2) . 'XXXX' . substr($application->customer->pan_number, -2) }}
                            @else
                                —
                            @endif
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Aadhaar Number</span>
                        <span class="font-bold text-slate-800 tracking-wider">
                            @if($application->customer?->aadhaar_number)
                                {{ 'XXXX-XXXX-' . substr($application->customer->aadhaar_number, -4) }}
                            @else
                                —
                            @endif
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Employment Type</span>
                        <span class="font-bold text-slate-800">{{ $application->customer->employment_type ?? 'Salaried' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Monthly Income</span>
                        <span class="font-bold text-slate-800">
                            {{ $application->customer?->monthly_income ? '₹' . number_format($application->customer->monthly_income) : '—' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">City / Location</span>
                        <span class="font-bold text-slate-800">{{ $application->customer->city ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Sourcing Partner</span>
                        <span class="font-bold text-sky-600">
                            {{ $application->partner ? ($application->partner->partner_code . ' • ' . $application->partner->company_name) : 'Direct Inbound' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Document Verification Workbench -->
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                            <i data-lucide="file-check" class="w-4 h-4 text-amber-500"></i>
                            Document Verification Checklist
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">Validate submitted documents against KYC compliance guidelines</p>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">
                        {{ $application->documents->count() }} Attached
                    </span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($application->documents as $doc)
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                    <i data-lucide="file" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900">{{ $doc->document_name }}</div>
                                    <div class="text-[11px] text-slate-400">
                                        Type: <strong class="text-slate-600">{{ $doc->document_type }}</strong> &bull; Uploaded {{ $doc->created_at->format('d M Y') }}
                                    </div>
                                    @if($doc->verification_status === 'Rejected' && $doc->rejection_reason)
                                        <div class="text-[11px] text-rose-600 font-medium mt-1">
                                            Rejection reason: {{ $doc->rejection_reason }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2 self-end sm:self-center">
                                @php
                                    $docBadge = match($doc->verification_status) {
                                        'Verified', 'Approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        default => 'bg-amber-50 text-amber-700 border-amber-200'
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $docBadge }}">
                                    {{ $doc->verification_status ?? 'Pending' }}
                                </span>

                                <!-- Secure View Link -->
                                <a href="{{ route('documents.view', ['type' => 'application', 'id' => $doc->id]) }}" target="_blank"
                                   class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition" title="View Document">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                </a>

                                <!-- Verification Actions -->
                                @if($doc->verification_status !== 'Verified' && $doc->verification_status !== 'Approved')
                                    <form action="{{ route('employee.documents.verify', $doc->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition">
                                            Approve
                                        </button>
                                    </form>
                                @endif

                                @if($doc->verification_status !== 'Rejected')
                                    <button type="button"
                                            @click="openRejectModal({{ json_encode($doc) }})"
                                            class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-[11px] font-bold transition">
                                        Reject
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 text-xs">
                            No documents uploaded for this application yet.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Case Notes Thread -->
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="message-square" class="w-4 h-4 text-purple-600"></i>
                    Internal Underwriting Discussion Notes
                </h2>

                <div class="space-y-3">
                    @forelse($application->notes as $n)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-xs space-y-1">
                            <div class="flex items-center justify-between text-slate-500 text-[11px]">
                                <span class="font-bold text-slate-800">{{ $n->user->name ?? 'Staff' }}</span>
                                <span>{{ $n->created_at->format('d M Y, h:i A') }}</span>
                            </div>
                            <p class="text-slate-700 font-normal leading-relaxed">{{ $n->note }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">No internal case notes logged yet.</p>
                    @endforelse
                </div>

                <!-- Add Note Form -->
                <form action="{{ route('employee.applications.note', $application->id) }}" method="POST" class="pt-2">
                    @csrf
                    <div class="space-y-2">
                        <textarea name="note" rows="2" required placeholder="Add confidential credit or verification observation..."
                                  class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none"></textarea>
                        <div class="text-right">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                                Post Internal Note
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>

        <!-- Column 3: Stage Progression & Audit Timeline -->
        <div class="space-y-6">

            <!-- Stage Progression Decision Card -->
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="git-pull-request" class="w-4 h-4 text-[#F4511E]"></i>
                    Application Stage Decision
                </h2>

                <form action="{{ route('employee.applications.status', $application->id) }}" method="POST" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Update Stage To <span class="text-rose-500">*</span>
                        </label>
                        <select name="status" x-model="selectedStage" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 font-bold bg-white">
                            <option value="Submitted">Submitted (Initial Review)</option>
                            <option value="Documents Pending">Documents Pending from Customer</option>
                            <option value="Under Verification">Under Verification & Field KYC</option>
                            <option value="Underwriter Review">Underwriter Credit Assessment</option>
                            <option value="Queries Raised">Queries Raised with Partner / Borrower</option>
                            <option value="Recommended for Sanction">Recommended for Sanction</option>
                            <option value="Sanctioned">Sanction Approved</option>
                            <option value="Rejected">Reject Application</option>
                        </select>
                    </div>

                    <!-- Financial Policy Notice -->
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200/70 text-[11px] text-amber-900 space-y-1">
                        <div class="font-bold flex items-center gap-1">
                            <i data-lucide="shield-alert" class="w-3.5 h-3.5 text-amber-600"></i>
                            Financial Governance Rule:
                        </div>
                        <p class="text-slate-600">
                            Loan Disbursement and Commission Generation are dual-control operations executed strictly by the Finance Department.
                        </p>
                    </div>

                    <!-- Sanction Details (Visible when Sanctioned is selected) -->
                    <div x-show="selectedStage === 'Sanctioned'" class="space-y-3 p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200/70">
                        <div class="font-bold text-emerald-900 text-xs">Sanction Terms</div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Sanctioned Amount (₹)</label>
                            <input type="number" name="sanctioned_amount" value="{{ $application->sanctioned_amount ?? $application->requested_amount }}"
                                   class="w-full px-2.5 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Interest Rate (%)</label>
                                <input type="number" step="0.01" name="interest_rate" value="{{ $application->interest_rate ?? 10.5 }}"
                                       class="w-full px-2.5 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Tenure (Months)</label>
                                <input type="number" name="tenure_months" value="{{ $application->tenure_months ?? 60 }}"
                                       class="w-full px-2.5 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                            </div>
                        </div>
                    </div>

                    <!-- Mandatory Remarks -->
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Underwriting Observations / Remarks
                        </label>
                        <textarea name="remarks" rows="3" placeholder="Enter reason for stage progression or requirements..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none"></textarea>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-2xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-black text-xs shadow-md transition">
                        Update Application Stage
                    </button>
                </form>
            </div>

            <!-- Stage History Audit Trail -->
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="history" class="w-4 h-4 text-slate-600"></i>
                    Stage Audit Trail
                </h2>

                <div class="space-y-3">
                    @forelse($application->statusHistory as $hist)
                        <div class="relative pl-4 border-l-2 border-slate-200 text-xs pb-3 last:pb-0">
                            <div class="absolute -left-[5px] top-0 w-2 h-2 rounded-full bg-slate-400"></div>
                            <div class="font-bold text-slate-800">
                                {{ $hist->from_status ?? 'Initial' }} &rarr; <span class="text-sky-600">{{ $hist->to_status }}</span>
                            </div>
                            <div class="text-[10px] text-slate-400 mt-0.5">
                                {{ $hist->created_at->format('d M Y, h:i A') }}
                            </div>
                            @if($hist->remarks)
                                <p class="text-[11px] text-slate-600 mt-1 italic">"{{ $hist->remarks }}"</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">No prior stage changes recorded.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

    <!-- DOCUMENT REJECTION MODAL -->
    <div x-show="rejectModalOpen" 
         x-transition
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        <div @click.away="rejectModalOpen = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 bg-rose-600 text-white flex items-center justify-between">
                <h3 class="text-sm font-extrabold flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    Reject Document & Request Re-upload
                </h3>
                <button type="button" @click="rejectModalOpen = false" class="text-rose-100 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form :action="'{{ url('employee/documents') }}/' + (activeDoc ? activeDoc.id : '') + '/verify'" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="status" value="Rejected">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                        Mandatory Rejection Reason <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="rejection_reason" x-model="rejectionReason" required rows="3"
                              placeholder="Explain why this document was rejected (e.g., blurred copy, mismatched name, expired document)..."
                              class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" @click="rejectModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700">
                        Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
