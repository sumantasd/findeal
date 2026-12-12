<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'pan_number', 'aadhaar_number', 'dob', 'gender',
        'city', 'state', 'pincode', 'employment_type', 'monthly_income',
        'company_name', 'bank_name', 'address', 'status',
        'is_demo', 'trashed_by', 'trashed_at', 'trash_reason', 'previous_status', 'anonymized_at',
    ];

    protected $casts = [
        'is_demo' => 'boolean',
        'trashed_at' => 'datetime',
        'anonymized_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function applications()
    {
        return $this->hasMany(LoanApplication::class);
    }

    public function documents()
    {
        return $this->hasMany(CustomerDocument::class);
    }

    public function kyc()
    {
        return $this->hasOne(KycRecord::class);
    }
}
