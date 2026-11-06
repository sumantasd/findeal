@extends('layouts.portal')

@section('portal_title', 'Application #' . $application->application_no . ' — FINDEAL')
@section('page_title', 'Application Milestone Tracking')

@section('portal_content')
<div class="space-y-8">

    <!-- Top Breadcrumbs & Reference Hero Card -->
    <div class="bg-gradient-to-r from-[#06345B] to-[#064A78] text-white p-6 sm:p-8 rounded-3xl shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 mb-2 text-xs text-slate-300">
                <a href="{{ route('customer.dashboard') }}" class="hover:text-white font-medium">Dashboard</a>
                <span>/</span>
                <a href="{{ route('customer.applications.index') }}" class="hover:text-white font-medium">My Applications</a>
                <span>/</span>
                <span class="text-[#F4511E] font-bold">#{{ $application->application_no }}</span>
            </div>

            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl sm:text-3xl font-black text-white">#{{ $application->application_no }}</h1>
                @php
                    $badgeClass = match($application->status) {
                        'Draft' => 'bg-slate-800 text-slate-200 border-slate-700',
                        'Submitted', 'Under Review', 'Processing', 'Documents Received' => 'bg-amber-400 text-amber-950 font-black',
                        'Query Raised', 'Query', 'Action Required' => 'bg-rose-500 text-white font-black',
                        'Sanctioned', 'Approved' => 'bg-blue-400 text-blue-950 font-black',
                        'Disbursed' => 'bg-emerald-400 text-emerald-950 font-black',
                        'Rejected' => 'bg-rose-600 text-white font-black',
                        default => 'bg-slate-700 text-slate-200',
                    };
                @endphp
                <span class="px-3 py-1 rounded-full text-xs uppercase tracking-wider font-extrabold {{ $badgeClass }}">
                    {{ $application->status }}
                </span>
            </div>

            <p class="text-slate-200 text-xs sm:text-sm mt-2 font-medium">
                {{ $application->category?->name ?? 'Loan' }} &bull; Lender: <strong class="text-white font-bold">{{ $application->lender?->name ?? 'Under Allocation' }}</strong>
                &bull; Requested: <strong class="text-white font-black">₹{{ number_format($application->requested_amount) }}</strong>
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('customer.documents', ['application_id' => $application->id]) }}" 
               class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/20 backdrop-blur-md transition flex items-center gap-2">
                <i data-lucide="file-check" class="w-4 h-4"></i> Upload Documents
            </a>
            @if($application->status === 'Draft')
                <a href="{{ route('customer.apply', ['draft_id' => $application->id]) }}" 
                   class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E64A19] text-white text-xs font-black uppercase tracking-wider transition flex items-center gap-2 shadow-xs">
                    <i data-lucide="edit" class="w-4 h-4"></i> Continue Draft
                </a>
            @endif
        </div>
    </div>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- ======================================================== -->
    <!-- 1. ACTIVE QUERY RESPONSE SECTION (IF QUERY RAISED)       -->
    <!-- ======================================================== -->
    @if($hasActiveQuery)
        <div class="bg-rose-50 border border-rose-200 rounded-3xl p-6 sm:p-7 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0 font-bold">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-base font-black text-rose-950">Action Required: Clarification / Documents Needed</h3>
                    <p class="text-xs text-rose-800 mt-1">Our credit verification team has requested additional information or updated documents for this application.</p>
                    @if($application->remarks)
                        <div class="mt-3 p-3.5 bg-white/80 rounded-xl border border-rose-200 text-xs font-semibold text-rose-900">
                            <strong>Underwriter Remarks:</strong> {{ $application->remarks }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Response Form -->
            <form action="{{ route('customer.applications.respond-query', $application->id) }}" method="POST" enctype="multipart/form-data" class="pt-3 border-t border-rose-200/80 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-extrabold text-rose-900 uppercase mb-1.5">Your Response / Explanation</label>
                    <textarea name="response_message" rows="3" required placeholder="Type your reply to the underwriter query..."
                              class="w-full px-4 py-3 rounded-xl border border-rose-300 text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#06345B] bg-white"></textarea>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-rose-900 uppercase mb-1">Attach Supporting Document (Optional)</label>
                        <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" class="text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#06345B] file:text-white">
                    </div>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs uppercase tracking-wider shadow-xs transition">
                        Submit Response
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- ======================================================== -->
    <!-- 2. APPLICATION MILESTONE TIMELINE                        -->
    <!-- ======================================================== -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-6">
        <div>
            <h2 class="text-lg font-black text-[#172B45] tracking-tight">Application Progress Timeline</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Real-time status milestones recorded directly from credit underwriting desk</p>
        </div>

        @php
            // Defined Stage Pipeline
            $stages = [
                ['name' => 'Created', 'desc' => 'File initialized', 'date' => $application->created_at],
                ['name' => 'Submitted', 'desc' => 'Received by underwriting', 'date' => $application->submitted_at],
                ['name' => 'Verification', 'desc' => 'Document & credit audit', 'date' => $application->submitted_at ? $application->submitted_at->copy()->addHours(6) : null],
                ['name' => 'Sanctioned', 'desc' => 'Lender approval letter', 'date' => $application->sanctioned_at],
                ['name' => 'Disbursed', 'desc' => 'Bank loan payout', 'date' => $application->disbursed_at],
            ];

            $statusRank = match($application->status) {
                'Draft' => 0,
                'Submitted' => 1,
                'Under Review', 'Processing', 'Documents Received', 'Query Raised', 'Query' => 2,
                'Sanctioned', 'Approved' => 3,
                'Disbursed' => 4,
                default => 1,
            };
        @endphp

        <!-- Visual Milestone Bar -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 pt-2">
            @foreach($stages as $idx => $stg)
                @php
                    $isCompleted = $statusRank >= $idx && $application->status !== 'Draft';
                    $isCurrent = $statusRank === $idx;
                @endphp
                <div class="p-4 rounded-2xl border transition-all flex flex-col justify-between
                     {{ $isCurrent ? 'bg-blue-50/60 border-[#064A78] shadow-2xs' : ($isCompleted ? 'bg-emerald-50/60 border-emerald-300' : 'bg-slate-50 border-slate-200 opacity-60') }}">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-black uppercase {{ $isCompleted ? 'text-emerald-700' : ($isCurrent ? 'text-[#064A78]' : 'text-slate-400') }}">
                            Stage {{ $idx + 1 }}
                        </span>
                        <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-black
                             {{ $isCompleted ? 'bg-emerald-600 text-white' : ($isCurrent ? 'bg-[#06345B] text-white' : 'bg-slate-200 text-slate-500') }}">
                            @if($isCompleted)
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            @else
                                <span>{{ $idx + 1 }}</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-xs text-[#172B45]">{{ $stg['name'] }}</h4>
                        <p class="text-[10px] text-slate-500 mt-0.5">{{ $stg['desc'] }}</p>
                    </div>
                    <div class="mt-2 pt-2 border-t border-slate-200/60 text-[10px] font-bold text-slate-500">
                        {{ $stg['date'] ? \Carbon\Carbon::parse($stg['date'])->format('d M, Y') : 'Pending' }}
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Actual Status Transition History Log -->
        @if($statusHistories->isNotEmpty())
            <div class="pt-6 border-t border-slate-100">
                <h3 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-4">Official Audit Trail & Milestones</h3>
                <div class="space-y-3">
                    @foreach($statusHistories as $hist)
                        <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                </div>
                                <div>
                                    <span class="font-black text-xs text-[#172B45]">{{ $hist->new_status }}</span>
                                    @if($hist->change_reason)
                                        <p class="text-[11px] text-slate-600 mt-0.5">{{ $hist->change_reason }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right text-[11px] text-slate-400 font-semibold self-end sm:self-auto">
                                {{ $hist->created_at->format('d M, Y h:i A') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- ======================================================== -->
    <!-- 3. DETAILED APPLICATION BREAKDOWN & SANCTION / DISBURSAL -->
    <!-- ======================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Application Parameters -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-2xs space-y-6">
            <h3 class="text-base font-black text-[#172B45]">Loan Parameters</h3>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-100">
                    <span class="block text-[10px] text-slate-400 uppercase font-bold">Category</span>
                    <span class="font-extrabold text-[#172B45]">{{ $application->category?->name ?? 'N/A' }}</span>
                </div>
                <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-100">
                    <span class="block text-[10px] text-slate-400 uppercase font-bold">Product</span>
                    <span class="font-extrabold text-[#172B45]">{{ $application->product?->name ?? 'Standard Allocation' }}</span>
                </div>
                <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-100">
                    <span class="block text-[10px] text-slate-400 uppercase font-bold">Requested Amount</span>
                    <span class="font-black text-base text-[#06345B]">₹{{ number_format($application->requested_amount) }}</span>
                </div>
                <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-100">
                    <span class="block text-[10px] text-slate-400 uppercase font-bold">Tenure</span>
                    <span class="font-bold text-slate-800">{{ $application->tenure_months ? $application->tenure_months . ' Months' : 'N/A' }}</span>
                </div>
                <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-100">
                    <span class="block text-[10px] text-slate-400 uppercase font-bold">Sanctioned Amount</span>
                    <span class="font-black text-base text-emerald-700">₹{{ number_format($application->sanctioned_amount) }}</span>
                </div>
                <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-100">
                    <span class="block text-[10px] text-slate-400 uppercase font-bold">Disbursed Amount</span>
                    <span class="font-black text-base text-indigo-700">₹{{ number_format($application->disbursed_amount) }}</span>
                </div>
            </div>

            <!-- Sanction Summary if present -->
            @if($application->sanction)
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black text-emerald-900 uppercase">Sanction Letter Approved</span>
                        <span class="text-xs font-bold text-emerald-700">Ref: {{ $application->sanction->sanction_letter_no }}</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 text-xs text-emerald-950 pt-2 border-t border-emerald-200">
                        <div>
                            <span class="block text-[10px] text-emerald-700 font-bold uppercase">Interest Rate</span>
                            <span class="font-black">{{ $application->sanction->interest_rate }}% p.a.</span>
                        </div>
                        <div>
                            <span class="block text-[10px] text-emerald-700 font-bold uppercase">Sanction Date</span>
                            <span class="font-bold">{{ $application->sanction->sanction_date }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] text-emerald-700 font-bold uppercase">Validity</span>
                            <span class="font-bold">{{ $application->sanction->valid_till ?? '90 Days' }}</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Disbursement Tranches if present -->
            @if($application->disbursements->isNotEmpty())
                <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200 space-y-3">
                    <span class="text-xs font-black text-indigo-900 uppercase">Disbursement Tranches</span>
                    <div class="space-y-2">
                        @foreach($application->disbursements as $tranche)
                            <div class="p-2.5 rounded-xl bg-white border border-indigo-100 flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-black text-indigo-950">Tranche #{{ $tranche->tranche_no }}: ₹{{ number_format($tranche->disbursed_amount) }}</span>
                                    <span class="text-[10px] text-slate-400 block">Ref: {{ $tranche->disbursement_no }} &bull; Date: {{ $tranche->disbursement_date }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase bg-emerald-100 text-emerald-800">
                                    {{ $tranche->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Associated Documents Box -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-2xs space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-black text-[#172B45] uppercase tracking-wider">Application Documents</h3>
                <span class="text-xs text-slate-400 font-bold">{{ $application->documents->count() }} Files</span>
            </div>

            @if($application->documents->isEmpty())
                <div class="py-8 text-center text-slate-400 text-xs">
                    No documents uploaded specifically for this application.
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach($application->documents as $doc)
                        <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-200/80 space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#172B45] truncate">{{ $doc->document_type }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase
                                    {{ $doc->verification_status === 'Verified' ? 'bg-emerald-100 text-emerald-800' : ($doc->verification_status === 'Rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $doc->verification_status }}
                                </span>
                            </div>
                            <p class="text-[10px] text-slate-400 truncate">{{ $doc->document_name }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            <a href="{{ route('customer.documents') }}" class="w-full py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center justify-center gap-1.5 transition">
                <i data-lucide="folder" class="w-4 h-4"></i> Open Document Vault
            </a>
        </div>

    </div>

</div>
@endsection
