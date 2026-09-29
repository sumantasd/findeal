<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\ApplicationDocument;
use App\Models\CustomerDocument;
use App\Models\LoanCategory;
use App\Models\LoanProduct;
use App\Models\Lender;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CustomerPortalController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $customer = $user->customer;

        $applications = $customer ? $customer->applications()->with(['product', 'lender', 'statusHistory'])->latest()->get() : collect();
        $recentDocuments = $customer ? $customer->documents()->latest()->take(5)->get() : collect();

        return view('customer.dashboard', compact('user', 'customer', 'applications', 'recentDocuments'));
    }

    public function showApplyForm()
    {
        $categories = LoanCategory::where('is_active', true)->get();
        $products = LoanProduct::where('is_active', true)->get();
        $lenders = Lender::where('is_active', true)->get();

        return view('customer.apply', compact('categories', 'products', 'lenders'));
    }

    public function storeApplication(Request $request)
    {
        $customer = Auth::user()->customer;
        if (!$customer) {
            return back()->with('error', 'Customer profile not found.');
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:loan_categories,id',
            'product_id' => 'nullable|exists:loan_products,id',
            'lender_id' => 'nullable|exists:lenders,id',
            'requested_amount' => 'required|numeric|min:10000',
            'tenure_months' => 'required|integer|min:6|max:360',
            'remarks' => 'nullable|string',
        ]);

        $appNo = 'APP-' . date('Y') . '-' . rand(1000, 9999);

        $application = LoanApplication::create(array_merge($validated, [
            'application_no' => $appNo,
            'customer_id' => $customer->id,
            'status' => 'Submitted',
            'submitted_at' => now(),
        ]));

        $application->statusHistory()->create([
            'to_status' => 'Submitted',
            'remarks' => 'Application submitted by customer from Customer Portal.',
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('customer.applications.show', $application->id)->with('success', "Application #{$appNo} created successfully!");
    }

    public function showApplication($id)
    {
        $customer = Auth::user()->customer;
        $application = LoanApplication::with(['product', 'lender', 'documents', 'statusHistory', 'sanction', 'disbursement'])
            ->where('customer_id', $customer->id)
            ->where('id', $id)
            ->firstOrFail();

        return view('customer.application-detail', compact('application'));
    }

    public function documents()
    {
        $customer = Auth::user()->customer;
        $documents = $customer ? $customer->documents()->latest()->get() : collect();
        $applications = $customer ? $customer->applications()->get() : collect();

        return view('customer.documents', compact('documents', 'applications'));
    }

    public function storeDocument(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string',
            'document_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'application_id' => 'nullable|exists:loan_applications,id',
        ]);

        $customer = Auth::user()->customer;
        $file = $request->file('document_file');
        $path = $file->store('private/customer_docs/' . $customer->id, 'local');

        CustomerDocument::create([
            'customer_id' => $customer->id,
            'document_type' => $request->document_type,
            'document_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'status' => 'active',
        ]);

        if ($request->application_id) {
            ApplicationDocument::create([
                'application_id' => $request->application_id,
                'customer_id' => $customer->id,
                'document_type' => $request->document_type,
                'document_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'verification_status' => 'Pending',
            ]);
        }

        return back()->with('success', 'Document uploaded securely!');
    }

    public function support()
    {
        $tickets = SupportTicket::with('messages')->where('user_id', Auth::id())->latest()->get();
        return view('customer.support', compact('tickets'));
    }

    public function createTicket(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|string',
            'priority' => 'required|string',
            'message' => 'required|string',
        ]);

        $ticket = SupportTicket::create([
            'ticket_no' => 'TCK-' . rand(10000, 99999),
            'user_id' => Auth::id(),
            'subject' => $validated['subject'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'status' => 'Open',
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $validated['message'],
        ]);

        return back()->with('success', "Support ticket #{$ticket->ticket_no} opened successfully!");
    }

    public function profile()
    {
        $user = Auth::user();
        $customer = $user->customer;
        return view('customer.profile', compact('user', 'customer'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $customer = $user->customer;

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15|unique:users,phone,' . $user->id,
            'pan_number' => 'nullable|string|max:10',
            'aadhaar_number' => 'nullable|string|max:12',
            'employment_type' => 'nullable|string',
            'monthly_income' => 'nullable|numeric',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $user->update(['name' => $request->name, 'phone' => $request->phone]);

        if ($customer) {
            $customer->update($request->only([
                'pan_number', 'aadhaar_number', 'employment_type',
                'monthly_income', 'city', 'state', 'address'
            ]));
        }

        return back()->with('success', 'Profile details updated successfully!');
    }
}
