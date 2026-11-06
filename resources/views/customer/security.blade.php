@extends('layouts.portal')

@section('portal_title', 'Security Settings — FINDEAL Customer Portal')
@section('page_title', 'Account Security Settings')

@section('portal_content')
<div class="max-w-4xl mx-auto space-y-8">

    <!-- Top Header Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#172B45] tracking-tight">Security & Authentication</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">Manage your sign-in credentials, password complexity, and active device sessions.</p>
        </div>

        <div class="px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2 self-start sm:self-auto">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>256-Bit Encrypted Portal</span>
        </div>
    </div>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
            <div class="flex items-center gap-2 font-black text-rose-900">
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i> Security Validation Notice:
            </div>
            @foreach ($errors->all() as $error)
                <p class="pl-6">&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Change Password Section -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-6">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-black text-[#172B45]">Change Account Password</h2>
            <p class="text-xs text-slate-500 mt-0.5">Use at least 8 characters with a mix of uppercase letters, lowercase letters, numbers, and symbols.</p>
        </div>

        <form action="{{ route('customer.security.password') }}" method="POST" class="space-y-4 max-w-xl">
            @csrf

            <!-- Current Password -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Current Password <span class="text-rose-500">*</span></label>
                <input type="password" name="current_password" required placeholder="Enter your current password"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
            </div>

            <!-- New Password -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">New Password <span class="text-rose-500">*</span></label>
                <input type="password" name="password" required placeholder="Enter new strong password"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
            </div>

            <!-- Password Confirmation -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Confirm New Password <span class="text-rose-500">*</span></label>
                <input type="password" name="password_confirmation" required placeholder="Re-type new password"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
            </div>

            <div class="pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-black text-xs uppercase tracking-wider transition shadow-sm">
                    Update Password
                </button>
            </div>
        </form>
    </div>

    <!-- Active Sessions & Security Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Current Session Details -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-2xs space-y-4 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#064A78] flex items-center justify-center font-bold">
                        <i data-lucide="laptop" class="w-4 h-4"></i>
                    </div>
                    <h3 class="text-sm font-black text-[#172B45] uppercase tracking-wider">Current Browser Session</h3>
                </div>

                <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-200/80 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-400">IP Address:</span>
                        <span class="font-bold text-slate-800">{{ request()->ip() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Authentication:</span>
                        <span class="font-bold text-emerald-600">Active (Web Guard)</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Account Role:</span>
                        <span class="font-bold text-[#064A78] uppercase">Customer Portal</span>
                    </div>
                </div>
            </div>

            <!-- Invalidate Other Sessions Form -->
            <form action="{{ route('customer.security.logout-others') }}" method="POST" class="pt-4 border-t border-slate-100 space-y-3"
                  onsubmit="return confirm('Sign out all other browser sessions across your devices?');">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Confirm Password to Sign Out Others</label>
                    <input type="password" name="password" required placeholder="Enter password to confirm"
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs flex items-center justify-center gap-2 transition">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Sign Out Other Devices
                </button>
            </form>
        </div>

        <!-- Recent Security Activities -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-2xs space-y-4">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold">
                    <i data-lucide="shield" class="w-4 h-4"></i>
                </div>
                <h3 class="text-sm font-black text-[#172B45] uppercase tracking-wider">Security Activity Trail</h3>
            </div>

            @if($recentLogins->isEmpty())
                <div class="py-8 text-center text-slate-400 text-xs">
                    No recent security activity logged.
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach($recentLogins as $act)
                        <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-200/80 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-[#172B45] block">{{ ucfirst(str_replace('_', ' ', $act->action)) }}</span>
                                <span class="text-[10px] text-slate-400 block">{{ $act->description }}</span>
                            </div>
                            <span class="text-[10px] text-slate-400 font-medium shrink-0">
                                {{ $act->created_at->format('d M, h:i A') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

</div>
@endsection

