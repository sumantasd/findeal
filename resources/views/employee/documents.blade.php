@extends('layouts.portal')

@section('portal_title', 'Document Verification Desk - Staff Operations')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Document Verification Desk')

@section('portal_content')
<div class="space-y-6" x-data="{ 
    rejectModalOpen: false, 
    activeDoc: null, 
    rejectionReason: '',
    openRejectModal(doc) {
        this.activeDoc = doc;
        this.rejectionReason = '';
        this.rejectModalOpen = true;
    }
}">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Document Verification Desk</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Audit borrower KYC documents, income proofs, and bank statements for credit authenticity.</p>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-amber-50 text-amber-700 text-xs font-bold border border-amber-200">
                Pending Verification: <strong class="text-amber-900">{{ $statusCounts['Pending'] }}</strong>
            </span>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1" style="scrollbar-width: thin;">
        @php
            $tabs = [
                '' => ['label' => 'All Documents', 'count' => $statusCounts['all']],
                'Pending' => ['label' => 'Awaiting Review', 'count' => $statusCounts['Pending']],
                'Verified' => ['label' => 'Verified & Approved', 'count' => $statusCounts['Verified']],
                'Rejected' => ['label' => 'Rejected Proofs', 'count' => $statusCounts['Rejected']],
            ];
            $currentStatus = request('status', '');
        @endphp

        @foreach($tabs as $k => $meta)
            <a href="{{ route('employee.documents', array_merge(request()->query(), ['status' => $k, 'page' => 1])) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap flex items-center gap-2 {{ $currentStatus === $k ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
                <span>{{ $meta['label'] }}</span>
                <span class="px-1.5 py-0.2 rounded-md text-[10px] {{ $currentStatus === $k ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $meta['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-xs">
        <form method="GET" action="{{ route('employee.documents') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <div class="sm:col-span-3 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by document name, application #, or borrower..."
                       class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#F4511E]/20">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center justify-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Search
                </button>
                @if(request()->hasAny(['search', 'status', 'type']))
                    <a href="{{ route('employee.documents') }}" class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition" title="Clear Filters">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Documents Workbench Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th>Document Details</th>
                        <th>Loan Case</th>
                        <th>Borrower Info</th>
                        <th>Upload Timestamp</th>
                        <th>Status</th>
                        <th class="text-right">Verification Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $doc)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td>
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                        <i data-lucide="file-text" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $doc->document_name }}</div>
                                        <div class="text-[11px] text-sky-600 font-semibold">{{ $doc->document_type }}</div>
                                        @if($doc->verification_status === 'Rejected' && $doc->rejection_reason)
                                            <div class="text-[10.5px] text-rose-600 font-medium mt-1">
                                                Reason: {{ $doc->rejection_reason }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($doc->application)
                                    <a href="{{ route('employee.applications.show', $doc->application->id) }}" class="font-extrabold text-slate-900 hover:text-sky-600">
                                        #{{ $doc->application->application_no }}
                                    </a>
                                    <div class="text-[11px] text-slate-500">{{ $doc->application->product->name ?? 'Loan Product' }}</div>
                                @else
                                    <span class="text-slate-400 italic">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                <div class="font-bold text-slate-800">
                                    {{ $doc->application?->customer?->user?->name ?? 'Customer' }}
                                </div>
                                <div class="text-[11px] text-slate-400">
                                    {{ $doc->application?->customer?->user?->phone ?? '—' }}
                                </div>
                            </td>
                            <td>
                                <div class="text-xs font-medium text-slate-700">{{ $doc->created_at->format('d M Y') }}</div>
                                <div class="text-[10px] text-slate-400">{{ $doc->created_at->format('h:i A') }}</div>
                            </td>
                            <td>
                                @php
                                    $vColor = match($doc->verification_status) {
                                        'Verified', 'Approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        default => 'bg-amber-50 text-amber-700 border-amber-200'
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $vColor }}">
                                    {{ $doc->verification_status ?? 'Pending' }}
                                </span>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- Secure Inline Preview -->
                                    <a href="{{ route('documents.view', ['type' => 'application', 'id' => $doc->id]) }}" target="_blank"
                                       class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1" title="View Document">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i> Inspect
                                    </a>

                                    @if($doc->verification_status !== 'Verified' && $doc->verification_status !== 'Approved')
                                        <form action="{{ route('employee.documents.verify', $doc->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="Approved">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs">
                                                Approve
                                            </button>
                                        </form>
                                    @endif

                                    @if($doc->verification_status !== 'Rejected')
                                        <button type="button" @click="openRejectModal({{ json_encode($doc) }})"
                                                class="px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition">
                                            Reject
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <i data-lucide="file-check-2" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                <p class="text-xs font-bold text-slate-600">No documents found matching criteria</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Documents uploaded by customers on your assigned applications will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($documents->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $documents->links() }}
            </div>
        @endif
    </div>

    <!-- REJECTION MODAL -->
    <div x-show="rejectModalOpen" 
         x-transition
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        <div @click.away="rejectModalOpen = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 bg-rose-600 text-white flex items-center justify-between">
                <h3 class="text-sm font-extrabold flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    Reject Document & Prompt Re-upload
                </h3>
                <button type="button" @click="rejectModalOpen = false" class="text-rose-100 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form :action="'{{ url('employee/documents') }}/' + (activeDoc ? activeDoc.id : '') + '/verify'" method="POST" class="p-6 space-y-4 text-xs">
                @csrf
                <input type="hidden" name="status" value="Rejected">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">
                        Mandatory Rejection Reason <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="rejection_reason" x-model="rejectionReason" required rows="3"
                              placeholder="Please specify reason (e.g. Incomplete statement, expired validity, blurred scan)..."
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" @click="rejectModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white font-bold hover:bg-rose-700">
                        Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

