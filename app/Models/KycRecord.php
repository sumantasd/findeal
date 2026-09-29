<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KycRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 'pan_status', 'aadhaar_status', 'cibil_score',
        'verification_date', 'verified_by', 'remarks'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
