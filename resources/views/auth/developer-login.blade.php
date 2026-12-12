@extends('layouts.admin-auth')

@section('title', 'Developer Access - FINDEAL')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#06345B] px-4 py-10" x-data="{ showPassword: false }">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-slate-200 p-8 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <img src="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('admin_logo') ?: \App\Models\Setting::get('site_logo'), 'images/findeal-official-logo.jpg') }}"
                 alt="FINDEAL" class="h-8 w-auto object-contain">
            <span class="px-3 py-1 rounded-full bg-[#F4511E]/10 text-[#F4511E] text-[10px] font-black uppercase tracking-widest">
                Developer Access
            </span>
        </div>

        <div>
            <h1 class="text-xl font-black text-[#172B45]">Restricted Developer Sign In</h1>
            <p class="text-xs text-slate-500 mt-1">Explicitly designated Developer identity required. All access attempts are logged.</p>
        </div>

        @if($errors->any())
            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                @foreach($errors->all() as $error)
                    <div>&bull; {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('developer.login') }}" method="POST" class="space-y-4" autocomplete="off">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Developer Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-[#06345B] focus:ring-[#06345B]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                <div class="relative">
                    <input :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm pr-16 focus:border-[#06345B] focus:ring-[#06345B]">
                    <button type="button" @click="showPassword = !showPassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-bold text-[#06345B] cursor-pointer">
                        <span x-text="showPassword ? 'Hide' : 'Show'"></span>
                    </button>
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-black text-xs uppercase tracking-wider shadow cursor-pointer transition">
                Authenticate Developer Session
            </button>
        </form>

        <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-400 text-center">
            FINDEAL Security Perimeter &bull; No public registration or self-service elevation
        </div>
    </div>
</div>
@endsection
