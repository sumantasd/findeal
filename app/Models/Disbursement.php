<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disbursement extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'sanction_id', 'disbursement_no', 'tranche_no',
        'disbursed_amount', 'net_disbursed_amount', 'deduction_amount',
        'disbursement_date', 'reference_no', 'proof_document',
        'status', 'verified_at', 'verified_by',
        'reversal_reason', 'reversed_at', 'reversed_by', 'remarks'
    ];

    protected $casts = [
        'tranche_no' => 'integer',
        'disbursed_amount' => 'decimal:2',
        'net_disbursed_amount' => 'decimal:2',
        'deduction_amount' => 'decimal:2',
        'disbursement_date' => 'date',
        'verified_at' => 'datetime',
        'reversed_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(LoanApplication::class, 'application_id');
    }

    public function sanction()
    {
        return $this->belongsTo(Sanction::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function reverser()
    {
        return $this->belongsTo(User::class, 'reversed_by');
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class, 'disbursement_id');
    }

    public function isVerified(): bool
    {
        return !is_null($this->verified_at) && $this->status === 'Completed';
    }

    public function getIsVerifiedAttribute(): bool
    {
        return $this->isVerified();
    }
}
