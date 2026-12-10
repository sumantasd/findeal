@extends('layouts.app')

@section('title', 'Register Account - FINDEAL')

@section('content')
<div class="py-16 bg-slate-50 min-h-[80vh] flex items-center justify-center" x-data="{ regRole: '{{ $type }}' }">
    <div class="max-w-md w-full px-4">
        
        <div class="text-center mb-8">
            <h2 class="text-2xl font-black text-slate-900">Create FINDEAL Account</h2>
            <p class="text-xs text-slate-500 mt-1">Join as a Customer or FINDEAL Partner</p>
        </div>

        <!-- Role Selector Tabs -->
        <div class="grid grid-cols-2 gap-2 p-1 bg-slate-200 rounded-2xl mb-6">
            <button @click="regRole = 'customer'" :class="{ 'bg-white text-slate-900 shadow-xs font-black': regRole === 'customer', 'text-slate-600 font-bold': regRole !== 'customer' }" class="py-2.5 rounded-xl text-xs transition">
                Customer Account
            </button>
            <button @click="regRole = 'partner'" :class="{ 'bg-white text-slate-900 shadow-xs font-black': regRole === 'partner', 'text-slate-600 font-bold': regRole !== 'partner' }" class="py-2.5 rounded-xl text-xs transition">
                FINDEAL Partner Account
            </button>
        </div>

        <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xl">
            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="role" :value="regRole">

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Full Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>

                <div x-show="regRole === 'partner'">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Company / Firm Name</label>
                    <input type="text" name="company_name" placeholder="e.g. Apex Financials" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Address</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Mobile Number</label>
                    <input type="tel" name="phone" placeholder="10-digit mobile" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-[#F4511E] hover:bg-[#D84315] active:bg-[#BF360C] text-white font-extrabold text-sm shadow-md hover:shadow-lg transition-all focus:outline-none focus:ring-4 focus:ring-[#F4511E]/30 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer flex items-center justify-center gap-2">
                    <span>Create Account & Continue</span>
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-slate-100 text-center text-xs text-slate-500">
                Already registered? <a href="{{ route('login') }}" class="font-bold text-[#F4511E] hover:underline">Sign In</a>
            </div>
        </div>
    </div>
</div>
@endsection
