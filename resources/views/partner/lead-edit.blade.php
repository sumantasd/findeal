@extends('layouts.portal')

@section('portal_title', 'Edit Lead #' . $lead->lead_code . ' - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('partner.leads.show', $lead->id) }}" class="text-xs font-bold text-[#064A78] hover:underline flex items-center gap-1 mb-1">
                ← Back to Lead Details
            </a>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Edit Lead Information</h1>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-xs">
        <form action="{{ route('partner.leads.update', $lead->id) }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Full Name *</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $lead->full_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Mobile Number *</label>
                    <input type="text" name="phone" value="{{ old('phone', $lead->phone) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email', $lead->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">City / Location</label>
                    <input type="text" name="city" value="{{ old('city', $lead->city) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Loan Category *</label>
                    <select name="loan_category_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $lead->loan_category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Required Loan Amount (INR) *</label>
                    <input type="number" name="requested_amount" value="{{ old('requested_amount', $lead->requested_amount) }}" min="10000" step="5000" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Employment Type *</label>
                    <select name="employment_type" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200">
                        <option value="salaried" {{ $lead->employment_type === 'salaried' ? 'selected' : '' }}>Salaried Employee</option>
                        <option value="self_employed" {{ $lead->employment_type === 'self_employed' ? 'selected' : '' }}>Self Employed Professional</option>
                        <option value="business" {{ $lead->employment_type === 'business' ? 'selected' : '' }}>Business Owner / MSME</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Monthly Income (INR) *</label>
                    <input type="number" name="monthly_income" value="{{ old('monthly_income', $lead->monthly_income) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Remarks</label>
                <textarea name="remarks" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200">{{ old('remarks', $lead->remarks) }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('partner.leads.show', $lead->id) }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold uppercase tracking-wider">Save Changes</button>
            </div>
        </form>
    </div>

</div>
@endsection
