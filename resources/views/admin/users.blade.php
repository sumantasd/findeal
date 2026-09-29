@extends('layouts.portal')

@section('portal_title', 'User Management - Admin Panel')
@section('portal_badge', 'ADMIN PANEL')
@section('page_title', 'User Management')

@section('sidebar_menu')
<a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Overview
</a>
<a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-[#064A78] text-white font-bold">
    <i data-lucide="users" class="w-4 h-4 text-[#F4511E]"></i> User Management
</a>
<a href="{{ route('admin.leads') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="user-plus" class="w-4 h-4"></i> All Leads
</a>
<a href="{{ route('admin.applications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="file-text" class="w-4 h-4"></i> Applications
</a>
<a href="{{ route('admin.lenders') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="building" class="w-4 h-4"></i> Lenders & Banks
</a>
<a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="package" class="w-4 h-4"></i> Loan Products
</a>
<a href="{{ route('admin.commissions') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="wallet" class="w-4 h-4"></i> Commissions & Payouts
</a>
<a href="{{ route('admin.cms') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78]/50 text-slate-300 font-medium">
    <i data-lucide="globe" class="w-4 h-4"></i> Website CMS
</a>
@endsection

@section('portal_content')
<div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
    <h3 class="text-lg font-extrabold text-[#172B45] mb-6">Registered System Users across Portals</h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F4F7FB] text-slate-700 font-bold border-b border-slate-200">
                <tr>
                    <th class="p-4">Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Phone</th>
                    <th class="p-4">Portal Role</th>
                    <th class="p-4">Code / Ref</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $user)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-bold text-[#172B45]">{{ $user->name }}</td>
                        <td class="p-4 text-slate-700">{{ $user->email }}</td>
                        <td class="p-4 text-slate-600">{{ $user->phone ?? 'N/A' }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-full bg-[#064A78]/10 text-[#064A78] text-xs font-black uppercase">{{ $user->role }}</span></td>
                        <td class="p-4 text-slate-500 font-mono text-xs">{{ $user->code ?? 'N/A' }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-full bg-[#06345B] text-white text-xs font-bold">{{ $user->status }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
</div>
@endsection
