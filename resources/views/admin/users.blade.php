@extends('layouts.portal')

@section('portal_title', 'User Accounts - FINDEAL Admin')
@section('page_title', 'System User Management')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    editModal: false, 
    currentUser: { id: '', name: '', email: '', phone: '', role: '', status: '' },
    openEdit(user) {
        this.currentUser = { ...user };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">User Accounts Directory</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage portal access credentials, role designations, account lifecycle and privileges.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="createModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i> Create New User
            </button>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.users') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, phone..." 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div>
                <select name="role" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Roles</option>
                    <option value="super_admin" {{ request('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="employee" {{ request('role') == 'employee' ? 'selected' : '' }}>Employee</option>
                    <option value="partner" {{ request('role') == 'partner' ? 'selected' : '' }}>Partner</option>
                    <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                </select>
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter</button>
                @if(request()->hasAny(['search', 'role', 'status']))
                    <a href="{{ route('admin.users') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Users Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">User / Identity</th>
                        <th class="py-4 px-4">Contact Info</th>
                        <th class="py-4 px-4">Portal Role</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4">Registered Date</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-[#06345B]/10 text-[#06345B] font-extrabold flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-extrabold text-[#172B45] text-xs truncate">{{ $user->name }}</p>
                                        <p class="text-[11px] text-slate-400 font-mono truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <p class="text-slate-700 font-semibold">{{ $user->phone ?? '—' }}</p>
                                @if($user->code)
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $user->code }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                @php
                                    $roleColors = [
                                        'super_admin' => 'bg-purple-100 text-purple-800 border-purple-200',
                                        'admin' => 'bg-[#064A78]/10 text-[#064A78] border-[#064A78]/20',
                                        'employee' => 'bg-sky-100 text-sky-800 border-sky-200',
                                        'partner' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                        'customer' => 'bg-amber-100 text-amber-800 border-amber-200',
                                    ];
                                    $colorClass = $roleColors[$user->role] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase border {{ $colorClass }}">
                                    {{ str_replace('_', ' ', $user->role) }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                @if($user->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Suspended
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-slate-500 font-medium">
                                {{ $user->created_at?->format('M d, Y') ?? '—' }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <!-- Toggle Status Button -->
                                    <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                title="{{ $user->status === 'active' ? 'Suspend Account' : 'Activate Account' }}"
                                                class="p-1.5 rounded-lg border transition {{ $user->status === 'active' ? 'border-amber-200 text-amber-600 hover:bg-amber-50' : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' }}">
                                            <i data-lucide="{{ $user->status === 'active' ? 'user-x' : 'user-check' }}" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>

                                    <!-- Edit User Trigger -->
                                    <button @click="openEdit({{ json_encode(['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'phone' => $user->phone ?? '', 'role' => $user->role, 'status' => $user->status]) }})" 
                                            title="Edit User"
                                            class="p-1.5 rounded-lg border border-slate-200 text-[#064A78] hover:bg-slate-50 transition">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <!-- Delete User (Protected against self) -->
                                    @if($user->id !== Auth::id())
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to deactivate and remove this user account?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Remove User" class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <i data-lucide="users" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                No user accounts matching criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- CREATE USER MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5 text-[#F4511E]"></i> Create System User Account
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Full Legal Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Rahul Sharma" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="rahul@example.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mobile Phone</label>
                        <input type="text" name="phone" placeholder="9876543210" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Portal Role *</label>
                        <select name="role" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="employee">Employee / Staff</option>
                            <option value="admin">Administrator</option>
                            <option value="partner">DSA Partner / Agent</option>
                            <option value="customer">Customer / Borrower</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Password *</label>
                        <input type="password" name="password" required minlength="6" placeholder="Min. 6 characters" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Save Account</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT USER MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#064A78]"></i> Edit User Account
                </h3>
                <button @click="editModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/users') }}/' + currentUser.id" method="POST" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Full Legal Name *</label>
                    <input type="text" name="name" x-model="currentUser.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" x-model="currentUser.email" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mobile Phone</label>
                        <input type="text" name="phone" x-model="currentUser.phone" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Account Status</label>
                        <select name="status" x-model="currentUser.status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="active">Active</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Reset Password (Optional)</label>
                        <input type="password" name="password" minlength="6" placeholder="Leave blank to keep" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Update Account</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
