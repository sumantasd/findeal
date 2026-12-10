@extends('layouts.portal')

@section('portal_title', 'Loan Application Documents - FINDEAL Admin')
@section('page_title', 'Application Documents & Compliance Repository')

@section('portal_content')
<div x-data="{ 
    previewModal: false,
    rejectModal: false, 
    reuploadModal: false,
    detailsModal: false,
    activeDoc: {
        id: '',
        app_no: '',
        applicant: '',
        doc_type: '',
        doc_name: '',
        file_size: '',
        status: '',
        rejection_reason: '',
        verifier: '',
        verified_at: '',
        uploaded_by: '',
        created_at: '',
        preview_url: '',
        download_url: '',
        preview_type: 'pdf',
        file_extension: 'pdf',
        zoom: 100,
        page: 1,
        totalPages: 3,
        fitMode: 'fit-width'
    },
    openPreview(doc) {
        this.activeDoc = {
            id: doc.id,
            app_no: doc.app_no || 'APP-' + doc.application_id,
            applicant: doc.applicant || 'Borrower',
            doc_type: doc.doc_type || 'Document',
            doc_name: doc.doc_name || 'File',
            file_size: doc.file_size || 'Standard Size',
            status: doc.status || 'Pending',
            rejection_reason: doc.rejection_reason || '',
            verifier: doc.verifier || 'Unverified',
            verified_at: doc.verified_at || 'Pending',
            uploaded_by: doc.uploaded_by || 'Direct Applicant',
            created_at: doc.created_at || 'Recent',
            preview_url: '{{ url('/documents/application') }}/' + doc.id + '/preview',
            download_url: '{{ url('/documents/application') }}/' + doc.id,
            zoom: 100,
            page: 1,
            totalPages: (doc.doc_name && doc.doc_name.toLowerCase().endsWith('.pdf')) ? 3 : 1,
            fitMode: 'fit-width'
        };

        const ext = (this.activeDoc.doc_name || '').split('.').pop().toLowerCase();
        this.activeDoc.file_extension = ext;

        if (['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(ext)) {
            this.activeDoc.preview_type = 'image';
        } else if (ext === 'pdf') {
            this.activeDoc.preview_type = 'pdf';
        } else {
            this.activeDoc.preview_type = 'unsupported';
        }

        this.previewModal = true;
    },
    openReject(doc) { 
        this.activeDoc = { ...doc }; 
        this.rejectModal = true; 
    },
    openReupload(doc) {
        this.activeDoc = { ...doc };
        this.reuploadModal = true;
    },
    openDetails(doc) {
        this.activeDoc = { ...doc };
        this.detailsModal = true;
    },
    zoomIn() {
        if (this.activeDoc.zoom < 250) this.activeDoc.zoom += 25;
    },
    zoomOut() {
        if (this.activeDoc.zoom > 50) this.activeDoc.zoom -= 25;
    },
    resetZoom() {
        this.activeDoc.zoom = 100;
        this.activeDoc.fitMode = 'fit-width';
    },
    fitPage() {
        this.activeDoc.zoom = 85;
        this.activeDoc.fitMode = 'fit-page';
    },
    prevPage() {
        if (this.activeDoc.page > 1) this.activeDoc.page--;
    },
    nextPage() {
        if (this.activeDoc.page < this.activeDoc.totalPages) this.activeDoc.page++;
    }
}" class="space-y-6">

    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold mb-2">
                <span class="w-2 h-2 rounded-full bg-[#06345B] animate-pulse"></span>
                Document Compliance &bull; Underwriting Repository
            </div>
            <h2 class="text-2xl font-black text-[#172B45] tracking-tight">Loan Documents Desk</h2>
            <p class="text-xs text-slate-500 font-medium mt-1">Audit borrower identity documents, proof of income, bank statements, and collateral records with full cryptographic preview and verification trails.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.loans.verification') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                <i data-lucide="check-square" class="w-4 h-4 text-[#06345B]"></i> Verification Queue
            </a>
            <a href="{{ route('admin.applications') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                <i data-lucide="layers" class="w-4 h-4 text-[#F4511E]"></i> All Applications
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Uploads</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1">{{ number_format($totalDocs) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Central vault files</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-[#06345B] flex items-center justify-center">
                <i data-lucide="folder" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Approved & Verified</p>
                <h3 class="text-2xl font-black text-emerald-700 mt-1">{{ number_format($approvedDocs) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Cleared compliance</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pending Review</p>
                <h3 class="text-2xl font-black text-[#F4511E] mt-1">{{ number_format($pendingDocs) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Awaiting audit</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Re-upload Requested</p>
                <h3 class="text-2xl font-black text-amber-700 mt-1">{{ number_format($reuploadDocs ?? 0) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Awaiting borrower</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Rejected / Deficient</p>
                <h3 class="text-2xl font-black text-rose-700 mt-1">{{ number_format($rejectedDocs) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Discrepancy found</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <i data-lucide="x-octagon" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Multi-criteria Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
        <form action="{{ route('admin.loans.documents') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                    <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search App Ref, borrower, file name..." 
                           class="w-full text-xs pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                </div>
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Verification Statuses</option>
                    <option value="Pending" {{ $selectedStatus === 'Pending' ? 'selected' : '' }}>Pending Review</option>
                    <option value="Approved" {{ $selectedStatus === 'Approved' ? 'selected' : '' }}>Approved / Verified</option>
                    <option value="Re-upload Requested" {{ $selectedStatus === 'Re-upload Requested' ? 'selected' : '' }}>Re-upload Requested</option>
                    <option value="Rejected" {{ $selectedStatus === 'Rejected' ? 'selected' : '' }}>Rejected / Deficient</option>
                </select>
            </div>
            <div>
                <select name="document_type" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Document Types</option>
                    @foreach($distinctTypes as $type)
                        <option value="{{ $type }}" {{ $selectedType === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1 flex items-center justify-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Filter
                </button>
                @if($searchQuery || $selectedStatus || $selectedType)
                    <a href="{{ route('admin.loans.documents') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition" title="Clear Filters">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Documents Repository Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Document Details</th>
                        <th class="p-4">Application Ref</th>
                        <th class="p-4">Borrower Name</th>
                        <th class="p-4">Type & Category</th>
                        <th class="p-4">Verification Status</th>
                        <th class="p-4">Verified By</th>
                        <th class="p-4 text-right">Document Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($documents as $doc)
                    @php
                        $ext = strtolower(pathinfo($doc->document_name ?: $doc->file_path, PATHINFO_EXTENSION));
                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                        $isPdf = $ext === 'pdf';
                        $applicantName = $doc->application?->customer?->user?->name ?? 'Borrower';
                        $appNo = $doc->application?->application_no ?? ('APP-' . $doc->application_id);
                        $uploadedBy = $doc->application?->partner ? ($doc->application->partner->company_name ?? 'FINDEAL Partner') : 'Applicant Direct';
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 {{ 
                                    $isPdf ? 'bg-red-50 text-red-600' : 
                                    ($isImage ? 'bg-blue-50 text-[#06345B]' : 'bg-amber-50 text-amber-700') 
                                }}">
                                    @if($isPdf)
                                        <i data-lucide="file-text" class="w-5 h-5"></i>
                                    @elseif($isImage)
                                        <i data-lucide="image" class="w-5 h-5"></i>
                                    @else
                                        <i data-lucide="file" class="w-5 h-5"></i>
                                    @endif
                                </div>
                                <div class="truncate max-w-[190px]">
                                    <button type="button" @click="openPreview({
                                        id: '{{ $doc->id }}',
                                        app_no: '{{ $appNo }}',
                                        applicant: '{{ addslashes($applicantName) }}',
                                        doc_type: '{{ addslashes($doc->document_type) }}',
                                        doc_name: '{{ addslashes($doc->document_name ?? basename($doc->file_path)) }}',
                                        file_size: '{{ $doc->file_size ? number_format($doc->file_size / 1024, 1) . ' KB' : 'Standard' }}',
                                        status: '{{ $doc->verification_status }}',
                                        rejection_reason: '{{ addslashes($doc->rejection_reason ?? '') }}',
                                        verifier: '{{ addslashes($doc->verifier?->name ?? 'Unverified') }}',
                                        verified_at: '{{ $doc->verified_at ? \Carbon\Carbon::parse($doc->verified_at)->format('d M Y, h:i A') : 'Pending' }}',
                                        uploaded_by: '{{ addslashes($uploadedBy) }}',
                                        created_at: '{{ $doc->created_at ? $doc->created_at->format('d M Y') : 'N/A' }}'
                                    })" class="font-bold text-[#064A78] hover:underline block truncate text-xs text-left" title="Click to View Document">
                                        {{ $doc->document_name ?? basename($doc->file_path) }}
                                    </button>
                                    <div class="text-[10px] text-slate-400 font-medium mt-0.5">
                                        {{ $doc->file_size ? number_format($doc->file_size / 1024, 1) . ' KB' : 'Standard File' }} &bull; {{ $doc->created_at ? $doc->created_at->format('d M Y') : '' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <a href="{{ route('admin.applications', ['search' => $appNo]) }}" class="font-mono font-bold text-[#064A78] hover:underline flex items-center gap-1.5">
                                <i data-lucide="layers" class="w-3.5 h-3.5 text-slate-400"></i>
                                {{ $appNo }}
                            </a>
                            <div class="text-[10px] text-slate-400 font-medium">{{ $doc->application?->product?->name ?? 'Loan Product' }}</div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <div class="font-bold text-[#172B45]">{{ $applicantName }}</div>
                            <div class="text-[10px] text-slate-400">{{ $doc->application?->customer?->user?->phone ?? 'Direct Client' }}</div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-orange-50 text-[#F4511E] font-bold text-[11px] border border-orange-200">
                                <i data-lucide="tag" class="w-3 h-3"></i>
                                {{ $doc->document_type }}
                            </span>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            @if(in_array($doc->verification_status, ['Approved', 'Verified']))
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i data-lucide="check" class="w-3 h-3"></i> Verified
                                </span>
                            @elseif($doc->verification_status === 'Re-upload Requested')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-50 text-amber-700 border border-amber-200" title="{{ $doc->rejection_reason }}">
                                    <i data-lucide="rotate-ccw" class="w-3 h-3"></i> Re-upload Requested
                                </span>
                            @elseif($doc->verification_status === 'Rejected')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-rose-50 text-rose-700 border border-rose-200" title="{{ $doc->rejection_reason }}">
                                    <i data-lucide="alert-circle" class="w-3 h-3"></i> Rejected
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-slate-100 text-slate-700 border border-slate-200">
                                    <i data-lucide="clock" class="w-3 h-3"></i> Pending Review
                                </span>
                            @endif
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            @if($doc->verifier)
                                <div class="font-bold text-slate-800 text-xs">{{ $doc->verifier->name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $doc->verified_at ? \Carbon\Carbon::parse($doc->verified_at)->format('d M Y') : 'N/A' }}</div>
                            @else
                                <span class="text-slate-400 text-xs italic">Unverified</span>
                            @endif
                        </td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <!-- 5 Explicit Document Actions: View, Download, Approve, Reject, Re-upload -->
                            <div class="inline-flex items-center gap-1.5">
                                <!-- 1. View Document -->
                                <button type="button" @click="openPreview({
                                    id: '{{ $doc->id }}',
                                    app_no: '{{ $appNo }}',
                                    applicant: '{{ addslashes($applicantName) }}',
                                    doc_type: '{{ addslashes($doc->document_type) }}',
                                    doc_name: '{{ addslashes($doc->document_name ?? basename($doc->file_path)) }}',
                                    file_size: '{{ $doc->file_size ? number_format($doc->file_size / 1024, 1) . ' KB' : 'Standard' }}',
                                    status: '{{ $doc->verification_status }}',
                                    rejection_reason: '{{ addslashes($doc->rejection_reason ?? '') }}',
                                    verifier: '{{ addslashes($doc->verifier?->name ?? 'Unverified') }}',
                                    verified_at: '{{ $doc->verified_at ? \Carbon\Carbon::parse($doc->verified_at)->format('d M Y, h:i A') : 'Pending' }}',
                                    uploaded_by: '{{ addslashes($uploadedBy) }}',
                                    created_at: '{{ $doc->created_at ? $doc->created_at->format('d M Y') : 'N/A' }}'
                                })" class="px-2.5 py-1.5 rounded-lg bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition flex items-center gap-1 shadow-2xs" title="View Document">
                                    <i data-lucide="eye" class="w-3.5 h-3.5 text-[#F4511E]"></i>
                                    <span>View</span>
                                </button>

                                <!-- 2. Download Document -->
                                <a href="{{ route('documents.application.download', $doc->id) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1 border border-slate-200" title="Download Document">
                                    <i data-lucide="download" class="w-3.5 h-3.5 text-[#06345B]"></i>
                                    <span>Download</span>
                                </a>

                                <!-- 3. Approve Document -->
                                @if(!in_array($doc->verification_status, ['Approved', 'Verified']))
                                    <form action="{{ route('admin.loans.documents.verify', $doc->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition border border-emerald-200 flex items-center gap-1" title="Approve Document">
                                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                            <span>Approve</span>
                                        </button>
                                    </form>

                                    <!-- 4. Reject Document -->
                                    <button type="button" @click="openReject({
                                        id: '{{ $doc->id }}',
                                        app_no: '{{ $appNo }}',
                                        applicant: '{{ addslashes($applicantName) }}',
                                        doc_type: '{{ addslashes($doc->document_type) }}',
                                        doc_name: '{{ addslashes($doc->document_name ?? basename($doc->file_path)) }}'
                                    })" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition border border-rose-200 flex items-center gap-1" title="Reject Document">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                        <span>Reject</span>
                                    </button>

                                    <!-- 5. Request Re-upload -->
                                    <button type="button" @click="openReupload({
                                        id: '{{ $doc->id }}',
                                        app_no: '{{ $appNo }}',
                                        applicant: '{{ addslashes($applicantName) }}',
                                        doc_type: '{{ addslashes($doc->document_type) }}',
                                        doc_name: '{{ addslashes($doc->document_name ?? basename($doc->file_path)) }}'
                                    })" class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold transition border border-amber-200 flex items-center gap-1" title="Request Re-upload">
                                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                        <span>Re-upload</span>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-slate-400 font-semibold">
                            <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                                <i data-lucide="folder-open" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-700">No application documents found</p>
                            <p class="text-xs text-slate-400 mt-1">Uploaded KYC files and income proofs will appear in this centralized desk.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($documents->hasPages())
        <div class="p-4 border-t border-slate-100 bg-[#F8FAFC]">
            {{ $documents->links() }}
        </div>
        @endif
    </div>

    <!-- DOCUMENT PREVIEW MODAL (Interactive PDF, Image & Fallback Viewer) -->
    <div x-show="previewModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-900/80 backdrop-blur-xs">
        <div @click.away="previewModal = false" class="bg-white w-full max-w-5xl rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[92vh] animate-in fade-in zoom-in-95 duration-150">
            
            <!-- Modal Top Bar -->
            <div class="p-5 border-b border-slate-100 bg-slate-50/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-[#06345B] text-white flex items-center justify-center font-bold flex-shrink-0">
                        <i data-lucide="file-search" class="w-5 h-5 text-[#F4511E]"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-black text-[#172B45] truncate max-w-md" x-text="activeDoc.doc_name"></h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-orange-50 text-[#F4511E] border border-orange-200" x-text="activeDoc.doc_type"></span>
                        </div>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">
                            Application: <span class="font-mono font-bold text-[#06345B]" x-text="activeDoc.app_no"></span> &bull; 
                            Customer: <span class="font-bold text-slate-700" x-text="activeDoc.applicant"></span>
                        </p>
                    </div>
                </div>

                <!-- Preview Controls / Toolbar -->
                <div class="flex items-center gap-2 self-end sm:self-auto">
                    <!-- PDF Controls -->
                    <template x-if="activeDoc.preview_type === 'pdf'">
                        <div class="flex items-center gap-1.5 bg-white p-1 rounded-xl border border-slate-200 shadow-2xs text-xs">
                            <!-- Multi-page navigation -->
                            <button type="button" @click="prevPage" :disabled="activeDoc.page <= 1" class="p-1 rounded-lg hover:bg-slate-100 text-slate-600 disabled:opacity-30 disabled:hover:bg-transparent" title="Previous Page">
                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                            </button>
                            <span class="px-1 text-[11px] font-bold text-slate-700 whitespace-nowrap">
                                Page <span x-text="activeDoc.page"></span> / <span x-text="activeDoc.totalPages"></span>
                            </span>
                            <button type="button" @click="nextPage" :disabled="activeDoc.page >= activeDoc.totalPages" class="p-1 rounded-lg hover:bg-slate-100 text-slate-600 disabled:opacity-30 disabled:hover:bg-transparent" title="Next Page">
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </button>
                            
                            <div class="w-px h-4 bg-slate-200 mx-0.5"></div>

                            <!-- Zoom In / Out -->
                            <button type="button" @click="zoomOut" class="p-1 rounded-lg hover:bg-slate-100 text-slate-600" title="Zoom Out">
                                <i data-lucide="zoom-out" class="w-4 h-4"></i>
                            </button>
                            <span class="text-[11px] font-mono font-bold text-slate-600 px-1" x-text="activeDoc.zoom + '%'"></span>
                            <button type="button" @click="zoomIn" class="p-1 rounded-lg hover:bg-slate-100 text-slate-600" title="Zoom In">
                                <i data-lucide="zoom-in" class="w-4 h-4"></i>
                            </button>

                            <div class="w-px h-4 bg-slate-200 mx-0.5"></div>

                            <!-- Fit to Width / Page -->
                            <button type="button" @click="resetZoom" class="px-2 py-0.5 rounded-lg hover:bg-slate-100 text-slate-600 text-[10px] font-bold" title="Fit to Width">
                                Fit Width
                            </button>
                            <button type="button" @click="fitPage" class="px-2 py-0.5 rounded-lg hover:bg-slate-100 text-slate-600 text-[10px] font-bold" title="Fit to Page">
                                Fit Page
                            </button>
                        </div>
                    </template>

                    <!-- Image Controls -->
                    <template x-if="activeDoc.preview_type === 'image'">
                        <div class="flex items-center gap-1.5 bg-white p-1 rounded-xl border border-slate-200 shadow-2xs text-xs">
                            <button type="button" @click="zoomOut" class="p-1 rounded-lg hover:bg-slate-100 text-slate-600" title="Zoom Out">
                                <i data-lucide="zoom-out" class="w-4 h-4"></i>
                            </button>
                            <span class="text-[11px] font-mono font-bold text-slate-600 px-1" x-text="activeDoc.zoom + '%'"></span>
                            <button type="button" @click="zoomIn" class="p-1 rounded-lg hover:bg-slate-100 text-slate-600" title="Zoom In">
                                <i data-lucide="zoom-in" class="w-4 h-4"></i>
                            </button>
                            <button type="button" @click="resetZoom" class="px-2 py-0.5 rounded-lg hover:bg-slate-100 text-slate-600 text-[10px] font-bold" title="Fit to Screen">
                                Fit Screen
                            </button>
                        </div>
                    </template>

                    <!-- Separate Download Button -->
                    <a :href="activeDoc.download_url" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 border border-slate-200" title="Download Document Separately">
                        <i data-lucide="download" class="w-3.5 h-3.5 text-[#06345B]"></i>
                        <span class="hidden sm:inline">Download</span>
                    </a>

                    <!-- Close Button -->
                    <button type="button" @click="previewModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-200 transition" title="Close Preview">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Preview Canvas & Embedded Viewer -->
            <div class="flex-1 overflow-auto bg-slate-900/95 flex items-center justify-center p-3 relative min-h-[460px]">
                
                <!-- 1. PDF Preview -->
                <template x-if="activeDoc.preview_type === 'pdf'">
                    <div class="w-full h-full flex flex-col items-center justify-center">
                        <iframe :src="activeDoc.preview_url + '#page=' + activeDoc.page + '&zoom=' + activeDoc.zoom" 
                                class="w-full h-[520px] rounded-xl border border-slate-700 shadow-2xl bg-white" 
                                frameborder="0"></iframe>
                    </div>
                </template>

                <!-- 2. Image Preview -->
                <template x-if="activeDoc.preview_type === 'image'">
                    <div class="w-full h-full overflow-auto flex items-center justify-center p-4">
                        <img :src="activeDoc.preview_url" 
                             :style="'transform: scale(' + (activeDoc.zoom / 100) + '); transition: transform 0.2s; max-height: 500px; max-width: 100%;'" 
                             alt="Document Preview" 
                             class="shadow-2xl rounded-lg object-contain">
                    </div>
                </template>

                <!-- 3. Unsupported File Types (DOC, DOCX, XLS, XLSX) -->
                <template x-if="activeDoc.preview_type === 'unsupported'">
                    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-xl max-w-md text-center space-y-4">
                        <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i data-lucide="file-question" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <span class="px-2.5 py-1 rounded text-xs font-mono font-bold uppercase bg-slate-100 text-slate-700" x-text="activeDoc.file_extension.toUpperCase() + ' Document'"></span>
                            <h4 class="text-base font-black text-[#172B45] mt-2">Preview is not available for this file format</h4>
                            <p class="text-xs text-slate-500 font-medium mt-1">Please download the document to view it on your local application.</p>
                        </div>
                        <a :href="activeDoc.download_url" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition shadow-xs w-full">
                            <i data-lucide="download" class="w-4 h-4 text-[#F4511E]"></i>
                            Download Document
                        </a>
                    </div>
                </template>

            </div>

            <!-- Modal Document Information Footer -->
            <div class="p-4 bg-slate-50 border-t border-slate-200 text-xs text-slate-600 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-[11px]">
                    <div>
                        <span class="text-slate-400 font-bold block uppercase text-[10px]">Document Name</span>
                        <span class="font-bold text-[#172B45] truncate block max-w-[180px]" x-text="activeDoc.doc_name"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold block uppercase text-[10px]">Uploaded By</span>
                        <span class="font-semibold text-slate-700" x-text="activeDoc.uploaded_by"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold block uppercase text-[10px]">Upload Date</span>
                        <span class="font-semibold text-slate-700" x-text="activeDoc.created_at"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold block uppercase text-[10px]">Verification Status</span>
                        <span class="font-black uppercase" :class="{
                            'text-emerald-600': activeDoc.status === 'Approved' || activeDoc.status === 'Verified',
                            'text-rose-600': activeDoc.status === 'Rejected',
                            'text-amber-600': activeDoc.status === 'Pending' || activeDoc.status === 'Re-upload Requested'
                        }" x-text="activeDoc.status"></span>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-end md:self-auto">
                    <button type="button" @click="previewModal = false" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition">
                        Close Preview
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Rejection Modal -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="rejectModal = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-200 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <form :action="'{{ url('/admin/loans/documents') }}/' + activeDoc.id + '/reject'" method="POST">
                @csrf
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-rose-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-rose-600 text-white flex items-center justify-center font-bold">
                            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-rose-950">Reject Document</h3>
                            <p class="text-xs text-rose-600 font-medium" x-text="activeDoc.doc_type"></p>
                        </div>
                    </div>
                    <button type="button" @click="rejectModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="p-6 space-y-4 text-xs">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="font-bold text-[#172B45] text-sm" x-text="activeDoc.applicant"></div>
                        <div class="text-slate-500 font-mono text-[11px] mt-0.5">App Ref: <span x-text="activeDoc.app_no"></span></div>
                    </div>

                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Reason for Rejection / Deficiency Notice *</label>
                        <textarea name="rejection_reason" rows="3" required placeholder="Specify why this document is rejected (e.g. illegible scan, name mismatch, expired document, password protected PDF)..."
                                  class="w-full text-xs p-3.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
                    </div>
                </div>
                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2.5 rounded-xl bg-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-300">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs">
                        Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Request Re-upload Modal -->
    <div x-show="reuploadModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="reuploadModal = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-200 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <form :action="'{{ url('/admin/loans/documents') }}/' + activeDoc.id + '/request-reupload'" method="POST">
                @csrf
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-amber-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-amber-500 text-white flex items-center justify-center font-bold">
                            <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-amber-950">Request Re-upload</h3>
                            <p class="text-xs text-amber-600 font-medium" x-text="activeDoc.doc_type"></p>
                        </div>
                    </div>
                    <button type="button" @click="reuploadModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="p-6 space-y-4 text-xs">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="font-bold text-[#172B45] text-sm" x-text="activeDoc.applicant"></div>
                        <div class="text-slate-500 font-mono text-[11px] mt-0.5">App Ref: <span x-text="activeDoc.app_no"></span></div>
                    </div>

                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Re-upload Instructions for Borrower *</label>
                        <textarea name="remarks" rows="3" required placeholder="State specifically what needs to be re-uploaded (e.g. please upload full 6-month statement with bank seal and IFSC header)..."
                                  class="w-full text-xs p-3.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>
                    </div>
                </div>
                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" @click="reuploadModal = false" class="px-4 py-2.5 rounded-xl bg-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-300">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-xs">
                        Send Re-upload Request
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
