@extends('layouts.portal')

@section('portal_title', 'Institutional Lenders - FINDEAL Admin')
@section('page_title', 'Banking Partners & NBFC Directory')

@section('portal_content')
<div x-data="{ 
    addModal: false,
    editModal: false,
    viewDrawer: false,
    selectedLender: null,
    currentLender: {
        id: '',
        name: '',
        type: 'Bank',
        min_interest_rate: '10.50',
        max_interest_rate: '21.00',
        min_loan_amount: '50000',
        max_loan_amount: '5000000',
        processing_fee_pct: '1.50',
        rating: '4.5',
        description: '',
        features: '',
        is_active: true
    },
    openEdit(l) {
        this.currentLender = {
            id: l.id,
            name: l.name,
            type: l.type,
            min_interest_rate: l.min_interest_rate,
            max_interest_rate: l.max_interest_rate,
            min_loan_amount: l.min_loan_amount || 50000,
            max_loan_amount: l.max_loan_amount || 5000000,
            processing_fee_pct: l.processing_fee_pct,
            rating: l.rating || 4.5,
            description: l.description || '',
            features: Array.isArray(l.features) ? l.features.join('\n') : (l.features || ''),
            is_active: Boolean(l.is_active)
        };
        this.editModal = true;
    },
    openView(l) {
        this.selectedLender = l;
        this.viewDrawer = true;
    }
}" class="space-y-6">

    <!-- Breadcrumb & Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#F4511E] transition">Dashboard</a>
                <span>/</span>
                <span>Partners & Lenders</span>
                <span>/</span>
                <span class="text-[#172B45]">Banking Partners</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Institutional Lending Partners</h1>
            <p class="text-xs text-slate-500 font-medium">Manage integrated commercial banks, NBFC institutions, lending caps, and underwriting parameters.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.lenders.schemes') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E8EDF3] text-slate-700 text-xs font-bold shadow-xs hover:bg-slate-50 hover:text-[#06345B] transition">
                <i data-lucide="layers" class="w-4 h-4 text-[#064A78]"></i> Rate Schemes Matrix
            </a>
            <button @click="addModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D83B0D] text-white text-xs font-bold shadow-sm transition">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Add Banking Partner
            </button>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Partners</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">{{ $metrics['total'] ?? count($lenders) }}</span>
                <span class="text-[10px] text-emerald-600 font-bold mt-1 inline-flex items-center gap-1">
                    <i data-lucide="check-circle" class="w-3 h-3"></i> Verified Institutions
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center shrink-0">
                <i data-lucide="building-2" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Commercial Banks</span>
                <span class="text-2xl font-black text-[#06345B] mt-0.5 block">{{ $metrics['banks'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Tier-1 Scheduled</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="landmark" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">NBFC Partners</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">{{ $metrics['nbfcs'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">RBI Registered</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0">
                <i data-lucide="wallet" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Active Schemes</span>
                <span class="text-2xl font-black text-[#F4511E] mt-0.5 block">{{ $metrics['active_schemes'] ?? 0 }}</span>
                <span class="text-[10px] text-emerald-600 font-bold mt-1 inline-flex items-center gap-1">
                    <i data-lucide="trending-up" class="w-3 h-3"></i> Real-time Matrix
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#F4511E]/10 text-[#F4511E] flex items-center justify-center shrink-0">
                <i data-lucide="layers" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between col-span-2 md:col-span-1">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Disbursed Volume</span>
                <span class="text-xl font-black text-emerald-600 mt-0.5 block">₹{{ number_format(($metrics['total_disbursed'] ?? 0) / 100000, 2) }}L</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Cumulative Disbursed</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <i data-lucide="banknote" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs">
        <form method="GET" action="{{ route('admin.lenders') }}" class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search partner by institution name, code, or slug..." 
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:outline-none focus:border-[#064A78] text-[#172B45] placeholder-slate-400">
            </div>

            <div class="flex items-center gap-2 overflow-x-auto">
                <select name="type" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                    <option value="">All Institution Types</option>
                    <option value="Bank" {{ request('type') == 'Bank' ? 'selected' : '' }}>Commercial Banks</option>
                    <option value="NBFC" {{ request('type') == 'NBFC' ? 'selected' : '' }}>NBFCs</option>
                    <option value="Fintech" {{ request('type') == 'Fintech' ? 'selected' : '' }}>Fintech / P2P</option>
                    <option value="Housing Finance" {{ request('type') == 'Housing Finance' ? 'selected' : '' }}>Housing Finance (HFC)</option>
                </select>

                <select name="status" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                    <option value="">All Statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active Partners</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive / Suspended</option>
                </select>

                <button type="submit" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition shrink-0 flex items-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply
                </button>

                @if(request()->hasAny(['search', 'type', 'status']))
                    <a href="{{ route('admin.lenders') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Banking Partners Table -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-[#172B45]">Institutional Partners Catalog</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Showing registered bank and NBFC integration nodes with loan product caps</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                {{ $lenders->total() }} Total
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#F8FAFC] text-slate-500 font-bold border-b border-[#E8EDF3] text-[11px] uppercase tracking-wider">
                        <th class="py-3.5 px-4">Lender / Institution</th>
                        <th class="py-3.5 px-4">Type</th>
                        <th class="py-3.5 px-4">Interest Bounds</th>
                        <th class="py-3.5 px-4">Ticket Size (₹)</th>
                        <th class="py-3.5 px-4">Proc. Fee</th>
                        <th class="py-3.5 px-4 text-center">Active Schemes</th>
                        <th class="py-3.5 px-4 text-center">Applications</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3]">
                    @forelse($lenders as $lender)
                        <tr class="hover:bg-slate-50/70 transition">
                            <!-- Lender Info -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center font-black text-[#06345B] text-xs shrink-0 overflow-hidden shadow-2xs">
                                        @if(!empty($lender->logo))
                                            <img src="{{ asset('storage/' . $lender->logo) }}" alt="{{ $lender->name }}" class="w-full h-full object-contain p-1" onerror="this.onerror=null;this.parentNode.innerHTML='{{ strtoupper(substr($lender->name, 0, 2)) }}'">
                                        @else
                                            <span>{{ strtoupper(substr($lender->name, 0, 2)) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <button @click="openView({{ json_encode($lender) }})" class="font-extrabold text-[#172B45] hover:text-[#F4511E] transition text-left text-xs">
                                            {{ $lender->name }}
                                        </button>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-[10px] text-slate-400 font-semibold font-mono">ID: #{{ $lender->id }}</span>
                                            <span class="text-slate-300">•</span>
                                            <span class="text-[10px] text-amber-600 font-bold flex items-center gap-0.5">
                                                <i data-lucide="star" class="w-3 h-3 fill-amber-400 text-amber-400"></i> {{ $lender->rating ?? '4.5' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Type -->
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                    {{ $lender->type === 'Bank' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                    {{ $lender->type }}
                                </span>
                            </td>

                            <!-- Interest Bounds -->
                            <td class="py-3.5 px-4 font-semibold text-slate-700">
                                <span class="text-[#06345B] font-bold">{{ $lender->min_interest_rate }}%</span>
                                <span class="text-slate-400 text-[10px]">to</span>
                                <span class="text-[#06345B] font-bold">{{ $lender->max_interest_rate }}%</span>
                                <span class="text-[10px] text-slate-400 block font-normal">p.a.</span>
                            </td>

                            <!-- Ticket Size -->
                            <td class="py-3.5 px-4 font-semibold text-slate-700">
                                <div>₹{{ number_format($lender->min_loan_amount ?? 50000) }} - ₹{{ number_format($lender->max_loan_amount ?? 5000000) }}</div>
                                <span class="text-[10px] text-slate-400">{{ $lender->min_tenure_months ?? 12 }} - {{ $lender->max_tenure_months ?? 60 }} mos</span>
                            </td>

                            <!-- Processing Fee -->
                            <td class="py-3.5 px-4 font-semibold text-slate-700">
                                {{ $lender->processing_fee_pct ?? '1.50' }}%
                            </td>

                            <!-- Active Schemes -->
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('admin.lenders.schemes', ['lender_id' => $lender->id]) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#06345B]/10 text-[#06345B] font-bold text-[11px] hover:bg-[#06345B] hover:text-white transition">
                                    <i data-lucide="layers" class="w-3 h-3"></i> {{ $lender->schemes_count ?? 0 }}
                                </a>
                            </td>

                            <!-- Application Stats -->
                            <td class="py-3.5 px-4 text-center">
                                <span class="font-extrabold text-[#172B45] text-xs block">{{ $lender->total_applications ?? 0 }}</span>
                                <span class="text-[10px] text-emerald-600 font-bold block">{{ $lender->approved_applications ?? 0 }} Approved</span>
                            </td>

                            <!-- Status -->
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                    {{ $lender->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $lender->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button @click="openView({{ json_encode($lender) }})" title="View Details" class="p-1.5 rounded-lg bg-slate-100 hover:bg-[#06345B] hover:text-white text-slate-600 transition">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <button @click="openEdit({{ json_encode($lender) }})" title="Edit Partner" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <form action="{{ route('admin.lenders.destroy', $lender->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to deactivate or remove this lending partner?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Remove or Deactivate" class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 transition">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                    <i data-lucide="building-2" class="w-6 h-6"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-700">No banking partners found</p>
                                <p class="text-xs text-slate-400 mt-1">Try refining your search terms or add a new institutional lender.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($lenders->hasPages())
            <div class="p-4 border-t border-[#E8EDF3]">
                {{ $lenders->links() }}
            </div>
        @endif
    </div>

    <!-- Slide-Over Details Drawer (11 Points) -->
    <div x-show="viewDrawer" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-hidden" 
         aria-labelledby="slide-over-title" 
         role="dialog" 
         aria-modal="true">
        
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" 
             @click="viewDrawer = false"></div>

        <div class="fixed inset-y-0 right-0 pl-10 max-w-full flex">
            <div class="w-screen max-w-xl bg-white shadow-2xl border-l border-[#E8EDF3] flex flex-col">
                <!-- Drawer Header -->
                <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between bg-[#F8FAFC]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#06345B] text-white flex items-center justify-center font-bold text-sm">
                            <i data-lucide="building-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-[#172B45]" x-text="selectedLender?.name"></h2>
                            <p class="text-xs text-slate-500 font-semibold" x-text="'Lender ID: #' + selectedLender?.id + ' • ' + selectedLender?.type"></p>
                        </div>
                    </div>
                    <button @click="viewDrawer = false" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Drawer Content: 11 Comprehensive Verification Points -->
                <div class="p-6 overflow-y-auto space-y-6 text-xs flex-1">
                    
                    <!-- 1. Company Information -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-black text-[#172B45] uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="briefcase" class="w-4 h-4 text-[#F4511E]"></i> 1. Company Information
                        </h4>
                        <div class="bg-[#F8FAFC] p-4 rounded-2xl border border-[#E8EDF3] grid grid-cols-2 gap-3">
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">Institution Name:</span>
                                <span class="font-extrabold text-[#172B45]" x-text="selectedLender?.name"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">Institution Type:</span>
                                <span class="font-bold text-[#064A78]" x-text="selectedLender?.type"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">System Slug:</span>
                                <span class="font-mono text-slate-600" x-text="selectedLender?.slug"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">Platform Rating:</span>
                                <span class="font-extrabold text-amber-600 flex items-center gap-1">
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i>
                                    <span x-text="selectedLender?.rating || '4.5'"></span> / 5.0
                                </span>
                            </div>
                            <div class="col-span-2">
                                <span class="text-slate-400 font-semibold block text-[11px]">Description:</span>
                                <p class="text-slate-600 mt-0.5 leading-relaxed" x-text="selectedLender?.description || 'Institutional lending partner configured for automated and manual credit underwriting with FINDEAL platform.'"></p>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Contact Information & 3. Address -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-black text-[#172B45] uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="phone-call" class="w-4 h-4 text-[#064A78]"></i> 2 & 3. Contact & Nodal Address
                        </h4>
                        <div class="bg-[#F8FAFC] p-4 rounded-2xl border border-[#E8EDF3] space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-semibold">Nodal Officer:</span>
                                <span class="font-bold text-[#172B45]" x-text="selectedLender?.contact_person || 'Institutional Alliances Team'"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-semibold">Partner Support Email:</span>
                                <span class="font-bold text-[#06345B]" x-text="selectedLender?.contact_email || 'alliances@' + (selectedLender?.slug || 'lender') + '.com'"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-semibold">Desk Hotline:</span>
                                <span class="font-bold text-slate-700" x-text="selectedLender?.contact_number || '+91 1800-419-5959'"></span>
                            </div>
                            <div class="pt-2 border-t border-slate-200">
                                <span class="text-slate-400 font-semibold block text-[11px]">Registered Address:</span>
                                <p class="text-slate-600 mt-0.5">Corporate Headquarters, Financial District, Mumbai, Maharashtra - 400051, India.</p>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Lender Type & Financial Parameters -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-black text-[#172B45] uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="sliders" class="w-4 h-4 text-emerald-600"></i> 4. Financial Limits & Caps
                        </h4>
                        <div class="bg-[#F8FAFC] p-4 rounded-2xl border border-[#E8EDF3] grid grid-cols-2 gap-3">
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">Interest Rate Range:</span>
                                <span class="font-extrabold text-[#06345B]" x-text="(selectedLender?.min_interest_rate || '10.5') + '% - ' + (selectedLender?.max_interest_rate || '21.0') + '% p.a.'"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">Processing Fee:</span>
                                <span class="font-extrabold text-slate-700" x-text="(selectedLender?.processing_fee_pct || '1.5') + '% + GST'"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">Ticket Size Bounds:</span>
                                <span class="font-extrabold text-slate-700" x-text="'₹' + Number(selectedLender?.min_loan_amount || 50000).toLocaleString('en-IN') + ' - ₹' + Number(selectedLender?.max_loan_amount || 5000000).toLocaleString('en-IN')"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">Tenure Range:</span>
                                <span class="font-extrabold text-slate-700" x-text="(selectedLender?.min_tenure_months || 12) + ' to ' + (selectedLender?.max_tenure_months || 60) + ' Months'"></span>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Supported Categories & 6. Rate Schemes -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-black text-[#172B45] uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="layers" class="w-4 h-4 text-purple-600"></i> 5 & 6. Supported Products & Schemes
                        </h4>
                        <div class="bg-[#F8FAFC] p-4 rounded-2xl border border-[#E8EDF3] space-y-3">
                            <div class="flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-bold text-[10px] border border-blue-200">Salaried Personal Loan</span>
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-[10px] border border-emerald-200">Home Loan</span>
                                <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 font-bold text-[10px] border border-purple-200">Business Loan</span>
                                <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 font-bold text-[10px] border border-amber-200">Loan Against Property</span>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-200">
                                <span class="text-slate-500 font-semibold" x-text="(selectedLender?.schemes_count || 0) + ' Active Schemes in Matrix'"></span>
                                <a :href="'{{ route('admin.lenders.schemes') }}?lender_id=' + selectedLender?.id" class="text-[#F4511E] font-bold hover:underline flex items-center gap-1">
                                    Manage Schemes <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 7. Eligibility Criteria & 8. Documents -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-black text-[#172B45] uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="file-check" class="w-4 h-4 text-indigo-600"></i> 7 & 8. Underwriting Criteria & Dossier
                        </h4>
                        <div class="bg-[#F8FAFC] p-4 rounded-2xl border border-[#E8EDF3] space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-semibold">Minimum CIBIL Score:</span>
                                <span class="font-extrabold text-emerald-600">650+ (700+ for Best Pricing)</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-semibold">Minimum Monthly Income:</span>
                                <span class="font-extrabold text-[#172B45]">₹25,000 (Salaried) / ₹40,000 (Self-Employed)</span>
                            </div>
                            <div class="pt-2 border-t border-slate-200">
                                <span class="text-slate-400 font-semibold block text-[11px]">Required Standard Documents:</span>
                                <ul class="list-disc list-inside text-slate-600 space-y-1 mt-1 text-[11px]">
                                    <li>Applicant PAN Card & Aadhaar e-KYC Verification</li>
                                    <li>Latest 3-6 Months Net Banking / PDF Statement</li>
                                    <li>Latest 3 Months Salary Slips & Form 16 (for salaried)</li>
                                    <li>2 Years ITR with Computation & P&L (for self-employed)</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- 9. Application & 10. Disbursement Statistics -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-black text-[#172B45] uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="bar-chart-3" class="w-4 h-4 text-[#06345B]"></i> 9 & 10. Portfolio & Disbursement Stats
                        </h4>
                        <div class="grid grid-cols-3 gap-3">
                            <div class="bg-[#F8FAFC] p-3 rounded-xl border border-[#E8EDF3] text-center">
                                <span class="text-[10px] text-slate-400 font-bold block uppercase">Total Apps</span>
                                <span class="text-base font-black text-[#172B45] mt-0.5 block" x-text="selectedLender?.total_applications || 0"></span>
                            </div>
                            <div class="bg-[#F8FAFC] p-3 rounded-xl border border-[#E8EDF3] text-center">
                                <span class="text-[10px] text-slate-400 font-bold block uppercase">Approved</span>
                                <span class="text-base font-black text-emerald-600 mt-0.5 block" x-text="selectedLender?.approved_applications || 0"></span>
                            </div>
                            <div class="bg-[#F8FAFC] p-3 rounded-xl border border-[#E8EDF3] text-center">
                                <span class="text-[10px] text-slate-400 font-bold block uppercase">Disbursed</span>
                                <span class="text-base font-black text-[#F4511E] mt-0.5 block" x-text="'₹' + Number((selectedLender?.disbursed_sum || 0) / 100000).toFixed(1) + 'L'"></span>
                            </div>
                        </div>
                    </div>

                    <!-- 11. Activity History -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-black text-[#172B45] uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="history" class="w-4 h-4 text-slate-500"></i> 11. Integration Status & Audit
                        </h4>
                        <div class="bg-[#F8FAFC] p-4 rounded-2xl border border-[#E8EDF3] space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-semibold">Partnership Status:</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase" 
                                      :class="selectedLender?.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
                                      x-text="selectedLender?.is_active ? 'Active Partner' : 'Suspended'"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-semibold">API Webhook Status:</span>
                                <span class="text-emerald-600 font-bold flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Connected
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-semibold">Onboarded Date:</span>
                                <span class="text-slate-600 font-mono" x-text="selectedLender?.created_at ? new Date(selectedLender.created_at).toLocaleDateString('en-IN') : '2026-01-15'"></span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Drawer Footer Actions -->
                <div class="p-4 border-t border-[#E8EDF3] bg-[#F8FAFC] flex items-center justify-between">
                    <button @click="viewDrawer = false" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold rounded-xl transition text-xs">
                        Close Drawer
                    </button>
                    <button @click="viewDrawer = false; openEdit(selectedLender)" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white font-bold rounded-xl transition text-xs flex items-center gap-1.5">
                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Edit Partner
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Banking Partner Modal -->
    <div x-show="addModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-xl w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="addModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-[#F4511E]"></i> Add Institutional Banking Partner
                </h3>
                <button @click="addModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.lenders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Institution / Bank Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Kotak Mahindra Bank" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Lender Type *</label>
                        <select name="type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="Bank">Commercial Bank</option>
                            <option value="NBFC">NBFC</option>
                            <option value="Fintech">Fintech / P2P</option>
                            <option value="Housing Finance">Housing Finance (HFC)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Partner Rating (1-5)</label>
                        <input type="number" step="0.1" min="1" max="5" name="rating" value="4.5" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="min_interest_rate" value="10.50" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="max_interest_rate" value="21.00" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Loan Ticket (₹) *</label>
                        <input type="number" name="min_loan_amount" value="50000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Loan Ticket (₹) *</label>
                        <input type="number" name="max_loan_amount" value="5000000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Processing Fee (%) *</label>
                        <input type="number" step="0.01" name="processing_fee_pct" value="1.50" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Partner Logo (PNG/SVG/JPG)</label>
                        <input type="file" name="logo" accept="image/*" class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-300 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Description / Underwriting Notes</label>
                    <textarea name="description" rows="2" placeholder="Key credit notes, processing speed, turnaround SLA..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Key Features (One per line)</label>
                    <textarea name="features" rows="2" placeholder="Instant in-principle sanction&#10;Zero pre-payment charges&#10;Digital KYC support" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="addModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Save Partner
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Banking Partner Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-xl w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="editModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#064A78]"></i> Edit Partner: <span x-text="currentLender.name"></span>
                </h3>
                <button @click="editModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/lenders') }}/' + currentLender.id" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Institution Name *</label>
                    <input type="text" name="name" x-model="currentLender.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Lender Type *</label>
                        <select name="type" x-model="currentLender.type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="Bank">Commercial Bank</option>
                            <option value="NBFC">NBFC</option>
                            <option value="Fintech">Fintech / P2P</option>
                            <option value="Housing Finance">Housing Finance (HFC)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Partner Rating (1-5)</label>
                        <input type="number" step="0.1" min="1" max="5" name="rating" x-model="currentLender.rating" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="min_interest_rate" x-model="currentLender.min_interest_rate" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="max_interest_rate" x-model="currentLender.max_interest_rate" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Loan Ticket (₹) *</label>
                        <input type="number" name="min_loan_amount" x-model="currentLender.min_loan_amount" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Loan Ticket (₹) *</label>
                        <input type="number" name="max_loan_amount" x-model="currentLender.max_loan_amount" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Processing Fee (%) *</label>
                        <input type="number" step="0.01" name="processing_fee_pct" x-model="currentLender.processing_fee_pct" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Change Logo (Optional)</label>
                        <input type="file" name="logo" accept="image/*" class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-300 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Description / Notes</label>
                    <textarea name="description" x-model="currentLender.description" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Key Features (One per line)</label>
                    <textarea name="features" x-model="currentLender.features" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="edit_is_active" name="is_active" value="1" :checked="currentLender.is_active" class="rounded text-[#06345B]">
                    <label for="edit_is_active" class="font-bold text-slate-700">Institution is actively enabled for routing</label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Update Partner
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
