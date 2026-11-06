@extends('layouts.portal')

@section('portal_title', 'Department Management - FINDEAL Admin')
@section('page_title', 'Operational Departments & Organization Structure')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    editModal: false,
    viewEmployeesModal: false,
    currentDept: {},
    activeDeptEmployees: [],
    openEdit(dept) {
        this.currentDept = {
            id: dept.id,
            name: dept.name,
            code: dept.code,
            description: dept.description || '',
            head_employee_id: dept.head_employee_id || '',
            status: dept.status || 'active'
        };
        this.editModal = true;
    },
    openEmployees(dept) {
        this.currentDept = dept;
        this.activeDeptEmployees = dept.employees || [];
        this.viewEmployeesModal = true;
    }
}" class="space-y-6">

    <!-- KPI Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Departments</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1">{{ $metrics['total_depts'] ?? count($departments) }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="layers" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Active Units</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1">{{ $metrics['active_depts'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Assigned Headcount</p>
                <h3 class="text-2xl font-black text-[#064A78] mt-1">{{ $metrics['total_headcount'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#064A78]/10 text-[#064A78] flex items-center justify-center">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Unassigned Officers</p>
                <h3 class="text-2xl font-black text-amber-600 mt-1">{{ $metrics['unassigned_officers'] ?? 0 }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="user-minus" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Organization Departments</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Define business divisions, appoint department heads, and manage operational headcount.</p>
        </div>
        <button @click="createModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
            <i data-lucide="plus-circle" class="w-4 h-4 text-[#F4511E]"></i> Create Department
        </button>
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

    <!-- Departments Grid Cards Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($departments as $dept)
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between hover:border-[#06345B]/30 transition group">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-xs font-extrabold px-2.5 py-1 rounded-lg bg-[#06345B]/10 text-[#06345B]">
                        {{ $dept->code }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase {{ $dept->status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                        {{ $dept->status }}
                    </span>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-[#172B45] group-hover:text-[#06345B] transition">{{ $dept->name }}</h3>
                    <p class="text-xs text-slate-500 font-medium mt-1 leading-relaxed line-clamp-2">
                        {{ $dept->description ?: 'Operational business division for loan lifecycle processing.' }}
                    </p>
                </div>
                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Department Head</span>
                        <span class="font-bold text-slate-700">{{ $dept->head?->user?->name ?? 'Unassigned' }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Active Officers</span>
                        <span class="font-mono font-black text-[#F4511E] text-sm">{{ $dept->active_employees_count }}</span>
                    </div>
                </div>
            </div>

            <div class="pt-5 mt-4 border-t border-slate-100 flex items-center justify-between">
                <button type="button" @click="openEmployees({{ json_encode($dept->load('employees.user')) }})" class="text-xs font-bold text-[#064A78] hover:text-[#06345B] hover:underline flex items-center gap-1">
                    <i data-lucide="users" class="w-3.5 h-3.5"></i> View Roster
                </button>
                <div class="flex items-center gap-1.5">
                    <button type="button" @click="openEdit({{ json_encode($dept) }})" class="p-1.5 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 transition" title="Edit Department">
                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                    </button>
                    <form action="{{ route('admin.staff.departments.destroy', $dept->id) }}" method="POST" onsubmit="return confirm('Delete department {{ $dept->name }}? Action is only allowed if no employees are assigned.');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition" title="Delete Department">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- CREATE DEPARTMENT MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-[#F4511E]"></i> Create Department
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.staff.departments.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Department Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Risk Assessment & Audit" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Department Code (Unique) *</label>
                    <input type="text" name="code" required placeholder="e.g. DEP-RSK" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Head of Department</label>
                    <select name="head_employee_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="">Unassigned</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->user?->name }} ({{ $emp->employee_code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Functional Description</label>
                    <textarea name="description" rows="3" placeholder="Core functions and responsibilities" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d44315] text-white font-extrabold shadow-sm transition">Create Department</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT DEPARTMENT MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#F4511E]"></i> Edit Department
                </h3>
                <button @click="editModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('/admin/staff/departments') }}/' + currentDept.id" method="POST" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Department Name *</label>
                    <input type="text" name="name" x-model="currentDept.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Department Code *</label>
                    <input type="text" name="code" x-model="currentDept.code" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Head of Department</label>
                    <select name="head_employee_id" x-model="currentDept.head_employee_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="">Unassigned</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->user?->name }} ({{ $emp->employee_code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Description</label>
                    <textarea name="description" x-model="currentDept.description" rows="3" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Status</label>
                    <select name="status" x-model="currentDept.status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold shadow-sm transition">Update Department</button>
                </div>
            </form>
        </div>
    </div>

    <!-- VIEW DEPARTMENT ROSTER MODAL -->
    <div x-show="viewEmployeesModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="viewEmployeesModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#06345B] text-white flex items-center justify-center font-black">
                        <i data-lucide="users" class="w-5 h-5 text-[#F4511E]"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-[#172B45]" x-text="currentDept.name"></h3>
                        <p class="text-xs text-slate-400 font-mono" x-text="currentDept.code"></p>
                    </div>
                </div>
                <button @click="viewEmployeesModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <div class="max-h-72 overflow-y-auto space-y-2">
                <template x-if="activeDeptEmployees.length > 0">
                    <div class="divide-y divide-slate-100">
                        <template x-for="emp in activeDeptEmployees" :key="emp.id">
                            <div class="py-2.5 flex items-center justify-between text-xs">
                                <div class="min-w-0">
                                    <p class="font-extrabold text-[#172B45]" x-text="emp.user ? emp.user.name : 'Officer'"></p>
                                    <p class="text-[11px] text-slate-400 font-mono" x-text="emp.employee_code + ' • ' + (emp.designation || 'Officer')"></p>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase"
                                      :class="emp.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'"
                                      x-text="emp.status"></span>
                            </div>
                        </template>
                    </div>
                </template>
                <template x-if="activeDeptEmployees.length === 0">
                    <div class="py-8 text-center text-slate-400 text-xs font-semibold">
                        No employees currently assigned to this department.
                    </div>
                </template>
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-100">
                <button type="button" @click="viewEmployeesModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">Close</button>
            </div>
        </div>
    </div>

</div>
@endsection
