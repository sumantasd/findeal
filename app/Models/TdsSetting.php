<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TdsSetting extends Model
{
    use HasFactory;

    protected $table = 'tds_settings';

    protected $fillable = [
        'is_active', 'section', 'rate_pan_available', 'rate_pan_unavailable',
        'annual_threshold', 'payee_category', 'effective_from', 'remarks',
        'created_by', 'approved_by', 'approved_at'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'rate_pan_available' => 'decimal:2',
        'rate_pan_unavailable' => 'decimal:2',
        'annual_threshold' => 'decimal:2',
        'effective_from' => 'date',
        'approved_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the active approved TDS setting or fallback to default
     */
    public static function getActiveSetting()
    {
        return static::where('is_active', 1)
            ->whereNotNull('approved_at')
            ->latest('id')
            ->first();
    }
}

