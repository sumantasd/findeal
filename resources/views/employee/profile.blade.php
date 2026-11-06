@extends('layouts.portal')

@section('portal_title', 'My Profile - Staff Operations')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Employee Profile & Directory Record')

@section('portal_content')
<div class="space-y-6">

    <!-- Hero Profile Header -->
    <div class="bg-gradient-to-r from-[#06345B] via-[#064A78] to-[#0B0F19] text-white p-6 sm:p-8 rounded-3xl shadow-xl border border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white font-black text-2xl flex items-center justify-center">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl font-black text-white">{{ $user->name }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[11px] font-bold border border-emerald-400/30">
                        {{ ucfirst($employee->status ?? 'Active') }}
                    </span>
                </div>
                <p class="text-slate-300 text-xs mt-1">
                    {{ $employee->designation ?? 'Operations Officer' }} &bull; Department: <strong class="text-white">{{ $employee->department ?? 'Operations' }}</strong>
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="px-4 py-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/10 text-right">
                <div class="text-[10px] uppercase font-bold text-slate-300">Staff Code</div>
                <div class="text-lg font-black text-white">{{ $employee->employee_code ?? 'EMP-1001' }}</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Column 1: Read-Only HR & Governance Details -->
        <div class="space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <i data-lucide="lock" class="w-4 h-4 text-slate-500"></i>
                        HR Protected Records
                    </h2>
                    <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-slate-100 text-slate-600">
                        Read Only
                    </span>
                </div>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Employee Code</span>
                        <span class="font-bold text-slate-800">{{ $employee->employee_code ?? 'EMP-1001' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Official Email</span>
                        <span class="font-bold text-slate-800">{{ $user->email }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Assigned Department</span>
                        <span class="font-bold text-slate-800">{{ $employee->department ?? 'Operations' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Designation</span>
                        <span class="font-bold text-slate-800">{{ $employee->designation ?? 'Senior Loan Officer' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Employment Type</span>
                        <span class="font-bold text-slate-800">{{ $employee->employment_type ?? 'Full-time' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Joining Date</span>
                        <span class="font-bold text-slate-800">
                            {{ $employee->joining_date ? $employee->joining_date->format('d F Y') : '—' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Monthly Work Capacity</span>
                        <span class="font-bold text-slate-800">{{ $employee->monthly_capacity_tasks ?? 30 }} cases/mo</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Payroll & Compensation</span>
                        <span class="font-semibold text-slate-600 italic">Confidential (Admin Managed)</span>
                    </div>
                </div>

                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 text-[11px] text-slate-500 leading-relaxed">
                    <i data-lucide="info" class="w-3.5 h-3.5 inline mr-1 text-sky-600"></i>
                    To request changes to your designation, department, or compensation details, contact the HR Operations desk.
                </div>
            </div>
        </div>

        <!-- Column 2 & 3: Editable Personal Information -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="user-pen" class="w-4 h-4 text-[#F4511E]"></i>
                    Personal Profile Details
                </h2>

                <form action="{{ route('employee.profile.update') }}" method="POST" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Full Name <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Primary Phone Number
                            </label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                   placeholder="e.g. 9876543210"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Employee Code (Locked)
                            </label>
                            <input type="text" value="{{ $employee->employee_code ?? 'EMP-1001' }}" disabled
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-400 font-bold cursor-not-allowed">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Residential Address
                        </label>
                        <textarea name="address" rows="3" placeholder="Enter your full current residential address..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none leading-relaxed">{{ old('address', $employee->address) }}</textarea>
                    </div>

                    <div class="pt-2 text-right">
                        <button type="submit" class="px-6 py-3 rounded-2xl bg-[#F4511E] hover:bg-[#E64A19] text-white text-xs font-bold transition shadow-md">
                            Save Profile Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection

