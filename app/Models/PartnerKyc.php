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
}
