<?php

namespace App\Services;

use App\Models\LoanCategory;
use App\Models\LoanProduct;

class LoanEngineService
{
    /**
     * Get document checklist for a given category and optional product.
     */
    public static function getDocumentChecklist($categoryId, $productId = null)
    {
        $category = LoanCategory::find($categoryId);
        $product = $productId ? LoanProduct::find($productId) : null;
        $slug = strtolower($category->slug ?? '');

        // Parse custom required documents if specified on product model
        if ($product && !empty($product->required_documents)) {
            $lines = array_filter(array_map('trim', explode("\n", $product->required_documents)));
            if (!empty($lines)) {
                $checklist = [];
                foreach ($lines as $line) {
                    $clean = preg_replace('/^\d+\.\s*/', '', $line);
                    if (!empty($clean)) {
                        $checklist[] = $clean;
                    }
                }
                if (count($checklist) >= 3) {
                    return array_values(array_unique($checklist));
                }
            }
        }

        // Category-wise dynamic checklist rules
        if (str_contains($slug, 'business') || str_contains($slug, 'msme') || str_contains($slug, 'commercial-loan') || str_contains($slug, 'micro')) {
            return [
                'Applicant KYC (PAN & Aadhaar)',
                'Business PAN Card',
                'GST Registration Certificate & Returns (1 Year)',
                'Udyam / MSME Registration Certificate',
                'Business Registration / Trade License / Partnership Deed',
                'Audited Financial Statements (P&L & Balance Sheet - 2 Years)',
                'ITR with Computation (Last 2 Years)',
                'Business Bank Account Statement (Last 12 Months)'
            ];
        }

        if (str_contains($slug, 'home') || str_contains($slug, 'lap') || str_contains($slug, 'mortgage') || str_contains($slug, 'property')) {
            return [
                'Applicant & Co-applicant KYC (PAN & Aadhaar)',
                'Registered Sale Deed / Property Title Deed',
                'Previous Title Chain Documents (13 Years)',
                'Agreement to Sale / Allotment Letter',
                'Approved Building Sanction Plan & Map',
                'Property Tax Receipt & NOC',
                'Encumbrance Certificate (EC)',
                'Income Proof / Salary Slips / ITR',
                'Bank Account Statement (Last 6 Months)'
            ];
        }

        if (str_contains($slug, 'used-car')) {
            return [
                'Applicant KYC (PAN & Aadhaar)',
                'Vehicle Registration Certificate (RC)',
                'Valid Vehicle Insurance Copy',
                'Vehicle Valuation & Inspection Report',
                'Sale Agreement / Buyer-Seller Declaration',
                'Income Proof & Bank Statement (Last 6 Months)'
            ];
        }

        if (str_contains($slug, 'car') || str_contains($slug, 'auto')) {
            return [
                'Applicant KYC (PAN & Aadhaar)',
                'Income Proof / Salary Slips / ITR',
                'Bank Statement (Last 6 Months)',
                'Proforma Invoice / Dealer Quotation',
                'Driving License / Address Proof'
            ];
        }

        if (str_contains($slug, 'commercial-vehicle') || str_contains($slug, 'two-wheeler')) {
            return [
                'Applicant KYC (PAN & Aadhaar)',
                'Income Proof & Bank Statement (Last 6 Months)',
                'Dealer Quotation / Proforma Invoice',
                'Commercial Permit / Badge (if applicable)',
                'Vehicle RC & Insurance (if Used)'
            ];
        }

        if (str_contains($slug, 'education') || str_contains($slug, 'study')) {
            return [
                'Student KYC (PAN & Aadhaar)',
                'Student Academic Certificates (10th, 12th, Graduation)',
                'Admission Offer Letter & Scorecard',
                'Official Course Fee Structure Schedule',
                'Co-applicant / Parent KYC (PAN & Aadhaar)',
                'Co-applicant Income Proof / Salary Slips / ITR',
                'Co-applicant Bank Statement (Last 6 Months)'
            ];
        }

        if (str_contains($slug, 'gold')) {
            return [
                'Applicant KYC (PAN & Aadhaar)',
                'Gold Ownership Declaration & Receipt',
                'Gold Valuation & Purity Certificate (by Assayer)',
                'Bank Account Details'
            ];
        }

        if (str_contains($slug, 'securities')) {
            return [
                'Applicant KYC (PAN & Aadhaar)',
                'Demat Account Holding Statement (Latest)',
                'Valuation Certificate / Portfolio Statement',
                'Bank Account Details'
            ];
        }

        if (str_contains($slug, 'fd') || str_contains($slug, 'fixed-deposit')) {
            return [
                'Applicant KYC (PAN & Aadhaar)',
                'Original / E-Fixed Deposit Receipt Copy',
                'Bank Confirmation / Lien Marking Letter'
            ];
        }

        if (str_contains($slug, 'doctor') || str_contains($slug, 'professional')) {
            return [
                'Professional KYC (PAN & Aadhaar)',
                'Professional Degree Certificate (MBBS, MD, CA, LLB)',
                'Medical Council / ICAI / Bar Council Registration',
                'Practice Establishment Certificate / Utility Bill',
                'Income Proof (ITR & Computation - Last 2 Years)',
                'Bank Statement (Last 12 Months)'
            ];
        }

        if (str_contains($slug, 'working-capital')) {
            return [
                'Business & Applicant KYC',
                'GST Registration & Returns (Last 1 Year)',
                'Audited Financial Statements (Balance Sheet & P&L - 2 Years)',
                'ITR with Computation (Last 2 Years)',
                'Business Bank Account Statement (Last 12 Months)',
                'Stock & Debtors Statement (Latest)'
            ];
        }

        if (str_contains($slug, 'debt-consolidation')) {
            return [
                'Applicant KYC (PAN & Aadhaar)',
                'Latest Statements of All Existing Loans to be Consolidated',
                'Foreclosure / Pre-closure Letters from Lenders',
                'Income Proof (Salary Slips / ITR)',
                'Bank Statement (Last 6 Months)'
            ];
        }

        // Default Personal Loan / General Loan checklist
        return [
            'PAN Card',
            'Aadhaar Card / Address Proof',
            'Salary Slips (Last 3 Months)',
            'Bank Statement (Last 6 Months)',
            'Form 16 / ITR',
            'Photograph'
        ];
    }
}
