<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'status',
        'code',
        'avatar',
        'password',
        'is_demo',
        'trashed_by',
        'trashed_at',
        'trash_reason',
        'previous_status',
        'anonymized_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_demo' => 'boolean',
            'trashed_at' => 'datetime',
            'anonymized_at' => 'datetime',
        ];
    }

    // Status checks
    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active';
    }

    // Role checks
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin']);
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function isPartner(): bool
    {
        return $this->role === 'partner';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isDeveloper(): bool
    {
        if ($this->status !== 'active' || $this->trashed()) {
            return false;
        }

        $allowedIds = config('developer.user_ids', []);
        return !empty($allowedIds) && in_array((int) $this->id, $allowedIds, true);
    }

    // Relationships
    public function customer()
    {
        return $this->hasOne(Customer::class);
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function employeeAttendances()
    {
        return $this->hasMany(EmployeeAttendance::class);
    }

    public function employeeTasks()
    {
        return $this->hasMany(EmployeeTask::class);
    }

    public function partner()
    {
        return $this->hasOne(Partner::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function hasRole(string $roleName): bool
    {
        if ($this->role === $roleName) {
            return true;
        }
        return $this->roles()->where('name', $roleName)->exists();
    }

    public function hasPermission(string $permissionName): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        foreach ($this->roles as $role) {
            if ($role->permissions()->where('name', $permissionName)->exists()) {
                return true;
            }
        }

        if ($this->role) {
            $primaryRole = Role::where('name', $this->role)->first();
            if ($primaryRole && $primaryRole->permissions()->where('name', $permissionName)->exists()) {
                return true;
            }
        }

        return false;
    }

    public function sendPasswordResetNotification($token): void
    {
        if ($this->isAdmin() || $this->isSuperAdmin()) {
            $url = route('admin.password.reset', ['token' => $token, 'email' => $this->getEmailForPasswordReset()]);
        } else {
            $url = url('/reset-password/' . $token . '?email=' . urlencode($this->getEmailForPasswordReset()));
        }

        $this->notify(new \App\Notifications\AdminResetPasswordNotification($url));
    }
}
