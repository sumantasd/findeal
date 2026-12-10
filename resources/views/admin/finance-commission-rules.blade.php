@extends('layouts.portal')

@section('portal_title', 'Commission Rules - FINDEAL Admin')
@section('page_title', 'Partner Commission Slabs & Incentive Rules')

@section('portal_content')
<div x-data="{ 
    addModal: false,
    editModal: false,
    simProduct: '1',
    simAmount: '500000',
    simRate: '2.00',
    simShare: '70',
    get simGross() {
        return Math.round(Number(this.simAmount) * (Number(this.simRate) / 100));
    },
    get simPartner() {
        return Math.round(this.simGross * (Number(this.simShare) / 100));
    },
    get simCompany() {
        return this.simGross - this.simPartner;
    },
    currentRule: {
        id: '',
        product_id: '',
        lender_id: '',
        min_amount: '50000',
        max_amount: '5000000',
        commission_type: 'Percentage',
        commission_value: '2.00',
        partner_share_pct: '70',
        priority: 10,
        is_default: false,
        effective_from: '',
        effective_to: '',
        status: true
    },
    openEdit(r) {
        this.currentRule = {
            id: r.id,
            product_id: r.product_id,
            lender_id: r.lender_id || '',
            min_amount: r.min_amount || 50000,
            max_amount: r.max_amount || 5000000,
            commission_type: r.commission_type || 'Percentage',
            commission_value: r.commission_value || 2.00,
            partner_share_pct: r.partner_share_pct || 70,
            priority: r.priority ?? 10,
            is_default: Boolean(r.is_default),
            effective_from: r.effective_from ? r.effective_from.substring(0, 10) : '',
            effective_to: r.effective_to ? r.effective_to.substring(0, 10) : '',
            status: Boolean(r.status)
        };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Header Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#F4511E] transition">Dashboard</a>
                <span>/</span>
                <span>Commissions & Payouts</span>
                <span>/</span>
                <span class="text-[#172B45]">Commission Rules</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Partner Commission Rules & Incentives Engine</h1>
            <p class="text-xs text-slate-500 font-medium">Lender-aware commission matrix with date windowing, precedence priorities, and conflict prevention.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <button @click="addModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D83B0D] text-white text-xs font-bold shadow-sm transition">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Add Commission Rule
            </button>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Active Rules</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">{{ $metrics['active_rules'] ?? count($rules) }}</span>
                <span class="text-[10px] text-emerald-600 font-bold mt-1 inline-flex items-center gap-1">
                    <i data-lucide="check-circle" class="w-3 h-3"></i> Precedence Evaluator
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center shrink-0">
                <i data-lucide="sliders" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Covered Products</span>
                <span class="text-2xl font-black text-[#064A78] mt-0.5 block">{{ $metrics['covered_products'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Loan Categories</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="package" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Bank Tie-ups</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">{{ $metrics['participating_lenders'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Lender-Specific Slabs</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center shrink-0">
                <i data-lucide="building-2" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Avg Partner Share</span>
                <span class="text-2xl font-black text-[#F4511E] mt-0.5 block">{{ $metrics['default_share'] ?? 70 }}%</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Partner Commission Split</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#F4511E]/10 text-[#F4511E] flex items-center justify-center shrink-0">
                <i data-lucide="pie-chart" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Interactive Commission Calculator Simulation Tool -->
    <div class="bg-white p-5 rounded-3xl border border-[#E8EDF3] shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
            <div>
                <h3 class="text-sm font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="calculator" class="w-4 h-4 text-[#F4511E]"></i> Interactive Commission Simulator
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Test payout parameters and broker payouts for any loan ticket size in real-time</p>
            </div>
            <span class="text-[11px] font-bold text-[#06345B] bg-slate-100 px-3 py-1 rounded-full">
                Simulate Split
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end text-xs">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Loan Disbursal Amount (₹)</label>
                <input type="number" x-model="simAmount" step="50000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono font-bold focus:outline-none focus:border-[#064A78]">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Bank Gross Rate (% of Loan)</label>
                <input type="number" x-model="simRate" step="0.1" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono font-bold focus:outline-none focus:border-[#064A78]">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">FINDEAL Partner Share (% of Gross)</label>
                <input type="number" x-model="simShare" step="1" max="100" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono font-bold focus:outline-none focus:border-[#064A78]">
            </div>

            <div class="bg-[#F8FAFC] p-3 rounded-2xl border border-[#E8EDF3] flex items-center justify-between">
                <div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase block">Simulated Net Partner Payout</span>
                    <span class="text-lg font-black text-[#F4511E]" x-text="'₹' + simPartner.toLocaleString('en-IN')"></span>
                    <span class="text-[9px] text-slate-400 block font-mono" x-text="'Gross ₹' + simGross.toLocaleString('en-IN') + ' (Spread ₹' + simCompany.toLocaleString('en-IN') + ')'"></span>
                </div>
                <div class="w-8 h-8 rounded-lg bg-orange-50 text-[#F4511E] flex items-center justify-center shrink-0">
                    <i data-lucide="zap" class="w-4 h-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Commission Rules Table -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-[#172B45]">Active Commission Matrix</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Showing configured brokerages, institutional bank rates, and priority ranking</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                {{ count($rules) }} Configured Rules
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#F8FAFC] text-slate-500 font-bold border-b border-[#E8EDF3] text-[11px] uppercase tracking-wider">
                        <th class="py-3.5 px-4">Priority</th>
                        <th class="py-3.5 px-4">Product</th>
                        <th class="py-3.5 px-4">Lender</th>
                        <th class="py-3.5 px-4">Ticket Range (₹)</th>
                        <th class="py-3.5 px-4">Gross Rate</th>
                        <th class="py-3.5 px-4">Partner Share</th>
                        <th class="py-3.5 px-4">Effective Window</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3]">
                    @forelse($rules as $rule)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded-lg font-mono font-bold text-[11px] {{ $rule->priority >= 15 ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-slate-100 text-slate-700' }}">
                                    P{{ $rule->priority ?? 10 }}
                                </span>
                                @if($rule->is_default)
                                    <span class="text-[9px] font-bold text-blue-600 block mt-0.5">Default</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-[#172B45] block">{{ $rule->product?->name ?? 'All Products' }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $rule->product?->code }}</span>
                            </td>

                            <td class="py-3.5 px-4">
                                @if($rule->lender)
                                    <span class="font-bold text-[#064A78]">{{ $rule->lender->name }}</span>
                                @else
                                    <span class="text-slate-500 italic">All Lenders (Generic)</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 text-slate-600 font-medium">
                                ₹{{ number_format($rule->min_amount) }} - ₹{{ number_format($rule->max_amount) }}
                            </td>

                            <td class="py-3.5 px-4 font-black text-[#172B45]">
                                {{ $rule->commission_value }}%
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-extrabold text-[#F4511E]">{{ $rule->partner_share_pct }}% to Partner</span>
                                <span class="text-[10px] text-slate-400 block font-normal">({{ 100 - $rule->partner_share_pct }}% Platform)</span>
                            </td>

                            <td class="py-3.5 px-4 text-[10px]">
                                @if($rule->effective_from || $rule->effective_to)
                                    <span class="font-mono text-slate-700 block">{{ $rule->effective_from ? \Carbon\Carbon::parse($rule->effective_from)->format('d M Y') : 'Start' }} to</span>
                                    <span class="font-mono text-slate-700">{{ $rule->effective_to ? \Carbon\Carbon::parse($rule->effective_to)->format('d M Y') : 'Open' }}</span>
                                @else
                                    <span class="text-slate-400 italic">Permanent / Active</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                    {{ $rule->status ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $rule->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button @click="openEdit({{ json_encode($rule) }})" title="Edit Rule" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <form action="{{ route('admin.finance.commission-rules.destroy', $rule->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this commission rule?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete Rule" class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 transition">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-400">
                                <i data-lucide="sliders" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p class="font-bold text-sm text-slate-600">No commission rules configured</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rules->hasPages())
            <div class="p-4 border-t border-[#E8EDF3]">
                {{ $rules->links() }}
            </div>
        @endif
    </div>

    <!-- Add Rule Modal -->
    <div x-show="addModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="addModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-[#F4511E]"></i> Configure Commission Rule
                </h3>
                <button @click="addModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.finance.commission-rules.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Loan Product *</label>
                        <select name="product_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Banking Partner</label>
                        <select name="lender_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="">All Lenders (Generic Rule)</option>
                            @foreach($lenders as $ldr)
                                <option value="{{ $ldr->id }}">{{ $ldr->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Ticket Slab (₹) *</label>
                        <input type="number" name="min_amount" value="50000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Ticket Slab (₹) *</label>
                        <input type="number" name="max_amount" value="5000000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Gross Brokerage (%) *</label>
                        <input type="number" step="0.01" name="commission_value" value="2.00" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">FINDEAL Partner Share (%) *</label>
                        <input type="number" step="0.01" name="partner_share_pct" value="70.00" max="100" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Priority Order</label>
                        <input type="number" name="priority" value="10" min="0" max="100" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Effective From</label>
                        <input type="date" name="effective_from" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Effective To</label>
                        <input type="date" name="effective_to" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="add_is_default" name="is_default" value="1" class="rounded text-[#06345B]">
                    <label for="add_is_default" class="font-bold text-slate-700">Set as Product Default fallback rule</label>
                </div>

                <input type="hidden" name="commission_type" value="Percentage">

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="addModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Save Rule
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Rule Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="editModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#064A78]"></i> Edit Commission Rule
                </h3>
                <button @click="editModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/finance/commission-rules') }}/' + currentRule.id" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Loan Product *</label>
                        <select name="product_id" x-model="currentRule.product_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Banking Partner</label>
                        <select name="lender_id" x-model="currentRule.lender_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="">All Lenders (Generic Rule)</option>
                            @foreach($lenders as $ldr)
                                <option value="{{ $ldr->id }}">{{ $ldr->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Min Ticket Slab (₹) *</label>
                        <input type="number" name="min_amount" x-model="currentRule.min_amount" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Max Ticket Slab (₹) *</label>
                        <input type="number" name="max_amount" x-model="currentRule.max_amount" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Gross Brokerage (%) *</label>
                        <input type="number" step="0.01" name="commission_value" x-model="currentRule.commission_value" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">FINDEAL Partner Share (%) *</label>
                        <input type="number" step="0.01" name="partner_share_pct" x-model="currentRule.partner_share_pct" max="100" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Priority Order</label>
                        <input type="number" name="priority" x-model="currentRule.priority" min="0" max="100" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Effective From</label>
                        <input type="date" name="effective_from" x-model="currentRule.effective_from" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Effective To</label>
                        <input type="date" name="effective_to" x-model="currentRule.effective_to" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="edit_is_default" name="is_default" value="1" x-model="currentRule.is_default" class="rounded text-[#06345B]">
                    <label for="edit_is_default" class="font-bold text-slate-700">Set as Product Default fallback rule</label>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="rule_status" name="status" value="1" :checked="currentRule.status" class="rounded text-[#06345B]">
                    <label for="rule_status" class="font-bold text-slate-700">Rule is active and applied during disbursal processing</label>
                </div>

                <input type="hidden" name="commission_type" value="Percentage">

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Update Rule
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
