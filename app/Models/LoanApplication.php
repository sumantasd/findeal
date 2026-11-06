<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'application_no', 'customer_id', 'partner_id', 'employee_id',
        'category_id', 'product_id', 'lender_id', 'requested_amount',
        'sanctioned_amount', 'disbursed_amount', 'interest_rate',
        'tenure_months', 'processing_fee', 'status', 'disbursement_status', 'remarks', 'loan_details',
        'submitted_at', 'sanctioned_at', 'disbursed_at'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'sanctioned_at' => 'datetime',
        'disbursed_at' => 'datetime',
        'loan_details' => 'array',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function category()
    {
        return $this->belongsTo(LoanCategory::class, 'category_id');
    }

    public function product()
    {
        return $this->belongsTo(LoanProduct::class, 'product_id');
    }

    public function lender()
    {
        return $this->belongsTo(Lender::class, 'lender_id');
    }

    public function documents()
    {
        return $this->hasMany(ApplicationDocument::class, 'application_id');
    }

    public function statusHistory()
    {
        return $this->hasMany(ApplicationStatusHistory::class, 'application_id');
    }

    public function notes()
    {
        return $this->hasMany(ApplicationNote::class, 'application_id');
    }

    public function sanction()
    {
        return $this->hasOne(Sanction::class, 'application_id');
    }

    public function disbursement()
    {
        return $this->hasOne(Disbursement::class, 'application_id');
    }

    public function disbursements()
    {
        return $this->hasMany(Disbursement::class, 'application_id');
    }

    public function queries()
    {
        return $this->hasMany(SupportTicket::class, 'application_id');
    }

    public function commission()
    {
        return $this->hasOne(Commission::class, 'application_id');
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class, 'application_id');
    }

    public function totalVerifiedDisbursedAmount(): float
    {
        return (float) $this->disbursements()
            ->where('status', 'Completed')
            ->whereNotNull('verified_at')
            ->sum('disbursed_amount');
    }

    public function totalDisbursedAmount(): float
    {
        return (float) $this->disbursements()
            ->whereIn('status', ['Completed', 'Pending Verification'])
            ->sum('disbursed_amount');
    }

    public function isCommissionEligible(): bool
    {
        if (!$this->partner_id) {
            return false;
        }

        $sanctioned = (float) ($this->sanctioned_amount ?: $this->requested_amount);
        if ($sanctioned <= 0) {
            return false;
        }

        $disbursedCount = $this->disbursements()->count();
        if ($disbursedCount === 0) {
            return false;
        }

        $hasFailed = $this->disbursements()->where('status', 'Failed')->exists();
        if ($hasFailed) {
            return false;
        }

        $unverifiedCount = $this->disbursements()
            ->where(function ($q) {
                $q->whereNull('verified_at')
                  ->orWhere('status', '!=', 'Completed');
            })->count();

        if ($unverifiedCount > 0) {
            return false;
        }

        $verifiedAmount = $this->totalVerifiedDisbursedAmount();
        return $verifiedAmount >= ($sanctioned * 0.99);
    }

    public function getCommissionIneligibilityReason(): ?string
    {
        if (!$this->partner_id) {
            return 'No DSA Partner Associated';
        }

        $disbursedCount = $this->disbursements()->count();
        if ($disbursedCount === 0) {
            if ($this->sanctioned_amount > 0) {
                return 'Sanctioned but Not Disbursed';
            }
            return 'Not Disbursed';
        }

        $hasFailed = $this->disbursements()->where('status', 'Failed')->exists();
        if ($hasFailed) {
            return 'Disbursement Failed';
        }

        $unverified = $this->disbursements()->whereNull('verified_at')->count();
        if ($unverified > 0) {
            return "Pending Verification ({$unverified} tranche" . ($unverified > 1 ? 's' : '') . ")";
        }

        $sanctioned = (float) ($this->sanctioned_amount ?: $this->requested_amount);
        $verifiedAmount = $this->totalVerifiedDisbursedAmount();
        if ($sanctioned > 0 && $verifiedAmount < ($sanctioned * 0.99)) {
            return 'Partially Disbursed (₹' . number_format($verifiedAmount) . ' of ₹' . number_format($sanctioned) . ')';
        }

        return null;
    }
}
