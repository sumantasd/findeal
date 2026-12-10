<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Partner;
use App\Models\PartnerKyc;
use App\Models\LoanCategory;
use App\Models\Lender;
use App\Models\LoanProduct;
use App\Models\LoanScheme;
use App\Models\Lead;
use App\Models\LoanApplication;
use App\Models\Sanction;
use App\Models\Disbursement;
use App\Models\Commission;
use App\Models\Faq;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles & Permissions
        $roles = [
            'super_admin' => 'Super Administrator',
            'admin' => 'Administrator',
            'employee' => 'FINDEAL Employee',
            'partner' => 'DSA Partner',
            'customer' => 'Customer'
        ];

        foreach ($roles as $key => $name) {
            Role::firstOrCreate(['name' => $key], ['display_name' => $name, 'description' => "$name role"]);
        }

        // 2. Default Users for all 5 roles
        $superAdminUser = User::firstOrCreate(['email' => 'superadmin@findeal.in'], [
            'name' => 'Super Administrator',
            'phone' => '9876543210',
            'role' => 'super_admin',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $adminUser = User::firstOrCreate(['email' => 'admin@findeal.in'], [
            'name' => 'System Admin',
            'phone' => '9876543211',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $employeeUser = User::firstOrCreate(['email' => 'employee@findeal.in'], [
            'name' => 'Rajesh Kumar',
            'phone' => '9876543212',
            'role' => 'employee',
            'code' => 'EMP-1001',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $partnerUser = User::firstOrCreate(['email' => 'partner@findeal.in'], [
            'name' => 'Amit Sharma',
            'phone' => '9876543213',
            'role' => 'partner',
            'code' => 'DSA-5001',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $customerUser = User::firstOrCreate(['email' => 'customer@findeal.in'], [
            'name' => 'Priya Verma',
            'phone' => '9876543214',
            'role' => 'customer',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        // Profiles
        $customer = Customer::firstOrCreate(['user_id' => $customerUser->id], [
            'pan_number' => 'ABCDE1234F',
            'aadhaar_number' => '123456789012',
            'dob' => '1992-05-15',
            'gender' => 'Female',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'pincode' => '400001',
            'employment_type' => 'Salaried',
            'monthly_income' => 85000.00,
            'company_name' => 'TCS Digital',
            'bank_name' => 'HDFC Bank',
            'address' => 'Flat 402, Sunshine Heights, Andheri West, Mumbai',
        ]);

        $employee = Employee::firstOrCreate(['user_id' => $employeeUser->id], [
            'employee_code' => 'EMP-1001',
            'department' => 'Credit Operations',
            'designation' => 'Senior Loan Officer',
            'joining_date' => '2023-01-10',
            'salary' => 65000.00,
        ]);

        $partner = Partner::firstOrCreate(['user_id' => $partnerUser->id], [
            'partner_code' => 'DSA-5001',
            'company_name' => 'Apex Financial Advisory',
            'business_type' => 'Proprietorship',
            'pan_number' => 'XYZPS9876K',
            'gst_number' => '27XYZPS9876K1Z5',
            'bank_name' => 'ICICI Bank',
            'account_number' => '001105001234',
            'ifsc_code' => 'ICIC0000011',
            'tier' => 'Gold',
            'total_earnings' => 124500.00,
        ]);

        PartnerKyc::firstOrCreate(['partner_id' => $partner->id], [
            'verification_status' => 'verified',
            'verified_at' => now(),
        ]);

        // 3. Complete Loan Categories (19 categories)
        $categoriesData = [
            ['name' => 'Salaried Personal Loan', 'slug' => 'personal-loan', 'icon' => 'wallet', 'description' => 'Unsecured salaried personal loans up to ₹50 Lakhs with minimal documentation and instant sanction.'],
            ['name' => 'Business Loan', 'slug' => 'business-loan', 'icon' => 'briefcase', 'description' => 'Collateral-free business expansion funding up to ₹1 Crore for SMEs and entrepreneurs.'],
            ['name' => 'Commercial Loan', 'slug' => 'commercial-loan', 'icon' => 'building-2', 'description' => 'High-value commercial financing for office purchases, warehouses and infrastructure projects.'],
            ['name' => 'MSME Loan', 'slug' => 'msme-loan', 'icon' => 'factory', 'description' => 'Government-backed and institutional loans tailored for registered MSME units.'],
            ['name' => 'Working Capital Loan', 'slug' => 'working-capital-loan', 'icon' => 'banknote', 'description' => 'Overdrafts and term loans to maintain smooth daily business operational cashflows.'],
            ['name' => 'Professional Loan', 'slug' => 'professional-loan', 'icon' => 'user-check', 'description' => 'Specialized funding for Chartered Accountants, Lawyers, Engineers, and Consultants.'],
            ['name' => 'Doctor Loan', 'slug' => 'doctor-loan', 'icon' => 'stethoscope', 'description' => 'Customized financial solutions for medical practitioners and hospital equipment purchase.'],
            ['name' => 'Home Loan', 'slug' => 'home-loan', 'icon' => 'home', 'description' => 'Affordable home loans starting at 8.50% p.a. for buying, constructing or balance transfer.'],
            ['name' => 'Loan Against Property', 'slug' => 'loan-against-property', 'icon' => 'landmark', 'description' => 'Unlock high-value funding up to ₹15 Crores by mortgaging your residential or commercial property.'],
            ['name' => 'Mortgage Loan', 'slug' => 'mortgage-loan', 'icon' => 'building', 'description' => 'Secured loan solutions against commercial real estate and industrial plots.'],
            ['name' => 'Gold Loan', 'slug' => 'gold-loan', 'icon' => 'coins', 'description' => 'Instant cash against gold ornaments with lowest interest rates and safe storage.'],
            ['name' => 'Loan Against Securities', 'slug' => 'loan-against-securities', 'icon' => 'shield-check', 'description' => 'Quick liquidity against mutual funds, stocks, and insurance policies without selling assets.'],
            ['name' => 'Car Loan', 'slug' => 'car-loan', 'icon' => 'car', 'description' => 'New car finance up to 100% on-road price with flexible tenure up to 7 years.'],
            ['name' => 'Used Car Loan', 'slug' => 'used-car-loan', 'icon' => 'car', 'description' => 'Pre-owned vehicle financing with easy evaluation and quick disbursal.'],
            ['name' => 'Commercial Vehicle Loan', 'slug' => 'commercial-vehicle-loan', 'icon' => 'truck', 'description' => 'Finance for buses, trucks, tippers, and fleet expansion for logistics businesses.'],
            ['name' => 'Two-Wheeler Loan', 'slug' => 'two-wheeler-loan', 'icon' => 'bike', 'description' => 'Instant bike and scooter financing with up to 95% funding and low EMIs.'],
            ['name' => 'Education Loan', 'slug' => 'education-loan', 'icon' => 'graduation-cap', 'description' => 'Study abroad and domestic higher education loans covering tuition and living costs.'],
            ['name' => 'Debt Consolidation Loan', 'slug' => 'debt-consolidation-loan', 'icon' => 'scale', 'description' => 'Combine multiple high-interest debts into a single manageable monthly EMI with lower interest.'],
            ['name' => 'Loan Against Fixed Deposit', 'slug' => 'loan-against-fd', 'icon' => 'lock', 'description' => 'Instant loan up to 90% of your fixed deposit value without breaking your deposit.'],
        ];

        foreach ($categoriesData as $index => $cat) {
            LoanCategory::firstOrCreate(['slug' => $cat['slug']], array_merge($cat, ['sort_order' => $index + 1]));
        }

        // 4. Lenders
        $lendersData = [
            ['name' => 'HDFC Bank', 'slug' => 'hdfc-bank', 'type' => 'Bank', 'min_interest_rate' => 10.50, 'max_interest_rate' => 21.00, 'processing_fee_pct' => 1.50, 'rating' => 4.9],
            ['name' => 'ICICI Bank', 'slug' => 'icici-bank', 'type' => 'Bank', 'min_interest_rate' => 10.65, 'max_interest_rate' => 20.00, 'processing_fee_pct' => 1.25, 'rating' => 4.8],
            ['name' => 'Axis Bank', 'slug' => 'axis-bank', 'type' => 'Bank', 'min_interest_rate' => 10.49, 'max_interest_rate' => 22.00, 'processing_fee_pct' => 1.50, 'rating' => 4.7],
            ['name' => 'State Bank of India', 'slug' => 'state-bank-of-india', 'type' => 'Bank', 'min_interest_rate' => 8.50, 'max_interest_rate' => 14.50, 'processing_fee_pct' => 0.50, 'rating' => 4.9],
            ['name' => 'Bajaj Finserv', 'slug' => 'bajaj-finserv', 'type' => 'NBFC', 'min_interest_rate' => 11.00, 'max_interest_rate' => 24.00, 'processing_fee_pct' => 2.00, 'rating' => 4.6],
            ['name' => 'Tata Capital', 'slug' => 'tata-capital', 'type' => 'NBFC', 'min_interest_rate' => 10.99, 'max_interest_rate' => 21.50, 'processing_fee_pct' => 1.75, 'rating' => 4.6],
            ['name' => 'Kotak Mahindra Bank', 'slug' => 'kotak-bank', 'type' => 'Bank', 'min_interest_rate' => 10.99, 'max_interest_rate' => 20.50, 'processing_fee_pct' => 1.50, 'rating' => 4.8],
            ['name' => 'IDFC FIRST Bank', 'slug' => 'idfc-first-bank', 'type' => 'Bank', 'min_interest_rate' => 10.75, 'max_interest_rate' => 22.00, 'processing_fee_pct' => 1.50, 'rating' => 4.7],
            ['name' => 'Muthoot Finance', 'slug' => 'muthoot-finance', 'type' => 'NBFC', 'min_interest_rate' => 12.00, 'max_interest_rate' => 24.00, 'processing_fee_pct' => 1.00, 'rating' => 4.4],
        ];

        foreach ($lendersData as $lender) {
            Lender::firstOrCreate(['slug' => $lender['slug']], array_merge($lender, [
                'min_loan_amount' => 50000,
                'max_loan_amount' => 50000000,
                'min_tenure_months' => 12,
                'max_tenure_months' => 360,
                'features' => ['100% Digital Process', 'Zero Foreclosure Charge options', 'Fast Disbursal within 24 Hours'],
                'description' => $lender['name'] . ' offers competitive interest rates and seamless loan disbursals.'
            ]));
        }

        // 5. Populate LoanProducts for ALL categories
        $allCategories = LoanCategory::all();
        $hdfc = Lender::where('slug', 'hdfc-bank')->first();
        $sbi = Lender::where('slug', 'state-bank-of-india')->first();

        foreach ($allCategories as $cat) {
            $product = LoanProduct::firstOrCreate(['slug' => $cat->slug], [
                'category_id' => $cat->id,
                'name' => $cat->name,
                'short_description' => $cat->description,
                'full_description' => "FINDEAL " . $cat->name . " offers flexible repayment options, attractive interest rates, and minimal paperwork. Apply online to get instant approval from top partner financial institutions.",
                'min_amount' => $cat->slug === 'home-loan' || $cat->slug === 'loan-against-property' ? 500000 : 50000,
                'max_amount' => $cat->slug === 'loan-against-property' ? 150000000 : ($cat->slug === 'home-loan' ? 50000000 : 5000000),
                'min_rate' => $cat->slug === 'home-loan' ? 8.50 : 10.49,
                'max_rate' => 21.00,
                'min_tenure' => 12,
                'max_tenure' => $cat->slug === 'home-loan' ? 360 : 60,
                'processing_fee' => '1.0% to 2.5%',
                'eligibility_criteria' => "1. Applicant must be an Indian citizen aged between 21 and 65 years.\n2. Minimum monthly income of ₹25,000 for salaried or ₹4 Lakhs annual turnover for self-employed.\n3. CIBIL score of 700 or above for optimal interest rates.\n4. At least 1 year of continuous employment or 2 years of business vintage.",
                'required_documents' => "1. Proof of Identity: PAN Card, Aadhaar Card, Passport or Voter ID.\n2. Proof of Address: Recent Utility Bill, Aadhaar, Passport, or Rent Agreement.\n3. Income Proof: Last 3 months Salary Slips (Salaried) or 2 years ITR with P&L (Self-Employed).\n4. Bank Statements: Last 6 months operational bank account statement.\n5. Property/Asset Documents: Relevant title deeds, registration certificates, or security proofs where applicable.",
                'is_featured' => in_array($cat->slug, ['personal-loan', 'home-loan', 'business-loan', 'car-loan']),
            ]);

            if ($hdfc) {
                LoanScheme::firstOrCreate([
                    'product_id' => $product->id,
                    'lender_id' => $hdfc->id,
                ], [
                    'scheme_name' => 'HDFC Preferred ' . $product->name,
                    'interest_rate' => $product->min_rate,
                    'min_cibil_score' => 750,
                    'min_income' => 30000,
                    'processing_fee_text' => '1.5% + GST',
                    'tenure_options' => '12 to 60 Months',
                ]);
            }

            if ($sbi) {
                LoanScheme::firstOrCreate([
                    'product_id' => $product->id,
                    'lender_id' => $sbi->id,
                ], [
                    'scheme_name' => 'SBI Advantage ' . $product->name,
                    'interest_rate' => max(8.50, $product->min_rate - 0.20),
                    'min_cibil_score' => 700,
                    'min_income' => 25000,
                    'processing_fee_text' => '0.5% Special Offer',
                    'tenure_options' => '12 to 84 Months',
                ]);
            }
        }

        // 6. FAQs
        $faqsData = [
            [
                'question' => 'What is the minimum CIBIL score required for a loan on FINDEAL?',
                'answer' => 'Most partner banks require a minimum CIBIL score of 700. Applicants with a score of 650+ may also qualify subject to income verification.',
            ],
            [
                'question' => 'How quickly is the loan amount disbursed?',
                'answer' => 'Personal loans and instant credit lines are disbursed within 24 hours of approval. Secured loans like Home Loans or LAP take 3 to 7 working days.',
            ],
            [
                'question' => 'Are there any hidden fees when applying through FINDEAL?',
                'answer' => 'No. FINDEAL offers complete fee transparency. All processing fees and terms are communicated upfront prior to loan agreement signing.',
            ],
            [
                'question' => 'Can I prepay or foreclose my loan early?',
                'answer' => 'Yes. Most floating-rate home loans have zero foreclosure charges as per RBI guidelines. Personal and business loans may attract a nominal 2-4% foreclosure fee depending on lender terms.',
            ],
        ];

        $personalCat = LoanCategory::where('slug', 'personal-loan')->first();
        foreach ($faqsData as $faq) {
            Faq::firstOrCreate(['question' => $faq['question']], array_merge($faq, ['category_id' => $personalCat->id ?? 1]));
        }

        // 7. Blogs
        $blogCategory = BlogCategory::firstOrCreate(['slug' => 'loan-guides'], ['name' => 'Loan Guides']);

        Blog::firstOrCreate(['slug' => '5-tips-to-boost-cibil-score-before-loan-application'], [
            'category_id' => $blogCategory->id,
            'title' => '5 Essential Tips to Boost Your CIBIL Score Before Applying for a Loan',
            'excerpt' => 'Learn how paying credit card bills on time and maintaining low credit utilization can secure low-interest loans on FINDEAL.',
            'content' => '<p>A high CIBIL score is the single most important factor for getting fast loan approval at the lowest interest rates in India. Here are 5 practical steps to improve your credit score today...</p>',
            'author_id' => $adminUser->id,
            'is_published' => true,
            'published_at' => now(),
        ]);

        Blog::firstOrCreate(['slug' => 'how-to-choose-the-best-credit-card-in-india'], [
            'category_id' => $blogCategory->id,
            'title' => 'How to Choose the Best Credit Card in India for Cashbacks and Rewards',
            'excerpt' => 'Compare lifetime free credit cards, cashback cards, and travel rewards to find the card that fits your spending habits.',
            'content' => '<p>Choosing the right credit card can save you thousands of rupees annually through cashbacks, airport lounge access, and reward points. Here is a complete beginner guide...</p>',
            'author_id' => $adminUser->id,
            'is_published' => true,
            'published_at' => now(),
        ]);

        // 8. System Settings
        $settingsData = [
            ['key' => 'site_name', 'value' => 'FINDEAL', 'group' => 'general', 'label' => 'Website Name'],
            ['key' => 'site_tagline', 'value' => 'Find the Right Financial Solution', 'group' => 'general', 'label' => 'Tagline'],
            ['key' => 'support_email', 'value' => 'support@findeal.in', 'group' => 'contact', 'label' => 'Support Email'],
            ['key' => 'support_phone', 'value' => '+91 96476 80707', 'group' => 'contact', 'label' => 'Support Phone'],
            ['key' => 'office_address', 'value' => 'FINDEAL Tower, Financial District, BKC, Mumbai, Maharashtra 400051', 'group' => 'contact', 'label' => 'Head Office Address'],
        ];

        foreach ($settingsData as $set) {
            Setting::firstOrCreate(['key' => $set['key']], $set);
        }
    }
}
