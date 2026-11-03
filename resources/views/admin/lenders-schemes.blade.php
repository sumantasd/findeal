@extends('layouts.portal')

@section('portal_title', 'Lender Loan Schemes - FINDEAL Admin')
@section('page_title', 'Bank & NBFC Loan Schemes')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    editModal: false,
    currentScheme: { id: '', scheme_name: '', interest_rate: '', processing_fee_text: '', tenure_options: '', is_active: true },
    openEdit(s) {
        this.currentScheme = {
            id: s.id,
            scheme_name: s.scheme_name,
            interest_rate: s.interest_rate || s.min_rate || 10.5,
            processing_fee_text: s.processing_fee_text || '',
            tenure_options: s.tenure_options || '',
            is_active: s.is_active !== undefined ? s.is_active : true
        };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Partner Bank & NBFC Loan Schemes</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage interest rate matrices, lender scheme rules, eligibility terms and mapped loan products.</p>
        </div>
        <button @click="createModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
            <i data-lucide="plus-circle" class="w-4 h-4 text-[#F4511E]"></i> Add Loan Scheme
        </button>
    </div>

    <!-- Schemes Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Lender / Bank</th>
                        <th class="py-4 px-4">Product Category</th>
                        <th class="py-4 px-4">Scheme Title</th>
                        <th class="py-4 px-4">Interest Rate</th>
                        <th class="py-4 px-4">Processing Fee</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($schemes as $s)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6 font-bold text-[#064A78]">
                            {{ $s->lender->name ?? 'Bank Partner' }}
                        </td>
                        <td class="py-4 px-4 font-bold text-[#F4511E]">
                            {{ $s->product->name ?? 'Loan Product' }}
                        </td>
                        <td class="py-4 px-4 font-extrabold text-slate-800">
                            {{ $s->scheme_name }}
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-[#06345B]">
                            {{ number_format($s->interest_rate ?? $s->min_rate ?? 10.5, 2) }}% p.a.
                        </td>
                        <td class="py-4 px-4 text-slate-600">
                            {{ $s->processing_fee_text ?? '1% to 2% + GST' }}
                        </td>
                        <td class="py-4 px-4">
                            @if($s->is_active ?? true)
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Active
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-slate-100 text-slate-600 border border-slate-200">
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-2">
                                <button @click="openEdit({{ json_encode($s) }})" class="p-1.5 rounded-lg border border-slate-200 text-[#064A78] hover:bg-slate-50 transition" title="Edit Scheme">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                </button>

                                <form action="{{ route('admin.lenders.schemes.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Delete this scheme?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition" title="Delete Scheme">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400 font-semibold">No loan schemes configured yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- CREATE SCHEME MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-[#F4511E]"></i> Add Bank Loan Scheme
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.lenders.schemes.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Bank / NBFC Lender *</label>
                        <select name="lender_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            @foreach($lenders ?? [] as $l)
                                <option value="{{ $l->id }}">{{ $l->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Loan Product *</label>
                        <select name="product_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            @foreach($products ?? [] as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Scheme Name *</label>
                    <input type="text" name="scheme_name" required placeholder="e.g. HDFC Express Personal Loan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Interest Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="interest_rate" required value="10.50" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Processing Fee Text</label>
                        <input type="text" name="processing_fee_text" placeholder="e.g. 1.0% to 2.0% + GST" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Tenure Options</label>
                    <input type="text" name="tenure_options" placeholder="e.g. 12 to 60 Months" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Save Scheme</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT SCHEME MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#064A78]"></i> Edit Loan Scheme
                </h3>
                <button @click="editModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/lenders/schemes') }}/' + currentScheme.id" method="POST" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Scheme Name *</label>
                    <input type="text" name="scheme_name" x-model="currentScheme.scheme_name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Interest Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="interest_rate" x-model="currentScheme.interest_rate" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Processing Fee Text</label>
                        <input type="text" name="processing_fee_text" x-model="currentScheme.processing_fee_text" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Tenure Options</label>
                    <input type="text" name="tenure_options" x-model="currentScheme.tenure_options" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Update Scheme</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
