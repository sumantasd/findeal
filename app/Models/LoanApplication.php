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
        'tenure_months', 'processing_fee', 'status', 'remarks', 'loan_details',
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

    public function commission()
    {
        return $this->hasOne(Commission::class, 'application_id');
    }
}
