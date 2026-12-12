<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Partner extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'partner_code', 'company_name', 'business_type', 'applicant_category',
        'pan_number', 'gst_number', 'bank_name', 'account_number',
        'ifsc_code', 'tier', 'total_earnings', 'status',
        'franchise_status', 'partner_code_activated_at', 'activated_by',
        'is_demo', 'trashed_by', 'trashed_at', 'trash_reason', 'previous_status', 'anonymized_at',
    ];

    protected $casts = [
        'partner_code_activated_at' => 'datetime',
        'is_demo' => 'boolean',
        'trashed_at' => 'datetime',
        'anonymized_at' => 'datetime',
    ];

    public function franchiseApplication()
    {
        return $this->hasOne(PartnerFranchiseApplication::class, 'partner_id')->latest('id');
    }

    public function isOperationalApproved(): bool
    {
        if (empty($this->partner_code)) {
            return false;
        }

        return $this->franchise_status === 'approved'
            && in_array(strtolower((string) $this->status), ['approved', 'active'], true);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kyc()
    {
        return $this->hasOne(PartnerKyc::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function applications()
    {
        return $this->hasMany(LoanApplication::class);
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }

    public function payouts()
    {
        return $this->hasMany(Payout::class);
    }

    public function getDsaCodeAttribute()
    {
        return $this->attributes['partner_code'] ?? null;
    }
}
