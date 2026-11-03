<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissionsByModule = [
            'dashboard' => [
                ['name' => 'dashboard.view', 'display_name' => 'View Admin Dashboard', 'description' => 'Access executive overview'],
                ['name' => 'dashboard.kpis', 'display_name' => 'View Executive KPIs', 'description' => 'Access key performance metrics'],
                ['name' => 'dashboard.export', 'display_name' => 'Export Dashboard Data', 'description' => 'Export platform summaries'],
            ],
            'website' => [
                ['name' => 'website.view', 'display_name' => 'View Website CMS', 'description' => 'Browse CMS content and pages'],
                ['name' => 'website.edit', 'display_name' => 'Edit Website CMS', 'description' => 'Modify page contents and SEO'],
                ['name' => 'website.manage', 'display_name' => 'Manage Media & Nav', 'description' => 'Upload media and update navigation'],
            ],
            'users' => [
                ['name' => 'users.view', 'display_name' => 'View Users & Activity', 'description' => 'Browse system accounts'],
                ['name' => 'users.create', 'display_name' => 'Create Users', 'description' => 'Provision new accounts'],
                ['name' => 'users.edit', 'display_name' => 'Edit Users', 'description' => 'Modify user profile records'],
                ['name' => 'users.delete', 'display_name' => 'Delete Users', 'description' => 'Archive or remove accounts'],
                ['name' => 'users.toggle_status', 'display_name' => 'Activate/Suspend Users', 'description' => 'Change account status'],
                ['name' => 'users.roles', 'display_name' => 'Manage Roles', 'description' => 'Assign and configure roles'],
            ],
            'agents' => [
                ['name' => 'agents.view', 'display_name' => 'View DSA Agents', 'description' => 'Browse DSA agent rosters'],
                ['name' => 'agents.approve', 'display_name' => 'Approve Agent KYC', 'description' => 'Verify and approve DSA partners'],
                ['name' => 'agents.reject', 'display_name' => 'Reject Agent KYC', 'description' => 'Decline incomplete KYC requests'],
                ['name' => 'agents.edit', 'display_name' => 'Edit Agent Details', 'description' => 'Update partner configuration'],
                ['name' => 'agents.export', 'display_name' => 'Export Agent Data', 'description' => 'Download partner spreadsheets'],
            ],
            'leads' => [
                ['name' => 'leads.view', 'display_name' => 'View Customer Leads', 'description' => 'Browse leads and inquiries'],
                ['name' => 'leads.create', 'display_name' => 'Create Leads', 'description' => 'Record new lead opportunities'],
                ['name' => 'leads.edit', 'display_name' => 'Edit Leads', 'description' => 'Update lead stage and follow-ups'],
                ['name' => 'leads.assign', 'display_name' => 'Assign Leads', 'description' => 'Delegate leads to employees'],
                ['name' => 'leads.export', 'display_name' => 'Export Leads', 'description' => 'Export lead spreadsheets'],
            ],
            'loans' => [
                ['name' => 'loans.view', 'display_name' => 'View Loan Applications', 'description' => 'Access application list and details'],
                ['name' => 'loans.create', 'display_name' => 'Create Applications', 'description' => 'Initiate borrower loan files'],
                ['name' => 'loans.edit', 'display_name' => 'Edit Applications', 'description' => 'Modify loan terms and notes'],
                ['name' => 'loans.status_update', 'display_name' => 'Update Loan Status', 'description' => 'Progress loan lifecycle stage'],
                ['name' => 'loans.verify_document', 'display_name' => 'Verify Loan Documents', 'description' => 'Review and verify customer KYC'],
                ['name' => 'loans.export', 'display_name' => 'Export Applications', 'description' => 'Export loan portfolio datasets'],
            ],
            'lenders' => [
                ['name' => 'lenders.view', 'display_name' => 'View Lenders & Schemes', 'description' => 'View banking partners and matrices'],
                ['name' => 'lenders.create', 'display_name' => 'Create Lenders & Schemes', 'description' => 'Add new bank scheme rates'],
                ['name' => 'lenders.edit', 'display_name' => 'Edit Lenders & Schemes', 'description' => 'Update product criteria and rates'],
                ['name' => 'lenders.delete', 'display_name' => 'Delete Lenders', 'description' => 'Deactivate lender profiles'],
            ],
            'operations' => [
                ['name' => 'operations.view', 'display_name' => 'View Operations Tasks', 'description' => 'Track internal operational queues'],
                ['name' => 'operations.manage', 'display_name' => 'Manage Workflows', 'description' => 'Reorder priority task queues'],
                ['name' => 'operations.assign', 'display_name' => 'Assign Operations', 'description' => 'Assign tasks to operations staff'],
            ],
            'finance' => [
                ['name' => 'finance.view', 'display_name' => 'View Finance & Payouts', 'description' => 'Access commission and payout logs'],
                ['name' => 'finance.approve_commission', 'display_name' => 'Approve Commissions', 'description' => 'Authorize DSA commission disbursements'],
                ['name' => 'finance.process_payout', 'display_name' => 'Process Payouts', 'description' => 'Execute bank transfers and mark paid'],
                ['name' => 'finance.export', 'display_name' => 'Export Financials', 'description' => 'Export financial audit trails'],
            ],
            'staff' => [
                ['name' => 'staff.view', 'display_name' => 'View Staff Accounts', 'description' => 'Browse employee directory'],
                ['name' => 'staff.create', 'display_name' => 'Create Staff', 'description' => 'Onboard new back-office personnel'],
                ['name' => 'staff.edit', 'display_name' => 'Edit Staff', 'description' => 'Update designations and departments'],
            ],
            'reports' => [
                ['name' => 'reports.view', 'display_name' => 'View Analytical Reports', 'description' => 'Access system business reporting'],
                ['name' => 'reports.export', 'display_name' => 'Export Reports', 'description' => 'Export management reports'],
            ],
            'support' => [
                ['name' => 'support.view', 'display_name' => 'View Support Tickets', 'description' => 'Browse customer and agent queries'],
                ['name' => 'support.reply', 'display_name' => 'Reply Support Tickets', 'description' => 'Respond to open support tickets'],
            ],
            'audit' => [
                ['name' => 'audit.view', 'display_name' => 'View Audit Logs', 'description' => 'Inspect immutable administrative audit logs'],
            ],
            'settings' => [
                ['name' => 'settings.view', 'display_name' => 'View Settings', 'description' => 'Browse system configurations'],
                ['name' => 'settings.edit', 'display_name' => 'Edit Settings', 'description' => 'Update portal parameters'],
            ],
        ];

        // Ensure roles exist
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin'], ['display_name' => 'Super Administrator']);
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $employeeRole = Role::firstOrCreate(['name' => 'employee'], ['display_name' => 'FINDEAL Employee']);
        $partnerRole = Role::firstOrCreate(['name' => 'partner'], ['display_name' => 'DSA Partner']);
        $customerRole = Role::firstOrCreate(['name' => 'customer'], ['display_name' => 'Customer']);

        $allPermissionIds = [];
        $adminPermissionIds = [];
        $employeePermissionIds = [];

        foreach ($permissionsByModule as $category => $perms) {
            foreach ($perms as $pData) {
                $permission = Permission::updateOrCreate(
                    ['name' => $pData['name']],
                    [
                        'display_name' => $pData['display_name'],
                        'category' => $category,
                        'description' => $pData['description'] ?? null,
                    ]
                );

                $allPermissionIds[] = $permission->id;

                // Grant to Admin (all except sensitive settings & user roles)
                if (!in_array($pData['name'], ['users.roles', 'settings.edit'])) {
                    $adminPermissionIds[] = $permission->id;
                }

                // Grant to Employee (leads, loans, operations, support)
                if (in_array($category, ['leads', 'loans', 'operations', 'support']) || $pData['name'] === 'dashboard.view') {
                    $employeePermissionIds[] = $permission->id;
                }
            }
        }

        // Sync to roles
        $superAdminRole->permissions()->sync($allPermissionIds);
        $adminRole->permissions()->sync($adminPermissionIds);
        $employeeRole->permissions()->sync($employeePermissionIds);

        // Sync existing users to role_user pivot based on their `users.role` column
        $users = User::all();
        foreach ($users as $user) {
            $matchingRole = match ($user->role) {
                'super_admin' => $superAdminRole,
                'admin' => $adminRole,
                'employee' => $employeeRole,
                'partner' => $partnerRole,
                'customer' => $customerRole,
                default => null,
            };

            if ($matchingRole) {
                $user->roles()->syncWithoutDetaching([$matchingRole->id]);
            }
        }
    }
}

