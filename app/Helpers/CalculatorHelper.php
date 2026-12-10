<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class CalculatorHelper
{
    /**
     * List all available calculators categorized for the hub.
     */
    public static function allCalculators(): array
    {
        return [
            // Loan EMI Calculators
            ['slug' => 'personal-loan-emi', 'name' => 'Salaried Personal Loan EMI Calculator', 'category' => 'Loan EMI Calculators', 'category_slug' => 'loan-emi', 'icon' => 'wallet', 'desc' => 'Calculate monthly EMIs, total interest outgo, and repayment schedule for salaried personal loans.'],
            ['slug' => 'home-loan-emi', 'name' => 'Home Loan EMI Calculator', 'category' => 'Loan EMI Calculators', 'category_slug' => 'loan-emi', 'icon' => 'home', 'desc' => 'Estimate monthly EMIs and interest breakdown for long-term home loans up to 30 years.'],
            ['slug' => 'business-loan-emi', 'name' => 'Business Loan EMI Calculator', 'category' => 'Loan EMI Calculators', 'category_slug' => 'loan-emi', 'icon' => 'briefcase', 'desc' => 'Plan commercial borrowing and monthly cash flow EMIs for SME business expansion.'],
            ['slug' => 'commercial-loan-emi', 'name' => 'Commercial Loan EMI Calculator', 'category' => 'Loan EMI Calculators', 'category_slug' => 'loan-emi', 'icon' => 'building-2', 'desc' => 'Calculate monthly payments for commercial property purchase and corporate debt.'],
            ['slug' => 'car-loan-emi', 'name' => 'Car Loan EMI Calculator', 'category' => 'Loan EMI Calculators', 'category_slug' => 'loan-emi', 'icon' => 'car', 'desc' => 'Compute monthly EMIs and total interest for new car automobile financing.'],
            ['slug' => 'used-car-loan-emi', 'name' => 'Used Car Loan EMI Calculator', 'category' => 'Loan EMI Calculators', 'category_slug' => 'loan-emi', 'icon' => 'car', 'desc' => 'Estimate monthly payments and loan terms for certified pre-owned vehicles.'],
            ['slug' => 'education-loan-emi', 'name' => 'Education Loan EMI Calculator', 'category' => 'Loan EMI Calculators', 'category_slug' => 'loan-emi', 'icon' => 'graduation-cap', 'desc' => 'Plan post-moratorium student loan repayment EMIs for domestic & overseas studies.'],
            ['slug' => 'gold-loan-emi', 'name' => 'Gold Loan EMI Calculator', 'category' => 'Loan EMI Calculators', 'category_slug' => 'loan-emi', 'icon' => 'coins', 'desc' => 'Calculate bullet interest payments and monthly EMIs against pledged gold jewelry.'],
            ['slug' => 'lap-emi', 'name' => 'Loan Against Property EMI', 'category' => 'Loan EMI Calculators', 'category_slug' => 'loan-emi', 'icon' => 'landmark', 'desc' => 'Calculate monthly EMIs for high-ticket mortgage loans secured by property equity.'],
            ['slug' => 'two-wheeler-emi', 'name' => 'Two-Wheeler EMI Calculator', 'category' => 'Loan EMI Calculators', 'category_slug' => 'loan-emi', 'icon' => 'bike', 'desc' => 'Estimate pocket-friendly monthly EMIs for commuter bikes, scooters, and electric two-wheelers.'],

            // Eligibility & Planning
            ['slug' => 'loan-eligibility', 'name' => 'Loan Eligibility Calculator', 'category' => 'Eligibility & Planning', 'category_slug' => 'eligibility-planning', 'icon' => 'check-circle-2', 'desc' => 'Estimate your maximum borrowing limit based on net monthly salary and existing EMIs.'],
            ['slug' => 'loan-affordability', 'name' => 'Loan Affordability Calculator', 'category' => 'Eligibility & Planning', 'category_slug' => 'eligibility-planning', 'icon' => 'piggy-bank', 'desc' => 'Determine safe borrowing limits after accounting for monthly living expenses.'],
            ['slug' => 'debt-to-income', 'name' => 'Debt-to-Income (DTI) Ratio', 'category' => 'Eligibility & Planning', 'category_slug' => 'eligibility-planning', 'icon' => 'scale', 'desc' => 'Evaluate your financial health and debt risk percentage before applying for new credit.'],
            ['slug' => 'loan-prepayment', 'name' => 'Loan Prepayment Calculator', 'category' => 'Eligibility & Planning', 'category_slug' => 'eligibility-planning', 'icon' => 'trending-down', 'desc' => 'Calculate total interest saved and tenure reduction by making lump sum loan prepayments.'],
            ['slug' => 'balance-transfer', 'name' => 'Balance Transfer Calculator', 'category' => 'Eligibility & Planning', 'category_slug' => 'eligibility-planning', 'icon' => 'refresh-cw', 'desc' => 'Evaluate total net financial savings when switching an existing high-rate loan to a lower rate bank.'],

            // Credit Card & Interest
            ['slug' => 'credit-card-emi', 'name' => 'Credit Card EMI Calculator', 'category' => 'Credit Card & Interest', 'category_slug' => 'credit-card-interest', 'icon' => 'credit-card', 'desc' => 'Calculate monthly EMIs and processing charges when converting retail purchases into card EMIs.'],
            ['slug' => 'credit-card-payoff', 'name' => 'Credit Card Payoff Calculator', 'category' => 'Credit Card & Interest', 'category_slug' => 'credit-card-interest', 'icon' => 'layers', 'desc' => 'Determine time and interest cost to clear credit card revolving debt using fixed monthly plans.'],
            ['slug' => 'simple-interest', 'name' => 'Simple Interest Calculator', 'category' => 'Credit Card & Interest', 'category_slug' => 'credit-card-interest', 'icon' => 'percent', 'desc' => 'Calculate straightforward interest earnings or borrowing costs over a fixed time period.'],
            ['slug' => 'compound-interest', 'name' => 'Compound Interest Calculator', 'category' => 'Credit Card & Interest', 'category_slug' => 'credit-card-interest', 'icon' => 'award', 'desc' => 'Compute compound interest growth on investments compounded monthly, quarterly, or annually.']
        ];
    }

    /**
     * Get metadata for a specific calculator type.
     */
    public static function getCalculatorMeta(string $type = null): array
    {
        $all = self::allCalculators();
        $slug = $type ? Str::slug($type) : 'hub';

        $found = null;
        foreach ($all as $c) {
            if ($c['slug'] === $slug) {
                $found = $c;
                break;
            }
        }

        if (!$found) {
            // Default or fallback to Salaried Personal Loan EMI
            $found = [
                'slug' => 'personal-loan-emi',
                'name' => 'Salaried Personal Loan EMI Calculator',
                'category' => 'Loan EMI Calculators',
                'category_slug' => 'loan-emi',
                'icon' => 'wallet',
                'desc' => 'Calculate monthly EMIs, total interest outgo, and repayment schedule for salaried personal loans.'
            ];
        }

        $metaData = self::customMeta();
        $custom = $metaData[$found['slug']] ?? self::defaultMeta($found);

        return array_merge($found, $custom);
    }

    private static function defaultMeta(array $item): array
    {
        return [
            'h1_title' => $item['name'],
            'intro_text' => "Estimate your monthly instalments, total interest payable, and overall repayment schedule using FINDEAL's interactive {$item['name']}.",
            'highlights' => [
                'Instant real-time calculations with synchronized sliders',
                'Complete breakdown of Principal vs Interest outgo',
                'Full Amortization schedule breakdown for clear planning',
                '100% free tool with zero registration required'
            ],
            'formula_title' => 'Monthly Reducing-Balance EMI Formula',
            'formula_tex' => 'EMI = \frac{P \times r \times (1+r)^n}{(1+r)^n - 1}',
            'formula_desc' => 'Where P = Principal Loan Amount, r = Monthly Interest Rate (Annual Rate / 12 / 100), and n = Loan Tenure in Months.',
            'worked_example' => [
                'P' => '₹5,00,000',
                'rate' => '10.5% p.a.',
                'tenure' => '36 Months (3 Years)',
                'emi' => '₹16,253',
                'interest' => '₹85,108',
                'total' => '₹5,85,108'
            ],
            'related_slugs' => ['home-loan-emi', 'business-loan-emi', 'loan-eligibility', 'debt-to-income'],
            'faqs' => [
                [
                    'q' => "How is monthly EMI calculated in the {$item['name']}?",
                    'a' => "The calculator uses the standard monthly reducing-balance formula: EMI = [P x r x (1+r)^n] / [(1+r)^n - 1], where P is the principal amount, r is monthly rate, and n is total tenure in months."
                ],
                [
                    'q' => "Does changing loan tenure affect my total interest payout?",
                    'a' => "Yes, choosing a longer tenure reduces your monthly EMI amount but increases the overall interest paid over the life of the loan. Shorter tenures incur higher monthly EMIs but save significant total interest."
                ],
                [
                    'q' => "Are calculator results exact bank quotations?",
                    'a' => "Calculator results provide mathematical estimates for financial planning. Actual bank quotes may vary slightly based on exact processing fees, GST, pre-EMI charges, or credit risk evaluation."
                ]
            ]
        ];
    }

    private static function customMeta(): array
    {
        return [
            'personal-loan-emi' => [
                'h1_title' => 'Salaried Personal Loan EMI Calculator',
                'intro_text' => 'Calculate your monthly EMI, total interest payable, and amortization schedule for salaried personal loans across top Indian banks.',
                'highlights' => [
                    'Instant real-time calculations for salaried personal loans up to ₹50 Lakhs',
                    'Clear Principal vs Interest breakdown for smart budget planning',
                    'Evaluate short vs long tenure impacts on total interest outgo',
                    '100% free online calculator with zero registration required'
                ],
                'formula_title' => 'Salaried Personal Loan EMI Calculation Formula',
                'formula_tex' => 'EMI = \frac{P \times r \times (1+r)^n}{(1+r)^n - 1}',
                'formula_desc' => 'P = Principal Amount, r = Monthly Interest Rate (Annual Rate / 12 / 100), n = Tenure in Months.',
                'worked_example' => [
                    'P' => '₹5,00,000',
                    'rate' => '10.50% p.a.',
                    'tenure' => '36 Months',
                    'emi' => '₹16,253',
                    'interest' => '₹85,108',
                    'total' => '₹5,85,108'
                ],
                'related_slugs' => ['home-loan-emi', 'business-loan-emi', 'loan-eligibility', 'debt-to-income'],
                'faqs' => [
                    [
                        'q' => 'How does interest rate affect my Salaried Personal Loan EMI?',
                        'a' => 'Even a 1% reduction in interest rate reduces your monthly EMI and saves thousands in total interest over a 3 to 5 year tenure.'
                    ],
                    [
                        'q' => 'Can I prepay my salaried personal loan to reduce EMI?',
                        'a' => 'Yes, making partial prepayments reduces your outstanding principal balance, allowing you to either lower your monthly EMI or shorten your loan tenure.'
                    ]
                ]
            ],

            'home-loan-emi' => [
                'h1_title' => 'Home Loan EMI Calculator',
                'intro_text' => 'Estimate monthly EMIs, total interest payable, and annual tax benefits for long-term home loans up to 30 years.',
                'highlights' => [
                    'Calculate EMIs for home loans up to 30 years (360 months)',
                    'Visualize long-term principal repayment vs interest outgo',
                    'Evaluate annual tax saving benefits under Sec 80C & Sec 24(b)',
                    'Compare repo-linked interest rates starting from 8.50% p.a.'
                ],
                'formula_title' => 'Home Loan Reducing-Balance EMI Formula',
                'formula_tex' => 'EMI = \frac{P \times r \times (1+r)^n}{(1+r)^n - 1}',
                'formula_desc' => 'Where P = Home Loan Principal, r = Monthly Rate (Annual Rate / 12 / 100), n = Tenure in Months.',
                'worked_example' => [
                    'P' => '₹35,00,000',
                    'rate' => '8.50% p.a.',
                    'tenure' => '240 Months (20 Years)',
                    'emi' => '₹30,374',
                    'interest' => '₹37,89,760',
                    'total' => '₹72,89,760'
                ],
                'related_slugs' => ['lap-emi', 'loan-eligibility', 'loan-prepayment', 'balance-transfer'],
                'faqs' => [
                    [
                        'q' => 'Why is total interest higher than principal in 20-year home loans?',
                        'a' => 'Due to compound interest compounding over 20 to 30 years, interest outgo can exceed the principal. Prepaying extra EMIs annually significantly reduces total interest.'
                    ],
                    [
                        'q' => 'How do tax deductions affect home loan cost?',
                        'a' => 'Home loan principal repayment is deductible up to ₹1.5 Lakhs under Sec 80C, while interest paid is deductible up to ₹2 Lakhs under Sec 24(b), lowering effective borrowing costs.'
                    ]
                ]
            ],

            'business-loan-emi' => [
                'h1_title' => 'Business Loan EMI Calculator',
                'intro_text' => 'Calculate monthly EMIs, interest costs, and cash flow projections for collateral-free business expansion loans.',
                'highlights' => [
                    'Calculate business loan EMIs for tenures up to 5 years',
                    'Align monthly EMI dates with your enterprise revenue cycles',
                    'Evaluate tax-deductible interest expenses for commercial P&L',
                    'Compare competitive rates from 30+ MSME business lenders'
                ],
                'formula_title' => 'Business Loan EMI Formula',
                'formula_tex' => 'EMI = \frac{P \times r \times (1+r)^n}{(1+r)^n - 1}',
                'formula_desc' => 'P = Business Loan Amount, r = Monthly Interest Rate, n = Tenure in Months.',
                'worked_example' => [
                    'P' => '₹15,00,000',
                    'rate' => '12.00% p.a.',
                    'tenure' => '48 Months (4 Years)',
                    'emi' => '₹39,501',
                    'interest' => '₹3,96,048',
                    'total' => '₹18,96,048'
                ],
                'related_slugs' => ['commercial-loan-emi', 'personal-loan-emi', 'loan-eligibility', 'debt-to-income'],
                'faqs' => [
                    [
                        'q' => 'Is business loan interest tax deductible?',
                        'a' => 'Yes, 100% of interest paid on business loans is a tax-deductible operational expense in your company P&L filing.'
                    ]
                ]
            ],

            'loan-eligibility' => [
                'h1_title' => 'Loan Eligibility Calculator',
                'intro_text' => 'Calculate your maximum borrowing limit and eligible loan amount based on net monthly salary and existing EMI debts.',
                'highlights' => [
                    'Estimate maximum loan sanction amount based on FOIR rules',
                    'Factor in net salary, monthly bonus, and existing EMIs',
                    'Discover how clearing credit cards increases borrowing power',
                    'Real-time updates as you adjust monthly income sliders'
                ],
                'formula_title' => 'Fixed Obligation to Income Ratio (FOIR)',
                'formula_tex' => 'Max Eligible EMI = (Net Monthly Income \times FOIR\%) - Existing EMIs',
                'formula_desc' => 'Banks typically allow 50% to 60% of net monthly income toward total combined EMI obligations.',
                'worked_example' => [
                    'P' => '₹75,000 Monthly Salary',
                    'rate' => 'Existing EMI: ₹10,000',
                    'tenure' => 'Allowed FOIR: 50%',
                    'emi' => 'Max EMI: ₹27,500',
                    'interest' => 'Tenure: 5 Years @ 9.5%',
                    'total' => 'Eligible Loan: ₹13,05,420'
                ],
                'related_slugs' => ['loan-affordability', 'debt-to-income', 'personal-loan-emi', 'home-loan-emi'],
                'faqs' => [
                    [
                        'q' => 'What is FOIR in loan eligibility calculation?',
                        'a' => 'FOIR stands for Fixed Obligation to Income Ratio. It represents the maximum percentage of your monthly income that banks allow for total loan EMI payments (typically 50%).'
                    ]
                ]
            ],

            'debt-to-income' => [
                'h1_title' => 'Debt-to-Income (DTI) Ratio Calculator',
                'intro_text' => 'Evaluate your financial health and debt risk percentage before applying for new loans or credit cards.',
                'highlights' => [
                    'Calculate your exact DTI ratio percentage instantly',
                    'Understand lender risk thresholds (36% ideal, >50% high risk)',
                    'Discover steps to improve your creditworthiness',
                    'Zero registration required — 100% confidential'
                ],
                'formula_title' => 'Debt-to-Income Ratio Formula',
                'formula_tex' => 'DTI\% = \frac{\text{Total Monthly Debt Payments}}{\text{Gross Monthly Income}} \times 100',
                'formula_desc' => 'DTI compares your total monthly debt obligations against your gross monthly income.',
                'worked_example' => [
                    'P' => '₹75,000 Monthly Income',
                    'rate' => 'Existing Debt: ₹22,500',
                    'tenure' => 'DTI Ratio',
                    'emi' => '30% (Healthy Risk)',
                    'interest' => 'Safe Limit: <36%',
                    'total' => 'Status: Strong Approval Chance'
                ],
                'related_slugs' => ['loan-eligibility', 'loan-affordability', 'loan-prepayment', 'balance-transfer'],
                'faqs' => [
                    [
                        'q' => 'What is considered a good Debt-to-Income ratio?',
                        'a' => 'A DTI ratio below 36% is considered healthy and ideal for loan approvals. A DTI above 50% indicates high financial stress and may result in loan rejection.'
                    ]
                ]
            ],

            'loan-prepayment' => [
                'h1_title' => 'Loan Prepayment Calculator',
                'intro_text' => 'Calculate total interest saved and loan tenure reduction achieved by making lump sum loan prepayments.',
                'highlights' => [
                    'Calculate exact interest savings from one-time lump sum prepayments',
                    'Visualize how prepaying early in the tenure yields maximum savings',
                    'Compare tenure reduction vs EMI reduction benefits',
                    'Works for home loans, personal loans, and business loans'
                ],
                'formula_title' => 'Prepayment Interest Savings Formula',
                'formula_tex' => '\text{Savings} = \text{Original Total Interest} - \text{Revised Total Interest After Prepayment}',
                'formula_desc' => 'Prepaying principal directly reduces the outstanding balance on which future monthly interest is calculated.',
                'worked_example' => [
                    'P' => '₹15,00,000 Balance',
                    'rate' => '10.5% Rate (10 Yrs Left)',
                    'tenure' => 'Prepayment: ₹2,00,000',
                    'emi' => 'Original Interest: ₹9,28,450',
                    'interest' => 'New Interest: ₹6,84,310',
                    'total' => 'Net Savings: ₹2,44,140'
                ],
                'related_slugs' => ['balance-transfer', 'home-loan-emi', 'personal-loan-emi', 'loan-affordability'],
                'faqs' => [
                    [
                        'q' => 'Is there any penalty for prepaying loans in India?',
                        'a' => 'Under RBI guidelines, banks cannot charge foreclosure or prepayment penalties on floating-rate home loans and personal loans for individual borrowers.'
                    ]
                ]
            ],

            'balance-transfer' => [
                'h1_title' => 'Balance Transfer Calculator',
                'intro_text' => 'Evaluate total net financial savings when switching your existing high-rate loan to a lower interest bank.',
                'highlights' => [
                    'Calculate net interest savings after deducting processing fees',
                    'Compare old EMI vs new lower monthly EMI instantly',
                    'Evaluate top balance transfer offers from leading banks',
                    'Real-time savings calculation across loan tenures'
                ],
                'formula_title' => 'Net Balance Transfer Savings Formula',
                'formula_tex' => '\text{Net Savings} = \text{Old Total Remaining Cost} - (\text{New Total Cost} + \text{Processing Fees})',
                'formula_desc' => 'Considers remaining loan balance, new interest rate, processing fee, and remaining tenure.',
                'worked_example' => [
                    'P' => '₹20,00,000 Balance',
                    'rate' => 'Old Rate: 11.5% -> New: 8.75%',
                    'tenure' => 'Tenure: 10 Years Left',
                    'emi' => 'Old Cost: ₹33,26,000',
                    'interest' => 'New Cost: ₹28,90,000 + ₹5,000 Fee',
                    'total' => 'Net Savings: ₹4,31,000'
                ],
                'related_slugs' => ['home-loan-emi', 'loan-prepayment', 'personal-loan-emi', 'debt-to-income'],
                'faqs' => [
                    [
                        'q' => 'When is a loan balance transfer beneficial?',
                        'a' => 'A balance transfer is highly beneficial when the new interest rate is at least 0.50% to 1.00% lower and you have more than 3 to 5 years of tenure remaining.'
                    ]
                ]
            ],

            'compound-interest' => [
                'h1_title' => 'Compound Interest Calculator',
                'intro_text' => 'Compute compound interest growth on investments compounded monthly, quarterly, or annually over time.',
                'highlights' => [
                    'Calculate compound growth for FD, RD, and wealth investments',
                    'Select compounding frequency (Monthly, Quarterly, Annually)',
                    'Visualize wealth accumulation over 1 to 30 years',
                    'Compare simple interest vs compounding returns'
                ],
                'formula_title' => 'Compound Interest Formula',
                'formula_tex' => 'A = P \left(1 + \frac{r}{n}\right)^{n t}',
                'formula_desc' => 'A = Final Amount, P = Initial Principal, r = Annual Interest Rate, n = Compounding Frequency, t = Time in Years.',
                'worked_example' => [
                    'P' => '₹1,00,000 Principal',
                    'rate' => '9.0% Annual Rate',
                    'tenure' => '5 Years (Quarterly Compounding)',
                    'emi' => 'Maturity Amount: ₹1,56,051',
                    'interest' => 'Compound Interest: ₹56,051',
                    'total' => 'Return: 56.05%'
                ],
                'related_slugs' => ['simple-interest', 'credit-card-emi', 'savings-protection', 'calculators'],
                'faqs' => [
                    [
                        'q' => 'What is the power of compounding in wealth creation?',
                        'a' => 'Compounding earns interest on both your initial principal and accumulated interest from previous periods, causing wealth to grow exponentially over long tenures.'
                    ]
                ]
            ]
        ];
    }
}
