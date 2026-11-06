@extends('layouts.portal')

@section('portal_title', 'Roles & Permissions - FINDEAL Admin')
@section('page_title', 'Roles & Permissions Matrix')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    editModal: false,
    permModal: false,
    currentRole: { id: '', name: '', display_name: '', description: '' },
    editRolePerms: { id: '', name: '', display_name: '', permissions: [] },
    
    openEdit(role) {
        this.currentRole = { 
            id: role.id, 
            name: role.name, 
            display_name: role.display_name || role.name,
            description: role.description || '' 
        };
        this.editModal = true;
    },
    
    openPermissions(role) {
        this.editRolePerms = { 
            id: role.id, 
            name: role.name, 
            display_name: role.display_name || role.name,
            permissions: (role.permissions || []).map(p => p.id)
        };
        this.permModal = true;
    },
    
    togglePerm(id) {
        const idx = this.editRolePerms.permissions.indexOf(id);
        if (idx > -1) {
            this.editRolePerms.permissions.splice(idx, 1);
        } else {
            this.editRolePerms.permissions.push(id);
        }
    },

    toggleModule(permIds) {
        const allSelected = permIds.every(id => this.editRolePerms.permissions.includes(id));
        if (allSelected) {
            // Deselect all in this module
            this.editRolePerms.permissions = this.editRolePerms.permissions.filter(id => !permIds.includes(id));
        } else {
            // Select all in this module
            permIds.forEach(id => {
                if (!this.editRolePerms.permissions.includes(id)) {
                    this.editRolePerms.permissions.push(id);
                }
            });
        }
    },

    selectAllGlobal(allIds) {
        this.editRolePerms.permissions = [...allIds];
    },

    clearAllGlobal() {
        this.editRolePerms.permissions = [];
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E]/10 text-[#F4511E]">Security & RBAC</span>
                <span class="text-xs text-slate-400 font-semibold">• Access Control</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Roles & Permissions Matrix</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage administrative roles, scope security privileges, and enforce granular authorization policies across all 14 modules.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="createModal = true" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white font-bold text-xs shadow-sm flex items-center gap-2 transition">
                <i data-lucide="shield-plus" class="w-4 h-4 text-[#F4511E]"></i> Create New Role
            </button>
        </div>
    </div>

    <!-- Quick Role Metrics -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Defined Roles</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ $totalRoles }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">Total</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Granular Permissions</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">{{ $totalPermissions }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-blue-600">Security Keys</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Role Assignments</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">{{ $totalRoleAssignments }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">Active Users</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Protected System Roles</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">5</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-600">Core</span>
            </div>
        </div>
    </div>

    <!-- Roles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @php
            $coreRoles = ['super_admin', 'admin', 'employee', 'partner', 'customer'];
        @endphp
        @forelse($roles as $role)
            @php
                $isCore = in_array(strtolower($role->name), $coreRoles);
            @endphp
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center text-xs font-black">
                            <i data-lucide="shield-check" class="w-5 h-5 text-[#F4511E]"></i>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">
                            {{ $role->users_count ?? 0 }} Users
                        </span>
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-extrabold text-[#172B45] text-base">{{ $role->display_name ?? $role->name }}</h3>
                            @if($isCore)
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-black bg-blue-50 text-blue-700 border border-blue-200 uppercase">Core</span>
                            @else
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">Custom</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-slate-400 font-mono mt-0.5">Role Slug: {{ $role->name }}</p>
                    </div>

                    <p class="text-xs text-slate-600 font-medium leading-relaxed">
                        {{ $role->description ?? 'Standard system role with defined platform privileges.' }}
                    </p>

                    <div class="pt-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold">
                            <i data-lucide="key" class="w-3.5 h-3.5 text-[#06345B]"></i>
                            <span>{{ $role->permissions->count() }} of {{ $totalPermissions }} Permissions Assigned</span>
                        </span>
                    </div>
                </div>

                <div class="pt-5 border-t border-slate-100 mt-5 flex items-center justify-between gap-2">
                    <button @click="openPermissions({{ json_encode($role) }})" class="flex-grow flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition shadow-2xs">
                        <i data-lucide="sliders" class="w-3.5 h-3.5"></i> Permissions Matrix
                    </button>

                    <button @click="openEdit({{ json_encode($role) }})" class="p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 transition" title="Edit Role Details">
                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                    </button>

                    @if(!$isCore)
                        <form action="{{ route('admin.users.roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this custom role? This will remove all permission attachments.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 transition" title="Delete Role">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white p-12 rounded-2xl border border-slate-200 text-center text-slate-400 font-semibold text-xs">
                No roles defined.
            </div>
        @endforelse
    </div>

    <!-- CREATE ROLE MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="shield-plus" class="w-5 h-5 text-[#F4511E]"></i> Create Custom Platform Role
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.users.roles.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Role Display Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Risk Auditor" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    <span class="text-[10px] text-slate-400 mt-1 block">A readable title. System will automatically generate the unique identifier slug.</span>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Description</label>
                    <textarea name="description" rows="3" placeholder="Describe the responsibilities and scope of this role..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-bold shadow-xs">Save Role</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT ROLE MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#06345B]"></i> Edit Role Information
                </h3>
                <button @click="editModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/users/roles') }}/' + currentRole.id" method="POST" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Role Display Name *</label>
                    <input type="text" name="display_name" x-model="currentRole.display_name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Description</label>
                    <textarea name="description" x-model="currentRole.description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white font-bold shadow-xs">Update Role</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CONFIGURE PERMISSIONS MODAL -->
    <div x-show="permModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="permModal = false" class="bg-white rounded-2xl max-w-4xl w-full p-6 border border-slate-200 shadow-2xl space-y-4 max-h-[90vh] flex flex-col">
            <!-- Modal Header -->
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 shrink-0">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-[#06345B] text-white">Permissions Matrix</span>
                        <h3 class="text-base font-black text-[#172B45]" x-text="'Role: ' + editRolePerms.display_name"></h3>
                    </div>
                    <p class="text-[11px] text-slate-400 font-medium mt-0.5">Toggle granular capabilities across modules. Changes take effect on user next request.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="selectAllGlobal({{ json_encode($allPermissions->pluck('id')->toArray()) }})" class="px-2.5 py-1 text-[11px] font-bold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                        Select All
                    </button>
                    <button type="button" @click="clearAllGlobal()" class="px-2.5 py-1 text-[11px] font-bold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                        Clear All
                    </button>
                    <button @click="permModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
                </div>
            </div>

            <!-- Modal Body (Scrollable Modules) -->
            <form :action="'{{ url('admin/users/roles') }}/' + editRolePerms.id + '/permissions'" method="POST" class="space-y-4 overflow-y-auto pr-1 flex-1 text-xs">
                @csrf

                @foreach($groupedPermissions as $catKey => $group)
                @php
                    $groupPermIds = $group['permissions']->pluck('id')->toArray();
                @endphp
                <div class="bg-slate-50/70 p-4 rounded-xl border border-slate-200/80 space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-200/60 pb-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#F4511E]"></span>
                            <h4 class="font-extrabold text-[#172B45] text-xs uppercase tracking-wider">{{ $group['label'] }}</h4>
                            <span class="text-[10px] font-bold text-slate-400">({{ count($groupPermIds) }} permissions)</span>
                        </div>
                        <button type="button" 
                                @click="toggleModule({{ json_encode($groupPermIds) }})"
                                class="text-[11px] font-bold text-[#06345B] hover:text-[#F4511E] transition">
                            Toggle Section
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                        @foreach($group['permissions'] as $perm)
                        <label class="flex items-start gap-2.5 p-2.5 rounded-lg bg-white border border-slate-200 hover:border-slate-300 cursor-pointer select-none transition">
                            <input type="checkbox" 
                                   name="permissions[]" 
                                   value="{{ $perm->id }}"
                                   :checked="editRolePerms.permissions.includes({{ $perm->id }})"
                                   @change="togglePerm({{ $perm->id }})"
                                   class="mt-0.5 rounded border-slate-300 text-[#F4511E] focus:ring-[#F4511E]">
                            <div class="min-w-0">
                                <span class="font-bold text-slate-800 text-xs block truncate">{{ $perm->display_name }}</span>
                                <span class="text-[10px] text-slate-400 font-mono block">{{ $perm->name }}</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach

                <!-- Modal Footer -->
                <div class="flex items-center justify-between pt-3 border-t border-slate-100 shrink-0 sticky bottom-0 bg-white">
                    <span class="text-[11px] text-slate-500 font-medium">
                        <strong x-text="editRolePerms.permissions.length"></strong> permissions currently assigned to this role.
                    </span>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="permModal = false" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-bold shadow-xs">Save Permissions</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
