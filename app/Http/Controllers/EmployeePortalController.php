<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LoanApplication;
use App\Models\FollowUp;
use App\Models\ApplicationDocument;
use App\Models\ApplicationNote;
use App\Models\Sanction;
use App\Models\Disbursement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeePortalController extends Controller
{
    public function dashboard()
    {
        $employee = Auth::user()->employee;

        $assignedLeadsCount = Lead::where('employee_id', $employee?->id)->count();
        $assignedAppsCount = LoanApplication::where('employee_id', $employee?->id)->count();
        $pendingFollowUpsCount = FollowUp::where('user_id', Auth::id())->where('status', 'Pending')->count();

        $recentLeads = Lead::where('employee_id', $employee?->id)->latest()->take(5)->get();
        $recentApps = LoanApplication::with(['customer.user', 'product', 'lender'])->where('employee_id', $employee?->id)->latest()->take(5)->get();

        return view('employee.dashboard', compact('employee', 'assignedLeadsCount', 'assignedAppsCount', 'pendingFollowUpsCount', 'recentLeads', 'recentApps'));
    }

    public function leads()
    {
        $employee = Auth::user()->employee;
        $leads = Lead::with(['category', 'partner'])->where('employee_id', $employee?->id)->latest()->get();

        return view('employee.leads', compact('employee', 'leads'));
    }

    public function updateLead(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);
        $request->validate(['status' => 'required|string', 'remarks' => 'nullable|string']);

        $lead->update(['status' => $request->status, 'remarks' => $request->remarks]);

        if ($request->filled('follow_up_date')) {
            FollowUp::create([
                'lead_id' => $lead->id,
                'user_id' => Auth::id(),
                'follow_up_date' => $request->follow_up_date,
                'follow_up_type' => $request->input('follow_up_type', 'Call'),
                'remarks' => $request->remarks,
                'status' => 'Pending',
            ]);
        }

        return back()->with('success', "Lead #{$lead->lead_code} updated successfully!");
    }

    public function applications()
    {
        $employee = Auth::user()->employee;
        $applications = LoanApplication::with(['customer.user', 'product', 'lender'])->where('employee_id', $employee?->id)->latest()->get();

        return view('employee.applications', compact('employee', 'applications'));
    }

    public function showApplication($id)
    {
        $application = LoanApplication::with(['customer.user', 'product', 'lender', 'documents', 'statusHistory', 'notes.user', 'sanction', 'disbursement'])
            ->findOrFail($id);

        return view('employee.application-detail', compact('application'));
    }

    public function updateApplicationStatus(Request $request, $id)
    {
        $application = LoanApplication::findOrFail($id);
        $request->validate([
            'status' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        $oldStatus = $application->status;
        $newStatus = $request->status;

        $updates = ['status' => $newStatus, 'remarks' => $request->remarks];

        if ($newStatus === 'Sanctioned') {
            $updates['sanctioned_at'] = now();
            $updates['sanctioned_amount'] = $request->input('sanctioned_amount', $application->requested_amount);
        } elseif ($newStatus === 'Disbursed') {
            $disbursedAmt = $request->input('disbursed_amount', $application->sanctioned_amount ?: $application->requested_amount);
            $updates['disbursed_at'] = now();
            $updates['disbursed_amount'] = $disbursedAmt;

            // Automatically generate partner commission if sourced by a DSA partner
            if ($application->partner_id && !$application->commission) {
                $grossCommission = $disbursedAmt * 0.02; // 2% Gross Commission
                $partnerShare = $grossCommission * 0.70; // 70% DSA Partner Share
                $companyShare = $grossCommission * 0.30; // 30% Findeal Share

                \App\Models\Commission::create([
                    'application_id' => $application->id,
                    'partner_id' => $application->partner_id,
                    'employee_id' => Auth::user()->employee?->id,
                    'loan_amount' => $disbursedAmt,
                    'gross_commission' => $grossCommission,
                    'partner_commission' => $partnerShare,
                    'company_commission' => $companyShare,
                    'status' => 'Approved',
                    'calculated_at' => now(),
                    'approved_at' => now(),
                ]);
            }
        }

        $application->update($updates);

        $application->statusHistory()->create([
            'from_status' => $oldStatus,
            'to_status' => $newStatus,
            'remarks' => $request->remarks,
            'updated_by' => Auth::id(),
        ]);

        return back()->with('success', "Application stage updated to {$newStatus}!");
    }

    public function addNote(Request $request, $id)
    {
        $request->validate(['note' => 'required|string']);

        ApplicationNote::create([
            'application_id' => $id,
            'user_id' => Auth::id(),
            'note' => $request->note,
            'is_internal' => true,
        ]);

        return back()->with('success', 'Internal note added!');
    }

    public function verifyDocument(Request $request, $id)
    {
        $doc = ApplicationDocument::findOrFail($id);
        $request->validate(['status' => 'required|in:Approved,Rejected', 'rejection_reason' => 'nullable|string']);

        $doc->update([
            'verification_status' => $request->status,
            'rejection_reason' => $request->rejection_reason,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Document status updated to {$request->status}!");
    }
}
