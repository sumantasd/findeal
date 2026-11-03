<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    use HasFactory;

    protected $fillable = [
        'payout_no', 'partner_id', 'amount', 'tds_amount', 'net_amount',
        'payment_mode', 'reference_no', 'status', 'payout_date', 'remarks', 'approved_by'
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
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
