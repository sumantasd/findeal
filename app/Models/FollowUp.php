<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id', 'application_id', 'user_id', 'follow_up_date',
        'follow_up_type', 'remarks', 'status'
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function application()
    {
        return $this->belongsTo(LoanApplication::class, 'application_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function employee()
    {
        return $this->hasOneThrough(Employee::class, User::class, 'id', 'user_id', 'user_id', 'id');
    }

    public function getScheduledAtAttribute()
    {
        return $this->attributes['follow_up_date'] ?? null;
    }

    public function getNotesAttribute()
    {
        return $this->attributes['remarks'] ?? null;
    }
}
