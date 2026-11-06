<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'reviewer_id',
        'review_period',
        'period_type',
        'performance_score',
        'target_metric',
        'achieved_metric',
        'task_completion_rate',
        'manager_feedback',
        'employee_remarks',
        'improvement_notes',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'performance_score' => 'decimal:2',
        'target_metric' => 'decimal:2',
        'achieved_metric' => 'decimal:2',
        'task_completion_rate' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}

