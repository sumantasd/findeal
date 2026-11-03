<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerKyc extends Model
{
    use HasFactory;

    protected $table = 'partner_kyc';

    protected $fillable = [
        'partner_id', 'pan_file', 'aadhaar_front', 'aadhaar_back',
        'cancelled_cheque', 'gst_certificate', 'verification_status',
        'remarks', 'verified_at', 'verified_by'
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getStatusAttribute()
    {
        return ucfirst($this->attributes['verification_status'] ?? 'pending');
    }

    public function getPanNumberAttribute()
    {
        return $this->partner?->pan_number;
    }

    public function getAadhaarNumberAttribute()
    {
        return $this->partner?->aadhaar_number;
    }

    public function getBankAccountNumberAttribute()
    {
        return $this->partner?->account_number;
    }

    public function getIfscCodeAttribute()
    {
        return $this->partner?->ifsc_code;
    }
}
