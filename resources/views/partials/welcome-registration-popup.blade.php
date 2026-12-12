@if(Auth::guest() && !request()->routeIs('login', 'register*', 'password.*', 'admin.*', 'partner.franchise.*') && !session()->has('pending_eligibility_lead_id'))
<div id="findeal-welcome-popup-root"
     x-data="{
        open: false,
        previousFocus: null,
        reducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
        init() {
            try {
                if (sessionStorage.getItem('findeal_welcome_popup_dismissed') === '1') {
                    return;
                }
            } catch (e) {}

            const delay = this.reducedMotion ? 300 : 850;
            const trigger = () => {
                setTimeout(() => {
                    this.openModal();
                }, delay);
            };

            if (document.readyState === 'complete') {
                trigger();
            } else {
                window.addEventListener('load', trigger, { once: true });
            }
        },
        openModal() {
            try {
                if (sessionStorage.getItem('findeal_welcome_popup_dismissed') === '1') return;
            } catch (e) {}
            this.previousFocus = document.activeElement;
            this.open = true;
            document.body.classList.add('overflow-hidden');
            this.$nextTick(() => {
                if (window.lucide) { window.lucide.createIcons(); }
                if (this.$refs.closeBtn) { this.$refs.closeBtn.focus(); }
            });
        },
        closeModal() {
            this.open = false;
            document.body.classList.remove('overflow-hidden');
            try {
                sessionStorage.setItem('findeal_welcome_popup_dismissed', '1');
            } catch (e) {}
            if (this.previousFocus && typeof this.previousFocus.focus === 'function') {
                this.previousFocus.focus();
            }
        },
        markDismissed() {
            document.body.classList.remove('overflow-hidden');
            try {
                sessionStorage.setItem('findeal_welcome_popup_dismissed', '1');
            } catch (e) {}
        }
     }"
     @keydown.escape.window="if (open) closeModal()"
     x-cloak>

    <!-- Translucent Backdrop -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click.self="closeModal()"
         class="fixed inset-0 z-[80] bg-slate-900/65 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6 overflow-y-auto"
         role="dialog"
         aria-modal="true"
         aria-labelledby="welcome-popup-title"
         aria-describedby="welcome-popup-desc">

        <!-- Centered Modal Card -->
        <div x-show="open"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
             @click.stop
             class="relative w-full max-w-[920px] bg-white rounded-3xl shadow-2xl overflow-hidden max-h-[92vh] flex flex-col md:grid md:grid-cols-12 border border-slate-200/80">

            <!-- Accessible Close (X) Button -->
            <button type="button"
                    x-ref="closeBtn"
                    @click="closeModal()"
                    aria-label="Close welcome popup"
                    class="absolute top-3 right-3 sm:top-4 sm:right-4 z-20 w-9 h-9 rounded-full bg-white/95 hover:bg-slate-100 text-slate-600 hover:text-slate-900 shadow-md border border-slate-200 flex items-center justify-center transition focus:outline-none focus:ring-2 focus:ring-[#F4511E] cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>

            <!-- Left / Top Corporate Image Panel -->
            <div class="md:col-span-5 relative bg-[#06345B] shrink-0 md:min-h-[460px] overflow-hidden">
                <img src="{{ asset('images/findeal_about_team.jpg') }}"
                     alt="Indian financial advisors collaborating with clients at FINDEAL"
                     loading="lazy"
                     class="w-full h-44 sm:h-52 md:h-full object-cover object-center">
                <div class="absolute inset-0 bg-gradient-to-t from-[#06345B]/95 via-[#06345B]/60 to-[#06345B]/25"></div>

                <!-- Prominent Brand Logo -->
                <div class="absolute top-3.5 left-4 sm:top-5 sm:left-5 z-10">
                    <div class="bg-white rounded-xl px-2.5 py-1.5 shadow-md inline-block">
                        <img src="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('site_logo'), 'images/findeal-official-logo.jpg') }}"
                             alt="{{ \App\Models\Setting::get('logo_alt_text', 'FINDEAL') }}"
                             class="h-7 sm:h-8 w-auto object-contain">
                    </div>
                </div>

                <!-- Welcome Copy Over Image -->
                <div class="absolute inset-x-0 bottom-0 p-4 sm:p-6 z-10 text-white">
                    <h2 id="welcome-popup-title" class="text-xl sm:text-2xl font-black tracking-tight leading-tight">
                        Welcome to FINDEAL
                    </h2>
                    <p id="welcome-popup-desc" class="text-xs sm:text-[13px] text-slate-100 font-medium leading-relaxed mt-1">
                        Your journey towards better financial opportunities starts here.
                    </p>
                </div>
            </div>

            <!-- Right / Bottom Registration Options Panel -->
            <div class="md:col-span-7 bg-[#F3F6FA] p-5 sm:p-7 md:p-8 overflow-y-auto flex flex-col justify-between gap-5">
                <div class="space-y-4">
                    <div class="pr-8">
                        <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest text-[#F4511E] mb-1">
                            Get Started
                        </span>
                        <h3 class="text-lg sm:text-2xl font-black text-[#06345B] tracking-tight leading-snug">
                            How would you like to join us?
                        </h3>
                    </div>

                    <!-- Card 1: Customer Registration (Primary Emphasis) -->
                    <div class="bg-white rounded-2xl p-4 sm:p-5 border-2 border-[#F4511E]/35 shadow-md hover:border-[#F4511E]/70 transition-all">
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center shrink-0 border border-orange-100">
                                <i data-lucide="user-plus" class="w-5 h-5"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm sm:text-base font-black text-[#06345B] leading-tight">
                                    Customer Registration
                                </h4>
                                <p class="text-xs text-slate-600 font-medium leading-relaxed mt-1">
                                    Explore loan options, submit applications and manage your financial journey.
                                </p>
                                <a href="{{ route('register.customer') }}"
                                   @click="markDismissed()"
                                   class="mt-3.5 inline-flex items-center justify-center gap-2 w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#e04615] text-white font-extrabold text-xs sm:text-[13px] shadow-md shadow-[#F4511E]/25 transition-all min-h-[42px]">
                                    <span>Register as Customer</span>
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Partner Registration -->
                    <div class="bg-[#EAF1FA] rounded-2xl p-4 sm:p-5 border border-[#06345B]/20 shadow-xs hover:border-[#06345B]/45 transition-all">
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-[#06345B] text-white flex items-center justify-center shrink-0">
                                <i data-lucide="handshake" class="w-5 h-5 text-[#FF8533]"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm sm:text-base font-black text-[#06345B] leading-tight">
                                    Partner Registration
                                </h4>
                                <p class="text-xs text-slate-600 font-medium leading-relaxed mt-1">
                                    Join our business network and grow with FINDEAL.
                                </p>
                                <a href="{{ route('register.partner') }}"
                                   @click="markDismissed()"
                                   class="mt-3.5 inline-flex items-center justify-center gap-2 w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white font-extrabold text-xs sm:text-[13px] shadow-sm transition-all min-h-[42px]">
                                    <span>Register as Partner</span>
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Existing User Login -->
                <div class="pt-3 border-t border-slate-200/80 text-center sm:text-left text-xs text-slate-600 font-medium">
                    Already registered?
                    <a href="{{ route('login') }}" @click="markDismissed()" class="font-extrabold text-[#F4511E] hover:underline">Log in</a>
                    to your account.
                </div>
            </div>

        </div>
    </div>
</div>
@endif
