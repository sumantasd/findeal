<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerAgreementConfirmation extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_id',
        'user_id',
        'otp_verification_id',
        'agreement_code',
        'agreement_version',
        'verified_phone',
        'ip_address',
        'user_agent',
        'metadata',
        'confirmed_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'confirmed_at' => 'datetime',
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function otpVerification()
    {
        return $this->belongsTo(OtpVerification::class);
    }
}
