@extends('layouts.portal')

@section('portal_title', 'Application #' . $application->application_no . ' - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="space-y-6" x-data="{ uploadDocModal: false, activeDocId: null, activeDocName: '' }">

    <!-- Header & Status Bar -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
        <div>
            <a href="{{ route('partner.applications') }}" class="text-xs font-bold text-[#064A78] hover:underline flex items-center gap-1 mb-1">
                ← Back to My Applications
            </a>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ $application->application_no }}</h1>
                <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider
                    @if($application->status === 'Disbursed') bg-emerald-100 text-emerald-800
                    @elseif($application->status === 'Sanctioned') bg-teal-100 text-teal-800
                    @elseif($application->status === 'Query Raised') bg-amber-100 text-amber-800
                    @elseif($application->status === 'Rejected') bg-rose-100 text-rose-800
                    @elseif($application->status === 'Draft') bg-slate-100 text-slate-800 border border-slate-300
                    @else bg-sky-100 text-sky-800 @endif">
                    {{ $application->status }}
                </span>
            </div>
            <p class="text-xs text-slate-400 font-mono mt-1">Customer: <strong class="text-slate-800">{{ $application->customer->user->name ?? 'N/A' }}</strong> &bull; Sourced by Partner &bull; {{ $application->submitted_at?->format('d M Y, h:i A') ?? $application->created_at->format('d M Y') }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @if($application->status === 'Draft')
                <form action="{{ route('partner.applications.submit', $application->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-6 py-3 rounded-2xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-extrabold text-xs uppercase tracking-wider shadow-lg transition flex items-center gap-2">
                        🚀 Submit Application for Processing
                    </button>
                </form>
            @elseif($application->status === 'Query Raised')
                <a href="#query-section" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-xs uppercase tracking-wider shadow-sm transition">
                    ⚠️ Reply to Active Query
                </a>
            @endif
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600"></i>
                <span>{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-600"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif

    <!-- Visual Application Lifecycle Timeline -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
        <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
            <i data-lucide="git-commit" class="w-4 h-4 text-[#F4511E]"></i> Application Progress Lifecycle
        </h3>

        @php
            $statuses = ['Draft', 'Submitted', 'Under Verification', 'Query Raised', 'Sanctioned', 'Disbursed'];
            $currentStatusIndex = array_search($application->status, $statuses);
            if ($currentStatusIndex === false) $currentStatusIndex = 0;
            if ($application->status === 'Disbursed') $currentStatusIndex = 5;
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 pt-2">
            @foreach($statuses as $index => $st)
                @php
                    $isPassed = $index <= $currentStatusIndex && $application->status !== 'Rejected';
                    $isCurrent = $st === $application->status;
                @endphp
                <div class="p-3 rounded-2xl border text-center transition
                    @if($isCurrent) bg-[#06345B] text-white border-[#06345B] shadow-md
                    @elseif($isPassed) bg-emerald-50 text-emerald-800 border-emerald-200 font-bold
                    @else bg-slate-50 text-slate-400 border-slate-100 opacity-60 @endif">
                    <div class="w-6 h-6 mx-auto rounded-full flex items-center justify-center mb-1 text-xs font-black
                        @if($isCurrent) bg-[#F4511E] text-white
                        @elseif($isPassed) bg-emerald-600 text-white
                        @else bg-slate-200 text-slate-500 @endif">
                        {{ $index + 1 }}
                    </div>
                    <span class="text-[10px] font-extrabold block uppercase tracking-wider">{{ $st }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Loan & Customer Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px]">Applicant & Phone</span>
            <div class="text-base font-black text-slate-900 mt-1">{{ $application->customer->user->name ?? 'N/A' }}</div>
            <span class="text-slate-500 block text-[11px] font-bold">{{ $application->customer->user->phone ?? '' }}</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px]">Requested Loan Amount</span>
            <div class="text-2xl font-black text-slate-900 mt-1">₹{{ number_format($application->requested_amount) }}</div>
            <span class="text-slate-400 mt-1 block text-[11px]">Tenure: {{ $application->tenure_months }} Months</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px]">Category & Scheme</span>
            <div class="text-base font-black text-sky-700 mt-1">{{ $application->category->name ?? 'Loan Category' }}</div>
            <span class="text-slate-500 block text-[11px] mt-0.5">{{ $application->product->name ?? 'General Scheme' }}</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-emerald-200 bg-emerald-50/30 shadow-xs">
            <span class="text-emerald-700 font-bold uppercase tracking-wider block text-[10px]">Disbursed Amount</span>
            <div class="text-2xl font-black text-emerald-600 mt-1">
                {{ $application->disbursed_amount ? '₹'.number_format($application->disbursed_amount) : 'Processing' }}
            </div>
            @if($application->commission)
                <span class="text-emerald-800 font-bold block text-[11px] mt-0.5">Partner Comm: ₹{{ number_format($application->commission->partner_commission) }}</span>
            @endif
        </div>
    </div>

    <!-- Loan-Type Specific Details Box (if available) -->
    @if(!empty($application->loan_details))
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-3 text-xs">
            <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2 flex items-center gap-2">
                <i data-lucide="sliders" class="w-4 h-4 text-amber-500"></i> Loan-Type Specific Attributes
            </h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($application->loan_details as $key => $val)
                    @if($val)
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-slate-400 uppercase font-bold text-[10px] block capitalize">{{ str_replace('_', ' ', $key) }}</span>
                            <span class="text-slate-800 font-extrabold text-xs block mt-0.5">{{ is_array($val) ? json_encode($val) : $val }}</span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    <!-- ALL REQUIRED DOCUMENTS INSIDE THE SAME APPLICATION PAGE -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-slate-100 pb-3 gap-2">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="file-check-2" class="w-5 h-5 text-emerald-600"></i> Documents & KYC Checklist
                </h3>
                <p class="text-slate-400 text-xs mt-0.5">Upload all required documents directly inside this application file. All pending documents must be uploaded before submitting.</p>
            </div>
            @if($application->status === 'Draft')
                <div class="px-3 py-1 rounded-xl bg-amber-50 text-amber-800 font-bold text-xs border border-amber-200">
                    Draft Status: Upload pending files & submit
                </div>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-extrabold uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Document Requirement</th>
                        <th class="px-4 py-3">Verification Status</th>
                        <th class="px-4 py-3">Uploaded File</th>
                        <th class="px-4 py-3">Remarks / Rejection Reason</th>
                        <th class="px-4 py-3 text-right">Upload / Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($application->documents as $doc)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-4 py-3.5">
                                <span class="font-extrabold text-slate-900 block">{{ $doc->document_name }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $doc->document_type }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider inline-block
                                    @if($doc->verification_status === 'Verified') bg-emerald-100 text-emerald-800
                                    @elseif($doc->verification_status === 'Uploaded') bg-sky-100 text-sky-800
                                    @elseif($doc->verification_status === 'Rejected') bg-rose-100 text-rose-800
                                    @else bg-amber-100 text-amber-800 @endif">
                                    {{ $doc->verification_status }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                @if($doc->file_path)
                                    <a href="{{ route('documents.application.download', $doc->id) }}" target="_blank" class="text-[#064A78] hover:underline font-bold flex items-center gap-1">
                                        <i data-lucide="file-text" class="w-3.5 h-3.5"></i> View / Download
                                    </a>
                                    <span class="text-[10px] text-slate-400 block">{{ number_format($doc->file_size / 1024, 1) }} KB</span>
                                @else
                                    <span class="text-amber-600 font-bold text-[11px]">⚠️ Pending Upload</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 max-w-xs">
                                @if($doc->rejection_reason)
                                    <span class="text-rose-600 font-bold block text-[11px]">Rejection: {{ $doc->rejection_reason }}</span>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <button type="button" @click="uploadDocModal = true; activeDocId = {{ $doc->id }}; activeDocName = '{{ addslashes($doc->document_name) }}'" 
                                        class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-[#06345B] hover:text-white text-slate-700 font-bold text-xs transition inline-flex items-center gap-1">
                                    <i data-lucide="upload" class="w-3.5 h-3.5"></i> {{ $doc->file_path ? 'Replace File' : 'Upload File' }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400 text-xs">No documents listed.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Query & Communications Thread -->
    <div id="query-section" class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
        <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
            <i data-lucide="message-square" class="w-5 h-5 text-amber-500"></i> Queries & Communication Log
        </h3>

        <div class="space-y-3 max-h-72 overflow-y-auto pr-2">
            @forelse($application->notes as $note)
                <div class="p-4 rounded-2xl border text-xs {{ $note->user_id === Auth::id() ? 'bg-sky-50/60 border-sky-100' : 'bg-slate-50 border-slate-100' }}">
                    <div class="flex justify-between items-center mb-1">
                        <span class="font-black text-slate-900">{{ $note->user->name ?? 'Officer' }}</span>
                        <span class="text-[10px] text-slate-400">{{ $note->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <p class="text-slate-700 whitespace-pre-line">{{ $note->note }}</p>
                </div>
            @empty
                <div class="py-6 text-center text-slate-400 text-xs">No active queries or notes on this application.</div>
            @endforelse
        </div>

        <form action="{{ route('partner.applications.queries.reply', $application->id) }}" method="POST" enctype="multipart/form-data" class="pt-4 border-t border-slate-100 space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">Respond to Query / Provide Clarification</label>
                <textarea name="note" rows="3" required placeholder="Type your response to the underwriting team..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]"></textarea>
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <input type="file" name="attachment" class="text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold uppercase tracking-wider transition shadow-sm">
                    Submit Response
                </button>
            </div>
        </form>
    </div>

    <!-- Document Upload Modal -->
    <div x-show="uploadDocModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4">
        <div @click.away="uploadDocModal = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-sm text-slate-900">Upload Document File</h3>
                <button @click="uploadDocModal = false" class="text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form action="{{ route('partner.applications.documents.upload', $application->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <input type="hidden" name="document_id" :value="activeDocId">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Document Category</label>
                    <input type="text" readonly :value="activeDocName" class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 font-bold text-slate-800">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Select File (PDF, JPG, PNG - Max 10MB) *</label>
                    <input type="file" name="file" required class="w-full px-4 py-2 rounded-xl border border-slate-200">
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="uploadDocModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#F4511E] text-white font-extrabold uppercase tracking-wider">Upload File</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
