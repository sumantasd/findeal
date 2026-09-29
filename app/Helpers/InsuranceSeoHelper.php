<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class InsuranceSeoHelper
{
    /**
     * Get rich, category-specific Insurance data for any slug.
     */
    public static function getInsuranceData(string $slug): array
    {
        $slug = Str::slug($slug);
        $name = Str::title(str_replace('-', ' ', $slug));

        $data = self::allInsuranceData();

        if (isset($data[$slug])) {
            return $data[$slug];
        }

        // Dynamic fallback for unlisted insurance categories
        return [
            'category_label' => strtoupper($name) . ' COVER',
            'title' => "{$name} Policy Guidance",
            'heading_prefix' => 'Explore & Compare ',
            'heading_highlight' => $name,
            'heading_suffix' => ' Plans',
            'hero_description' => "Protect your financial future with comprehensive {$name} coverage options, competitive premiums, and expert assistance on FINDEAL.",
            'hero_highlights' => [
                'Cashless claims at partner network hospitals & centers',
                'Tax savings under applicable sections of Income Tax Act',
                'Customized sum insured options for individuals & families',
                'Transparent policy terms with zero hidden clauses'
            ],
            'h2_title' => "Complete Guide to {$name} in India",
            'overview_paragraphs' => [
                "{$name} is an essential financial security asset designed to mitigate risk against unforeseen emergencies, health hazards, property loss, or financial liabilities. Choosing the right coverage structure ensures complete peace of mind.",
                "FINDEAL connects policyholders with leading IRDAI-regulated insurance companies across India, allowing you to review features, evaluate riders, and select plans suited to your lifestyle."
            ],
            'who_should_buy' => [
                'title' => "Who Should Consider {$name}?",
                'content' => "Anyone seeking to safeguard their financial stability against unexpected medical, property, or life emergencies should evaluate {$name}. Comparing sum insured options and waiting periods helps optimize protection."
            ],
            'key_features' => [
                ['title' => 'High Sum Insured', 'desc' => 'Flexible coverage limits tailored to your financial goals.', 'icon' => 'shield-check'],
                ['title' => 'Cashless Network', 'desc' => 'Wide network of partner facilities for hassle-free claim settlement.', 'icon' => 'building-2'],
                ['title' => 'Tax Deduction', 'desc' => 'Avail tax saving benefits under IT Act sections.', 'icon' => 'receipt'],
                ['title' => 'Add-On Riders', 'desc' => 'Enhance base policy protection with optional rider covers.', 'icon' => 'plus-circle'],
                ['title' => '24/7 Claim Support', 'desc' => 'Dedicated claim assistance and customer support.', 'icon' => 'phone-call'],
                ['title' => 'Instant Digital Renewal', 'desc' => 'Paperless online policy issuance and smooth renewal.', 'icon' => 'zap']
            ],
            'coverage_inclusions' => [
                'Comprehensive coverage against insured hazards & emergencies',
                'In-patient treatment, daycare procedures, or vehicle repairs',
                'Ambulance, emergency transport & hospital room rent allowances',
                'Pre & post hospitalization or loss assessment expense coverage',
                'No-Claim Bonus (NCB) rewards for claim-free policy years'
            ],
            'coverage_exclusions' => [
                'Pre-existing conditions before specified waiting period completion',
                'Intentional self-injury, illegal acts, or breach of law',
                'Damage or loss resulting from war, nuclear hazard, or riot',
                'Cosmetic treatments, non-medical charges & unauthorized repairs',
                'Losses incurred when operating vehicles without valid license'
            ],
            'factors_affecting_premium' => [
                ['title' => 'Age & Health History', 'desc' => 'Younger applicants enjoy lower premium rates.'],
                ['title' => 'Sum Insured Limit', 'desc' => 'Higher coverage limits increase base premium slightly.'],
                ['title' => 'Add-On Coverages', 'desc' => 'Optional riders add valuable protection at nominal cost.'],
                ['title' => 'Past Claim History', 'desc' => 'Claim-free history earns attractive No-Claim Bonuses (NCB).']
            ],
            'documentation_required' => [
                'Government-issued ID Proof (PAN Card, Aadhaar, Passport)',
                'Proof of Residence & Date of Birth Certificate',
                'Recent Passport Size Photographs',
                'Previous Policy Copies & RC Book (for Vehicle Insurance)'
            ],
            'snapshot_stats' => [
                'max_sum_insured' => 'Up to ₹1 Crore',
                'claim_network' => '10,000+ Partners',
                'tax_benefit' => 'Sec 80D / 80C Eligible',
                'approval_speed' => 'Instant Policy Clearance'
            ],
            'faqs' => [
                [
                    'q' => "What factors should I evaluate when selecting {$name}?",
                    'a' => "Key factors include the sum insured limit, network cashless hospital/garage coverage, claim settlement ratio of the insurer, waiting periods for pre-existing conditions, and sub-limits on specific treatments or repairs."
                ],
                [
                    'q' => "How do cashless claim settlements work?",
                    'a' => "Under cashless claims, the insurance company settles eligible bills directly with the network hospital or garage, requiring you to pay only non-admissible expenses or deductible copayments."
                ],
                [
                    'q' => "Can I claim tax benefits on {$name} premiums?",
                    'a' => "Yes, health insurance premiums qualify for tax deductions under Section 80D (up to ₹25,000 - ₹75,000), while life insurance premiums qualify under Section 80C of the Income Tax Act."
                ],
                [
                    'q' => "What is a No-Claim Bonus (NCB)?",
                    'a' => "A No-Claim Bonus is a discount or increased sum insured reward granted by insurers for every policy year in which no claims are filed."
                ]
            ],
            'related_slugs' => ['individual-health', 'family-health', 'term-life', 'car-insurance']
        ];
    }

    private static function allInsuranceData(): array
    {
        return [
            // 1. INDIVIDUAL HEALTH INSURANCE
            'individual-health' => [
                'category_label' => 'INDIVIDUAL HEALTH PROTECTION',
                'title' => 'Individual Health Insurance Plans',
                'heading_prefix' => 'Compare Top ',
                'heading_highlight' => 'Individual Health Insurance',
                'heading_suffix' => ' Plans',
                'hero_description' => 'Secure comprehensive medical coverage up to ₹1 Crore for single policyholders. Enjoy cashless hospitalization, pre & post hospital care, and tax savings under Sec 80D.',
                'hero_highlights' => [
                    'Cashless treatment at 10,000+ top network hospitals',
                    'Tax deduction benefits up to ₹25,000 - ₹75,000 under Section 80D',
                    'Zero room rent capping & cumulative No-Claim Bonus up to 100%',
                    'Daycare treatment & annual health checkup inclusions'
                ],
                'h2_title' => 'Complete Guide to Individual Health Insurance in India',
                'overview_paragraphs' => [
                    'Individual Health Insurance is a dedicated medical policy that provides financial protection to a single policyholder against rising healthcare and hospitalization costs. Unlike group or family plans, the full sum insured is exclusively available for one individual.',
                    'With medical inflation rising annually, having an individual health cover ensures access to quality treatment at top private hospitals without liquidating personal savings or emergency funds.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Should Buy Individual Health Insurance?',
                    'content' => 'Working professionals, self-employed individuals, bachelors, and individuals who want a dedicated high sum insured independent of family or employer-provided health covers.'
                ],
                'key_features' => [
                    ['title' => '10,000+ Network Hospitals', 'desc' => 'Get cashless treatment across premier private hospital networks in India.', 'icon' => 'building-2'],
                    ['title' => 'Sec 80D Tax Relief', 'desc' => 'Deduct up to ₹25,000 from taxable income annually under Section 80D.', 'icon' => 'receipt'],
                    ['title' => 'Zero Room Capping', 'desc' => 'Choose single private rooms without restrictive room-rent limits.', 'icon' => 'home'],
                    ['title' => 'No-Claim Bonus (NCB)', 'desc' => 'Enjoy up to 50%-100% sum insured boost for claim-free years.', 'icon' => 'trending-up'],
                    ['title' => 'Pre & Post Hospitalization', 'desc' => 'Cover medical bills 60 days before & 180 days after hospital discharge.', 'icon' => 'clock'],
                    ['title' => 'Free Annual Checkups', 'desc' => 'Avail complimentary preventive health checkup packages every policy year.', 'icon' => 'heart-pulse']
                ],
                'coverage_inclusions' => [
                    'In-patient hospitalization charges (ICU, doctor fees, nursing, medicines)',
                    'Pre-hospitalization (60 days) & Post-hospitalization (180 days) expenses',
                    'Daycare treatments (cataract, chemotherapy, dialysis) not requiring 24h stay',
                    'Road ambulance transportation allowance up to policy limits',
                    'AYUSH treatment coverage (Ayurveda, Yoga, Unani, Siddha, Homeopathy)'
                ],
                'coverage_exclusions' => [
                    'Pre-existing illnesses before completion of 2 to 4 years waiting period',
                    'Cosmetic, plastic surgery, or aesthetic treatments unless medically necessary',
                    'Self-inflicted injuries, suicide attempts, or dangerous sports accidents',
                    'Dental treatment, eyeglasses, & contact lenses unless hospitalized',
                    'Experimental, unproven, or non-prescription medical treatments'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Age of Policyholder', 'desc' => 'Buying health insurance early secures lower lifetime premiums.'],
                    ['title' => 'Sum Insured Chosen', 'desc' => 'Higher sum insured (e.g. ₹50 Lakhs vs ₹5 Lakhs) increases premium.'],
                    ['title' => 'Pre-Existing Conditions', 'desc' => 'Disclosed conditions like diabetes or hypertension may incur loading fees.'],
                    ['title' => 'Zone of Residence', 'desc' => 'Metro city residents may pay slightly higher zone-based rates.']
                ],
                'documentation_required' => [
                    'KYC Documents: PAN Card, Aadhaar Card, or Passport',
                    'Proof of Age: Birth Certificate, PAN, or Passport',
                    'Address Proof: Electricity Bill, Voter ID, or Rental Agreement',
                    'Medical Examination Reports (required for age 45+ or disclosures)'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Up to ₹1 Crore',
                    'claim_network' => '10,000+ Cashless Hospitals',
                    'tax_benefit' => 'Sec 80D (Up to ₹75,000)',
                    'approval_speed' => 'Instant Digital Issue'
                ],
                'faqs' => [
                    [
                        'q' => 'What is the waiting period for pre-existing diseases in health insurance?',
                        'a' => 'Standard waiting periods for pre-existing illnesses like diabetes or hypertension range from 24 to 48 months depending on the specific policy chosen.'
                    ],
                    [
                        'q' => 'How does cashless hospitalization work?',
                        'a' => 'Show your health insurance card and ID at a network hospital desk. The hospital sends a pre-authorization form to the insurer, who settles covered bills directly.'
                    ],
                    [
                        'q' => 'Can I restore my sum insured if exhausted in a single year?',
                        'a' => 'Yes, modern health insurance plans offer automatic sum insured restoration features that reload 100% of your sum insured for subsequent unrelated illnesses.'
                    ]
                ],
                'related_slugs' => ['family-health', 'senior-citizen-health', 'critical-illness', 'personal-accident']
            ],

            // 2. FAMILY FLOATER HEALTH INSURANCE
            'family-health' => [
                'category_label' => 'FAMILY FLOATER HEALTH COVER',
                'title' => 'Family Floater Health Insurance Plans',
                'heading_prefix' => 'Protect Your Family with ',
                'heading_highlight' => 'Family Health Insurance',
                'heading_suffix' => '',
                'hero_description' => 'Single health policy covering spouse, children, and dependent parents under one shared sum insured with maximum tax savings and cashless hospital care.',
                'hero_highlights' => [
                    'One policy covering spouse, children, and dependent parents',
                    'Shared sum insured up to ₹1 Crore at affordable premiums',
                    'Combined tax deduction benefits under Section 80D up to ₹75,000',
                    'Maternity cover & newborn baby care riders available'
                ],
                'h2_title' => 'Comprehensive Protection for Your Entire Family',
                'overview_paragraphs' => [
                    'A Family Floater Health Insurance policy covers multiple family members under a single unified sum insured. Any family member can utilize the sum insured up to the total policy limit during a policy year.',
                    'Family floaters are significantly more cost-effective than buying separate individual health policies for every family member, simplifying renewals and premium management.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Should Choose Family Floater Cover?',
                    'content' => 'Married couples, parents with dependent young children, and nuclear families wanting unified health protection with easy single-premium management.'
                ],
                'key_features' => [
                    ['title' => 'Unified Sum Insured', 'desc' => 'Share high sum insured up to ₹1 Crore across all family members.', 'icon' => 'users'],
                    ['title' => 'Cost Effective', 'desc' => 'Pay up to 40% less premium compared to multiple individual policies.', 'icon' => 'piggy-bank'],
                    ['title' => 'Maternity & Child Cover', 'desc' => 'Avail delivery cost coverage & newborn vaccination expenses.', 'icon' => 'baby'],
                    ['title' => 'Restore Cover', 'desc' => 'Automatic 100% sum insured refill if exhausted during the year.', 'icon' => 'refresh-cw'],
                    ['title' => 'Sec 80D Savings', 'desc' => 'Deduct premium paid for self, family, & senior parents.', 'icon' => 'receipt'],
                    ['title' => 'Cashless Hospitalization', 'desc' => 'Cashless access across 10,000+ top private hospital networks.', 'icon' => 'building-2']
                ],
                'coverage_inclusions' => [
                    'In-patient hospitalization expenses for all covered family members',
                    'Maternity care, delivery expenses, and newborn baby coverage',
                    'Pre & post hospitalization expenses (up to 60/180 days)',
                    'AYUSH alternative medicine treatment at recognized institutes',
                    'Organ donor medical expenses & ambulance charges'
                ],
                'coverage_exclusions' => [
                    'Waiting period for pre-existing medical conditions (24-48 months)',
                    'Maternity waiting period (typically 9 to 36 months)',
                    'Infertility & IVF treatment expenses',
                    'Non-medical hospital room amenities & personal items'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Age of Eldest Member', 'desc' => 'Family floater premium is calculated based on the age of the eldest insured member.'],
                    ['title' => 'Number of Family Members', 'desc' => 'Adding more children or dependent parents adjusts base premium.'],
                    ['title' => 'Selected Sum Insured', 'desc' => 'Opting for ₹25-50 Lakhs provides strong cushion against major illnesses.']
                ],
                'documentation_required' => [
                    'Identity & Age Proof for all family members',
                    'Marriage Certificate (if adding spouse)',
                    'Birth Certificates for dependent children',
                    'KYC of primary policyholder'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Up to ₹1 Crore',
                    'claim_network' => '10,000+ Cashless Hospitals',
                    'tax_benefit' => 'Sec 80D (Up to ₹75,000)',
                    'approval_speed' => 'Instant Digital Issue'
                ],
                'faqs' => [
                    [
                        'q' => 'Can dependent parents be included in a family floater health policy?',
                        'a' => 'Yes, dependent parents can be added, though keeping senior citizen parents in a separate policy is often recommended to prevent raising the floater premium for younger members.'
                    ],
                    [
                        'q' => 'What happens if two family members fall ill in the same policy year?',
                        'a' => 'Both members can utilize the shared sum insured up to the total limit. Automatic restoration add-ons recharge the sum insured if the balance runs out.'
                    ]
                ],
                'related_slugs' => ['individual-health', 'senior-citizen-health', 'term-life', 'car-insurance']
            ],

            // 3. TERM LIFE INSURANCE
            'term-life' => [
                'category_label' => 'FINANCIAL SECURITY FOR LOVED ONES',
                'title' => 'Term Life Insurance Plans',
                'heading_prefix' => 'Secure Your Family with ',
                'heading_highlight' => 'Term Life Insurance',
                'heading_suffix' => '',
                'hero_description' => 'High life cover up to ₹2 Crores for your family at affordable monthly premiums. Protect your dependents against life uncertainties with tax-free sum assured payouts.',
                'hero_highlights' => [
                    'High sum assured up to ₹2 Crores starting at just ₹500/month',
                    '100% tax-free death benefit payout under Section 10(10D)',
                    'Critical illness & permanent disability add-on riders',
                    'Tax deduction on premiums paid under Section 80C up to ₹1.5 Lakhs'
                ],
                'h2_title' => 'Ensuring Long-Term Financial Independence for Your Dependents',
                'overview_paragraphs' => [
                    'A Term Life Insurance plan is the purest and most affordable form of life insurance. It guarantees a fixed tax-free lump sum payout (Sum Assured) to your nominated family members in the unfortunate event of your demise during the policy term.',
                    'If you have financial dependents, home loans, or future children education goals, securing a term insurance cover ensures your family maintains their standard of living without debt burden.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Must Have Term Life Insurance?',
                    'content' => 'Breadwinners, salaried professionals, business owners with home loans or liabilities, parents with young children, and newly married couples.'
                ],
                'key_features' => [
                    ['title' => 'High Cover, Low Premium', 'desc' => 'Secure ₹1 Crore life cover for as low as ₹15 to ₹20 per day.', 'icon' => 'shield-check'],
                    ['title' => 'Sec 10(10D) Tax-Free', 'desc' => 'Death benefit payout to nominee is 100% exempt from income tax.', 'icon' => 'receipt'],
                    ['title' => 'Critical Illness Rider', 'desc' => 'Get upfront cash payout upon diagnosis of 34+ major critical illnesses.', 'icon' => 'heart-pulse'],
                    ['title' => 'Accidental Cover', 'desc' => 'Double sum assured payout in case of accidental death.', 'icon' => 'shield-alert'],
                    ['title' => 'Return of Premium (TROP)', 'desc' => 'Optional plan variant returning 100% premiums paid upon maturity.', 'icon' => 'piggy-bank'],
                    ['title' => 'Flexible Payouts', 'desc' => 'Choose lump sum or monthly income payout mode for your family.', 'icon' => 'coins']
                ],
                'coverage_inclusions' => [
                    '100% Death benefit payout due to natural demise, illness, or accidents',
                    'Terminal illness payout (accelerated sum assured upon diagnosis)',
                    'Waiver of premium rider if policyholder suffers permanent disability',
                    'Coverage continuation up to age 85 or 99 (Whole Life variants)'
                ],
                'coverage_exclusions' => [
                    'Suicide within the first 12 months of policy issuance',
                    'Death due to participation in illegal activities or criminal acts',
                    'Death resulting from war, nuclear contamination, or hazardous sports',
                    'Non-disclosure of smoking habits or pre-existing medical history'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Age at Entry', 'desc' => 'Locking in term insurance at age 25 secures 50% cheaper rates than age 40.'],
                    ['title' => 'Tobacco & Smoking Habits', 'desc' => 'Non-smokers receive up to 30% discount on term life premiums.'],
                    ['title' => 'Policy Duration & Cover Amount', 'desc' => 'Selecting coverage up to age 65 or 75 influences premium pricing.']
                ],
                'documentation_required' => [
                    'PAN Card & Aadhaar Card',
                    'Income Proof: 3 Months Salary Slips or last 2 Years ITR filings',
                    'Bank Statements of last 6 months',
                    'Medical Tele-consultation or Physical Checkup Report'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Up to ₹2 Crores+',
                    'claim_network' => '99%+ Claim Settlement Ratio',
                    'tax_benefit' => 'Sec 80C & Sec 10(10D)',
                    'approval_speed' => 'Fast Digital Issuance'
                ],
                'faqs' => [
                    [
                        'q' => 'How much term insurance cover should I buy?',
                        'a' => 'A standard thumb rule is securing a life cover equal to at least 10 to 15 times your annual gross income plus any outstanding liabilities like home loans.'
                    ],
                    [
                        'q' => 'Is claim settlement guaranteed in term insurance?',
                        'a' => 'Under Section 45 of the Insurance Act, an insurer cannot reject a claim on grounds of misstatement after 3 years of continuous policy operation.'
                    ]
                ],
                'related_slugs' => ['individual-health', 'family-health', 'savings-protection', 'personal-accident']
            ],

            // 4. CAR INSURANCE
            'car-insurance' => [
                'category_label' => 'AUTOMOBILE PROTECTION',
                'title' => 'Comprehensive Car Insurance Plans',
                'heading_prefix' => 'Insure Your Car with ',
                'heading_highlight' => 'Car Insurance',
                'heading_suffix' => ' Cover',
                'hero_description' => 'Comprehensive & Third-Party car insurance with cashless accident repairs across 5,000+ network garages, zero depreciation add-ons, and instant 2-minute renewals.',
                'hero_highlights' => [
                    'Cashless repair at 5,000+ authorized dealer workshops',
                    'Zero Depreciation add-on for 100% claim payout on car parts',
                    'Instant 2-minute digital renewal with zero inspection for active policies',
                    '24/7 Roadside Assistance & towing support'
                ],
                'h2_title' => 'Complete Car Insurance Solutions in India',
                'overview_paragraphs' => [
                    'Car Insurance provides financial protection against accidental damages, theft, fire, natural calamities, and mandatory third-party legal liability. Having valid motor insurance is compulsory under the Indian Motor Vehicles Act.',
                    'FINDEAL enables car owners to compare Comprehensive, Own Damage (OD), and Third-Party (TP) insurance policies from top insurers like HDFC ERGO, ICICI Lombard, Bajaj Allianz, and Tata AIG.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Needs Car Insurance?',
                    'content' => 'Every car owner in India driving private passenger vehicles, SUVs, luxury cars, or commercial fleet vehicles.'
                ],
                'key_features' => [
                    ['title' => 'Zero Depreciation Cover', 'desc' => 'Get full part replacement cost without deduction for depreciation.', 'icon' => 'percent'],
                    ['title' => '24/7 Roadside Assistance', 'desc' => 'Flat tire change, battery jumpstart, fuel delivery & towing support.', 'icon' => 'truck'],
                    ['title' => 'Engine & Gearbox Protection', 'desc' => 'Cover water ingress & oil leakage damage to engine components.', 'icon' => 'cog'],
                    ['title' => 'No-Claim Bonus (NCB) Protect', 'desc' => 'Retain your NCB discount even after making one claim in a year.', 'icon' => 'shield-check'],
                    ['title' => 'Cashless Garages', 'desc' => 'Drive in for cashless repairs at 5,000+ authorized workshops.', 'icon' => 'wrench'],
                    ['title' => 'Key & Lock Replacement', 'desc' => 'Reimbursement for lost keys and lock replacement expenses.', 'icon' => 'key']
                ],
                'coverage_inclusions' => [
                    'Accidental collision & external physical damage to car body',
                    'Total vehicle theft or burglary reimbursement based on IDV',
                    'Fire, explosion, self-ignition, lightning, earthquake, & flood damage',
                    'Third-party legal liability for bodily injury, death, & property damage',
                    'Personal Accident Cover for owner-driver up to ₹15 Lakhs'
                ],
                'coverage_exclusions' => [
                    'Normal wear and tear, mechanical breakdown, or electrical failure',
                    'Driving under the influence of alcohol, drugs, or intoxicants',
                    'Driving without a valid driving license or expired policy',
                    'Damage to tires and tubes unless the car is damaged in an accident',
                    'Using private car for commercial hire or racing purposes'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Insured Declared Value (IDV)', 'desc' => 'The current market value of your vehicle determines the Own Damage premium.'],
                    ['title' => 'Car Make, Model & Engine CC', 'desc' => 'Higher cubic capacity (CC) & luxury cars incur higher Third-Party & OD rates.'],
                    ['title' => 'No-Claim Bonus (NCB) Discount', 'desc' => 'Accrue up to 50% discount on Own Damage premium for claim-free years.']
                ],
                'documentation_required' => [
                    'Vehicle Registration Certificate (RC Book)',
                    'Previous Policy Copy (for renewal or NCB transfer)',
                    'Owner PAN Card & Aadhaar Card'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Based on Car IDV',
                    'claim_network' => '5,000+ Cashless Garages',
                    'tax_benefit' => 'GST Invoice for Business',
                    'approval_speed' => 'Instant 2-Min Renewal'
                ],
                'faqs' => [
                    [
                        'q' => 'What is Insured Declared Value (IDV) in car insurance?',
                        'a' => 'IDV is the maximum sum insured amount paid by the insurer in case of total car theft or total constructive loss. It is fixed based on manufacturer selling price minus depreciation.'
                    ],
                    [
                        'q' => 'Why is Zero Depreciation cover recommended for new cars?',
                        'a' => 'Standard insurance deducts 10% to 50% depreciation on plastic, rubber, and metal parts during claims. Zero Dep cover pays 100% of part replacement cost.'
                    ]
                ],
                'related_slugs' => ['two-wheeler-insurance', 'commercial-vehicle-insurance', 'travel-insurance', 'home-insurance']
            ],

            // 5. TWO-WHEELER INSURANCE
            'two-wheeler-insurance' => [
                'category_label' => 'MOTORCYCLE & SCOOTER INSURANCE',
                'title' => 'Two-Wheeler Insurance Plans',
                'heading_prefix' => 'Protect Your Bike with ',
                'heading_highlight' => 'Two-Wheeler Insurance',
                'heading_suffix' => '',
                'hero_description' => 'Comprehensive & Third-Party insurance for motorcycles, scooters, and electric bikes. Enjoy instant digital policy renewal in 2 minutes with zero paperwork.',
                'hero_highlights' => [
                    'Instant 2-minute online renewal with zero inspection',
                    'Long-term 2 & 3 year policy options for extra savings',
                    'Personal accident cover for owner-driver up to ₹15 Lakhs',
                    'Cashless repair across 3,000+ network garages'
                ],
                'h2_title' => 'Affordable Two-Wheeler Protection Across India',
                'overview_paragraphs' => [
                    'Two-Wheeler Insurance safeguards your motorcycle, scooter, or EV against accidental damages, theft, natural disasters, and third-party liabilities. Under the Motor Vehicles Act, carrying valid third-party bike insurance is mandatory.',
                    'FINDEAL offers instant digital comparison for commuter bikes, sports motorcycles, scooters, and electric two-wheelers from top Indian insurance providers.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Needs Bike Insurance?',
                    'content' => 'Every owner of a two-wheeler, motorcycle, scooter, or electric bike riding on public Indian roads.'
                ],
                'key_features' => [
                    ['title' => 'Instant Renewal', 'desc' => 'Renew expired or active policies digitally in less than 2 minutes.', 'icon' => 'zap'],
                    ['title' => 'Long Term Policies', 'desc' => 'Lock in premiums for up to 3 years without annual renewal hassle.', 'icon' => 'calendar'],
                    ['title' => 'Zero Dep Add-On', 'desc' => 'Avoid depreciation deductions on fiber and plastic body parts.', 'icon' => 'percent'],
                    ['title' => 'Cashless Garages', 'desc' => 'Cashless repair facility across 3,000+ bike service centers.', 'icon' => 'wrench'],
                    ['title' => 'NCB Transfer', 'desc' => 'Transfer your accumulated No-Claim Bonus when switching bike insurers.', 'icon' => 'rotate-cw'],
                    ['title' => '24/7 Roadside Assistance', 'desc' => 'Breakdown assistance, towing, and flat tire help.', 'icon' => 'truck']
                ],
                'coverage_inclusions' => [
                    'Accidental damages to bike frame, engine, & body panels',
                    'Total bike theft & burglary compensation based on IDV',
                    'Third-party legal liability for property damage or injury',
                    'Damage from natural disasters (floods, storms, earthquakes)',
                    'Personal accident cover of ₹15 Lakhs for owner-driver'
                ],
                'coverage_exclusions' => [
                    'Normal wear & tear, tire puncture, or aging of bike parts',
                    'Riding without a valid driving license or helmet',
                    'Riding under the influence of alcohol or drugs',
                    'Consequential engine damage due to water ingress'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Engine Capacity (CC)', 'desc' => 'Bikes above 150cc and sports motorcycles have higher Third-Party & OD rates.'],
                    ['title' => 'Bike IDV & Age', 'desc' => 'Newer bikes have higher IDV, which gradually depreciates annually.']
                ],
                'documentation_required' => [
                    'Bike Registration Certificate (RC)',
                    'Previous Policy details (for renewal)',
                    'Aadhaar / Driving License'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Based on Bike IDV',
                    'claim_network' => '3,000+ Cashless Garages',
                    'tax_benefit' => 'Business Tax Eligible',
                    'approval_speed' => 'Instant 2-Min Policy'
                ],
                'faqs' => [
                    [
                        'q' => 'Can I renew an expired two-wheeler insurance policy online?',
                        'a' => 'Yes, you can renew expired bike insurance instantly online. Self-inspection via smartphone photo/video upload may be required if expired for over 90 days.'
                    ]
                ],
                'related_slugs' => ['car-insurance', 'commercial-vehicle-insurance', 'personal-accident', 'travel-insurance']
            ],

            // 6. TRAVEL INSURANCE
            'travel-insurance' => [
                'category_label' => 'GLOBAL & DOMESTIC TRAVEL SECURITY',
                'title' => 'Travel Insurance Plans',
                'heading_prefix' => 'Travel Worry-Free with ',
                'heading_highlight' => 'Travel Insurance',
                'heading_suffix' => '',
                'hero_description' => 'Comprehensive international and domestic travel insurance covering overseas medical emergencies, flight cancellations, lost baggage, and passport loss.',
                'hero_highlights' => [
                    'Cashless medical treatment cover up to $500,000 abroad',
                    'Schengen visa compliant travel insurance policies',
                    'Trip cancellation, delay & lost checked-in baggage reimbursement',
                    'Loss of passport assistance & emergency financial advance'
                ],
                'h2_title' => 'Protection for International & Domestic Travelers',
                'overview_paragraphs' => [
                    'Travel Insurance safeguards international tourists, students, business executives, and families against unexpected financial losses incurred during trips. Medical expenses in foreign countries (like US, Europe, or UK) can cost thousands of dollars without insurance.',
                    'FINDEAL offers instant Schengen-approved and worldwide travel insurance policies covering medical emergencies, trip disruptions, and lost belongings.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Needs Travel Insurance?',
                    'content' => 'International vacationers, students studying abroad, business travelers, senior citizens visiting family overseas, and domestic frequent flyers.'
                ],
                'key_features' => [
                    ['title' => 'Cashless Overseas Health', 'desc' => 'Cashless hospital treatment abroad for sudden illness or injury.', 'icon' => 'heart-pulse'],
                    ['title' => 'Schengen Compliant', 'desc' => 'Mandatory $50,000+ medical cover required for European Schengen visas.', 'icon' => 'globe'],
                    ['title' => 'Trip Cancellation', 'desc' => 'Reimbursement for non-refundable flight & hotel bookings.', 'icon' => 'calendar-x'],
                    ['title' => 'Lost Baggage Cover', 'desc' => 'Financial compensation for permanent loss of checked-in baggage.', 'icon' => 'briefcase'],
                    ['title' => 'Passport Loss Help', 'desc' => 'Reimbursement for emergency passport re-issuance expenses.', 'icon' => 'file-text'],
                    ['title' => 'Flight Delay Pay', 'desc' => 'Fixed allowance for essential meals & hotel stay during major flight delays.', 'icon' => 'plane']
                ],
                'coverage_inclusions' => [
                    'Medical emergency hospitalization, outpatient care, & prescription drugs',
                    'Emergency medical evacuation & repatriation of mortal remains',
                    'Loss of checked-in baggage or severe baggage delay (over 12 hours)',
                    'Trip cancellation or curtailment due to family medical emergency',
                    'Personal liability cover for accidental damage to third-party abroad'
                ],
                'coverage_exclusions' => [
                    'Pre-existing health conditions unless explicitly covered by senior policy',
                    'Expenses due to hazardous adventure sports unless rider purchased',
                    'Travel against medical advice or for seeking medical treatment abroad',
                    'Losses caused by war, civil unrest, or illegal activities'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Destination Country', 'desc' => 'Travel to USA/Canada incurs higher medical rates than Asia/Europe.'],
                    ['title' => 'Trip Duration & Age', 'desc' => 'Multi-day trips and senior citizen travelers adjust premium pricing.']
                ],
                'documentation_required' => [
                    'Passport details of all travelers',
                    'Flight travel itinerary dates',
                    'Nominee Aadhaar/PAN details'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Up to $500,000 Medical',
                    'claim_network' => 'Global Cashless Assistance',
                    'tax_benefit' => 'Visa Compliant',
                    'approval_speed' => 'Instant Digital Policy'
                ],
                'faqs' => [
                    [
                        'q' => 'Is travel insurance mandatory for Schengen visa approval?',
                        'a' => 'Yes, European Schengen embassy regulations mandate a minimum of €30,000 (approx $50,000) emergency medical travel insurance coverage.'
                    ]
                ],
                'related_slugs' => ['individual-health', 'family-health', 'personal-accident', 'car-insurance']
            ],

            // 7. HOME INSURANCE
            'home-insurance' => [
                'category_label' => 'RESIDENTIAL PROPERTY & ASSET COVER',
                'title' => 'Home & Structure Insurance Plans',
                'heading_prefix' => 'Safeguard Your Home with ',
                'heading_highlight' => 'Home Insurance',
                'heading_suffix' => '',
                'hero_description' => 'Comprehensive protection for home building structures and valuable household contents against fire, earthquakes, floods, theft, and burglary.',
                'hero_highlights' => [
                    'Structure cover up to rebuild value of property',
                    'Contents cover for electronics, jewelry, furniture & appliances',
                    'Natural calamity protection (floods, earthquakes, storms)',
                    'Burglary, theft, & home breakdown assistance'
                ],
                'h2_title' => 'Protecting Your Home Building & Valuable Belongings',
                'overview_paragraphs' => [
                    'Home Insurance protects your residential apartment, flat, or independent house against devastating structural damage and theft of household contents. Your home is one of your largest lifetime investments.',
                    'FINDEAL offers Bharat Griha Raksha compliant home insurance policies that cover physical building structures and internal appliances against unforeseen disasters.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Should Insure Their Home?',
                    'content' => 'Homeowners, flat owners in societies, landlords renting out properties, and tenants wanting to protect valuable household contents.'
                ],
                'key_features' => [
                    ['title' => 'Building Structure Cover', 'desc' => 'Cover total cost of reconstructing your house after major disasters.', 'icon' => 'home'],
                    ['title' => 'Household Contents', 'desc' => 'Protect TV, refrigerator, AC, furniture, & valuable appliances.', 'icon' => 'tv'],
                    ['title' => 'Natural Calamities', 'desc' => 'Protection against earthquakes, floods, cyclones, & landslides.', 'icon' => 'shield-alert'],
                    ['title' => 'Burglary & Theft', 'desc' => 'Compensation for stolen household valuables & break-in damage.', 'icon' => 'lock'],
                    ['title' => 'Jewelry & Art Cover', 'desc' => 'Special valuable item add-ons for gold jewelry & artworks.', 'icon' => 'sparkles'],
                    ['title' => 'Alternative Accommodation', 'desc' => 'Rent reimbursement while your home is being repaired after a fire.', 'icon' => 'building']
                ],
                'coverage_inclusions' => [
                    'Fire, explosion, implosion, lightning, & bushfire damage',
                    'Earthquake, tsunami, flood, inundation, cyclone, & storm damage',
                    'Burglary, housebreaking, theft, & malicious damage to property',
                    'Impact damage by rail/road vehicles or aircraft'
                ],
                'coverage_exclusions' => [
                    'Normal wear & tear, gradual deterioration, or lack of maintenance',
                    'Loss due to war, invasion, nuclear radiation, or government order',
                    'Damage to vacant homes left unoccupied for more than 30 consecutive days',
                    'Wilful destruction of property by owner or family members'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Carpet Area & Rebuild Cost', 'desc' => 'Premium is calculated based on construction cost per sq ft, not land cost.'],
                    ['title' => 'Valuation of Contents', 'desc' => 'Total declared value of appliances, furniture, & electronics.']
                ],
                'documentation_required' => [
                    'Property ownership proof or Rent agreement',
                    'PAN & Aadhaar details',
                    'List of high-value electronics / jewelry'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Full Rebuild Cost',
                    'claim_network' => 'Pan-India Surveyors',
                    'tax_benefit' => 'Asset Protection',
                    'approval_speed' => 'Instant Digital Issue'
                ],
                'faqs' => [
                    [
                        'q' => 'Is land value included in home insurance sum insured?',
                        'a' => 'No, home insurance covers only the construction rebuild cost of the building structure and contents. Land value remains intact even during natural disasters.'
                    ]
                ],
                'related_slugs' => ['car-insurance', 'business-insurance', 'individual-health', 'term-life']
            ],

            // 8. BUSINESS INSURANCE
            'business-insurance' => [
                'category_label' => 'COMMERCIAL & SHOPKEEPER PROTECTION',
                'title' => 'Business & Commercial Property Insurance',
                'heading_prefix' => 'Secure Enterprise Assets with ',
                'heading_highlight' => 'Business Insurance',
                'heading_suffix' => '',
                'hero_description' => 'Tailored commercial property, fire, shopkeeper, machinery breakdown, and business interruption insurance for MSMEs, offices, and factories.',
                'hero_highlights' => [
                    'Coverage for commercial shops, offices, warehouses & factories',
                    'Stock, inventory, & industrial machinery protection',
                    'Fire, flood, burglary, & business interruption cover',
                    'Public liability & worker compensation add-ons'
                ],
                'h2_title' => 'Comprehensive Commercial & Shopkeeper Insurance',
                'overview_paragraphs' => [
                    'Business Insurance provides a financial safety net for enterprises, retail shopkeepers, factory owners, and corporate offices. Unexpected events like fires, floods, or break-ins can disrupt operations and cause immense financial loss.',
                    'FINDEAL helps business owners compare Bharat Sookshma & Laghu Udyam Suraksha policies designed specifically for MSMEs and commercial establishments.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Needs Commercial Cover?',
                    'content' => 'Retail shopkeepers, wholesalers, factory owners, office administrators, warehouse operators, and commercial service enterprises.'
                ],
                'key_features' => [
                    ['title' => 'Shop & Office Structure', 'desc' => 'Protect commercial buildings, interiors, & glass fixtures.', 'icon' => 'building-2'],
                    ['title' => 'Stock & Inventory Cover', 'desc' => 'Cover raw materials, finished goods, & warehouse inventory.', 'icon' => 'package'],
                    ['title' => 'Machinery Breakdown', 'desc' => 'Reimbursement for sudden mechanical breakdown of heavy equipment.', 'icon' => 'cog'],
                    ['title' => 'Business Interruption', 'desc' => 'Cover lost profits & fixed standing charges during post-disaster shutdown.', 'icon' => 'trending-down'],
                    ['title' => 'Cash-in-Transit / Safe', 'desc' => 'Protect cash stolen during transport to bank or from shop cash counters.', 'icon' => 'vault'],
                    ['title' => 'Public Liability', 'desc' => 'Legal liability cover for accidental customer injury on commercial premises.', 'icon' => 'shield-check']
                ],
                'coverage_inclusions' => [
                    'Fire, explosion, lightning, earthquake, flood, & storm damage',
                    'Burglary, housebreaking, armed robbery, & cash counter theft',
                    'Electronic equipment breakdown (computers, servers, UPS)',
                    'Workmen compensation for employee workplace injuries'
                ],
                'coverage_exclusions' => [
                    'Shortage due to clerical error or inventory miscalculation',
                    'Loss caused by pollution, contamination, or wear and tear',
                    'Wilful negligence or violation of safety regulations'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Nature of Business & Occupancy', 'desc' => 'Chemical factories carry higher fire risk than IT offices.'],
                    ['title' => 'Total Declared Asset Value', 'desc' => 'Combined value of building, machinery, & stock inventory.']
                ],
                'documentation_required' => [
                    'GST Certificate & Udyam MSME Registration',
                    'Property Ownership / Lease Agreement',
                    'Stock Inventory Statement & Balance Sheet'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Up to ₹50 Crores',
                    'claim_network' => 'Dedicated Surveyors',
                    'tax_benefit' => '100% Tax Deductible',
                    'approval_speed' => 'Fast Commercial Clearance'
                ],
                'faqs' => [
                    [
                        'q' => 'Is business insurance premium tax deductible?',
                        'a' => 'Yes, premiums paid for commercial property, fire, and business insurance are 100% deductible as valid business operating expenses under IT rules.'
                    ]
                ],
                'related_slugs' => ['home-insurance', 'commercial-vehicle-insurance', 'personal-accident', 'individual-health']
            ],

            // 9. SENIOR CITIZEN HEALTH INSURANCE
            'senior-citizen-health' => [
                'category_label' => 'SPECIALIZED ELDERLY MEDICAL CARE',
                'title' => 'Senior Citizen Health Insurance Plans',
                'heading_prefix' => 'Care for Your Parents with ',
                'heading_highlight' => 'Senior Citizen Health Insurance',
                'heading_suffix' => '',
                'hero_description' => 'Dedicated medical coverage for parents above age 60 with shorter pre-existing disease waiting periods, daycare procedures, and high tax benefits under Sec 80D.',
                'hero_highlights' => [
                    'Coverage for individuals & parents aged 60 to 80+ years',
                    'Cashless treatment across 10,000+ top network hospitals',
                    'Higher tax deduction up to ₹50,000 under Section 80D',
                    'Pre-existing disease coverage with reduced waiting periods'
                ],
                'h2_title' => 'Dedicated Medical Protection for Elderly Parents',
                'overview_paragraphs' => [
                    'Senior Citizen Health Insurance is specially crafted to meet the healthcare requirements of elderly individuals aged 60 and above. As age advances, the probability of hospitalization and specialized treatments increases.',
                    'FINDEAL connects children and senior citizens with comprehensive plans offering pre-existing disease waivers, organ donor coverage, and annual health checkups.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Should Buy Senior Health Cover?',
                    'content' => 'Children buying health insurance for retired parents, and senior citizens wanting dedicated medical coverage without co-payment stress.'
                ],
                'key_features' => [
                    ['title' => 'Reduced Waiting Period', 'desc' => 'Faster pre-existing disease coverage starting from 1 to 2 years.', 'icon' => 'clock'],
                    ['title' => 'AYUSH Treatment', 'desc' => 'Cover Ayurveda, Homeopathy, & Siddha treatments in recognized hospitals.', 'icon' => 'heart-pulse'],
                    ['title' => 'Daycare Cover', 'desc' => 'Includes dialysis, chemotherapy, eye surgery, & joint treatments.', 'icon' => 'building-2'],
                    ['title' => 'Sec 80D Tax Benefit', 'desc' => 'Claim higher tax deduction up to ₹50,000 annually for senior parents.', 'icon' => 'receipt'],
                    ['title' => 'Domiciliary Care', 'desc' => 'Coverage for medical treatment taken at home under doctor advice.', 'icon' => 'home'],
                    ['title' => 'Organ Donor Cover', 'desc' => 'Covers medical expenses incurred for organ harvesting & donor surgery.', 'icon' => 'activity']
                ],
                'coverage_inclusions' => [
                    'In-patient hospital room, ICU, nursing, doctor fees, & medicines',
                    'Pre and post hospitalization medical bills up to policy limits',
                    'AYUSH alternative hospitalization care & daycare surgeries',
                    'Emergency ambulance services & organ donor expenses'
                ],
                'coverage_exclusions' => [
                    'Pre-existing conditions during the initial waiting period',
                    'Non-prescription supplements, tonics, & cosmetic procedures',
                    'Dental treatment unless caused by accidental trauma'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Exact Age & Pre-Existing Illnesses', 'desc' => 'Detailed health disclosures help select plans with minimal co-payment.']
                ],
                'documentation_required' => [
                    'Senior Citizen Age Proof (PAN, Passport, Aadhaar)',
                    'Medical Checkup & Lab Reports',
                    'KYC of primary payer'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Up to ₹50 Lakhs',
                    'claim_network' => '10,000+ Hospitals',
                    'tax_benefit' => 'Sec 80D (Up to ₹50,000)',
                    'approval_speed' => 'Fast Clear Issue'
                ],
                'faqs' => [
                    [
                        'q' => 'What is co-payment in senior citizen health insurance?',
                        'a' => 'Co-payment is a predefined percentage (e.g. 10% to 20%) of the claim amount that the policyholder agrees to pay out-of-pocket, while the insurer pays the remaining balance.'
                    ]
                ],
                'related_slugs' => ['individual-health', 'family-health', 'critical-illness', 'term-life']
            ],

            // 10. CRITICAL ILLNESS INSURANCE
            'critical-illness' => [
                'category_label' => 'LUMP SUM ILLNESS PROTECTION',
                'title' => 'Critical Illness Insurance Plans',
                'heading_prefix' => 'Safeguard Health & Wealth with ',
                'heading_highlight' => 'Critical Illness Insurance',
                'heading_suffix' => '',
                'hero_description' => 'Lump sum cash payout upon diagnosis of 36+ major critical illnesses including cancer, heart attack, kidney failure, and stroke.',
                'hero_highlights' => [
                    '100% lump sum payout directly on first diagnosis',
                    'Coverage for 36+ critical conditions (Cancer, Stroke, Bypass)',
                    'Income replacement buffer during prolonged medical recovery',
                    'Tax deduction benefits under Section 80D'
                ],
                'h2_title' => 'Financial Cushion Against Major Life-Threatening Diseases',
                'overview_paragraphs' => [
                    'A Critical Illness Insurance policy pays a guaranteed 100% lump sum benefit upon the first diagnosis of covered severe medical conditions. Unlike regular health insurance which pays actual hospital bills, critical illness payouts can be used for living expenses, overseas treatment, or debt payments.',
                    'FINDEAL connects individuals with standalone critical illness policies and term insurance add-on riders from top Indian insurers.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Should Buy Critical Illness Cover?',
                    'content' => 'Individuals with family medical history of cancer or heart disease, primary earning members, and high-stress working professionals.'
                ],
                'key_features' => [
                    ['title' => 'Lump Sum Payout', 'desc' => 'Receive 100% cash payout upfront upon diagnosis confirmation.', 'icon' => 'coins'],
                    ['title' => '36+ Illnesses Covered', 'desc' => 'Covers Cancer, Heart Attack, Kidney Failure, Paralysis, & Organ Transplant.', 'icon' => 'activity'],
                    ['title' => 'Income Replacement', 'desc' => 'Use cash payout to cover monthly living expenses & lost income.', 'icon' => 'shield-check'],
                    ['title' => 'Sec 80D Tax Benefit', 'desc' => 'Avail additional tax deduction up to ₹25,000 under Section 80D.', 'icon' => 'receipt'],
                    ['title' => 'No Hospital Bills Needed', 'desc' => 'Payout triggered by medical diagnostic report alone.', 'icon' => 'file-text'],
                    ['title' => 'Worldwide Treatment', 'desc' => 'Funds can be utilized for specialized treatment anywhere globally.', 'icon' => 'globe']
                ],
                'coverage_inclusions' => [
                    'Cancer of specified severity & major organ transplants',
                    'First heart attack, open chest CABG, & stroke resulting in permanent symptoms',
                    'End-stage kidney failure requiring regular dialysis',
                    'Major burns, coma, permanent paralysis, & blindness'
                ],
                'coverage_exclusions' => [
                    'Pre-existing critical illnesses before policy inception',
                    'Diagnoses made within the initial 90-day policy waiting period',
                    'Death occurring within 30-day survival period post diagnosis (plan dependent)',
                    'Conditions caused by substance abuse, alcohol, or self-harm'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Age & Family History', 'desc' => 'Buying critical illness cover early secures lower fixed rates.']
                ],
                'documentation_required' => [
                    'Medical Diagnostic Reports confirming illness',
                    'Doctor Consultation Certificate',
                    'KYC & Bank Account Details for direct transfer'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Up to ₹50 Lakhs Cash',
                    'claim_network' => 'Lump Sum Payout',
                    'tax_benefit' => 'Sec 80D Eligible',
                    'approval_speed' => 'Fast Report Settlement'
                ],
                'faqs' => [
                    [
                        'q' => 'How does critical illness insurance differ from regular health insurance?',
                        'a' => 'Regular health insurance reimburses actual hospital room and doctor bills. Critical illness insurance pays a fixed 100% cash lump sum regardless of actual hospital expense.'
                    ]
                ],
                'related_slugs' => ['individual-health', 'family-health', 'term-life', 'personal-accident']
            ],

            // 11. PERSONAL ACCIDENT INSURANCE
            'personal-accident' => [
                'category_label' => 'ACCIDENTAL DISABILITY & DEATH COVER',
                'title' => 'Personal Accident Insurance Plans',
                'heading_prefix' => 'Protect Your Income with ',
                'heading_highlight' => 'Personal Accident Insurance',
                'heading_suffix' => '',
                'hero_description' => 'Worldwide 24/7 protection against accidental death, total permanent disability, partial disability, and daily hospital cash benefits.',
                'hero_highlights' => [
                    'High sum assured up to ₹1 Crore at low annual premium',
                    '100% payout for Accidental Death & Permanent Total Disability',
                    'Weekly income replacement allowance during temporary disability',
                    'Child education & fracture care benefit riders'
                ],
                'h2_title' => 'Complete Income Protection Against Accidental Risks',
                'overview_paragraphs' => [
                    'Personal Accident Insurance provides round-the-clock financial security against unexpected road, workplace, or household accidents. While regular health insurance covers hospital bills, personal accident policies replace lost income caused by temporary or permanent disability.',
                    'FINDEAL facilitates instant paperless personal accident covers with high sum assured options and global coverage.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Needs Personal Accident Cover?',
                    'content' => 'Daily commuters, factory supervisors, site engineers, delivery personnel, and active working professionals.'
                ],
                'key_features' => [
                    ['title' => 'Accidental Death Cover', 'desc' => '100% sum assured payout to family nominee upon accidental demise.', 'icon' => 'shield-alert'],
                    ['title' => 'Permanent Disability', 'desc' => '100% payout for loss of limbs, eyesight, or permanent disability.', 'icon' => 'activity'],
                    ['title' => 'Weekly Income Benefit', 'desc' => 'Weekly cash payout during temporary confinement at home.', 'icon' => 'calendar'],
                    ['title' => 'Child Education Benefit', 'desc' => 'Lump sum educational grant for surviving children.', 'icon' => 'graduation-cap'],
                    ['title' => 'Fracture Care Add-On', 'desc' => 'Fixed cash compensation for bone fractures & dislocations.', 'icon' => 'heart-pulse'],
                    ['title' => 'Worldwide Protection', 'desc' => 'Cover valid 24/7 anywhere across the globe.', 'icon' => 'globe']
                ],
                'coverage_inclusions' => [
                    'Accidental death resulting from road, rail, or workplace accidents',
                    'Permanent total & partial disability (loss of sight, limbs, hearing)',
                    'Temporary total disability weekly allowance',
                    'Accidental medical hospitalization expenses'
                ],
                'coverage_exclusions' => [
                    'Natural death or illness un-related to accident',
                    'Accidents while under influence of alcohol or intoxicating drugs',
                    'Participation in illegal acts, riots, or professional racing'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Occupational Risk Category', 'desc' => 'Desk jobs carry lower risk categories than construction site engineers.']
                ],
                'documentation_required' => [
                    'FIR Copy / Police Report (for claims)',
                    'Medical Disability Certificate / Death Certificate',
                    'KYC of policyholder / nominee'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Up to ₹1 Crore',
                    'claim_network' => 'Worldwide 24/7',
                    'tax_benefit' => 'Income Protection',
                    'approval_speed' => 'Instant Digital Issue'
                ],
                'faqs' => [
                    [
                        'q' => 'Does personal accident insurance cover hospital bills?',
                        'a' => 'Most personal accident policies include accidental medical reimbursement riders to cover hospitalization expenses caused by an accident.'
                    ]
                ],
                'related_slugs' => ['term-life', 'individual-health', 'car-insurance', 'two-wheeler-insurance']
            ],

            // 12. COMMERCIAL VEHICLE INSURANCE
            'commercial-vehicle-insurance' => [
                'category_label' => 'FLEET & TRUCK INSURANCE',
                'title' => 'Commercial Vehicle Insurance Plans',
                'heading_prefix' => 'Insure Commercial Fleets with ',
                'heading_highlight' => 'Commercial Vehicle Insurance',
                'heading_suffix' => '',
                'hero_description' => 'Comprehensive & Third-Party insurance for commercial trucks, tippers, buses, taxis, and logistics fleets with high LTV and fast claim settlement.',
                'hero_highlights' => [
                    'Coverage for trucks, tippers, buses, taxis, & delivery vans',
                    'Third-party legal liability & driver personal accident cover',
                    'Cashless repairs across commercial vehicle workshop networks',
                    'Towing assistance & fleet owner discounts'
                ],
                'h2_title' => 'Protecting Commercial Transporters & Logistics Fleets',
                'overview_paragraphs' => [
                    'Commercial Vehicle Insurance provides mandatory third-party liability and accidental damage protection for goods vehicles, passenger buses, taxis, and heavy construction equipment.',
                    'FINDEAL coordinates with leading motor underwriters to deliver competitive fleet insurance quotes, fast survey clearance, and hassle-free renewals.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Needs Commercial Vehicle Cover?',
                    'content' => 'Transport operators, logistics providers, taxi owners, school bus operators, and commercial fleet owners.'
                ],
                'key_features' => [
                    ['title' => 'Goods Vehicle Cover', 'desc' => 'Insure light, medium, & heavy commercial trucks.', 'icon' => 'truck'],
                    ['title' => 'Passenger Vehicle Cover', 'desc' => 'Specialized insurance for taxis, cabs, & commercial buses.', 'icon' => 'bus'],
                    ['title' => 'Third-Party Liability', 'desc' => 'Mandatory legal cover for road accidents & property damage.', 'icon' => 'shield-check'],
                    ['title' => 'Paid Driver Cover', 'desc' => 'Personal accident cover for commercial drivers & cleaners.', 'icon' => 'user-check'],
                    ['title' => 'Towing Support', 'desc' => 'Towing reimbursement for heavy breakdown recovery.', 'icon' => 'wrench'],
                    ['title' => 'Fleet Discounts', 'desc' => 'Special discounted rates for multi-vehicle fleet renewals.', 'icon' => 'layers']
                ],
                'coverage_inclusions' => [
                    'Accidental collision damage to vehicle body & chassis',
                    'Total vehicle theft or burglary reimbursement',
                    'Fire, explosion, lightning, & flood damage',
                    'Third-party property damage & bodily injury claims'
                ],
                'coverage_exclusions' => [
                    'Overloading beyond permitted RTO weight capacity',
                    'Driving without commercial driving license (Badge)',
                    'Using vehicle outside designated commercial route permit'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Vehicle Gross Weight & Seating Capacity', 'desc' => 'Tonnage and passenger seating capacity determine third-party rates.']
                ],
                'documentation_required' => [
                    'Commercial Vehicle RC Book & Fitness Certificate',
                    'Commercial Driving License & Permit',
                    'Previous Policy Copy'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Based on Vehicle IDV',
                    'claim_network' => 'Commercial Garages',
                    'tax_benefit' => '100% Business Expense',
                    'approval_speed' => 'Fast Commercial Renewal'
                ],
                'faqs' => [
                    [
                        'q' => 'Is commercial vehicle insurance tax deductible?',
                        'a' => 'Yes, commercial vehicle insurance premiums are fully deductible as business operational expenses.'
                    ]
                ],
                'related_slugs' => ['car-insurance', 'two-wheeler-insurance', 'business-insurance', 'personal-accident']
            ],

            // 13. SAVINGS & PROTECTION PLANS
            'savings-protection' => [
                'category_label' => 'SAVINGS & GUARANTEED RETURNS LIFE PLAN',
                'title' => 'Savings & Protection Life Plans',
                'heading_prefix' => 'Grow Wealth with ',
                'heading_highlight' => 'Savings & Protection Plans',
                'heading_suffix' => '',
                'hero_description' => 'Guaranteed tax-free returns combined with life insurance cover to fund long-term milestones like children higher education and retirement.',
                'hero_highlights' => [
                    'Guaranteed lump sum or regular income payouts',
                    'Life cover protection throughout the policy term',
                    'Tax savings on premium under Sec 80C & payout under Sec 10(10D)',
                    'Flexible premium payment terms (5, 7, or 10 years)'
                ],
                'h2_title' => 'Building Long-Term Wealth with Life Insurance Security',
                'overview_paragraphs' => [
                    'Savings and Protection Plans combine life insurance coverage with disciplined wealth accumulation. They offer guaranteed maturity payouts or annual income streams to secure future milestones.',
                    'FINDEAL provides access to top-rated endowment and guaranteed income plans from leading Indian life insurers.'
                ],
                'who_should_buy' => [
                    'title' => 'Who Should Invest?',
                    'content' => 'Parents planning children higher education funds, individuals seeking capital protection with guaranteed returns, and investors building retirement corpuses.'
                ],
                'key_features' => [
                    ['title' => 'Guaranteed Maturity', 'desc' => 'Fixed payout schedule unaffected by stock market volatility.', 'icon' => 'piggy-bank'],
                    ['title' => 'Life Insurance Cover', 'desc' => 'Financial protection for family throughout the policy term.', 'icon' => 'shield-check'],
                    ['title' => 'Sec 80C Tax Relief', 'desc' => 'Deduct up to ₹1.5 Lakhs annually under Section 80C.', 'icon' => 'receipt'],
                    ['title' => 'Sec 10(10D) Tax-Free', 'desc' => 'Maturity proceeds are 100% exempt from income tax.', 'icon' => 'award'],
                    ['title' => 'Limited Pay Options', 'desc' => 'Pay premium for 5 to 7 years & enjoy benefits up to 20 years.', 'icon' => 'calendar'],
                    ['title' => 'Loan Facility', 'desc' => 'Avail policy loan against surrender value during emergency.', 'icon' => 'coins']
                ],
                'coverage_inclusions' => [
                    'Maturity benefit (Sum Assured on Maturity + Guaranteed Additions)',
                    'Death benefit payout (Sum Assured on Death) if demise occurs during term',
                    'Waiver of premium rider on accidental disability'
                ],
                'coverage_exclusions' => [
                    'Suicide within 12 months of policy inception'
                ],
                'factors_affecting_premium' => [
                    ['title' => 'Policy Term & Premium Term', 'desc' => 'Longer policy terms compound higher guaranteed additions.']
                ],
                'documentation_required' => [
                    'PAN Card & Aadhaar Card',
                    'Bank Account Passbook / Cancelled Cheque',
                    'Income Proof (ITR / Form 16)'
                ],
                'snapshot_stats' => [
                    'max_sum_insured' => 'Customized to Plan',
                    'claim_network' => 'Guaranteed Insurer',
                    'tax_benefit' => 'Sec 80C & Sec 10(10D)',
                    'approval_speed' => 'Fast Clearance'
                ],
                'faqs' => [
                    [
                        'q' => 'Are maturity payouts from savings plans tax-free?',
                        'a' => 'Yes, maturity payouts under eligible life insurance savings plans are 100% tax-free under Section 10(10D) of the Income Tax Act.'
                    ]
                ],
                'related_slugs' => ['term-life', 'individual-health', 'family-health', 'senior-citizen-health']
            ]
        ];
    }
}
