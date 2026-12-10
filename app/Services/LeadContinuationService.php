<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\LoanApplication;
use App\Models\LoanCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LeadContinuationService
{
    public const SESSION_LEAD_ID = 'pending_eligibility_lead_id';
    public const SESSION_CLAIM_TOKEN = 'pending_eligibility_claim_token';
    public const SESSION_SUMMARY = 'pending_eligibility_summary';

    public function createEligibilityLead(Request $request, string $categoryKey, array $validated, ?User $authUser = null): array
    {
        $categoryConfig = config("eligibility.categories.{$categoryKey}");
        $normalizedPhone = $this->normalizePhone($validated['phone']);

        $loanCategory = LoanCategory::where('slug', $categoryConfig['category_slug'])->first();
        if (!$loanCategory) {
            $loanCategory = LoanCategory::firstOrCreate(
                ['slug' => $categoryConfig['category_slug']],
                ['name' => $categoryConfig['label'], 'is_active' => true]
            );
        }

        // Prevent duplicate submissions from rapid double-clicks within the same session
        $existingSessionLeadId = $request->session()->get(self::SESSION_LEAD_ID);
        if ($existingSessionLeadId) {
            $recentDuplicate = Lead::where('id', $existingSessionLeadId)
                ->where('loan_category_id', $loanCategory->id)
                ->where('phone', $normalizedPhone)
                ->where('requested_amount', (float) $validated['requested_amount'])
                ->where('created_at', '>=', now()->subSeconds(20))
                ->first();

            if ($recentDuplicate) {
                if ($authUser && $authUser->isCustomer()) {
                    $draft = $this->associateLeadWithCustomer($recentDuplicate, $authUser, 'authenticated');
                    $this->clearSessionLead($request);
                    return ['lead' => $recentDuplicate, 'draft' => $draft, 'requires_auth' => false];
                }

                return ['lead' => $recentDuplicate, 'draft' => null, 'requires_auth' => true];
            }
        }

        $formPayload = collect($validated)
            ->except(['category_key', '_token'])
            ->merge([
                'category_key' => $categoryKey,
                'category_label' => $categoryConfig['label'],
                'phone' => $normalizedPhone,
            ])
            ->toArray();

        $city = $validated['property_location']
            ?? $validated['business_location']
            ?? null;

        $lead = DB::transaction(function () use ($validated, $normalizedPhone, $loanCategory, $categoryConfig, $formPayload, $city) {
            $lead = new Lead([
                'lead_code' => $this->generateUniqueLeadCode(),
                'full_name' => null,
                'email' => null,
                'phone' => $normalizedPhone,
                'city' => $city,
                'employment_type' => $validated['employment_type'] ?? ($validated['profession'] ?? ($validated['business_type'] ?? null)),
                'monthly_income' => (float) ($validated['monthly_income'] ?? 0),
                'loan_category_id' => $loanCategory->id,
                'requested_amount' => (float) $validated['requested_amount'],
                'tenure_years' => (int) $validated['tenure_years'],
                'form_payload' => $formPayload,
                'source' => 'Homepage Eligibility Form',
                'status' => 'New',
                'remarks' => "Submitted via Homepage Eligibility Form ({$categoryConfig['label']})",
                'submitted_at' => now(),
            ]);

            $lead->save();
            return $lead;
        });

        if ($authUser && $authUser->isCustomer()) {
            $draft = $this->associateLeadWithCustomer($lead, $authUser, 'authenticated');
            $this->clearSessionLead($request);

            return ['lead' => $lead->fresh(), 'draft' => $draft, 'requires_auth' => false];
        }

        $claimToken = Str::random(64);
        $lead->forceFill([
            'auth_status' => 'pending_auth',
            'claim_token' => $claimToken,
            'claim_expires_at' => now()->addHours(2),
        ])->save();

        $request->session()->put(self::SESSION_LEAD_ID, $lead->id);
        $request->session()->put(self::SESSION_CLAIM_TOKEN, $claimToken);
        $request->session()->put(self::SESSION_SUMMARY, [
            'lead_code' => $lead->lead_code,
            'category_key' => $categoryKey,
            'category_label' => $categoryConfig['label'],
            'requested_amount' => (float) $lead->requested_amount,
            'tenure_years' => (int) $lead->tenure_years,
            'phone' => $normalizedPhone,
        ]);

        return ['lead' => $lead, 'draft' => null, 'requires_auth' => true];
    }

    public function getPendingSummary(Request $request): ?array
    {
        $leadId = $request->session()->get(self::SESSION_LEAD_ID);
        $token = $request->session()->get(self::SESSION_CLAIM_TOKEN);

        if (!$leadId || !$token) {
            return null;
        }

        $lead = Lead::with('category')
            ->where('id', $leadId)
            ->where('claim_token', $token)
            ->whereNull('customer_id')
            ->where('claim_expires_at', '>', now())
            ->first();

        if (!$lead) {
            $this->clearSessionLead($request);
            return null;
        }

        return $request->session()->get(self::SESSION_SUMMARY) ?? [
            'lead_code' => $lead->lead_code,
            'category_label' => $lead->category?->name ?? 'Loan Application',
            'requested_amount' => (float) $lead->requested_amount,
            'tenure_years' => (int) ($lead->tenure_years ?? 5),
            'phone' => $lead->phone,
        ];
    }

    public function claimPendingLeadForUser(Request $request, User $user, string $authStatus = 'registered'): ?LoanApplication
    {
        if (!$user->isCustomer()) {
            return null;
        }

        $leadId = $request->session()->get(self::SESSION_LEAD_ID);
        $token = $request->session()->get(self::SESSION_CLAIM_TOKEN);

        if (!$leadId || !$token) {
            return null;
        }

        $draft = DB::transaction(function () use ($leadId, $token, $user, $authStatus) {
            $lead = Lead::where('id', $leadId)
                ->where('claim_token', $token)
                ->whereNull('customer_id')
                ->where('claim_expires_at', '>', now())
                ->lockForUpdate()
                ->first();

            if (!$lead) {
                return null;
            }

            return $this->associateLeadWithCustomer($lead, $user, $authStatus);
        });

        $this->clearSessionLead($request);
        return $draft;
    }

    public function associateLeadWithCustomer(Lead $lead, User $user, string $authStatus = 'authenticated'): LoanApplication
    {
        return DB::transaction(function () use ($lead, $user, $authStatus) {
            $customer = $user->customer;
            if (!$customer) {
                $customer = Customer::create([
                    'user_id' => $user->id,
                    'status' => 'active',
                ]);
            }

            // Also enrich customer profile gently if missing
            $customerUpdates = [];
            if (empty($customer->employment_type) && !empty($lead->employment_type)) {
                $customerUpdates['employment_type'] = $lead->employment_type;
            }
            if ((empty($customer->monthly_income) || $customer->monthly_income == 0) && $lead->monthly_income > 0) {
                $customerUpdates['monthly_income'] = $lead->monthly_income;
            }
            if (empty($customer->city) && !empty($lead->city)) {
                $customerUpdates['city'] = $lead->city;
            }
            if (!empty($customerUpdates)) {
                $customer->update($customerUpdates);
            }

            $existingDraft = $lead->loan_application_id
                ? LoanApplication::where('id', $lead->loan_application_id)->where('customer_id', $customer->id)->first()
                : null;

            if (!$existingDraft) {
                $existingDraft = LoanApplication::create([
                    'application_no' => 'APP-' . strtoupper(Str::random(7)),
                    'customer_id' => $customer->id,
                    'category_id' => $lead->loan_category_id,
                    'requested_amount' => $lead->requested_amount,
                    'tenure_months' => max(12, ((int) ($lead->tenure_years ?? 5)) * 12),
                    'status' => 'Draft',
                    'loan_details' => array_merge($lead->form_payload ?? [], [
                        'lead_code' => $lead->lead_code,
                        'employment_type' => $lead->employment_type,
                        'monthly_income' => $lead->monthly_income,
                    ]),
                    'remarks' => "Initiated from Homepage Eligibility Lead #{$lead->lead_code}",
                ]);
            }

            $lead->forceFill([
                'customer_id' => $customer->id,
                'loan_application_id' => $existingDraft->id,
                'full_name' => $lead->full_name ?: $user->name,
                'email' => $lead->email ?: $user->email,
                'auth_status' => $authStatus,
                'associated_at' => now(),
                'claim_token' => null,
                'claim_expires_at' => null,
            ])->save();

            return $existingDraft;
        });
    }

    public function clearSessionLead(Request $request): void
    {
        $request->session()->forget([
            self::SESSION_LEAD_ID,
            self::SESSION_CLAIM_TOKEN,
            self::SESSION_SUMMARY,
        ]);
    }

    public function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        }
        return $digits;
    }

    protected function generateUniqueLeadCode(): string
    {
        do {
            $code = 'ELG-' . strtoupper(Str::random(6));
        } while (Lead::where('lead_code', $code)->exists());

        return $code;
    }
}
