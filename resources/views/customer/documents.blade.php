@extends('layouts.portal')

@section('portal_title', 'Document Vault - Customer Portal')
@section('portal_badge', 'CUSTOMER PORTAL')
@section('page_title', 'Document Vault & KYC Upload')

@section('sidebar_menu')
<a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
</a>
<a href="{{ route('customer.apply') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="plus-circle" class="w-4 h-4"></i> Apply for Loan
</a>
<a href="{{ route('customer.documents') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="file-text" class="w-4 h-4"></i> Document Vault
</a>
<a href="{{ route('customer.support') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="help-circle" class="w-4 h-4"></i> Support Tickets
</a>
<a href="{{ route('customer.profile') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="user" class="w-4 h-4"></i> My Profile
</a>
@endsection

@section('portal_content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Upload Box -->
    <div class="lg:col-span-5 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm h-fit">
        <h3 class="text-lg font-extrabold text-slate-900 mb-4">Upload New Document</h3>

        <form action="{{ route('customer.documents.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Document Type</label>
                <select name="document_type" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                    <option value="PAN Card">PAN Card</option>
                    <option value="Aadhaar Card">Aadhaar Card</option>
                    <option value="Salary Slip">Salary Slip (Last 3 Months)</option>
                    <option value="Bank Statement">Bank Statement (Last 6 Months)</option>
                    <option value="ITR / Form 16">ITR / Form 16</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Associate with Application (Optional)</label>
                <select name="application_id" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                    <option value="">General Vault Document</option>
                    @foreach($applications as $app)
                        <option value="{{ $app->id }}">#{{ $app->application_no }} ({{ $app->requested_amount }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Choose File (PDF/JPG/PNG)</label>
                <input type="file" name="document_file" required class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl gradient-emerald text-white font-extrabold text-sm shadow-md">
                Upload to Private Storage
            </button>
        </form>
    </div>

    <!-- Uploaded Documents List -->
    <div class="lg:col-span-7 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
        <h3 class="text-lg font-extrabold text-slate-900 mb-6">Uploaded Document Vault</h3>

        <div class="divide-y divide-slate-100">
            @forelse($documents as $doc)
                <div class="py-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center font-bold">
                            <i data-lucide="file-check" class="w-5 h-5 text-emerald-600"></i>
                        </div>
                        <div>
                            <span class="block font-bold text-slate-900 text-sm">{{ $doc->document_type }}</span>
                            <span class="text-xs text-slate-400">{{ $doc->document_name }} &bull; Uploaded {{ $doc->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs uppercase">Securely Stored</span>
                </div>
            @empty
                <div class="py-12 text-center text-slate-400 text-sm">
                    No documents uploaded yet.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
