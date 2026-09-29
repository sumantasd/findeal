@extends('layouts.portal')

@section('portal_title', 'Process Application - Employee Portal')
@section('portal_badge', 'EMPLOYEE PORTAL')
@section('page_title', 'Underwriting: #' . $application->application_no)

@section('sidebar_menu')
<a href="{{ route('employee.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Operations Dashboard
</a>
<a href="{{ route('employee.leads') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="users" class="w-4 h-4"></i> Assigned Leads Queue
</a>
<a href="{{ route('employee.applications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="file-text" class="w-4 h-4"></i> Loan Applications Queue
</a>
@endsection

@section('portal_content')
<div class="space-y-8">
    <!-- Header Card -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 font-bold text-xs uppercase">{{ $application->category->name }}</span>
            <h2 class="text-2xl font-black text-slate-900 mt-2">#{{ $application->application_no }} &bull; {{ $application->customer->user->name ?? 'Customer' }}</h2>
            <p class="text-xs text-slate-500 mt-1">Mobile: {{ $application->customer->user->phone ?? 'N/A' }} &bull; PAN: {{ $application->customer->pan_number ?? 'N/A' }} &bull; Income: ₹{{ number_format($application->customer->monthly_income ?? 0) }}/mo</p>
        </div>
        <span class="px-4 py-2 rounded-full font-black text-xs uppercase bg-emerald-100 text-emerald-800">
            Current Stage: {{ $application->status }}
        </span>
    </div>

    <!-- Application Lifecycle Stage Form -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
        <h3 class="text-lg font-extrabold text-slate-900 mb-4">Advance Application Stage</h3>

        <form action="{{ route('employee.applications.status', $application->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Select New Status</label>
                <select name="status" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                    <option value="Submitted" {{ $application->status === 'Submitted' ? 'selected' : '' }}>Submitted</option>
                    <option value="Verification" {{ $application->status === 'Verification' ? 'selected' : '' }}>Verification</option>
                    <option value="Underwriting" {{ $application->status === 'Underwriting' ? 'selected' : '' }}>Underwriting</option>
                    <option value="Sanctioned" {{ $application->status === 'Sanctioned' ? 'selected' : '' }}>Sanctioned</option>
                    <option value="Disbursed" {{ $application->status === 'Disbursed' ? 'selected' : '' }}>Disbursed</option>
                    <option value="Rejected" {{ $application->status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Remarks / Note</label>
                <input type="text" name="remarks" placeholder="Enter stage update details..." class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
            </div>
            <button type="submit" class="py-3.5 rounded-xl gradient-emerald text-white font-extrabold text-sm shadow-md">
                Update Application Stage
            </button>
        </form>
    </div>

    <!-- Document Verification Section -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
        <h3 class="text-lg font-extrabold text-slate-900 mb-6">Uploaded Document Verification Workspace</h3>
        
        <div class="divide-y divide-slate-100">
            @forelse($application->documents as $doc)
                <div class="py-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <span class="font-bold text-slate-900 text-sm">{{ $doc->document_type }}</span>
                        <span class="block text-xs text-slate-400">{{ $doc->document_name }}</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase
                            {{ $doc->verification_status === 'Approved' ? 'bg-emerald-100 text-emerald-800' : ($doc->verification_status === 'Rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                            {{ $doc->verification_status }}
                        </span>

                        <form action="{{ route('employee.documents.verify', $doc->id) }}" method="POST" class="inline-flex gap-2">
                            @csrf
                            <input type="hidden" name="status" value="Approved">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-bold text-xs">Approve</button>
                        </form>
                        <form action="{{ route('employee.documents.verify', $doc->id) }}" method="POST" class="inline-flex gap-2">
                            @csrf
                            <input type="hidden" name="status" value="Rejected">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white font-bold text-xs">Reject</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400 text-sm">No documents attached to this application.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
