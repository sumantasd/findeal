@extends('layouts.portal')

@section('portal_title', 'Partner Agreement Verification — FINDEAL')
@section('page_title', 'Partner Agreement Verification')

@section('portal_content')
<div class="max-w-4xl mx-auto space-y-6"
     x-data="{
        sending: false,
        cooldown: 0,
        statusMsg: '',
        statusError: false,
        async sendAgreementOtp() {
            if (this.sending || this.cooldown > 0) return;
            this.sending = true;
            this.statusMsg = 'Sending OTP via SMS gateway. Please wait...';
            this.statusError = false;
            try {
                const res = await fetch('{{ route('partner.agreement.send-otp') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({})
                });
                const data = await res.json();
                this.statusMsg = data.message || 'Unable to send OTP.';
                this.statusError = !data.success;
                if (data.success && data.cooldown_seconds) {
                    this.cooldown = data.cooldown_seconds;
                    const t = setInterval(() => {
                        this.cooldown--;
                        if (this.cooldown <= 0) clearInterval(t);
                    }, 1000);
                }
            } catch (e) {
                this.statusMsg = 'Network error while requesting OTP.';
                this.statusError = true;
            } finally {
                this.sending = false;
            }
        }
     }">

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2.5">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
            @foreach($errors->all() as $err)
                <p>&bull; {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-[#F4511E]">Partner Onboarding Compliance</span>
                <h1 class="text-xl font-black text-[#06345B] mt-0.5">FINDEAL Corporate Partner Agreement</h1>
            </div>
            <div class="text-right text-xs">
                <span class="block font-mono font-bold text-[#06345B]">{{ $agreementCode }}</span>
                <span class="text-[11px] text-slate-500">Version {{ $agreementVersion }}</span>
            </div>
        </div>

        @if(!empty($agreementContent))
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 text-xs text-slate-700 leading-relaxed whitespace-pre-line max-h-72 overflow-y-auto font-medium">
                {{ $agreementContent }}
            </div>
        @else
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 text-xs text-slate-700 leading-relaxed space-y-2 max-h-60 overflow-y-auto">
                <p class="font-bold text-[#06345B]">Key Terms of Engagement:</p>
                <p>1. Partner agrees to represent FINDEAL Financial Services Private Limited accurately and submit genuine borrower leads with explicit borrower consent.</p>
                <p>2. All KYC, income, and property documents uploaded through the Partner Portal must be authentic and unaltered.</p>
                <p>3. Commission payouts are governed by lender disbursement confirmation and applicable statutory TDS deductions.</p>
                <p class="text-[11px] text-slate-500 italic">Note: Mobile OTP verification records your electronic acceptance of these partner terms and audit metadata. It does not constitute a legally recognized cryptographic digital signature.</p>
            </div>
        @endif

        @if($isAccepted)
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex flex-wrap items-center justify-between gap-3">
                <div class="space-y-1">
                    <div class="font-black flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                        <span>Agreement Accepted ({{ $agreementVersion }})</span>
                    </div>
                    @if($confirmation)
                        <p>Verified Mobile: <strong class="font-mono">+91 {{ $confirmation->verified_phone }}</strong> &bull; Accepted On: <strong>{{ $confirmation->confirmed_at?->format('d M Y, h:i A') }}</strong> &bull; IP: <span class="font-mono">{{ $confirmation->ip_address }}</span></p>
                    @else
                        <p>Agreement accepted and verified during registration.</p>
                    @endif
                </div>
                @if(!empty($franchiseApp))
                    <a href="{{ route('partner.franchise.agreement.download', $franchiseApp->application_no) }}"
                       class="px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#052949] text-white font-extrabold text-xs inline-flex items-center gap-1.5 shadow-xs">
                        <i data-lucide="download" class="w-3.5 h-3.5 text-[#F4511E]"></i> Download Accepted Agreement
                    </a>
                @endif
            </div>
        @else
            <form action="{{ route('partner.agreement.confirm') }}" method="POST" class="space-y-4 pt-2">
                @csrf
                <label class="flex items-start gap-2.5 text-xs text-slate-700 font-semibold cursor-pointer">
                    <input type="checkbox" name="accept_terms" value="1" required class="mt-0.5 rounded border-slate-300 text-[#06345B]">
                    <span>I have read and agree to the FINDEAL Corporate Partner Agreement ({{ $agreementCode }} {{ $agreementVersion }}).</span>
                </label>

                <div class="p-4 rounded-xl bg-[#F4F8FC] border border-slate-200 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#06345B]">
                            Registered Partner Mobile: <span class="font-mono">+91 {{ $user->phone }}</span>
                        </span>
                        <button type="button" @click="sendAgreementOtp()" :disabled="sending || cooldown > 0"
                                class="px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] disabled:opacity-60 text-white text-xs font-extrabold transition cursor-pointer">
                            <span x-show="!sending && cooldown === 0">Send Agreement OTP</span>
                            <span x-show="sending" x-cloak>Sending...</span>
                            <span x-show="!sending && cooldown > 0" x-cloak x-text="'Resend in ' + cooldown + 's'"></span>
                        </button>
                    </div>

                    <template x-if="statusMsg">
                        <p class="text-xs font-semibold" :class="statusError ? 'text-rose-700' : 'text-emerald-700'" x-text="statusMsg"></p>
                    </template>

                    <div class="flex flex-col sm:flex-row gap-3 items-end">
                        <div class="flex-1 w-full">
                            <label class="block text-[11px] font-extrabold text-slate-600 uppercase tracking-wider mb-1">Enter 6-Digit Verification OTP *</label>
                            <input type="text" name="otp_code" required inputmode="numeric" maxlength="8"
                                   placeholder="Enter 6-digit OTP"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-mono font-bold bg-white">
                        </div>
                        <button type="submit"
                                class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-black uppercase tracking-wider shadow-sm transition cursor-pointer">
                            Verify &amp; Confirm Agreement
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
