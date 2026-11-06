@extends('layouts.portal')

@section('portal_title', 'User Accounts - FINDEAL Admin')
@section('page_title', 'User Accounts Management')

@section('portal_content')
<div x-data="{ 
    createModal: false, 
    editModal: false, 
    detailsModal: false,
    currentUser: { id: '', name: '', email: '', phone: '', role: '', status: '', created_at: '', last_login: '' },
    openEdit(user) {
        this.currentUser = { ...user };
        this.editModal = true;
    },
    openDetails(user) {
        this.currentUser = { ...user };
        this.detailsModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E]/10 text-[#F4511E]">Security & System</span>
                <span class="text-xs text-slate-400 font-semibold">• User Directory</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Platform User Accounts</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage platform user authentication credentials, assigned roles, profile data, and access status.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.users', array_merge(request()->query(), ['export' => 'csv'])) }}" 
               class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i data-lucide="download" class="w-3.5 h-3.5 text-slate-500"></i> Export CSV
            </a>
            <button @click="createModal = true" class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-black shadow-sm transition flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i> Create New User
            </button>
        </div>
    </div>

    <!-- Quick User Metrics -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Total Registered Users</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($totalUsers) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">Platform Wide</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Active Accounts</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">{{ number_format($activeUsers) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-600">Operational</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Internal Staff & Admins</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">{{ number_format($staffUsers) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">Privileged</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Partners & Agents</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($partnerUsers) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-blue-600">Referral Base</span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Panel -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.users') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Search Keywords -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Search User</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search name, email, phone, code..."
                               class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                </div>

                <!-- Role Filter -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Assigned Role</label>
                    <select name="role" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                        <option value="">All Roles</option>
                        <option value="super_admin" {{ $selectedRole === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="admin" {{ $selectedRole === 'admin' ? 'selected' : '' }}>Administrator</option>
                        <option value="employee" {{ $selectedRole === 'employee' ? 'selected' : '' }}>Employee / Staff</option>
                        <option value="partner" {{ $selectedRole === 'partner' ? 'selected' : '' }}>DSA Partner</option>
                        <option value="customer" {{ $selectedRole === 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Account Status</label>
                    <select name="status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                        <option value="">All Statuses</option>
                        <option value="active" {{ $selectedStatus === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="suspended" {{ $selectedStatus === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>

                <!-- Date Range -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Registered Between</label>
                    <div class="flex items-center gap-1.5">
                        <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-1/2 px-2.5 py-1.5 text-[11px] rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-[#F4511E]">
                        <span class="text-xs text-slate-400">to</span>
                        <input type="date" name="date_to" value="{{ $dateTo }}" class="w-1/2 px-2.5 py-1.5 text-[11px] rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-[#F4511E]">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <span class="text-[11px] text-slate-400 font-medium">Use filters to narrow directory by security classification or account state.</span>
                <div class="flex items-center gap-2">
                    @if($searchQuery || $selectedRole || $selectedStatus || $dateFrom || $dateTo)
                        <a href="{{ route('admin.users') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition flex items-center gap-1">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i> Clear Filters
                        </a>
                    @endif
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Users Table Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-[#172B45] tracking-tight">Registered Platform Accounts</h2>
                <p class="text-[11px] text-slate-500 font-medium">Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} accounts</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">Page {{ $users->currentPage() }} of {{ $users->lastPage() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200/80 text-[10px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4">User ID</th>
                        <th class="py-3 px-4">Name & Identity</th>
                        <th class="py-3 px-4">Mobile & Phone</th>
                        <th class="py-3 px-4">Assigned Role</th>
                        <th class="py-3 px-4">Account Status</th>
                        <th class="py-3 px-4">Registered Date</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($users as $user)
                    @php
                        $roleColors = [
                            'super_admin' => 'bg-purple-50 text-purple-700 border-purple-200/70',
                            'admin' => 'bg-[#06345B]/10 text-[#06345B] border-[#06345B]/20',
                            'employee' => 'bg-sky-50 text-sky-700 border-sky-200/70',
                            'partner' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70',
                            'customer' => 'bg-amber-50 text-amber-700 border-amber-200/70',
                        ];
                        $roleBadge = $roleColors[$user->role] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <!-- User ID -->
                        <td class="py-3.5 px-4 whitespace-nowrap font-mono font-bold text-slate-500">
                            #USR-{{ $user->id }}
                        </td>

                        <!-- Name & Identity -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#06345B] text-white font-black flex items-center justify-center text-xs shrink-0">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-[#172B45] text-xs truncate">{{ $user->name }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono truncate">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- Mobile & Phone -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-semibold text-slate-700">{{ $user->phone ?? '—' }}</span>
                            @if($user->code)
                                <span class="block text-[10px] text-slate-400 font-mono">{{ $user->code }}</span>
                            @endif
                        </td>

                        <!-- Assigned Role -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-md text-[11px] font-bold border {{ $roleBadge }}">
                                {{ ucwords(str_replace('_', ' ', $user->role)) }}
                            </span>
                        </td>

                        <!-- Account Status -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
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

                        <!-- Registered Date -->
                        <td class="py-3.5 px-4 whitespace-nowrap text-slate-500 font-medium">
                            <span class="block font-bold text-slate-700">{{ $user->created_at?->format('M d, Y') ?? '—' }}</span>
                            <span class="text-[10px] text-slate-400">{{ $user->created_at?->diffForHumans() ?? '' }}</span>
                        </td>

                        <!-- Actions -->
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <!-- Details / Profile Button -->
                                <button type="button" 
                                        @click="openDetails({{ json_encode([
                                            'id' => $user->id,
                                            'name' => $user->name,
                                            'email' => $user->email,
                                            'phone' => $user->phone ?? '—',
                                            'role' => $user->role,
                                            'status' => $user->status,
                                            'code' => $user->code ?? '—',
                                            'created_at' => $user->created_at?->format('M d, Y h:i A') ?? '—',
                                            'updated_at' => $user->updated_at?->format('M d, Y h:i A') ?? '—',
                                            'roles' => $user->roles->pluck('display_name')->toArray(),
                                        ]) }})"
                                        title="View Profile Details" 
                                        class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 transition">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                </button>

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
                                        class="p-1.5 rounded-lg border border-slate-200 text-[#06345B] hover:bg-slate-100 transition">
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
                        <td colspan="7" class="py-12 text-center text-slate-400">
                            <i data-lucide="users" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-bold text-sm text-[#172B45]">No user accounts found matching your search.</p>
                            <a href="{{ route('admin.users') }}" class="inline-block mt-2 px-3 py-1 bg-slate-100 rounded-lg text-xs font-bold text-slate-600">Reset Filters</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- CREATE USER MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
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
                    <input type="text" name="name" required placeholder="e.g. Rahul Sharma" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="rahul@example.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mobile Phone</label>
                        <input type="text" name="phone" placeholder="9876543210" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Portal Role *</label>
                        <select name="role" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                            <option value="employee">Employee / Staff</option>
                            <option value="admin">Administrator</option>
                            <option value="partner">DSA Partner / Agent</option>
                            <option value="customer">Customer / Borrower</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Password *</label>
                        <input type="password" name="password" required minlength="6" placeholder="Min. 6 characters" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-bold shadow-xs">Save User Account</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT USER MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#06345B]"></i> Edit User Account
                </h3>
                <button @click="editModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/users') }}/' + currentUser.id" method="POST" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Full Legal Name *</label>
                    <input type="text" name="name" x-model="currentUser.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" x-model="currentUser.email" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mobile Phone</label>
                        <input type="text" name="phone" x-model="currentUser.phone" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Account Status</label>
                        <select name="status" x-model="currentUser.status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                            <option value="active">Active</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Reset Password (Optional)</label>
                        <input type="password" name="password" minlength="6" placeholder="Leave blank to retain current" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white font-bold shadow-xs">Update Account</button>
                </div>
            </form>
        </div>
    </div>

    <!-- USER DETAILS MODAL -->
    <div x-show="detailsModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="detailsModal = false" class="bg-white rounded-2xl max-w-xl w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-[#06345B] text-white">Profile Details</span>
                    <h3 class="text-base font-black text-[#172B45]" x-text="currentUser.name"></h3>
                </div>
                <button @click="detailsModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <div class="space-y-4 text-xs">
                <!-- User Basic Info Card -->
                <div class="grid grid-cols-2 gap-3 p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">User Identifier</span>
                        <span class="font-bold text-[#172B45] text-sm" x-text="'#USR-' + currentUser.id"></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Primary Role</span>
                        <span class="font-bold text-[#F4511E] uppercase" x-text="currentUser.role"></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Email Address</span>
                        <span class="font-mono text-slate-700" x-text="currentUser.email"></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Contact Phone</span>
                        <span class="font-semibold text-slate-700" x-text="currentUser.phone"></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Account Status</span>
                        <span class="font-bold uppercase" :class="currentUser.status === 'active' ? 'text-emerald-600' : 'text-rose-600'" x-text="currentUser.status"></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Registration Timestamp</span>
                        <span class="text-slate-600 font-medium" x-text="currentUser.created_at"></span>
                    </div>
                </div>

                <!-- Assigned Roles Chips -->
                <div class="space-y-1.5">
                    <span class="text-[10px] uppercase font-bold text-slate-500 block">Associated Security Roles</span>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="r in currentUser.roles" :key="r">
                            <span class="px-2.5 py-1 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 font-bold text-[11px]" x-text="r"></span>
                        </template>
                        <span x-show="!currentUser.roles || currentUser.roles.length === 0" class="text-slate-400 italic">No secondary role attachments.</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                <span class="text-[11px] text-slate-400">Account records are synchronized with database.</span>
                <button type="button" @click="detailsModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 font-bold text-slate-700 text-xs">Close</button>
            </div>
        </div>
    </div>

</div>
@endsection
