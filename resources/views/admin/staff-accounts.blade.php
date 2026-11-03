@extends('layouts.portal')

@section('portal_title', 'Staff Accounts - FINDEAL Admin')
@section('page_title', 'Staff Accounts & Operations Team')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    editModal: false,
    currentStaff: { id: '', name: '', email: '', phone: '', department: '', designation: '', status: '' },
    openEdit(emp) {
        this.currentStaff = {
            id: emp.id,
            name: emp.user ? emp.user.name : '',
            email: emp.user ? emp.user.email : '',
            phone: emp.user ? (emp.user.phone || '') : '',
            department: emp.department,
            designation: emp.designation || 'Loan Officer',
            status: emp.status || 'Active'
        };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Operations Staff & Officers</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage internal employees, underwriting officers, department assignments, and system accounts.</p>
        </div>
        <button @click="createModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
            <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i> Add Staff Member
        </button>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.staff.accounts') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, name, designation..." 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div>
                <select name="department" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Departments</option>
                    <option value="Operations" {{ request('department') == 'Operations' ? 'selected' : '' }}>Operations</option>
                    <option value="Sales" {{ request('department') == 'Sales' ? 'selected' : '' }}>Sales</option>
                    <option value="Credit" {{ request('department') == 'Credit' ? 'selected' : '' }}>Credit</option>
                    <option value="Verification" {{ request('department') == 'Verification' ? 'selected' : '' }}>Verification</option>
                    <option value="Management" {{ request('department') == 'Management' ? 'selected' : '' }}>Management</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter</button>
                @if(request()->hasAny(['search', 'department']))
                    <a href="{{ route('admin.staff.accounts') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Staff Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Staff Member</th>
                        <th class="py-4 px-4">Employee Code</th>
                        <th class="py-4 px-4">Department</th>
                        <th class="py-4 px-4">Designation</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($staff as $emp)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#06345B]/10 text-[#06345B] font-extrabold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($emp->user?->name ?? 'S', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-extrabold text-[#172B45] text-xs truncate">{{ $emp->user->name ?? 'Staff' }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono truncate">{{ $emp->user->email ?? '' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-[#064A78]">
                            {{ $emp->employee_code }}
                        </td>
                        <td class="py-4 px-4 font-extrabold text-[#F4511E]">
                            {{ $emp->department }}
                        </td>
                        <td class="py-4 px-4 text-slate-700 font-semibold">
                            {{ $emp->designation ?? 'Loan Officer' }}
                        </td>
                        <td class="py-4 px-4">
                            @if(($emp->status ?? 'Active') === 'Active')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Active
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-slate-100 text-slate-600 border border-slate-200">
                                    {{ $emp->status }}
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-2">
                                <button @click="openEdit({{ json_encode($emp) }})" class="p-1.5 rounded-lg border border-slate-200 text-[#064A78] hover:bg-slate-50 transition" title="Edit Staff">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                </button>

                                <form action="{{ route('admin.staff.accounts.destroy', $emp->id) }}" method="POST" onsubmit="return confirm('Remove this staff record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition" title="Remove Staff">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400 font-semibold">No staff accounts registered.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($staff->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $staff->links() }}
        </div>
        @endif
    </div>

    <!-- CREATE STAFF MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5 text-[#F4511E]"></i> Create Staff Member
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.staff.accounts.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Full Legal Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Vikramaditya Roy" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Corporate Email *</label>
                    <input type="email" name="email" required placeholder="vikram@findeal.in" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Temporary Password *</label>
                    <input type="password" name="password" required minlength="6" placeholder="Min. 6 characters" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Department *</label>
                    <select name="department" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="Loan Processing">Loan Processing</option>
                        <option value="Verification & KYC">Verification & KYC</option>
                        <option value="Underwriting">Underwriting</option>
                        <option value="Customer Support">Customer Support</option>
                        <option value="Finance & Payouts">Finance & Payouts</option>
                    </select>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Save Staff</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT STAFF MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#064A78]"></i> Edit Staff Member
                </h3>
                <button @click="editModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/staff/accounts') }}/' + currentStaff.id" method="POST" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Full Legal Name *</label>
                    <input type="text" name="name" x-model="currentStaff.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Corporate Email *</label>
                    <input type="email" name="email" x-model="currentStaff.email" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Department *</label>
                        <select name="department" x-model="currentStaff.department" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="Loan Processing">Loan Processing</option>
                            <option value="Verification & KYC">Verification & KYC</option>
                            <option value="Underwriting">Underwriting</option>
                            <option value="Customer Support">Customer Support</option>
                            <option value="Finance & Payouts">Finance & Payouts</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Designation</label>
                        <input type="text" name="designation" x-model="currentStaff.designation" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Status</label>
                    <select name="status" x-model="currentStaff.status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                        <option value="Suspended">Suspended</option>
                    </select>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Update Staff</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
