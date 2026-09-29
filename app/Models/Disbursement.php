<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disbursement extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'sanction_id', 'disbursement_no', 'disbursed_amount',
        'net_disbursed_amount', 'deduction_amount', 'disbursement_date',
        'reference_no', 'status', 'remarks'
    ];

    public function application()
    {
        return $this->belongsTo(LoanApplication::class, 'application_id');
    }

    public function sanction()
    {
        return $this->belongsTo(Sanction::class);
    }
}
