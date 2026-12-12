@extends('layouts.portal')

@section('portal_title', 'Customer Profiles - FINDEAL Admin')
@section('page_title', '360° Customer Profiles & Directory')

@section('portal_content')
<div x-data="{ 
    createModal: false,
    editModal: false,
    dossierModal: false,
    selectedCustomer: null,
    currentCustomer: { id: '', name: '', email: '', phone: '', pan_number: '', aadhaar_number: '', city: '', state: '', employment_type: '', monthly_income: '', company_name: '', bank_name: '', address: '', status: 'active' },
    openDossier(customer) {
        this.selectedCustomer = customer;
        this.dossierModal = true;
    },
    openEdit(customer) {
        this.currentCustomer = {
            id: customer.id,
            name: customer.user?.name || '',
            email: customer.user?.email || '',
            phone: customer.user?.phone || '',
            pan_number: customer.pan_number || '',
            aadhaar_number: customer.aadhaar_number || '',
            city: customer.city || '',
            state: customer.state || '',
            employment_type: customer.employment_type || 'Salaried',
            monthly_income: customer.monthly_income || '',
            company_name: customer.company_name || '',
            bank_name: customer.bank_name || '',
            address: customer.address || '',
            status: customer.status || 'active',
        };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E]/10 text-[#F4511E]">Borrower Directory</span>
                <span class="text-xs text-slate-400 font-semibold">• 360° Profiles</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Customer Profiles & Master Directory</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Central database of registered borrowers, identity KYC records, active loan files, and lifetime disbursement histories.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.leads.customers', array_merge(request()->query(), ['export' => 'csv'])) }}" 
               class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="download" class="w-3.5 h-3.5 text-slate-500"></i> Export Customers (CSV)
            </a>
            <button @click="createModal = true" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-2 shadow-sm">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i> New Customer Profile
            </button>
        </div>
    </div>

    <!-- Quick Metric Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Total Registered Customers</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($totalCustomers) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">Borrowers</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Active Good Standing</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-emerald-600">{{ number_format($activeCustomers) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">Verified</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">With Active Loan Files</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">{{ number_format($customersWithLoans) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-[#06345B]">In Pipeline</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Cumulative Disbursed</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">₹{{ number_format($totalDisbursedToCustomers / 100000, 1) }}L</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">Disbursed</span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.leads.customers') }}" method="GET" class="flex flex-col md:flex-row items-center justify-between gap-3">
            <div class="relative w-full md:w-96">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search customer ID, name, email, phone, PAN, city..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
            </div>

            <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto justify-end">
                <select name="status" class="px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 bg-slate-50/50 font-medium">
                    <option value="">All Statuses</option>
                    <option value="active" {{ $selectedStatus === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="suspended" {{ $selectedStatus === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>

                <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase">From:</span>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="bg-transparent text-xs text-slate-700 font-semibold focus:outline-none">
                </div>
                <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase">To:</span>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="bg-transparent text-xs text-slate-700 font-semibold focus:outline-none">
                </div>

                <button type="submit" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-2xs">
                    Filter
                </button>
                @if($searchQuery || $selectedStatus || $dateFrom || $dateTo)
                    <a href="{{ route('admin.leads.customers') }}" class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Customers Table Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
                <h3 class="text-xs font-bold text-[#172B45] uppercase tracking-wider">Registered Borrowers</h3>
                <span class="text-[11px] font-black px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $customers->total() }}</span>
            </div>
            <span class="text-[11px] text-slate-400 font-medium">Customer identity & financial profile verified</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/60">
                    <tr>
                        <th class="py-3 px-4">Customer ID</th>
                        <th class="py-3 px-4">Borrower Details</th>
                        <th class="py-3 px-4">Location</th>
                        <th class="py-3 px-4">KYC Identifier</th>
                        <th class="py-3 px-4 text-center">Applications</th>
                        <th class="py-3 px-4">Account Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($customers as $c)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3 px-4">
                            <span class="font-mono font-bold text-[#06345B] block">#CUST-{{ $c->id }}</span>
                            <span class="text-[10px] text-slate-400">{{ $c->created_at ? $c->created_at->format('M d, Y') : 'N/A' }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-bold text-[#172B45]">{{ $c->user?->name ?? 'Customer' }}</div>
                            <div class="text-[10px] text-slate-400 flex items-center gap-1.5 mt-0.5">
                                <span>{{ $c->user?->phone ?? 'N/A' }}</span>
                                <span>•</span>
                                <span>{{ $c->user?->email ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="text-slate-800 font-semibold">{{ $c->city ?: 'N/A' }}</div>
                            <div class="text-[10px] text-slate-400">{{ $c->state ?: 'India' }}</div>
                        </td>
                        <td class="py-3 px-4">
                            @if($c->pan_number)
                                <div class="font-mono font-bold text-slate-800 text-[11px]">
                                    {{ substr($c->pan_number, 0, 2) }}••••{{ substr($c->pan_number, -2) }}
                                </div>
                                <span class="text-[9.5px] font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.2 rounded inline-block mt-0.5">PAN Recorded</span>
                            @else
                                <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded">KYC Pending</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 font-mono font-bold text-xs">
                                {{ $c->applications_count ?? 0 }} files
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            @if($c->status === 'active')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Suspended
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" @click="openDossier({{ json_encode($c) }})"
                                        class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition flex items-center gap-1"
                                        title="View 360 Profile">
                                    <i data-lucide="eye" class="w-3.5 h-3.5 text-slate-500"></i> Profile
                                </button>
                                <button type="button" @click="openEdit({{ json_encode($c) }})"
                                        class="px-2 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1"
                                        title="Edit Profile">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                </button>
                                <form action="{{ route('admin.customers.toggle-status', $c->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Toggle customer account status?');">
                                    @csrf
                                    <button type="submit" class="px-2 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600 text-xs font-bold transition" title="Toggle Status">
                                        <i data-lucide="power" class="w-3.5 h-3.5 text-slate-500"></i>
                                    </button>
                                </form>
                                @if(auth()->user()?->isDeveloper())
                                    <a href="{{ route('admin.developer.customers.show', $c->id) }}" class="px-2 py-1.5 rounded-lg border border-[#06345B]/30 text-[#06345B] hover:bg-slate-50 text-xs font-bold" title="Developer View Details">Dev</a>
                                    <form action="{{ route('admin.developer.customers.trash', $c->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Move Customer #{{ $c->id }} to Developer Trash?');">
                                        @csrf
                                        <button type="submit" class="px-2 py-1.5 rounded-lg bg-[#F4511E] text-white text-xs font-bold hover:bg-[#d84315]" title="Move to Trash">Trash</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 px-4 text-center">
                            <div class="max-w-md mx-auto space-y-3">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                                    <i data-lucide="user-check" class="w-6 h-6"></i>
                                </div>
                                <h4 class="text-sm font-bold text-[#172B45]">No Customers Found</h4>
                                <p class="text-xs text-slate-400 leading-relaxed">
                                    No customer records match your filter criteria.
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $customers->links() }}
        </div>
        @endif
    </div>

    <!-- Create Customer Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="createModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="createModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="createModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-slate-100">
                
                <form action="{{ route('admin.customers.store') }}" method="POST">
                    @csrf
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-black">
                                <i data-lucide="user-plus" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-[#172B45]">New Customer Profile</h3>
                                <p class="text-xs text-slate-500 font-medium">Create a verified borrower account and profile.</p>
                            </div>
                        </div>
                        <button type="button" @click="createModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4 text-xs text-slate-600">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Customer Full Name *</label>
                                <input type="text" name="name" required placeholder="e.g. Priya Sharma"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Mobile Phone (10 Digits) *</label>
                                <input type="text" name="phone" required placeholder="e.g. 9812345678"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Email Address *</label>
                                <input type="email" name="email" required placeholder="priya@example.com"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">PAN Card Number</label>
                                <input type="text" name="pan_number" maxlength="10" placeholder="ABCDE1234F"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-mono text-slate-700 uppercase">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Aadhaar (12 Digits)</label>
                                <input type="text" name="aadhaar_number" maxlength="12" placeholder="123456789012"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-mono text-slate-700">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">City</label>
                                <input type="text" name="city" placeholder="e.g. Bengaluru"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">State</label>
                                <input type="text" name="state" placeholder="e.g. Karnataka"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Employment</label>
                                <select name="employment_type" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                                    <option value="Salaried">Salaried</option>
                                    <option value="Self-Employed">Self-Employed</option>
                                    <option value="Business Owner">Business Owner</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Monthly Income (₹)</label>
                                <input type="number" name="monthly_income" placeholder="85000"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Account Status</label>
                                <select name="status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                                    <option value="active">Active</option>
                                    <option value="suspended">Suspended</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                        <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-sm flex items-center gap-1.5">
                            <i data-lucide="check" class="w-4 h-4 text-[#F4511E]"></i> Create Customer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Customer Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="editModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="editModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="editModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full border border-slate-100">
                
                <form :action="'{{ url('admin/leads/customers') }}/' + currentCustomer.id" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#06345B] flex items-center justify-center font-black">
                                <i data-lucide="edit-3" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-[#172B45]">Edit Customer Profile</h3>
                                <span class="text-xs font-mono font-bold text-[#F4511E]" x-text="'#CUST-' + currentCustomer.id"></span>
                            </div>
                        </div>
                        <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4 text-xs text-slate-600">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Full Name</label>
                                <input type="text" name="name" x-model="currentCustomer.name" required
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Mobile Phone</label>
                                <input type="text" name="phone" x-model="currentCustomer.phone" required
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">Email Address</label>
                                <input type="email" name="email" x-model="currentCustomer.email" required
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">PAN Number</label>
                                <input type="text" name="pan_number" x-model="currentCustomer.pan_number" maxlength="10"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-mono text-slate-700 uppercase">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">City</label>
                                <input type="text" name="city" x-model="currentCustomer.city"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                            <div>
                                <label class="block text-slate-700 font-bold mb-1">State</label>
                                <input type="text" name="state" x-model="currentCustomer.state"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] text-slate-700 font-medium">
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                        <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-sm">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 360-Degree Customer Profile Modal -->
    <div x-show="dossierModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="dossierModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="dossierModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="dossierModal" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-slate-100">
                
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-black">
                            <i data-lucide="user-check" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#172B45]">360° Borrower Profile</h3>
                            <span class="text-xs font-mono font-bold text-[#06345B]" x-text="'#CUST-' + selectedCustomer?.id"></span>
                        </div>
                    </div>
                    <button type="button" @click="dossierModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="p-6 space-y-4 text-xs text-slate-600">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Customer Name</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedCustomer?.user?.name"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Mobile Number</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedCustomer?.user?.phone"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Email Address</span>
                            <span class="font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedCustomer?.user?.email"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">PAN Coordinate</span>
                            <span class="font-mono font-bold text-slate-800 text-xs mt-0.5 block" x-text="selectedCustomer?.pan_number ? selectedCustomer.pan_number.substring(0,2) + '••••' + selectedCustomer.pan_number.slice(-2) : 'Not Provided'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Employment Status</span>
                            <span class="font-semibold text-slate-800 text-xs mt-0.5 block" x-text="selectedCustomer?.employment_type || 'N/A'"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Monthly Income</span>
                            <span class="font-semibold text-slate-800 text-xs mt-0.5 block" x-text="'₹' + Number(selectedCustomer?.monthly_income || 0).toLocaleString()"></span>
                        </div>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/60">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Residential Address</span>
                        <p class="text-xs text-slate-700" x-text="(selectedCustomer?.address || 'Address on file') + ', ' + (selectedCustomer?.city || '') + ' ' + (selectedCustomer?.state || '')"></p>
                    </div>

                    <div class="p-3.5 bg-blue-50/60 rounded-xl border border-blue-200/60 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-blue-800 uppercase tracking-wider block">Borrower Loan Files</span>
                            <span class="font-bold text-blue-950 text-xs mt-0.5 block" x-text="(selectedCustomer?.applications?.length || selectedCustomer?.applications_count || 0) + ' Total Application Files Sourced'"></span>
                        </div>
                        <a href="{{ route('admin.applications') }}" class="px-3 py-1.5 rounded-lg bg-[#06345B] text-white text-[11px] font-bold">
                            View Applications
                        </a>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end">
                    <button type="button" @click="dossierModal = false" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold transition">
                        Close Profile
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
