@extends('layouts.portal')

@section('portal_title', 'Lender Loan Schemes - FINDEAL Admin')
@section('page_title', 'Bank & NBFC Loan Schemes')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex justify-between items-center">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Partner Bank & NBFC Loan Schemes</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage interest rate slabs, scheme rules, and mapped products.</p>
        </div>
        <button onclick="document.getElementById('addSchemeModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-[#F4511E] text-white font-extrabold text-xs">
            Add Loan Scheme
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Lender / Bank</th>
                        <th class="p-4">Product Category</th>
                        <th class="p-4">Scheme Title</th>
                        <th class="p-4">Interest Rate Range</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($schemes as $s)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-bold text-[#064A78]">{{ $s->lender->name ?? 'Bank' }}</td>
                        <td class="p-4 font-bold text-[#F4511E]">{{ $s->product->name ?? 'Loan Product' }}</td>
                        <td class="p-4 font-semibold text-slate-800">{{ $s->scheme_name }}</td>
                        <td class="p-4 font-mono font-bold">{{ $s->min_rate }}% - {{ $s->max_rate }}% p.a.</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-emerald-50 text-emerald-700">Active</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No loan schemes configured yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div id="addSchemeModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <h3 class="font-black text-lg text-[#172B45]">Add Bank Loan Scheme</h3>
            <form action="{{ route('admin.lenders.schemes.store') }}" method="POST" class="space-y-3 text-xs font-semibold">
                @csrf
                <div>
                    <label class="block text-slate-700 uppercase mb-1">Select Bank / NBFC Lender</label>
                    <select name="lender_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300">
                        @foreach($lenders as $l)
                        <option value="{{ $l->id }}">{{ $l->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-700 uppercase mb-1">Select Product</label>
                    <select name="product_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300">
                        @foreach($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-700 uppercase mb-1">Scheme Name</label>
                    <input type="text" name="scheme_name" required placeholder="e.g. HDFC Special Express Personal Loan" class="w-full px-4 py-2.5 rounded-xl border border-slate-300">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-700 uppercase mb-1">Min Rate (%)</label>
                        <input type="number" step="0.01" name="min_rate" required value="10.50" class="w-full px-4 py-2.5 rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block text-slate-700 uppercase mb-1">Max Rate (%)</label>
                        <input type="number" step="0.01" name="max_rate" required value="15.00" class="w-full px-4 py-2.5 rounded-xl border border-slate-300">
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('addSchemeModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] text-white font-bold">Save Scheme</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
