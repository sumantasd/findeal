@extends('layouts.portal')

@section('portal_title', 'Lender Catalog - FINDEAL Admin')
@section('page_title', 'Banks & NBFC Lenders Directory')

@section('portal_content')
<div x-data="{ 
    editModal: false,
    currentLender: { id: '', name: '', type: '', min_interest_rate: '', max_interest_rate: '', min_loan_amount: '', max_loan_amount: '', processing_fee_pct: '', is_active: true },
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
            is_active: l.is_active !== undefined ? l.is_active : true
        };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Partner Banks & NBFC Lenders</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage institutional lending partners, API integrations, interest matrices and rate parameters.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.lenders.schemes') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                <i data-lucide="layers" class="w-4 h-4 text-[#064A78]"></i> Rate Schemes Matrix
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Add Lender Form -->
        <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm h-fit space-y-4">
            <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                <i data-lucide="building-2" class="w-4 h-4 text-[#F4511E]"></i> Add Institutional Lender
            </h3>

            <form action="{{ route('admin.lenders.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Lender Institution Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Kotak Mahindra Bank" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Lender Type *</label>
                    <select name="type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="Bank">Bank</option>
                        <option value="NBFC">NBFC</option>
                        <option value="Fintech">Fintech / P2P</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Rate (%) *</label>
                        <input type="number" step="0.01" name="min_interest_rate" value="10.50" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Rate (%) *</label>
                        <input type="number" step="0.01" name="max_interest_rate" value="21.00" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Loan (₹) *</label>
                        <input type="number" name="min_loan_amount" value="50000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Loan (₹) *</label>
                        <input type="number" name="max_loan_amount" value="5000000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Processing Fee (%) *</label>
                    <input type="number" step="0.01" name="processing_fee_pct" value="1.50" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs shadow-xs transition">
                    Save Partner Lender
                </button>
            </form>
        </div>

        <!-- Lender List -->
        <div class="lg:col-span-8 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-base font-black text-[#172B45] flex items-center justify-between">
                <span>Active Lending Institutions</span>
                <span class="text-xs text-slate-400 font-semibold">{{ count($lenders) }} Partners</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse($lenders as $lender)
                    <div class="p-5 rounded-2xl border border-slate-200 bg-[#F4F7FB]/60 space-y-3 flex flex-col justify-between hover:shadow-xs transition">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <h4 class="font-extrabold text-[#172B45] text-sm">{{ $lender->name }}</h4>
                                <span class="px-2 py-0.5 rounded-full bg-[#064A78]/10 text-[#064A78] text-[10px] font-black uppercase">{{ $lender->type }}</span>
                            </div>
                            <p class="text-xs text-slate-600">
                                Rates: <strong class="text-[#06345B] font-bold">{{ $lender->min_interest_rate }}% - {{ $lender->max_interest_rate }}%</strong>
                                <span class="text-slate-400">|</span> Fee: {{ $lender->processing_fee_pct }}%
                            </p>
                            <p class="text-[11px] text-slate-500">
                                Ticket: ₹{{ number_format($lender->min_loan_amount ?? 50000) }} - ₹{{ number_format($lender->max_loan_amount ?? 5000000) }}
                            </p>
                            <span class="inline-block text-[11px] text-[#064A78] font-bold">
                                {{ $lender->schemes_count ?? 0 }} Mapped Schemes
                            </span>
                        </div>

                        <div class="pt-3 border-t border-slate-200/80 flex items-center justify-end gap-2">
                            <button @click="openEdit({{ json_encode($lender) }})" class="p-1.5 rounded-lg border border-slate-200 text-[#064A78] hover:bg-white transition" title="Edit Lender">
                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                            </button>

                            <form action="{{ route('admin.lenders.destroy', $lender->id) }}" method="POST" onsubmit="return confirm('Remove this lending partner?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition" title="Remove Lender">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 py-12 text-center text-slate-400 text-xs font-semibold">
                        No lending institutions registered yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- EDIT LENDER MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#064A78]"></i> Edit Institutional Lender
                </h3>
                <button @click="editModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/lenders') }}/' + currentLender.id" method="POST" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Lender Institution Name *</label>
                    <input type="text" name="name" x-model="currentLender.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Lender Type *</label>
                    <select name="type" x-model="currentLender.type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="Bank">Bank</option>
                        <option value="NBFC">NBFC</option>
                        <option value="Fintech">Fintech / P2P</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Rate (%) *</label>
                        <input type="number" step="0.01" name="min_interest_rate" x-model="currentLender.min_interest_rate" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Rate (%) *</label>
                        <input type="number" step="0.01" name="max_interest_rate" x-model="currentLender.max_interest_rate" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Loan (₹) *</label>
                        <input type="number" name="min_loan_amount" x-model="currentLender.min_loan_amount" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Loan (₹) *</label>
                        <input type="number" name="max_loan_amount" x-model="currentLender.max_loan_amount" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Processing Fee (%) *</label>
                    <input type="number" step="0.01" name="processing_fee_pct" x-model="currentLender.processing_fee_pct" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Update Lender</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
