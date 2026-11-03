@extends('layouts.portal')

@section('portal_title', 'All Loan Applications - FINDEAL Admin')
@section('page_title', 'Central Loan Applications Master')

@section('portal_content')
<div x-data="{ 
    detailModal: false, 
    statusModal: false,
    createModal: false,
    currentApp: { id: '', app_no: '', customer_name: '', customer_phone: '', customer_email: '', partner_code: '', product: '', lender: '', requested_amount: '', disbursed_amount: '', status: '', created_at: '' },
    openDetails(app) {
        this.currentApp = { ...app };
        this.detailModal = true;
    },
    openStatus(app) {
        this.currentApp = { ...app };
        this.statusModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Loan Applications Repository</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Central processing pipeline, status tracking, underwriter review, and lender mapping.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="createModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                <i data-lucide="plus-circle" class="w-4 h-4 text-[#F4511E]"></i> Create Application
            </button>
            <a href="{{ route('admin.reports.exports.applications') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                <i data-lucide="download" class="w-4 h-4 text-[#064A78]"></i> Export CSV
            </a>
            <a href="{{ route('admin.loans.documents') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                <i data-lucide="file-check" class="w-4 h-4 text-[#064A78]"></i> Documents
            </a>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.applications') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search App ID, borrower..." 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Statuses</option>
                    <option value="Submitted" {{ request('status') == 'Submitted' ? 'selected' : '' }}>Submitted</option>
                    <option value="Under Review" {{ request('status') == 'Under Review' ? 'selected' : '' }}>Under Review</option>
                    <option value="Verified" {{ request('status') == 'Verified' ? 'selected' : '' }}>Verified</option>
                    <option value="Sanctioned" {{ request('status') == 'Sanctioned' ? 'selected' : '' }}>Sanctioned</option>
                    <option value="Disbursed" {{ request('status') == 'Disbursed' ? 'selected' : '' }}>Disbursed</option>
                    <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div>
                <select name="product_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Products</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}" {{ request('product_id') == $prod->id ? 'selected' : '' }}>{{ $prod->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="lender_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Lenders</option>
                    @foreach($lenders as $lender)
                        <option value="{{ $lender->id }}" {{ request('lender_id') == $lender->id ? 'selected' : '' }}>{{ $lender->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter</button>
                @if(request()->hasAny(['search', 'status', 'product_id', 'lender_id']))
                    <a href="{{ route('admin.applications') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Applications Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Application ID</th>
                        <th class="py-4 px-4">Borrower Details</th>
                        <th class="py-4 px-4">Product & Lender</th>
                        <th class="py-4 px-4">Sourced By</th>
                        <th class="py-4 px-4">Requested (₹)</th>
                        <th class="py-4 px-4">Lifecycle Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($applications as $app)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 font-mono font-bold text-[#064A78]">
                                #{{ $app->application_no ?? ('APP-' . $app->id) }}
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-[#172B45]">{{ $app->customer->user->name ?? 'Borrower' }}</p>
                                <p class="text-[11px] text-slate-400 font-mono">{{ $app->customer->user->phone ?? '' }}</p>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-[#06345B]">{{ $app->product->name ?? 'Loan Product' }}</p>
                                <p class="text-[11px] text-slate-500">{{ $app->lender->name ?? 'Bank Assigned' }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-600">
                                @if($app->partner)
                                    <span class="inline-flex items-center gap-1 font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full text-[10px] border border-emerald-200">
                                        <i data-lucide="user-check" class="w-3 h-3"></i> {{ $app->partner->partner_code }}
                                    </span>
                                @else
                                    <span class="text-slate-400 font-semibold">Direct Online</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 font-black text-[#F4511E] text-xs">
                                ₹{{ number_format($app->requested_amount) }}
                            </td>
                            <td class="py-4 px-4">
                                @php
                                    $statusMap = [
                                        'Submitted' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'Under Review' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Verified' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        'Sanctioned' => 'bg-purple-50 text-purple-700 border-purple-200',
                                        'Disbursed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    ];
                                    $badge = $statusMap[$app->status] ?? 'bg-slate-50 text-slate-700 border-slate-200';
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase border {{ $badge }}">
                                    {{ $app->status }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button @click="openDetails({{ json_encode([
                                        'id' => $app->id,
                                        'app_no' => $app->application_no ?? ('APP-' . $app->id),
                                        'customer_name' => $app->customer->user->name ?? 'Borrower',
                                        'customer_phone' => $app->customer->user->phone ?? 'N/A',
                                        'customer_email' => $app->customer->user->email ?? 'N/A',
                                        'partner_code' => $app->partner->partner_code ?? 'Direct',
                                        'product' => $app->product->name ?? 'N/A',
                                        'lender' => $app->lender->name ?? 'TBD',
                                        'requested_amount' => number_format($app->requested_amount),
                                        'disbursed_amount' => number_format($app->disbursed_amount ?? 0),
                                        'status' => $app->status,
                                        'created_at' => $app->created_at?->format('M d, Y H:i') ?? 'N/A'
                                    ]) }})" class="p-1.5 rounded-lg border border-slate-200 text-[#064A78] hover:bg-slate-50 transition" title="View Application Details">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <button @click="openStatus({{ json_encode([
                                        'id' => $app->id,
                                        'app_no' => $app->application_no ?? ('APP-' . $app->id),
                                        'status' => $app->status
                                    ]) }})" class="p-1.5 rounded-lg border border-slate-200 text-[#F4511E] hover:bg-slate-50 transition" title="Update Pipeline Status">
                                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i data-lucide="folder-open" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                No loan applications found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $applications->links() }}
            </div>
        @endif
    </div>

    <!-- APPLICATION DETAILS DRAWER / MODAL -->
    <div x-show="detailModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="detailModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="file-text" class="w-5 h-5 text-[#064A78]"></i>
                    <span>Application #<span x-text="currentApp.app_no"></span></span>
                </h3>
                <button @click="detailModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <div class="space-y-3 text-xs">
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/80 grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Borrower Name</span>
                        <span class="font-extrabold text-[#172B45]" x-text="currentApp.customer_name"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Contact Phone</span>
                        <span class="font-semibold text-slate-700" x-text="currentApp.customer_phone"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Email Address</span>
                        <span class="font-semibold text-slate-700" x-text="currentApp.customer_email"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">DSA Channel</span>
                        <span class="font-bold text-[#064A78]" x-text="currentApp.partner_code"></span>
                    </div>
                </div>

                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/80 grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Loan Product</span>
                        <span class="font-bold text-[#172B45]" x-text="currentApp.product"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Target Bank / Lender</span>
                        <span class="font-bold text-[#172B45]" x-text="currentApp.lender"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Requested Principal</span>
                        <span class="font-black text-[#F4511E] text-sm">₹<span x-text="currentApp.requested_amount"></span></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Disbursed Principal</span>
                        <span class="font-black text-emerald-600 text-sm">₹<span x-text="currentApp.disbursed_amount"></span></span>
                    </div>
                </div>

                <div class="flex items-center justify-between text-slate-500 pt-2 px-1">
                    <span>Submitted: <strong class="text-slate-700" x-text="currentApp.created_at"></strong></span>
                    <span>Current Status: <strong class="text-[#064A78] uppercase" x-text="currentApp.status"></strong></span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" @click="detailModal = false" class="px-5 py-2 rounded-xl bg-[#06345B] text-white font-bold text-xs">Close</button>
            </div>
        </div>
    </div>

    <!-- UPDATE STATUS MODAL -->
    <div x-show="statusModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="statusModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="refresh-cw" class="w-5 h-5 text-[#F4511E]"></i>
                    <span>Transition Status: #<span x-text="currentApp.app_no"></span></span>
                </h3>
                <button @click="statusModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/loans/applications') }}/' + currentApp.id + '/status'" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">New Lifecycle Status *</label>
                    <select name="status" x-model="currentApp.status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="Submitted">Submitted</option>
                        <option value="Under Review">Under Review</option>
                        <option value="Verified">Verified</option>
                        <option value="Sanctioned">Sanctioned</option>
                        <option value="Disbursed">Disbursed</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Status Remarks / Notes</label>
                    <textarea name="remarks" rows="2" placeholder="Underwriter reasoning or audit trail note..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="statusModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Update Status</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CREATE APPLICATION MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-[#F4511E]"></i> Create Loan Application
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.loans.applications.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Borrower Customer *</label>
                    <select name="customer_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="">Select Borrower Customer</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->user->name ?? 'Customer' }} ({{ $c->user->phone ?? 'No phone' }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Loan Product *</label>
                    <select name="product_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="">Select Loan Product</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Requested Amount (₹) *</label>
                        <input type="number" name="requested_amount" min="1000" step="500" required placeholder="e.g. 500000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Target Lender</label>
                        <select name="lender_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="">Select Target Lender (Optional)</option>
                            @foreach($lenders as $lender)
                                <option value="{{ $lender->id }}">{{ $lender->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Application Remarks / Notes</label>
                    <textarea name="remarks" rows="2" placeholder="Underwriter notes, purpose of loan, or referral details..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Submit Application</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
