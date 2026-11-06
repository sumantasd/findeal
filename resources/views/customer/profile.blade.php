@extends('layouts.portal')

@section('portal_title', 'My Profile — FINDEAL Customer Portal')
@section('page_title', 'Customer Profile')

@section('portal_content')
<div class="max-w-4xl mx-auto space-y-8">

    <!-- Top Identity Card -->
    <div class="bg-gradient-to-br from-[#06345B] via-[#064A78] to-[#0B0F19] text-white p-6 sm:p-8 rounded-3xl shadow-xl flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-white/15 backdrop-blur-md border border-white/20 text-white font-black text-2xl flex items-center justify-center shadow-md">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h1 class="text-xl sm:text-2xl font-black text-white">{{ $user->name }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[11px] font-black uppercase border border-emerald-400/30">
                        {{ $customer->status ?? 'Active' }} Customer
                    </span>
                </div>
                <p class="text-xs text-slate-300 mt-1">
                    {{ $user->email }} &bull; Phone: {{ $user->phone }} &bull; Customer #CUST-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
                </p>
            </div>
        </div>

        <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 text-xs text-slate-200 space-y-1">
            <span class="block text-[10px] text-slate-400 uppercase font-black">KYC Status</span>
            <span class="font-extrabold text-white flex items-center gap-1.5">
                <i data-lucide="shield-check" class="w-4 h-4 text-emerald-400"></i>
                {{ $kycVerified ? 'Verified Identity' : 'Pending Verification' }}
            </span>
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
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i> Please correct the errors below:
            </div>
            @foreach ($errors->all() as $error)
                <p class="pl-6">&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Profile Edit Form -->
    <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- 1. Personal & Identity Details -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-base font-black text-[#172B45]">Personal & Identity Information</h2>
                <p class="text-xs text-slate-500 mt-0.5">Government ID records are locked once verified by our compliance team.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Legal Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Mobile Phone <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Date of Birth</label>
                    <input type="date" name="dob" value="{{ old('dob', $customer->dob ? \Carbon\Carbon::parse($customer->dob)->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Gender</label>
                    <select name="gender" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                        <option value="">-- Select Gender --</option>
                        <option value="Male" {{ old('gender', $customer->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender', $customer->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ old('gender', $customer->gender) === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <!-- PAN Card (Protected if already verified) -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold text-slate-700 uppercase">PAN Card Number</label>
                        @if($customer->pan_number)
                            <span class="text-[10px] text-emerald-600 font-bold flex items-center gap-1">
                                <i data-lucide="lock" class="w-3 h-3"></i> Verified
                            </span>
                        @endif
                    </div>
                    <input type="text" name="pan_number" value="{{ old('pan_number', $customer->pan_number) }}"
                           placeholder="ABCDE1234F" maxlength="10"
                           {{ $customer->pan_number ? 'readonly' : '' }}
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold uppercase text-[#172B45] focus:outline-none focus:border-[#06345B] {{ $customer->pan_number ? 'bg-slate-50 cursor-not-allowed' : '' }}">
                </div>

                <!-- Aadhaar Number (Protected if already verified) -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold text-slate-700 uppercase">Aadhaar Card Number</label>
                        @if($customer->aadhaar_number)
                            <span class="text-[10px] text-emerald-600 font-bold flex items-center gap-1">
                                <i data-lucide="lock" class="w-3 h-3"></i> Verified
                            </span>
                        @endif
                    </div>
                    <input type="text" name="aadhaar_number" value="{{ old('aadhaar_number', $customer->aadhaar_number) }}"
                           placeholder="12-digit number" maxlength="12"
                           {{ $customer->aadhaar_number ? 'readonly' : '' }}
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B] {{ $customer->aadhaar_number ? 'bg-slate-50 cursor-not-allowed' : '' }}">
                </div>
            </div>
        </div>

        <!-- 2. Address Details -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-base font-black text-[#172B45]">Current Residential Address</h2>
                <p class="text-xs text-slate-500 mt-0.5">Used for location-based institutional lender matching.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Street Address</label>
                    <textarea name="address" rows="2" placeholder="House/Flat No, Building, Street, Landmark"
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">{{ old('address', $customer->address) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">City</label>
                    <input type="text" name="city" value="{{ old('city', $customer->city) }}" placeholder="e.g. Mumbai"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">State</label>
                    <input type="text" name="state" value="{{ old('state', $customer->state) }}" placeholder="e.g. Maharashtra"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">PIN Code</label>
                    <input type="text" name="pincode" value="{{ old('pincode', $customer->pincode) }}" placeholder="e.g. 400001" maxlength="6"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>
            </div>
        </div>

        <!-- 3. Employment & Financial Information -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-base font-black text-[#172B45]">Employment & Banking Profile</h2>
                <p class="text-xs text-slate-500 mt-0.5">Parameters applied to calculate pre-approved loan amounts and rates.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Employment Type</label>
                    <select name="employment_type" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                        <option value="Salaried" {{ old('employment_type', $customer->employment_type) === 'Salaried' ? 'selected' : '' }}>Salaried</option>
                        <option value="Self-Employed Professional" {{ old('employment_type', $customer->employment_type) === 'Self-Employed Professional' ? 'selected' : '' }}>Self-Employed Professional</option>
                        <option value="Self-Employed Business" {{ old('employment_type', $customer->employment_type) === 'Self-Employed Business' ? 'selected' : '' }}>Self-Employed Business</option>
                        <option value="Contractor / Consultant" {{ old('employment_type', $customer->employment_type) === 'Contractor / Consultant' ? 'selected' : '' }}>Contractor / Consultant</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Employer / Business Name</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $customer->company_name) }}" placeholder="e.g. Infosys Ltd"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Net Monthly Income (₹)</label>
                    <input type="number" name="monthly_income" value="{{ old('monthly_income', $customer->monthly_income) }}" min="0" placeholder="e.g. 85000"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Primary Salary / Operating Bank</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $customer->bank_name) }}" placeholder="e.g. HDFC Bank"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-black text-xs uppercase tracking-wider transition shadow-sm">
                    Save Profile Changes
                </button>
            </div>
        </div>

    </form>

</div>
@endsection
