<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'disbursement_id', 'partner_id', 'employee_id',
        'rule_id', 'lender_id', 'product_id',
        'loan_amount', 'commission_rate', 'calculation_basis',
        'gross_commission', 'partner_commission', 'company_commission',
        'tds_rate', 'tds_amount', 'net_payable', 'paid_amount',
        'status', 'calculated_by', 'approved_by', 'rejection_reason',
        'adjustment_reason', 'calculated_at', 'approved_at'
    ];

    protected $casts = [
        'loan_amount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'gross_commission' => 'decimal:2',
        'partner_commission' => 'decimal:2',
        'company_commission' => 'decimal:2',
        'tds_rate' => 'decimal:2',
        'tds_amount' => 'decimal:2',
        'net_payable' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'calculated_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(LoanApplication::class, 'application_id');
    }

    public function disbursement()
    {
        return $this->belongsTo(Disbursement::class, 'disbursement_id');
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function rule()
    {
        return $this->belongsTo(CommissionRule::class, 'rule_id');
    }

    public function lender()
    {
        return $this->belongsTo(Lender::class, 'lender_id');
    }

    public function product()
    {
        return $this->belongsTo(LoanProduct::class, 'product_id');
    }

    public function payouts()
    {
        return $this->hasMany(Payout::class, 'commission_id');
    }

    public function calculatedByUser()
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check if commission is fully settled
     */
    public function isFullyPaid(): bool
    {
        $payable = (float) ($this->net_payable ?: $this->partner_commission);
        return $this->paid_amount >= $payable && $payable > 0;
    }
}
