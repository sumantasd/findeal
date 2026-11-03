@extends('layouts.portal')

@section('portal_title', 'Loan Products - FINDEAL Admin')
@section('page_title', 'Loan Products & Catalog Management')

@section('portal_content')
<div x-data="{ 
    editModal: false,
    currentProduct: { id: '', name: '', category_id: '', short_description: '', min_amount: '', max_amount: '', min_rate: '', max_rate: '', is_active: true },
    openEdit(prod) {
        this.currentProduct = {
            id: prod.id,
            name: prod.name,
            category_id: prod.category_id,
            short_description: prod.short_description || '',
            min_amount: prod.min_amount,
            max_amount: prod.max_amount,
            min_rate: prod.min_rate,
            max_rate: prod.max_rate,
            is_active: prod.is_active !== undefined ? prod.is_active : true
        };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Loan Products Catalog</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage consumer and commercial lending products, eligibility boundaries, and public market visibility.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.lenders.schemes') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                <i data-lucide="layers" class="w-4 h-4 text-[#064A78]"></i> Lender Schemes
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Create Product Form -->
        <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm h-fit space-y-4">
            <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4 text-[#F4511E]"></i> Add Loan Product
            </h3>

            <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Product Category *</label>
                    <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Product Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Doctor Professional Loan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Short Description *</label>
                    <textarea name="short_description" required rows="2" placeholder="Brief summary of borrowing features..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Amount (₹) *</label>
                        <input type="number" name="min_amount" value="50000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Amount (₹) *</label>
                        <input type="number" name="max_amount" value="5000000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Rate (%) *</label>
                        <input type="number" step="0.01" name="min_rate" value="10.50" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Rate (%) *</label>
                        <input type="number" step="0.01" name="max_rate" value="20.00" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs shadow-xs transition">
                    Publish Product
                </button>
            </form>
        </div>

        <!-- Published Products List -->
        <div class="lg:col-span-7 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-base font-black text-[#172B45] flex items-center justify-between">
                <span>Active Published Products</span>
                <span class="text-xs text-slate-400 font-semibold">{{ count($products) }} Products</span>
            </h3>

            <div class="divide-y divide-slate-100">
                @forelse($products as $prod)
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:bg-slate-50/50 rounded-xl px-2 transition">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-extrabold text-[#172B45] text-sm">{{ $prod->name }}</span>
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">
                                    {{ $prod->category->name ?? 'Category' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 font-medium line-clamp-1">
                                {{ $prod->short_description }}
                            </p>
                            <p class="text-[11px] text-[#064A78] font-mono font-bold">
                                ₹{{ number_format($prod->min_amount) }} - ₹{{ number_format($prod->max_amount) }} &bull; {{ $prod->min_rate }}% - {{ $prod->max_rate }}% p.a.
                            </p>
                        </div>

                        <div class="flex items-center gap-2 self-end sm:self-center">
                            <button @click="openEdit({{ json_encode($prod) }})" class="p-1.5 rounded-lg border border-slate-200 text-[#064A78] hover:bg-white transition" title="Edit Product">
                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                            </button>

                            <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" onsubmit="return confirm('Delete this loan product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition" title="Delete Product">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400 text-xs font-semibold">
                        No loan products registered in catalog.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- EDIT PRODUCT MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#064A78]"></i> Edit Loan Product
                </h3>
                <button @click="editModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/products') }}/' + currentProduct.id" method="POST" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Product Category *</label>
                    <select name="category_id" x-model="currentProduct.category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Product Name *</label>
                    <input type="text" name="name" x-model="currentProduct.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Short Description *</label>
                    <textarea name="short_description" x-model="currentProduct.short_description" required rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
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
                        <label class="block font-bold text-slate-700 mb-1">Min Rate (%) *</label>
                        <input type="number" step="0.01" name="min_rate" x-model="currentProduct.min_rate" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Rate (%) *</label>
                        <input type="number" step="0.01" name="max_rate" x-model="currentProduct.max_rate" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Update Product</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
