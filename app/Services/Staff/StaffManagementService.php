<?php

namespace App\Services\Staff;

use App\Models\Employee;
use App\Models\Department;
use App\Models\PerformanceReview;
use App\Models\User;
use App\Models\FollowUp;
use App\Models\LoanApplication;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StaffManagementService
{
    /**
     * List employees with filtering and pagination.
     */
    public function listEmployees(array $filters = [], int $perPage = 15)
    {
        $query = Employee::with(['user', 'departmentRel', 'supervisor.user']);

        if (!empty($filters['search'])) {
            $s = trim($filters['search']);
            $query->where(function ($q) use ($s) {
                $q->where('employee_code', 'LIKE', "%{$s}%")
                  ->orWhere('department', 'LIKE', "%{$s}%")
                  ->orWhere('designation', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        if (!empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        } elseif (!empty($filters['department'])) {
            $query->where('department', $filters['department']);
        }

        if (!empty($filters['designation'])) {
            $query->where('designation', $filters['designation']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    /**
     * Generate unique employee code.
     */
    public function generateEmployeeCode(): string
    {
        do {
            $code = 'EMP-' . date('Y') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (Employee::where('employee_code', $code)->exists());

        return $code;
    }

    /**
     * Create a new staff employee and system account.
     */
    public function createEmployee(array $data, int $creatorId): Employee
    {
        return DB::transaction(function () use ($data, $creatorId) {
            // Check email uniqueness
            if (User::where('email', $data['email'])->exists()) {
                throw ValidationException::withMessages(['email' => 'A user with this email address already exists.']);
            }

            // Create user login
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password'] ?? 'Findeal@' . rand(1000, 9999)),
                'role' => $data['role'] ?? 'employee',
                'status' => 'active',
            ]);

            // Assign role if Spatie / role system used
            if (method_exists($user, 'roles') && !empty($data['role_id'])) {
                $user->roles()->sync([(int)$data['role_id']]);
            }

            // Determine department name
            $deptName = 'Operations';
            $deptId = null;
            if (!empty($data['department_id'])) {
                $dept = Department::find($data['department_id']);
                if ($dept) {
                    $deptId = $dept->id;
                    $deptName = $dept->name;
                }
            } elseif (!empty($data['department'])) {
                $deptName = $data['department'];
                $dept = Department::where('name', $deptName)->first();
                if ($dept) {
                    $deptId = $dept->id;
                }
            }

            $employeeCode = !empty($data['employee_code']) ? $data['employee_code'] : $this->generateEmployeeCode();

            $employee = Employee::create([
                'user_id' => $user->id,
                'employee_code' => $employeeCode,
                'department' => $deptName,
                'department_id' => $deptId,
                'designation' => $data['designation'] ?? 'Loan Officer',
                'employment_type' => $data['employment_type'] ?? 'Full-time',
                'address' => $data['address'] ?? null,
                'joining_date' => $data['joining_date'] ?? now()->toDateString(),
                'salary' => isset($data['salary']) ? (float)$data['salary'] : 0.00,
                'performance_rating' => isset($data['performance_rating']) ? (float)$data['performance_rating'] : 4.00,
                'monthly_capacity_tasks' => isset($data['monthly_capacity_tasks']) ? (int)$data['monthly_capacity_tasks'] : 30,
                'supervisor_id' => !empty($data['supervisor_id']) ? (int)$data['supervisor_id'] : null,
                'status' => 'active',
            ]);

            ActivityLog::create([
                'user_id' => $creatorId,
                'action' => 'employee_created',
                'description' => "Created employee {$user->name} ({$employeeCode}) in {$deptName}.",
                'entity_type' => Employee::class,
                'entity_id' => $employee->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $employee;
        });
    }

    /**
     * Update employee details.
     */
    public function updateEmployee(int $id, array $data, int $modifierId): Employee
    {
        return DB::transaction(function () use ($id, $data, $modifierId) {
            $employee = Employee::with('user')->findOrFail($id);

            // Update user
            if ($employee->user) {
                $userUpdates = [];
                if (isset($data['name'])) $userUpdates['name'] = $data['name'];
                if (isset($data['email'])) {
                    if (User::where('email', $data['email'])->where('id', '!=', $employee->user_id)->exists()) {
                        throw ValidationException::withMessages(['email' => 'Email is already taken by another account.']);
                    }
                    $userUpdates['email'] = $data['email'];
                }
                if (isset($data['phone'])) $userUpdates['phone'] = $data['phone'];
                if (!empty($data['password'])) {
                    $userUpdates['password'] = Hash::make($data['password']);
                }
                if (isset($data['status'])) {
                    $userUpdates['status'] = (strtolower($data['status']) === 'active' ? 'active' : 'inactive');
                }
                $employee->user->update($userUpdates);

                if (!empty($data['role_id']) && method_exists($employee->user, 'roles')) {
                    $employee->user->roles()->sync([(int)$data['role_id']]);
                }
            }

            // Department resolution
            $deptName = $employee->department;
            $deptId = $employee->department_id;
            if (!empty($data['department_id'])) {
                $dept = Department::find($data['department_id']);
                if ($dept) {
                    $deptId = $dept->id;
                    $deptName = $dept->name;
                }
            } elseif (!empty($data['department'])) {
                $deptName = $data['department'];
                $dept = Department::where('name', $deptName)->first();
                if ($dept) {
                    $deptId = $dept->id;
                }
            }

            $empUpdates = [
                'department' => $deptName,
                'department_id' => $deptId,
                'designation' => $data['designation'] ?? $employee->designation,
                'employment_type' => $data['employment_type'] ?? $employee->employment_type,
                'address' => array_key_exists('address', $data) ? $data['address'] : $employee->address,
                'joining_date' => $data['joining_date'] ?? $employee->joining_date,
                'supervisor_id' => array_key_exists('supervisor_id', $data) ? ($data['supervisor_id'] ?: null) : $employee->supervisor_id,
                'status' => $data['status'] ?? $employee->status,
            ];

            if (isset($data['salary'])) {
                $empUpdates['salary'] = (float)$data['salary'];
            }
            if (isset($data['monthly_capacity_tasks'])) {
                $empUpdates['monthly_capacity_tasks'] = (int)$data['monthly_capacity_tasks'];
            }

            $employee->update($empUpdates);

            ActivityLog::create([
                'user_id' => $modifierId,
                'action' => 'employee_updated',
                'description' => "Updated employee record for {$employee->user?->name} ({$employee->employee_code}).",
                'entity_type' => Employee::class,
                'entity_id' => $employee->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $employee;
        });
    }

    /**
     * Toggle employee active/inactive status.
     */
    public function toggleStatus(int $id, int $modifierId): Employee
    {
        $employee = Employee::with('user')->findOrFail($id);
        $newStatus = ($employee->status === 'active') ? 'inactive' : 'active';

        $employee->update(['status' => $newStatus]);
        if ($employee->user) {
            $employee->user->update(['status' => ($newStatus === 'active' ? 'active' : 'inactive')]);
        }

        ActivityLog::create([
            'user_id' => $modifierId,
            'action' => 'employee_status_toggled',
            'description' => "Changed employee {$employee->user?->name} status to {$newStatus}.",
            'entity_type' => Employee::class,
            'entity_id' => $employee->id,
        ]);

        return $employee;
    }

    /**
     * List all departments with headcount and manager info.
     */
    public function listDepartments(array $filters = [])
    {
        $query = Department::with(['head.user'])->withCount([
            'employees as total_employees_count',
            'employees as active_employees_count' => function ($q) {
                $q->where('status', 'active');
            }
        ]);

        if (!empty($filters['search'])) {
            $s = trim($filters['search']);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('code', 'LIKE', "%{$s}%")
                  ->orWhere('description', 'LIKE', "%{$s}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->get();
    }

    /**
     * Create department.
     */
    public function createDepartment(array $data, int $creatorId): Department
    {
        $code = strtoupper(trim($data['code']));
        if (Department::where('code', $code)->exists()) {
            throw ValidationException::withMessages(['code' => "Department code {$code} is already in use."]);
        }

        $department = Department::create([
            'name' => trim($data['name']),
            'code' => $code,
            'description' => $data['description'] ?? null,
            'head_employee_id' => !empty($data['head_employee_id']) ? (int)$data['head_employee_id'] : null,
            'status' => $data['status'] ?? 'active',
        ]);

        ActivityLog::create([
            'user_id' => $creatorId,
            'action' => 'department_created',
            'description' => "Created department {$department->name} ({$department->code}).",
            'entity_type' => Department::class,
            'entity_id' => $department->id,
        ]);

        return $department;
    }

    /**
     * Update department.
     */
    public function updateDepartment(int $id, array $data, int $modifierId): Department
    {
        $department = Department::findOrFail($id);

        if (!empty($data['code'])) {
            $code = strtoupper(trim($data['code']));
            if (Department::where('code', $code)->where('id', '!=', $id)->exists()) {
                throw ValidationException::withMessages(['code' => "Department code {$code} is already in use."]);
            }
            $department->code = $code;
        }

        if (!empty($data['name'])) {
            $department->name = trim($data['name']);
        }
        if (array_key_exists('description', $data)) {
            $department->description = $data['description'];
        }
        if (array_key_exists('head_employee_id', $data)) {
            $department->head_employee_id = $data['head_employee_id'] ?: null;
        }
        if (!empty($data['status'])) {
            $department->status = $data['status'];
        }

        $department->save();

        ActivityLog::create([
            'user_id' => $modifierId,
            'action' => 'department_updated',
            'description' => "Updated department {$department->name} ({$department->code}).",
            'entity_type' => Department::class,
            'entity_id' => $department->id,
        ]);

        return $department;
    }

    /**
     * Delete department with dependency check.
     */
    public function deleteDepartment(int $id, int $modifierId): void
    {
        $department = Department::withCount('employees')->findOrFail($id);

        if ($department->employees_count > 0) {
            throw ValidationException::withMessages([
                'department' => "Cannot delete department '{$department->name}' because {$department->employees_count} employee(s) are currently assigned to it. Please reassign them first."
            ]);
        }

        $deptName = $department->name;
        $department->delete();

        ActivityLog::create([
            'user_id' => $modifierId,
            'action' => 'department_deleted',
            'description' => "Deleted empty department {$deptName}.",
            'entity_type' => Department::class,
            'entity_id' => $id,
        ]);
    }

    /**
     * Create performance review (maker action).
     */
    public function createPerformanceReview(array $data, int $reviewerId): PerformanceReview
    {
        $employee = Employee::findOrFail($data['employee_id']);

        // Calculate automated operational metrics for context
        $operationalStats = $this->calculateEmployeeOperationalMetrics($employee->id);

        $review = PerformanceReview::create([
            'employee_id' => $employee->id,
            'reviewer_id' => $reviewerId,
            'review_period' => $data['review_period'],
            'period_type' => $data['period_type'] ?? 'monthly',
            'performance_score' => (float)$data['performance_score'], // Manual appraisal rating
            'target_metric' => (float)($data['target_metric'] ?? 0.00),
            'achieved_metric' => (float)($data['achieved_metric'] ?? $operationalStats['disbursed_volume']),
            'task_completion_rate' => (float)($data['task_completion_rate'] ?? $operationalStats['completion_rate']),
            'manager_feedback' => $data['manager_feedback'] ?? null,
            'employee_remarks' => $data['employee_remarks'] ?? null,
            'improvement_notes' => $data['improvement_notes'] ?? null,
            'status' => $data['status'] ?? 'Submitted',
        ]);

        ActivityLog::create([
            'user_id' => $reviewerId,
            'action' => 'performance_review_created',
            'description' => "Created performance review for {$employee->user?->name} ({$review->review_period}).",
            'entity_type' => PerformanceReview::class,
            'entity_id' => $review->id,
        ]);

        return $review;
    }

    /**
     * Approve performance review (dual-control checker action).
     */
    public function approvePerformanceReview(int $reviewId, int $approverId): PerformanceReview
    {
        $review = PerformanceReview::with(['employee.user', 'reviewer'])->findOrFail($reviewId);

        // Dual-control enforcement: Maker cannot be Checker
        if ($review->reviewer_id === $approverId) {
            throw ValidationException::withMessages([
                'approval' => 'Maker-Checker Violation: You cannot approve a performance review you evaluated. Another administrator or manager must review and sign off.'
            ]);
        }

        $review->update([
            'status' => 'Approved',
            'approved_by' => $approverId,
            'approved_at' => now(),
        ]);

        // Sync employee performance rating
        if ($review->performance_score > 0) {
            $review->employee->update([
                'performance_rating' => $review->performance_score
            ]);
        }

        ActivityLog::create([
            'user_id' => $approverId,
            'action' => 'performance_review_approved',
            'description' => "Approved performance appraisal for {$review->employee?->user?->name} ({$review->review_period}).",
            'entity_type' => PerformanceReview::class,
            'entity_id' => $review->id,
        ]);

        return $review;
    }

    /**
     * Compute actual operational metrics for an employee from real database records.
     */
    public function calculateEmployeeOperationalMetrics(int $employeeId): array
    {
        $emp = Employee::with('user')->find($employeeId);
        if (!$emp) {
            return ['completed_tasks' => 0, 'total_tasks' => 0, 'completion_rate' => 0, 'disbursed_volume' => 0, 'disbursed_cases' => 0];
        }

        $userId = $emp->user_id;

        $totalTasks = FollowUp::where('user_id', $userId)->count();
        $completedTasks = FollowUp::where('user_id', $userId)->where('status', 'Completed')->count();
        $completionRate = ($totalTasks > 0) ? round(($completedTasks / $totalTasks) * 100, 1) : 0.0;

        $disbursedApps = LoanApplication::where('employee_id', $emp->id)
            ->where('status', 'Disbursed')
            ->get();

        $disbursedVolume = $disbursedApps->sum('disbursed_amount');
        $disbursedCases = $disbursedApps->count();

        return [
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'completion_rate' => $completionRate,
            'disbursed_cases' => $disbursedCases,
            'disbursed_volume' => $disbursedVolume,
        ];
    }

    /**
     * Get workload distribution metrics across staff officers.
     */
    public function getWorkloadDistribution(array $filters = []): array
    {
        $query = Employee::with(['user', 'departmentRel'])->where('status', 'active');

        if (!empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        } elseif (!empty($filters['department'])) {
            $query->where('department', $filters['department']);
        }

        if (!empty($filters['search'])) {
            $s = trim($filters['search']);
            $query->whereHas('user', function ($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('email', 'LIKE', "%{$s}%");
            });
        }

        $staff = $query->get();

        $staffWorkload = [];
        $totalAssigned = 0;
        $totalPending = 0;
        $totalCompleted = 0;
        $totalOverdue = 0;

        foreach ($staff as $emp) {
            $userId = $emp->user_id;

            $assigned = FollowUp::where('user_id', $userId)->count();
            $pending = FollowUp::where('user_id', $userId)->where('status', 'Pending')->count();
            $completed = FollowUp::where('user_id', $userId)->where('status', 'Completed')->count();
            $overdue = FollowUp::where('user_id', $userId)->where('status', 'Pending')
                ->where('follow_up_date', '<', now()->toDateString())->count();

            $activeApps = LoanApplication::where('employee_id', $emp->id)
                ->whereNotIn('status', ['Disbursed', 'Rejected', 'Draft'])->count();

            $capacity = $emp->monthly_capacity_tasks > 0 ? $emp->monthly_capacity_tasks : 30;
            $loadPercentage = min(round(($pending / $capacity) * 100, 1), 100);

            $totalAssigned += $assigned;
            $totalPending += $pending;
            $totalCompleted += $completed;
            $totalOverdue += $overdue;

            $staffWorkload[] = [
                'employee' => $emp,
                'assigned_tasks' => $assigned,
                'pending_tasks' => $pending,
                'completed_tasks' => $completed,
                'overdue_tasks' => $overdue,
                'active_applications' => $activeApps,
                'capacity' => $capacity,
                'load_percentage' => $loadPercentage,
                'is_overloaded' => ($pending > $capacity),
            ];
        }

        return [
            'staff' => $staffWorkload,
            'summary' => [
                'total_assigned' => $totalAssigned,
                'total_pending' => $totalPending,
                'total_completed' => $totalCompleted,
                'total_overdue' => $totalOverdue,
                'active_officers' => count($staff),
            ],
        ];
    }

    /**
     * Reassign tasks from one employee to another.
     */
    public function reassignTasks(int $fromUserId, int $toUserId, ?array $taskIds = null, int $modifierId): int
    {
        return DB::transaction(function () use ($fromUserId, $toUserId, $taskIds, $modifierId) {
            $query = FollowUp::where('user_id', $fromUserId)->where('status', 'Pending');

            if (!empty($taskIds)) {
                $query->whereIn('id', $taskIds);
            }

            $count = $query->update(['user_id' => $toUserId]);

            $fromUser = User::find($fromUserId);
            $toUser = User::find($toUserId);

            ActivityLog::create([
                'user_id' => $modifierId,
                'action' => 'tasks_reassigned',
                'description' => "Reassigned {$count} task(s) from {$fromUser?->name} to {$toUser?->name}.",
                'entity_type' => FollowUp::class,
            ]);

            return $count;
        });
    }
}
