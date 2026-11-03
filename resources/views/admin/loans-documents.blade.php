@extends('layouts.portal')

@section('portal_title', 'Loan Application Documents - FINDEAL Admin')
@section('page_title', 'Loan Application Document Audit')

@section('portal_content')
<div x-data="{ 
    rejectModal: false, 
    currentDocId: null, 
    openReject(id) { 
        this.currentDocId = id; 
        this.rejectModal = true; 
    } 
}" class="space-y-6">

    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Loan Application Documents</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Audit customer income proofs, identity documents, bank statements, and collateral records.</p>
        </div>
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
            <i data-lucide="shield-check" class="w-4 h-4 text-[#064A78]"></i> Private Access Control
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.loans.documents') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search App ID, borrower, document..." 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Verification Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.loans.documents') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Application</th>
                        <th class="p-4">Borrower</th>
                        <th class="p-4">Document Type</th>
                        <th class="p-4">File Name</th>
                        <th class="p-4">Verification Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($documents as $doc)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-mono font-bold text-[#064A78]">
                            <a href="{{ route('admin.applications') }}" class="hover:underline">
                                {{ $doc->application?->application_no ?? ('APP-' . $doc->application_id) }}
                            </a>
                        </td>
                        <td class="p-4 font-bold text-[#172B45]">
                            {{ $doc->application->customer->user->name ?? 'Borrower' }}
                        </td>
                        <td class="p-4 font-bold text-[#F4511E]">
                            {{ $doc->document_type }}
                        </td>
                        <td class="p-4 text-slate-600">
                            <a href="{{ route('documents.application.download', $doc->id) }}" class="inline-flex items-center gap-1.5 text-[#064A78] hover:text-[#06345B] font-semibold underline decoration-slate-300">
                                <i data-lucide="file" class="w-3.5 h-3.5"></i>
                                <span class="truncate max-w-[160px]">{{ $doc->document_name ?? basename($doc->file_path) }}</span>
                            </a>
                        </td>
                        <td class="p-4">
                            @if(in_array($doc->verification_status, ['Approved', 'Verified']))
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Verified
                                </span>
                            @elseif($doc->verification_status === 'Rejected')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-rose-50 text-rose-700 border border-rose-200" title="{{ $doc->rejection_reason }}">
                                    Rejected
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-50 text-amber-700 border border-amber-200">
                                    Pending Review
                                </span>
                            @endif
                        </td>
                        <td class="p-4 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                @if(!in_array($doc->verification_status, ['Approved', 'Verified']))
                                    <form action="{{ route('admin.loans.documents.verify', $doc->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="approve" value="1">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-[11px] shadow-xs transition">
                                            Verify
                                        </button>
                                    </form>

                                    <button type="button" @click="openReject({{ $doc->id }})" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-[11px] transition">
                                        Reject
                                    </button>
                                @else
                                    <span class="text-xs font-bold text-emerald-600 inline-flex items-center gap-1">
                                        <i data-lucide="check-circle-2" class="w-4 h-4"></i> Verified
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400 font-semibold">No application documents currently in audit queue.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($documents->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $documents->links() }}</div>
        @endif
    </div>

    <!-- REJECT DOCUMENT MODAL -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="rejectModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="alert-octagon" class="w-5 h-5 text-rose-600"></i> Reject Application Document
                </h3>
                <button @click="rejectModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form :action="'{{ url('admin/loans/documents') }}/' + currentDocId + '/reject'" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Reason for Rejection *</label>
                    <textarea name="remarks" required rows="3" placeholder="e.g. Document is blurred or statement does not cover required 6-month period" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-rose-600"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold shadow-xs">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
