@extends('layouts.app')

@section('title', 'Partner Franchise Registration - FINDEAL')

@section('content')
@php
    $requestedStep = (int) request()->query('step', $application?->current_step ?? 1);
    $activeStep = max(1, min(6, $requestedStep));
    if (!$application) {
        $activeStep = 1;
    } else {
        $activeStep = min($activeStep, max(1, min(6, (int) ($application->current_step ?? 1))));
    }
    $app = $application;
    $stepCompleted = [
        1 => (bool) ($app && !empty($app->full_name)),
        2 => (bool) ($app && !empty($app->applicant_category)),
        3 => (bool) ($app && $app->registration_otp_verified_at !== null),
        4 => (bool) ($app && $app->hasAllMandatoryKycDocs()),
        5 => (bool) ($app && $app->isAgreementSigned()),
        6 => (bool) ($app && $app->submitted_at !== null),
        7 => (bool) ($app && $app->submitted_at !== null),
    ];
@endphp

<div class="py-10 bg-[#F4F7FB] min-h-[85vh]"
     x-data="{
        step: {{ $activeStep }},
        sendingRegOtp: false,
        regCooldown: 0,
        regOtpMsg: '',
        regOtpError: false,
        sendingOtp: false,
        cooldown: 0,
        otpMsg: '',
        otpError: false,
        initiatingEsign: false,
        verifyingEsign: false,
        esignMsg: '',
        esignError: false,
        termsAccepted: @js((bool) ($app?->isAgreementSigned())),
        submitting: false,
        paying: false,
        payMsg: '',
        payError: false,
        paymentPaid: @js($app?->payment_status === 'Successful'),
        locationTree: @js($locationTree),
        selectedState: @js(old('state', $app?->state ?? '')),
        selectedDistrict: @js(old('district', $app?->district ?? '')),
        selectedBlock: @js(old('block', $app?->block ?? '')),
        selectedGp: @js(old('gram_panchayat', $app?->gram_panchayat ?? '')),

        async sendRegistrationOtp() {
            if (this.sendingRegOtp || this.regCooldown > 0) return;
            this.sendingRegOtp = true;
            this.regOtpMsg = 'Sending OTP via SMS gateway. Please wait...';
            this.regOtpError = false;
            try {
                const res = await fetch('{{ route('partner.franchise.registration-otp.send') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({})
                });
                const data = await res.json();
                this.regOtpMsg = data.message || 'Unable to send OTP.';
                this.regOtpError = !data.success;
                if (data.success || data.cooldown_seconds) {
                    this.regCooldown = Number(data.cooldown_seconds || 60);
                    const timer = setInterval(() => {
                        if (this.regCooldown > 0) this.regCooldown--;
                        else clearInterval(timer);
                    }, 1000);
                }
            } catch (e) {
                this.regOtpMsg = 'Network error while sending Registration OTP.';
                this.regOtpError = true;
            } finally {
                this.sendingRegOtp = false;
            }
        },

        async sendAgreementOtp() {
            if (this.sendingOtp || this.cooldown > 0) return;
            this.sendingOtp = true;
            this.otpMsg = 'Sending OTP via SMS gateway. Please wait...';
            this.otpError = false;
            try {
                const res = await fetch('{{ route('partner.franchise.agreement.send-otp') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({})
                });
                const data = await res.json();
                this.otpMsg = data.message || 'Unable to send OTP.';
                this.otpError = !data.success;
                if (data.success || data.cooldown_seconds) {
                    this.cooldown = Number(data.cooldown_seconds || 60);
                    const timer = setInterval(() => {
                        if (this.cooldown > 0) this.cooldown--;
                        else clearInterval(timer);
                    }, 1000);
                }
            } catch (e) {
                this.otpMsg = 'Network error while sending Agreement OTP.';
                this.otpError = true;
            } finally {
                this.sendingOtp = false;
            }
        },

        async initiateLeegalityEsign() {
            if (this.initiatingEsign) return;
            if (!this.termsAccepted) {
                this.esignMsg = 'Please accept the Franchise Agreement Terms & Conditions before proceeding to Aadhaar OTP eSign.';
                this.esignError = true;
                return;
            }
            this.initiatingEsign = true;
            this.esignMsg = 'Connecting to Leegality Aadhaar OTP eSign...';
            this.esignError = false;
            try {
                const res = await fetch('{{ route('partner.franchise.agreement.leegality.initiate') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ terms_accepted: 1 })
                });
                const data = await res.json();
                if (!data.success) {
                    this.esignMsg = data.message || 'Unable to initiate Leegality Aadhaar OTP eSign.';
                    this.esignError = true;
                    return;
                }
                if (data.already_signed) {
                    window.location.href = '{{ route('register.partner', ['step' => 6]) }}';
                    return;
                }
                if (data.sign_url) {
                    this.esignMsg = 'Redirecting to Leegality Aadhaar OTP eSign...';
                    window.location.href = data.sign_url;
                    return;
                }
                this.esignMsg = data.message || 'eSign session initiated.';
            } catch (e) {
                this.esignMsg = 'Network error while initiating Leegality Aadhaar OTP eSign.';
                this.esignError = true;
            } finally {
                this.initiatingEsign = false;
            }
        },

        async verifyLeegalityEsign() {
            if (this.verifyingEsign) return;
            this.verifyingEsign = true;
            this.esignMsg = 'Verifying Leegality eSign status...';
            this.esignError = false;
            try {
                const res = await fetch('{{ route('partner.franchise.agreement.leegality.verify') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({})
                });
                const data = await res.json();
                if (!data.success) {
                    this.esignMsg = data.message || 'Agreement signing is not yet completed.';
                    this.esignError = true;
                    return;
                }
                this.esignMsg = data.message || 'Agreement signed successfully.';
                window.location.href = '{{ route('register.partner', ['step' => 6]) }}';
            } catch (e) {
                this.esignMsg = 'Network error while verifying eSign status.';
                this.esignError = true;
            } finally {
                this.verifyingEsign = false;
            }
        },

        async payFranchiseFee() {
            if (this.paying) return;
            this.paying = true;
            this.payMsg = '';
            this.payError = false;
            try {
                const res = await fetch('{{ route('partner.franchise.payment.order') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({})
                });
                const data = await res.json();
                if (!data.success) {
                    this.payMsg = data.message || 'Unable to create Razorpay order.';
                    this.payError = true;
                    this.paying = false;
                    return;
                }

                if (typeof Razorpay === 'undefined') {
                    this.payMsg = 'Razorpay Checkout script failed to load. Please refresh and try again.';
                    this.payError = true;
                    this.paying = false;
                    return;
                }

                const self = this;
                const currentOrderId = data.order_id;
                const rzp = new Razorpay({
                    key: data.key_id,
                    amount: data.amount_paise,
                    currency: data.currency,
                    name: 'FINDEAL Financial Services',
                    description: 'Franchise Fee',
                    order_id: currentOrderId,
                    prefill: {
                        name: @js($app?->full_name ?? ''),
                        email: @js($app?->email ?? ''),
                        contact: @js($app?->phone ?? '')
                    },
                    theme: { color: '#06345B' },
                    handler: async function (response) {
                        const vRes = await fetch('{{ route('partner.franchise.payment.verify') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify(response)
                        });
                        const vData = await vRes.json();
                        if (vData.success) {
                            self.paymentPaid = true;
                            window.location.href = '{{ route('register.partner', ['step' => 6]) }}';
                        } else {
                            self.payMsg = vData.message || 'Payment verification failed.';
                            self.payError = true;
                            self.paying = false;
                        }
                    },
                    modal: {
                        ondismiss: async function () {
                            self.paying = false;
                            try {
                                const cRes = await fetch('{{ route('partner.franchise.payment.cancel') }}', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                    body: JSON.stringify({ razorpay_order_id: currentOrderId })
                                });
                                const cData = await cRes.json();
                                self.payMsg = cData.message || 'Payment cancelled. You can safely retry.';
                                self.payError = true;
                            } catch (e) {}
                        }
                    }
                });
                rzp.on('payment.failed', function (resp) {
                    self.payMsg = (resp.error && resp.error.description) ? resp.error.description : 'Payment failed. You can safely retry.';
                    self.payError = true;
                    self.paying = false;
                });
                rzp.open();
            } catch (e) {
                this.payMsg = 'Payment initialization failed. Please retry.';
                this.payError = true;
                this.paying = false;
            }
        }
     }">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 space-y-6">

        <!-- Header & 7-Step Progress -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                <div>
                    <span class="text-[11px] font-black uppercase tracking-widest text-[#F4511E]">Authorized Loan Service Centre</span>
                    <h1 class="text-2xl sm:text-3xl font-black text-[#06345B]">Partner Franchise Application</h1>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1.5 rounded-xl bg-[#06345B] text-white text-xs font-extrabold">
                        Step <span x-text="step"></span> of 7
                    </span>
                    @if($app)
                        <div class="px-4 py-1.5 rounded-xl bg-[#F4F7FB] border border-slate-200 text-xs">
                            <span class="text-slate-500 font-semibold">Application ID:</span>
                            <span class="font-black text-[#06345B] ml-1">{{ $app->application_no }}</span>
                        </div>
                    @endif
                    <a href="{{ route('login') }}" class="text-xs font-extrabold text-[#06345B] hover:text-[#F4511E]">Existing Partner Login &rarr;</a>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mb-4">
                <div class="h-full bg-[#F4511E] transition-all duration-300" :style="'width: ' + Math.round((step / 7) * 100) + '%'"></div>
            </div>

            <div class="flex overflow-x-auto no-scrollbar sm:grid sm:grid-cols-7 gap-1.5 sm:gap-2 text-center pb-1 sm:pb-0">
                @foreach([1 => 'Details', 2 => 'Category', 3 => 'Mobile OTP', 4 => 'KYC Docs', 5 => 'Agreement', 6 => 'Submit', 7 => 'Finish'] as $num => $lbl)
                    @php
                        $isDone = $stepCompleted[$num] ?? false;
                        $unlocked = $num <= max(1, min(6, (int) ($app?->current_step ?? 1)));
                    @endphp
                    <button type="button"
                            @if($unlocked) @click="step = {{ $num }}" @else disabled @endif
                            :class="step === {{ $num }} ? 'bg-[#06345B] text-white shadow-sm ring-2 ring-[#F4511E]/40' : ({{ $isDone ? 'true' : 'false' }} ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ({{ $unlocked ? 'true' : 'false' }} ? 'bg-slate-50 text-slate-700 border border-slate-200' : 'bg-slate-100 text-slate-400 cursor-not-allowed opacity-70'))"
                            class="shrink-0 min-w-[92px] sm:min-w-0 py-2.5 px-2 sm:px-1 rounded-xl text-[11px] sm:text-xs font-extrabold transition leading-tight whitespace-nowrap sm:whitespace-normal flex items-center justify-center gap-1">
                        @if($isDone)
                            <span class="inline-flex items-center justify-center w-4 h-4 rounded-full bg-emerald-600 text-white text-[10px] shrink-0">&#10003;</span>
                        @else
                            <span class="opacity-75">{{ $num }}.</span>
                        @endif
                        <span>{{ $lbl }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold space-y-1">
                @foreach($errors->all() as $err)
                    <div>&bull; {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <!-- STEP 1: Applicant Information -->
        <div x-show="step === 1" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
            <form action="{{ route('partner.franchise.details.save') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <h2 class="text-lg font-black text-[#06345B]">Step 1: Applicant &amp; Business Information</h2>
                    <p class="text-xs text-slate-500 mt-1">All mandatory details are saved as a draft so you can resume anytime.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Applicant Full Name *</label>
                        <input type="text" name="full_name" value="{{ old('full_name', $app?->full_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Father's Name *</label>
                        <input type="text" name="father_name" value="{{ old('father_name', $app?->father_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Date of Birth (DD/MM/YYYY) *</label>
                        @php
                            $dobVal = old('dob');
                            if ($dobVal && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dobVal)) {
                                $dobVal = \Carbon\Carbon::parse($dobVal)->format('d/m/Y');
                            } elseif (!$dobVal && $app?->dob) {
                                $dobVal = $app->dob->format('d/m/Y');
                            }
                        @endphp
                        <input type="text" name="dob" value="{{ $dobVal }}" required maxlength="10"
                               placeholder="DD/MM/YYYY (e.g. 27/01/1998)" inputmode="numeric"
                               oninput="let v=this.value.replace(/\D/g,'').slice(0,8); if(v.length>4){this.value=v.slice(0,2)+'/'+v.slice(2,4)+'/'+v.slice(4);}else if(v.length>2){this.value=v.slice(0,2)+'/'+v.slice(2);}else{this.value=v;}"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Gender *</label>
                        <select name="gender" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                            @foreach(['Male', 'Female', 'Other'] as $g)
                                <option value="{{ $g }}" @selected(old('gender', $app?->gender) === $g)>{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Mobile Number *</label>
                        <div class="flex items-stretch">
                            <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-slate-200 bg-slate-100 text-xs font-black text-[#06345B] select-none">+91</span>
                            <input type="tel" name="phone" value="{{ old('phone', $app?->phone) }}" required maxlength="10" inputmode="numeric" placeholder="10-digit mobile" class="w-full px-4 py-2.5 rounded-r-xl rounded-l-none border border-slate-200 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alternate Mobile Number</label>
                        <div class="flex items-stretch">
                            <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-slate-200 bg-slate-100 text-xs font-black text-[#06345B] select-none">+91</span>
                            <input type="tel" name="alternate_phone" value="{{ old('alternate_phone', $app?->alternate_phone) }}" maxlength="10" inputmode="numeric" placeholder="Optional" class="w-full px-4 py-2.5 rounded-r-xl rounded-l-none border border-slate-200 text-sm">
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email', $app?->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <h3 class="text-sm font-black text-[#06345B] mb-3">Residential Address</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-3">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Complete Residential Address *</label>
                            <input type="text" name="residential_address" value="{{ old('residential_address', $app?->residential_address) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">State *</label>
                            <input type="text" name="state" x-model="selectedState" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">District *</label>
                            <input type="text" name="district" x-model="selectedDistrict" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Block</label>
                            <input type="text" name="block" x-model="selectedBlock" placeholder="Optional" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Gram Panchayat / Municipality *</label>
                            <input type="text" name="gram_panchayat" x-model="selectedGp" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Village / Town *</label>
                            <input type="text" name="village_town" value="{{ old('village_town', $app?->village_town) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">PIN Code *</label>
                            <input type="text" name="pincode" value="{{ old('pincode', $app?->pincode) }}" required maxlength="6" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <h3 class="text-sm font-black text-[#06345B] mb-3">Business &amp; KYC Numbers</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Business / Centre Name *</label>
                            <input type="text" name="business_name" value="{{ old('business_name', $app?->business_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Business Address *</label>
                            <input type="text" name="business_address" value="{{ old('business_address', $app?->business_address) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">PAN Number</label>
                            <input type="text" name="pan_number" value="{{ old('pan_number', $app?->pan_number) }}" maxlength="10" placeholder="ABCDE1234F" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm uppercase">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Aadhaar Number</label>
                            <input type="text" name="aadhaar_number" value="{{ old('aadhaar_number', $app?->aadhaar_number) }}" maxlength="12" placeholder="12-digit Aadhaar (masked in listings)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-100">
                    <button type="submit" class="px-7 py-3 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-black text-xs uppercase tracking-wider shadow-md cursor-pointer">
                        Save &amp; Continue to Category &rarr;
                    </button>
                </div>
            </form>
        </div>

        <!-- STEP 2: Applicant Category -->
        <div x-show="step === 2" x-cloak class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
            <form action="{{ route('partner.franchise.category.save') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <h2 class="text-lg font-black text-[#06345B]">Step 2: Select Applicant Category</h2>
                    <p class="text-xs text-slate-500 mt-1">Select the single category that best describes your current profile.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($categories as $category)
                        <label class="flex items-center gap-3 p-4 rounded-2xl border border-slate-200 cursor-pointer hover:border-[#06345B] has-[:checked]:border-[#F4511E] has-[:checked]:bg-orange-50/40 transition">
                            <input type="radio" name="applicant_category" value="{{ $category }}"
                                   @checked(old('applicant_category', $app?->applicant_category) === $category)
                                   required class="text-[#F4511E] focus:ring-[#F4511E]">
                            <span class="text-xs sm:text-sm font-bold text-[#172B45]">{{ $category }}</span>
                        </label>
                    @endforeach
                </div>

                <div class="flex justify-between pt-4 border-t border-slate-100">
                    <button type="button" @click="step = 1" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700">&larr; Back</button>
                    <button type="submit" class="px-7 py-3 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-black text-xs uppercase tracking-wider shadow-md cursor-pointer">
                        Save Category &amp; Continue to OTP &rarr;
                    </button>
                </div>
            </form>
        </div>

        <!-- STEP 3: Registration Mobile OTP -->
        <div x-show="step === 3" x-cloak class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
            <div>
                <h2 class="text-lg font-black text-[#06345B]">Step 3: Registration Mobile Verification</h2>
                <p class="text-xs text-slate-500 mt-1">Verify your registered mobile number <strong>+91 {{ $app?->phone }}</strong> via OTP before proceeding to KYC uploads.</p>
            </div>

            <div class="p-5 rounded-2xl bg-[#F4F7FB] border border-slate-200 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-extrabold text-[#06345B]">Send Registration OTP</div>
                        <div class="text-[11px] text-slate-500">Status: <strong>{{ $app?->registration_otp_verified_at ? 'Verified' : 'Pending Verification' }}</strong></div>
                    </div>
                    <button type="button" @click="sendRegistrationOtp()" :disabled="sendingRegOtp || regCooldown > 0"
                            class="px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#052949] text-white font-extrabold text-xs disabled:opacity-50 cursor-pointer">
                        <span x-show="!sendingRegOtp && regCooldown === 0">Send Registration OTP</span>
                        <span x-show="sendingRegOtp" x-cloak>Sending...</span>
                        <span x-show="!sendingRegOtp && regCooldown > 0" x-cloak>Resend in <span x-text="regCooldown"></span>s</span>
                    </button>
                </div>

                <div x-show="regOtpMsg" x-cloak :class="regOtpError ? 'text-rose-700 bg-rose-50 border-rose-200' : 'text-emerald-700 bg-emerald-50 border-emerald-200'"
                     class="p-3 rounded-xl border text-xs font-bold" x-text="regOtpMsg"></div>

                <form action="{{ route('partner.franchise.registration-otp.verify') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Enter 6-Digit Registration OTP *</label>
                        <input type="text" name="otp_code" maxlength="6" required placeholder="6-digit OTP"
                               class="w-full sm:w-64 px-4 py-2.5 rounded-xl border border-slate-200 text-sm tracking-widest font-bold bg-white">
                    </div>

                    <div class="flex justify-between pt-4 border-t border-slate-200">
                        <button type="button" @click="step = 2" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white">&larr; Back</button>
                        <button type="submit" class="px-7 py-3 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-black text-xs uppercase tracking-wider shadow-md cursor-pointer">
                            Verify OTP &amp; Proceed to KYC &rarr;
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- STEP 4: KYC Document Submission -->
        <div x-show="step === 4" x-cloak class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
            <div>
                <h2 class="text-lg font-black text-[#06345B]">Step 4: KYC Document Submission</h2>
                <p class="text-xs text-slate-500 mt-1">Accepted formats: JPG, JPEG, PNG, PDF (max 10MB each). Stored securely in private storage.</p>
            </div>

            <form action="{{ route('partner.franchise.kyc.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @php
                    $docsMeta = [
                        'pan_doc' => ['label' => '1. PAN Card', 'col' => 'pan_doc_path', 'required' => true],
                        'aadhaar_doc' => ['label' => '2. Aadhaar Card', 'col' => 'aadhaar_doc_path', 'required' => true],
                        'selfie_doc' => ['label' => '3. Applicant Selfie / Passport Photo', 'col' => 'selfie_doc_path', 'required' => true],
                        'bank_proof_doc' => ['label' => '4. Cancelled Cheque or Bank Account Proof', 'col' => 'bank_proof_doc_path', 'required' => true],
                        'trade_license_doc' => ['label' => '5. Trade License', 'col' => 'trade_license_doc_path', 'required' => false],
                        'gst_certificate_doc' => ['label' => '6. GST Certificate', 'col' => 'gst_certificate_doc_path', 'required' => false],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($docsMeta as $inputName => $meta)
                        @php $hasFile = !empty($app->{$meta['col']}); @endphp
                        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/60 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-extrabold text-[#172B45]">{{ $meta['label'] }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-black {{ $meta['required'] ? 'bg-rose-50 text-rose-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $meta['required'] ? 'Mandatory' : 'Optional' }}
                                </span>
                            </div>

                            @if($hasFile)
                                <div class="flex items-center justify-between gap-2 p-2 rounded-xl bg-emerald-50 border border-emerald-200 text-[11px]">
                                    <span class="font-bold text-emerald-800">Uploaded</span>
                                    <div class="flex items-center gap-2.5">
                                        <a href="{{ route('partner.franchise.kyc.preview', $inputName) }}" target="_blank" class="font-extrabold text-[#06345B] underline">Preview</a>
                                        @if(!$app->submitted_at)
                                            <button type="submit" form="delete-kyc-{{ $inputName }}" class="font-extrabold text-rose-600 hover:text-rose-700 underline cursor-pointer">Delete</button>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <input type="file" name="{{ $inputName }}" accept=".jpg,.jpeg,.png,.pdf"
                                   {{ $meta['required'] && !$hasFile ? 'required' : '' }}
                                   class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#06345B] file:text-white">
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-between pt-4 border-t border-slate-100">
                    <button type="button" @click="step = 3" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700">&larr; Back</button>
                    <button type="submit" class="px-7 py-3 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-black text-xs uppercase tracking-wider shadow-md cursor-pointer">
                        Save KYC &amp; Continue to Agreement &rarr;
                    </button>
                </div>
            </form>

            @if($app && !$app->submitted_at)
                @foreach($docsMeta as $inputName => $meta)
                    @if(!empty($app->{$meta['col']}))
                        <form id="delete-kyc-{{ $inputName }}" action="{{ route('partner.franchise.kyc.delete', $inputName) }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                @endforeach
            @endif
        </div>

        <!-- STEP 5: Franchise Agreement & Leegality Aadhaar OTP eSign -->
        <div x-show="step === 5" x-cloak class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-black text-[#06345B]">Step 5: FINDEAL Franchise Agreement ({{ $agreementVersion }})</h2>
                    <p class="text-xs text-slate-500">Review the complete agreement below and sign electronically using Leegality Aadhaar OTP eSign.</p>
                </div>
                <a href="{{ route('partner.franchise.agreement.download') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-[#06345B] hover:bg-slate-50">
                    Download Copy
                </a>
            </div>

            <div class="p-5 rounded-2xl bg-[#F8FAFC] border border-slate-200 max-h-72 overflow-y-auto text-xs text-slate-700 whitespace-pre-line leading-relaxed font-medium">
                {{ $renderedAgreement }}
            </div>

            @if($app?->isAgreementSigned())
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-black text-emerald-800">&#10003; Franchise Agreement Signed via Leegality Aadhaar OTP eSign</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-black uppercase">{{ $app->agreement_status }}</span>
                    </div>
                    @if($app->esign_document_id)
                        <div class="text-[11px] text-emerald-700 font-mono">Document ID: {{ $app->esign_document_id }}</div>
                    @endif
                    <div class="flex justify-between pt-3 border-t border-emerald-200">
                        <button type="button" @click="step = 4" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white">&larr; Back</button>
                        <button type="button" @click="step = 6" class="px-7 py-3 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-black text-xs uppercase tracking-wider shadow-md cursor-pointer">
                            Continue to Franchise Fee Payment &rarr;
                        </button>
                    </div>
                </div>
            @else
                <div class="p-4 rounded-2xl bg-[#F4F7FB] border border-slate-200 space-y-4">
                    @if(!($leegalityConfigured ?? false))
                        <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold">
                            Leegality Aadhaar OTP eSign is not configured yet in Admin &rarr; Settings &rarr; Franchise Settings. Please configure Leegality credentials before proceeding.
                        </div>
                    @endif

                    <div class="text-xs text-slate-600">
                        <strong class="text-[#06345B]">Aadhaar OTP eSign:</strong> You will be securely redirected to Leegality to verify your Aadhaar OTP and digitally sign the Franchise Agreement. FINDEAL never collects or stores your Aadhaar OTP.
                    </div>

                    <div x-show="esignMsg" x-cloak :class="esignError ? 'text-rose-700 bg-rose-50 border-rose-200' : 'text-emerald-700 bg-emerald-50 border-emerald-200'"
                         class="p-3 rounded-xl border text-xs font-bold" x-text="esignMsg"></div>

                    <label class="flex items-start gap-2.5 text-xs text-slate-700 font-semibold cursor-pointer">
                        <input type="checkbox" x-model="termsAccepted" class="mt-0.5 rounded border-slate-300 text-[#F4511E]">
                        <span>I have read and accept the FINDEAL Franchise Agreement terms and consent to complete electronic signing via Leegality Aadhaar OTP eSign.</span>
                    </label>

                    <div class="flex flex-wrap justify-between items-center gap-3 pt-3 border-t border-slate-200">
                        <button type="button" @click="step = 4" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 bg-white">&larr; Back</button>
                        <div class="flex flex-wrap items-center gap-2.5">
                            @if($app?->esign_document_id)
                                <button type="button" @click="verifyLeegalityEsign()" :disabled="verifyingEsign"
                                        class="px-5 py-3 rounded-xl border border-[#06345B] text-[#06345B] hover:bg-slate-50 font-black text-xs uppercase tracking-wider disabled:opacity-50 cursor-pointer">
                                    <span x-show="!verifyingEsign">Verify eSign Status</span>
                                    <span x-show="verifyingEsign" x-cloak>Checking...</span>
                                </button>
                            @endif
                            <button type="button" @click="initiateLeegalityEsign()" :disabled="initiatingEsign"
                                    class="px-7 py-3 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-black text-xs uppercase tracking-wider shadow-md disabled:opacity-50 cursor-pointer">
                                <span x-show="!initiatingEsign">Sign Agreement with Aadhaar OTP &rarr;</span>
                                <span x-show="initiatingEsign" x-cloak>Initiating eSign...</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- STEP 6: Application Submission (Review, Franchise Fee Payment & Final Submit) -->
        <div x-show="step === 6" x-cloak class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
            <div>
                <h2 class="text-lg font-black text-[#06345B]">Step 6: Review, Franchise Fee Payment &amp; Final Submission</h2>
                <p class="text-xs text-slate-500">Review your application summary, complete the Franchise Fee payment via Razorpay, and click Final Submit.</p>
            </div>

            @if($app)
            <!-- Full Application Review Summary -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-200 space-y-1.5">
                    <div class="font-black text-[#06345B] uppercase tracking-wider text-[11px] mb-2">Applicant &amp; Business Details</div>
                    <div><span class="text-slate-500">Name:</span> <strong>{{ $app->full_name }}</strong> (S/o {{ $app->father_name }})</div>
                    <div><span class="text-slate-500">Mobile &amp; Email:</span> <strong>+91 {{ $app->phone }}</strong> &bull; {{ $app->email }}</div>
                    <div><span class="text-slate-500">Category:</span> <strong class="text-[#F4511E]">{{ $app->applicant_category }}</strong></div>
                    <div><span class="text-slate-500">Centre:</span> <strong>{{ $app->business_name }}</strong></div>
                    <div><span class="text-slate-500">Location:</span> {{ $app->block ? $app->block . ', ' : '' }}{{ $app->district }}, {{ $app->state }} ({{ $app->pincode }})</div>
                </div>
                <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-200 space-y-2">
                    <div class="font-black text-[#06345B] uppercase tracking-wider text-[11px] mb-2">Verification Checklist</div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Registration Mobile OTP</span>
                        <span class="font-bold text-emerald-700">&#10003; Verified</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Mandatory KYC Documents</span>
                        <span class="font-bold text-emerald-700">&#10003; {{ $app->hasAllMandatoryKycDocs() ? 'Uploaded' : 'Incomplete' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Franchise Agreement ({{ $app->agreement_version }})</span>
                        <span class="font-bold {{ $app->isAgreementSigned() ? 'text-emerald-700' : 'text-amber-700' }}">
                            {{ $app->isAgreementSigned() ? '✓ ' . ($app->agreement_status === 'Signed' ? 'Signed via Aadhaar eSign' : 'Accepted') : 'Pending' }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center pt-1 border-t border-slate-200">
                        <span class="text-slate-600">Agreement Email ({{ $app->email }})</span>
                        <span class="font-bold {{ $app->agreement_email_status === 'sent' ? 'text-emerald-700' : 'text-amber-700' }}">
                            {{ ucfirst($app->agreement_email_status ?? 'pending') }}
                        </span>
                    </div>
                    @if($app->isAgreementSigned() && $app->agreement_email_status !== 'sent')
                        <form method="POST" action="{{ route('partner.franchise.agreement.retry-email') }}" class="pt-1">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded-lg bg-[#06345B] text-white font-bold text-[11px]">Retry Agreement Email</button>
                        </form>
                    @endif
                </div>
            </div>
            @endif

            <!-- Franchise Fee Payment Box -->
            @if(empty($razorpayKeyId) && $app?->payment_status !== 'Successful')
                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold">
                    Razorpay payment gateway credentials are not configured yet in Admin &rarr; Settings &rarr; Franchise Settings.
                </div>
            @endif

            <div class="p-5 rounded-2xl bg-[#F8FAFC] border border-slate-200 space-y-2 text-xs">
                <div class="flex justify-between"><span class="text-slate-600 font-semibold">Payment Purpose</span><span class="font-black text-[#06345B]">Franchise Fee</span></div>
                <div class="flex justify-between"><span class="text-slate-600 font-semibold">Franchise Fee</span><span class="font-bold text-slate-900">₹{{ number_format($fee['base_amount'], 2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-600 font-semibold">Applicable GST ({{ $fee['gst_rate'] }}%)</span><span class="font-bold text-slate-900">₹{{ number_format($fee['gst_amount'], 2) }}</span></div>
                <div class="flex justify-between pt-2 border-t border-slate-200 text-sm">
                    <span class="font-black text-[#06345B]">Total Payable</span>
                    <span class="font-black text-[#F4511E]">₹{{ number_format($fee['total_amount'], 2) }}</span>
                </div>
                <div class="flex justify-between pt-2">
                    <span class="text-slate-600 font-semibold">Payment Status</span>
                    @php $payStatus = $app?->payment_status ?? 'Pending'; @endphp
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black {{ $payStatus === 'Successful' ? 'bg-emerald-100 text-emerald-700' : ($payStatus === 'Failed' || $payStatus === 'Cancelled' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800') }}">
                        {{ $payStatus === 'Successful' ? '✓ Successful' : $payStatus }}
                    </span>
                </div>
                <div class="pt-2 text-[11px] text-slate-500 flex items-center gap-1.5">
                    <span>&#128274;</span>
                    <span>100% Secure Razorpay Checkout &bull; Supports UPI, Debit Card, Credit Card &amp; Net Banking &bull; Card/UPI credentials are never stored.</span>
                </div>
            </div>

            <div x-show="payMsg" x-cloak :class="payError ? 'bg-rose-50 border-rose-200 text-rose-700' : 'bg-emerald-50 border-emerald-200 text-emerald-700'"
                 class="p-3.5 rounded-xl border text-xs font-bold" x-text="payMsg"></div>

            @if($app?->payment_status !== 'Successful')
                <div class="flex flex-wrap justify-between items-center gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="step = 5" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700">&larr; Back</button>
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button" @click="payFranchiseFee()" :disabled="paying"
                                class="px-7 py-3.5 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-black text-xs uppercase tracking-wider shadow-md disabled:opacity-60 cursor-pointer">
                            <span x-show="!paying">Pay Now &mdash; ₹{{ number_format($fee['total_amount'], 2) }}</span>
                            <span x-show="paying" x-cloak>Initializing Razorpay...</span>
                        </button>
                        <button type="button" disabled title="Complete Franchise Fee payment to enable Submit Application"
                                class="px-6 py-3.5 rounded-xl bg-slate-200 text-slate-400 font-black text-xs uppercase tracking-wider cursor-not-allowed">
                            Submit Application
                        </button>
                    </div>
                </div>
            @else
                <form action="{{ route('partner.franchise.submit') }}" method="POST"
                      @submit="if (submitting) { $event.preventDefault(); return false; } submitting = true;"
                      class="space-y-4 pt-3 border-t border-slate-100">
                    @csrf
                    @guest
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Create Portal Password *</label>
                            <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Confirm Password *</label>
                            <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                    </div>
                    @endguest

                    <div class="flex justify-between items-center pt-2">
                        <button type="button" @click="step = 5" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700">&larr; Back</button>
                        <button type="submit" :disabled="submitting" class="px-8 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs uppercase tracking-wider shadow-md disabled:opacity-60 cursor-pointer">
                            <span x-show="!submitting">Submit Application &rarr;</span>
                            <span x-show="submitting" x-cloak>Submitting Application...</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
@endsection
