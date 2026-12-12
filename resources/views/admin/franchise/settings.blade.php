@extends('layouts.portal')

@section('title', 'Partner Franchise Settings')
@section('page_title', 'Partner Franchise Settings')
@section('breadcrumb', 'Settings / Franchise Settings')

@section('content')
<div class="max-w-4xl space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    @if(empty($razorpayKeyId) || empty($maskedKeySecret))
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold">
            <strong>Razorpay Credentials Missing:</strong> Configure Razorpay Key ID, Key Secret, and Webhook Secret below to enable Franchise Fee checkout in Test or Live mode.
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.franchise.save') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Franchise Fee Base (₹)</label>
                <input type="number" step="0.01" name="franchise_fee_base" value="{{ old('franchise_fee_base', $fee['base_amount']) }}" required class="w-full rounded-xl border-slate-200 text-sm font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Applicable GST (%)</label>
                <input type="number" step="0.01" name="franchise_gst_rate" value="{{ old('franchise_gst_rate', $fee['gst_rate']) }}" required class="w-full rounded-xl border-slate-200 text-sm font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Partner Code Prefix</label>
                <input type="text" name="partner_code_prefix" value="{{ old('partner_code_prefix', $partnerCodePrefix) }}" required class="w-full rounded-xl border-slate-200 text-sm font-bold uppercase">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-slate-100">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Razorpay Key ID</label>
                <input type="text" name="razorpay_key_id" value="{{ old('razorpay_key_id', $razorpayKeyId) }}" placeholder="rzp_live_..." class="w-full rounded-xl border-slate-200 text-xs font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Razorpay Key Secret (Encrypted)</label>
                <input type="password" name="razorpay_key_secret" value="" placeholder="{{ $maskedKeySecret ?: 'Enter new secret' }}" class="w-full rounded-xl border-slate-200 text-xs font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Razorpay Webhook Secret (Encrypted)</label>
                <input type="password" name="razorpay_webhook_secret" value="" placeholder="{{ $maskedWebhookSecret ?: 'Enter webhook secret' }}" class="w-full rounded-xl border-slate-200 text-xs font-mono">
            </div>
        </div>

        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-slate-600 space-y-1">
            <div class="font-bold text-[#06345B]">Razorpay Dashboard Webhook Configuration:</div>
            <div>&bull; <strong>Webhook URL:</strong> <code>{{ route('partner.franchise.webhook') }}</code></div>
            <div>&bull; <strong>Active Events:</strong> <code>payment.captured</code>, <code>order.paid</code>, <code>payment.failed</code></div>
            <div>&bull; Copy the Webhook Secret from Razorpay Dashboard &rarr; Webhooks and save it above.</div>
        </div>

        <div class="pt-4 border-t border-slate-100 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="text-xs font-black text-[#06345B] uppercase tracking-wider">Leegality Aadhaar OTP eSign Configuration</h4>
                    <p class="text-[11px] text-slate-500">Used in Step 5 of Partner Franchise Registration for Aadhaar OTP eSign.</p>
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="leegality_enabled" value="1" @checked(old('leegality_enabled', $leegalityEnabled ?? false)) class="rounded border-slate-300 text-[#06345B]">
                    <span>Enable Leegality eSign</span>
                </label>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Leegality API Base URL</label>
                    <input type="url" name="leegality_base_url" value="{{ old('leegality_base_url', $leegalityBaseUrl ?? 'https://app1.leegality.com/api/v3.0') }}" placeholder="https://app1.leegality.com/api/v3.0" class="w-full rounded-xl border-slate-200 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Leegality Workflow ID</label>
                    <input type="text" name="leegality_workflow_id" value="{{ old('leegality_workflow_id', $leegalityWorkflowId ?? '') }}" placeholder="wkf_..." class="w-full rounded-xl border-slate-200 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Leegality Auth Token (Encrypted)</label>
                    <input type="password" name="leegality_auth_token" value="" placeholder="{{ ($maskedLeegalityAuthToken ?? '') ?: 'Enter Leegality X-Auth-Token' }}" class="w-full rounded-xl border-slate-200 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Leegality Webhook Secret (Encrypted)</label>
                    <input type="password" name="leegality_webhook_secret" value="" placeholder="{{ ($maskedLeegalityWebhookSecret ?? '') ?: 'Enter Leegality webhook secret' }}" class="w-full rounded-xl border-slate-200 text-xs font-mono">
                </div>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-slate-600 space-y-1">
                <div class="font-bold text-[#06345B]">Leegality Webhook Configuration:</div>
                <div>&bull; <strong>Webhook URL:</strong> <code>{{ route('partner.franchise.leegality.webhook') }}</code></div>
                <div>&bull; Leave Auth Token / Webhook Secret blank to keep the currently saved encrypted value.</div>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100">
            <label class="block text-xs font-bold text-slate-700 mb-1">Applicant Categories (one per line)</label>
            <textarea name="franchise_applicant_categories" rows="5" required class="w-full rounded-xl border-slate-200 text-xs font-medium">{{ old('franchise_applicant_categories', $categories) }}</textarea>
        </div>

        <div class="pt-4 border-t border-slate-100 space-y-3">
            <div class="flex items-center justify-between">
                <label class="block text-xs font-bold text-slate-700">Franchise Agreement Template</label>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500">Version:</span>
                    <input type="text" name="franchise_agreement_version" value="{{ old('franchise_agreement_version', $agreementVersion) }}" required class="w-24 rounded-lg border-slate-200 text-xs font-bold">
                </div>
            </div>
            <p class="text-[11px] text-slate-500">Supported placeholders: <code>@{{application_no}}</code>, <code>@{{agreement_version}}</code>, <code>@{{agreement_date}}</code>, <code>@{{applicant_name}}</code>, <code>@{{business_name}}</code>, <code>@{{applicant_category}}</code>, <code>@{{mobile}}</code>, <code>@{{residential_address}}</code>, <code>@{{business_address}}</code>, <code>@{{base_fee}}</code></p>
            <textarea name="franchise_agreement_content" rows="10" required class="w-full rounded-xl border-slate-200 text-xs font-mono">{{ old('franchise_agreement_content', $agreementContent) }}</textarea>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#052949] text-white font-extrabold text-xs uppercase tracking-wider shadow cursor-pointer">
                Save Franchise Settings
            </button>
        </div>
    </form>

</div>
@endsection
