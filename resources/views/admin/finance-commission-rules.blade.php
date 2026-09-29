@extends('layouts.portal')

@section('portal_title', 'Commission Calculation Rules - FINDEAL Admin')
@section('page_title', 'Commission & Payout Calculation Rules')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex justify-between items-center">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Commission Rate Matrix</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Configure bank payout percentages and partner commission splits.</p>
        </div>
        <button onclick="document.getElementById('addRuleModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-[#F4511E] text-white font-extrabold text-xs">
            Add Commission Rule
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Loan Product</th>
                        <th class="p-4">Gross Bank Commission (%)</th>
                        <th class="p-4">Agent Share (%)</th>
                        <th class="p-4">FINDEAL Net Retained (%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($rules as $rule)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-bold text-[#064A78]">{{ $rule->product->name ?? 'Loan Product' }}</td>
                        <td class="p-4 font-mono font-bold">{{ $rule->commission_pct }}%</td>
                        <td class="p-4 font-mono font-bold text-[#F4511E]">{{ $rule->partner_share_pct }}%</td>
                        <td class="p-4 font-mono font-bold text-emerald-600">{{ 100 - $rule->partner_share_pct }}%</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-6 text-center text-slate-400 font-semibold">No custom commission rules configured yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="addRuleModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <h3 class="font-black text-lg text-[#172B45]">Create Commission Rule</h3>
            <form action="{{ route('admin.finance.commission-rules.store') }}" method="POST" class="space-y-3 text-xs font-semibold">
                @csrf
                <div>
                    <label class="block text-slate-700 uppercase mb-1">Select Loan Product</label>
                    <select name="product_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300">
                        @foreach($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-700 uppercase mb-1">Gross Bank Commission Payout (%)</label>
                    <input type="number" step="0.01" name="commission_pct" required value="2.50" class="w-full px-4 py-2.5 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-slate-700 uppercase mb-1">Agent / DSA Share Percentage (%)</label>
                    <input type="number" step="0.01" name="partner_share_pct" required value="70.00" class="w-full px-4 py-2.5 rounded-xl border border-slate-300">
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('addRuleModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] text-white font-bold">Save Rule</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
