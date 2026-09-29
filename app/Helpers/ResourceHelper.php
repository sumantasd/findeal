<?php

namespace App\Helpers;

class ResourceHelper
{
    /**
     * Get resource category definitions.
     */
    public static function getCategories()
    {
        return [
            'financial-guides' => [
                'name' => 'Financial Guides & Articles',
                'slug' => 'financial-guides',
                'icon' => 'book-open',
                'desc' => 'Comprehensive guides on loans, personal finance, interest rate math, and financial planning.',
                'badge' => 'Articles & Guides'
            ],
            'loan-guides' => [
                'name' => 'Loan & EMI Guides',
                'slug' => 'loan-guides',
                'icon' => 'banknote',
                'desc' => 'Learn how to compare loans, reduce EMI burden, negotiate interest rates, and apply hassle-free.',
                'badge' => 'Borrowing Tips'
            ],
            'credit-score-guide' => [
                'name' => 'Credit Score & CIBIL',
                'slug' => 'credit-score-guide',
                'icon' => 'shield-check',
                'desc' => 'Understand credit scores, how CIBIL is calculated, and proven ways to boost your score above 750.',
                'badge' => 'CIBIL Masterclass'
            ],
            'credit-card-guides' => [
                'name' => 'Credit Card Guides',
                'slug' => 'credit-card-guides',
                'icon' => 'credit-card',
                'desc' => 'Maximize cashback, understand reward points, avoid debt traps, and compare lifetime free credit cards.',
                'badge' => 'Card Smart'
            ],
            'insurance-guides' => [
                'name' => 'Insurance Education',
                'slug' => 'insurance-guides',
                'icon' => 'heart-pulse',
                'desc' => 'Demystifying term life insurance, health floater plans, cashless hospitalization, and vehicle claim processes.',
                'badge' => 'Protection'
            ],
            'document-checklist' => [
                'name' => 'Document Checklist Tool',
                'slug' => 'document-checklist',
                'icon' => 'file-check',
                'desc' => 'Complete list of mandatory documents for personal loans, home loans, business loans, and car loans.',
                'badge' => 'Interactive Tool'
            ],
            'glossary' => [
                'name' => 'Financial Glossary',
                'slug' => 'glossary',
                'icon' => 'help-circle',
                'desc' => 'Clear definitions of common banking terms, financial acronyms, interest formulas, and loan jargon.',
                'badge' => 'A to Z Terms'
            ],
            'faqs' => [
                'name' => 'Frequently Asked Questions',
                'slug' => 'faqs',
                'icon' => 'message-square',
                'desc' => 'Quick answers to common questions about eligibility, documentation, CIBIL scores, and disbursals.',
                'badge' => 'Instant Answers'
            ],
        ];
    }

