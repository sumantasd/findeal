@extends('layouts.portal')

@section('portal_title', 'Rate Schemes & Matrix - FINDEAL Admin')
@section('page_title', 'Loan Rate Schemes & Underwriting Matrix')

@section('portal_content')
<div x-data="{ 
    activeTab: 'catalog',
    addModal: false,
    editModal: false,
    viewModal: false,
    selectedScheme: null,
    currentScheme: {
        id: '',
        lender_id: '',
        product_id: '',
        scheme_name: '',
        interest_rate: '10.50',
        processing_fee_text: '1.0% to 2.0% + GST',
        tenure_options: '12 to 84 Months',
        min_cibil_score: '650',
        min_income: '25000',
        is_active: true
    },
    openEdit(s) {
        this.currentScheme = {
            id: s.id,
            lender_id: s.lender_id,
            product_id: s.product_id,
            scheme_name: s.scheme_name,
            interest_rate: s.interest_rate,
            processing_fee_text: s.processing_fee_text || '1.0% to 2.0% + GST',
            tenure_options: s.tenure_options || '12 to 84 Months',
            min_cibil_score: s.min_cibil_score || '650',
            min_income: s.min_income || '25000',
            is_active: Boolean(s.is_active)
        };
        this.editModal = true;
    },
    openView(s) {
        this.selectedScheme = s;
        this.viewModal = true;
    }
}" class="space-y-6">

    <!-- Header & Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#F4511E] transition">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.lenders') }}" class="hover:text-[#F4511E] transition">Banking Partners</a>
                <span>/</span>
                <span class="text-[#172B45]">Rate Schemes & Matrix</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Loan Schemes & Comparison Rate Matrix</h1>
            <p class="text-xs text-slate-500 font-medium">Configure bank-wise product pricing schemes, processing fee structures, and multi-lender comparison grids.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.lenders') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E8EDF3] text-slate-700 text-xs font-bold shadow-xs hover:bg-slate-50 transition">
                <i data-lucide="building-2" class="w-4 h-4 text-[#064A78]"></i> Lender Directory
            </a>
            <button @click="addModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D83B0D] text-white text-xs font-bold shadow-sm transition">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Add Rate Scheme
            </button>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Schemes</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">{{ $metrics['total'] ?? count($schemes) }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Configured Products</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center shrink-0">
                <i data-lucide="layers" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Active Schemes</span>
                <span class="text-2xl font-black text-emerald-600 mt-0.5 block">{{ $metrics['active'] ?? 0 }}</span>
                <span class="text-[10px] text-emerald-600 font-bold mt-1 inline-flex items-center gap-1">
                    <i data-lucide="check-circle" class="w-3 h-3"></i> Currently Routeable
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <i data-lucide="check-square" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Partner Banks</span>
                <span class="text-2xl font-black text-[#06345B] mt-0.5 block">{{ $metrics['lenders'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Active Financial Nodes</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="landmark" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Avg Interest Rate</span>
                <span class="text-2xl font-black text-[#F4511E] mt-0.5 block">{{ $metrics['avg_rate'] ?? '10.50' }}%</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Benchmark Platform APR</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#F4511E]/10 text-[#F4511E] flex items-center justify-center shrink-0">
                <i data-lucide="percent" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Tab Switching Header -->
    <div class="flex items-center gap-2 border-b border-[#E8EDF3]">
        <button @click="activeTab = 'catalog'" 
                :class="activeTab === 'catalog' ? 'border-[#F4511E] text-[#F4511E] font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold'"
                class="pb-3 px-4 border-b-2 text-xs transition flex items-center gap-2">
            <i data-lucide="list" class="w-4 h-4"></i> Scheme Catalog & Management
            <span class="px-2 py-0.5 rounded-full text-[10px]" :class="activeTab === 'catalog' ? 'bg-[#F4511E]/10 text-[#F4511E]' : 'bg-slate-100 text-slate-600'">
                {{ $schemes->total() }}
            </span>
        </button>

        <button @click="activeTab = 'matrix'" 
                :class="activeTab === 'matrix' ? 'border-[#06345B] text-[#06345B] font-black' : 'border-transparent text-slate-500 hover:text-slate-800 font-bold'"
                class="pb-3 px-4 border-b-2 text-xs transition flex items-center gap-2">
            <i data-lucide="grid" class="w-4 h-4"></i> Structured Comparison Rate Matrix
            <span class="px-2 py-0.5 rounded-full text-[10px]" :class="activeTab === 'matrix' ? 'bg-[#06345B]/10 text-[#06345B]' : 'bg-slate-100 text-slate-600'">
                Side-by-Side
            </span>
        </button>
    </div>

    <!-- TAB 1: SCHEME CATALOG & MANAGEMENT -->
    <div x-show="activeTab === 'catalog'" class="space-y-4">
        
        <!-- Filters Bar -->
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs">
            <form method="GET" action="{{ route('admin.lenders.schemes') }}" class="flex flex-col md:flex-row gap-3">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by scheme name, bank, or product..." 
                           class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:outline-none focus:border-[#064A78] text-[#172B45] placeholder-slate-400">
                </div>

                <div class="flex items-center gap-2 overflow-x-auto">
                    <select name="lender_id" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                        <option value="">All Lending Institutions</option>
                        @foreach($lenders as $l)
                            <option value="{{ $l->id }}" {{ request('lender_id') == $l->id ? 'selected' : '' }}>{{ $l->name }}</option>
                        @endforeach
                    </select>

                    <select name="product_id" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                        <option value="">All Loan Products</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>

                    <select name="status" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                        <option value="">All Statuses</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    <button type="submit" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition shrink-0 flex items-center gap-1.5">
                        <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply
                    </button>

                    @if(request()->hasAny(['search', 'lender_id', 'product_id', 'status']))
                        <a href="{{ route('admin.lenders.schemes') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition shrink-0">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Schemes Table -->
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-[#F8FAFC] text-slate-500 font-bold border-b border-[#E8EDF3] text-[11px] uppercase tracking-wider">
                            <th class="py-3.5 px-4">Scheme ID & Name</th>
                            <th class="py-3.5 px-4">Banking Partner</th>
                            <th class="py-3.5 px-4">Loan Category / Product</th>
                            <th class="py-3.5 px-4">Interest Rate</th>
                            <th class="py-3.5 px-4">Processing Fee</th>
                            <th class="py-3.5 px-4">Tenure Range</th>
                            <th class="py-3.5 px-4">Min CIBIL / Income</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8EDF3]">
                        @forelse($schemes as $scheme)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4">
                                    <button @click="openView({{ json_encode($scheme) }})" class="font-extrabold text-[#172B45] hover:text-[#F4511E] text-left block">
                                        {{ $scheme->scheme_name }}
                                    </button>
                                    <span class="text-[10px] text-slate-400 font-mono">SCH-{{ str_pad($scheme->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </td>

                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-md bg-slate-100 text-[#06345B] font-black text-[10px] flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($scheme->lender?->name ?? 'B', 0, 1)) }}
                                        </div>
                                        <span class="font-bold text-[#172B45]">{{ $scheme->lender?->name ?? 'Unassigned' }}</span>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-[#064A78] block">{{ $scheme->product?->name ?? 'General' }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $scheme->product?->category?->name ?? 'Loans' }}</span>
                                </td>

                                <td class="py-3.5 px-4 font-extrabold text-[#06345B]">
                                    {{ $scheme->interest_rate }}% <span class="text-[10px] text-slate-400 font-normal">p.a.</span>
                                </td>

                                <td class="py-3.5 px-4 text-slate-600 font-medium">
                                    {{ $scheme->processing_fee_text ?? '1.5% + GST' }}
                                </td>

                                <td class="py-3.5 px-4 text-slate-600 font-medium">
                                    {{ $scheme->tenure_options ?? '12 - 84 mos' }}
                                </td>

                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-emerald-600 block">{{ $scheme->min_cibil_score ?? 650 }}+ CIBIL</span>
                                    <span class="text-[10px] text-slate-400 font-semibold">Min ₹{{ number_format($scheme->min_income ?? 25000) }}/mo</span>
                                </td>

                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                        {{ $scheme->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                        {{ $scheme->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button @click="openView({{ json_encode($scheme) }})" title="View Details" class="p-1.5 rounded-lg bg-slate-100 hover:bg-[#06345B] hover:text-white text-slate-600 transition">
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        </button>

                                        <button @click="openEdit({{ json_encode($scheme) }})" title="Edit Scheme" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                        </button>

                                        <form action="{{ route('admin.lenders.schemes.destroy', $scheme->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this rate scheme?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete Scheme" class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 transition">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-12 text-center text-slate-400">
                                    <i data-lucide="layers" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                    <p class="font-bold text-sm text-slate-600">No loan rate schemes found</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Create your first scheme using the Add Rate Scheme button above.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($schemes->hasPages())
                <div class="p-4 border-t border-[#E8EDF3]">
                    {{ $schemes->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- TAB 2: STRUCTURED COMPARISON RATE MATRIX -->
    <div x-show="activeTab === 'matrix'" class="space-y-6" x-cloak>
        <div class="bg-white p-5 rounded-3xl border border-[#E8EDF3] shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4 pb-4 border-b border-[#E8EDF3]">
                <div>
                    <h3 class="text-sm font-black text-[#172B45] flex items-center gap-2">
                        <i data-lucide="grid" class="w-4 h-4 text-[#F4511E]"></i> Multi-Lender Rate Comparison Matrix
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Side-by-side benchmarking of interest rates, fees, tenure, and credit score requirements across institutional lenders.</p>
                </div>
                <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                    {{ count($matrixProducts) }} Product Categories Mapped
                </span>
            </div>

            <div class="space-y-6">
                @forelse($matrixProducts as $prod)
                    <div class="rounded-2xl border border-[#E8EDF3] overflow-hidden">
                        <div class="bg-[#F8FAFC] px-4 py-3 border-b border-[#E8EDF3] flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#F4511E]"></span>
                                <h4 class="text-xs font-black text-[#172B45] uppercase tracking-wider">{{ $prod->name }}</h4>
                                <span class="text-[10px] text-slate-400">({{ count($prod->schemes) }} Active Lender Schemes)</span>
                            </div>
                            <span class="text-[11px] font-bold text-[#06345B]">
                                Ticket Range: ₹{{ number_format($prod->min_amount) }} - ₹{{ number_format($prod->max_amount) }}
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="bg-white text-slate-400 font-bold border-b border-[#E8EDF3] text-[10px] uppercase">
                                        <th class="py-2.5 px-4">Lending Partner</th>
                                        <th class="py-2.5 px-4">Scheme Name</th>
                                        <th class="py-2.5 px-4">Interest Rate</th>
                                        <th class="py-2.5 px-4">Processing Fee</th>
                                        <th class="py-2.5 px-4">Tenure Range</th>
                                        <th class="py-2.5 px-4">Min CIBIL</th>
                                        <th class="py-2.5 px-4">Min Monthly Income</th>
                                        <th class="py-2.5 px-4 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E8EDF3]">
                                    @foreach($prod->schemes as $s)
                                        <tr class="hover:bg-slate-50/70 transition">
                                            <td class="py-2.5 px-4 font-bold text-[#172B45] flex items-center gap-2">
                                                <div class="w-5 h-5 rounded-md bg-[#06345B]/10 text-[#06345B] text-[9px] font-black flex items-center justify-center">
                                                    {{ strtoupper(substr($s->lender?->name ?? 'L', 0, 1)) }}
                                                </div>
                                                {{ $s->lender?->name ?? 'Partner' }}
                                            </td>
                                            <td class="py-2.5 px-4 font-semibold text-slate-700">{{ $s->scheme_name }}</td>
                                            <td class="py-2.5 px-4 font-black text-[#F4511E]">{{ $s->interest_rate }}% p.a.</td>
                                            <td class="py-2.5 px-4 text-slate-600">{{ $s->processing_fee_text ?? '1.5% + GST' }}</td>
                                            <td class="py-2.5 px-4 text-slate-600">{{ $s->tenure_options ?? '12 - 84 mos' }}</td>
                                            <td class="py-2.5 px-4 font-bold text-emerald-600">{{ $s->min_cibil_score ?? 650 }}+</td>
                                            <td class="py-2.5 px-4 font-semibold text-slate-700">₹{{ number_format($s->min_income ?? 25000) }}</td>
                                            <td class="py-2.5 px-4 text-right">
                                                <button @click="openEdit({{ json_encode($s) }})" class="text-[#06345B] font-bold hover:underline text-[11px]">
                                                    Edit
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-slate-400">
                        <p class="font-bold">No mapped comparison matrix data available</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Add Scheme Modal -->
    <div x-show="addModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="addModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-[#F4511E]"></i> Create Loan Rate Scheme
                </h3>
                <button @click="addModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.lenders.schemes.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Scheme Title *</label>
                    <input type="text" name="scheme_name" required placeholder="e.g. HDFC Express Home Loan - Festival Special" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Banking Partner *</label>
                        <select name="lender_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            @foreach($lenders as $l)
                                <option value="{{ $l->id }}">{{ $l->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Loan Product *</label>
                        <select name="product_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            @foreach($products as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Interest Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="interest_rate" value="10.50" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Processing Fee Text</label>
                        <input type="text" name="processing_fee_text" value="1.0% to 2.0% + GST" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Tenure Options</label>
                        <input type="text" name="tenure_options" value="12 to 84 Months" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min CIBIL Score</label>
                        <input type="number" name="min_cibil_score" value="650" min="300" max="900" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Min Monthly Income (₹)</label>
                    <input type="number" name="min_income" value="25000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="addModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Save Rate Scheme
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Scheme Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="editModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#064A78]"></i> Edit Rate Scheme
                </h3>
                <button @click="editModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/lenders/schemes') }}/' + currentScheme.id" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Scheme Title *</label>
                    <input type="text" name="scheme_name" x-model="currentScheme.scheme_name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Interest Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="interest_rate" x-model="currentScheme.interest_rate" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Processing Fee Text</label>
                        <input type="text" name="processing_fee_text" x-model="currentScheme.processing_fee_text" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Tenure Options</label>
                        <input type="text" name="tenure_options" x-model="currentScheme.tenure_options" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min CIBIL Score</label>
                        <input type="number" name="min_cibil_score" x-model="currentScheme.min_cibil_score" min="300" max="900" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Min Monthly Income (₹)</label>
                    <input type="number" name="min_income" x-model="currentScheme.min_income" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="scheme_is_active" name="is_active" value="1" :checked="currentScheme.is_active" class="rounded text-[#06345B]">
                    <label for="scheme_is_active" class="font-bold text-slate-700">Scheme is active and available in loan recommendations</label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Update Scheme
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
