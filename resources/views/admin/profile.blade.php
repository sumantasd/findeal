@extends('layouts.portal')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto pb-12" x-data="{ avatarPreview: null }">
    <!-- Breadcrumb & Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#F4511E] transition">Dashboard</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <span>Account</span>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <span class="text-[#172B45] font-semibold">My Profile</span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45] tracking-tight">Admin Profile</h1>
            <p class="text-slate-500 text-sm mt-0.5">Manage your personal account credentials, contact information and profile identity</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.settings.security') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition shadow-xs">
                <i data-lucide="shield-check" class="w-4 h-4 text-[#06345B]"></i>
                <span>Security Settings</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition shadow-xs">
                <i data-lucide="external-link" class="w-4 h-4 text-slate-500"></i>
                <span>Public Website</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <div class="flex items-center gap-2 font-bold mb-1">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i>
                <span>Please correct the errors below:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5 pl-2">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: User Summary Card -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs text-center relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-24 bg-gradient-to-r from-[#06345B] via-[#064A78] to-[#0B0F19]"></div>

                <div class="relative pt-8">
                    <!-- Avatar Display -->
                    <div class="relative mx-auto w-24 h-24 mb-3">
                        <template x-if="avatarPreview">
                            <img :src="avatarPreview" class="w-24 h-24 rounded-2xl object-cover ring-4 ring-white shadow-md mx-auto">
                        </template>
                        <template x-if="!avatarPreview">
                            <div>
                                @if(!empty($user->avatar))
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-2xl object-cover ring-4 ring-white shadow-md mx-auto">
                                @else
                                    <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-[#06345B] to-[#0B0F19] text-white font-black text-2xl flex items-center justify-center ring-4 ring-white shadow-md mx-auto">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                        </template>
                        <span class="absolute bottom-0 right-0 w-4 h-4 rounded-full bg-emerald-500 ring-2 ring-white" title="Account Active"></span>
                    </div>

                    <h2 class="text-lg font-black text-[#172B45]">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $user->email }}</p>

                    <div class="flex items-center justify-center gap-2 mt-3">
                        <span class="px-2.5 py-1 rounded-md bg-[#06345B] text-white text-[10px] font-black uppercase tracking-wider">
                            {{ $user->isSuperAdmin() ? 'Super Admin' : 'Admin' }}
                        </span>
                        <span class="px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase tracking-wider">
                            {{ ucfirst($user->status ?? 'active') }}
                        </span>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-slate-100 space-y-3 text-left">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 flex items-center gap-2">
                            <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-400"></i> Mobile
                        </span>
                        <span class="font-semibold text-slate-700">{{ $user->phone ?? 'Not provided' }}</span>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 flex items-center gap-2">
                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i> Account Created
                        </span>
                        <span class="font-semibold text-slate-700">{{ $user->created_at?->format('d M Y') ?? 'N/A' }}</span>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 flex items-center gap-2">
                            <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i> Last Login
                        </span>
                        <span class="font-semibold text-slate-700">{{ $lastLogin?->created_at?->diffForHumans() ?? 'Current Session' }}</span>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 flex items-center gap-2">
                            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-slate-400"></i> Last Updated
                        </span>
                        <span class="font-semibold text-slate-700">{{ $user->updated_at?->diffForHumans() ?? 'Recently' }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Access Links -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-2">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Security & Controls</h3>
                
                <a href="{{ route('admin.settings.security') }}" class="flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition group">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-orange-50 text-[#F4511E] flex items-center justify-center">
                            <i data-lucide="key" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Change Password</p>
                            <p class="text-[11px] text-slate-400">Update your login credentials</p>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform"></i>
                </a>

                <a href="{{ route('admin.settings.security') }}" class="flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition group">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#06345B] flex items-center justify-center">
                            <i data-lucide="monitor" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Active Sessions</p>
                            <p class="text-[11px] text-slate-400">Manage connected devices</p>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform"></i>
                </a>
            </div>
        </div>

        <!-- Right Column: Profile Edit Form & Activity Log -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Profile Edit Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-bold text-[#172B45]">Edit Personal Profile</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Update your display name, contact phone, and profile photo</p>
                    </div>
                    <span class="text-xs font-medium text-slate-400">User ID: #{{ $user->id }}</span>
                </div>

                <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <!-- Profile Photo Uploader -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Profile Picture / Avatar</label>
                        <div class="flex items-center gap-4">
                            <div class="relative shrink-0">
                                <template x-if="avatarPreview">
                                    <img :src="avatarPreview" class="w-16 h-16 rounded-xl object-cover ring-2 ring-slate-200">
                                </template>
                                <template x-if="!avatarPreview">
                                    <div>
                                        @if(!empty($user->avatar))
                                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-xl object-cover ring-2 ring-slate-200">
                                        @else
                                            <div class="w-16 h-16 rounded-xl bg-[#06345B] text-white font-black text-xl flex items-center justify-center ring-2 ring-slate-200">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>
                                </template>
                            </div>

                            <div class="flex-1">
                                <label class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer transition shadow-xs">
                                    <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                                    <span>Choose New Photo</span>
                                    <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp" class="hidden"
                                           @change="const file = $event.target.files[0]; if (file) { avatarPreview = URL.createObjectURL(file); }">
                                </label>
                                <p class="text-[11px] text-slate-400 mt-1.5">Supported formats: JPG, PNG, WEBP. Max file size: 2MB.</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                        <!-- Full Name -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Full Name <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition">
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Email Address <span class="text-rose-500">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition">
                            <span class="block text-[11px] text-slate-400 mt-1">This email is your central authentication login.</span>
                        </div>

                        <!-- Mobile Number -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Mobile Number
                            </label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+91 9876543210"
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition">
                        </div>

                        <!-- Role (Read Only) -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5 flex items-center justify-between">
                                <span>Platform Role</span>
                                <span class="text-[10px] text-slate-400 font-normal">Managed by Roles Desk</span>
                            </label>
                            <input type="text" value="{{ $user->isSuperAdmin() ? 'Super Administrator' : 'Administrator' }}" disabled
                                   class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-sm font-semibold text-slate-500 cursor-not-allowed">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="submit" class="px-6 py-2.5 bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-bold uppercase tracking-wider rounded-xl transition shadow-sm flex items-center gap-2">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            <span>Save Profile Changes</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Recent Activity Desk -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#06345B] flex items-center justify-center">
                            <i data-lucide="history" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-[#172B45]">Recent Account Activity</h2>
                            <p class="text-xs text-slate-500">Audit trail of actions performed by your administrator account</p>
                        </div>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg">Last 10 Logs</span>
                </div>

                @if($recentActivities->count() > 0)
                    <div class="divide-y divide-slate-100">
                        @foreach($recentActivities as $act)
                            <div class="py-3 flex items-start justify-between gap-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-7 h-7 rounded-lg bg-blue-50 text-[#06345B] flex items-center justify-center shrink-0 mt-0.5">
                                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-800">{{ $act->description ?? $act->action }}</p>
                                        <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-0.5">
                                            <span class="font-mono">{{ $act->action }}</span>
                                            <span>•</span>
                                            <span>IP: {{ $act->ip_address ?? '127.0.0.1' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <span class="text-[11px] font-semibold text-slate-500 whitespace-nowrap">{{ $act->created_at->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-8 text-center text-slate-400 text-xs">
                        <i data-lucide="activity" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                        <p>No activity logs recorded for this account yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
