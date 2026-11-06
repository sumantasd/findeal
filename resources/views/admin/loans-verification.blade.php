@extends('layouts.portal')

@section('portal_title', 'Underwriting & Verification Queue - FINDEAL Admin')
@section('page_title', 'Loan Application Verification Queue')

@section('portal_content')
<div x-data="{ 
    statusModal: false, 
    assignModal: false,
    currentApp: {
        id: '',
        app_no: '',
        applicant: '',
        product: '',
        amount: '',
        status: 'Under Review',
        employee_id: ''
    },
    openStatus(app) {
        this.currentApp = { ...app };
        this.statusModal = true;
    },
    openAssign(app) {
        this.currentApp = { ...app };
        this.assignModal = true;
    }
}" class="space-y-6">

    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold mb-2">
                <span class="w-2 h-2 rounded-full bg-[#F4511E] animate-pulse"></span>
                Credit Operations &bull; Underwriting Queue
            </div>
            <h2 class="text-2xl font-black text-[#172B45] tracking-tight">Application Verification Desk</h2>
            <p class="text-xs text-slate-500 font-medium mt-1">Review applicant profiles, evaluate KYC and income document readiness, assign credit underwriters, and sanction eligible files.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.loans.documents') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                <i data-lucide="file-check" class="w-4 h-4 text-[#06345B]"></i> Documents Desk
            </a>
            <a href="{{ route('admin.loans.queries') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                <i data-lucide="help-circle" class="w-4 h-4 text-[#F4511E]"></i> Underwriter Queries
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Queue In Review</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1">{{ number_format($totalInReview) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Awaiting credit decision</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#06345B] flex items-center justify-center">
                <i data-lucide="file-clock" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pending Doc Audits</p>
                <h3 class="text-2xl font-black text-[#F4511E] mt-1">{{ number_format($pendingDocumentsCount) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Documents unverified</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Verified Documents</p>
                <h3 class="text-2xl font-black text-emerald-700 mt-1">{{ number_format($verifiedDocumentsCount) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Approved & cleared</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="badge-check" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Rejected / Deficient</p>
                <h3 class="text-2xl font-black text-rose-700 mt-1">{{ number_format($rejectedDocumentsCount) }}</h3>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Discrepancy found</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <i data-lucide="x-circle" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <!-- Search & Filter Controls -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
        <form action="{{ route('admin.loans.verification') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3">
            <div class="relative flex-1 w-full">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search by Application Ref, applicant name, phone..." 
                       class="w-full text-xs pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <button type="submit" class="px-5 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex items-center justify-center gap-1.5 flex-1 sm:flex-initial">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Filter Queue
                </button>
                @if($searchQuery)
                    <a href="{{ route('admin.loans.verification') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition" title="Clear Filters">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Verification Queue Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">App Ref & Date</th>
                        <th class="p-4">Applicant Profile</th>
                        <th class="p-4">Loan Details</th>
                        <th class="p-4">Sourcing Partner</th>
                        <th class="p-4">Document Readiness</th>
                        <th class="p-4">Assigned Officer</th>
                        <th class="p-4 text-right">Workflow Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($unverifiedApps as $app)
                    @php
                        $stats = $app->verification_stats ?? [
                            'total' => 0, 'approved' => 0, 'rejected' => 0, 'pending' => 0, 'percentage' => 0, 'is_ready' => false
                        ];
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 whitespace-nowrap">
                            <a href="{{ route('admin.applications', ['search' => $app->application_no]) }}" class="font-mono font-bold text-[#064A78] hover:underline flex items-center gap-1.5">
                                <i data-lucide="file-text" class="w-3.5 h-3.5 text-slate-400"></i>
                                {{ $app->application_no }}
                            </a>
                            <div class="text-[10px] text-slate-400 font-medium mt-0.5">{{ $app->created_at->format('d M Y') }} &bull; {{ $app->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="p-4">
                            <div class="font-bold text-[#172B45] text-sm">{{ $app->customer?->user?->name ?? 'Direct Customer' }}</div>
                            <div class="text-[11px] text-slate-500 font-medium">{{ $app->customer?->user?->phone ?? 'No Phone' }}</div>
                            <div class="text-[10px] text-slate-400">{{ $app->customer?->city ?? 'N/A' }}, {{ $app->customer?->state ?? 'N/A' }}</div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <div class="font-bold text-[#172B45]">{{ $app->product?->name ?? 'Loan Product' }}</div>
                            <div class="text-xs font-black text-[#F4511E] mt-0.5">₹{{ number_format($app->requested_amount) }}</div>
                            <div class="text-[10px] text-slate-400 font-medium">{{ $app->tenure_months ? $app->tenure_months . ' Months' : 'Tenure TBD' }}</div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            @if($app->partner)
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-orange-50 border border-orange-200">
                                    <i data-lucide="briefcase" class="w-3.5 h-3.5 text-[#F4511E]"></i>
                                    <div>
                                        <span class="font-mono font-bold text-[#F4511E] text-[11px]">{{ $app->partner->partner_code }}</span>
                                        <span class="text-[10px] text-slate-500 block font-medium truncate max-w-[120px]">{{ $app->partner->company_name ?? $app->partner->user?->name }}</span>
                                    </div>
                                </div>
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[10px] font-bold">
                                    Direct Inbound
                                </span>
                            @endif
                        </td>
                        <td class="p-4 min-w-[180px]">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="font-bold text-slate-700">
                                        {{ $stats['approved'] }}/{{ $stats['total'] }} Docs Cleared
                                    </span>
                                    <span class="font-mono font-black {{ $stats['is_ready'] ? 'text-emerald-600' : 'text-slate-500' }}">
                                        {{ $stats['percentage'] }}%
                                    </span>
                                </div>
                                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-300 {{ 
                                        $stats['is_ready'] ? 'bg-emerald-500' : 
                                        ($stats['rejected'] > 0 ? 'bg-rose-500' : 'bg-[#06345B]') 
                                    }}" style="width: {{ $stats['percentage'] }}%"></div>
                                </div>
                                <div class="pt-0.5">
                                    @if($stats['is_ready'])
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i data-lucide="check" class="w-2.5 h-2.5"></i> Ready for Decision
                                        </span>
                                    @elseif($stats['rejected'] > 0)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-rose-50 text-rose-700 border border-rose-200">
                                            <i data-lucide="alert-circle" class="w-2.5 h-2.5"></i> Deficiencies Found
                                        </span>
                                    @elseif($stats['total'] === 0)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-slate-100 text-slate-500">
                                            No Docs Uploaded
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200">
                                            {{ $stats['pending'] }} Pending Review
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            @if($app->employee)
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-[#06345B]/10 text-[#06345B] flex items-center justify-center font-black text-[10px]">
                                        {{ strtoupper(substr($app->employee->user?->name ?? 'EM', 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800 text-xs">{{ $app->employee->user?->name }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $app->employee->employee_code }}</div>
                                    </div>
                                </div>
                            @else
                                <button @click="openAssign({
                                    id: '{{ $app->id }}',
                                    app_no: '{{ $app->application_no }}',
                                    applicant: '{{ addslashes($app->customer?->user?->name ?? 'Borrower') }}',
                                    employee_id: ''
                                })" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-dashed border-slate-300 text-slate-500 hover:text-[#06345B] hover:border-[#06345B] text-[10px] font-bold transition">
                                    <i data-lucide="user-plus" class="w-3 h-3"></i> Assign Verifier
                                </button>
                            @endif
                        </td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.loans.documents', ['search' => $app->application_no]) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition" title="Inspect Documents">
                                    <i data-lucide="file-check" class="w-3.5 h-3.5 text-[#06345B]"></i>
                                </a>
                                <button @click="openAssign({
                                    id: '{{ $app->id }}',
                                    app_no: '{{ $app->application_no }}',
                                    applicant: '{{ addslashes($app->customer?->user?->name ?? 'Borrower') }}',
                                    employee_id: '{{ $app->employee_id }}'
                                })" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition" title="Reassign Officer">
                                    <i data-lucide="user-cog" class="w-3.5 h-3.5 text-[#06345B]"></i>
                                </button>
                                <button @click="openStatus({
                                    id: '{{ $app->id }}',
                                    app_no: '{{ $app->application_no }}',
                                    applicant: '{{ addslashes($app->customer?->user?->name ?? 'Borrower') }}',
                                    product: '{{ addslashes($app->product?->name ?? 'Loan Product') }}',
                                    amount: '{{ number_format($app->requested_amount) }}',
                                    status: '{{ $app->status }}',
                                    employee_id: '{{ $app->employee_id }}'
                                })" class="px-3 py-1.5 rounded-lg bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition flex items-center gap-1">
                                    <span>Decision</span>
                                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-slate-400 font-semibold">
                            <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-700">Verification Queue is Empty!</p>
                            <p class="text-xs text-slate-400 mt-1">All current applications have completed underwriting assessment or moved to sanction.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($unverifiedApps->hasPages())
        <div class="p-4 border-t border-slate-100 bg-[#F8FAFC]">
            {{ $unverifiedApps->links() }}
        </div>
        @endif
    </div>

    <!-- Status / Decision Modal -->
    <div x-show="statusModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="statusModal = false" class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-slate-200 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <form :action="'{{ url('/admin/loans/applications') }}/' + currentApp.id + '/status'" method="POST">
                @csrf
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#06345B] text-white flex items-center justify-center font-bold">
                            <i data-lucide="clipboard-check" class="w-5 h-5 text-[#F4511E]"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#172B45]">Underwriting Decision</h3>
                            <p class="text-xs text-slate-500 font-medium">Application <span class="font-mono font-bold text-[#06345B]" x-text="currentApp.app_no"></span></p>
                        </div>
                    </div>
                    <button type="button" @click="statusModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="p-6 space-y-4 text-xs">
                    <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-slate-400 font-bold block text-[10px] uppercase">Borrower</span>
                            <span class="font-bold text-[#172B45] text-sm" x-text="currentApp.applicant"></span>
                        </div>
                        <div class="text-right">
                            <span class="text-slate-400 font-bold block text-[10px] uppercase">Requested Amount</span>
                            <span class="font-black text-[#F4511E] text-sm">₹<span x-text="currentApp.amount"></span></span>
                        </div>
                    </div>

                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Target Application Status *</label>
                        <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                            <option value="Verified">Verified & Underwriting Approved</option>
                            <option value="Under Review">Keep Under Review / Deficient</option>
                            <option value="Sanctioned">Sanction Application Directly</option>
                            <option value="Rejected">Reject Application</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Underwriter Assessment Remarks *</label>
                        <textarea name="remarks" rows="3" required placeholder="Enter verification notes, checklist clearance, or discrepancy reasons..."
                                  class="w-full text-xs p-3.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]"></textarea>
                    </div>
                </div>
                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" @click="statusModal = false" class="px-4 py-2.5 rounded-xl bg-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-300">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs">
                        Commit Decision
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Assign Verifier Modal -->
    <div x-show="assignModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="assignModal = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-200 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <form :action="'{{ url('/admin/loans/applications') }}/' + currentApp.id + '/status'" method="POST">
                @csrf
                <input type="hidden" name="status" :value="currentApp.status">
                <input type="hidden" name="remarks" value="Reassigned verification officer">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#06345B] text-white flex items-center justify-center font-bold">
                            <i data-lucide="user-check" class="w-5 h-5 text-[#F4511E]"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#172B45]">Assign Verification Officer</h3>
                            <p class="text-xs text-slate-500 font-medium">Application <span class="font-mono font-bold text-[#06345B]" x-text="currentApp.app_no"></span></p>
                        </div>
                    </div>
                    <button type="button" @click="assignModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="p-6 space-y-4 text-xs">
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Select Credit Officer / Verifier *</label>
                        <select name="employee_id" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                            <option value="">-- Choose Active Officer --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" :selected="currentApp.employee_id == '{{ $emp->id }}'">
                                    {{ $emp->user?->name }} ({{ $emp->employee_code }} - {{ $emp->designation ?? 'Credit' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" @click="assignModal = false" class="px-4 py-2.5 rounded-xl bg-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-300">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs">
                        Assign Officer
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
