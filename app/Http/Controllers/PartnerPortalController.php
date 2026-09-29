<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LoanApplication;
use App\Models\Commission;
use App\Models\Payout;
use App\Models\LoanCategory;
use App\Models\PartnerKyc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerPortalController extends Controller
{
    public function dashboard()
    {
        $partner = Auth::user()->partner;
        if (!$partner) {
            abort(403, 'Partner profile not found.');
        }

        $totalLeads = $partner->leads()->count();
        $totalApps = $partner->applications()->count();
        $disbursedApps = $partner->applications()->where('status', 'Disbursed')->count();
        $totalCommission = $partner->commissions()->sum('partner_commission');
        $recentLeads = $partner->leads()->latest()->take(5)->get();
        $recentCommissions = $partner->commissions()->with('application')->latest()->take(5)->get();

        return view('partner.dashboard', compact('partner', 'totalLeads', 'totalApps', 'disbursedApps', 'totalCommission', 'recentLeads', 'recentCommissions'));
    }

    public function leads()
    {
        $partner = Auth::user()->partner;
        $leads = $partner->leads()->with('category')->latest()->get();
        $categories = LoanCategory::where('is_active', true)->get();

        return view('partner.leads', compact('partner', 'leads', 'categories'));
    }

    public function storeLead(Request $request)
    {
        $partner = Auth::user()->partner;

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'city' => 'nullable|string|max:100',
            'loan_category_id' => 'required|exists:loan_categories,id',
            'requested_amount' => 'required|numeric|min:10000',
            'employment_type' => 'required|string',
            'monthly_income' => 'required|numeric',
            'remarks' => 'nullable|string',
        ]);

        $leadCode = 'FLD-DSA-' . rand(10000, 99999);

        Lead::create(array_merge($validated, [
            'lead_code' => $leadCode,
            'source' => 'Partner Portal',
            'partner_id' => $partner->id,
            'status' => 'New',
        ]));

        return back()->with('success', "Lead #{$leadCode} created successfully under your DSA portal!");
    }

    public function applications()
    {
        $partner = Auth::user()->partner;
        $applications = $partner->applications()->with(['customer.user', 'product', 'lender'])->latest()->get();

        return view('partner.applications', compact('partner', 'applications'));
    }

    public function commissions()
    {
        $partner = Auth::user()->partner;
        $commissions = $partner->commissions()->with(['application.customer.user', 'application.lender'])->latest()->get();

        return view('partner.commissions', compact('partner', 'commissions'));
    }

    public function payouts()
    {
        $partner = Auth::user()->partner;
        $payouts = $partner->payouts()->latest()->get();
        $pendingCommission = $partner->commissions()->where('status', 'Approved')->sum('partner_commission');

        return view('partner.payouts', compact('partner', 'payouts', 'pendingCommission'));
    }

    public function kyc()
    {
        $partner = Auth::user()->partner;
        $kyc = $partner->kyc;

        return view('partner.kyc', compact('partner', 'kyc'));
    }

    public function updateKyc(Request $request)
    {
        $partner = Auth::user()->partner;
        $kyc = $partner->kyc ?? PartnerKyc::create(['partner_id' => $partner->id]);

        $request->validate([
            'pan_file' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            'aadhaar_front' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            'cancelled_cheque' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            'gst_certificate' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $updates = ['verification_status' => 'pending'];

        if ($request->hasFile('pan_file')) {
            $updates['pan_file'] = $request->file('pan_file')->store('private/partner_kyc/' . $partner->id, 'local');
        }
        if ($request->hasFile('aadhaar_front')) {
            $updates['aadhaar_front'] = $request->file('aadhaar_front')->store('private/partner_kyc/' . $partner->id, 'local');
        }
        if ($request->hasFile('cancelled_cheque')) {
            $updates['cancelled_cheque'] = $request->file('cancelled_cheque')->store('private/partner_kyc/' . $partner->id, 'local');
        }

        $kyc->update($updates);

        return back()->with('success', 'KYC documents submitted for verification!');
    }
}
