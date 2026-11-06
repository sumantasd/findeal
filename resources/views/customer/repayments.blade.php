@extends('layouts.portal')

@section('portal_title', 'Repayment Schedule — FINDEAL Customer Portal')
@section('page_title', 'Loan Repayment Schedule')

@section('portal_content')
<div class="space-y-8">

    <!-- Header Section -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#172B45] tracking-tight">Loan Repayment Schedule</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">Review active installment obligations, amortization breakdowns, and upcoming due dates.</p>
        </div>

        @if($loans->isNotEmpty())
            <!-- Loan Switcher Dropdown if customer has multiple active loans -->
            <form action="{{ route('customer.repayments') }}" method="GET" class="flex items-center gap-2">
                <label class="text-xs font-bold text-slate-500 uppercase whitespace-nowrap">Active Loan:</label>
                <select name="loan_id" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-[#172B45] focus:outline-none focus:border-[#06345B] bg-white">
                    @foreach($loans as $loan)
                        <option value="{{ $loan->id }}" {{ $selectedLoan?->id === $loan->id ? 'selected' : '' }}>
                            #{{ $loan->application_no }} ({{ $loan->category?->name }})
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    @if($loans->isEmpty())
        <!-- Empty State: No Active Disbursed Loans -->
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-2xs space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                <i data-lucide="calendar-x" class="w-8 h-8"></i>
            </div>
            <h3 class="text-base font-bold text-slate-800">No Active Disbursed Loans Found</h3>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                Repayment schedules and EMI calendars are generated automatically once a loan application reaches the fully disbursed and verified state.
            </p>
            <div class="pt-2">
                <a href="{{ route('customer.applications.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition">
                    <i data-lucide="file-text" class="w-4 h-4"></i> View Pending Applications
                </a>
            </div>
        </div>
    @else

        <!-- Loan Summary Overview Cards -->
        @if($loanSummary)
            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-2xs">
                    <span class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider block mb-2">Monthly EMI</span>
                    <span class="text-2xl sm:text-3xl font-black text-[#F4511E]">₹{{ number_format($loanSummary['monthly_emi'], 2) }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-1">Due 5th of each month</span>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-2xs">
                    <span class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider block mb-2">Principal Amount</span>
                    <span class="text-2xl sm:text-3xl font-black text-[#172B45]">₹{{ number_format($loanSummary['principal']) }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-1">@ {{ $loanSummary['interest_rate'] }}% p.a.</span>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-2xs">
                    <span class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider block mb-2">Total Interest</span>
                    <span class="text-2xl sm:text-3xl font-black text-[#064A78]">₹{{ number_format($loanSummary['total_interest'], 2) }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-1">Total tenure: {{ $loanSummary['tenure_months'] }} Mos</span>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-2xs">
                    <span class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider block mb-2">Next Payment Due</span>
                    <span class="text-2xl sm:text-3xl font-black text-emerald-600">{{ $loanSummary['next_due_date']->format('d M') }}</span>
                    <span class="text-[11px] text-slate-400 font-medium block mt-1">{{ $loanSummary['next_due_date']->format('Y') }} (Bank Auto-Debit)</span>
                </div>

            </div>
        @endif

        <!-- Regulatory / Integration Disclosure Card -->
        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-900 text-xs flex items-start gap-3">
            <i data-lucide="info" class="w-5 h-5 text-[#064A78] shrink-0 mt-0.5"></i>
            <div>
                <strong class="font-black">Repayment Collection Notice:</strong>
                <p class="mt-0.5 leading-relaxed">
                    Direct monthly EMI collections are processed automatically through your registered NACH / e-Mandate auto-debit with partner lender <strong>{{ $selectedLoan?->lender?->name ?? 'Bank Partner' }}</strong>. 
                    Self-service online payments via UPI and Net Banking are in technical rollout. Only real bank-cleared installment records are indicated below.
                </p>
            </div>
        </div>

        <!-- Full Amortization Table -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-black text-[#172B45]">Amortization Breakdown Schedule</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Application #{{ $selectedLoan?->application_no }} &bull; Lender: {{ $selectedLoan?->lender?->name ?? 'Under Allocation' }}</p>
                </div>
                <button onclick="window.print()" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 transition">
                    <i data-lucide="printer" class="w-4 h-4"></i> Print Schedule
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-[#F8FAFC] text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-4">Inst #</th>
                            <th class="py-3 px-4">Due Date</th>
                            <th class="py-3 px-4">Beginning Balance</th>
                            <th class="py-3 px-4">EMI Amount</th>
                            <th class="py-3 px-4">Principal Part</th>
                            <th class="py-3 px-4">Interest Part</th>
                            <th class="py-3 px-4">Ending Balance</th>
                            <th class="py-3 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-semibold text-slate-700">
                        @foreach($schedule as $inst)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 font-black text-[#172B45]">{{ $inst['installment_no'] }}</td>
                                <td class="py-3 px-4 font-bold text-slate-800">{{ $inst['due_date']->format('d M, Y') }}</td>
                                <td class="py-3 px-4 text-slate-600">₹{{ number_format($inst['beginning_balance'], 2) }}</td>
                                <td class="py-3 px-4 font-black text-[#F4511E]">₹{{ number_format($inst['emi_amount'], 2) }}</td>
                                <td class="py-3 px-4 text-slate-800 font-bold">₹{{ number_format($inst['principal_component'], 2) }}</td>
                                <td class="py-3 px-4 text-slate-500">₹{{ number_format($inst['interest_component'], 2) }}</td>
                                <td class="py-3 px-4 font-black text-slate-900">₹{{ number_format($inst['ending_balance'], 2) }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-black uppercase
                                        {{ $inst['status'] === 'Paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $inst['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    @endif

</div>
@endsection

