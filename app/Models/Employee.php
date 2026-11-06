<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'employee_code',
        'department',
        'department_id',
        'designation',
        'employment_type',
        'address',
        'avatar_path',
        'joining_date',
        'salary',
        'performance_rating',
        'monthly_capacity_tasks',
        'supervisor_id',
        'status',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'salary' => 'decimal:2',
        'performance_rating' => 'decimal:2',
        'monthly_capacity_tasks' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(Employee::class, 'supervisor_id');
    }

    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'supervisor_id');
    }

    public function departmentRel()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function applications()
    {
        return $this->hasMany(LoanApplication::class);
    }

    public function performanceReviews()
    {
        return $this->hasMany(PerformanceReview::class, 'employee_id');
    }

    public function assignedTickets()
    {
        return $this->hasMany(SupportTicket::class, 'assigned_employee_id');
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class, 'user_id', 'user_id');
    }

    public function attendances()
    {
        return $this->hasMany(EmployeeAttendance::class);
    }

    public function tasks()
    {
        return $this->hasMany(EmployeeTask::class);
    }

    public function isActive(): bool
    {
        return strtolower($this->status) === 'active' && ($this->user?->status === 'active');
    }

    public function deactivate(): void
    {
        $this->update(['status' => 'inactive']);
        if ($this->user) {
            $this->user->update(['status' => 'inactive']);
        }
    }

    public function activate(): void
    {
        $this->update(['status' => 'active']);
        if ($this->user) {
            $this->user->update(['status' => 'active']);
        }
    }
}
