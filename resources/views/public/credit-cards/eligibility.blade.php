@extends('layouts.app')

@section('title', 'Credit Card Eligibility Checker & Calculator | FINDEAL')
@section('meta_description', 'Check instant pre-approved credit card eligibility based on your monthly income, employment type, and credit score on FINDEAL.')

@section('content')
<div class="bg-[#032F4F] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <a href="{{ route('public.credit-cards') }}" class="hover:text-white transition">Credit Cards</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-[#F15A24]">Card Eligibility Tool</span>
        </div>
        <h1 class="text-4xl sm:text-5xl font-black">Credit Card Eligibility Checker</h1>
        <p class="text-slate-300 text-base mt-2 max-w-2xl">Find out which credit cards you are most likely to get approved for in less than 60 seconds.</p>
    </div>
</div>

<div class="py-16 bg-[#F4F8FC]" x-data="{
    income: 45000,
    empType: 'Salaried',
    cibil: '750+',
    hasExistingCard: 'Yes',
    calculateScore() {
        let count = 3;
        if (this.income >= 75000) count = 8;
        else if (this.income >= 40000) count = 5;
        return count;
    }
}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Interactive Questionnaire Form -->
            <div class="lg:col-span-7 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
                <h3 class="text-xl font-extrabold text-slate-900 border-b border-slate-100 pb-4">Check Your Eligible Cards</h3>

                <div class="space-y-5">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 uppercase mb-2">Employment Type</label>
                        <div class="grid grid-cols-2 gap-3">
                            <button @click="empType = 'Salaried'" :class="{ 'bg-[#064A78] text-white': empType === 'Salaried', 'bg-slate-50 text-slate-700 border border-slate-200': empType !== 'Salaried' }" class="py-3 px-4 rounded-xl text-xs font-bold transition">
                                Salaried Employee
                            </button>
                            <button @click="empType = 'Self-Employed'" :class="{ 'bg-[#064A78] text-white': empType === 'Self-Employed', 'bg-slate-50 text-slate-700 border border-slate-200': empType !== 'Self-Employed' }" class="py-3 px-4 rounded-xl text-xs font-bold transition">
                                Self-Employed / Business
                            </button>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-xs font-extrabold text-slate-700 uppercase">Net Monthly Income (₹)</label>
                            <span class="text-lg font-black text-[#064A78]">₹<span x-text="Number(income).toLocaleString('en-IN')"></span></span>
                        </div>
                        <input type="range" min="15000" max="200000" step="5000" x-model="income" class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#064A78]">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 uppercase mb-2">Estimated CIBIL Score</label>
                        <div class="grid grid-cols-3 gap-3 text-xs font-bold">
                            <button @click="cibil = '750+'" :class="{ 'bg-emerald-600 text-white': cibil === '750+', 'bg-slate-50 text-slate-700 border border-slate-200': cibil !== '750+' }" class="py-2.5 px-3 rounded-xl transition">
                                Excellent (750+)
                            </button>
                            <button @click="cibil = '700-749'" :class="{ 'bg-emerald-600 text-white': cibil === '700-749', 'bg-slate-50 text-slate-700 border border-slate-200': cibil !== '700-749' }" class="py-2.5 px-3 rounded-xl transition">
                                Good (700-749)
                            </button>
                            <button @click="cibil = 'New'" :class="{ 'bg-emerald-600 text-white': cibil === 'New', 'bg-slate-50 text-slate-700 border border-slate-200': cibil !== 'New' }" class="py-2.5 px-3 rounded-xl transition">
                                No Credit Score
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 uppercase mb-2">Do you have an existing Credit Card?</label>
                        <div class="grid grid-cols-2 gap-3">
                            <button @click="hasExistingCard = 'Yes'" :class="{ 'bg-[#064A78] text-white': hasExistingCard === 'Yes', 'bg-slate-50 text-slate-700 border border-slate-200': hasExistingCard !== 'Yes' }" class="py-2.5 px-3 rounded-xl text-xs font-bold transition">
                                Yes (Card-to-Card)
                            </button>
                            <button @click="hasExistingCard = 'No'" :class="{ 'bg-[#064A78] text-white': hasExistingCard === 'No', 'bg-slate-50 text-slate-700 border border-slate-200': hasExistingCard !== 'No' }" class="py-2.5 px-3 rounded-xl text-xs font-bold transition">
                                No (First Card)
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instant Result Summary Card -->
            <div class="lg:col-span-5 bg-[#032F4F] text-white p-8 rounded-3xl space-y-6 shadow-xl">
                <div>
                    <span class="text-xs uppercase font-extrabold text-slate-400 tracking-wider">Estimated Match Result</span>
                    <div class="text-4xl font-black text-[#F15A24] mt-2">
                        <span x-text="calculateScore()"></span> Pre-Approved Cards
                    </div>
                    <p class="text-slate-300 text-xs mt-1">Based on monthly income of ₹<span x-text="Number(income).toLocaleString('en-IN')"></span> and <span x-text="cibil"></span> credit profile.</p>
                </div>

                <div class="space-y-3 pt-6 border-t border-slate-800 text-xs">
                    <div class="flex justify-between py-1">
                        <span class="text-slate-400">Approval Chance</span>
                        <span class="font-extrabold text-emerald-400" x-text="income >= 35000 ? 'High (92%)' : 'Moderate (75%)'"></span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-slate-400">Recommended Card Types</span>
                        <span class="font-bold text-white" x-text="income >= 50000 ? 'Cashback, Premium Travel' : 'Lifetime Free, Cashback'"></span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-slate-400">Process</span>
                        <span class="font-bold text-white">100% Digital / Video KYC</span>
                    </div>
                </div>

                <a href="{{ route('register') }}" class="w-full block text-center py-3.5 rounded-xl bg-[#F15A24] hover:bg-orange-600 text-white font-black text-xs shadow-md transition">
                    View & Apply Eligible Cards Now
                </a>

                <div class="text-[10px] text-slate-400 leading-relaxed pt-2 border-t border-slate-800">
                    * Note: This calculation is an estimate based on bank credit policies. Final approval depends on bank verification.
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
