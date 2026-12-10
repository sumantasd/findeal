<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerFranchisePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'franchise_application_id',
        'partner_id',
        'user_id',
        'purpose',
        'receipt_no',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'base_amount',
        'gst_rate',
        'gst_amount',
        'total_amount',
        'currency',
        'status',
        'webhook_event_id',
        'gateway_payload',
        'refund_status',
        'refund_reference',
        'refund_amount',
        'refunded_by',
        'refunded_at',
        'paid_at',
    ];

    protected $casts = [
        'base_amount' => 'decimal:2',
        'gst_rate' => 'decimal:2',
        'gst_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'gateway_payload' => 'array',
        'refunded_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function franchiseApplication()
    {
        return $this->belongsTo(PartnerFranchiseApplication::class, 'franchise_application_id');
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function refundedBy()
    {
        return $this->belongsTo(User::class, 'refunded_by');
    }
}
