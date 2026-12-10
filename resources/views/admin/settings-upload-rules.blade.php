@extends('layouts.portal')

@section('portal_title', 'Document Rules - FINDEAL Central Admin')
@section('page_title', 'Document Upload Policies, File Constraints & Security Protocols')

@section('portal_content')
<div class="space-y-6 max-w-5xl">
    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#06345B]/10 text-[#06345B]">
                    Storage & Compliance
                </span>
                <span class="flex items-center gap-1 text-xs text-emerald-600 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Zero-Trust MIME Validation
                </span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45] mt-1">Document Rules & Storage Policies</h1>
            <p class="text-sm text-[#64748B] mt-0.5">Define permissible file formats, maximum payload size limits, document retention tenures, and anti-traversal security rules.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-xs font-bold text-[#172B45] border border-[#E8EDF3]">
                Disk: <span class="text-[#06345B] font-mono">storage/app/private</span>
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold space-y-1">
            @foreach($errors->all() as $err)
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i>
                    <span>{{ $err }}</span>
                </div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.settings.upload-rules.save') }}" method="POST" class="space-y-6">
        @csrf

        <!-- SECTION 1: PAYLOAD & SIZE RESTRICTIONS -->
        <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-[#E8EDF3]">
                <div class="w-8 h-8 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                    <i data-lucide="hard-drive" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-[#172B45]">File Size Limits & Storage Quotas</h3>
                    <p class="text-xs text-[#64748B]">Payload limits enforced at application gateway before file system write.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Max Upload File Size (MB)</label>
                    <input type="number" name="max_upload_size_mb" value="{{ $settings['max_upload_size_mb'] ?? 10 }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                    <span class="text-[11px] text-[#64748B] mt-1 block">Max size for single PDF, JPG or PNG.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Max Files per Batch Upload</label>
                    <input type="number" name="max_files_per_upload" value="{{ $settings['max_files_per_upload'] ?? 10 }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                    <span class="text-[11px] text-[#64748B] mt-1 block">Maximum documents permitted in single request.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Document Retention Policy (Years)</label>
                    <input type="number" name="document_retention_years" value="{{ $settings['document_retention_years'] ?? 7 }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                    <span class="text-[11px] text-[#64748B] mt-1 block">Statutory KYC retention requirement (RBI standard: 7 years).</span>
                </div>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-[#172B45]">
                    <input type="checkbox" name="watermark_enabled" value="1" {{ ($settings['watermark_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-[#F4511E] rounded">
                    <span>Apply Confidential Watermark on Inline Document Previews</span>
                </label>
            </div>
        </div>

        <!-- SECTION 2: PERMITTED EXTENSIONS & SECURITY GUARDS -->
        <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-4">
            <div class="flex items-center gap-3 pb-3 border-b border-[#E8EDF3]">
                <div class="w-8 h-8 rounded-xl bg-[#F4511E]/10 text-[#F4511E] flex items-center justify-center">
                    <i data-lucide="shield-alert" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-[#172B45]">Allowed File Extensions & Anti-Malware Rules</h3>
                    <p class="text-xs text-[#64748B]">Strict whitelist of permitted file extensions with server-side validation.</p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] mb-1">Permitted File Extensions (Comma-separated)</label>
                <input type="text" name="allowed_file_extensions" value="{{ $settings['allowed_file_extensions'] ?? 'pdf,jpg,jpeg,png,webp' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none font-mono">
                <span class="text-[11px] text-[#64748B] mt-1 block">Only verified MIME signatures matching these extensions are accepted.</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-2">
                <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200 text-xs">
                    <div class="flex items-center gap-2 font-bold text-emerald-800 mb-1">
                        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i> Traversal Blocked
                    </div>
                    <p class="text-emerald-700 text-[11px]">Strict relative path checking prohibits <code class="font-mono">../</code> references.</p>
                </div>

                <div class="p-3 bg-rose-50 rounded-xl border border-rose-200 text-xs">
                    <div class="flex items-center gap-2 font-bold text-rose-800 mb-1">
                        <i data-lucide="ban" class="w-4 h-4 text-rose-600"></i> Executables Blocked
                    </div>
                    <p class="text-rose-700 text-[11px]"><code class="font-mono">.exe, .bat, .php, .sh, .py, .html, .svg</code> are strictly rejected.</p>
                </div>

                <div class="p-3 bg-blue-50 rounded-xl border border-blue-200 text-xs">
                    <div class="flex items-center gap-2 font-bold text-blue-800 mb-1">
                        <i data-lucide="lock" class="w-4 h-4 text-blue-600"></i> Private Storage
                    </div>
                    <p class="text-blue-700 text-[11px]">Documents are stored out of public webroot and gated by role authorization.</p>
                </div>
            </div>
        </div>

        <!-- SECTION 3: STANDARD DOCUMENT CHECKLIST POLICIES -->
        <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-4">
            <div class="border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-extrabold text-[#172B45]">Operational Mandatory Document Checklists</h3>
                <p class="text-xs text-[#64748B]">Configured statutory verification requirements by product and partner type.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-4 bg-slate-50 rounded-xl border border-[#E8EDF3] space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-xs text-[#06345B]">Salaried Personal Loan Checklist</span>
                        <span class="px-2 py-0.5 rounded text-[10px] bg-white font-mono font-bold border border-[#E8EDF3]">4 Docs</span>
                    </div>
                    <ul class="text-[11px] text-[#64748B] space-y-1 list-disc list-inside">
                        <li>PAN Card (Mandatory)</li>
                        <li>Aadhar Card (Front & Back)</li>
                        <li>Salary Slips (Last 3 Months)</li>
                        <li>Bank Statement (Last 6 Months)</li>
                    </ul>
                </div>

                <div class="p-4 bg-slate-50 rounded-xl border border-[#E8EDF3] space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-xs text-[#06345B]">Business Loan Checklist</span>
                        <span class="px-2 py-0.5 rounded text-[10px] bg-white font-mono font-bold border border-[#E8EDF3]">6 Docs</span>
                    </div>
                    <ul class="text-[11px] text-[#64748B] space-y-1 list-disc list-inside">
                        <li>Business Entity PAN & Registration</li>
                        <li>GST Returns (Last 12 Months)</li>
                        <li>ITR with Computation (2 Years)</li>
                        <li>Audited Balance Sheet & P&L</li>
                        <li>Bank Statements (Last 12 Months)</li>
                    </ul>
                </div>

                <div class="p-4 bg-slate-50 rounded-xl border border-[#E8EDF3] space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-xs text-[#06345B]">Partner Onboarding</span>
                        <span class="px-2 py-0.5 rounded text-[10px] bg-white font-mono font-bold border border-[#E8EDF3]">4 Docs</span>
                    </div>
                    <ul class="text-[11px] text-[#64748B] space-y-1 list-disc list-inside">
                        <li>Partner PAN Card</li>
                        <li>Aadhar / Address Proof</li>
                        <li>Cancelled Bank Cheque</li>
                        <li>GST Certificate (If Applicable)</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-6 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i> Save Document Rules
            </button>
        </div>
    </form>
</div>
@endsection
