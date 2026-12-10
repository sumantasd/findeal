<?php

namespace App\Http\Controllers;

use App\Services\LeadContinuationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class EligibilityController extends Controller
{
    public function __construct(protected LeadContinuationService $leadService)
    {
    }

    public function submit(Request $request)
    {
        $categories = config('eligibility.categories', []);
        $categoryKey = (string) $request->input('category_key', '');

        if (!array_key_exists($categoryKey, $categories)) {
            return redirect()->to(route('home') . '#eligibility-form')
                ->withErrors(['category_key' => 'Please select a valid loan category.'])
                ->withInput();
        }

        // Normalize phone before validation
        $rawPhone = (string) $request->input('phone', '');
        $normalizedPhone = $this->leadService->normalizePhone($rawPhone);
        $request->merge(['phone' => $normalizedPhone]);

        $categoryConfig = $categories[$categoryKey];
        $minAmount = (int) ($categoryConfig['min_amount'] ?? 50000);
        $maxAmount = (int) ($categoryConfig['max_amount'] ?? 100000000);
        $allowedTenures = implode(',', $categoryConfig['tenure_options'] ?? [1, 3, 5]);

        $validator = Validator::make($request->all(), [
            'category_key' => ['required', 'string', 'in:' . implode(',', array_keys($categories))],
            'requested_amount' => ['required', 'numeric', "min:{$minAmount}", "max:{$maxAmount}"],
            'tenure_years' => ['required', 'integer', "in:{$allowedTenures}"],
            'phone' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number starting with 6-9.',
        ]);

        if ($validator->fails()) {
            return redirect()->to(route('home') . '#eligibility-form')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
        $user = Auth::user();

        $result = $this->leadService->createEligibilityLead($request, $categoryKey, $validated, $user);

        if (!$result['requires_auth'] && $result['draft']) {
            return redirect()
                ->route('customer.dashboard')
                ->with('success', "Your {$categoryConfig['label']} enquiry (Ref #{$result['lead']->lead_code}) has been saved. Click 'Continue Loan Application' whenever you are ready.");
        }

        // Guest (or non-customer account): lead is saved FIRST; now route directly to Customer Registration
        if ($user && !$user->isCustomer()) {
            return redirect()
                ->route('login', ['portal' => 'customer'])
                ->with('info', "Your eligibility enquiry (#{$result['lead']->lead_code}) has been saved. Please sign in with a Customer account to continue.");
        }

        return redirect()
            ->route('register.customer')
            ->with('success', "Your {$categoryConfig['label']} enquiry is saved (Ref #{$result['lead']->lead_code}). Register below or Sign In to continue.");
    }
}
