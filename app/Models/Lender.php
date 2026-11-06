<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lender extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'logo', 'type', 'min_interest_rate', 'max_interest_rate',
        'min_tenure_months', 'max_tenure_months', 'processing_fee_pct',
        'min_loan_amount', 'max_loan_amount', 'rating', 'is_active',
        'features', 'description'
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
    ];

    public function schemes()
    {
        return $this->hasMany(LoanScheme::class);
    }

    public function applications()
    {
        return $this->hasMany(LoanApplication::class);
    }
}
