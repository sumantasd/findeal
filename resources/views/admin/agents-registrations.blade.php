@extends('layouts.portal')

@section('portal_title', 'Agent Registrations - FINDEAL Admin')
@section('page_title', 'DSA & Agent Registration Queue')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    viewModal: false,
    rejectModal: false,
    selectedAgent: null,
    rejectId: null,
    previewModal: false,
    activeDoc: {
        preview_url: '',
        download_url: '',
        doc_name: '',
        doc_type: '',
        app_no: '',
        applicant: '',
        preview_type: 'pdf',
        zoom: 100,
        page: 1,
        totalPages: 1
    },
    openView(agent) {
        this.selectedAgent = agent;
        this.viewModal = true;
    },
    openReject(id) {
        this.rejectId = id;
        this.rejectModal = true;
    },
    openKycPreview(type, docTitle) {
        if (!this.selectedAgent?.kyc_id) return;
        const kycId = this.selectedAgent.kyc_id;
        const urlType = type === 'cheque' ? 'cancelled_cheque' : (type === 'gst' ? 'gst_certificate' : type);
        const prevUrl = '{{ url('documents/partner-kyc') }}/' + kycId + '/preview?type=' + urlType;
        const dlUrl = '{{ url('documents/partner-kyc') }}/' + kycId + '?type=' + urlType;

        this.activeDoc = {
            preview_url: prevUrl,
            download_url: dlUrl,
            doc_name: docTitle,
            doc_type: 'Partner KYC Document',
            app_no: this.selectedAgent.partner_code,
            applicant: this.selectedAgent.name,
            preview_type: (type === 'pan_file' || type.includes('aadhaar') || type === 'cheque') ? 'image' : 'pdf',
            zoom: 100,
            page: 1,
            totalPages: 1
        };
        this.previewModal = true;
        if (window.lucide) { setTimeout(() => window.lucide.createIcons(), 50); }
    },
    zoomIn() { if (this.activeDoc.zoom < 200) this.activeDoc.zoom += 25; },
    zoomOut() { if (this.activeDoc.zoom > 50) this.activeDoc.zoom -= 25; },
    resetZoom() { this.activeDoc.zoom = 100; },
    nextPage() { if (this.activeDoc.page < this.activeDoc.totalPages) this.activeDoc.page++; },
    prevPage() { if (this.activeDoc.page > 1) this.activeDoc.page--; }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E]/10 text-[#F4511E]">Partners & Lenders</span>
                <span class="text-xs text-slate-400 font-semibold">• Onboarding Funnel</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">DSA / Agent Registrations</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage incoming broker registrations, evaluate partner credentials, verify documents, and activate accounts.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.agents.verification') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="check-square" class="w-3.5 h-3.5 text-slate-500"></i> Verification Queue
            </a>
            <button @click="createModal = true" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-2 shadow-sm">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i> Manual Onboard
            </button>
        </div>
    </div>

    <!-- Quick Registration Metrics -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Total Registrations</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($totalRegistrations) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">All Files</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Pending Approvals</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">{{ number_format($pendingRegistrations) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">Action Req.</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Approved & Active</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">{{ number_format($approvedRegistrations) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">Live DSAs</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Suspended Accounts</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($suspendedRegistrations) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-rose-50 text-rose-700">Locked</span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.agents.registrations') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <!-- Search -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Search Applications</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Partner code, firm, name, phone..."
                               class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Registration Status</label>
                    <select name="status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                        <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>All Statuses ({{ $totalRegistrations }})</option>
                        <option value="Approved" {{ $selectedStatus === 'Approved' ? 'selected' : '' }}>Approved ({{ $approvedRegistrations }})</option>
                        <option value="Pending" {{ $selectedStatus === 'Pending' ? 'selected' : '' }}>Pending Review ({{ $pendingRegistrations }})</option>
                        <option value="Suspended" {{ $selectedStatus === 'Suspended' ? 'selected' : '' }}>Suspended ({{ $suspendedRegistrations }})</option>
                    </select>
                </div>

                <!-- Date Range -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Submission Date</label>
                    <div class="flex items-center gap-1.5">
                        <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-1/2 px-2.5 py-1.5 text-[11px] rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-[#F4511E]">
                        <span class="text-xs text-slate-400">to</span>
                        <input type="date" name="date_to" value="{{ $dateTo }}" class="w-1/2 px-2.5 py-1.5 text-[11px] rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-[#F4511E]">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <span class="text-[11px] text-slate-400 font-medium">Verify required KYC and bank details before authorizing live status.</span>
                <div class="flex items-center gap-2">
                    @if($searchQuery || $selectedStatus !== 'all' || $dateFrom || $dateTo)
                        <a href="{{ route('admin.agents.registrations') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition flex items-center gap-1">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i> Clear Filters
                        </a>
                    @endif
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="filter" class="w-3.5 h-3.5"></i> Filter Registrations
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Registrations Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-[#172B45] tracking-tight">Agent Applications Queue</h2>
                <p class="text-[11px] text-slate-500 font-medium">Showing {{ $registrations->firstItem() ?? 0 }} to {{ $registrations->lastItem() ?? 0 }} of {{ $registrations->total() }} records</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">Page {{ $registrations->currentPage() }} of {{ $registrations->lastPage() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200/80 text-[10px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4">Registration ID</th>
                        <th class="py-3 px-4">Applicant / Contact</th>
                        <th class="py-3 px-4">Partner Code</th>
                        <th class="py-3 px-4">Business Entity</th>
                        <th class="py-3 px-4">KYC State</th>
                        <th class="py-3 px-4">Account Status</th>
                        <th class="py-3 px-4">Submission Date</th>
                        <th class="py-3 px-4 text-right">Decisions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($registrations as $reg)
                    @php
                        $statusBadge = 'bg-slate-100 text-slate-700 border-slate-200';
                        if ($reg->status === 'Approved') {
                            $statusBadge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                        } elseif ($reg->status === 'Pending') {
                            $statusBadge = 'bg-amber-50 text-amber-700 border-amber-200';
                        } elseif ($reg->status === 'Suspended') {
                            $statusBadge = 'bg-rose-50 text-rose-700 border-rose-200';
                        }

                        $kycStatus = $reg->kyc?->verification_status ?? 'pending';
                        $kycBadge = 'bg-amber-50 text-amber-700 border-amber-200';
                        if ($kycStatus === 'verified') {
                            $kycBadge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                        } elseif ($kycStatus === 'rejected') {
                            $kycBadge = 'bg-rose-50 text-rose-700 border-rose-200';
                        }
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <!-- Registration ID -->
                        <td class="py-3.5 px-4 whitespace-nowrap font-mono font-bold text-slate-500">
                            #REG-{{ $reg->id }}
                        </td>

                        <!-- Applicant / Contact -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-[#06345B] text-white font-black flex items-center justify-center text-xs shrink-0">
                                    {{ strtoupper(substr($reg->user?->name ?? 'A', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-[#172B45] text-xs truncate">{{ $reg->user?->name ?? 'Applicant' }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono truncate">{{ $reg->user?->email }} • {{ $reg->user?->phone ?? '—' }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- Partner Code -->
                        <td class="py-3.5 px-4 whitespace-nowrap font-mono font-bold text-[#06345B]">
                            {{ $reg->partner_code }}
                        </td>

                        <!-- Business Entity -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-bold text-slate-800 block truncate max-w-xs">{{ $reg->company_name ?: 'Individual' }}</span>
                            <span class="text-[10px] text-slate-400">{{ $reg->business_type ?: 'Individual' }}</span>
                        </td>

                        <!-- KYC State -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border {{ $kycBadge }}">
                                {{ $kycStatus }}
                            </span>
                        </td>

                        <!-- Status -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase border {{ $statusBadge }}">
                                {{ $reg->status }}
                            </span>
                        </td>

                        <!-- Date -->
                        <td class="py-3.5 px-4 whitespace-nowrap text-slate-500 font-medium">
                            <span class="block font-bold text-slate-700">{{ $reg->created_at?->format('M d, Y') ?? '—' }}</span>
                            <span class="text-[10px] text-slate-400">{{ $reg->created_at?->diffForHumans() ?? '' }}</span>
                        </td>

                        <!-- Actions -->
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <!-- View Details -->
                                <button type="button" 
                                        @click="openView({{ json_encode([
                                            'id' => $reg->id,
                                            'partner_code' => $reg->partner_code,
                                            'name' => $reg->user?->name ?? 'Applicant',
                                            'email' => $reg->user?->email ?? '—',
                                            'phone' => $reg->user?->phone ?? '—',
                                            'company_name' => $reg->company_name ?: 'Individual',
                                            'business_type' => $reg->business_type ?: 'Individual',
                                            'pan' => $reg->pan_number ?: 'N/A',
                                            'gst' => $reg->gst_number ?: 'N/A',
                                            'bank' => $reg->bank_name ?: 'N/A',
                                            'account' => $reg->account_number ?: 'N/A',
                                            'ifsc' => $reg->ifsc_code ?: 'N/A',
                                            'status' => $reg->status,
                                            'kyc_status' => $kycStatus,
                                            'kyc_id' => $reg->kyc?->id,
                                            'has_pan' => (bool)$reg->kyc?->pan_file,
                                            'has_aadhaar_front' => (bool)$reg->kyc?->aadhaar_front,
                                            'has_aadhaar_back' => (bool)$reg->kyc?->aadhaar_back,
                                            'has_cheque' => (bool)$reg->kyc?->cancelled_cheque,
                                            'has_gst' => (bool)$reg->kyc?->gst_certificate,
                                            'created_at' => $reg->created_at?->format('M d, Y h:i A') ?? '—',
                                        ]) }})"
                                        class="px-2 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 font-bold text-xs transition" title="Inspect Registration">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                </button>

                                @if($reg->status !== 'Approved')
                                    <form action="{{ route('admin.agents.status', $reg->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition flex items-center gap-1">
                                            <i data-lucide="check" class="w-3 h-3"></i> Approve
                                        </button>
                                    </form>
                                @endif

                                @if($reg->status !== 'Suspended')
                                    <button type="button" @click="openReject({{ $reg->id }})" class="p-1 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition" title="Reject / Suspend">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 px-4 text-center text-slate-400">
                            <i data-lucide="inbox" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-bold text-sm text-[#172B45]">No partner registrations found matching your query.</p>
                            <a href="{{ route('admin.agents.registrations') }}" class="inline-block mt-2 px-3 py-1 bg-slate-100 rounded-lg text-xs font-bold text-slate-600">Reset Filters</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($registrations->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $registrations->links() }}
        </div>
        @endif
    </div>

    <!-- MANUAL ONBOARD PARTNER MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5 text-[#F4511E]"></i> Direct Partner Onboarding
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.agents.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Full Legal Name *</label>
                    <input type="text" name="name" required placeholder="Partner Lead Officer" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="partner@firm.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mobile Phone *</label>
                        <input type="text" name="phone" required placeholder="9876543210" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Agency / Company Name</label>
                        <input type="text" name="company_name" placeholder="ABC Financial Services" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Initial Password *</label>
                        <input type="password" name="password" required minlength="6" placeholder="Min. 6 characters" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-bold shadow-xs">Authorize & Create Partner</button>
                </div>
            </form>
        </div>
    </div>

    <!-- VIEW REGISTRATION MODAL -->
    <div x-show="viewModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="viewModal = false" class="bg-white rounded-2xl max-w-2xl w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-[#06345B] text-white" x-text="selectedAgent?.partner_code"></span>
                    <h3 class="text-base font-black text-[#172B45]" x-text="selectedAgent?.company_name"></h3>
                </div>
                <button @click="viewModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <div class="space-y-3 text-xs">
                <div class="grid grid-cols-2 gap-3 p-3.5 bg-slate-50 rounded-xl border border-slate-100">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Applicant Name</span>
                        <span class="font-bold text-[#172B45] text-sm block" x-text="selectedAgent?.name"></span>
                        <span class="text-slate-500 font-mono" x-text="selectedAgent?.email"></span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Contact Phone</span>
                        <span class="font-bold text-slate-700 block" x-text="selectedAgent?.phone"></span>
                        <span class="text-slate-400" x-text="'Structure: ' + selectedAgent?.business_type"></span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">PAN Identifier</span>
                        <span class="font-mono font-bold text-slate-800" x-text="selectedAgent?.pan"></span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">GSTIN</span>
                        <span class="font-mono text-slate-700" x-text="selectedAgent?.gst"></span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Bank Settlements</span>
                        <span class="font-bold text-slate-800" x-text="selectedAgent?.bank"></span>
                        <span class="text-[10px] font-mono text-slate-500 block" x-text="'A/C: ' + selectedAgent?.account + ' (' + selectedAgent?.ifsc + ')'"></span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Account Status</span>
                        <span class="font-bold uppercase" :class="selectedAgent?.status === 'Approved' ? 'text-emerald-600' : 'text-amber-600'" x-text="selectedAgent?.status"></span>
                    </div>
                </div>

                <!-- Attached KYC Verification Documents -->
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Attached KYC Verification Documents</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded" :class="selectedAgent?.kyc_status === 'verified' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'" x-text="'KYC: ' + selectedAgent?.kyc_status"></span>
                    </div>
                    
                    <template x-if="selectedAgent?.kyc_id">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                            <template x-if="selectedAgent?.has_pan">
                                <div class="p-2 bg-white rounded-lg border border-slate-200 flex items-center justify-between">
                                    <span class="font-bold text-slate-700 text-xs">PAN Card</span>
                                    <div class="flex items-center gap-1">
                                        <button type="button" @click="openKycPreview('pan_file', 'PAN Card Copy')" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1">
                                            <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                        </button>
                                        <a :href="'{{ url('documents/partner-kyc') }}/' + selectedAgent.kyc_id + '?type=pan_file'" class="px-2 py-1 bg-[#06345B] hover:bg-[#084273] text-white rounded text-[11px] font-bold flex items-center gap-1" download>
                                            <i data-lucide="download" class="w-3 h-3"></i> Get
                                        </a>
                                    </div>
                                </div>
                            </template>
                            <template x-if="selectedAgent?.has_aadhaar_front">
                                <div class="p-2 bg-white rounded-lg border border-slate-200 flex items-center justify-between">
                                    <span class="font-bold text-slate-700 text-xs">Aadhaar Front</span>
                                    <div class="flex items-center gap-1">
                                        <button type="button" @click="openKycPreview('aadhaar_front', 'Aadhaar Card Front')" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1">
                                            <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                        </button>
                                        <a :href="'{{ url('documents/partner-kyc') }}/' + selectedAgent.kyc_id + '?type=aadhaar_front'" class="px-2 py-1 bg-[#06345B] hover:bg-[#084273] text-white rounded text-[11px] font-bold flex items-center gap-1" download>
                                            <i data-lucide="download" class="w-3 h-3"></i> Get
                                        </a>
                                    </div>
                                </div>
                            </template>
                            <template x-if="selectedAgent?.has_aadhaar_back">
                                <div class="p-2 bg-white rounded-lg border border-slate-200 flex items-center justify-between">
                                    <span class="font-bold text-slate-700 text-xs">Aadhaar Back</span>
                                    <div class="flex items-center gap-1">
                                        <button type="button" @click="openKycPreview('aadhaar_back', 'Aadhaar Card Back')" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1">
                                            <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                        </button>
                                        <a :href="'{{ url('documents/partner-kyc') }}/' + selectedAgent.kyc_id + '?type=aadhaar_back'" class="px-2 py-1 bg-[#06345B] hover:bg-[#084273] text-white rounded text-[11px] font-bold flex items-center gap-1" download>
                                            <i data-lucide="download" class="w-3 h-3"></i> Get
                                        </a>
                                    </div>
                                </div>
                            </template>
                            <template x-if="selectedAgent?.has_cheque">
                                <div class="p-2 bg-white rounded-lg border border-slate-200 flex items-center justify-between">
                                    <span class="font-bold text-slate-700 text-xs">Bank Cheque</span>
                                    <div class="flex items-center gap-1">
                                        <button type="button" @click="openKycPreview('cheque', 'Bank Cancelled Cheque')" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1">
                                            <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                        </button>
                                        <a :href="'{{ url('documents/partner-kyc') }}/' + selectedAgent.kyc_id + '?type=cancelled_cheque'" class="px-2 py-1 bg-[#06345B] hover:bg-[#084273] text-white rounded text-[11px] font-bold flex items-center gap-1" download>
                                            <i data-lucide="download" class="w-3 h-3"></i> Get
                                        </a>
                                    </div>
                                </div>
                            </template>
                            <template x-if="selectedAgent?.has_gst">
                                <div class="p-2 bg-white rounded-lg border border-slate-200 flex items-center justify-between">
                                    <span class="font-bold text-slate-700 text-xs">GST Certificate</span>
                                    <div class="flex items-center gap-1">
                                        <button type="button" @click="openKycPreview('gst', 'GST Registration Certificate')" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1">
                                            <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                        </button>
                                        <a :href="'{{ url('documents/partner-kyc') }}/' + selectedAgent.kyc_id + '?type=gst_certificate'" class="px-2 py-1 bg-[#06345B] hover:bg-[#084273] text-white rounded text-[11px] font-bold flex items-center gap-1" download>
                                            <i data-lucide="download" class="w-3 h-3"></i> Get
                                        </a>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                    <template x-if="!selectedAgent?.kyc_id">
                        <div class="p-3 bg-amber-50 rounded-lg text-amber-800 text-[11px] flex items-center justify-between">
                            <span>No KYC documents recorded yet for this partner.</span>
                            <a href="{{ route('admin.agents.kyc') }}" class="font-bold underline">Go to KYC Desk</a>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                <span class="text-[11px] text-slate-400">Registration logged in platform database.</span>
                <button type="button" @click="viewModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 font-bold text-slate-700 text-xs">Close</button>
            </div>
        </div>
    </div>

    <!-- REJECT / SUSPEND MODAL -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="rejectModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-rose-700 flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600"></i> Suspend / Reject Partner
                </h3>
                <button @click="rejectModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/agents') }}/' + rejectId + '/status'" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <input type="hidden" name="status" value="Suspended">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Reason for Rejection / Suspension *</label>
                    <textarea name="remarks" required rows="3" placeholder="Provide audit trail explanation for the compliance refusal..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-rose-500 font-medium text-slate-700 bg-slate-50/50"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold shadow-xs">Confirm Suspension</button>
                </div>
            </form>
        </div>
    </div>

    <!-- DOCUMENT PREVIEW MODAL (Partner Registration KYC) -->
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
                            Applicant: <span class="font-bold text-slate-700" x-text="activeDoc.applicant"></span>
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
                    <div class="w-full h-full flex items-center justify-center overflow-auto p-4 max-h-[600px]">
                        <img :src="activeDoc.preview_url" 
                             :style="'transform: scale(' + (activeDoc.zoom / 100) + '); transform-origin: center center; transition: transform 0.15s ease-out;'"
                             class="max-w-full max-h-[500px] object-contain rounded-xl shadow-2xl border border-slate-800 bg-black/40" 
                             :alt="activeDoc.doc_name">
                    </div>
                </template>
            </div>
        </div>
    </div>

</div>
@endsection
