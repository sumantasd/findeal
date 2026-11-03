<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use App\Models\Partner;
use App\Models\Lead;
use App\Models\LoanCategory;
use App\Models\LoanProduct;
use App\Models\LoanApplication;
use App\Models\Lender;
use App\Models\Commission;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    // API Authentication
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Invalid credentials.'], 401);
        }

        if (!$user->is_active) {
            return response()->json(['success' => false, 'message' => 'User account is deactivated.'], 403);
        }

        $token = method_exists($user, 'createToken') ? $user->createToken('api_token')->plainTextToken : base64_encode($user->id . '_' . time());

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
            ],
            'token' => $token,
        ]);
    }

    public function userProfile(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'success' => true,
            'user' => $user->load(['customer', 'partner', 'employee']),
        ]);
    }

    // Public Loan Categories & Products API
    public function categories()
    {
        $categories = LoanCategory::where('is_active', true)->withCount('products')->get();
        return response()->json(['success' => true, 'categories' => $categories]);
    }

    public function products()
    {
        $products = LoanProduct::where('is_active', true)->with('category')->get();
        return response()->json(['success' => true, 'products' => $products]);
    }

    public function productDetail($slug)
    {
        $product = LoanProduct::where('slug', $slug)->with(['category', 'productPage'])->first();
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
        }
        return response()->json(['success' => true, 'product' => $product]);
    }

    public function lenders()
    {
        $lenders = Lender::where('is_active', true)->withCount('schemes')->get();
        return response()->json(['success' => true, 'lenders' => $lenders]);
    }

    // Customer API Endpoints
    public function customerDashboard(Request $request)
    {
        $user = Auth::user();
        $customer = $user?->customer;

        if (!$customer) {
            return response()->json(['success' => false, 'message' => 'Customer profile not found.'], 404);
        }

        $applications = $customer->applications()->with(['product', 'lender', 'statusHistory'])->latest()->get();
        $documents = $customer->documents()->latest()->get();

        return response()->json([
            'success' => true,
            'customer' => $customer,
            'applications' => $applications,
            'documents' => $documents,
        ]);
    }

    public function submitApplication(Request $request)
    {
        $customer = Auth::user()?->customer;
        if (!$customer) {
            return response()->json(['success' => false, 'message' => 'Customer profile missing.'], 400);
        }

        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:loan_categories,id',
            'product_id' => 'nullable|exists:loan_products,id',
            'lender_id' => 'nullable|exists:lenders,id',
            'requested_amount' => 'required|numeric|min:10000',
            'tenure_months' => 'required|integer|min:6|max:360',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $appNo = 'APP-' . date('Y') . '-' . rand(1000, 9999);

        $app = LoanApplication::create(array_merge($validator->validated(), [
            'application_no' => $appNo,
            'customer_id' => $customer->id,
            'status' => 'Submitted',
            'submitted_at' => now(),
        ]));

        $app->statusHistory()->create([
            'to_status' => 'Submitted',
            'remarks' => 'Submitted via API',
            'updated_by' => Auth::id(),
        ]);

        return response()->json(['success' => true, 'message' => 'Application submitted.', 'application' => $app]);
    }

    // DSA / Partner API Endpoints
    public function partnerDashboard(Request $request)
    {
        $partner = Auth::user()?->partner;
        if (!$partner) {
            return response()->json(['success' => false, 'message' => 'Partner profile not found.'], 404);
        }

        return response()->json([
            'success' => true,
            'partner' => $partner,
            'stats' => [
                'total_leads' => $partner->leads()->count(),
                'total_applications' => $partner->applications()->count(),
                'disbursed_loans' => $partner->applications()->where('status', 'Disbursed')->count(),
                'total_commission' => $partner->commissions()->sum('partner_commission'),
            ],
            'recent_leads' => $partner->leads()->latest()->take(5)->get(),
            'recent_commissions' => $partner->commissions()->with('application')->latest()->take(5)->get(),
        ]);
    }

    public function submitLead(Request $request)
    {
        $partner = Auth::user()?->partner;
        if (!$partner) {
            return response()->json(['success' => false, 'message' => 'Partner authorization required.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'loan_category_id' => 'required|exists:loan_categories,id',
            'requested_amount' => 'required|numeric|min:10000',
            'employment_type' => 'required|string',
            'monthly_income' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $leadCode = 'FLD-API-' . rand(10000, 99999);

        $lead = Lead::create(array_merge($validator->validated(), [
            'lead_code' => $leadCode,
            'source' => 'API',
            'partner_id' => $partner->id,
            'status' => 'New',
        ]));

        return response()->json(['success' => true, 'message' => 'Lead submitted successfully.', 'lead' => $lead]);
    }

    // System Reports & Notifications API
    public function notifications(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $activities = ActivityLog::where('user_id', $user->id)->latest()->take(20)->get();
        return response()->json(['success' => true, 'notifications' => $activities]);
    }
}
