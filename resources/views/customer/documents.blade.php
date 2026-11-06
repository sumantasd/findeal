@extends('layouts.portal')

@section('portal_title', 'Document Vault — FINDEAL Customer Portal')
@section('page_title', 'Document Vault')

@section('portal_content')
<div class="space-y-8" x-data="{ uploadModalOpen: false, replaceModalOpen: false, replaceDocId: null, replaceDocName: '' }">

    <!-- Top Header Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#172B45] tracking-tight">Secure Document Vault</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">256-bit encrypted repository for your identity, address, and financial verification proofs.</p>
        </div>
        <button @click="uploadModalOpen = true" 
                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-black text-xs uppercase tracking-wider shadow-sm transition">
            <i data-lucide="upload-cloud" class="w-4 h-4"></i> Upload New Document
        </button>
    </div>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-3">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Document Filters -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-2xs">
        <form action="{{ route('customer.documents') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            
            <div class="sm:col-span-5">
                <select name="type" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                    <option value="">-- All Document Categories --</option>
                    @foreach($documentTypes as $t)
                        <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-4">
                <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                    <option value="">-- All Verification Statuses --</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Verification</option>
                    <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified by Auditor</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected (Re-upload required)</option>
                </select>
            </div>

            <div class="sm:col-span-3 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition flex items-center justify-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply
                </button>
                @if(request()->hasAny(['type', 'status']))
                    <a href="{{ route('customer.documents') }}" class="p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition" title="Clear Filters">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- Documents Vault Grid -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-2xs space-y-6">
        
        @if($documents->isEmpty())
            <div class="py-16 text-center space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <i data-lucide="folder-open" class="w-7 h-7"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-700">No documents in your vault</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">Upload required KYC proofs to expedite verification on your loan applications.</p>
                <button @click="uploadModalOpen = true" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#06345B] text-white text-xs font-bold uppercase tracking-wider shadow-xs hover:bg-[#064A78] transition">
                    <i data-lucide="upload-cloud" class="w-4 h-4"></i> Upload First File
                </button>
            </div>
        @else

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($documents as $doc)
                    <div class="p-5 rounded-2xl bg-[#F8FAFC] border border-slate-200 hover:border-[#064A78] transition-all flex flex-col justify-between space-y-4">
                        <div>
                            <!-- Header & Status -->
                            <div class="flex items-start justify-between gap-2 mb-3">
                                <div class="w-10 h-10 rounded-xl bg-[#06345B] text-white flex items-center justify-center shrink-0">
                                    <i data-lucide="file-check" class="w-5 h-5 text-[#F4511E]"></i>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border
                                    {{ $doc->status === 'verified' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($doc->status === 'rejected' ? 'bg-rose-50 text-rose-800 border-rose-200' : 'bg-amber-50 text-amber-800 border-amber-200') }}">
                                    {{ ucfirst($doc->status) }}
                                </span>
                            </div>

                            <h3 class="font-black text-[#172B45] text-sm truncate" title="{{ $doc->document_type }}">{{ $doc->document_type }}</h3>
                            <p class="text-[11px] text-slate-400 truncate mt-0.5" title="{{ $doc->document_name }}">{{ $doc->document_name }}</p>

                            <div class="mt-4 pt-3 border-t border-slate-200/80 text-[11px] text-slate-500 space-y-1">
                                <div class="flex justify-between">
                                    <span>Uploaded Date:</span>
                                    <span class="font-bold text-slate-700">{{ $doc->created_at->format('d M, Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Storage:</span>
                                    <span class="font-bold text-emerald-600 flex items-center gap-1">
                                        <i data-lucide="lock" class="w-3 h-3"></i> Private Disk
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="pt-3 border-t border-slate-200/80 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <!-- Secure Preview -->
                                <a href="{{ route('documents.customer.preview', $doc->id) }}" target="_blank"
                                   class="p-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 transition" title="Preview Document">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>

                                <!-- Secure Download -->
                                <a href="{{ route('documents.customer.download', $doc->id) }}"
                                   class="p-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 transition" title="Download File">
                                    <i data-lucide="download" class="w-4 h-4"></i>
                                </a>

                                <!-- Replace Document Button -->
                                <button type="button" @click="replaceDocId = {{ $doc->id }}; replaceDocName = '{{ addslashes($doc->document_type) }}'; replaceModalOpen = true"
                                        class="p-2 rounded-lg bg-white border border-slate-200 hover:bg-amber-50 hover:text-amber-700 text-slate-700 transition" title="Replace / Resubmit File">
                                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                                </button>
                            </div>

                            <!-- Delete Form (with confirmation) -->
                            <form action="{{ route('customer.documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this document from your vault?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg bg-white border border-slate-200 hover:bg-rose-50 hover:text-rose-700 text-slate-400 transition" title="Delete Document">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6 pt-4 border-t border-slate-100">
                {{ $documents->links() }}
            </div>

        @endif

    </div>

    <!-- ======================================================== -->
    <!-- UPLOAD NEW DOCUMENT MODAL                                -->
    <!-- ======================================================== -->
    <div x-show="uploadModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-slate-200" @click.away="uploadModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h3 class="text-base font-black text-[#172B45]">Upload Document to Vault</h3>
                <button @click="uploadModalOpen = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('customer.documents.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Document Category <span class="text-rose-500">*</span></label>
                    <select name="document_type" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                        <option value="PAN Card">PAN Card</option>
                        <option value="Aadhaar Card (Front & Back)">Aadhaar Card (Front & Back)</option>
                        <option value="Passport / Voter ID">Passport / Voter ID</option>
                        <option value="Electricity / Utility Bill">Electricity / Utility Bill</option>
                        <option value="Salary Slip (Recent 3 Months)">Salary Slip (Recent 3 Months)</option>
                        <option value="Bank Account Statement">Bank Account Statement</option>
                        <option value="Form 16 / ITR Acknowledgement">Form 16 / ITR Acknowledgement</option>
                        <option value="Property Documents / Sale Deed">Property Documents / Sale Deed</option>
                        <option value="Business Registration Proof">Business Registration Proof</option>
                        <option value="Other Supporting Document">Other Supporting Document</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Link to Application (Optional)</label>
                    <select name="application_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                        <option value="">-- General Customer KYC (No specific application) --</option>
                        @foreach($applications as $app)
                            <option value="{{ $app->id }}">#{{ $app->application_no }} ({{ $app->category?->name }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Choose File (PDF, PNG, JPG up to 10MB) <span class="text-rose-500">*</span></label>
                    <input type="file" name="document_file" required accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#06345B] file:text-white hover:file:bg-[#064A78]">
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="uploadModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs uppercase">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs uppercase tracking-wider transition">
                        Upload to Vault
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- REPLACE / RESUBMIT MODAL                                 -->
    <!-- ======================================================== -->
    <div x-show="replaceModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-slate-200" @click.away="replaceModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h3 class="text-base font-black text-[#172B45]">Resubmit / Replace File</h3>
                <button @click="replaceModalOpen = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <p class="text-xs text-slate-600">
                You are updating <strong class="text-[#172B45]" x-text="replaceDocName"></strong>. Uploading a new file will reset the verification status to Pending.
            </p>

            <form :action="'{{ url('customer/documents') }}/' + replaceDocId + '/replace'" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Select Replacement File <span class="text-rose-500">*</span></label>
                    <input type="file" name="replace_file" required accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#06345B] file:text-white hover:file:bg-[#064A78]">
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="replaceModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs uppercase">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs uppercase tracking-wider transition">
                        Confirm & Replace
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
