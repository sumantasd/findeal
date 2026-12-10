@extends('layouts.portal')

@section('portal_title', 'Loan Products - FINDEAL Admin')
@section('page_title', 'Financial Loan Products Catalog')

@section('portal_content')
<div x-data="{ 
    addModal: false,
    editModal: false,
    viewDrawer: false,
    selectedProduct: null,
    currentProduct: {
        id: '',
        category_id: '',
        name: '',
        short_description: '',
        full_description: '',
        min_amount: '25000',
        max_amount: '5000000',
        min_rate: '8.50',
        max_rate: '21.00',
        min_tenure: '12',
        max_tenure: '84',
        processing_fee: 'Up to 2.5%',
        eligibility_criteria: '',
        required_documents: '',
        features: '',
        is_featured: false,
        is_active: true,
        sort_order: 0
    },
    openEdit(p) {
        this.currentProduct = {
            id: p.id,
            category_id: p.category_id,
            name: p.name,
            short_description: p.short_description || '',
            full_description: p.full_description || '',
            min_amount: p.min_amount || 25000,
            max_amount: p.max_amount || 5000000,
            min_rate: p.min_rate || 8.50,
            max_rate: p.max_rate || 21.00,
            min_tenure: p.min_tenure || 12,
            max_tenure: p.max_tenure || 84,
            processing_fee: p.processing_fee || 'Up to 2.5%',
            eligibility_criteria: p.eligibility_criteria || '',
            required_documents: p.required_documents || '',
            features: Array.isArray(p.features) ? p.features.join('\n') : (p.features || ''),
            is_featured: Boolean(p.is_featured),
            is_active: Boolean(p.is_active),
            sort_order: p.sort_order || 0
        };
        this.editModal = true;
    },
    openView(p) {
        this.selectedProduct = p;
        this.viewDrawer = true;
    }
}" class="space-y-6">

    <!-- Breadcrumb & Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#F4511E] transition">Dashboard</a>
                <span>/</span>
                <span>Financial Products</span>
                <span>/</span>
                <span class="text-[#172B45]">Loan Products Catalog</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Loan Products Management</h1>
            <p class="text-xs text-slate-500 font-medium">Manage financial loan offerings, eligibility rules, underwriting documentation checklists, and public portal display.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <button @click="addModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D83B0D] text-white text-xs font-bold shadow-sm transition">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Add Loan Product
            </button>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Products</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">{{ $metrics['total'] ?? count($products) }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Full Catalog</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center shrink-0">
                <i data-lucide="package" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Active Offerings</span>
                <span class="text-2xl font-black text-emerald-600 mt-0.5 block">{{ $metrics['active'] ?? 0 }}</span>
                <span class="text-[10px] text-emerald-600 font-bold mt-1 inline-flex items-center gap-1">
                    <i data-lucide="check-circle" class="w-3 h-3"></i> Routeable on FINDEAL
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <i data-lucide="check-square" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Featured on Web</span>
                <span class="text-2xl font-black text-[#F4511E] mt-0.5 block">{{ $metrics['featured'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Homepage Highlights</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#F4511E]/10 text-[#F4511E] flex items-center justify-center shrink-0">
                <i data-lucide="sparkles" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Loan Categories</span>
                <span class="text-2xl font-black text-[#06345B] mt-0.5 block">{{ $metrics['categories'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Retail & Commercial</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="grid" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs">
        <form method="GET" action="{{ route('admin.products') }}" class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by product name, slug, or keywords..." 
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:outline-none focus:border-[#064A78] text-[#172B45] placeholder-slate-400">
            </div>

            <div class="flex items-center gap-2 overflow-x-auto">
                <select name="category_id" class="px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] bg-white text-slate-700 font-medium focus:outline-none focus:border-[#064A78]">
                    <option value="">All Loan Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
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

                @if(request()->hasAny(['search', 'category_id', 'status']))
                    <a href="{{ route('admin.products') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Loan Products Table -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-[#172B45]">Configured Loan Products</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Showing active and draft financial products with rate parameters and banking scheme mappings</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                {{ $products->total() }} Products
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#F8FAFC] text-slate-500 font-bold border-b border-[#E8EDF3] text-[11px] uppercase tracking-wider">
                        <th class="py-3.5 px-4">Product Name</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4">Rate Bounds</th>
                        <th class="py-3.5 px-4">Ticket Size (₹)</th>
                        <th class="py-3.5 px-4">Tenure Range</th>
                        <th class="py-3.5 px-4 text-center">Associated Schemes</th>
                        <th class="py-3.5 px-4 text-center">Featured</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3]">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50/70 transition">
                            <!-- Product Name & ID -->
                            <td class="py-3.5 px-4">
                                <button @click="openView({{ json_encode($product) }})" class="font-extrabold text-[#172B45] hover:text-[#F4511E] text-left text-xs block">
                                    {{ $product->name }}
                                </button>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-[10px] text-slate-400 font-mono">ID: #{{ $product->id }}</span>
                                    <span class="text-slate-300">•</span>
                                    <span class="text-[10px] text-slate-400 font-mono">Order: {{ $product->sort_order ?? 0 }}</span>
                                </div>
                            </td>

                            <!-- Category -->
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-slate-100 text-[#06345B] border border-slate-200">
                                    {{ $product->category?->name ?? 'Uncategorized' }}
                                </span>
                            </td>

                            <!-- Rate Bounds -->
                            <td class="py-3.5 px-4 font-semibold text-slate-700">
                                <span class="text-[#06345B] font-bold">{{ $product->min_rate }}%</span>
                                <span class="text-slate-400 text-[10px]">to</span>
                                <span class="text-[#06345B] font-bold">{{ $product->max_rate }}%</span>
                                <span class="text-[10px] text-slate-400 block font-normal">p.a.</span>
                            </td>

                            <!-- Ticket Size -->
                            <td class="py-3.5 px-4 font-semibold text-slate-700">
                                <div>₹{{ number_format($product->min_amount) }} - ₹{{ number_format($product->max_amount) }}</div>
                                <span class="text-[10px] text-slate-400">Fee: {{ $product->processing_fee }}</span>
                            </td>

                            <!-- Tenure Range -->
                            <td class="py-3.5 px-4 font-semibold text-slate-700">
                                {{ $product->min_tenure }} - {{ $product->max_tenure }} Months
                            </td>

                            <!-- Associated Schemes -->
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('admin.lenders.schemes', ['product_id' => $product->id]) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#06345B]/10 text-[#06345B] font-bold text-[11px] hover:bg-[#06345B] hover:text-white transition">
                                    <i data-lucide="layers" class="w-3 h-3"></i> {{ count($product->schemes ?? []) }} Schemes
                                </a>
                            </td>

                            <!-- Featured -->
                            <td class="py-3.5 px-4 text-center">
                                @if($product->is_featured)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold border border-amber-200">
                                        <i data-lucide="sparkles" class="w-3 h-3 fill-amber-400"></i> Featured
                                    </span>
                                @else
                                    <span class="text-[11px] text-slate-400 font-semibold">—</span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                    {{ $product->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button @click="openView({{ json_encode($product) }})" title="View Details" class="p-1.5 rounded-lg bg-slate-100 hover:bg-[#06345B] hover:text-white text-slate-600 transition">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <button @click="openEdit({{ json_encode($product) }})" title="Edit Product" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <a href="{{ url('/loan/' . $product->slug) }}" target="_blank" title="View Public Website" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this loan product?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete Product" class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 transition">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-400">
                                <i data-lucide="package" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p class="font-bold text-sm text-slate-600">No loan products found</p>
                                <p class="text-xs text-slate-400 mt-0.5">Add a new financial product to get started.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-[#E8EDF3]">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Product Details Slide-Over Drawer -->
    <div x-show="viewDrawer" x-cloak class="fixed inset-0 z-50 overflow-hidden" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" @click="viewDrawer = false"></div>

        <div class="fixed inset-y-0 right-0 pl-10 max-w-full flex">
            <div class="w-screen max-w-xl bg-white shadow-2xl border-l border-[#E8EDF3] flex flex-col">
                <!-- Header -->
                <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between bg-[#F8FAFC]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#F4511E] text-white flex items-center justify-center font-bold text-sm shadow-xs">
                            <i data-lucide="package" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-[#172B45]" x-text="selectedProduct?.name"></h2>
                            <p class="text-xs text-slate-500 font-semibold" x-text="'Slug: /loan/' + selectedProduct?.slug"></p>
                        </div>
                    </div>
                    <button @click="viewDrawer = false" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Content -->
                <div class="p-6 overflow-y-auto space-y-6 text-xs flex-1">
                    <!-- Overview -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-black text-[#172B45] uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="info" class="w-4 h-4 text-[#064A78]"></i> Product Overview
                        </h4>
                        <div class="bg-[#F8FAFC] p-4 rounded-2xl border border-[#E8EDF3] space-y-2">
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">Short Summary:</span>
                                <p class="text-[#172B45] font-bold mt-0.5" x-text="selectedProduct?.short_description"></p>
                            </div>
                            <div class="pt-2 border-t border-slate-200">
                                <span class="text-slate-400 font-semibold block text-[11px]">Full Product Description:</span>
                                <p class="text-slate-600 mt-0.5 leading-relaxed" x-text="selectedProduct?.full_description || 'Flexible financial solution designed to empower Indian borrowers with high-speed digital sanction and low APRs.'"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Bounds -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-black text-[#172B45] uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="sliders" class="w-4 h-4 text-emerald-600"></i> Financial Limits & Parameters
                        </h4>
                        <div class="bg-[#F8FAFC] p-4 rounded-2xl border border-[#E8EDF3] grid grid-cols-2 gap-3">
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">Interest Rate:</span>
                                <span class="font-extrabold text-[#06345B]" x-text="(selectedProduct?.min_rate || '8.5') + '% - ' + (selectedProduct?.max_rate || '21.0') + '% p.a.'"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">Loan Amount:</span>
                                <span class="font-extrabold text-[#172B45]" x-text="'₹' + Number(selectedProduct?.min_amount || 25000).toLocaleString('en-IN') + ' - ₹' + Number(selectedProduct?.max_amount || 5000000).toLocaleString('en-IN')"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">Tenure Bounds:</span>
                                <span class="font-extrabold text-slate-700" x-text="(selectedProduct?.min_tenure || 12) + ' to ' + (selectedProduct?.max_tenure || 84) + ' Months'"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-semibold block text-[11px]">Processing Fee:</span>
                                <span class="font-extrabold text-slate-700" x-text="selectedProduct?.processing_fee || 'Up to 2.5%'"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Eligibility Criteria -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-black text-[#172B45] uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="user-check" class="w-4 h-4 text-purple-600"></i> Eligibility Criteria
                        </h4>
                        <div class="bg-[#F8FAFC] p-4 rounded-2xl border border-[#E8EDF3]">
                            <p class="text-slate-700 whitespace-pre-line leading-relaxed" x-text="selectedProduct?.eligibility_criteria || '• Age: 21 to 65 years\n• Minimum Net Monthly Income: ₹25,000\n• Minimum CIBIL Score: 650+\n• Work Experience: Minimum 1 year'"></p>
                        </div>
                    </div>

                    <!-- Required Documents -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-black text-[#172B45] uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="file-text" class="w-4 h-4 text-indigo-600"></i> Required Documents
                        </h4>
                        <div class="bg-[#F8FAFC] p-4 rounded-2xl border border-[#E8EDF3]">
                            <p class="text-slate-700 whitespace-pre-line leading-relaxed" x-text="selectedProduct?.required_documents || '1. PAN Card & Aadhaar Card\n2. Latest 3 Months Salary Slips / Form 16\n3. Last 6 Months Bank Statement (PDF)'"></p>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="p-4 border-t border-[#E8EDF3] bg-[#F8FAFC] flex items-center justify-between">
                    <a :href="'{{ url('/loan') }}/' + selectedProduct?.slug" target="_blank" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition text-xs flex items-center gap-1.5">
                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i> View Public Website
                    </a>
                    <button @click="viewDrawer = false; openEdit(selectedProduct)" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white font-bold rounded-xl transition text-xs flex items-center gap-1.5">
                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Edit Product
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Loan Product Modal -->
    <div x-show="addModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-xl w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="addModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-[#F4511E]"></i> Create New Loan Product
                </h3>
                <button @click="addModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Loan Category *</label>
                        <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Product Display Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Salaried Personal Loan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Short Description (Customer-facing) *</label>
                    <input type="text" name="short_description" required placeholder="Quick unsecured personal funds for any personal requirement..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="min_rate" value="10.50" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="max_rate" value="21.00" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Amount (₹) *</label>
                        <input type="number" name="min_amount" value="25000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Amount (₹) *</label>
                        <input type="number" name="max_amount" value="5000000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Tenure (Months) *</label>
                        <input type="number" name="min_tenure" value="12" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Tenure (Months) *</label>
                        <input type="number" name="max_tenure" value="84" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Processing Fee Text</label>
                    <input type="text" name="processing_fee" value="Up to 2.5%" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Eligibility Criteria (Markdown or bullet lines)</label>
                    <textarea name="eligibility_criteria" rows="3" placeholder="• Age: 21 to 65 years&#10;• Minimum Salary: ₹25,000&#10;• Minimum CIBIL: 650+" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Required Documents</label>
                    <textarea name="required_documents" rows="3" placeholder="1. PAN Card & Aadhaar&#10;2. 3 Months Salary Slips&#10;3. 6 Months Bank Statement" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Display Sort Order</label>
                        <input type="number" name="sort_order" value="1" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div class="flex items-center pt-5">
                        <label class="inline-flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                            <input type="checkbox" name="is_featured" value="1" class="rounded text-[#F4511E]">
                            <span>Mark as Featured Product</span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="addModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Loan Product Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-xl w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="editModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#064A78]"></i> Edit Product: <span x-text="currentProduct.name"></span>
                </h3>
                <button @click="editModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/products') }}/' + currentProduct.id" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Loan Category *</label>
                        <select name="category_id" x-model="currentProduct.category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Product Display Name *</label>
                        <input type="text" name="name" x-model="currentProduct.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Short Description *</label>
                    <input type="text" name="short_description" x-model="currentProduct.short_description" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="min_rate" x-model="currentProduct.min_rate" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="max_rate" x-model="currentProduct.max_rate" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Amount (₹) *</label>
                        <input type="number" name="min_amount" x-model="currentProduct.min_amount" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Amount (₹) *</label>
                        <input type="number" name="max_amount" x-model="currentProduct.max_amount" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Tenure (Months) *</label>
                        <input type="number" name="min_tenure" x-model="currentProduct.min_tenure" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Tenure (Months) *</label>
                        <input type="number" name="max_tenure" x-model="currentProduct.max_tenure" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Processing Fee</label>
                    <input type="text" name="processing_fee" x-model="currentProduct.processing_fee" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Eligibility Criteria</label>
                    <textarea name="eligibility_criteria" x-model="currentProduct.eligibility_criteria" rows="3" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Required Documents</label>
                    <textarea name="required_documents" x-model="currentProduct.required_documents" rows="3" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <label class="inline-flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                        <input type="checkbox" name="is_featured" value="1" :checked="currentProduct.is_featured" class="rounded text-[#F4511E]">
                        <span>Featured on Homepage</span>
                    </label>

                    <label class="inline-flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                        <input type="checkbox" name="is_active" value="1" :checked="currentProduct.is_active" class="rounded text-[#06345B]">
                        <span>Product is Active</span>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
