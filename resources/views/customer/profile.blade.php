@extends('layouts.portal')

@section('portal_title', 'My Profile - Customer Portal')
@section('portal_badge', 'CUSTOMER PORTAL')
@section('page_title', 'Customer Profile')

@section('sidebar_menu')
<a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
</a>
<a href="{{ route('customer.apply') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="plus-circle" class="w-4 h-4"></i> Apply for Loan
</a>
<a href="{{ route('customer.documents') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="file-text" class="w-4 h-4"></i> Document Vault
</a>
<a href="{{ route('customer.support') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="help-circle" class="w-4 h-4"></i> Support Tickets
</a>
<a href="{{ route('customer.profile') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="user" class="w-4 h-4"></i> My Profile
</a>
@endsection

@section('portal_content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
    <h3 class="text-xl font-extrabold text-slate-900 mb-6">Personal & Financial Information</h3>

    <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-4">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Mobile Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">PAN Number</label>
                <input type="text" name="pan_number" value="{{ old('pan_number', $customer->pan_number ?? '') }}" placeholder="ABCDE1234F" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Aadhaar Number</label>
                <input type="text" name="aadhaar_number" value="{{ old('aadhaar_number', $customer->aadhaar_number ?? '') }}" placeholder="12-digit number" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Employment Type</label>
                <select name="employment_type" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                    <option value="Salaried" {{ ($customer->employment_type ?? '') === 'Salaried' ? 'selected' : '' }}>Salaried</option>
                    <option value="Self-Employed" {{ ($customer->employment_type ?? '') === 'Self-Employed' ? 'selected' : '' }}>Self-Employed</option>
                    <option value="Business" {{ ($customer->employment_type ?? '') === 'Business' ? 'selected' : '' }}>Business Owner</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Monthly Income (₹)</label>
                <input type="number" name="monthly_income" value="{{ old('monthly_income', $customer->monthly_income ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">City</label>
                <input type="text" name="city" value="{{ old('city', $customer->city ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">State</label>
                <input type="text" name="state" value="{{ old('state', $customer->state ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Full Residential Address</label>
            <textarea name="address" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">{{ old('address', $customer->address ?? '') }}</textarea>
        </div>

        <button type="submit" class="w-full py-3.5 rounded-xl gradient-emerald text-white font-extrabold text-sm shadow-md">
            Save Profile Updates
        </button>
    </form>
</div>
@endsection
