<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'lead_code', 'full_name', 'email', 'phone', 'city',
        'employment_type', 'monthly_income', 'loan_category_id',
        'requested_amount', 'tenure_years', 'form_payload',
        'source', 'partner_id', 'employee_id',
        'status', 'remarks', 'submitted_at'
    ];

    protected $casts = [
        'form_payload' => 'array',
        'claim_expires_at' => 'datetime',
        'submitted_at' => 'datetime',
        'associated_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(LoanCategory::class, 'loan_category_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function loanApplication()
    {
        return $this->belongsTo(LoanApplication::class, 'loan_application_id');
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class);
    }

    public function getNameAttribute()
    {
        return $this->attributes['full_name'] ?? null;
    }

    public function getLeadNoAttribute()
    {
        return $this->attributes['lead_code'] ?? null;
    }
}
