@extends('layouts.portal')

@section('portal_title', 'Partner KYC Verification - FINDEAL Admin')
@section('page_title', 'Partner KYC Audit & Compliance')

@section('portal_content')
<div x-data="{ 
    inspectModal: false,
    rejectModal: false,
    previewModal: false,
    selectedKyc: null,
    rejectId: null,
    activeDoc: {
        id: '',
        app_no: '',
        applicant: '',
        doc_type: '',
        doc_name: '',
        file_size: '',
        status: '',
        uploaded_by: '',
        created_at: '',
        preview_url: '',
        download_url: '',
        preview_type: 'pdf',
        file_extension: 'pdf',
        zoom: 100,
        page: 1,
        totalPages: 1
    },
    openInspect(kyc) {
        this.selectedKyc = kyc;
        this.inspectModal = true;
    },
    openReject(id) {
        this.rejectId = id;
        this.rejectModal = true;
    },
    openKycPreview(type, label) {
        if (!this.selectedKyc || !this.selectedKyc[type]) {
            alert('No document file uploaded for ' + label + '.');
            return;
        }
        const filename = this.selectedKyc[type];
        const ext = filename.split('.').pop().toLowerCase();
        this.activeDoc = {
            id: this.selectedKyc.id,
            app_no: this.selectedKyc.partner_code,
            applicant: this.selectedKyc.name,
            doc_type: label,
            doc_name: filename.split('/').pop(),
            file_size: 'Compliance Record',
            status: this.selectedKyc.status,
            uploaded_by: this.selectedKyc.company || this.selectedKyc.name,
            created_at: this.selectedKyc.verified_at || 'Registered',
            preview_url: '{{ url('/documents/partner-kyc') }}/' + this.selectedKyc.id + '/preview?type=' + type,
            download_url: '{{ url('/documents/partner-kyc') }}/' + this.selectedKyc.id + '?type=' + type,
            preview_type: ['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(ext) ? 'image' : (ext === 'pdf' ? 'pdf' : 'unsupported'),
            file_extension: ext,
            zoom: 100,
            page: 1,
            totalPages: 1
        };
        this.previewModal = true;
    },
    zoomIn() { if (this.activeDoc.zoom < 250) this.activeDoc.zoom += 25; },
    zoomOut() { if (this.activeDoc.zoom > 50) this.activeDoc.zoom -= 25; },
    resetZoom() { this.activeDoc.zoom = 100; },
    fitPage() { this.activeDoc.zoom = 85; },
    prevPage() { if (this.activeDoc.page > 1) this.activeDoc.page--; },
    nextPage() { if (this.activeDoc.page < this.activeDoc.totalPages) this.activeDoc.page++; }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E]/10 text-[#F4511E]">Compliance & Legal</span>
                <span class="text-xs text-slate-400 font-semibold">• Verification Desk</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Partner KYC Document Verification</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Audit identity proofs, PAN verification, Aadhaar records, and cancelled bank cheques prior to referral partner payout approval.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.agents.verification') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-slate-500"></i> Readiness Queue
            </a>
            <a href="{{ route('admin.agents.kyc') }}" class="px-3.5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Refresh
            </a>
        </div>
    </div>

    <!-- Quick KYC Dashboard Metrics -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Total KYC Files</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($totalKyc) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">On Record</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Pending Verification</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">{{ number_format($pendingKyc) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">Awaiting Audit</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Approved KYC</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">{{ number_format($verifiedKyc) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">Compliant</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Rejected KYC</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($rejectedKyc) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-rose-50 text-rose-700">Resubmission</span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.agents.kyc') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <!-- Search -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Search Partner / PAN / Code</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Partner code, PAN, firm, name..."
                               class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Verification Status</label>
                    <select name="status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                        <option value="">All KYC Statuses</option>
                        <option value="verified" {{ $selectedStatus === 'verified' ? 'selected' : '' }}>Verified & Compliant</option>
                        <option value="pending" {{ $selectedStatus === 'pending' ? 'selected' : '' }}>Pending Verification</option>
                        <option value="rejected" {{ $selectedStatus === 'rejected' ? 'selected' : '' }}>Rejected / Resubmit</option>
                    </select>
                </div>

                <!-- Date Range -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Submission Range</label>
                    <div class="flex items-center gap-1.5">
                        <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-1/2 px-2.5 py-1.5 text-[11px] rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-[#F4511E]">
                        <span class="text-xs text-slate-400">to</span>
                        <input type="date" name="date_to" value="{{ $dateTo }}" class="w-1/2 px-2.5 py-1.5 text-[11px] rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-[#F4511E]">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <span class="text-[11px] text-slate-400 font-medium">All Aadhaar and PAN documents must adhere to RBI & UIDAI regulatory masking guidelines.</span>
                <div class="flex items-center gap-2">
                    @if($searchQuery || $selectedStatus || $dateFrom || $dateTo)
                        <a href="{{ route('admin.agents.kyc') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition flex items-center gap-1">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i> Clear Filters
                        </a>
                    @endif
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="filter" class="w-3.5 h-3.5"></i> Filter KYC Queue
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- KYC Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-[#172B45] tracking-tight">KYC Audit Queue</h2>
                <p class="text-[11px] text-slate-500 font-medium">Showing {{ $kycRecords->firstItem() ?? 0 }} to {{ $kycRecords->lastItem() ?? 0 }} of {{ $kycRecords->total() }} submissions</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">Page {{ $kycRecords->currentPage() }} of {{ $kycRecords->lastPage() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200/80 text-[10px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4">Partner Code</th>
                        <th class="py-3 px-4">Applicant & Agency</th>
                        <th class="py-3 px-4">PAN Identifier</th>
                        <th class="py-3 px-4">Settlement Bank</th>
                        <th class="py-3 px-4">KYC State</th>
                        <th class="py-3 px-4">Audited Context</th>
                        <th class="py-3 px-4">Submission Date</th>
                        <th class="py-3 px-4 text-right">Audit Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($kycRecords as $kyc)
                    @php
                        $state = strtolower($kyc->verification_status ?? 'pending');
                        $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200';
                        if ($state === 'verified') {
                            $badgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                        } elseif ($state === 'rejected') {
                            $badgeClass = 'bg-rose-50 text-rose-700 border-rose-200';
                        }

                        $pan = $kyc->partner?->pan_number;
                        $maskedPan = $pan ? substr($pan, 0, 2) . '••••' . substr($pan, -2) : 'Not Provided';
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <!-- Partner Code -->
                        <td class="py-3.5 px-4 whitespace-nowrap font-mono font-bold text-[#06345B]">
                            {{ $kyc->partner?->partner_code ?? ('#KYC-' . $kyc->id) }}
                        </td>

                        <!-- Applicant & Agency -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-[#06345B] text-white font-black flex items-center justify-center text-xs shrink-0">
                                    {{ strtoupper(substr($kyc->partner?->user?->name ?? 'A', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-[#172B45] text-xs truncate">{{ $kyc->partner?->user?->name ?? 'Partner' }}</p>
                                    <p class="text-[11px] text-slate-500 font-medium truncate">{{ $kyc->partner?->company_name ?: 'Individual' }} • {{ $kyc->partner?->user?->phone ?? '—' }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- PAN -->
                        <td class="py-3.5 px-4 whitespace-nowrap font-mono font-bold text-slate-800">
                            {{ $maskedPan }}
                        </td>

                        <!-- Bank Details -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-bold text-slate-800 block">{{ $kyc->partner?->bank_name ?: 'Pending Bank Proof' }}</span>
                            @if($kyc->partner?->account_number)
                                <span class="text-[10px] text-slate-400 font-mono">•••• {{ substr($kyc->partner->account_number, -4) }} ({{ $kyc->partner->ifsc_code }})</span>
                            @endif
                        </td>

                        <!-- KYC State -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase border {{ $badgeClass }}">
                                {{ $kyc->verification_status }}
                            </span>
                        </td>

                        <!-- Audited Context -->
                        <td class="py-3.5 px-4 whitespace-nowrap text-slate-500">
                            @if($kyc->verified_at)
                                <span class="font-bold text-slate-700 block text-[11px]">By: {{ $kyc->verifier?->name ?? 'Admin #1' }}</span>
                                <span class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($kyc->verified_at)->format('M d, Y') }}</span>
                            @else
                                <span class="text-amber-600 text-[11px] font-semibold italic">Unverified Queue</span>
                            @endif
                        </td>

                        <!-- Submission Date -->
                        <td class="py-3.5 px-4 whitespace-nowrap text-slate-500 font-medium">
                            <span class="block font-bold text-slate-700">{{ $kyc->created_at?->format('M d, Y') ?? '—' }}</span>
                            <span class="text-[10px] text-slate-400">{{ $kyc->created_at?->diffForHumans() ?? '' }}</span>
                        </td>

                        <!-- Actions -->
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <!-- Inspect Modal Trigger -->
                                <button type="button" 
                                        @click="openInspect({{ json_encode([
                                            'id' => $kyc->id,
                                            'partner_code' => $kyc->partner?->partner_code ?? ('#KYC-' . $kyc->id),
                                            'name' => $kyc->partner?->user?->name ?? 'Partner',
                                            'email' => $kyc->partner?->user?->email ?? '—',
                                            'phone' => $kyc->partner?->user?->phone ?? '—',
                                            'company' => $kyc->partner?->company_name ?: 'Individual',
                                            'pan' => $pan ?: 'N/A',
                                            'masked_pan' => $maskedPan,
                                            'bank' => $kyc->partner?->bank_name ?: 'N/A',
                                            'account' => $kyc->partner?->account_number ?: 'N/A',
                                            'ifsc' => $kyc->partner?->ifsc_code ?: 'N/A',
                                            'status' => $kyc->verification_status,
                                            'remarks' => $kyc->remarks ?: 'No auditor remarks recorded.',
                                            'verified_by' => $kyc->verifier?->name ?? 'Compliance Officer',
                                            'verified_at' => $kyc->verified_at ? \Carbon\Carbon::parse($kyc->verified_at)->format('M d, Y h:i A') : 'Pending',
                                            'pan_file' => $kyc->pan_file,
                                            'aadhaar_front' => $kyc->aadhaar_front,
                                            'aadhaar_back' => $kyc->aadhaar_back,
                                            'cheque' => $kyc->cancelled_cheque,
                                            'gst' => $kyc->gst_certificate,
                                        ]) }})"
                                        class="px-2.5 py-1 rounded-lg border border-slate-200 text-[#06345B] hover:bg-slate-100 font-bold text-xs transition flex items-center gap-1">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i> Inspect
                                </button>

                                @if($kyc->verification_status !== 'verified')
                                    <form action="{{ route('admin.agents.kyc.approve', $kyc->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition flex items-center gap-1">
                                            <i data-lucide="check" class="w-3 h-3"></i> Approve
                                        </button>
                                    </form>

                                    <button type="button" @click="openReject({{ $kyc->id }})" class="p-1 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition" title="Reject KYC">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 px-4 text-center text-slate-400">
                            <i data-lucide="shield-alert" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-bold text-sm text-[#172B45]">No KYC records found matching your filters.</p>
                            <a href="{{ route('admin.agents.kyc') }}" class="inline-block mt-2 px-3 py-1 bg-slate-100 rounded-lg text-xs font-bold text-slate-600">Reset Filters</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($kycRecords->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $kycRecords->links() }}
        </div>
        @endif
    </div>

    <!-- INSPECT KYC MODAL -->
    <div x-cloak x-show="inspectModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        
        <div class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl border border-slate-200 overflow-hidden"
             @click.away="inspectModal = false">
            
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded bg-[#F4511E] text-white text-[10px] font-black uppercase tracking-wider" x-text="selectedKyc?.partner_code"></span>
                    <h3 class="font-bold text-sm tracking-tight" x-text="'KYC Audit: ' + selectedKyc?.name"></h3>
                </div>
                <button type="button" @click="inspectModal = false" class="text-slate-400 hover:text-white transition p-1">✕</button>
            </div>

            <div class="p-6 space-y-4 max-h-[80vh] overflow-y-auto text-xs text-slate-700">
                <!-- PAN & Identity Grid -->
                <div class="grid grid-cols-2 gap-3 p-3.5 bg-slate-50 rounded-xl border border-slate-100">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">PAN Verification</span>
                        <span class="font-mono font-bold text-slate-800 text-sm block" x-text="selectedKyc?.pan"></span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Audit Status</span>
                        <span class="font-bold uppercase" :class="selectedKyc?.status === 'verified' ? 'text-emerald-600' : 'text-amber-600'" x-text="selectedKyc?.status"></span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Audited By</span>
                        <span class="font-semibold text-slate-700" x-text="selectedKyc?.verified_by"></span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Audit Timestamp</span>
                        <span class="font-semibold text-slate-700" x-text="selectedKyc?.verified_at"></span>
                    </div>
                </div>

                <!-- Settlement Bank Details -->
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 space-y-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Bank Settlements Validation</span>
                    <span class="font-bold text-[#172B45] text-sm block" x-text="selectedKyc?.bank"></span>
                    <div class="grid grid-cols-2 gap-2 pt-1 font-mono">
                        <span class="text-slate-600" x-text="'Account: ' + selectedKyc?.account"></span>
                        <span class="text-slate-600" x-text="'IFSC Code: ' + selectedKyc?.ifsc"></span>
                    </div>
                </div>

                <!-- Document Attachment Checklist -->
                <div class="space-y-2">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Attached Compliance Files</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-2.5 text-center">
                        <!-- PAN Card -->
                        <div class="p-3 rounded-xl border border-slate-200 bg-white flex flex-col justify-between">
                            <div>
                                <i data-lucide="file-text" class="w-5 h-5 mx-auto text-[#06345B] mb-1"></i>
                                <span class="font-bold block text-[11px]">PAN Card</span>
                                <span class="text-[9px] text-emerald-600 font-bold uppercase block">Compliance File</span>
                            </div>
                            <div class="flex items-center justify-center gap-1.5 mt-2.5 pt-2 border-t border-slate-100">
                                <button type="button" @click="openKycPreview('pan_file', 'PAN Card Copy')" class="px-2 py-1 rounded bg-[#06345B] text-white text-[10px] font-bold hover:bg-[#064A78] transition flex items-center gap-1">
                                    <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                </button>
                                <a :href="'{{ url('documents/partner-kyc') }}/' + selectedKyc?.id + '?type=pan_file'" class="px-2 py-1 rounded bg-slate-100 text-slate-700 text-[10px] font-bold hover:bg-slate-200 transition flex items-center gap-1">
                                    <i data-lucide="download" class="w-3 h-3"></i> Get
                                </a>
                            </div>
                        </div>

                        <!-- Aadhaar Front -->
                        <div class="p-3 rounded-xl border border-slate-200 bg-white flex flex-col justify-between">
                            <div>
                                <i data-lucide="credit-card" class="w-5 h-5 mx-auto text-[#06345B] mb-1"></i>
                                <span class="font-bold block text-[11px]">Aadhaar Front</span>
                                <span class="text-[9px] text-emerald-600 font-bold uppercase block">Identity Proof</span>
                            </div>
                            <div class="flex items-center justify-center gap-1.5 mt-2.5 pt-2 border-t border-slate-100">
                                <button type="button" @click="openKycPreview('aadhaar_front', 'Aadhaar Card Front')" class="px-2 py-1 rounded bg-[#06345B] text-white text-[10px] font-bold hover:bg-[#064A78] transition flex items-center gap-1">
                                    <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                </button>
                                <a :href="'{{ url('documents/partner-kyc') }}/' + selectedKyc?.id + '?type=aadhaar_front'" class="px-2 py-1 rounded bg-slate-100 text-slate-700 text-[10px] font-bold hover:bg-slate-200 transition flex items-center gap-1">
                                    <i data-lucide="download" class="w-3 h-3"></i> Get
                                </a>
                            </div>
                        </div>

                        <!-- Aadhaar Back -->
                        <div class="p-3 rounded-xl border border-slate-200 bg-white flex flex-col justify-between">
                            <div>
                                <i data-lucide="credit-card" class="w-5 h-5 mx-auto text-[#06345B] mb-1"></i>
                                <span class="font-bold block text-[11px]">Aadhaar Back</span>
                                <span class="text-[9px] text-emerald-600 font-bold uppercase block">Address Proof</span>
                            </div>
                            <div class="flex items-center justify-center gap-1.5 mt-2.5 pt-2 border-t border-slate-100">
                                <button type="button" @click="openKycPreview('aadhaar_back', 'Aadhaar Card Back')" class="px-2 py-1 rounded bg-[#06345B] text-white text-[10px] font-bold hover:bg-[#064A78] transition flex items-center gap-1">
                                    <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                </button>
                                <a :href="'{{ url('documents/partner-kyc') }}/' + selectedKyc?.id + '?type=aadhaar_back'" class="px-2 py-1 rounded bg-slate-100 text-slate-700 text-[10px] font-bold hover:bg-slate-200 transition flex items-center gap-1">
                                    <i data-lucide="download" class="w-3 h-3"></i> Get
                                </a>
                            </div>
                        </div>

                        <!-- Bank Cheque -->
                        <div class="p-3 rounded-xl border border-slate-200 bg-white flex flex-col justify-between">
                            <div>
                                <i data-lucide="check-square" class="w-5 h-5 mx-auto text-[#06345B] mb-1"></i>
                                <span class="font-bold block text-[11px]">Bank Cheque</span>
                                <span class="text-[9px] text-emerald-600 font-bold uppercase block">Settlement Valid</span>
                            </div>
                            <div class="flex items-center justify-center gap-1.5 mt-2.5 pt-2 border-t border-slate-100">
                                <button type="button" @click="openKycPreview('cheque', 'Bank Cancelled Cheque')" class="px-2 py-1 rounded bg-[#06345B] text-white text-[10px] font-bold hover:bg-[#064A78] transition flex items-center gap-1">
                                    <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                </button>
                                <a :href="'{{ url('documents/partner-kyc') }}/' + selectedKyc?.id + '?type=cancelled_cheque'" class="px-2 py-1 rounded bg-slate-100 text-slate-700 text-[10px] font-bold hover:bg-slate-200 transition flex items-center gap-1">
                                    <i data-lucide="download" class="w-3 h-3"></i> Get
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Auditor Remarks -->
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Compliance Remarks</span>
                    <p class="text-slate-700 italic font-medium" x-text="selectedKyc?.remarks"></p>
                </div>
            </div>

            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                <span class="text-[11px] text-slate-400">Records are protected by private storage authorization.</span>
                <button type="button" @click="inspectModal = false" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 font-bold text-xs text-slate-700">
                    Close Details
                </button>
            </div>
        </div>
    </div>

    <!-- REJECT MODAL -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="rejectModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-rose-700 flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600"></i> Refuse KYC Approval
                </h3>
                <button @click="rejectModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/agents/kyc') }}/' + rejectId + '/reject'" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Reason for Rejection *</label>
                    <textarea name="remarks" required rows="3" placeholder="Explain the compliance discrepancy (e.g. illegible PAN card, bank name mismatch)..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-rose-500 font-medium text-slate-700 bg-slate-50/50"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold shadow-xs">Reject KYC</button>
                </div>
            </form>
        </div>
    </div>

    <!-- DOCUMENT PREVIEW MODAL (KYC Verification) -->
    <div x-show="previewModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-900/80 backdrop-blur-xs">
        <div @click.away="previewModal = false" class="bg-white w-full max-w-5xl rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[92vh] animate-in fade-in zoom-in-95 duration-150">
            <!-- Modal Top Bar -->
            <div class="p-5 border-b border-slate-100 bg-slate-50/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-[#06345B] text-white flex items-center justify-center font-bold flex-shrink-0">
                        <i data-lucide="file-check-2" class="w-5 h-5 text-[#F4511E]"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-black text-[#172B45] truncate max-w-md" x-text="activeDoc.doc_name"></h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-orange-50 text-[#F4511E] border border-orange-200" x-text="activeDoc.doc_type"></span>
                        </div>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">
                            Partner: <span class="font-mono font-bold text-[#06345B]" x-text="activeDoc.app_no"></span> &bull; 
                            Name: <span class="font-bold text-slate-700" x-text="activeDoc.applicant"></span>
                        </p>
                    </div>
                </div>

                <!-- Preview Controls / Toolbar -->
                <div class="flex items-center gap-2 self-end sm:self-auto">
                    <!-- PDF Controls -->
                    <template x-if="activeDoc.preview_type === 'pdf'">
                        <div class="flex items-center gap-1.5 bg-white p-1 rounded-xl border border-slate-200 shadow-2xs text-xs">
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
                            <button type="button" @click="zoomOut" class="p-1 rounded-lg hover:bg-slate-100 text-slate-600" title="Zoom Out">
                                <i data-lucide="zoom-out" class="w-4 h-4"></i>
                            </button>
                            <span class="text-[11px] font-mono font-bold text-slate-600 px-1" x-text="activeDoc.zoom + '%'"></span>
                            <button type="button" @click="zoomIn" class="p-1 rounded-lg hover:bg-slate-100 text-slate-600" title="Zoom In">
                                <i data-lucide="zoom-in" class="w-4 h-4"></i>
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
                <!-- PDF Preview -->
                <template x-if="activeDoc.preview_type === 'pdf'">
                    <div class="w-full h-full flex flex-col items-center justify-center">
                        <iframe :src="activeDoc.preview_url + '#page=' + activeDoc.page + '&zoom=' + activeDoc.zoom" 
                                class="w-full h-[520px] rounded-xl border border-slate-700 shadow-2xl bg-white" 
                                frameborder="0"></iframe>
                    </div>
                </template>

                <!-- Image Preview -->
                <template x-if="activeDoc.preview_type === 'image'">
                    <div class="w-full h-full overflow-auto flex items-center justify-center p-4">
                        <img :src="activeDoc.preview_url" 
                             :style="'transform: scale(' + (activeDoc.zoom / 100) + '); transition: transform 0.2s; max-height: 500px; max-width: 100%;'" 
                             alt="KYC Document Preview" 
                             class="shadow-2xl rounded-lg object-contain">
                    </div>
                </template>

                <!-- Unsupported Format -->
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
                        <span class="text-slate-400 font-bold block uppercase text-[10px]">Document Type</span>
                        <span class="font-bold text-[#172B45] truncate block max-w-[180px]" x-text="activeDoc.doc_type"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold block uppercase text-[10px]">Partner Code</span>
                        <span class="font-mono font-bold text-[#06345B]" x-text="activeDoc.app_no"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold block uppercase text-[10px]">Partner Name</span>
                        <span class="font-semibold text-slate-700" x-text="activeDoc.applicant"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold block uppercase text-[10px]">Verification Status</span>
                        <span class="font-black uppercase" :class="{
                            'text-emerald-600': activeDoc.status === 'verified',
                            'text-rose-600': activeDoc.status === 'rejected',
                            'text-amber-600': activeDoc.status === 'pending'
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

</div>
@endsection
