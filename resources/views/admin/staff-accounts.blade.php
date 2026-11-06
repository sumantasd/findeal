@extends('layouts.portal')

@section('portal_title', 'Employee Accounts - FINDEAL Admin')
@section('page_title', 'Staff Directory & Operations Team')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    editModal: false,
    viewModal: false,
    showSalary: false,
    currentStaff: {},
    openEdit(emp) {
        this.currentStaff = {
            id: emp.id,
            name: emp.user ? emp.user.name : '',
            email: emp.user ? emp.user.email : '',
            phone: emp.user ? (emp.user.phone || '') : '',
            department_id: emp.department_id || '',
            department: emp.department || '',
            designation: emp.designation || 'Loan Officer',
            employment_type: emp.employment_type || 'Full-time',
            salary: emp.salary || '0',
            address: emp.address || '',
            joining_date: emp.joining_date ? emp.joining_date.substring(0, 10) : '',
            supervisor_id: emp.supervisor_id || '',
            monthly_capacity_tasks: emp.monthly_capacity_tasks || 30,
            status: emp.status || 'active'
        };
        this.editModal = true;
    },
    openView(emp) {
        this.currentStaff = emp;
        this.showSalary = false;
        this.viewModal = true;
    }
}" class="space-y-6">

    <!-- KPI Summary Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Staff</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1">{{ $metrics['total'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="users" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Active Officers</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1">{{ $metrics['active'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="user-check" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Deactivated</p>
                <h3 class="text-2xl font-black text-slate-600 mt-1">{{ $metrics['inactive'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-slate-100 text-slate-600 flex items-center justify-center">
                <i data-lucide="user-x" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Departments</p>
                <h3 class="text-2xl font-black text-[#064A78] mt-1">{{ $metrics['departments_count'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#064A78]/10 text-[#064A78] flex items-center justify-center">
                <i data-lucide="briefcase" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Employee Accounts & Permissions</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage enterprise officers, underwriters, department allocations, and secure role permissions.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.exports.generate', ['category' => 'employees']) }}" class="flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-[#172B45] text-xs font-bold transition">
                <i data-lucide="download" class="w-4 h-4 text-slate-500"></i> Export CSV
            </a>
            <button @click="createModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i> Add Employee
            </button>
        </div>
    </div>

    <!-- Feedback Alerts -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.staff.accounts') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, name, email, phone..." 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div>
                <select name="department_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive / Deactivated</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter</button>
                @if(request()->hasAny(['search', 'department_id', 'status']))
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
                        <th class="py-4 px-6">Officer Profile</th>
                        <th class="py-4 px-4">Employee ID</th>
                        <th class="py-4 px-4">Department</th>
                        <th class="py-4 px-4">Role & Employment</th>
                        <th class="py-4 px-4">Monthly Capacity</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($staff as $emp)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#06345B]/10 text-[#06345B] font-extrabold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($emp->user?->name ?? 'S', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-extrabold text-[#172B45] text-xs truncate">{{ $emp->user->name ?? 'Officer' }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono truncate">{{ $emp->user->email ?? '' }}</p>
                                    @if($emp->user?->phone)
                                        <p class="text-[10px] text-slate-400 font-mono">{{ $emp->user->phone }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-[#064A78]">
                            {{ $emp->employee_code }}
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-extrabold bg-[#06345B]/10 text-[#06345B]">
                                {{ $emp->departmentRel?->name ?? $emp->department }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-slate-700 font-semibold">
                            <div>{{ $emp->designation ?? 'Loan Officer' }}</div>
                            <span class="text-[10px] text-slate-400 font-medium">{{ $emp->employment_type ?? 'Full-time' }}</span>
                        </td>
                        <td class="py-4 px-4 font-mono font-semibold text-slate-600">
                            {{ $emp->monthly_capacity_tasks ?? 30 }} tasks/mo
                        </td>
                        <td class="py-4 px-4">
                            @if(strtolower($emp->status ?? 'active') === 'active')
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
                            <div class="inline-flex items-center gap-1.5">
                                <button @click="openView({{ json_encode($emp->load(['user', 'departmentRel', 'supervisor.user'])) }})" class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition" title="View Details">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                </button>
                                <button @click="openEdit({{ json_encode($emp->load('user')) }})" class="p-1.5 rounded-lg border border-slate-200 text-[#064A78] hover:bg-slate-50 transition" title="Edit Staff">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                </button>
                                <form action="{{ route('admin.staff.accounts.toggle-status', $emp->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-1.5 rounded-lg border border-amber-200 text-amber-700 hover:bg-amber-50 transition" title="Toggle Active / Inactive" onclick="return confirm('Change active status for this staff member?');">
                                        <i data-lucide="{{ strtolower($emp->status ?? 'active') === 'active' ? 'power' : 'check-circle' }}" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.staff.accounts.destroy', $emp->id) }}" method="POST" onsubmit="return confirm('Permanently remove this employee record?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition" title="Remove Record">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400 font-semibold">No staff records found matching criteria.</td>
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

    <!-- VIEW DETAILS MODAL -->
    <div x-show="viewModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="viewModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#06345B] text-white flex items-center justify-center font-black">
                        <span x-text="currentStaff.user ? currentStaff.user.name.charAt(0).toUpperCase() : 'E'"></span>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-[#172B45]" x-text="currentStaff.user ? currentStaff.user.name : 'Officer'"></h3>
                        <p class="text-xs text-slate-400 font-mono" x-text="currentStaff.employee_code"></p>
                    </div>
                </div>
                <button @click="viewModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Department</span>
                    <span class="font-extrabold text-[#06345B]" x-text="currentStaff.departmentRel ? currentStaff.departmentRel.name : currentStaff.department"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Designation</span>
                    <span class="font-extrabold text-slate-700" x-text="currentStaff.designation"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Email Address</span>
                    <span class="font-mono text-slate-700" x-text="currentStaff.user ? currentStaff.user.email : 'N/A'"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Phone</span>
                    <span class="font-mono text-slate-700" x-text="currentStaff.user && currentStaff.user.phone ? currentStaff.user.phone : 'N/A'"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Joining Date</span>
                    <span class="font-medium text-slate-700" x-text="currentStaff.joining_date ? currentStaff.joining_date.substring(0, 10) : 'Not specified'"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Employment Type</span>
                    <span class="font-semibold text-slate-700" x-text="currentStaff.employment_type || 'Full-time'"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 col-span-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Confidential Remuneration / Salary</span>
                        <button type="button" @click="showSalary = !showSalary" class="text-[10px] font-bold text-[#F4511E] hover:underline">
                            <span x-text="showSalary ? 'Hide Salary' : 'Reveal Salary'"></span>
                        </button>
                    </div>
                    <div class="mt-1 font-mono text-base font-black text-emerald-700">
                        <span x-show="showSalary" x-text="'₹' + Number(currentStaff.salary || 0).toLocaleString('en-IN', {minimumFractionDigits: 2})"></span>
                        <span x-show="!showSalary" class="text-slate-400">••••••••••</span>
                    </div>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 col-span-2">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Residential Address</span>
                    <span class="text-slate-700 font-medium" x-text="currentStaff.address || 'Address not registered'"></span>
                </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-100">
                <button type="button" @click="viewModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">Close</button>
            </div>
        </div>
    </div>

    <!-- CREATE STAFF MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5 text-[#F4511E]"></i> Create Employee Account
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.staff.accounts.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Full Legal Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Vikramaditya Roy" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Corporate Email *</label>
                        <input type="email" name="email" required placeholder="name@findeal.in" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mobile Number</label>
                        <input type="text" name="phone" placeholder="9876543210" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Temporary Password</label>
                        <input type="password" name="password" placeholder="Min 6 characters" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Department *</label>
                        <select name="department_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }} ({{ $dept->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Designation *</label>
                        <input type="text" name="designation" required placeholder="e.g. Senior Underwriter" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Employment Type</label>
                        <select name="employment_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="Full-time">Full-time</option>
                            <option value="Part-time">Part-time</option>
                            <option value="Contract">Contract</option>
                            <option value="Probation">Probation</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Monthly Salary (₹)</label>
                        <input type="number" step="0.01" name="salary" placeholder="0.00" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Monthly Capacity</label>
                        <input type="number" name="monthly_capacity_tasks" value="30" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Joining Date</label>
                        <input type="date" name="joining_date" value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Reporting Supervisor</label>
                        <select name="supervisor_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="">None / Independent</option>
                            @foreach($supervisors as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->user?->name }} ({{ $sup->employee_code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Address</label>
                    <textarea name="address" rows="2" placeholder="Full residential address" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d44315] text-white font-extrabold shadow-sm transition">Create Account</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT STAFF MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#F4511E]"></i> Edit Employee Account
                </h3>
                <button @click="editModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('/admin/staff/accounts') }}/' + currentStaff.id" method="POST" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Full Legal Name *</label>
                        <input type="text" name="name" x-model="currentStaff.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Corporate Email *</label>
                        <input type="email" name="email" x-model="currentStaff.email" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mobile Number</label>
                        <input type="text" name="phone" x-model="currentStaff.phone" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Reset Password (Optional)</label>
                        <input type="password" name="password" placeholder="Leave blank to preserve" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Department *</label>
                        <select name="department_id" x-model="currentStaff.department_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Designation *</label>
                        <input type="text" name="designation" x-model="currentStaff.designation" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Employment Type</label>
                        <select name="employment_type" x-model="currentStaff.employment_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="Full-time">Full-time</option>
                            <option value="Part-time">Part-time</option>
                            <option value="Contract">Contract</option>
                            <option value="Probation">Probation</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Salary (₹)</label>
                        <input type="number" step="0.01" name="salary" x-model="currentStaff.salary" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Status</label>
                        <select name="status" x-model="currentStaff.status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Address</label>
                    <textarea name="address" x-model="currentStaff.address" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold shadow-sm transition">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
