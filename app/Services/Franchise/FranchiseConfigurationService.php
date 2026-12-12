<?php

namespace App\Services\Franchise;

use App\Models\PartnerFranchiseApplication;
use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;

class FranchiseConfigurationService
{
    public const DEFAULT_BASE_FEE = 8449.00;
    public const DEFAULT_GST_RATE = 18.00;
    public const DEFAULT_AGREEMENT_VERSION = 'v1.0';

    public const DEFAULT_APPLICANT_CATEGORIES = [
        'CSC Centre Owner',
        'Cyber Cafe Owner',
        'Online Service Centre Owner',
        'Existing Business Owner',
        'Fresher',
        'Other',
    ];

    public function getBaseFee(): float
    {
        $val = Setting::get('franchise_fee_base');
        if ($val !== null && is_numeric($val) && (float) $val > 0) {
            return round((float) $val, 2);
        }
        return self::DEFAULT_BASE_FEE;
    }

    public function getGstRate(): float
    {
        $val = Setting::get('franchise_gst_rate');
        if ($val !== null && is_numeric($val) && (float) $val >= 0) {
            return round((float) $val, 2);
        }
        return self::DEFAULT_GST_RATE;
    }

    public function getFeeBreakdown(): array
    {
        $base = $this->getBaseFee();
        $gstRate = $this->getGstRate();
        $gstAmount = round($base * ($gstRate / 100), 2);
        $total = round($base + $gstAmount, 2);

        return [
            'purpose' => 'Franchise Fee',
            'base_amount' => $base,
            'gst_rate' => $gstRate,
            'gst_amount' => $gstAmount,
            'total_amount' => $total,
        ];
    }

