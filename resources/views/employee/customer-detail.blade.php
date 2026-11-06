@extends('layouts.portal')

@section('portal_title', 'Customer Dossier - ' . ($customer->user->name ?? 'Borrower') . ' - Staff Operations')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Borrower Dossier')

@section('portal_content')
<div class="space-y-6">

    <!-- Back Link -->
    <div>
        <a href="{{ route('employee.customers') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Customers Directory</span>
        </a>
    </div>

    <!-- Customer Hero Card -->
    <div class="bg-gradient-to-r from-[#06345B] via-[#064A78] to-[#0B0F19] text-white p-6 sm:p-8 rounded-3xl shadow-xl border border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white font-black text-2xl flex items-center justify-center">
                {{ strtoupper(substr($customer->user->name ?? 'C', 0, 1)) }}
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl font-black text-white">{{ $customer->user->name ?? 'Customer' }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[11px] font-bold border border-emerald-400/30">
                        Active Borrower
                    </span>
                </div>
                <p class="text-slate-300 text-xs mt-1">
                    Customer ID: <strong class="text-white">CUST-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}</strong> &bull; Member since {{ $customer->created_at->format('M Y') }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="px-4 py-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/10 text-right">
                <div class="text-[10px] uppercase font-bold text-slate-300">Active Files Assigned</div>
                <div class="text-xl font-black text-white">{{ $customer->applications->count() }}</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left 1 Col: Masked Compliance Profile -->
        <div class="space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                    Compliance & KYC Profile
                </h2>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Phone Contact</span>
                        <span class="font-bold text-slate-800">{{ $customer->user->phone ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Email Address</span>
                        <span class="font-bold text-slate-800">{{ $customer->user->email ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">PAN Number (Masked)</span>
                        <span class="font-mono font-bold text-slate-800">
                            {{ $customer->pan_number ? substr($customer->pan_number, 0, 2) . 'XXXX' . substr($customer->pan_number, -2) : '—' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Aadhaar Number (Masked)</span>
                        <span class="font-mono font-bold text-slate-800">
                            {{ $customer->aadhaar_number ? 'XXXX-XXXX-' . substr($customer->aadhaar_number, -4) : '—' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Date of Birth / Gender</span>
                        <span class="font-bold text-slate-800">
                            {{ $customer->dob ? \Carbon\Carbon::parse($customer->dob)->format('d M Y') : '—' }} / {{ $customer->gender ?? '—' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Employment & Income</span>
                        <span class="font-bold text-slate-800">
                            {{ $customer->employment_type ?? 'Salaried' }} &bull; {{ $customer->monthly_income ? '₹' . number_format($customer->monthly_income) . '/mo' : '—' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Employer / Company</span>
                        <span class="font-bold text-slate-800">{{ $customer->company_name ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Primary Bank</span>
                        <span class="font-bold text-slate-800">{{ $customer->bank_name ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block text-[11px]">Full Address</span>
                        <span class="font-medium text-slate-700 leading-relaxed block">
                            {{ $customer->address ?? ($customer->city . ', ' . $customer->state . ' - ' . $customer->pincode) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right 2 Cols: Loan Applications & Attached Documents -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Active Loan Applications Table -->
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="file-text" class="w-4 h-4 text-sky-600"></i>
                    Assigned Loan Applications
                </h2>

                <div class="divide-y divide-slate-100">
                    @forelse($customer->applications as $app)
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div>
                                <div class="font-black text-slate-900">#{{ $app->application_no }} &bull; {{ $app->product->name ?? 'Loan' }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    Lender: <strong class="text-slate-700">{{ $app->lender->name ?? 'Direct Underwriting' }}</strong> &bull; Amount: <strong>₹{{ number_format($app->requested_amount) }}</strong>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                    {{ $app->status }}
                                </span>
                                <a href="{{ route('employee.applications.show', $app->id) }}"
                                   class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-[#F4511E] text-white text-xs font-bold transition">
                                    Open File &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 text-xs">
                            No active loan applications assigned to your desk for this borrower.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- KYC Documents -->
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="folder-check" class="w-4 h-4 text-amber-500"></i>
                    Customer KYC Documents
                </h2>

                <div class="divide-y divide-slate-100">
                    @forelse($customer->documents as $cdoc)
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2.5">
                                <i data-lucide="file" class="w-4 h-4 text-slate-400"></i>
                                <div>
                                    <div class="font-bold text-slate-900">{{ $cdoc->document_name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $cdoc->document_type }} &bull; Uploaded {{ $cdoc->created_at->format('d M Y') }}</div>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                {{ $cdoc->status ?? 'Active' }}
                            </span>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 text-xs">
                            No customer-level documents uploaded yet.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

