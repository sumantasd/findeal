<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;

class BlogSeeder extends Seeder
{
    public function run()
    {
        $adminUser = User::whereIn('role', ['admin', 'super_admin'])->first() ?? User::first();

        // 1. Categories
        $categoriesData = [
            ['name' => 'Loan & EMI Guides', 'slug' => 'loan-guides'],
            ['name' => 'Credit Score & CIBIL', 'slug' => 'credit-score-guide'],
            ['name' => 'Credit Card Guides', 'slug' => 'credit-card-guides'],
            ['name' => 'Insurance Education', 'slug' => 'insurance-guides'],
            ['name' => 'Financial Planning', 'slug' => 'financial-planning'],
        ];

        $cats = [];
        foreach ($categoriesData as $c) {
            $cats[$c['slug']] = BlogCategory::firstOrCreate(['slug' => $c['slug']], ['name' => $c['name'], 'is_active' => true]);
        }

        // 2. Articles
        $articles = [
            [
                'slug' => '5-essential-tips-to-boost-cibil-score-before-loan-application',
                'cat' => 'credit-score-guide',
                'title' => '5 Essential Tips to Boost Your CIBIL Score Above 750',
                'excerpt' => 'Discover proven strategies to elevate your credit score, correct report errors, and unlock lowest interest rates on personal and home loans.',
                'content' => '
                    <p class="lead text-lg font-medium text-slate-700 mb-6">A credit score above 750 is your master key to securing instant loan approvals and negotiating lower interest rates with top Indian banks. Here is your step-by-step guide to building a stellar credit profile.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">1. Pay EMIs and Credit Card Bills On or Before Due Dates</h2>
                    <p class="mb-4">Your payment history accounts for over 35% of your total CIBIL score calculation. Even a single 30-day delayed payment can knock off 50 to 100 points from your score. Set up auto-debit standing instructions for loan EMIs and credit card bill payments to eliminate missed payment risks.</p>

                    <div class="bg-blue-50 border-l-4 border-[#064A78] p-4 rounded-r-xl my-6">
                        <strong class="text-[#064A78] font-bold block mb-1">Pro Tip:</strong>
                        <p class="text-sm text-slate-700">Always pay the "Total Amount Due" on credit card bills rather than the "Minimum Amount Due" to avoid hefty interest charges (36%-42% p.a.) and keep your credit utilization clean.</p>
                    </div>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">2. Maintain Low Credit Utilization Ratio (Below 30%)</h2>
                    <p class="mb-4">Credit Utilization Ratio (CUR) measures how much of your sanctioned card limit you spend each month. If your total credit card limit is ₹1,000,000 and you spend ₹70,000, your CUR is 70%—which signals credit hunger to scoring algorithms. Aim to keep your utilization under 30% across all cards.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">3. Avoid Multiple Hard Enquiries in Short Intervals</h2>
                    <p class="mb-4">Every time you submit a loan or credit card application, the lender makes a "hard enquiry" into your CIBIL report. Multiple hard enquiries within a short span make you appear financially stressed. Instead, compare loan offers on platforms like FINDEAL where soft pre-qualification checks do not impact your credit score.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">4. Maintain a Healthy Mix of Credit Accounts</h2>
                    <p class="mb-4">Having a balanced combination of secured loans (Home Loan, Auto Loan) and unsecured credit (Personal Loan, Credit Cards) demonstrates responsible financial management across different debt types.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">5. Audit Your CIBIL Report for Errors Regularly</h2>
                    <p class="mb-4">Incorrect account statuses, closed loans showing active, or mistaken identity entries can unjustifiably lower your score. Request your free annual CIBIL report and lodge official dispute tickets on the CIBIL portal immediately if errors are detected.</p>
                '
            ],
            [
                'slug' => 'understanding-foir-and-dti-for-maximum-loan-eligibility',
                'cat' => 'loan-guides',
                'title' => 'How FOIR & Debt-to-Income Ratio Determine Your Loan Eligibility',
                'excerpt' => 'Learn how Indian banks calculate Fixed Obligation to Income Ratio (FOIR) and how paying off small debts can double your sanctioned loan amount.',
                'content' => '
                    <p class="lead text-lg font-medium text-slate-700 mb-6">Before sanctioning a loan, every bank evaluates one critical metric: Can you comfortably afford the monthly EMI alongside your existing expenses? This is where FOIR comes in.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">What is FOIR (Fixed Obligation to Income Ratio)?</h2>
                    <p class="mb-4">FOIR represents the percentage of your net monthly income already committed to fixed monthly debt payments (existing loan EMIs, credit card minimums, and rent). Most Indian lenders cap maximum FOIR between 40% and 55% for personal loans, and up to 60%-65% for high-earning home loan applicants.</p>

                    <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-xl my-6">
                        <strong class="text-amber-800 font-bold block mb-1">Standard FOIR Thresholds by Income:</strong>
                        <ul class="list-disc list-inside text-sm text-slate-700 space-y-1 mt-2">
                            <li>Net Salary &lt; ₹50,000/mo: Maximum 40% FOIR</li>
                            <li>Net Salary ₹50,000 - ₹1,000,000/mo: Maximum 50% FOIR</li>
                            <li>Net Salary &gt; ₹1,000,000/mo: Up to 60% FOIR</li>
                        </ul>
                    </div>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">Worked Example of FOIR Calculation</h2>
                    <p class="mb-4">Suppose your monthly net salary is ₹100,000. You currently pay ₹15,000 EMI for a car loan and ₹5,000 for a personal credit line. Your existing fixed obligations total ₹20,000 (20% current FOIR).</p>
                    <p class="mb-4">If the bank allows a 50% max FOIR (₹50,000 total obligation limit), your remaining available capacity for a new EMI is <strong>₹50,000 - ₹20,000 = ₹30,000/month</strong>.</p>
                '
            ],
            [
                'slug' => 'home-loan-sanction-process-step-by-step-guide',
                'cat' => 'loan-guides',
                'title' => 'Home Loan Sanction Process in India: Complete Step-by-Step Guide',
                'excerpt' => 'Demystifying the home loan journey from application submission, property legal verification, technical evaluation to final disbursal.',
                'content' => '
                    <p class="lead text-lg font-medium text-slate-700 mb-6">Buying your dream home is one of life\'s biggest milestones. Understanding the home loan approval workflow ensures you avoid unexpected delays and legal hurdles.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">Phase 1: Financial Eligibility & In-Principle Sanction</h2>
                    <p class="mb-4">Submit your income documents (salary slips, Form 16, 6 months bank statement) to obtain an In-Principle Sanction Letter. This letter confirms the maximum loan amount the bank is willing to lend based on your income and CIBIL score.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">Phase 2: Legal & Technical Property Evaluation</h2>
                    <p class="mb-4">Once you select a property, the bank panel lawyer verifies the title chain, NOCs, and approved building blueprints. Concurrently, an empaneled engineer conducts a physical technical valuation to determine market worth.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">Phase 3: Formal Sanction & Agreement Execution</h2>
                    <p class="mb-4">After clean legal and technical clearance, the formal Sanction Letter detailing interest rate, tenure, and EMI is issued. You execute the loan agreement and deposit original property title deeds with the bank.</p>
                '
            ],
            [
                'slug' => 'credit-card-emi-vs-personal-loan-which-is-cheaper',
                'cat' => 'credit-card-guides',
                'title' => 'Credit Card EMI vs Personal Loan: Which Financial Option Costs Less?',
                'excerpt' => 'An in-depth mathematical comparison of merchant credit card EMI schemes versus standard personal loans for big purchases.',
                'content' => '
                    <p class="lead text-lg font-medium text-slate-700 mb-6">When making a major purchase like electronics, home appliances, or travel bookings, consumers often face the dilemma: Should you convert the transaction into Credit Card EMI or take a Personal Loan?</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">Interest Rates Comparison</h2>
                    <p class="mb-4">Personal loans offered to salaried professionals on FINDEAL start around 10.49% to 14.00% p.a. On the other hand, non-subsidized credit card post-purchase EMI conversions typically carry interest rates ranging from 16.00% to 24.00% p.a., plus 18% GST on monthly interest charges.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">No-Cost EMI Reality Check</h2>
                    <p class="mb-4">While "No-Cost EMI" options sponsored by merchants subsidize the interest amount upfront via discount cashback, beware of processing fees (ranging from ₹199 to ₹999) and 18% GST applied to the interest component on every monthly credit card statement.</p>
                '
            ],
            [
                'slug' => 'health-insurance-floater-vs-individual-cover',
                'cat' => 'insurance-guides',
                'title' => 'Family Floater vs Individual Health Insurance: How to Choose Right',
                'excerpt' => 'Discover how family floater health insurance policies save premium costs while keeping parents and children protected against medical emergencies.',
                'content' => '
                    <p class="lead text-lg font-medium text-slate-700 mb-6">With rising medical inflation in India, adequate health insurance coverage is non-negotiable. Here is how to decide between a Family Floater policy and separate Individual health plans.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">What is a Family Floater Health Policy?</h2>
                    <p class="mb-4">A Family Floater plan covers your entire family (self, spouse, and dependent children) under a single shared sum insured. If you choose a ₹15 Lakh floater cover, any member can utilize up to ₹15 Lakhs for hospitalization during the policy year.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">When Should You Buy Separate Individual Plans for Parents?</h2>
                    <p class="mb-4">Because family floater premiums are calculated based on the age of the eldest insured member, including senior citizen parents in a young family floater plan sharply inflates total premiums. It is economically wiser to buy separate Senior Citizen Health Insurance for parents aged 60+.</p>
                '
            ],
            [
                'slug' => 'tax-saving-guide-on-home-loan-principal-and-interest',
                'cat' => 'financial-planning',
                'title' => 'Maximize Tax Savings Under Section 24(b) & 80C on Home Loans',
                'excerpt' => 'Learn how home loan borrowers in India can claim tax deductions up to ₹3.5 Lakhs annually on interest and principal repayments.',
                'content' => '
                    <p class="lead text-lg font-medium text-slate-700 mb-6">A home loan is not just a financing instrument—it is also one of the most powerful tax-saving tools under the Indian Income Tax Act.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">Section 24(b): Deduction on Interest Paid (Up to ₹2,00,000)</h2>
                    <p class="mb-4">Under Section 24(b), self-occupied home owners can claim a tax deduction of up to ₹2,00,000 per financial year on the interest portion of their home loan EMI.</p>

                    <h2 class="text-2xl font-black text-slate-900 mt-8 mb-4">Section 80C: Deduction on Principal Repayment (Up to ₹1,50,000)</h2>
                    <p class="mb-4">The principal component of your home loan EMI qualifies for deduction under Section 80C up to a overall limit of ₹1,50,000 along with stamp duty and registration fees paid during the year.</p>
                '
            ]
        ];

        foreach ($articles as $art) {
            $catModel = $cats[$art['cat']] ?? reset($cats);

            Blog::updateOrCreate(['slug' => $art['slug']], [
                'category_id' => $catModel->id,
                'title' => $art['title'],
                'excerpt' => $art['excerpt'],
                'content' => $art['content'],
                'author_id' => $adminUser->id,
                'is_published' => true,
                'published_at' => now()->subDays(rand(1, 30)),
            ]);
        }
    }
}
