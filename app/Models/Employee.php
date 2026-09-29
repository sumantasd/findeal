<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'employee_code', 'department', 'designation',
        'joining_date', 'salary', 'supervisor_id', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function applications()
    {
        return $this->hasMany(LoanApplication::class);
    }
}
