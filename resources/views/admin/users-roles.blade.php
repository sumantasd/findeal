@extends('layouts.portal')

@section('portal_title', 'Roles & Permissions - FINDEAL Admin')
@section('page_title', 'Roles & Permissions Matrix')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    permModal: false,
    editRole: { id: '', name: '', display_name: '', permissions: [] },
    openPermissions(role) {
        this.editRole = { 
            id: role.id, 
            name: role.name, 
            display_name: role.display_name || role.name,
            permissions: role.permissions.map(p => p.id)
        };
        this.permModal = true;
    },
    togglePerm(id) {
        if (this.editRole.permissions.includes(id)) {
            this.editRole.permissions = this.editRole.permissions.filter(p => p !== id);
        } else {
            this.editRole.permissions.push(id);
        }
    }
}" class="space-y-6">

    <!-- Header Actions -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">System Roles & Access Control</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage administrative roles, scope privileges, and security permission matrices across all 15 modules.</p>
        </div>
        <button @click="createModal = true" class="px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs shadow-xs flex items-center gap-2 transition">
            <i data-lucide="shield-plus" class="w-4 h-4 text-[#F4511E]"></i> Create New Role
        </button>
    </div>

    <!-- Roles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @php
            $coreRoles = ['super_admin', 'admin', 'employee', 'partner', 'customer'];
        @endphp
        @forelse($roles as $role)
            @php
                $isCore = in_array(strtolower($role->name), $coreRoles);
            @endphp
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center text-xs font-black">
                            <i data-lucide="shield-check" class="w-5 h-5 text-[#F4511E]"></i>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">
                            {{ $role->users_count ?? 0 }} Users
                        </span>
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-black text-[#172B45] text-base">{{ $role->display_name ?? $role->name }}</h3>
                            @if($isCore)
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200 uppercase">System Core</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-slate-400 font-mono mt-0.5">Slug: {{ $role->name }}</p>
                    </div>

                    <p class="text-xs text-slate-500 font-medium leading-relaxed">
                        {{ $role->description ?? 'Standard system role with predefined capability flags.' }}
                    </p>

                    <div class="pt-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold">
                            <i data-lucide="key" class="w-3.5 h-3.5 text-[#064A78]"></i>
                            <span>{{ $role->permissions->count() }} Granular Permissions</span>
                        </span>
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-100 mt-6 flex items-center justify-between gap-2">
                    <button @click="openPermissions({{ json_encode($role) }})" class="flex-grow flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition">
                        <i data-lucide="sliders" class="w-3.5 h-3.5"></i> Permissions
                    </button>

                    @if(!$isCore)
                        <form action="{{ route('admin.users.roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this custom role?');">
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
            <div class="col-span-3 bg-white p-12 rounded-3xl border border-slate-200 text-center text-slate-400 font-semibold text-xs">
                No roles defined.
            </div>
        @endforelse
    </div>

    <!-- CREATE ROLE MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="shield-plus" class="w-5 h-5 text-[#F4511E]"></i> Create Custom Role
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.users.roles.store') }}" method="POST" class="space-y-4 text-xs font-semibold">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Role Title / Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Credit Underwriter" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Description</label>
                    <textarea name="description" rows="2" placeholder="Briefly describe responsibility and scope..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Save Role</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CONFIGURE PERMISSIONS MODAL -->
    <div x-show="permModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="permModal = false" class="bg-white rounded-3xl max-w-4xl w-full max-h-[90vh] flex flex-col border border-slate-200 shadow-2xl overflow-hidden">
            <!-- Modal Header -->
            <div class="p-6 border-b border-slate-200 flex items-center justify-between bg-[#F4F7FB]/50">
                <div>
                    <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                        <i data-lucide="key" class="w-5 h-5 text-[#F4511E]"></i>
                        <span>Configure Permissions: <span class="text-[#064A78]" x-text="editRole.display_name"></span></span>
                    </h3>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Toggle fine-grained module privileges for this role.</p>
                </div>
                <button @click="permModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <!-- Modal Body (Grouped by Category) -->
            <div class="p-6 overflow-y-auto space-y-6 flex-grow">
                <form id="rolePermsForm" :action="'{{ url('admin/users/roles') }}/' + editRole.id + '/permissions'" method="POST">
                    @csrf
                    @php
                        $groupedPerms = $permissions->groupBy(function($item) {
                            $parts = explode('.', $item->name);
                            return $parts[0] ?? 'general';
                        });
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($groupedPerms as $group => $perms)
                            <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-3">
                                <h4 class="text-xs font-black text-[#06345B] uppercase tracking-wider flex items-center gap-2 border-b border-slate-200 pb-2">
                                    <i data-lucide="folder-lock" class="w-3.5 h-3.5 text-[#F4511E]"></i>
                                    {{ strtoupper($group) }} Privileges
                                </h4>
                                <div class="space-y-2">
                                    @foreach($perms as $p)
                                        <label class="flex items-center gap-3 p-2 rounded-xl bg-white border border-slate-200/80 hover:border-[#064A78] cursor-pointer text-xs transition">
                                            <input type="checkbox" 
                                                   name="permissions[]" 
                                                   value="{{ $p->id }}" 
                                                   :checked="editRole.permissions.includes({{ $p->id }})"
                                                   @change="togglePerm({{ $p->id }})"
                                                   class="w-4 h-4 text-[#064A78] rounded border-slate-300 focus:ring-[#064A78]">
                                            <div class="min-w-0">
                                                <p class="font-bold text-[#172B45]">{{ $p->display_name ?? $p->name }}</p>
                                                <p class="text-[10px] text-slate-400 font-mono">{{ $p->name }}</p>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="p-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between">
                <span class="text-xs text-slate-500 font-medium">
                    <span class="font-extrabold text-[#06345B]" x-text="editRole.permissions.length"></span> privileges selected
                </span>
                <div class="flex items-center gap-3">
                    <button type="button" @click="permModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-white text-xs">Cancel</button>
                    <button type="submit" form="rolePermsForm" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs shadow-xs transition">Save Permissions</button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
