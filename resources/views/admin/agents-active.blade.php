@extends('layouts.portal')

@section('portal_title', 'Active Partners - FINDEAL Admin')
@section('page_title', 'Active Partner Network')

@section('portal_content')
<div x-data="{ 
    detailsModal: false,
    currentAgent: null,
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
    openProfile(agent) {
        this.currentAgent = agent;
        this.detailsModal = true;
    },
    openKycPreview(type, docTitle) {
        if (!this.currentAgent?.kyc_id) return;
        const kycId = this.currentAgent.kyc_id;
        const urlType = type === 'cheque' ? 'cancelled_cheque' : (type === 'gst' ? 'gst_certificate' : type);
        const prevUrl = '{{ url('documents/partner-kyc') }}/' + kycId + '/preview?type=' + urlType;
        const dlUrl = '{{ url('documents/partner-kyc') }}/' + kycId + '?type=' + urlType;

        this.activeDoc = {
            preview_url: prevUrl,
            download_url: dlUrl,
            doc_name: docTitle,
            doc_type: 'Partner KYC Document',
            app_no: this.currentAgent.partner_code,
            applicant: this.currentAgent.user_name || this.currentAgent.company_name,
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
                <span class="text-xs text-slate-400 font-semibold">• Partner Network</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Active FINDEAL Partners</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Directory of authorized FINDEAL Partners and financial distribution partners actively routing borrower loan files.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.agents.active', array_merge(request()->query(), ['export' => 'csv'])) }}" 
               class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="download" class="w-3.5 h-3.5 text-slate-500"></i> Export Partners (CSV)
            </a>
            <a href="{{ route('admin.agents.registrations') }}" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-2 shadow-sm">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i> Onboard New Partner
            </a>
        </div>
    </div>

    <!-- Quick Partner Metrics -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Active Approved Partners</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($totalActive) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">Authorized</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Total Disbursed Volume</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">₹{{ number_format($totalDisbursed / 100000, 2) }} L</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">Funded</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Gross Partner Earnings</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">₹{{ number_format($totalCommissions / 100000, 2) }} L</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">Commissions</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">KYC Verified Ratio</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ $kycVerifiedCount }} / {{ $totalActive }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-blue-600">Compliant</span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.agents.active') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Search -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Search Partner / Firm</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Partner code, firm, name, phone..."
                               class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                </div>

                <!-- KYC Status -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">KYC Verification</label>
                    <select name="kyc_status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                        <option value="">All KYC States</option>
                        <option value="verified" {{ $selectedKyc === 'verified' ? 'selected' : '' }}>Verified & Approved</option>
                        <option value="pending" {{ $selectedKyc === 'pending' ? 'selected' : '' }}>Pending Verification</option>
                        <option value="rejected" {{ $selectedKyc === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <!-- Business Type -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Business Structure</label>
                    <select name="business_type" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                        <option value="">All Business Types</option>
                        <option value="Individual" {{ $selectedBusinessType === 'Individual' ? 'selected' : '' }}>Individual Partner</option>
                        <option value="Proprietorship" {{ $selectedBusinessType === 'Proprietorship' ? 'selected' : '' }}>Proprietorship</option>
                        <option value="Private Limited" {{ $selectedBusinessType === 'Private Limited' ? 'selected' : '' }}>Private Limited</option>
                        <option value="Partnership" {{ $selectedBusinessType === 'Partnership' ? 'selected' : '' }}>Partnership Firm</option>
                    </select>
                </div>

                <!-- Date Range -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Registered Range</label>
                    <div class="flex items-center gap-1.5">
                        <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-1/2 px-2.5 py-1.5 text-[11px] rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-[#F4511E]">
                        <span class="text-xs text-slate-400">to</span>
                        <input type="date" name="date_to" value="{{ $dateTo }}" class="w-1/2 px-2.5 py-1.5 text-[11px] rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-[#F4511E]">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <span class="text-[11px] text-slate-400 font-medium">Filtered by registered partner status: <strong class="text-emerald-600 font-bold">Approved Only</strong></span>
                <div class="flex items-center gap-2">
                    @if($searchQuery || $selectedKyc || $selectedBusinessType || $dateFrom || $dateTo)
                        <a href="{{ route('admin.agents.active') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition flex items-center gap-1">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i> Clear Filters
                        </a>
                    @endif
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="filter" class="w-3.5 h-3.5"></i> Filter Directory
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Active Partners Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-[#172B45] tracking-tight">Active FINDEAL Partners Directory</h2>
                <p class="text-[11px] text-slate-500 font-medium">Showing {{ $activeAgents->firstItem() ?? 0 }} to {{ $activeAgents->lastItem() ?? 0 }} of {{ $activeAgents->total() }} partners</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">Page {{ $activeAgents->currentPage() }} of {{ $activeAgents->lastPage() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200/80 text-[10px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4">Partner Code</th>
                        <th class="py-3 px-4">Agency / Contact</th>
                        <th class="py-3 px-4">Business Type</th>
                        <th class="py-3 px-4">KYC State</th>
                        <th class="py-3 px-4">Leads / Files</th>
                        <th class="py-3 px-4">Disbursed (₹)</th>
                        <th class="py-3 px-4">Commission</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($activeAgents as $agent)
                    @php
                        $kycState = strtolower($agent->kyc?->verification_status ?? 'pending');
                        $kycBadge = 'bg-amber-50 text-amber-700 border-amber-200';
                        if ($kycState === 'verified') {
                            $kycBadge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                        } elseif ($kycState === 'rejected') {
                            $kycBadge = 'bg-rose-50 text-rose-700 border-rose-200';
                        }

                        $disbursedSum = $agent->applications->where('status', 'Disbursed')->sum('disbursed_amount');
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <!-- Partner Code (CRITICAL: partner_code) -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-mono font-bold text-[#06345B] block">{{ $agent->partner_code }}</span>
                            <span class="text-[10px] text-slate-400">#DSA-{{ $agent->id }}</span>
                        </td>

                        <!-- Agency / Contact -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-[#06345B] text-white font-black flex items-center justify-center text-xs shrink-0">
                                    {{ strtoupper(substr($agent->user?->name ?? 'D', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-[#172B45] text-xs truncate">{{ $agent->company_name ?: ($agent->user?->name ?? 'Individual') }}</p>
                                    <p class="text-[11px] text-slate-500 font-medium truncate">{{ $agent->user?->name }} • {{ $agent->user?->phone ?? '—' }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- Business Type -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold text-[11px]">
                                {{ $agent->business_type ?: 'Individual' }}
                            </span>
                        </td>

                        <!-- KYC State -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-bold border uppercase {{ $kycBadge }}">
                                {{ $agent->kyc?->verification_status ?? 'Pending' }}
                            </span>
                        </td>

                        <!-- Leads / Files -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-bold text-[#172B45] block">{{ $agent->applications->count() }} Apps</span>
                            <span class="text-[10px] text-slate-400 font-medium">{{ $agent->leads->count() }} Leads</span>
                        </td>

                        <!-- Disbursed -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-black text-[#06345B] block">₹{{ number_format($disbursedSum, 2) }}</span>
                            <span class="text-[10px] text-emerald-600 font-bold">{{ $agent->applications->where('status', 'Disbursed')->count() }} funded</span>
                        </td>

                        <!-- Commission -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-black text-[#F4511E] block">₹{{ number_format($agent->total_earnings ?? 0, 2) }}</span>
                            <span class="text-[10px] text-slate-400 font-semibold">Tier: {{ $agent->tier ?: 'Standard' }}</span>
                        </td>

                        <!-- Actions -->
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <!-- View Profile Details -->
                                <button type="button" 
                                        @click="openProfile({{ json_encode([
                                            'id' => $agent->id,
                                            'partner_code' => $agent->partner_code,
                                            'company_name' => $agent->company_name ?: 'Individual',
                                            'business_type' => $agent->business_type ?: 'Individual',
                                            'user_name' => $agent->user?->name ?? 'N/A',
                                            'user_email' => $agent->user?->email ?? 'N/A',
                                            'user_phone' => $agent->user?->phone ?? 'N/A',
                                            'pan_number' => $agent->pan_number ?: 'N/A',
                                            'gst_number' => $agent->gst_number ?: 'N/A',
                                            'bank_name' => $agent->bank_name ?: 'N/A',
                                            'account_number' => $agent->account_number ?: 'N/A',
                                            'ifsc_code' => $agent->ifsc_code ?: 'N/A',
                                            'tier' => $agent->tier ?: 'Standard',
                                            'status' => $agent->status,
                                            'total_earnings' => number_format($agent->total_earnings ?? 0, 2),
                                            'kyc_status' => $agent->kyc?->verification_status ?? 'Pending',
                                            'kyc_id' => $agent->kyc?->id,
                                            'has_pan' => (bool)$agent->kyc?->pan_file,
                                            'has_aadhaar_front' => (bool)$agent->kyc?->aadhaar_front,
                                            'has_aadhaar_back' => (bool)$agent->kyc?->aadhaar_back,
                                            'has_cheque' => (bool)$agent->kyc?->cancelled_cheque,
                                            'has_gst' => (bool)$agent->kyc?->gst_certificate,
                                            'created_at' => $agent->created_at?->format('M d, Y h:i A') ?? 'N/A',
                                            'leads_count' => $agent->leads->count(),
                                            'apps_count' => $agent->applications->count(),
                                            'disbursed_amount' => number_format($disbursedSum, 2),
                                        ]) }})"
                                        title="View Complete Profile"
                                        class="px-2.5 py-1 rounded-lg border border-slate-200 text-[#06345B] hover:bg-slate-100 font-bold text-xs transition flex items-center gap-1">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i> Profile
                                </button>

                                <!-- Suspend Action -->
                                <form action="{{ route('admin.agents.status', $agent->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to suspend this DSA partner account? Their lead submission and commission payouts will be temporarily locked.');">
                                    @csrf
                                    <input type="hidden" name="status" value="Suspended">
                                    <button type="submit" class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition" title="Suspend Partner">
                                        <i data-lucide="user-x" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                                @if(auth()->user()?->isDeveloper())
                                    <a href="{{ route('admin.developer.partners.show', $agent->id) }}" class="px-2 py-1 rounded-lg border border-[#06345B]/30 text-[#06345B] hover:bg-slate-50 text-xs font-bold" title="Developer View Details">Dev</a>
                                    <form action="{{ route('admin.developer.partners.trash', $agent->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Move Partner #{{ $agent->id }} to Developer Trash?');">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 rounded-lg bg-[#F4511E] text-white text-xs font-bold hover:bg-[#d84315]" title="Move to Trash">Trash</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 px-4 text-center text-slate-400">
                            <i data-lucide="user-check" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-bold text-sm text-[#172B45]">No active FINDEAL partners found matching search criteria.</p>
                            <a href="{{ route('admin.agents.active') }}" class="inline-block mt-2 px-3 py-1 bg-slate-100 rounded-lg text-xs font-bold text-slate-600">Reset Filters</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($activeAgents->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $activeAgents->links() }}
        </div>
        @endif
    </div>

    <!-- 12-POINT DSA PROFILE SHEET / MODAL -->
    <div x-cloak x-show="detailsModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        
        <div class="bg-white rounded-2xl max-w-3xl w-full shadow-2xl border border-slate-200 overflow-hidden"
             @click.away="detailsModal = false">
            
            <!-- Header -->
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded bg-[#F4511E] text-white text-[10px] font-black uppercase tracking-wider" x-text="currentAgent?.partner_code"></span>
                    <h3 class="font-bold text-sm tracking-tight" x-text="currentAgent?.company_name"></h3>
                </div>
                <button type="button" @click="detailsModal = false" class="text-slate-400 hover:text-white transition p-1">✕</button>
            </div>

            <!-- Content with 12 sections -->
            <div class="p-6 space-y-4 max-h-[80vh] overflow-y-auto text-xs text-slate-700">
                <!-- Section 1 & 2: Personal & Contact -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">1. Personal Details</span>
                        <span class="font-bold text-[#172B45] text-sm block" x-text="currentAgent?.user_name"></span>
                        <span class="text-slate-500 font-mono block" x-text="currentAgent?.user_email"></span>
                        <span class="text-slate-600 font-semibold block" x-text="currentAgent?.user_phone"></span>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">2. Contact & Agency</span>
                        <span class="font-bold text-[#172B45] text-sm block" x-text="currentAgent?.company_name"></span>
                        <span class="text-slate-500 font-medium block" x-text="'Structure: ' + currentAgent?.business_type"></span>
                        <span class="text-slate-500 font-medium block" x-text="'Tier: ' + currentAgent?.tier"></span>
                    </div>
                </div>

                <!-- Section 3 & 4: KYC & Registration -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">3. KYC & Compliance</span>
                        <span class="font-mono font-bold text-slate-800 block" x-text="'PAN: ' + currentAgent?.pan_number"></span>
                        <span class="font-mono text-slate-600 block" x-text="'GSTIN: ' + currentAgent?.gst_number"></span>
                        <span class="text-[10px] font-bold uppercase" :class="currentAgent?.kyc_status === 'verified' ? 'text-emerald-600' : 'text-amber-600'" x-text="'KYC Status: ' + currentAgent?.kyc_status"></span>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">4. Banking Settlements</span>
                        <span class="font-bold text-slate-800 block" x-text="currentAgent?.bank_name"></span>
                        <span class="font-mono text-slate-600 block" x-text="'A/C: ' + currentAgent?.account_number"></span>
                        <span class="font-mono text-slate-600 block" x-text="'IFSC: ' + currentAgent?.ifsc_code"></span>
                    </div>
                </div>

                <!-- Attached KYC Verification Documents -->
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Verified KYC Compliance Documents</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded" :class="currentAgent?.kyc_status === 'verified' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'" x-text="'KYC: ' + currentAgent?.kyc_status"></span>
                    </div>
                    
                    <template x-if="currentAgent?.kyc_id">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                            <template x-if="currentAgent?.has_pan">
                                <div class="p-2 bg-white rounded-lg border border-slate-200 flex items-center justify-between">
                                    <span class="font-bold text-slate-700 text-xs">PAN Card</span>
                                    <div class="flex items-center gap-1">
                                        <button type="button" @click="openKycPreview('pan_file', 'PAN Card Copy')" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1">
                                            <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                        </button>
                                        <a :href="'{{ url('documents/partner-kyc') }}/' + currentAgent.kyc_id + '?type=pan_file'" class="px-2 py-1 bg-[#06345B] hover:bg-[#084273] text-white rounded text-[11px] font-bold flex items-center gap-1" download>
                                            <i data-lucide="download" class="w-3 h-3"></i> Get
                                        </a>
                                    </div>
                                </div>
                            </template>
                            <template x-if="currentAgent?.has_aadhaar_front">
                                <div class="p-2 bg-white rounded-lg border border-slate-200 flex items-center justify-between">
                                    <span class="font-bold text-slate-700 text-xs">Aadhaar Front</span>
                                    <div class="flex items-center gap-1">
                                        <button type="button" @click="openKycPreview('aadhaar_front', 'Aadhaar Card Front')" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1">
                                            <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                        </button>
                                        <a :href="'{{ url('documents/partner-kyc') }}/' + currentAgent.kyc_id + '?type=aadhaar_front'" class="px-2 py-1 bg-[#06345B] hover:bg-[#084273] text-white rounded text-[11px] font-bold flex items-center gap-1" download>
                                            <i data-lucide="download" class="w-3 h-3"></i> Get
                                        </a>
                                    </div>
                                </div>
                            </template>
                            <template x-if="currentAgent?.has_aadhaar_back">
                                <div class="p-2 bg-white rounded-lg border border-slate-200 flex items-center justify-between">
                                    <span class="font-bold text-slate-700 text-xs">Aadhaar Back</span>
                                    <div class="flex items-center gap-1">
                                        <button type="button" @click="openKycPreview('aadhaar_back', 'Aadhaar Card Back')" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1">
                                            <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                        </button>
                                        <a :href="'{{ url('documents/partner-kyc') }}/' + currentAgent.kyc_id + '?type=aadhaar_back'" class="px-2 py-1 bg-[#06345B] hover:bg-[#084273] text-white rounded text-[11px] font-bold flex items-center gap-1" download>
                                            <i data-lucide="download" class="w-3 h-3"></i> Get
                                        </a>
                                    </div>
                                </div>
                            </template>
                            <template x-if="currentAgent?.has_cheque">
                                <div class="p-2 bg-white rounded-lg border border-slate-200 flex items-center justify-between">
                                    <span class="font-bold text-slate-700 text-xs">Bank Cheque</span>
                                    <div class="flex items-center gap-1">
                                        <button type="button" @click="openKycPreview('cheque', 'Bank Cancelled Cheque')" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1">
                                            <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                        </button>
                                        <a :href="'{{ url('documents/partner-kyc') }}/' + currentAgent.kyc_id + '?type=cancelled_cheque'" class="px-2 py-1 bg-[#06345B] hover:bg-[#084273] text-white rounded text-[11px] font-bold flex items-center gap-1" download>
                                            <i data-lucide="download" class="w-3 h-3"></i> Get
                                        </a>
                                    </div>
                                </div>
                            </template>
                            <template x-if="currentAgent?.has_gst">
                                <div class="p-2 bg-white rounded-lg border border-slate-200 flex items-center justify-between">
                                    <span class="font-bold text-slate-700 text-xs">GST Certificate</span>
                                    <div class="flex items-center gap-1">
                                        <button type="button" @click="openKycPreview('gst', 'GST Registration Certificate')" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1">
                                            <i data-lucide="eye" class="w-3 h-3 text-[#F4511E]"></i> View
                                        </button>
                                        <a :href="'{{ url('documents/partner-kyc') }}/' + currentAgent.kyc_id + '?type=gst_certificate'" class="px-2 py-1 bg-[#06345B] hover:bg-[#084273] text-white rounded text-[11px] font-bold flex items-center gap-1" download>
                                            <i data-lucide="download" class="w-3 h-3"></i> Get
                                        </a>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                    <template x-if="!currentAgent?.kyc_id">
                        <div class="p-3 bg-slate-100 rounded-lg text-slate-600 text-[11px]">
                            No separate KYC document uploads found on file.
                        </div>
                    </template>
                </div>

                <!-- Section 5: Performance Matrix -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-2">5. Lifetime Performance Metrics</span>
                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                            <span class="text-[10px] text-slate-400 uppercase font-bold block">Leads Sourced</span>
                            <span class="text-base font-black text-[#172B45]" x-text="currentAgent?.leads_count"></span>
                        </div>
                        <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                            <span class="text-[10px] text-slate-400 uppercase font-bold block">Applications</span>
                            <span class="text-base font-black text-[#06345B]" x-text="currentAgent?.apps_count"></span>
                        </div>
                        <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                            <span class="text-[10px] text-slate-400 uppercase font-bold block">Funded Volume</span>
                            <span class="text-base font-black text-[#F4511E]" x-text="'₹' + currentAgent?.disbursed_amount"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                <span class="text-[11px] text-slate-400">Partner profile authenticated against MySQL schema.</span>
                <button type="button" @click="detailsModal = false" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 font-bold text-xs text-slate-700">
                    Close Sheet
                </button>
            </div>
        </div>
    </div>

    <!-- DOCUMENT PREVIEW MODAL (Active DSA Partner KYC) -->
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
                            Partner: <span class="font-bold text-slate-700" x-text="activeDoc.applicant"></span>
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