    public function getApplicantCategories(): array
    {
        $raw = Setting::get('franchise_applicant_categories');
        if (!empty($raw)) {
            $items = array_values(array_unique(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $raw) ?: []))));
            if (!empty($items)) {
                return $items;
            }
        }
        return self::DEFAULT_APPLICANT_CATEGORIES;
    }

    public function getAgreementVersion(): string
    {
        return (string) (Setting::get('franchise_agreement_version') ?: self::DEFAULT_AGREEMENT_VERSION);
    }

    public function getAgreementTemplate(): string
    {
        $custom = Setting::get('franchise_agreement_content');
        if (!empty($custom)) {
            return $custom;
        }

        return <<<'TEXT'
FINDEAL AUTHORIZED LOAN SERVICE CENTRE (FRANCHISE PARTNER) ELECTRONIC ACCEPTANCE AGREEMENT

Agreement Reference: {{application_no}}
Agreement Version: {{agreement_version}}
Acceptance Date: {{agreement_date}}

BETWEEN:
Findeal Financial Services Private Limited ("FINDEAL").

AND:
Applicant Name: {{applicant_name}}
Business / Centre Name: {{business_name}}
Applicant Category: {{applicant_category}}
Registered Mobile Number: {{mobile}}
Residential Address: {{residential_address}}
Business / Centre Address: {{business_address}}

1. ROLE & AUTHORIZATION:
The Applicant agrees to operate strictly as an Authorized FINDEAL Franchise Partner / Loan Service Centre for borrower lead facilitation, preliminary document collection, and coordination with FINDEAL and its empanelled banks/NBFCs. Final credit underwriting, sanction, and disbursement rest solely with the respective lending institution.

2. COMPLIANCE & KYC INTEGRITY:
The Franchise Partner shall verify customer consent before submitting leads and shall ensure that all KYC, income, and property documents uploaded through the FINDEAL Partner Portal are genuine and unaltered.

3. FRANCHISE FEE & ACTIVATION:
The one-time Franchise Fee of ₹{{base_fee}} + applicable GST is payable for onboarding, portal provisioning, compliance verification, and partner training. Partner Code activation and operational portal access remain subject to successful KYC verification and Admin approval.

4. CONFIDENTIALITY & DATA PROTECTION:
All borrower financial data, PAN, Aadhaar, and bank records accessed during facilitation shall remain strictly confidential.

5. ELECTRONIC ACCEPTANCE DISCLOSURE:
This acceptance is confirmed via mobile OTP verification and recorded with timestamp, IP address, and audit metadata. OTP-based electronic acceptance is not a legally recognized Digital Signature Certificate (DSC) or Aadhaar eSign under the Information Technology Act, 2000.
TEXT;
    }

    public function renderAgreementForApplication(PartnerFranchiseApplication $app): string
    {
        $fee = $this->getFeeBreakdown();
        $resAddress = trim(implode(', ', array_filter([
            $app->residential_address,
            $app->village_town,
            $app->gram_panchayat ? 'GP: ' . $app->gram_panchayat : null,
            $app->block ? 'Block: ' . $app->block : null,
            $app->district,
            $app->state,
            $app->pincode,
        ])));

        $replacements = [
            '{{application_no}}' => $app->application_no,
            '{{agreement_version}}' => $this->getAgreementVersion(),
            '{{agreement_date}}' => now()->format('d M, Y'),
            '{{applicant_name}}' => $app->full_name,
            '{{business_name}}' => $app->business_name ?: $app->full_name,
            '{{applicant_category}}' => $app->applicant_category,
            '{{mobile}}' => '+91 ' . $app->phone,
            '{{residential_address}}' => $resAddress ?: 'N/A',
            '{{business_address}}' => $app->business_address ?: ($resAddress ?: 'N/A'),
            '{{base_fee}}' => number_format($fee['base_amount'], 2),
        ];

        return strtr($this->getAgreementTemplate(), $replacements);
    }

    public function getLocationTree(): array
    {
        $raw = Setting::get('franchise_locations_json');
        if (!empty($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        return [];
    }

    public function getPartnerCodePrefix(): string
    {
        return strtoupper(trim((string) (Setting::get('franchise_partner_code_prefix') ?: 'PRT')));
    }

    public function getRazorpayKeyId(): string
    {
        return (string) (Setting::get('razorpay_key_id') ?: config('services.razorpay.key_id', ''));
    }

    public function getRazorpayKeySecret(): string
    {
        $enc = Setting::get('razorpay_key_secret_encrypted');
        if (!empty($enc)) {
            try {
                return Crypt::decryptString($enc);
            } catch (\Throwable $e) {
                return '';
            }
        }
        return (string) config('services.razorpay.key_secret', '');
    }

    public function getRazorpayWebhookSecret(): string
    {
        $enc = Setting::get('razorpay_webhook_secret_encrypted');
        if (!empty($enc)) {
            try {
                return Crypt::decryptString($enc);
            } catch (\Throwable $e) {
                return '';
            }
        }
        return (string) config('services.razorpay.webhook_secret', '');
    }

    public function maskSecret(string $secret): string
    {
        if (strlen($secret) <= 8) {
            return str_repeat('*', strlen($secret));
        }
        return substr($secret, 0, 4) . str_repeat('*', strlen($secret) - 8) . substr($secret, -4);
    }

    public function isLeegalityEnabled(): bool
    {
        $val = Setting::get('leegality_enabled');
        if ($val === null || $val === '') {
            return (bool) config('leegality.enabled', false);
        }

        return in_array((string) $val, ['1', 'true', 'yes', 'on'], true);
    }

    public function getLeegalityBaseUrl(): string
    {
        $val = trim((string) Setting::get('leegality_base_url', ''));
        return $val !== '' ? rtrim($val, '/') : rtrim((string) config('leegality.base_url', 'https://app1.leegality.com/api/v3.0'), '/');
    }

    public function getLeegalityAuthToken(): string
    {
        $encrypted = Setting::get('leegality_auth_token_encrypted');
        if (!empty($encrypted)) {
            try {
                return Crypt::decryptString((string) $encrypted);
            } catch (\Throwable $e) {
                return (string) config('leegality.auth_token', '');
            }
        }

        return (string) config('leegality.auth_token', '');
    }

    public function getLeegalityWorkflowId(): string
    {
        $val = trim((string) Setting::get('leegality_workflow_id', ''));
        return $val !== '' ? $val : (string) config('leegality.workflow_id', '');
    }

    public function getLeegalityWebhookSecret(): string
    {
        $encrypted = Setting::get('leegality_webhook_secret_encrypted');
        if (!empty($encrypted)) {
            try {
                return Crypt::decryptString((string) $encrypted);
            } catch (\Throwable $e) {
                return (string) config('leegality.webhook_secret', '');
            }
        }

        return (string) config('leegality.webhook_secret', '');
    }

    public function saveSettings(array $data): void
    {
        Setting::set('franchise_fee_base', (string) $data['franchise_fee_base'], 'franchise', 'Franchise Fee Base Amount');
        Setting::set('franchise_gst_rate', (string) $data['franchise_gst_rate'], 'franchise', 'Franchise GST Rate (%)');
        Setting::set('franchise_agreement_version', trim((string) $data['franchise_agreement_version']), 'franchise', 'Franchise Agreement Version');
        Setting::set('franchise_agreement_content', (string) $data['franchise_agreement_content'], 'franchise', 'Franchise Agreement Content');
        Setting::set('franchise_applicant_categories', (string) $data['franchise_applicant_categories'], 'franchise', 'Applicant Categories');
        Setting::set('franchise_partner_code_prefix', strtoupper(trim((string) ($data['franchise_partner_code_prefix'] ?? 'PRT'))), 'franchise', 'Partner Code Prefix');

        if (array_key_exists('franchise_locations_json', $data)) {
            Setting::set('franchise_locations_json', trim((string) ($data['franchise_locations_json'] ?? '')), 'franchise', 'Location Master JSON');
        }

        if (isset($data['razorpay_key_id'])) {
            Setting::set('razorpay_key_id', trim((string) $data['razorpay_key_id']), 'franchise', 'Razorpay Key ID');
        }
        if (!empty($data['razorpay_key_secret'])) {
            Setting::set('razorpay_key_secret_encrypted', Crypt::encryptString(trim((string) $data['razorpay_key_secret'])), 'franchise', 'Razorpay Key Secret (Encrypted)');
        }
        if (!empty($data['razorpay_webhook_secret'])) {
            Setting::set('razorpay_webhook_secret_encrypted', Crypt::encryptString(trim((string) $data['razorpay_webhook_secret'])), 'franchise', 'Razorpay Webhook Secret (Encrypted)');
        }
        if (array_key_exists('leegality_enabled', $data)) {
            Setting::set('leegality_enabled', !empty($data['leegality_enabled']) ? '1' : '0', 'franchise', 'Leegality eSign Enabled');
        }
        if (isset($data['leegality_base_url'])) {
            Setting::set('leegality_base_url', rtrim(trim((string) $data['leegality_base_url']), '/'), 'franchise', 'Leegality API Base URL');
        }
        if (isset($data['leegality_workflow_id'])) {
            Setting::set('leegality_workflow_id', trim((string) $data['leegality_workflow_id']), 'franchise', 'Leegality Workflow ID');
        }
        if (!empty($data['leegality_auth_token'])) {
            Setting::set('leegality_auth_token_encrypted', Crypt::encryptString(trim((string) $data['leegality_auth_token'])), 'franchise', 'Leegality Auth Token (Encrypted)');
        }
        if (!empty($data['leegality_webhook_secret'])) {
            Setting::set('leegality_webhook_secret_encrypted', Crypt::encryptString(trim((string) $data['leegality_webhook_secret'])), 'franchise', 'Leegality Webhook Secret (Encrypted)');
        }
    }
}
