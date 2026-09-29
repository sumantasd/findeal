@extends('layouts.portal')

@section('portal_title', 'Roles & Permissions - FINDEAL Admin')
@section('page_title', 'Roles & Permissions Management')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">System Roles & Access Control</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage administrative roles, scope privileges, and security permissions.</p>
        </div>
        <button onclick="document.getElementById('addRoleModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-[#F4511E] text-white font-extrabold text-xs shadow-sm flex items-center gap-2">
            <i data-lucide="shield-plus" class="w-4 h-4"></i> Create New Role
        </button>
    </div>

    <!-- Roles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($roles as $role)
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <span class="w-8 h-8 rounded-xl bg-[#06345B] text-white flex items-center justify-center text-xs font-black">
                    <i data-lucide="shield-check" class="w-4 h-4 text-[#F4511E]"></i>
                </span>
                <span class="text-xs font-bold text-slate-400">{{ $role->users_count ?? 0 }} Users Assigned</span>
            </div>
            <h3 class="font-extrabold text-[#172B45] text-base">{{ $role->name }}</h3>
            <p class="text-xs text-slate-500 font-medium">{{ $role->description ?? 'Standard system role with predefined capability flags.' }}</p>
        </div>
        @empty
        <div class="col-span-3 bg-white p-8 rounded-3xl border border-slate-200 text-center text-slate-400 font-semibold text-xs">
            Standard roles (super_admin, admin, employee, partner, customer) are enforced via RBAC middleware.
        </div>
        @endforelse
    </div>

    <!-- Create Role Modal -->
    <div id="addRoleModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <h3 class="font-black text-lg text-[#172B45]">Add Custom System Role</h3>
            <form action="{{ route('admin.users.roles.store') }}" method="POST" class="space-y-4 text-xs font-semibold">
                @csrf
                <div>
                    <label class="block text-slate-700 uppercase mb-1">Role Title</label>
                    <input type="text" name="name" required placeholder="e.g. Audit Inspector" class="w-full px-4 py-3 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-slate-700 uppercase mb-1">Description</label>
                    <textarea name="description" rows="2" placeholder="Briefly describe scope" class="w-full px-4 py-3 rounded-xl border border-slate-300"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('addRoleModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] text-white font-bold">Save Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
