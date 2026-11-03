<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'customer_id', 'document_type', 'document_name',
        'file_path', 'file_size', 'mime_type', 'verification_status',
        'rejection_reason', 'verified_by', 'verified_at'
    ];

    public function application()
    {
        return $this->belongsTo(LoanApplication::class, 'application_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getIsVerifiedAttribute(): bool
    {
        return in_array($this->attributes['verification_status'] ?? '', ['Approved', 'Verified']);
    }
}