    /**
     * Get document checklist breakdown by loan category.
     */
    public static function getDocumentChecklist()
    {
        return [
            'personal-loan' => [
                'title' => 'Personal Loan Document Checklist',
                'subtitle' => 'Unsecured personal loan application documents for Salaried and Self-Employed applicants.',
                'groups' => [
                    [
                        'name' => 'Identity & Address Proof (KYC)',
                        'icon' => 'user',
                        'items' => [
                            ['label' => 'PAN Card', 'desc' => 'Mandatory primary identity proof for all applicants', 'required' => true],
                            ['label' => 'Aadhaar Card / Passport / Voter ID', 'desc' => 'Valid address proof (matching current residential address)', 'required' => true],
                            ['label' => 'Passport Size Photographs', 'desc' => '2 recent color photographs', 'required' => true],
                            ['label' => 'Utility Bill', 'desc' => 'Electricity, Water, or Gas bill not older than 3 months', 'required' => false],
                        ]
                    ],
                    [
                        'name' => 'Income Proof (Salaried Applicants)',
                        'icon' => 'briefcase',
                        'items' => [
                            ['label' => 'Salary Slips', 'desc' => 'Latest 3 months salary slips bearing employer stamp & seal', 'required' => true],
                            ['label' => 'Form 16', 'desc' => 'Form 16 Part A & B for the last 2 fiscal years', 'required' => true],
                            ['label' => 'Bank Account Statement', 'desc' => '6 months salary account statement showing regular salary credit', 'required' => true],
                            ['label' => 'Company ID Card', 'desc' => 'Official employee identification card or appointment letter', 'required' => true],
                        ]
                    ],
                    [
                        'name' => 'Financial Documents (Self-Employed Applicants)',
                        'icon' => 'building',
                        'items' => [
                            ['label' => 'ITR Returns', 'desc' => 'Acknowledged ITR for last 2 years with Computation of Income', 'required' => true],
                            ['label' => 'Audited Financial Statements', 'desc' => 'Profit & Loss Statement and Balance Sheet verified by CA', 'required' => true],
                            ['label' => 'Current Account Statement', 'desc' => '12 months operational business bank account statement', 'required' => true],
                            ['label' => 'Business Vintage Proof', 'desc' => 'GST Registration, Trade License, or Shop & Establishment Certificate', 'required' => true],
                        ]
                    ]
                ]
            ],
            'home-loan' => [
                'title' => 'Home Loan Document Checklist',
                'subtitle' => 'Comprehensive document checklist for purchase of new property, resale, home construction, or balance transfer.',
                'groups' => [
                    [
                        'name' => 'KYC & Personal Documents',
                        'icon' => 'user',
                        'items' => [
                            ['label' => 'PAN Card & Aadhaar Card', 'desc' => 'Mandatory KYC for main applicant and co-applicants', 'required' => true],
                            ['label' => 'Proof of Residence', 'desc' => 'Aadhaar, Passport, Driving License, or Registered Rent Agreement', 'required' => true],
                            ['label' => 'Passport Size Photos', 'desc' => '3 photos of all applicants and guarantors', 'required' => true],
                        ]
                    ],
                    [
                        'name' => 'Income & Employment Proof',
                        'icon' => 'file-text',
                        'items' => [
                            ['label' => 'Salary Slips / Income Computation', 'desc' => '3 months salary slips or 3 years ITR with CA audited balance sheets', 'required' => true],
                            ['label' => 'Bank Statements', 'desc' => '6 months primary salary or operational account statement', 'required' => true],
                            ['label' => 'Existing Loan Track Record', 'desc' => 'Repayment track record / SOA for any ongoing loans', 'required' => false],
                        ]
                    ],
                    [
                        'name' => 'Property Legal & Technical Documents',
                        'icon' => 'home',
                        'items' => [
                            ['label' => 'Sale Agreement / Agreement to Sell', 'desc' => 'Draft or executed Sale Agreement with builder or seller', 'required' => true],
                            ['label' => 'Allotment Letter & Cost Estimation', 'desc' => 'Official Allotment Letter and payment receipt schedule from builder', 'required' => true],
                            ['label' => 'Approved Building Plan', 'desc' => 'Copy of blueprint approved by municipal corporation / local authority', 'required' => true],
                            ['label' => 'Title Deed Chain', 'desc' => 'Complete chain of title documents for last 13 to 30 years', 'required' => true],
                            ['label' => 'NOC from Builder / Society', 'desc' => 'No Objection Certificate from housing society or developer', 'required' => true],
                        ]
                    ]
                ]
            ],
            'business-loan' => [
                'title' => 'Business & MSME Loan Checklist',
                'subtitle' => 'Required documentation for collateral-free business loans, working capital overdrafts, and machinery loans.',
                'groups' => [
                    [
                        'name' => 'Promoter & Business KYC',
                        'icon' => 'user-check',
                        'items' => [
                            ['label' => 'PAN Card of Promoter & Entity', 'desc' => 'Individual PAN of proprietors/partners + Entity PAN for Companies', 'required' => true],
                            ['label' => 'GST Registration Certificate', 'desc' => 'GSTIN registration copy with 3B filings', 'required' => true],
                            ['label' => 'Udyam MSME Registration', 'desc' => 'Udyam Aadhaar certificate for MSME priority lending benefits', 'required' => false],
                            ['label' => 'Partnership Deed / MOA & AOA', 'desc' => 'Constitutional documents for Partnership firms or Pvt Ltd companies', 'required' => true],
                        ]
                    ],
                    [
                        'name' => 'Financial Statements & Banking',
                        'icon' => 'bar-chart-3',
                        'items' => [
                            ['label' => '12 Months Bank Statements', 'desc' => 'Complete statement of all current and overdraft accounts', 'required' => true],
                            ['label' => '2 Years CA Audited Financials', 'desc' => 'P&L, Balance Sheet, Audit Report, and Schedules', 'required' => true],
                            ['label' => 'GST Returns (GSTR-3B & GSTR-1)', 'desc' => 'Latest 12 months filed GST returns for turnover verification', 'required' => true],
                            ['label' => 'Sanction Letters of Existing Loans', 'desc' => 'Copies of ongoing loan sanction letters and repayment track', 'required' => false],
                        ]
                    ]
                ]
            ],
            'car-loan' => [
                'title' => 'Car & Used Vehicle Loan Checklist',
                'subtitle' => 'Essential documents for new car financing and pre-owned vehicle loan approval.',
                'groups' => [
                    [
                        'name' => 'Applicant KYC & Income',
                        'icon' => 'user',
                        'items' => [
                            ['label' => 'PAN & Address Proof', 'desc' => 'PAN Card, Aadhaar Card, Passport or Voter ID', 'required' => true],
                            ['label' => 'Income Proof', 'desc' => 'Latest 3 months salary slips or 2 years ITR with computation', 'required' => true],
                            ['label' => 'Bank Statement', 'desc' => '6 months bank statement showing income credit', 'required' => true],
                        ]
                    ],
                    [
                        'name' => 'Vehicle Specific Documents',
                        'icon' => 'car',
                        'items' => [
                            ['label' => 'Proforma Invoice (New Car)', 'desc' => 'Official quotation from authorized car dealer', 'required' => true],
                            ['label' => 'RC Copy & Insurance (Used Car)', 'desc' => 'Registration Certificate and valid insurance of pre-owned vehicle', 'required' => true],
                            ['label' => 'Vehicle Valuation Report', 'desc' => 'Valuation certificate by bank authorized evaluator (for used cars)', 'required' => true],
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Get Financial Glossary items.
     */
    public static function getGlossaryTerms()
    {
        return [
            ['term' => 'Amortization', 'cat' => 'Loans', 'def' => 'The process of spreading out a loan into a series of equal monthly payments (EMI) over time, where early payments consist mostly of interest while later payments reduce the principal.'],
            ['term' => 'Annual Percentage Rate (APR)', 'cat' => 'Loans & Cards', 'def' => 'The total annual cost of borrowing money expressed as a percentage, including the nominal interest rate plus processing fees, documentation charges, and administrative expenses.'],
            ['term' => 'Balance Transfer', 'cat' => 'Loans & Cards', 'def' => 'Transferring an outstanding loan or credit card balance from one lender to another in order to secure a lower interest rate, reduce EMI, or extend repayment tenure.'],
            ['term' => 'CIBIL Score', 'cat' => 'Credit', 'def' => 'A 3-digit numerical score ranging from 300 to 900 calculated by TransUnion CIBIL that summarizes an individual credit history and repayment reliability in India.'],
            ['term' => 'Collateral', 'cat' => 'Loans', 'def' => 'An asset such as residential property, commercial real estate, gold, or fixed deposits pledged by a borrower to a lender to secure a loan.'],
            ['term' => 'Credit Utilization Ratio (CUR)', 'cat' => 'Credit Cards', 'def' => 'The percentage of your total available revolving credit line that you are currently using. Maintaining CUR below 30% helps improve your credit score.'],
            ['term' => 'Debt-to-Income (DTI) Ratio', 'cat' => 'Planning', 'def' => 'The percentage of your gross monthly income that goes towards servicing existing debt obligations, including credit card minimums and EMI payments.'],
            ['term' => 'Equated Monthly Installment (EMI)', 'cat' => 'Loans', 'def' => 'A fixed monetary amount paid by a borrower to a financial institution on a specific calendar date every month until the loan is fully repaid.'],
            ['term' => 'FOIR (Fixed Obligation to Income Ratio)', 'cat' => 'Planning', 'def' => 'A key financial metric used by Indian banks to evaluate a borrower loan eligibility by capping total monthly EMI obligations between 40% and 60% of net monthly income.'],
            ['term' => 'Foreclosure', 'cat' => 'Loans', 'def' => 'Repaying the entire remaining principal balance of a loan before the scheduled maturity date. RBI mandates zero foreclosure charges on floating-rate individual loans.'],
            ['term' => 'Grace Period', 'cat' => 'Credit Cards', 'def' => 'The interest-free window (usually 20 to 50 days) between a credit card transaction date and the bill payment due date during which no interest is charged if paid in full.'],
            ['term' => 'LTV (Loan-to-Value) Ratio', 'cat' => 'Loans', 'def' => 'The financial ratio of a loan amount relative to the appraised value of the collateral property or vehicle. RBI caps Home Loan LTV between 75% and 90%.'],
            ['term' => 'Prepayment', 'cat' => 'Loans', 'def' => 'Making an advance partial payment towards your loan principal to reduce total interest costs, lower your future monthly EMI, or shorten the loan tenure.'],
            ['term' => 'Processing Fee', 'cat' => 'Loans', 'def' => 'A one-time administrative fee levied by banks and NBFCs to process and evaluate a loan application, typically ranging from 0.50% to 2.50% of the loan amount.'],
            ['term' => 'Reducing Balance Rate', 'cat' => 'Interest', 'def' => 'An interest calculation method where interest is charged only on the outstanding principal balance at the beginning of each month, rather than the original loan amount.'],
            ['term' => 'Subvention Scheme', 'cat' => 'Home Loans', 'def' => 'A tripartite arrangement where a property developer or manufacturer pays the loan interest on behalf of the borrower for a specified initial period.'],
            ['term' => 'Tenure', 'cat' => 'Loans', 'def' => 'The total duration or time period agreed upon between borrower and lender for complete repayment of a loan.'],
            ['term' => 'Yield', 'cat' => 'Investments', 'def' => 'The annual earnings generated by an investment expressed as a percentage of the total invested amount.']
        ];
    }
}
