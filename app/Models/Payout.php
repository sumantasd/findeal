<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    use HasFactory;

    protected $fillable = [
        'payout_no', 'partner_id', 'commission_id',
        'amount', 'tds_amount', 'net_amount',
        'payment_mode', 'reference_no', 'status',
        'payout_date', 'remarks', 'rejection_reason',
        'approved_by', 'processed_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'tds_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'payout_date' => 'date',
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function commission()
    {
        return $this->belongsTo(Commission::class, 'commission_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getTransactionReferenceAttribute()
    {
        return $this->attributes['reference_no'] ?? null;
    }

    public function getPaidAtAttribute()
    {
        return $this->attributes['payout_date'] ?? null;
    }
}
