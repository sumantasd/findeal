@extends('layouts.portal')

@section('portal_title', 'All Leads - FINDEAL Admin')
@section('page_title', 'Inbound & Partner Leads')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    editModal: false,
    currentLead: { id: '', full_name: '', email: '', phone: '', city: '', requested_amount: '', status: '', employee_id: '', remarks: '' },
    openEdit(lead) {
        this.currentLead = { ...lead };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Global Inbound & Partner Leads</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Track borrower interest, assign loan officers, and manage conversion pipelines.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="createModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i> Create Inbound Lead
            </button>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.leads') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, name, phone, email..." 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Statuses</option>
                    <option value="New" {{ request('status') == 'New' ? 'selected' : '' }}>New</option>
                    <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="Converted" {{ request('status') == 'Converted' ? 'selected' : '' }}>Converted</option>
                    <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div>
                <select name="category_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Loan Products</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter</button>
                @if(request()->hasAny(['search', 'status', 'category_id']))
                    <a href="{{ route('admin.leads') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Leads Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Lead Code</th>
                        <th class="py-4 px-4">Borrower / Contact</th>
                        <th class="py-4 px-4">Category & Amount</th>
                        <th class="py-4 px-4">Source / Partner</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4">Assigned Officer</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($leads as $lead)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 font-mono font-bold text-[#064A78]">
                                #{{ $lead->lead_code }}
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-[#172B45]">{{ $lead->full_name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $lead->phone }} • {{ $lead->email }}</p>
                                @if($lead->city)
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $lead->city }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-[#06345B]">{{ $lead->category->name ?? 'Loan' }}</p>
                                <p class="font-black text-[#F4511E] text-xs">₹{{ number_format($lead->requested_amount) }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-600">
                                <span class="block font-semibold">{{ $lead->source }}</span>
                                @if($lead->partner)
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $lead->partner->partner_code }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                @php
                                    $statusColors = [
                                        'New' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'In Progress' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Converted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    ];
                                    $sClass = $statusColors[$lead->status] ?? 'bg-slate-50 text-slate-700 border-slate-200';
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase border {{ $sClass }}">
                                    {{ $lead->status }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <form action="{{ route('admin.leads.assign', $lead->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    <select name="employee_id" onchange="this.form.submit()" class="text-xs py-1 px-2 rounded-lg border border-slate-300 font-semibold bg-white text-[#172B45] focus:outline-none focus:border-[#064A78]">
                                        <option value="">Unassigned</option>
                                        @foreach($employees as $emp)
                                            <option value="{{ $emp->id }}" {{ $lead->employee_id == $emp->id ? 'selected' : '' }}>
                                                {{ $emp->user?->name ?? ('Employee #' . $emp->id) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-1.5 justify-end">
                                    @if($lead->status !== 'Converted')
                                        <form action="{{ route('admin.leads.convert', $lead->id) }}" method="POST" onsubmit="return confirm('Convert this lead into a Loan Application?')">
                                            @csrf
                                            <button type="submit" class="p-1.5 rounded-lg border border-emerald-200 text-emerald-700 hover:bg-emerald-50 transition" title="Convert to Loan Application">
                                                <i data-lucide="file-check" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <button @click="openEdit({{ json_encode([
                                        'id' => $lead->id,
                                        'full_name' => $lead->full_name,
                                        'email' => $lead->email,
                                        'phone' => $lead->phone,
                                        'city' => $lead->city ?? '',
                                        'requested_amount' => $lead->requested_amount,
                                        'status' => $lead->status,
                                        'employee_id' => $lead->employee_id ?? '',
                                        'remarks' => $lead->remarks ?? ''
                                    ]) }})" class="p-1.5 rounded-lg border border-slate-200 text-[#064A78] hover:bg-slate-50 transition" title="Edit Lead">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i data-lucide="inbox" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                No leads currently recorded.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leads->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $leads->links() }}
            </div>
        @endif
    </div>

    <!-- CREATE LEAD MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5 text-[#F4511E]"></i> Create Direct Inbound Lead
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.leads.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Borrower Full Name *</label>
                    <input type="text" name="full_name" required placeholder="e.g. Vikram Verma" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="vikram@example.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mobile Phone *</label>
                        <input type="text" name="phone" required placeholder="9876543210" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Loan Category *</label>
                        <select name="loan_category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            @foreach($categories ?? [] as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Requested Amount (₹) *</label>
                        <input type="number" name="requested_amount" required step="1000" placeholder="500000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">City / Location</label>
                        <input type="text" name="city" placeholder="e.g. Mumbai" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Employment Type</label>
                        <select name="employment_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="Salaried">Salaried</option>
                            <option value="Self Employed">Self Employed</option>
                            <option value="Business Owner">Business Owner</option>
                            <option value="Professional">Professional</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Remarks / Requirements</label>
                    <textarea name="remarks" rows="2" placeholder="Customer notes..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Save Lead</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT LEAD MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#064A78]"></i> Edit Inbound Lead
                </h3>
                <button @click="editModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/leads') }}/' + currentLead.id" method="POST" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Borrower Full Name *</label>
                    <input type="text" name="full_name" x-model="currentLead.full_name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" x-model="currentLead.email" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mobile Phone *</label>
                        <input type="text" name="phone" x-model="currentLead.phone" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Requested Amount (₹) *</label>
                        <input type="number" name="requested_amount" x-model="currentLead.requested_amount" required step="1000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Pipeline Status</label>
                        <select name="status" x-model="currentLead.status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="New">New</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Contacted">Contacted</option>
                            <option value="Documents Collected">Documents Collected</option>
                            <option value="Converted">Converted</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">City</label>
                        <input type="text" name="city" x-model="currentLead.city" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Assigned Loan Officer</label>
                        <select name="employee_id" x-model="currentLead.employee_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="">Unassigned</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->user?->name ?? ('Employee #' . $emp->id) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Remarks</label>
                    <textarea name="remarks" x-model="currentLead.remarks" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Update Lead</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
