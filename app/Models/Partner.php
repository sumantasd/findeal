<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Partner extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'partner_code', 'company_name', 'business_type',
        'pan_number', 'gst_number', 'bank_name', 'account_number',
        'ifsc_code', 'tier', 'total_earnings', 'status'
    ];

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
