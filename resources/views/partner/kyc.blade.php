@extends('layouts.portal')

@section('portal_title', 'Partner KYC Verification - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Partner KYC Verification</h1>
            <p class="text-slate-500 text-sm">Upload identity & registration documents required for FINDEAL Partner verification & commission payout compliance.</p>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif

    <!-- Status Badge Card -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px]">Verification Compliance Status</span>
            <div class="flex items-center gap-3 mt-1">
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider
                    @if(($kyc?->verification_status ?? '') === 'verified') bg-emerald-100 text-emerald-800 border border-emerald-300
                    @elseif(($kyc?->verification_status ?? '') === 'rejected') bg-rose-100 text-rose-800 border border-rose-300
                    @else bg-amber-100 text-amber-800 border border-amber-300 @endif">
                    {{ strtoupper($kyc?->verification_status ?? 'Pending Submission') }}
                </span>
                @if($kyc?->verified_at)
                    <span class="text-xs text-slate-500">Verified on {{ \Carbon\Carbon::parse($kyc->verified_at)->format('d M Y') }}</span>
                @endif
            </div>
        </div>
        @if($kyc?->remarks)
            <div class="p-3 bg-amber-50 rounded-2xl border border-amber-200 text-xs text-amber-900 max-w-sm">
                <strong>Admin Remarks:</strong> {{ $kyc->remarks }}
            </div>
        @endif
    </div>

    <!-- KYC Documents Form -->
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-xs space-y-6">
        <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
            <i data-lucide="shield-check" class="w-5 h-5 text-purple-600"></i> Required KYC Documents
        </h3>

        <form action="{{ route('partner.kyc.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- 1. PAN Card -->
                <div class="p-4 rounded-2xl border border-slate-200 space-y-2">
                    <span class="font-extrabold text-slate-900 block text-sm">1. PAN Card Document *</span>
                    <p class="text-slate-500 text-[11px]">Clear image or PDF of Partner / Firm PAN Card.</p>
                    @if($kyc?->pan_file)
                        <div class="flex items-center gap-2 text-emerald-700 font-bold">
                            <i data-lucide="check" class="w-4 h-4"></i> Uploaded:
                            <a href="{{ route('documents.partner-kyc.download', ['id' => $kyc->id, 'type' => 'pan_file']) }}" target="_blank" class="text-[#064A78] hover:underline font-bold">Download File</a>
                        </div>
                    @endif
                    <input type="file" name="pan_file" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <!-- 2. Aadhaar Front -->
                <div class="p-4 rounded-2xl border border-slate-200 space-y-2">
                    <span class="font-extrabold text-slate-900 block text-sm">2. Aadhaar Front Card *</span>
                    <p class="text-slate-500 text-[11px]">Front side of Aadhaar card.</p>
                    @if($kyc?->aadhaar_front)
                        <div class="flex items-center gap-2 text-emerald-700 font-bold">
                            <i data-lucide="check" class="w-4 h-4"></i> Uploaded:
                            <a href="{{ route('documents.partner-kyc.download', ['id' => $kyc->id, 'type' => 'aadhaar_front']) }}" target="_blank" class="text-[#064A78] hover:underline font-bold">Download File</a>
                        </div>
                    @endif
                    <input type="file" name="aadhaar_front" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <!-- 3. Aadhaar Back -->
                <div class="p-4 rounded-2xl border border-slate-200 space-y-2">
                    <span class="font-extrabold text-slate-900 block text-sm">3. Aadhaar Back Side</span>
                    <p class="text-slate-500 text-[11px]">Back side showing address details.</p>
                    @if($kyc?->aadhaar_back)
                        <div class="flex items-center gap-2 text-emerald-700 font-bold">
                            <i data-lucide="check" class="w-4 h-4"></i> Uploaded:
                            <a href="{{ route('documents.partner-kyc.download', ['id' => $kyc->id, 'type' => 'aadhaar_back']) }}" target="_blank" class="text-[#064A78] hover:underline font-bold">Download File</a>
                        </div>
                    @endif
                    <input type="file" name="aadhaar_back" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <!-- 4. Cancelled Cheque / Bank Proof -->
                <div class="p-4 rounded-2xl border border-slate-200 space-y-2">
                    <span class="font-extrabold text-slate-900 block text-sm">4. Cancelled Cheque / Bank Proof *</span>
                    <p class="text-slate-500 text-[11px]">Bank statement header or cancelled cheque showing account details.</p>
                    @if($kyc?->cancelled_cheque)
                        <div class="flex items-center gap-2 text-emerald-700 font-bold">
                            <i data-lucide="check" class="w-4 h-4"></i> Uploaded:
                            <a href="{{ route('documents.partner-kyc.download', ['id' => $kyc->id, 'type' => 'cancelled_cheque']) }}" target="_blank" class="text-[#064A78] hover:underline font-bold">Download File</a>
                        </div>
                    @endif
                    <input type="file" name="cancelled_cheque" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <!-- 5. Address Proof -->
                <div class="p-4 rounded-2xl border border-slate-200 space-y-2">
                    <span class="font-extrabold text-slate-900 block text-sm">5. Business / Resident Address Proof</span>
                    <p class="text-slate-500 text-[11px]">Electricity bill, rent agreement, or bank passbook.</p>
                    @if($kyc?->address_proof)
                        <div class="flex items-center gap-2 text-emerald-700 font-bold">
                            <i data-lucide="check" class="w-4 h-4"></i> Uploaded:
                            <a href="{{ route('documents.partner-kyc.download', ['id' => $kyc->id, 'type' => 'address_proof']) }}" target="_blank" class="text-[#064A78] hover:underline font-bold">Download File</a>
                        </div>
                    @endif
                    <input type="file" name="address_proof" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <!-- 6. GST Certificate (Optional) -->
                <div class="p-4 rounded-2xl border border-slate-200 space-y-2">
                    <span class="font-extrabold text-slate-900 block text-sm">6. GST Registration Certificate (Optional)</span>
                    <p class="text-slate-500 text-[11px]">Upload if registered for GST for TDS/tax invoice processing.</p>
                    @if($kyc?->gst_certificate)
                        <div class="flex items-center gap-2 text-emerald-700 font-bold">
                            <i data-lucide="check" class="w-4 h-4"></i> Uploaded:
                            <a href="{{ route('documents.partner-kyc.download', ['id' => $kyc->id, 'type' => 'gst_certificate']) }}" target="_blank" class="text-[#064A78] hover:underline font-bold">Download File</a>
                        </div>
                    @endif
                    <input type="file" name="gst_certificate" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="px-8 py-3 rounded-2xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-xs uppercase tracking-wider shadow-md transition">
                    Upload & Submit KYC Documents
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
