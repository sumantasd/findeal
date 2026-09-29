<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sanction extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'lender_id', 'sanction_letter_no', 'sanctioned_amount',
        'interest_rate', 'tenure_months', 'sanction_date', 'valid_till',
        'sanction_letter_path', 'status', 'remarks'
    ];

    public function application()
    {
        return $this->belongsTo(LoanApplication::class, 'application_id');
    }

    public function lender()
    {
        return $this->belongsTo(Lender::class);
    }
}
