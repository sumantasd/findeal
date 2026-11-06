<?php

namespace App\Services\UserManagement;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserManagementService
{
    /**
     * Get paginated users directory with advanced filtering and KPI metrics.
     */
    public function getUsersData(Request $request): array
    {
        $query = User::with(['roles', 'employee', 'partner', 'customer']);

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('email', 'LIKE', "%{$s}%")
                  ->orWhere('phone', 'LIKE', "%{$s}%")
                  ->orWhere('code', 'LIKE', "%{$s}%");
            });
        }

        // Role Filter
        if ($request->filled('role')) {
            $roleFilter = $request->role;
            $query->where(function ($q) use ($roleFilter) {
                $q->where('role', $roleFilter)
                  ->orWhereHas('roles', fn($rq) => $rq->where('name', $roleFilter));
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Date Range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from)->startOfDay());
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        // Summary KPI Metrics
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'active')->count();
        $suspendedUsers = User::where('status', 'suspended')->count();
        $staffUsers = User::whereIn('role', ['super_admin', 'admin', 'employee'])->count();
        $partnerUsers = User::where('role', 'partner')->count();
        $customerUsers = User::where('role', 'customer')->count();

        // Check for CSV Export
        if ($request->query('export') === 'csv') {
            return [
                'exportResponse' => $this->exportUsersCsv($query->latest()->get())
            ];
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $allRoles = Role::all();

        return [
            'users' => $users,
            'allRoles' => $allRoles,
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'suspendedUsers' => $suspendedUsers,
            'staffUsers' => $staffUsers,
            'partnerUsers' => $partnerUsers,
            'customerUsers' => $customerUsers,
            'searchQuery' => $request->query('search', ''),
            'selectedRole' => $request->query('role', ''),
            'selectedStatus' => $request->query('status', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Export Users list to CSV Stream.
     */
    public function exportUsersCsv($usersCollection): StreamedResponse
    {
        $filename = 'findeal_users_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($usersCollection) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['User ID', 'Name', 'Email', 'Mobile', 'Assigned Role', 'Account Status', 'Code / Ref', 'Registration Date']);

            foreach ($usersCollection as $u) {
                fputcsv($handle, [
                    '#USR-' . $u->id,
                    $u->name,
                    $u->email,
                    $u->phone ?: 'N/A',
                    ucfirst(str_replace('_', ' ', $u->role)),
                    ucfirst($u->status),
                    $u->code ?: 'N/A',
                    $u->created_at ? $u->created_at->format('Y-m-d H:i:s') : 'N/A',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get Roles matrix with grouped modular permissions.
     */
    public function getRolesAndPermissionsData(): array
    {
        $roles = Role::withCount('users')->with('permissions')->get();
        $permissions = Permission::all();

        // 14 Logical Modules Mapping
        $moduleLabels = [
            'dashboard' => '1. Dashboard & Executive KPIs',
            'website' => '2. Website CMS & Content',
            'users' => '3. User Accounts & Identity',
            'agents' => '4. DSA Partners & Agents',
            'leads' => '5. Inbound Leads & Customers',
            'loans' => '6. Loan Applications & Documents',
            'lenders' => '7. Banking Institutions & Schemes',
            'operations' => '8. Operations & Task Workflows',
            'finance' => '9. Commissions & Disbursements',
            'staff' => '10. Staff & Internal Operations',
            'reports' => '11. Analytical Reports & Exports',
            'support' => '12. Helpdesk & Support Tickets',
            'audit' => '13. Security Audit Trails & Logs',
            'settings' => '14. Global Platform Configuration',
        ];

        $groupedPermissions = [];
        foreach ($moduleLabels as $catKey => $catLabel) {
            $catPerms = $permissions->where('category', $catKey)->values();
            if ($catPerms->isNotEmpty()) {
                $groupedPermissions[$catKey] = [
                    'label' => $catLabel,
                    'permissions' => $catPerms,
                ];
            }
        }

        // Total Counts
        $totalRoles = $roles->count();
        $totalPermissions = $permissions->count();
        $totalRoleAssignments = DB::table('role_user')->count();

        return [
            'roles' => $roles,
            'groupedPermissions' => $groupedPermissions,
            'allPermissions' => $permissions,
            'totalRoles' => $totalRoles,
            'totalPermissions' => $totalPermissions,
            'totalRoleAssignments' => $totalRoleAssignments,
        ];
    }

    /**
     * Get paginated Activity logs with search, multi-filters, and CSV export.
     */
    public function getUserActivitiesData(Request $request): array
    {
        $query = ActivityLog::with('user');

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('description', 'LIKE', "%{$s}%")
                  ->orWhere('action', 'LIKE', "%{$s}%")
                  ->orWhere('ip_address', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($uq) use ($s) {
                      $uq->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%");
                  });
            });
        }

        // User Filter
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Role Filter (via user)
        if ($request->filled('role')) {
            $r = $request->role;
            $query->whereHas('user', fn($uq) => $uq->where('role', $r));
        }

        // Action Filter
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Module / Entity Filter
        if ($request->filled('module')) {
            $m = $request->module;
            if ($m === 'system') {
                $query->whereNull('entity_type');
            } else {
                $query->where('entity_type', 'LIKE', "%{$m}%");
            }
        }

        // Date Range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from)->startOfDay());
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        // Check for CSV Export
        if ($request->query('export') === 'csv') {
            return [
                'exportResponse' => $this->exportActivitiesCsv($query->latest()->get())
            ];
        }

        $activities = $query->latest()->paginate(20)->withQueryString();

        // Summary KPI Metrics
        $totalLogs = ActivityLog::count();
        $todayLogs = ActivityLog::where('created_at', '>=', Carbon::today())->count();
        $activeActors = DB::table('activity_logs')->distinct('user_id')->count('user_id');
        $monitoredActions = DB::table('activity_logs')->distinct('action')->count('action');

        $distinctActions = ActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');
        $actors = DB::table('activity_logs')
            ->join('users', 'activity_logs.user_id', '=', 'users.id')
            ->select('users.id', 'users.name')
            ->distinct()
            ->orderBy('users.name')
            ->get();

        $distinctModules = [
            'User' => 'Users & Identity',
            'Role' => 'Roles & Permissions',
            'LoanApplication' => 'Loan Applications',
            'Partner' => 'DSA Partners',
            'Payout' => 'Payouts & Finance',
            'system' => 'System Broadcasts',
        ];

        return [
            'activities' => $activities,
            'totalLogs' => $totalLogs,
            'todayLogs' => $todayLogs,
            'activeActors' => $activeActors,
            'monitoredActions' => $monitoredActions,
            'distinctActions' => $distinctActions,
            'actors' => $actors,
            'distinctModules' => $distinctModules,
            'searchQuery' => $request->query('search', ''),
            'selectedUser' => $request->query('user_id', ''),
            'selectedRole' => $request->query('role', ''),
            'selectedAction' => $request->query('action', ''),
            'selectedModule' => $request->query('module', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Export Activity Logs to CSV Stream.
     */
    public function exportActivitiesCsv($logsCollection): StreamedResponse
    {
        $filename = 'findeal_activity_logs_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($logsCollection) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Log ID', 'User Name', 'User Role', 'Action Event', 'Description', 'Target Entity', 'Entity ID', 'IP Address', 'Timestamp']);

            foreach ($logsCollection as $log) {
                fputcsv($handle, [
                    '#LOG-' . $log->id,
                    $log->user->name ?? 'System Automated',
                    $log->user->role ?? 'system',
                    $log->action,
                    $log->description,
                    $log->entity_type ?: 'System Scope',
                    $log->entity_id ?: 'N/A',
                    $log->ip_address ?: '127.0.0.1',
                    $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : 'N/A',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}

