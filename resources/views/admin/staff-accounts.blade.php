@extends('layouts.portal')

@section('portal_title', 'Staff Accounts - FINDEAL Admin')
@section('page_title', 'Staff Accounts & Operations Team')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex justify-between items-center">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Operations Staff & Officers</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage employee accounts, designations, and department access.</p>
        </div>
        <button onclick="document.getElementById('addStaffModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-[#F4511E] text-white font-extrabold text-xs">
            Add Staff Member
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Employee Code</th>
                        <th class="p-4">Staff Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Department</th>
                        <th class="p-4">Designation</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($staff as $emp)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">{{ $emp->employee_code }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $emp->user->name ?? 'Staff' }}</td>
                        <td class="p-4 text-slate-600">{{ $emp->user->email ?? '' }}</td>
                        <td class="p-4 font-extrabold text-[#F4511E]">{{ $emp->department }}</td>
                        <td class="p-4 text-slate-700 font-semibold">{{ $emp->designation ?? 'Officer' }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-emerald-50 text-emerald-700">Active</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-slate-400 font-semibold">No staff accounts registered.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="addStaffModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <h3 class="font-black text-lg text-[#172B45]">Create Staff Member</h3>
            <form action="{{ route('admin.staff.accounts.store') }}" method="POST" class="space-y-3 text-xs font-semibold">
                @csrf
                <div>
                    <label class="block text-slate-700 uppercase mb-1">Full Name</label>
                    <input type="text" name="name" required placeholder="e.g. Vikramaditya Roy" class="w-full px-4 py-2.5 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-slate-700 uppercase mb-1">Corporate Email</label>
                    <input type="email" name="email" required placeholder="vikram@findeal.in" class="w-full px-4 py-2.5 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-slate-700 uppercase mb-1">Temporary Password</label>
                    <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-2.5 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-slate-700 uppercase mb-1">Department</label>
                    <select name="department" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300">
                        <option value="Loan Processing">Loan Processing</option>
                        <option value="Verification & KYC">Verification & KYC</option>
                        <option value="Customer Support">Customer Support</option>
                        <option value="Finance & Payouts">Finance & Payouts</option>
                    </select>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('addStaffModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] text-white font-bold">Save Staff</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
