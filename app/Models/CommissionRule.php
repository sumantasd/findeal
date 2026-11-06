<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CommissionRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'lender_id', 'min_amount', 'max_amount',
        'commission_type', 'commission_value', 'partner_share_pct', 'status',
        'effective_from', 'effective_to', 'priority', 'is_default', 'dsa_category'
    ];

    protected $casts = [
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'commission_value' => 'decimal:2',
        'partner_share_pct' => 'decimal:2',
        'status' => 'boolean',
        'is_default' => 'boolean',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'priority' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(LoanProduct::class, 'product_id');
    }

    public function lender()
    {
        return $this->belongsTo(Lender::class);
    }

    /**
     * Check if the rule is effective on a given date
     */
    public function isEffectiveOn($date = null): bool
    {
        $d = $date ? Carbon::parse($date)->startOfDay() : Carbon::now()->startOfDay();

        if ($this->effective_from && $d->lt(Carbon::parse($this->effective_from)->startOfDay())) {
            return false;
        }

        if ($this->effective_to && $d->gt(Carbon::parse($this->effective_to)->endOfDay())) {
            return false;
        }

        return true;
    }

    /**
     * Scope for active rules covering a specific date
     */
    public function scopeActiveOnDate($query, $date = null)
    {
        $d = $date ? Carbon::parse($date)->toDateString() : Carbon::now()->toDateString();

        return $query->where('status', 1)
            ->where(function ($q) use ($d) {
                $q->whereNull('effective_from')->orWhere('effective_from', '<=', $d);
            })
            ->where(function ($q) use ($d) {
                $q->whereNull('effective_to')->orWhere('effective_to', '>=', $d);
            });
    }
}
