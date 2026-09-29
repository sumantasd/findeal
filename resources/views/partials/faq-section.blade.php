<!-- ================================================== -->
<!-- PREMIUM FINDEAL FAQ SECTION -->
<!-- ================================================== -->
<section class="py-10 sm:py-12 bg-[#F5F8FC] border-t border-slate-200/60" id="faq-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start" x-data="{ 
            activeFaq: 1, 
            faqCategory: 'all',
            faqs: [
                { id: 1, cat: 'general', q: 'How does FINDEAL work?', a: 'FINDEAL is a digital financial services marketplace that allows you to compare personal loans, home loans, business loans, credit cards, and insurance from top financial institutions. You can check preliminary eligibility, compare interest rates, and submit application leads seamlessly.' },
                { id: 2, cat: 'general', q: 'Is FINDEAL free to use for borrowers?', a: 'Yes, FINDEAL is 100% free for users. We do not charge borrowers any service fees for comparing loan offers, calculating EMIs, or checking eligibility on our platform.' },
                { id: 3, cat: 'loans', q: 'What financial products can I compare on FINDEAL?', a: 'You can compare Personal Loans, Home Loans, Business Loans, Loans Against Property, Car Loans, Education Loans, Credit Cards, and Health/Life Insurance options from leading banks and NBFCs.' },
                { id: 4, cat: 'loans', q: 'How can I apply for a loan or credit card?', a: 'Simply select your desired financial product, complete the instant eligibility check form on our platform, review available offers from participating lenders, and submit your application online or speak with our financial advisors.' },
                { id: 5, cat: 'eligibility', q: 'How can I check my loan eligibility on FINDEAL?', a: 'You can use our interactive EMI and Eligibility Calculators on the website or fill out our quick lead form on the homepage. Enter your required loan amount, monthly income, and tenure to get instant estimated options.' },
                { id: 6, cat: 'eligibility', q: 'How does my CIBIL / Credit Score affect my loan application?', a: 'A higher credit score (typically 750 or above) increases your chances of fast approval and helps you qualify for lower interest rates. However, FINDEAL works with lenders that cater to a wide range of credit profiles.' },
                { id: 7, cat: 'security', q: 'How is my personal and financial information protected?', a: 'We use 256-bit bank-grade SSL encryption and strict data protection protocols. Your details are shared only with authorized lending partners to process your specific application.' },
                { id: 8, cat: 'security', q: 'Can I become a FINDEAL DSA or channel partner?', a: 'Yes! Financial advisors, DSAs, and agents can register on our Partner With Us portal to access multiple lender products and earn attractive, transparent commissions.' }
            ]
        }">

            <!-- ========================================== -->
            <!-- LEFT COLUMN: HEADING & NEED HELP CARD (lg:col-span-4) -->
            <!-- ========================================== -->
            <div class="lg:col-span-4 space-y-6">
                <div>
                    <!-- Small Eyebrow Label with Orange Accent -->
                    <div class="flex items-center gap-2 mb-2.5">
                        <span class="w-7 h-[3px] bg-[#F4511E] rounded-full"></span>
                        <span class="text-[#06345B] text-xs font-black uppercase tracking-widest">HELP & SUPPORT</span>
                    </div>

                    <!-- Main Heading -->
                    <h2 class="text-3xl sm:text-4xl lg:text-[36px] font-black text-[#06345B] leading-tight tracking-tight">
                        Frequently Asked Questions
                    </h2>

                    <!-- Supporting Paragraph -->
                    <p class="text-[#64748B] text-xs sm:text-sm font-medium leading-relaxed mt-3">
                        Find clear answers to common questions about loans, credit cards, eligibility, financial calculators and using FINDEAL.
                    </p>
                </div>

                <!-- Support Info Box Card -->
                <div class="bg-white p-6 rounded-2xl border border-[#E2E8F0] shadow-2xs space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#F5F8FC] border border-[#E2E8F0] text-[#F4511E] flex items-center justify-center shrink-0">
                            <i data-lucide="headset" class="w-5 h-5 text-[#F4511E]"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">NEED HELP?</span>
                            <h4 class="text-sm font-black text-[#172B45]">We're Here to Help</h4>
                        </div>
                    </div>
                    <p class="text-xs text-[#64748B] leading-relaxed font-medium">
                        Can't find the answer you're looking for? Our financial advisory team is available to assist you.
                    </p>
                    <a href="{{ route('public.contact') }}" class="w-full py-3 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-black text-xs transition shadow-2xs flex items-center justify-center gap-2">
                        Contact Support <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- RIGHT COLUMN: FAQ ACCORDION CARDS (lg:col-span-8) -->
            <!-- ========================================== -->
            <div class="lg:col-span-8 space-y-4">
                
                <!-- Category Filtering Tabs -->
                <div class="flex items-center gap-2 overflow-x-auto pb-2 no-scrollbar">
                    <button @click="faqCategory = 'all'" :class="faqCategory === 'all' ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-[#E2E8F0]'" class="px-4 py-2 rounded-xl text-xs font-black transition whitespace-nowrap">
                        All Questions
                    </button>
                    <button @click="faqCategory = 'general'" :class="faqCategory === 'general' ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-[#E2E8F0]'" class="px-4 py-2 rounded-xl text-xs font-black transition whitespace-nowrap">
                        General
                    </button>
                    <button @click="faqCategory = 'loans'" :class="faqCategory === 'loans' ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-[#E2E8F0]'" class="px-4 py-2 rounded-xl text-xs font-black transition whitespace-nowrap">
                        Loans & Cards
                    </button>
                    <button @click="faqCategory = 'eligibility'" :class="faqCategory === 'eligibility' ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-[#E2E8F0]'" class="px-4 py-2 rounded-xl text-xs font-black transition whitespace-nowrap">
                        Eligibility & Score
                    </button>
                    <button @click="faqCategory = 'security'" :class="faqCategory === 'security' ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-700 hover:bg-slate-100 border border-[#E2E8F0]'" class="px-4 py-2 rounded-xl text-xs font-black transition whitespace-nowrap">
                        Security & DSA
                    </button>
                </div>

                <!-- Accordion Card List -->
                <div class="space-y-3">
                    <template x-for="item in faqs.filter(f => faqCategory === 'all' || f.cat === faqCategory)" :key="item.id">
                        <div class="bg-white rounded-2xl border transition-all duration-300 overflow-hidden shadow-2xs" 
                             :class="activeFaq === item.id ? 'border-[#064A78]/40 border-l-4 border-l-[#F4511E] shadow-sm' : 'border-[#E2E8F0] hover:border-slate-300'">
                            
                            <!-- Accordion Header Button -->
                            <button @click="activeFaq = (activeFaq === item.id ? null : item.id)" 
                                    :aria-expanded="activeFaq === item.id"
                                    :aria-controls="'faq-answer-' + item.id"
                                    class="w-full text-left px-5 sm:px-6 py-4 flex items-center justify-between gap-4 focus:outline-none focus:ring-2 focus:ring-[#06345B] focus:ring-inset">
                                
                                <span class="font-extrabold text-sm sm:text-base text-[#172B45] leading-snug" x-text="item.q"></span>
                                
                                <!-- Plus / Minus Circle Icon Button -->
                                <div class="w-8 h-8 rounded-full border border-slate-200 flex items-center justify-center shrink-0 transition-transform duration-300"
                                     :class="activeFaq === item.id ? 'bg-[#F4511E] text-white border-[#F4511E] rotate-180' : 'bg-slate-50 text-slate-600'">
                                    <i data-lucide="minus" class="w-4 h-4" x-show="activeFaq === item.id"></i>
                                    <i data-lucide="plus" class="w-4 h-4" x-show="activeFaq !== item.id"></i>
                                </div>
                            </button>

                            <!-- Accordion Answer Area -->
                            <div :id="'faq-answer-' + item.id" 
                                 x-show="activeFaq === item.id" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 max-h-0"
                                 x-transition:enter-end="opacity-100 max-h-96"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 max-h-96"
                                 x-transition:leave-end="opacity-0 max-h-0"
                                 class="px-5 sm:px-6 pb-5 pt-1 text-xs sm:text-sm text-[#64748B] leading-relaxed border-t border-slate-100 font-medium">
                                <p x-text="item.a"></p>
                            </div>

                        </div>
                    </template>
                </div>

            </div>

        </div>

        <!-- ========================================== -->
        <!-- BOTTOM SUPPORT BANNER CTA -->
        <!-- ========================================== -->
        <div class="mt-12 bg-[#06345B] text-white rounded-3xl p-6 sm:p-8 relative overflow-hidden flex flex-col sm:flex-row items-center justify-between gap-6 border border-white/10 shadow-lg">
            
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#F4511E] text-white flex items-center justify-center shrink-0 shadow-md">
                    <i data-lucide="help-circle" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="text-lg sm:text-xl font-black">Still have questions?</h3>
                    <p class="text-xs sm:text-sm text-slate-200 font-medium mt-0.5">
                        Our team can help you understand FINDEAL's services and available financial resources.
                    </p>
                </div>
            </div>

            <a href="{{ route('public.contact') }}" class="px-6 py-3 rounded-xl bg-white hover:bg-slate-100 text-[#06345B] font-black text-xs transition shadow-md whitespace-nowrap shrink-0">
                Contact Us
            </a>

        </div>

    </div>
</section>

<!-- ================================================== -->
<!-- FAQ STRUCTURAL DATA (JSON-LD SCHEMA FOR SEO) -->
<!-- ================================================== -->
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    {
      "@@type": "Question",
      "name": "How does FINDEAL work?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "FINDEAL is a digital financial services marketplace that allows you to compare personal loans, home loans, business loans, credit cards, and insurance from top financial institutions."
      }
    },
    {
      "@@type": "Question",
      "name": "Is FINDEAL free to use for borrowers?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes, FINDEAL is 100% free for users. We do not charge borrowers any service fees for comparing loan offers or checking eligibility."
      }
    },
    {
      "@@type": "Question",
      "name": "What financial products can I compare on FINDEAL?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "You can compare Personal Loans, Home Loans, Business Loans, Loans Against Property, Car Loans, Credit Cards, and Insurance options."
      }
    },
    {
      "@@type": "Question",
      "name": "How can I check my loan eligibility on FINDEAL?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "You can use our interactive EMI and Eligibility Calculators on the website or fill out our quick lead form on the homepage."
      }
    }
  ]
}
</script>
