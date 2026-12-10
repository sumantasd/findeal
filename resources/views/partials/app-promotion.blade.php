<!-- ================================================== -->
<!-- FINDEAL APP PROMOTION SECTION (ATTACHED MOCKUP IMAGE) -->
<!-- ================================================== -->
<section class="py-8 sm:py-10 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Main Light Blue Promotional Panel (#F2F7FF, 24px Rounded Corners, Subtle Border) -->
        <div class="bg-[#F2F7FF] rounded-[24px] border border-[#D4E3F7] shadow-sm p-6 sm:p-10 lg:p-12 xl:p-14 relative overflow-hidden">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 xl:gap-12 items-center relative z-10">
                
                <!-- ========================================== -->
                <!-- LEFT COLUMN — 50% WIDTH: THREE-PHONE IMAGE -->
                <!-- ========================================== -->
                <div class="lg:col-span-6 flex justify-center items-end -mb-6 sm:-mb-10 lg:-mb-14">
                    <div class="w-full max-w-[540px] lg:max-w-none flex justify-center">
                        <img src="{{ asset('images/findeal_app_mockup.png') }}" 
                             alt="FINDEAL Mobile App - Three Overlapping Smartphones" 
                             class="w-full h-auto object-contain max-h-[420px] sm:max-h-[500px] lg:max-h-[540px] drop-shadow-xl transform hover:scale-[1.01] transition duration-300">
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- RIGHT COLUMN — 50% WIDTH: HEADING & CONTENT-->
                <!-- ========================================== -->
                <div class="lg:col-span-6 space-y-6 text-left pt-2 lg:pt-0">
                    
                    <!-- Heading & Introductory Text -->
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-7 h-[3px] bg-[#F15A24] rounded-full"></span>
                            <span class="text-[#064A78] text-xs font-black uppercase tracking-widest">MOBILE FINANCIAL PLATFORM</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl lg:text-[40px] font-black text-[#032F4F] leading-tight tracking-tight">
                            Get the FINDEAL App
                        </h2>
                        <p class="text-slate-600 text-sm sm:text-base font-medium leading-relaxed mt-3">
                            Your financial journey, simplified. Explore loan options, compare financial products and access useful financial tools in one convenient place.
                        </p>
                    </div>

                    <!-- 4 Benefit Rows with Icons -->
                    <div class="space-y-4 pt-1">
                        
                        <!-- Benefit 1 — Explore Loan Options -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-white border border-slate-200/80 text-[#064A78] shadow-2xs flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="wallet" class="w-4.5 h-4.5 text-[#064A78]"></i>
                            </div>
                            <div class="text-xs sm:text-sm text-slate-600 leading-snug">
                                <strong class="text-[#032F4F] font-black block text-sm sm:text-base mb-0.5">Explore Loan Options</strong>
                                Discover loan products and review available options.
                            </div>
                        </div>

                        <!-- Benefit 2 — Compare Financial Products -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-white border border-slate-200/80 text-[#F15A24] shadow-2xs flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="git-compare" class="w-4.5 h-4.5 text-[#F15A24]"></i>
                            </div>
                            <div class="text-xs sm:text-sm text-slate-600 leading-snug">
                                <strong class="text-[#032F4F] font-black block text-sm sm:text-base mb-0.5">Compare Financial Products</strong>
                                Explore loan options and interest rate features.
                            </div>
                        </div>

                        <!-- Benefit 3 — Check Eligibility & Calculate EMI -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-white border border-slate-200/80 text-[#064A78] shadow-2xs flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="calculator" class="w-4.5 h-4.5 text-[#064A78]"></i>
                            </div>
                            <div class="text-xs sm:text-sm text-slate-600 leading-snug">
                                <strong class="text-[#032F4F] font-black block text-sm sm:text-base mb-0.5">Check Eligibility & Calculate EMI</strong>
                                Use financial calculators and review eligibility information.
                            </div>
                        </div>

                        <!-- Benefit 4 — Manage Your Financial Journey -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-white border border-slate-200/80 text-[#F15A24] shadow-2xs flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="layers" class="w-4.5 h-4.5 text-[#F15A24]"></i>
                            </div>
                            <div class="text-xs sm:text-sm text-slate-600 leading-snug">
                                <strong class="text-[#032F4F] font-black block text-sm sm:text-base mb-0.5">Manage Your Financial Journey</strong>
                                Access useful financial resources and application updates where available.
                            </div>
                        </div>

                    </div>

                    <!-- ========================================== -->
                    <!-- QR CODE AND DOWNLOAD BADGES AREA -->
                    <!-- ========================================== -->
                    @php
                        $playStoreUrl = config('services.google_play.url', env('GOOGLE_PLAY_URL', null));
                        $appStoreUrl = config('services.app_store.url', env('APP_STORE_URL', null));
                        $hasStoreUrl = !empty($playStoreUrl) || !empty($appStoreUrl);
                    @endphp

                    <div class="pt-6 border-t border-slate-200/80 mt-6" x-data="{ showModal: false }">
                        <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-6">
                            
                            <!-- QR Code Box -->
                            <div class="w-32 h-32 sm:w-36 sm:h-36 bg-white p-2.5 rounded-2xl border-2 border-dashed border-slate-300 shadow-2xs flex items-center justify-center shrink-0">
                                <div class="w-full h-full bg-slate-950 rounded-xl p-1.5 flex items-center justify-center shadow-inner">
                                    <!-- High Resolution Vector QR Code Matrix -->
                                    <svg class="w-full h-full text-white fill-current" viewBox="0 0 29 29">
                                        <path d="M0,0 h9 v9 h-9 z M2,2 v5 h5 v-5 z M3,3 h3 v3 h-3 z" />
                                        <path d="M20,0 h9 v9 h-9 z M22,2 v5 h5 v-5 z M23,3 h3 v3 h-3 z" />
                                        <path d="M0,20 h9 v9 h-9 z M2,22 v5 h5 v-5 z M3,23 h3 v3 h-3 z" />
                                        <rect x="11" y="1" width="2" height="2"/>
                                        <rect x="14" y="0" width="3" height="2"/>
                                        <rect x="11" y="4" width="2" height="3"/>
                                        <rect x="15" y="4" width="2" height="2"/>
                                        <rect x="11" y="8" width="3" height="2"/>
                                        <rect x="16" y="7" width="2" height="3"/>
                                        <rect x="1" y="11" width="3" height="2"/>
                                        <rect x="5" y="11" width="2" height="3"/>
                                        <rect x="9" y="11" width="2" height="2"/>
                                        <rect x="13" y="11" width="3" height="2"/>
                                        <rect x="18" y="11" width="2" height="3"/>
                                        <rect x="22" y="11" width="3" height="2"/>
                                        <rect x="26" y="11" width="2" height="2"/>
                                        <rect x="0" y="15" width="2" height="3"/>
                                        <rect x="4" y="15" width="3" height="2"/>
                                        <rect x="8" y="14" width="3" height="3"/>
                                        <rect x="13" y="15" width="2" height="2"/>
                                        <rect x="16" y="15" width="3" height="2"/>
                                        <rect x="21" y="15" width="2" height="3"/>
                                        <rect x="25" y="14" width="3" height="3"/>
                                        <rect x="11" y="19" width="3" height="2"/>
                                        <rect x="15" y="19" width="2" height="3"/>
                                        <rect x="19" y="19" width="3" height="2"/>
                                        <rect x="11" y="23" width="2" height="3"/>
                                        <rect x="14" y="24" width="3" height="2"/>
                                        <rect x="18" y="23" width="2" height="3"/>
                                        <rect x="22" y="22" width="2" height="2"/>
                                        <rect x="25" y="21" width="3" height="2"/>
                                        <rect x="22" y="26" width="3" height="2"/>
                                        <rect x="26" y="25" width="2" height="3"/>
                                    </svg>
                                </div>
                            </div>

                            <!-- Vertical Dashed Divider with "OR" Separator -->
                            <div class="relative hidden sm:flex flex-col items-center justify-center h-28 px-2">
                                <div class="h-full w-[1px] border-l-2 border-dashed border-slate-300"></div>
                                <span class="absolute bg-[#F2F7FF] px-1.5 py-0.5 text-[11px] font-black text-slate-400 tracking-wider">OR</span>
                            </div>

                            <!-- Stacked Official Store Download Badges -->
                            <div class="flex flex-col gap-3 w-full sm:w-auto">
                                
                                <!-- Google Play Badge -->
                                @if(!empty($playStoreUrl))
                                    <a href="{{ $playStoreUrl }}" target="_blank" rel="noopener" class="w-44 py-2.5 px-4 rounded-xl bg-black hover:bg-slate-900 text-white flex items-center gap-3 shadow-md transition border border-slate-800">
                                        <i data-lucide="play" class="w-6 h-6 fill-current text-white shrink-0"></i>
                                        <div class="text-left leading-tight">
                                            <span class="block text-[8px] uppercase tracking-wider text-slate-300 font-bold">GET IT ON</span>
                                            <span class="block text-sm font-black text-white">Google Play</span>
                                        </div>
                                    </a>
                                @else
                                    <button @click="showModal = true" type="button" class="w-44 py-2.5 px-4 rounded-xl bg-black hover:bg-slate-900 text-white flex items-center justify-between shadow-md transition border border-slate-800 cursor-pointer">
                                        <div class="flex items-center gap-2.5">
                                            <i data-lucide="play" class="w-5 h-5 fill-current text-white shrink-0"></i>
                                            <div class="text-left leading-tight">
                                                <span class="block text-[7.5px] uppercase tracking-wider text-slate-300 font-bold">GET IT ON</span>
                                                <span class="block text-xs font-black text-white">Google Play</span>
                                            </div>
                                        </div>
                                        <span class="text-[7.5px] font-black uppercase text-[#F15A24] bg-orange-500/20 border border-orange-500/40 px-1.5 py-0.5 rounded shrink-0">Soon</span>
                                    </button>
                                @endif

                                <!-- Apple App Store Badge -->
                                @if(!empty($appStoreUrl))
                                    <a href="{{ $appStoreUrl }}" target="_blank" rel="noopener" class="w-44 py-2.5 px-4 rounded-xl bg-black hover:bg-slate-900 text-white flex items-center gap-3 shadow-md transition border border-slate-800">
                                        <i data-lucide="apple" class="w-6 h-6 fill-current text-white shrink-0"></i>
                                        <div class="text-left leading-tight">
                                            <span class="block text-[8px] uppercase tracking-wider text-slate-300 font-bold">Download on the</span>
                                            <span class="block text-sm font-black text-white">App Store</span>
                                        </div>
                                    </a>
                                @else
                                    <button @click="showModal = true" type="button" class="w-44 py-2.5 px-4 rounded-xl bg-black hover:bg-slate-900 text-white flex items-center justify-between shadow-md transition border border-slate-800 cursor-pointer">
                                        <div class="flex items-center gap-2.5">
                                            <i data-lucide="apple" class="w-5 h-5 fill-current text-white shrink-0"></i>
                                            <div class="text-left leading-tight">
                                                <span class="block text-[7.5px] uppercase tracking-wider text-slate-300 font-bold">Download on the</span>
                                                <span class="block text-xs font-black text-white">App Store</span>
                                            </div>
                                        </div>
                                        <span class="text-[7.5px] font-black uppercase text-[#F15A24] bg-orange-500/20 border border-orange-500/40 px-1.5 py-0.5 rounded shrink-0">Soon</span>
                                    </button>
                                @endif

                            </div>

                        </div>

                        <!-- Graceful Modal Notice for Unreleased Apps -->
                        <div x-show="showModal" 
                             x-transition 
                             @click.away="showModal = false" 
                             class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4" 
                             style="display: none;">
                            <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center space-y-4 shadow-2xl border border-slate-100 relative">
                                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-[#F15A24] flex items-center justify-center mx-auto">
                                    <i data-lucide="smartphone" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="text-base font-black text-[#032F4F]">FINDEAL Mobile App</h4>
                                    <p class="text-xs text-slate-600 mt-1 font-medium leading-relaxed">
                                        Our native Android and iOS mobile apps are launching soon! In the meantime, enjoy all features seamlessly on our web platform.
                                    </p>
                                </div>
                                <div class="pt-2">
                                    <button @click="showModal = false" class="w-full py-2.5 rounded-xl bg-[#032F4F] hover:bg-[#064A78] text-white font-black text-xs transition">
                                        Got it, Thanks!
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>
