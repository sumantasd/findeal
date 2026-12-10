<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class LoanSeoHelper
{
    /**
     * Get rich, category-specific SEO content for any loan slug or category name.
     */
    public static function getLoanSeoData(string $slug, string $name = null): array
    {
        $slug = Str::slug($slug);
        $name = $name ?? Str::title(str_replace('-', ' ', $slug));

        $data = self::allLoanData();

        if (isset($data[$slug])) {
            return $data[$slug];
        }

        // Dynamic fallback for any unlisted loan type
        return [
            'category_label' => strtoupper($name) . ' FINANCING',
            'heading_prefix' => 'Explore Top ',
            'heading_highlight' => $name,
            'heading_suffix' => ' Offers & Schemes',
            'category_description' => "Compare competitive interest rates, flexible tenure options, and quick disbursal procedures for {$name} on FINDEAL.",
            'highlights' => [
                'Instant digital approval & minimal paperwork',
                'Competitive interest rates from top partner banks',
                'Flexible tenure options customized for your budget',
                '100% transparent process with zero hidden charges'
            ],
            'h2_title' => "Complete Guide to {$name} in India",
            'intro_paragraphs' => [
                "A {$name} is a targeted financial product designed to help individuals and businesses meet specific financial requirements efficiently. Whether you need immediate cash flow or long-term funding, FINDEAL connects you with premier lended schemes in India.",
                "With streamlined digital application procedures and transparent evaluation criteria, getting approved for a {$name} has never been more seamless. Explore flexible interest rates, customized EMI options, and instant eligibility verification."
            ],
            'who_should_apply' => [
                'title' => "Who Can Apply for a {$name}?",
                'content' => "Eligible applicants include salaried employees, self-employed professionals, business entities, and individuals meeting the lender's minimum age and income criteria. A healthy credit score (650+) significantly enhances approval chances and interest rate offers."
            ],
            'key_purposes' => [
                'title' => "Key Purposes & Strategic Uses",
                'items' => [
                    "Fulfilling immediate capital requirements without liquidating assets.",
                    "Managing planned personal or business expenditures effectively.",
                    "Structuring predictable monthly repayments aligned with cash inflows.",
                    "Leveraging competitive market rates across multiple lending partners."
                ]
            ],
            'repayment_guidance' => [
                'title' => 'Smart Repayment & EMI Planning',
                'content' => "Before applying for a {$name}, use the FINDEAL EMI calculator to evaluate your monthly obligations. Choose a tenure that strikes an optimal balance between manageable monthly installments and overall interest payout."
            ],
            'snapshot_stats' => [
                'max_amount' => 'Up to ₹5 Crores',
                'interest_range' => 'From 8.50% p.a.',
                'tenure_range' => '12 to 84 Months',
                'cibil_score' => '650+ Recommended',
                'disbursal_time' => '24 - 48 Hours'
            ],
            'bottom_features_title' => "Common Uses & Financial Purpose for {$name}",
            'bottom_features' => [
                ['title' => 'Immediate Capital', 'desc' => 'Fulfill urgent financial obligations with fast digital disbursal.', 'icon' => 'zap'],
                ['title' => 'Flexible Tenure', 'desc' => 'Select repayment terms suited to your cash flow.', 'icon' => 'calendar'],
                ['title' => 'Competitive Rates', 'desc' => 'Access attractive interest rates from leading lenders.', 'icon' => 'percent'],
                ['title' => 'Minimal Documentation', 'desc' => 'Hassle-free digital KYC and quick document verification.', 'icon' => 'file-text'],
                ['title' => 'Zero Hidden Fees', 'desc' => 'Complete transparency on processing charges.', 'icon' => 'shield-check'],
                ['title' => 'Pre-Approved Offers', 'desc' => 'Unlock exclusive pre-screened rates based on credit profile.', 'icon' => 'sparkles'],
            ]
        ];
    }

    private static function allLoanData(): array
    {
        return [
            // 1. SALARIED PERSONAL LOAN
            'personal-loan' => [
                'category_label' => 'PERSONAL FINANCE SOLUTIONS',
                'heading_prefix' => 'Understand Your ',
                'heading_highlight' => 'Salaried Personal Loan',
                'heading_suffix' => ' Choices & Schemes',
                'category_description' => 'Unsecured salaried personal loans with instant online approval, zero collateral requirements, and flexible tenure for all personal financial needs.',
                'highlights' => [
                    'Unsecured loan up to ₹50 Lakhs with zero collateral required',
                    'Instant digital disbursal directly into your bank account',
                    'Flexible repayment tenure ranging from 12 to 72 months',
                    'Competitive interest rates starting from 10.50% p.a.'
                ],
                'h2_title' => 'Complete Guide to Salaried Personal Loans in India',
                'intro_paragraphs' => [
                    'A Salaried Personal Loan is a multi-purpose unsecured credit facility offered by banks and non-banking financial companies (NBFCs) without requiring collateral or asset pledge. It provides immediate liquidity for unexpected emergencies or planned life milestones.',
                    'With FINDEAL, salaried borrowers can compare personalized offers from top Indian banks like HDFC, ICICI, SBI, and Axis Bank. Our digital paperless process ensures hassle-free verification and swift loan sanctioning within hours.'
                ],
                'who_should_apply' => [
                    'title' => 'Who Should Consider a Salaried Personal Loan?',
                    'content' => 'Salaried employees in private or public sector firms with a stable income history and CIBIL score of 700 or above are ideal candidates for quick salaried personal loan approvals.'
                ],
                'key_purposes' => [
                    'title' => 'Common Use Cases & Benefits',
                    'items' => [
                        'Medical Emergency Expenses & Health Treatment Costs',
                        'Wedding Celebrations, Jewelry & Event Operations',
                        'Home Renovation, Interior Styling & Smart Upgrades',
                        'Debt Consolidation of High-Interest Credit Cards'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Smart Repayment & EMI Optimization',
                    'content' => 'Always choose an EMI that does not exceed 30-40% of your net monthly take-home income. Utilizing FINDEAL’s online EMI calculator helps you compare short vs long tenure impacts on total interest outgo.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹50 Lakhs',
                    'interest_range' => 'From 10.50% p.a.',
                    'tenure_range' => '12 to 72 Months',
                    'cibil_score' => '700+ Ideal',
                    'disbursal_time' => 'Same Day Disbursal'
                ],
                'bottom_features_title' => 'Popular Uses of Salaried Personal Loans',
                'bottom_features' => [
                    ['title' => 'Medical Expenses', 'desc' => 'Cover urgent hospitalization and medical treatments instantly.', 'icon' => 'heart-pulse'],
                    ['title' => 'Wedding Expenses', 'desc' => 'Fund venue, catering, and attire without liquidating savings.', 'icon' => 'sparkles'],
                    ['title' => 'Home Renovation', 'desc' => 'Upgrade furniture, interiors, and home appliances hassle-free.', 'icon' => 'home'],
                    ['title' => 'Higher Education', 'desc' => 'Pay course fees and skill certification programs on time.', 'icon' => 'graduation-cap'],
                    ['title' => 'Vacation & Travel', 'desc' => 'Finance domestic and international holiday trips smoothly.', 'icon' => 'plane'],
                    ['title' => 'Debt Consolidation', 'desc' => 'Combine multiple debts into one low-interest monthly EMI.', 'icon' => 'layers'],
                ]
            ],

            // 2. BUSINESS LOAN
            'business-loan' => [
                'category_label' => 'BUSINESS FINANCING',
                'heading_prefix' => 'Explore ',
                'heading_highlight' => 'Business Loan',
                'heading_suffix' => ' Options & Capital Growth',
                'category_description' => 'Customized business loans for MSMEs, startups, and established enterprises to expand operations, buy inventory, or boost working capital.',
                'highlights' => [
                    'Collateral-free business loans up to ₹1 Crore for SMEs',
                    'Structured working capital & term loan solutions',
                    'Flexible tenure up to 5 years with easy daily/monthly EMIs',
                    'Tax benefits on interest paid for business operations'
                ],
                'h2_title' => 'Unlocking Enterprise Growth with Business Financing',
                'intro_paragraphs' => [
                    'A Business Loan provides capital funding to sole proprietorships, partnerships, private limited companies, and MSMEs. Whether you are expanding a retail chain, purchasing industrial machinery, or managing cash flow gaps, timely credit is vital.',
                    'FINDEAL simplifies commercial borrowing by offering access to customized collateral-free and collateral-backed credit limits from over 30 leading financial institutions in India.'
                ],
                'who_should_apply' => [
                    'title' => 'Who Can Benefit From Business Credit?',
                    'content' => 'Business entities with at least 1-2 years of operational track record, positive net worth, and audited GST returns qualify easily. Self-employed professionals and manufacturers can leverage specialized enterprise credit lines.'
                ],
                'key_purposes' => [
                    'title' => 'Strategic Business Capital Uses',
                    'items' => [
                        'Working Capital Management & Payroll Buffer',
                        'Business Expansion, New Branch or Outlet Launch',
                        'Machinery & Commercial Equipment Upgrades',
                        'Bulk Inventory & Raw Material Purchase'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Cash Flow Planning & Repayment',
                    'content' => 'Match your loan tenure with your business revenue cycle. For seasonal businesses, flexible overdraft facilities or structured EMI plans ensure liquidity is preserved during off-peak cycles.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹2 Crores',
                    'interest_range' => 'From 12.00% p.a.',
                    'tenure_range' => '12 to 60 Months',
                    'cibil_score' => '680+ Business/Individual',
                    'disbursal_time' => '48 Hours Approval'
                ],
                'bottom_features_title' => 'Key Applications of Business Loans',
                'bottom_features' => [
                    ['title' => 'Working Capital', 'desc' => 'Manage day-to-day operational cash flow and vendor payments.', 'icon' => 'briefcase'],
                    ['title' => 'Business Expansion', 'desc' => 'Open new offices, retail outlets, or branch locations.', 'icon' => 'trending-up'],
                    ['title' => 'Equipment Purchase', 'desc' => 'Acquire advanced machinery and technology infrastructure.', 'icon' => 'cog'],
                    ['title' => 'Marketing & Growth', 'desc' => 'Fund customer acquisition and digital advertising campaigns.', 'icon' => 'target'],
                    ['title' => 'Inventory Management', 'desc' => 'Stock up bulk goods for peak seasonal consumer demand.', 'icon' => 'package'],
                    ['title' => 'Hiring & Operations', 'desc' => 'Recruit skilled talent and optimize business processes.', 'icon' => 'users'],
                ]
            ],

            // 3. HOME LOAN
            'home-loan' => [
                'category_label' => 'RESIDENTIAL HOME FINANCING',
                'heading_prefix' => 'Explore Premier ',
                'heading_highlight' => 'Home Loan',
                'heading_suffix' => ' Schemes & Rates',
                'category_description' => 'Affordable home loans with low interest rates, flexible 30-year tenures, and balance transfer benefits to help you buy your dream home.',
                'highlights' => [
                    'Low interest rates starting from 8.50% p.a. with repo-linked rates',
                    'Extended repayment tenure up to 30 years for lower EMIs',
                    'Financing up to 85-90% of total property agreement value',
                    'Tax savings up to ₹3.5 Lakhs under Sec 80C & Sec 24(b)'
                ],
                'h2_title' => 'Comprehensive Guide to Buying Your Dream Home',
                'intro_paragraphs' => [
                    'A Home Loan is a long-term secured credit facility designed for purchasing ready-to-move flats, under-construction apartments, independent houses, or plots. Property ownership is a major financial benchmark, and securing the right interest rate saves lakhs in long-term interest.',
                    'Through FINDEAL, compare top home loan providers including SBI, HDFC Bank, ICICI Bank, LIC Housing Finance, and Axis Bank with zero doorstep hassle.'
                ],
                'who_should_apply' => [
                    'title' => 'Eligibility & Profile Requirements',
                    'content' => 'Any Indian resident or NRI between 21 and 65 years with a steady monthly income can apply. Co-applying with a spouse or parent increases loan eligibility and tax deduction limits.'
                ],
                'key_purposes' => [
                    'title' => 'Home Loan Categories & Options',
                    'items' => [
                        'Buying Ready-to-Move or Under-Construction Flats',
                        'Plot Purchase & Self-Home Construction Loans',
                        'Home Extension & Floor Additions',
                        'Home Loan Balance Transfer for Lower Interest Rates'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Long-Term Financial Security Tips',
                    'content' => 'Prepaying even one additional EMI per year or making partial prepayments during annual bonus cycles can reduce your total home loan tenure by up to 5-7 years.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹10 Crores',
                    'interest_range' => 'From 8.50% p.a.',
                    'tenure_range' => 'Up to 30 Years',
                    'cibil_score' => '750+ Recommended',
                    'disbursal_time' => 'Fast Legal Verification'
                ],
                'bottom_features_title' => 'Common Purposes of Home Loans',
                'bottom_features' => [
                    ['title' => 'Buying a Flat/House', 'desc' => 'Purchase apartments or builder floors in prime locations.', 'icon' => 'home'],
                    ['title' => 'Plot & Construction', 'desc' => 'Buy residential plots and build custom independent houses.', 'icon' => 'map-pin'],
                    ['title' => 'Balance Transfer', 'desc' => 'Switch high-rate existing home loans to lower interest banks.', 'icon' => 'refresh-cw'],
                    ['title' => 'Home Extension', 'desc' => 'Add extra rooms, balconies, or stories to existing homes.', 'icon' => 'maximize-2'],
                    ['title' => 'Interior Renovation', 'desc' => 'Fund modular kitchens, painting, and modern furnishings.', 'icon' => 'palette'],
                    ['title' => 'PMAY Subsidy', 'desc' => 'Avail government credit-linked interest subsidy benefits.', 'icon' => 'award'],
                ]
            ],

            // 4. LOAN AGAINST PROPERTY (LAP)
            'loan-against-property' => [
                'category_label' => 'MORTGAGE & ASSET BACKED FINANCING',
                'heading_prefix' => 'Unlock Capital with ',
                'heading_highlight' => 'Loan Against Property',
                'heading_suffix' => '',
                'category_description' => 'Leverage residential, commercial, or industrial real estate to secure high-value funding at low interest rates and extended tenures.',
                'highlights' => [
                    'High loan sanction up to 70% of real estate market valuation',
                    'Lower interest rates compared to unsecured personal/business credit',
                    'Repayment tenure up to 15-20 years with comfortable EMIs',
                    'Retain complete ownership & usage of your mortgaged property'
                ],
                'h2_title' => 'Monetizing Real Estate Assets for High-Value Credit',
                'intro_paragraphs' => [
                    'A Loan Against Property (LAP), also known as a Mortgage Loan, allows property owners to unlock the hidden equity in residential or commercial real estate. Because the loan is secured by property, lenders offer lower interest rates and significantly higher loan amounts.',
                    'FINDEAL assists property owners in obtaining transparent valuation, legal clearance, and maximum LTV (Loan-to-Value) ratios from top financial partners.'
                ],
                'who_should_apply' => [
                    'title' => 'Who Should Choose Mortgage Financing?',
                    'content' => 'Business owners needing large-scale capital, individuals funding major life events, or companies seeking long-term liquidity without selling their real estate portfolio.'
                ],
                'key_purposes' => [
                    'title' => 'Primary Applications for LAP',
                    'items' => [
                        'Large Scale Business Expansion & Commercial Setup',
                        'Consolidating Multiple Short-Term High Interest Loans',
                        'Funding International Higher Education for Children',
                        'Hospitality, Industrial & Infrastructure Investment'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Managing Long-Term Asset Loans',
                    'content' => 'Ensure proper property title deeds and NOC clearance are in place. Choose a flexible loan structure with partial prepayment waivers.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹15 Crores',
                    'interest_range' => 'From 9.25% p.a.',
                    'tenure_range' => 'Up to 20 Years',
                    'cibil_score' => '680+ Acceptable',
                    'disbursal_time' => '5-7 Days Disbursal'
                ],
                'bottom_features_title' => 'Key Benefits & Uses of Property Loans',
                'bottom_features' => [
                    ['title' => 'High Value Funding', 'desc' => 'Access large funds up to ₹15 Crores for major ventures.', 'icon' => 'building'],
                    ['title' => 'Lower Interest Rate', 'desc' => 'Significantly cheaper rates than personal or business loans.', 'icon' => 'percent'],
                    ['title' => 'Retain Ownership', 'desc' => 'Continue using your commercial or residential property.', 'icon' => 'key'],
                    ['title' => 'Extended Tenure', 'desc' => 'Repay comfortably over long tenures up to 20 years.', 'icon' => 'clock'],
                    ['title' => 'Debt Consolidation', 'desc' => 'Replace expensive debts with one low-interest mortgage EMI.', 'icon' => 'layers'],
                    ['title' => 'Flexible Usage', 'desc' => 'No restrictions on end-use of sanctioned funds.', 'icon' => 'check-circle-2'],
                ]
            ],

            // 5. GOLD LOAN
            'gold-loan' => [
                'category_label' => 'INSTANT GOLD COLLATERAL LOAN',
                'heading_prefix' => 'Get Instant Cash with ',
                'heading_highlight' => 'Gold Loan',
                'heading_suffix' => ' Schemes',
                'category_description' => 'Instant cash against gold ornaments with minimal documentation, zero CIBIL checks, and high per-gram valuation.',
                'highlights' => [
                    'Instant 30-minute disbursal against 18k to 24k gold jewelry',
                    'Zero income proof or credit score (CIBIL) requirement',
                    'High safety vaults with 100% free insurance coverage',
                    'Bullet repayment or monthly interest-only EMI options'
                ],
                'h2_title' => 'Fastest Emergency Liquidity Through Gold Collateral',
                'intro_paragraphs' => [
                    'A Gold Loan is the fastest secured loan option in India, where borrowers pledge gold ornaments or coins as security to obtain immediate funds. Lenders offer up to 75% of the gold’s market valuation under RBI guidelines.',
                    'FINDEAL partners with leading banks and licensed gold loan institutions to provide transparent per-gram rates, zero hidden appraisal fees, and maximum vault safety.'
                ],
                'who_should_apply' => [
                    'title' => 'Who Can Get a Gold Loan?',
                    'content' => 'Anyone owning hallmarked or traditional gold ornaments above 18-karats can apply regardless of income status, credit score, or past employment history.'
                ],
                'key_purposes' => [
                    'title' => 'Why Choose Gold Financing?',
                    'items' => [
                        'Immediate Urgent Cash Flow Requirements',
                        'Agricultural & Seasonal Crop Cultivation Expenses',
                        'Short-Term Working Capital for Small Businesses',
                        'Emergency Medical Payments & Hospital Deposits'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Flexible Repayment Models',
                    'content' => 'Gold loans offer unique repayment choices: Bullet repayment (pay principal + interest at end of tenure), Interest-only EMIs, or regular monthly EMIs.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹50 Lakhs',
                    'interest_range' => 'From 8.90% p.a.',
                    'tenure_range' => '3 to 36 Months',
                    'cibil_score' => 'No CIBIL Required',
                    'disbursal_time' => '30 Minutes Approval'
                ],
                'bottom_features_title' => 'Key Advantages of Gold Loans',
                'bottom_features' => [
                    ['title' => 'Instant Approval', 'desc' => 'Get cash in bank account within 30 minutes of evaluation.', 'icon' => 'zap'],
                    ['title' => 'No Income Proof', 'desc' => 'No salary slips, IT returns, or bank statements needed.', 'icon' => 'file-x'],
                    ['title' => '100% Vault Security', 'desc' => 'Gold sealed in safe bank lockers with full insurance.', 'icon' => 'shield-check'],
                    ['title' => 'Flexible Repayment', 'desc' => 'Pay only interest monthly and principal upon loan closure.', 'icon' => 'coins'],
                    ['title' => 'Lowest Rates', 'desc' => 'Cheaper interest charges due to high gold security.', 'icon' => 'percent'],
                    ['title' => 'Zero Penalty', 'desc' => 'Preclose your gold loan anytime with zero foreclosure fee.', 'icon' => 'check'],
                ]
            ],

            // 6. CAR LOAN (NEW CAR)
            'car-loan' => [
                'category_label' => 'AUTOMOBILE FINANCING',
                'heading_prefix' => 'Drive Home Your Car with ',
                'heading_highlight' => 'Car Loan',
                'heading_suffix' => ' Schemes',
                'category_description' => 'Up to 100% on-road financing for new cars with attractive interest rates, flexible tenures, and instant pre-approved showroom sanctions.',
                'highlights' => [
                    'Up to 100% on-road price financing for top car brands',
                    'Attractive fixed & floating interest rates from 8.70% p.a.',
                    'Flexible tenure options up to 7-8 years for lower EMIs',
                    'Special corporate & festive discount offers with zero processing fee'
                ],
                'h2_title' => 'Seamless Car Financing for Your Dream Vehicle',
                'intro_paragraphs' => [
                    'A New Car Loan helps you purchase sedans, SUVs, hatchbacks, or electric vehicles (EVs) without straining your personal savings. Most top banks offer pre-approved auto loans with instant digital sanctions.',
                    'FINDEAL partners with major auto lenders to bring you competitive interest rates, customized EMI schemes, and hassle-free dealer coordinate disbursals.'
                ],
                'who_should_apply' => [
                    'title' => 'Who Is Eligible for Auto Loans?',
                    'content' => 'Salaried individuals with a monthly income of ₹25,000+ and self-employed professionals with stable ITR filings qualify instantly for car loans.'
                ],
                'key_purposes' => [
                    'title' => 'Benefits of Financing Your Car',
                    'items' => [
                        'Buying Personal Passenger Vehicles & SUVs',
                        'Financing Electric Vehicles (EVs) with Green Subsidies',
                        'Preserving Liquid Cash & Mutual Fund Investments',
                        'Availing Tax Benefits for Business Registered Vehicles'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Choosing the Right Auto EMI',
                    'content' => 'Opt for a 5 to 7 year tenure to keep monthly EMIs affordable while planning for vehicle insurance and routine maintenance costs.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to 100% On-Road',
                    'interest_range' => 'From 8.70% p.a.',
                    'tenure_range' => '12 to 84 Months',
                    'cibil_score' => '700+ Preferred',
                    'disbursal_time' => '24 Hours Sanction'
                ],
                'bottom_features_title' => 'Highlights of New Car Loans',
                'bottom_features' => [
                    ['title' => '100% On-Road Finance', 'desc' => 'Cover registration, road tax, and insurance costs.', 'icon' => 'car'],
                    ['title' => 'Instant Sanction', 'desc' => 'Get instant digital approval letter for dealership.', 'icon' => 'check-circle-2'],
                    ['title' => 'Low Monthly EMI', 'desc' => 'Spread payments over extended 7-year tenures.', 'icon' => 'calendar'],
                    ['title' => 'Special EV Rates', 'desc' => 'Concessional interest rates for electric vehicles.', 'icon' => 'zap'],
                    ['title' => 'Minimal Paperwork', 'desc' => 'Simple digital KYC and income verification.', 'icon' => 'file-text'],
                    ['title' => 'Pre-Approved Offers', 'desc' => 'Pre-approved loan options for existing bank customers.', 'icon' => 'sparkles'],
                ]
            ],

            // 7. USED CAR LOAN
            'used-car-loan' => [
                'category_label' => 'PRE-OWNED AUTOMOBILE LOAN',
                'heading_prefix' => 'Finance Pre-Owned Vehicles with ',
                'heading_highlight' => 'Used Car Loan',
                'heading_suffix' => '',
                'category_description' => 'Up to 85-90% valuation funding for certified pre-owned cars with fast RC transfer support and simple documentation.',
                'highlights' => [
                    'Finance up to 90% of the used car’s fair market valuation',
                    'Loan tenure options up to 5 years for comfortable repayments',
                    'Hassle-free RC transfer assistance & RTO documentation',
                    'Refinancing option available on your existing owned car'
                ],
                'h2_title' => 'Smart Financing Solutions for Pre-Owned Cars',
                'intro_paragraphs' => [
                    'A Used Car Loan empowers buyers to purchase quality pre-owned vehicles at a fraction of the cost of new cars. Whether buying from certified dealerships or private sellers, FINDEAL ensures seamless valuation and quick disbursal.',
                    'We also offer Car Refinancing (Loan Against Used Car) to help car owners get instant cash liquidity against their existing vehicle.'
                ],
                'who_should_apply' => [
                    'title' => 'Eligibility & Vehicle Criteria',
                    'content' => 'Any working professional or business owner buying a car less than 10 years old with valid RTO documents can avail a used car loan.'
                ],
                'key_purposes' => [
                    'title' => 'Popular Uses for Used Car Finance',
                    'items' => [
                        'Purchasing Certified Pre-Owned Luxury Cars & SUVs',
                        'Buying First Commuter Cars for Family Use',
                        'Refinancing an Existing Owned Car for Emergency Cash',
                        'Commercial Fleet Addition of Used Vehicles'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Valuation & Documentation Tips',
                    'content' => 'Always verify the vehicle’s insurance history and RTO NOC status before finalizing loan disbursal.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to 90% Valuation',
                    'interest_range' => 'From 11.50% p.a.',
                    'tenure_range' => '12 to 60 Months',
                    'cibil_score' => '680+ Required',
                    'disbursal_time' => '48 Hours Approval'
                ],
                'bottom_features_title' => 'Why Choose a Used Car Loan?',
                'bottom_features' => [
                    ['title' => 'High LTV Ratio', 'desc' => 'Get up to 90% funding on the vehicle evaluation price.', 'icon' => 'percent'],
                    ['title' => 'RC Transfer Support', 'desc' => 'Complete RTO name transfer and documentation assistance.', 'icon' => 'file-check'],
                    ['title' => 'Refinance Option', 'desc' => 'Get liquidity against your existing fully-paid car.', 'icon' => 'rotate-cw'],
                    ['title' => 'Certified Quality', 'desc' => 'Free technical inspection and valuation checks.', 'icon' => 'shield'],
                    ['title' => 'Flexible EMI', 'desc' => 'Repay easily with tenure up to 5 years.', 'icon' => 'calendar'],
                    ['title' => 'Quick Processing', 'desc' => 'Fast digital approval within 48 business hours.', 'icon' => 'zap'],
                ]
            ],

            // 8. EDUCATION LOAN
            'education-loan' => [
                'category_label' => 'ACADEMIC & HIGHER EDUCATION LOAN',
                'heading_prefix' => 'Fund Your Future with ',
                'heading_highlight' => 'Education Loan',
                'heading_suffix' => ' Options',
                'category_description' => 'Comprehensive education loans covering 100% of tuition, hostel, and overseas travel fees with tax benefits and moratorium periods.',
                'highlights' => [
                    'Cover up to 100% tuition fees, hostel, books & travel costs',
                    'Collateral-free loans up to ₹75 Lakhs for premier universities',
                    'Moratorium period (Course duration + 6 to 12 months grace)',
                    'Tax deduction on interest paid under Section 80E'
                ],
                'h2_title' => 'Investing in Global & Indian Higher Education',
                'intro_paragraphs' => [
                    'An Education Loan ensures that financial constraints never stand in the way of academic excellence. Designed for students pursuing undergraduate, postgraduate, or doctoral courses in India and abroad, education loans offer student-friendly repayment terms.',
                    'FINDEAL collaborates with leading public/private banks and NBFCs to provide quick sanction letters for university visa applications and fee payment deadlines.'
                ],
                'who_should_apply' => [
                    'title' => 'Who Can Apply for Student Loans?',
                    'content' => 'Indian students who have secured admission in recognized universities in India or overseas (USA, UK, Canada, Australia, Germany, etc.) with a co-borrower (parent/guardian).'
                ],
                'key_purposes' => [
                    'title' => 'Expenses Covered Under Education Loans',
                    'items' => [
                        'University Tuition Fees & Examination Charges',
                        'Hostel Accommodation, Dining & Living Expenses',
                        'Airfare Travel Tickets & Overseas Student Health Insurance',
                        'Laptop, Books & Specialized Course Equipment'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Moratorium & Section 80E Tax Savings',
                    'content' => 'Repayment starts only after course completion plus grace period. Entire interest paid is 100% tax-deductible under Section 80E without upper capping.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹1.5 Crores',
                    'interest_range' => 'From 9.00% p.a.',
                    'tenure_range' => 'Up to 15 Years',
                    'cibil_score' => 'Co-borrower 700+',
                    'disbursal_time' => 'Instant Sanction Letter'
                ],
                'bottom_features_title' => 'Key Features of Education Loans',
                'bottom_features' => [
                    ['title' => '100% Cost Coverage', 'desc' => 'Covers tuition, living expenses, books, and travel.', 'icon' => 'graduation-cap'],
                    ['title' => 'Moratorium Period', 'desc' => 'No EMI payment during study duration plus 1 year grace.', 'icon' => 'clock'],
                    ['title' => 'Sec 80E Tax Deduction', 'desc' => 'Uncapped tax savings on total annual interest paid.', 'icon' => 'receipt'],
                    ['title' => 'No Collateral Limits', 'desc' => 'Unsecured loans up to ₹75 Lakhs for premier colleges.', 'icon' => 'shield-check'],
                    ['title' => 'Overseas Studies', 'desc' => 'Fast sanction letters for US/UK/Canada visa approval.', 'icon' => 'globe'],
                    ['title' => 'Extended Tenure', 'desc' => 'Comfortable repayment tenure up to 15 years.', 'icon' => 'calendar'],
                ]
            ],

            // 9. DOCTOR LOAN
            'doctor-loan' => [
                'category_label' => 'HEALTHCARE PROFESSIONAL FINANCING',
                'heading_prefix' => 'Customized Credit for Medical Experts: ',
                'heading_highlight' => 'Doctor Loan',
                'heading_suffix' => '',
                'category_description' => 'Pre-approved high-limit loans for medical practitioners, MBBS, BDS, MD, and specialists to set up clinics, buy medical gear, or expand healthcare centers.',
                'highlights' => [
                    'Unsecured loans up to ₹50 Lakhs - ₹1 Crore tailored for doctors',
                    'Special concessional interest rates starting from 10.25% p.a.',
                    'Minimal documentation with quick 24-hour disbursal',
                    'No financial audited statements required up to ₹25 Lakhs'
                ],
                'h2_title' => 'Empowering Healthcare Pioneers & Medical Practices',
                'intro_paragraphs' => [
                    'A Doctor Loan is an exclusive customized financial product designed for qualified medical professionals (MBBS, MD, MS, BDS, MDS, BHMS, BAMS). Recognizing the essential nature of healthcare services, lenders offer preferential interest rates and higher loan limits.',
                    'FINDEAL facilitates doorstep service for doctors to finance advanced medical diagnostic equipment, clinic upgrades, or personal requirements without operational hassle.'
                ],
                'who_should_apply' => [
                    'title' => 'Eligible Medical Qualifications',
                    'content' => 'Practicing doctors with valid IMA/State Medical Council registration certificate and minimum 1-2 years of clinical experience.'
                ],
                'key_purposes' => [
                    'title' => 'Key Uses for Doctor Credit Lines',
                    'items' => [
                        'Setting Up New Clinics, Nursing Homes & Diagnostic Labs',
                        'Purchasing MRI, CT Scan, Ultrasound & Dental Equipment',
                        'Clinic Renovation, Interior Styling & Patient Waiting Lounges',
                        'Personal Wealth Management & High-Value Requirements'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Flexible Financial Planning for Doctors',
                    'content' => 'Enjoy doorstep document pickup, pre-approved top-ups, and flexible repayment schedules tailored to your practice’s cash flows.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹1 Crore',
                    'interest_range' => 'From 10.25% p.a.',
                    'tenure_range' => '12 to 84 Months',
                    'cibil_score' => '700+ Medical Pros',
                    'disbursal_time' => '24 Hours Disbursal'
                ],
                'bottom_features_title' => 'Exclusive Features for Doctors',
                'bottom_features' => [
                    ['title' => 'High Unsecured Limit', 'desc' => 'Get up to ₹1 Crore collateral-free credit.', 'icon' => 'stethoscope'],
                    ['title' => 'Medical Equipment', 'desc' => 'Specialized funding for diagnostic and surgical machinery.', 'icon' => 'activity'],
                    ['title' => 'Doorstep Service', 'desc' => 'Dedicated relationship manager visits your clinic.', 'icon' => 'home'],
                    ['title' => 'Concessional Rates', 'desc' => 'Lower interest rates exclusively for registered doctors.', 'icon' => 'percent'],
                    ['title' => 'Fast Track Approval', 'desc' => 'Priority digital clearance within 24 hours.', 'icon' => 'zap'],
                    ['title' => 'Flexible Tenure', 'desc' => 'Spread repayments comfortably up to 7 years.', 'icon' => 'calendar'],
                ]
            ],

            // 10. MSME LOAN
            'msme-loan' => [
                'category_label' => 'MICRO, SMALL & MEDIUM ENTERPRISE FINANCING',
                'heading_prefix' => 'Accelerate Enterprise Growth with ',
                'heading_highlight' => 'MSME Loan',
                'heading_suffix' => ' Schemes',
                'category_description' => 'Government-backed and private MSME credit schemes with subsidized interest rates, CGTMSE coverage, and fast digital sanctions.',
                'highlights' => [
                    'Collateral-free CGTMSE covered credit up to ₹2 Crores',
                    'Government subsidy benefits & concessional interest rates',
                    'Fast digital approval based on GST returns & bank statements',
                    'Flexible term loans & working capital overdraft limits'
                ],
                'h2_title' => 'Driving India’s Economic Growth Through MSME Credit',
                'intro_paragraphs' => [
                    'MSME Loans are tailored financial products empowering Micro, Small, and Medium Enterprises under the Udyam registration framework. With government initiatives like CGTMSE and MUDRA schemes, small businesses can secure collateral-free credit easily.',
                    'FINDEAL assists manufacturing units, traders, and service providers in accessing government-backed interest subsidies and competitive private MSME financing.'
                ],
                'who_should_apply' => [
                    'title' => 'Eligible Enterprises & Businesses',
                    'content' => 'Sole proprietorships, partnership firms, LLPs, and Private Limited companies registered under Udyam MSME portal with active GST filings.'
                ],
                'key_purposes' => [
                    'title' => 'Strategic Applications of MSME Capital',
                    'items' => [
                        'Factory Expansion, Unit Setup & Machinery Upgrade',
                        'Raw Material Purchase & Supply Chain Cash Flow',
                        'Technology Adoption, Automation & Digital Systems',
                        'Export Financing & International Order Fulfillment'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Subsidies & Financial Optimization',
                    'content' => 'Leverage government interest subvention schemes and select structured repayment options matched to your production cycles.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹5 Crores',
                    'interest_range' => 'From 11.00% p.a.',
                    'tenure_range' => '12 to 84 Months',
                    'cibil_score' => '650+ Commercial Score',
                    'disbursal_time' => '48 Hours Sanction'
                ],
                'bottom_features_title' => 'Benefits of MSME Financing',
                'bottom_features' => [
                    ['title' => 'CGTMSE Coverage', 'desc' => 'Collateral-free credit backed by government guarantee.', 'icon' => 'shield-check'],
                    ['title' => 'Interest Subsidy', 'desc' => 'Avail concessional rates under MSME government schemes.', 'icon' => 'percent'],
                    ['title' => 'Fast GST Disbursal', 'desc' => 'Automated loan evaluation using GST bank statements.', 'icon' => 'zap'],
                    ['title' => 'Factory Expansion', 'desc' => 'Fund new machinery and plant setup easily.', 'icon' => 'factory'],
                    ['title' => 'Working Capital Overdraft', 'desc' => 'Flexible revolving credit lines for day-to-day ops.', 'icon' => 'refresh-cw'],
                    ['title' => 'Udyam Perks', 'desc' => 'Exclusive benefits for registered Udyam MSME holders.', 'icon' => 'award'],
                ]
            ],

            // 11. WORKING CAPITAL LOAN
            'working-capital-loan' => [
                'category_label' => 'OPERATIONAL CASH FLOW FINANCING',
                'heading_prefix' => 'Optimize Daily Operations with ',
                'heading_highlight' => 'Working Capital Loan',
                'heading_suffix' => '',
                'category_description' => 'Revolving Cash Credit (CC), Overdraft (OD), and Trade Credit facilities to bridge operational liquidity gaps and vendor payments.',
                'highlights' => [
                    'Flexible Overdraft (OD) & Cash Credit (CC) limits',
                    'Pay interest only on the exact amount utilized',
                    'Revolving credit line refreshed automatically upon deposits',
                    'Short-term invoice discounting & letter of credit facilities'
                ],
                'h2_title' => 'Maintaining Healthy Cash Flow & Business Liquidity',
                'intro_paragraphs' => [
                    'A Working Capital Loan provides short-term capital to fund a company’s day-to-day operational expenses, such as accounts payable, inventory purchases, and payroll. Unlike fixed term loans, working capital facilities offer revolving liquidity.',
                    'FINDEAL connects businesses with structured Working Capital solutions including Bank Overdrafts, Cash Credit limits, Invoice Discounting, and Bill Purchase lines.'
                ],
                'who_should_apply' => [
                    'title' => 'Ideal Business Profiles',
                    'content' => 'Traders, wholesalers, manufacturers, and service enterprises experiencing seasonal cash flow fluctuations or extended client payment cycles.'
                ],
                'key_purposes' => [
                    'title' => 'Common Working Capital Facilities',
                    'items' => [
                        'Cash Credit (CC) against Book Debts & Stock Valuation',
                        'Bank Overdraft (OD) Facility against Bank Balance / Property',
                        'Vendor & Supply Chain Invoice Discounting',
                        'Seasonal Inventory Stocking & Bulk Buying Discounts'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Interest Savings with OD Limits',
                    'content' => 'Park daily business receipts in your OD account to instantly reduce daily interest calculation and save significantly on monthly interest expenses.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹10 Crores',
                    'interest_range' => 'From 9.75% p.a.',
                    'tenure_range' => '12 Months (Renewable)',
                    'cibil_score' => '680+ Business Profile',
                    'disbursal_time' => 'Quick Facility Setup'
                ],
                'bottom_features_title' => 'Key Features of Working Capital Credit',
                'bottom_features' => [
                    ['title' => 'Pay for Use', 'desc' => 'Interest charged only on the funds drawn, not the full limit.', 'icon' => 'percent'],
                    ['title' => 'Revolving Limit', 'desc' => 'Deposit funds to restore your limit anytime instantly.', 'icon' => 'refresh-cw'],
                    ['title' => 'Seasonal Liquidity', 'desc' => 'Smooth out seasonal cash flow dips during off-peak months.', 'icon' => 'trending-up'],
                    ['title' => 'Vendor Discounts', 'desc' => 'Pay suppliers early to secure bulk cash discounts.', 'icon' => 'shopping-bag'],
                    ['title' => 'Invoice Financing', 'desc' => 'Unlock cash stuck in unpaid customer invoices.', 'icon' => 'file-text'],
                    ['title' => 'Annual Renewal', 'desc' => 'Simple annual review process for limit extension.', 'icon' => 'rotate-cw'],
                ]
            ],

            // 12. COMMERCIAL LOAN
            'commercial-loan' => [
                'category_label' => 'COMMERCIAL & CORPORATE FINANCING',
                'heading_prefix' => 'Scale Infrastructure with ',
                'heading_highlight' => 'Commercial Loan',
                'heading_suffix' => ' Solutions',
                'category_description' => 'High-ticket corporate loans, commercial property purchase, industrial equipment credit, and project financing for growing enterprises.',
                'highlights' => [
                    'High-ticket financing up to ₹25 Crores for corporate projects',
                    'Commercial office & industrial real estate purchase loans',
                    'Customized repayment structures & moratorium periods',
                    'Consortium lending & corporate structured debt solutions'
                ],
                'h2_title' => 'Corporate Debt & Infrastructure Project Financing',
                'intro_paragraphs' => [
                    'Commercial Loans are high-value financial solutions provided to corporate entities, real estate developers, and large industrial firms. They cover commercial property acquisition, machinery setup, project finance, and debt restructuring.',
                    'FINDEAL works closely with corporate banking divisions of top Indian and international banks to structure competitive commercial credit facilities.'
                ],
                'who_should_apply' => [
                    'title' => 'Eligible Corporate Entities',
                    'content' => 'Public & Private Limited companies, corporate firms, and commercial developers with audited financials and strong debt-service coverage ratios (DSCR).'
                ],
                'key_purposes' => [
                    'title' => 'Commercial Funding Categories',
                    'items' => [
                        'Purchase of Commercial Office Spaces & Warehouses',
                        'Industrial Plant Construction & Technology Capital',
                        'Commercial Fleet & Heavy Logistics Procurement',
                        'Corporate Debt Restructuring & Refinancing'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Structured Debt Management',
                    'content' => 'Work with FINDEAL advisory team to structure milestone-linked disbursals and bullet or step-up repayment schedules.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹25 Crores',
                    'interest_range' => 'From 9.50% p.a.',
                    'tenure_range' => 'Up to 15 Years',
                    'cibil_score' => 'Strong Credit Rating',
                    'disbursal_time' => 'Custom Syndication'
                ],
                'bottom_features_title' => 'Applications of Commercial Credit',
                'bottom_features' => [
                    ['title' => 'Commercial Property', 'desc' => 'Buy corporate offices, retail spaces, and warehouses.', 'icon' => 'building-2'],
                    ['title' => 'Project Financing', 'desc' => 'Fund large infrastructure and manufacturing units.', 'icon' => 'hard-hat'],
                    ['title' => 'High Sanction Limit', 'desc' => 'Access capital up to ₹25 Crores for major ventures.', 'icon' => 'dollar-sign'],
                    ['title' => 'Custom Debt Structuring', 'desc' => 'Flexible milestone payments and structured tenures.', 'icon' => 'sliders'],
                    ['title' => 'Equipment Leasing', 'desc' => 'Lease or buy heavy industrial machinery.', 'icon' => 'truck'],
                    ['title' => 'Corporate Refinance', 'desc' => 'Lower overall borrowing cost through balance transfer.', 'icon' => 'refresh-cw'],
                ]
            ],

            // 13. PROFESSIONAL LOAN
            'professional-loan' => [
                'category_label' => 'CREDIT FOR CERTIFIED PROFESSIONALS',
                'heading_prefix' => 'Empower Your Practice with ',
                'heading_highlight' => 'Professional Loan',
                'heading_suffix' => '',
                'category_description' => 'Customized collateral-free loans for Chartered Accountants (CAs), Lawyers, Architects, CS, and Consultants to scale professional practice.',
                'highlights' => [
                    'Unsecured loans up to ₹50 Lakhs tailored for certified pros',
                    'Special interest rates starting from 10.50% p.a.',
                    'No audited P&L required up to ₹20 Lakhs for experienced CAs/CS',
                    'Quick digital approval based on professional degree certificate'
                ],
                'h2_title' => 'Customized Financial Credit for Certified Professionals',
                'intro_paragraphs' => [
                    'A Professional Loan is a specialized credit line designed for self-employed professionals including Chartered Accountants (CAs), Company Secretaries (CS), Lawyers, Architects, and Management Consultants.',
                    'FINDEAL recognizes the high creditworthiness of certified professionals, securing higher loan amounts, zero collateral demands, and minimal paperwork.'
                ],
                'who_should_apply' => [
                    'title' => 'Who Is Eligible?',
                    'content' => 'Certified CAs, CS, ICWA, Architects, Lawyers, and Engineers with valid COP (Certificate of Practice) and minimum 2 years of professional work.'
                ],
                'key_purposes' => [
                    'title' => 'Key Uses of Professional Credit',
                    'items' => [
                        'Setting Up New Office & Consulting Firm Space',
                        'Upgrading IT Infrastructure, Servers & Software Licenses',
                        'Hiring Junior Partners, Associates & Staff',
                        'Personal Wealth Management & Capital Needs'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Repayment & Growth Tips',
                    'content' => 'Choose a flexible 5-year tenure to expand your client portfolio while keeping monthly overhead expenses predictable.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹50 Lakhs',
                    'interest_range' => 'From 10.50% p.a.',
                    'tenure_range' => '12 to 60 Months',
                    'cibil_score' => '700+ Professional',
                    'disbursal_time' => '24 Hours Approval'
                ],
                'bottom_features_title' => 'Highlights of Professional Loans',
                'bottom_features' => [
                    ['title' => 'Collateral-Free', 'desc' => 'Zero asset security or guarantor required.', 'icon' => 'shield-check'],
                    ['title' => 'Degree-Based Clearance', 'desc' => 'Fast digital approval using your professional degree.', 'icon' => 'award'],
                    ['title' => 'Office Setup', 'desc' => 'Fund interior design, IT servers, and office space.', 'icon' => 'briefcase'],
                    ['title' => 'Concessional Rates', 'desc' => 'Special discounted interest rates for qualified pros.', 'icon' => 'percent'],
                    ['title' => 'Minimal Paperwork', 'desc' => 'No complex P&L audits up to specified limits.', 'icon' => 'file-text'],
                    ['title' => 'Flexible Tenure', 'desc' => 'Choose monthly EMIs up to 5 years duration.', 'icon' => 'calendar'],
                ]
            ],

            // 14. DEBT CONSOLIDATION LOAN
            'debt-consolidation-loan' => [
                'category_label' => 'DEBT RESTRUCTURING & FREEDOM',
                'heading_prefix' => 'Simplify Your Finances with ',
                'heading_highlight' => 'Debt Consolidation',
                'heading_suffix' => '',
                'category_description' => 'Combine multiple high-interest credit cards and personal loans into a single lower-rate monthly EMI to reduce interest costs and stress.',
                'highlights' => [
                    'Consolidate multiple high-interest debts into ONE manageable EMI',
                    'Lower overall interest rate by up to 10-15% compared to credit cards',
                    'Protect & boost your CIBIL score by eliminating overdue payments',
                    'Single fixed monthly repayment date for complete peace of mind'
                ],
                'h2_title' => 'Achieving Financial Freedom Through Debt Consolidation',
                'intro_paragraphs' => [
                    'Managing multiple credit card balances, personal loans, and short-term EMI payments can lead to high interest traps and missed payment penalties. A Debt Consolidation Loan merges all existing debts into one single loan with a lower interest rate.',
                    'FINDEAL helps borrowers structure customized debt payoff plans that instantly lower monthly financial outflows and restore credit score health.'
                ],
                'who_should_apply' => [
                    'title' => 'Who Should Consider Debt Consolidation?',
                    'content' => 'Individuals managing multiple credit card rolling balances, personal loans from different lenders, or high-interest short-term credit apps.'
                ],
                'key_purposes' => [
                    'title' => 'Benefits of Consolidating Your Debt',
                    'items' => [
                        'Pay Off High-Interest Credit Card Balances (36%-42% p.a.)',
                        'Merge Multiple Bank Loans into One Single EMI',
                        'Prevent Default Risk & Harassment from Multiple Lenders',
                        'Clear Outstandings & Rebuild Credit Score (CIBIL)'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Roadmap to Becoming Debt-Free',
                    'content' => 'Stop using high-interest credit cards once consolidated. Commit to paying your single consolidated loan EMI on time each month.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹50 Lakhs',
                    'interest_range' => 'From 10.75% p.a.',
                    'tenure_range' => '12 to 72 Months',
                    'cibil_score' => '650+ Profile',
                    'disbursal_time' => 'Direct Lender Payoff'
                ],
                'bottom_features_title' => 'Key Advantages of Debt Consolidation',
                'bottom_features' => [
                    ['title' => 'Single Monthly EMI', 'desc' => 'Replace 5 different payment dates with just 1 EMI.', 'icon' => 'check-square'],
                    ['title' => 'Lower Interest Rate', 'desc' => 'Cut interest rate significantly vs credit cards.', 'icon' => 'trending-down'],
                    ['title' => 'CIBIL Score Boost', 'desc' => 'Clear active balances to rapidly improve credit score.', 'icon' => 'line-chart'],
                    ['title' => 'Fixed Repayment Date', 'desc' => 'Better financial planning with predictable monthly outgo.', 'icon' => 'calendar'],
                    ['title' => 'Direct Settlement', 'desc' => 'Lender pays off your existing accounts directly.', 'icon' => 'shield-check'],
                    ['title' => 'No Stress', 'desc' => 'Eliminate late fees, collection calls, and financial anxiety.', 'icon' => 'smile'],
                ]
            ],

            // 15. LOAN AGAINST SECURITIES
            'loan-against-securities' => [
                'category_label' => 'LIQUIDITY AGAINST INVESTMENTS',
                'heading_prefix' => 'Unlock Cash Without Selling Shares: ',
                'heading_highlight' => 'Loan Against Securities',
                'heading_suffix' => '',
                'category_description' => 'Instant overdraft limit pledged against Equity Shares, Mutual Funds, Sovereign Gold Bonds (SGB), and Insurance Policies without selling investments.',
                'highlights' => [
                    'Instant digital credit line against Mutual Funds & Shares',
                    'Pay interest ONLY on the amount drawn and duration used',
                    'Retain complete ownership, dividends, & market growth',
                    'Zero foreclosure charges & flexible interest-only payments'
                ],
                'h2_title' => 'Instant Liquidity While Retaining Investment Growth',
                'intro_paragraphs' => [
                    'A Loan Against Securities (LAS) allows investors to pledge their demat equity shares, mutual fund units, RBI gold bonds, or insurance policies as collateral to get an instant digital overdraft limit.',
                    'Instead of selling your long-term wealth investments and paying capital gains tax during market dips, FINDEAL helps you get instant cash while your portfolio continues to earn dividends and capital appreciation.'
                ],
                'who_should_apply' => [
                    'title' => 'Who Should Choose LAS?',
                    'content' => 'Stock market investors, mutual fund SIP holders, and business owners needing short-term liquidity without disrupting long-term compounding goals.'
                ],
                'key_purposes' => [
                    'title' => 'Approved Investment Collaterals',
                    'items' => [
                        'Pledging Equity Shares of Approved Listed Companies',
                        'Pledging Equity & Debt Mutual Fund Units via CAMS/KFintech',
                        'Sovereign Gold Bonds (SGB) & LIC Insurance Policies',
                        'Short-term Business & Personal Cash Requirements'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Smart Portfolio Credit Line Tips',
                    'content' => 'LAS operates as an overdraft. You can withdraw cash anytime and repay into the limit whenever cash flows in, minimizing interest expenses.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹5 Crores',
                    'interest_range' => 'From 9.00% p.a.',
                    'tenure_range' => 'Revolving Limit',
                    'cibil_score' => 'Minimal CIBIL Impact',
                    'disbursal_time' => 'Digital Pledge in 4 Hrs'
                ],
                'bottom_features_title' => 'Benefits of Loan Against Securities',
                'bottom_features' => [
                    ['title' => 'Retain Dividends', 'desc' => 'Continue earning dividends, bonuses, and growth.', 'icon' => 'trending-up'],
                    ['title' => 'Avoid Capital Gains Tax', 'desc' => 'No tax liability because you never sell your shares.', 'icon' => 'percent'],
                    ['title' => 'Digital Instant Pledge', 'desc' => 'Pledge mutual funds online via OTP in minutes.', 'icon' => 'zap'],
                    ['title' => 'Pay Only for Usage', 'desc' => 'Interest charged daily on exact amount withdrawn.', 'icon' => 'clock'],
                    ['title' => 'No Prepayment Penalty', 'desc' => 'Repay full amount anytime with zero penalty.', 'icon' => 'check-circle-2'],
                    ['title' => 'High LTV Ratio', 'desc' => 'Get up to 50% on shares and 85% on debt mutual funds.', 'icon' => 'pie-chart'],
                ]
            ],

            // 16. LOAN AGAINST FIXED DEPOSIT
            'loan-against-fd' => [
                'category_label' => 'INSTANT FD COLLATERAL CREDIT',
                'heading_prefix' => 'Get Instant Funds with ',
                'heading_highlight' => 'Loan Against FD',
                'heading_suffix' => '',
                'category_description' => 'Get up to 90-95% loan or overdraft limit against your Bank Fixed Deposit while your FD continues to earn full interest income.',
                'highlights' => [
                    'Borrow up to 90-95% of your total Fixed Deposit value',
                    'Low interest rate: Only 1% - 2% above your FD interest rate',
                    'FD continues to earn full interest income uninterrupted',
                    'Zero processing fees, zero documentation & instant approval'
                ],
                'h2_title' => 'Instant Liquidity Without Breaking Fixed Deposits',
                'intro_paragraphs' => [
                    'A Loan Against Fixed Deposit (FD) is a hassle-free credit facility offered by banks where your existing fixed deposit serves as collateral. Prematurely breaking an FD results in interest penalty loss.',
                    'With a Loan Against FD through FINDEAL, you get an instant overdraft or loan limit of up to 95% of your FD value while your original deposit continues earning interest compounded as planned.'
                ],
                'who_should_apply' => [
                    'title' => 'Who Can Apply?',
                    'content' => 'Any fixed deposit holder (individual, senior citizen, business owner, or NRI) seeking quick cash without breaking their term deposit investment.'
                ],
                'key_purposes' => [
                    'title' => 'Why Choose Credit Against FD?',
                    'items' => [
                        'Avoid Premature FD Closure Interest Penalties',
                        'Pay Minimal Interest (Only 1%-2% over FD interest rate)',
                        'Instant Digital Disbursal without Income Verification',
                        'Emergency Liquidity for Personal or Business Expenses'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Flexible Overdraft Liquidity',
                    'content' => 'Repay as per your convenience before the FD maturity date. If unpaid, the balance automatically settles against the FD proceeds on maturity.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to 95% of FD',
                    'interest_range' => 'FD Rate + 1% to 2%',
                    'tenure_range' => 'Up to FD Maturity',
                    'cibil_score' => '100% Guaranteed',
                    'disbursal_time' => 'Instant Disbursal'
                ],
                'bottom_features_title' => 'Advantages of Loan Against FD',
                'bottom_features' => [
                    ['title' => 'Full FD Interest', 'desc' => 'Your fixed deposit keeps earning compounding interest.', 'icon' => 'trending-up'],
                    ['title' => 'Lowest Interest Cost', 'desc' => 'Extremely cheap interest rate (FD rate + 1%).', 'icon' => 'percent'],
                    ['title' => 'No Income Proof', 'desc' => 'No salary slips, credit score checks, or IT returns needed.', 'icon' => 'file-x'],
                    ['title' => 'Instant Disbursal', 'desc' => 'Funds credited to your savings account in minutes.', 'icon' => 'zap'],
                    ['title' => 'Up to 95% Limit', 'desc' => 'Access almost the entire value of your fixed deposit.', 'icon' => 'pie-chart'],
                    ['title' => 'Zero Processing Fee', 'desc' => 'No hidden charges or application fees.', 'icon' => 'check-circle-2'],
                ]
            ],

            // 17. COMMERCIAL VEHICLE LOAN
            'commercial-vehicle-loan' => [
                'category_label' => 'FLEET & TRANSPORT FINANCING',
                'heading_prefix' => 'Grow Your Fleet with ',
                'heading_highlight' => 'Commercial Vehicle Loan',
                'heading_suffix' => '',
                'category_description' => 'Financing for trucks, tippers, buses, commercial vans, and logistics fleets with high LTV, flexible tenures, and fast RTO clearance.',
                'highlights' => [
                    'Finance light, medium & heavy commercial vehicles (LCVs / HCVs)',
                    'Up to 90-95% chassis & body building cost financing',
                    'Flexible tenure options up to 5-6 years for transport operators',
                    'Special fleet owner schemes with customized EMI schedules'
                ],
                'h2_title' => 'Powering India’s Logistics & Commercial Fleet Industry',
                'intro_paragraphs' => [
                    'A Commercial Vehicle (CV) Loan provides vital capital to transport operators, logistics companies, passenger bus operators, and individual drivers to purchase new or used commercial vehicles.',
                    'FINDEAL works with leading CV financiers to offer fast approval on Tata Motors, Ashok Leyland, Mahindra, Eicher, and BharatBenz vehicles.'
                ],
                'who_should_apply' => [
                    'title' => 'Eligible Fleet Operators',
                    'content' => 'First-time users, small fleet owners (1-5 vehicles), large logistics companies, and corporate passenger transport contractors.'
                ],
                'key_purposes' => [
                    'title' => 'Commercial Vehicle Categories Financed',
                    'items' => [
                        'Heavy Commercial Vehicles (HCVs - Tippers, Multi-Axle Trucks)',
                        'Light Commercial Vehicles (LCVs - Pickup Vans, Mini Trucks)',
                        'Buses & Passenger Staff Transportation Vehicles',
                        'Specialized Construction Vehicles & Tankers'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Logistics Revenue & EMI Management',
                    'content' => 'Match your monthly EMI dates with client freight billing and invoice clearance cycles to maintain clean cash flow.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹2 Crores',
                    'interest_range' => 'From 10.50% p.a.',
                    'tenure_range' => '12 to 60 Months',
                    'cibil_score' => '650+ Transport Profile',
                    'disbursal_time' => '48 Hours Sanction'
                ],
                'bottom_features_title' => 'Highlights of Commercial Vehicle Loans',
                'bottom_features' => [
                    ['title' => 'High Chassis Funding', 'desc' => 'Finance up to 95% of vehicle chassis and body costs.', 'icon' => 'truck'],
                    ['title' => 'Fleet Owner Discounts', 'desc' => 'Special concessional interest rates for multi-vehicle fleets.', 'icon' => 'layers'],
                    ['title' => 'Body Building Capital', 'desc' => 'Fund custom container and tipper body manufacturing.', 'icon' => 'wrench'],
                    ['title' => 'Fast RTO Clearance', 'desc' => 'Seamless documentation and RTO registration support.', 'icon' => 'file-check'],
                    ['title' => 'First-Time Driver Schemes', 'desc' => 'Special credit programs for experienced drivers.', 'icon' => 'user-check'],
                    ['title' => 'Flexible Tenure', 'desc' => 'Choose repayment plans up to 5-6 years.', 'icon' => 'calendar'],
                ]
            ],

            // 18. TWO-WHEELER LOAN
            'two-wheeler-loan' => [
                'category_label' => 'BIKE & SCOOTER FINANCING',
                'heading_prefix' => 'Ride Your Dream Bike with ',
                'heading_highlight' => 'Two-Wheeler Loan',
                'heading_suffix' => '',
                'category_description' => 'Up to 95-100% funding for commuter bikes, electric scooters, and premium motorcycles with zero down payment options.',
                'highlights' => [
                    'Up to 100% on-road price financing for top bike brands',
                    'Instant 15-minute digital approval at partner dealerships',
                    'Low monthly EMIs with tenures up to 36 - 48 months',
                    'Special concessional interest rates for Electric Vehicles (EVs)'
                ],
                'h2_title' => 'Affordable Bike & Scooter Financing Across India',
                'intro_paragraphs' => [
                    'A Two-Wheeler Loan allows daily commuters, students, delivery partners, and motorcycle enthusiasts to buy a new motorcycle, scooter, or electric vehicle without paying full upfront cash.',
                    'FINDEAL provides instant digital sanctions for Hero, Honda, TVS, Bajaj, Royal Enfield, Ather, and Ola electric scooters with minimal documentation.'
                ],
                'who_should_apply' => [
                    'title' => 'Who Is Eligible?',
                    'content' => 'Any salaried or self-employed individual aged 18 to 65 with basic identity and address proof qualifies easily.'
                ],
                'key_purposes' => [
                    'title' => 'Vehicle Types Covered',
                    'items' => [
                        'Daily Commuter Motorcycles & Scooters',
                        'High-Performance & Premium Sports Bikes',
                        'Electric Scooters & Green Mobility Vehicles',
                        'Commercial Delivery Bikes & Gig-Worker Fleets'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Low Down Payment Options',
                    'content' => 'Take advantage of zero down-payment festive schemes to ride home your vehicle with minimal upfront out-of-pocket expense.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to 100% On-Road',
                    'interest_range' => 'From 9.99% p.a.',
                    'tenure_range' => '12 to 48 Months',
                    'cibil_score' => '650+ Acceptable',
                    'disbursal_time' => '15 Minutes Clearance'
                ],
                'bottom_features_title' => 'Why Finance Your Two-Wheeler?',
                'bottom_features' => [
                    ['title' => '100% On-Road Funding', 'desc' => 'Cover bike cost, insurance, and RTO registration fees.', 'icon' => 'bike'],
                    ['title' => '15 Min Clearance', 'desc' => 'Instant spot approval with Aadhaar and PAN card.', 'icon' => 'zap'],
                    ['title' => 'Zero Down Payment', 'desc' => 'Drive out of the showroom with zero upfront payment.', 'icon' => 'gift'],
                    ['title' => 'EV Subsidy Rates', 'desc' => 'Special low interest rates for electric two-wheelers.', 'icon' => 'battery-charging'],
                    ['title' => 'Pocket-Friendly EMI', 'desc' => 'Low monthly EMIs tailored to daily commuting budget.', 'icon' => 'calendar'],
                    ['title' => 'Minimal Paperwork', 'desc' => '100% digital paperless verification process.', 'icon' => 'file-text'],
                ]
            ],

            // 19. MORTGAGE LOAN (Alias for LAP)
            'mortgage-loan' => [
                'category_label' => 'REAL ESTATE MORTGAGE CREDIT',
                'heading_prefix' => 'Leverage Property Equity with ',
                'heading_highlight' => 'Mortgage Loan',
                'heading_suffix' => ' Offers',
                'category_description' => 'Secured property mortgage loans offering high loan limits, low interest rates, and long tenures against residential or commercial properties.',
                'highlights' => [
                    'High loan limits up to ₹10 Crores against property valuation',
                    'Lower interest rates starting from 9.25% p.a.',
                    'Repayment tenure up to 15-20 years with comfortable EMIs',
                    'Full usage & ownership retention of pledged real estate'
                ],
                'h2_title' => 'Mortgage Financing for Enterprise & Personal Capital',
                'intro_paragraphs' => [
                    'A Mortgage Loan allows real estate owners to secure substantial credit against fully constructed residential, commercial, or industrial properties. It bridges major capital gaps with significantly lower interest rates than unsecured loans.',
                    'FINDEAL coordinates legal vetting, property appraisal, and bank negotiations to deliver maximum loan-to-value (LTV) limits.'
                ],
                'who_should_apply' => [
                    'title' => 'Who Should Apply?',
                    'content' => 'Property owners seeking substantial capital for business expansion, debt restructuring, or major family investments.'
                ],
                'key_purposes' => [
                    'title' => 'Common Applications',
                    'items' => [
                        'Commercial & Business Infrastructure Scaling',
                        'Replacing High-Interest Short-Term Borrowings',
                        'Funding Major Industrial & Retail Setup Projects',
                        'Higher Education & Global Family Requirements'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Long-Term Financial Safety',
                    'content' => 'Select a balanced tenure that keeps monthly EMIs comfortably below 50% of your net monthly earnings.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹10 Crores',
                    'interest_range' => 'From 9.25% p.a.',
                    'tenure_range' => 'Up to 20 Years',
                    'cibil_score' => '680+ Recommended',
                    'disbursal_time' => '5-7 Days Process'
                ],
                'bottom_features_title' => 'Mortgage Loan Features',
                'bottom_features' => [
                    ['title' => 'High Capital Limit', 'desc' => 'Unlock large funds against real estate asset market value.', 'icon' => 'building'],
                    ['title' => 'Low Interest Cost', 'desc' => 'Significantly cheaper than unsecured credit lines.', 'icon' => 'percent'],
                    ['title' => 'Retain Property', 'desc' => 'Continue occupying or renting out your property.', 'icon' => 'key'],
                    ['title' => 'Long Tenure', 'desc' => 'Spread EMIs over long tenures up to 20 years.', 'icon' => 'clock'],
                    ['title' => 'Debt Consolidation', 'desc' => 'Merge multiple expensive loans into one mortgage EMI.', 'icon' => 'layers'],
                    ['title' => 'Flexible Usage', 'desc' => 'No end-use restrictions on sanctioned loan proceeds.', 'icon' => 'check-circle-2'],
                ]
            ],

            // 20. MICRO LOAN
            'micro-loan' => [
                'category_label' => 'MICROFINANCE & SMALL TICKET CREDIT',
                'heading_prefix' => 'Empower Small Ventures with ',
                'heading_highlight' => 'Micro Loan',
                'heading_suffix' => ' Options',
                'category_description' => 'Fast small-ticket loans (₹10,000 to ₹2 Lakhs) for micro-entrepreneurs, self-employed workers, and small shopkeepers with zero collateral.',
                'highlights' => [
                    'Small ticket loans from ₹10,000 to ₹2,000,000',
                    'Zero collateral & simple basic KYC documentation',
                    'Fast digital sanction & direct bank account transfer',
                    'Weekly or monthly flexible micro-repayment options'
                ],
                'h2_title' => 'Promoting Financial Inclusion Through Micro Credit',
                'intro_paragraphs' => [
                    'A Micro Loan (Microfinance Credit) is designed to provide immediate working capital and small financial assistance to micro-enterprises, small vendors, rural entrepreneurs, and self-employed individuals.',
                    'FINDEAL partners with regulated NBFC-MFIs and digital micro-lenders to deliver fast, transparent, and dignified credit solutions across urban and semi-urban India.'
                ],
                'who_should_apply' => [
                    'title' => 'Target Applicants',
                    'content' => 'Small shopkeepers, street vendors, artisans, self-help group members, and micro-entrepreneurs needing quick working capital.'
                ],
                'key_purposes' => [
                    'title' => 'Uses of Micro Loans',
                    'items' => [
                        'Purchasing Daily Shop Inventory & Raw Goods',
                        'Small Tool & Sewing/Repair Machine Upgrades',
                        'Urgent Household & Emergency Business Cash Needs',
                        'Building Credit Score History for Future Credit'
                    ]
                ],
                'repayment_guidance' => [
                    'title' => 'Disciplined Repayment',
                    'content' => 'Timely repayment of micro loans establishes a strong credit footprint, unlocking access to higher business loan limits in the future.'
                ],
                'snapshot_stats' => [
                    'max_amount' => 'Up to ₹2 Lakhs',
                    'interest_range' => 'From 13.50% p.a.',
                    'tenure_range' => '6 to 24 Months',
                    'cibil_score' => 'Zero Credit History OK',
                    'disbursal_time' => 'Same Day Disbursal'
                ],
                'bottom_features_title' => 'Key Perks of Micro Loans',
                'bottom_features' => [
                    ['title' => 'Small Ticket Funds', 'desc' => 'Borrow small amounts suited to immediate micro needs.', 'icon' => 'coins'],
                    ['title' => 'No Credit History', 'desc' => 'First-time borrowers without credit score can apply.', 'icon' => 'user-check'],
                    ['title' => 'Same Day Transfer', 'desc' => 'Direct bank transfer within hours of digital approval.', 'icon' => 'zap'],
                    ['title' => 'Zero Security', 'desc' => 'No asset pledge or guarantor required.', 'icon' => 'shield-check'],
                    ['title' => 'Micro EMIs', 'desc' => 'Flexible small weekly or monthly repayment plans.', 'icon' => 'calendar'],
                    ['title' => 'Build CIBIL', 'desc' => 'Establish credit history to unlock bigger bank loans.', 'icon' => 'trending-up'],
                ]
            ],
        ];
    }
}
