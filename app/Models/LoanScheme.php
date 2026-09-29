<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanScheme extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'lender_id', 'scheme_name', 'interest_rate',
        'min_cibil_score', 'min_income', 'processing_fee_text',
        'tenure_options', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(LoanProduct::class, 'product_id');
    }

    public function lender()
    {
        return $this->belongsTo(Lender::class, 'lender_id');
    }
}
