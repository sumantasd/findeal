<?php

namespace App\Services\Navigation;

use App\Models\User;
use App\Models\PartnerKyc;
use App\Models\LoanApplication;
use Illuminate\Support\Facades\Schema;

class NavigationService
{
    /**
     * Get permission-filtered and role-specific navigation menu tree.
     */
    public function getNavigationForUser(?User $user): array
    {
        if (!$user) {
            return [];
        }

        $nav = [];
        if ($user->isSuperAdmin()) {
            $nav = $this->getSuperAdminNavigation();
        } elseif ($user->isAdmin()) {
            $nav = $this->getAdminNavigation($user);
        } elseif ($user->isEmployee()) {
            return $this->getEmployeeNavigation($user);
        } elseif ($user->isPartner()) {
            return $this->getPartnerNavigation($user);
        } elseif ($user->isCustomer()) {
            return $this->getCustomerNavigation();
        }

        if ($user->isDeveloper() && ($user->isAdmin() || $user->isSuperAdmin())) {
            $nav[] = [
                'id' => 'developer_control_center',
                'label' => 'Developer Control Center',
                'icon' => 'terminal',
                'route' => 'admin.developer.dashboard',
                'active' => 'admin.developer*',
                'badge' => 'DEV',
                'children' => [
                    ['label' => 'Developer Dashboard', 'route' => 'admin.developer.dashboard'],
                    ['label' => 'Backup & Restore', 'route' => 'admin.backup.index'],
                    ['label' => 'Demo Data Cleanup', 'route' => 'admin.developer.demo-cleanup'],
                    ['label' => 'Customer Management', 'route' => 'admin.developer.customers'],
                    ['label' => 'Partner Management', 'route' => 'admin.developer.partners'],
                    ['label' => 'Trash / Recycle Bin', 'route' => 'admin.developer.trash'],
                    ['label' => 'Full Website Data Reset', 'route' => 'admin.developer.full-reset'],
                    ['label' => 'Audit Logs', 'route' => 'admin.developer.audit-logs'],
                ],
            ];
        }

        return $nav;
    }

    /**
     * Super Admin gets full system navigation across all 15 modules.
     */
    protected function getSuperAdminNavigation(): array
    {
        $pendingKycCount = Schema::hasTable('partner_kycs') ? PartnerKyc::where('verification_status', 'pending')->count() : 0;
        $pendingLoansCount = Schema::hasTable('loan_applications') ? LoanApplication::whereIn('status', ['submitted', 'under_review', 'pending'])->count() : 0;

        return [
            // 1. Dashboard (Single clickable item, no submenu)
            [
                'id' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => 'layout-dashboard',
                'route' => 'admin.dashboard',
                'active' => 'admin.dashboard*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'partner_status',
                'label' => 'Partner Status',
                'icon' => 'shield-check',
                'route' => 'admin.franchise.index',
                'active' => 'admin.franchise*',
                'badge' => null,
                'children' => [],
            ],

            // 2. Partners & Lenders
            [
                'id' => 'agents',
                'label' => 'Partner Management',
                'icon' => 'user-check',
                'route' => 'admin.agents.active',
                'active' => 'admin.agents*',
                'badge' => $pendingKycCount > 0 ? (string)$pendingKycCount : null,
                'children' => [
                    ['label' => 'Active Partners', 'route' => 'admin.agents.active'],
                    ['label' => 'Franchise Payments', 'route' => 'admin.franchise.payments'],
                    ['label' => 'Partner Registrations', 'route' => 'admin.agents.registrations'],
                    ['label' => 'Partner KYC', 'route' => 'admin.agents.kyc', 'badge' => $pendingKycCount > 0 ? (string)$pendingKycCount : null],
                    ['label' => 'Partner Verification', 'route' => 'admin.agents.verification'],
                    ['label' => 'Suspended Partners', 'route' => 'admin.agents.suspended'],
                ],
            ],
            [
                'id' => 'leads',
                'label' => 'Leads & Customers',
                'icon' => 'contact',
                'route' => 'admin.leads',
                'active' => 'admin.leads*',
                'badge' => null,
                'children' => [
                    ['label' => 'All Inbound Leads', 'route' => 'admin.leads'],
                    ['label' => 'Website Inquiries', 'route' => 'admin.leads.website'],
                    ['label' => 'Partner Submitted Leads', 'route' => 'admin.leads.agent'],
                    ['label' => 'Customer Profiles', 'route' => 'admin.leads.customers'],
                    ['label' => 'Lead Assignment', 'route' => 'admin.leads.assignment'],
                ],
            ],
            [
                'id' => 'loans',
                'label' => 'Loan Management',
                'icon' => 'file-text',
                'route' => 'admin.applications',
                'active' => 'admin.loans*|admin.applications*',
                'badge' => $pendingLoansCount > 0 ? (string)$pendingLoansCount : null,
                'children' => [
                    ['label' => 'All Applications', 'route' => 'admin.applications'],
                    ['label' => 'Application Timeline', 'route' => 'admin.loans.timeline'],
                    ['label' => 'Verification Queue', 'route' => 'admin.loans.verification'],
                    ['label' => 'Loan Documents', 'route' => 'admin.loans.documents'],
                    ['label' => 'Underwriter Queries', 'route' => 'admin.loans.queries'],
                ],
            ],
            [
                'id' => 'lenders',
                'label' => 'Lenders & Schemes',
                'icon' => 'landmark',
                'route' => 'admin.lenders',
                'active' => 'admin.lenders*|admin.products*',
                'badge' => null,
                'children' => [
                    ['label' => 'Banking Partners', 'route' => 'admin.lenders'],
                    ['label' => 'Rate Schemes & Matrix', 'route' => 'admin.lenders.schemes'],
                    ['label' => 'Loan Products', 'route' => 'admin.products'],
                ],
            ],

            // 3. Operations & Finance
            [
                'id' => 'operations',
                'label' => 'Operations & Tasks',
                'icon' => 'check-square',
                'route' => 'admin.operations.tasks',
                'active' => 'admin.operations*',
                'badge' => null,
                'children' => [
                    ['label' => 'Pending Staff Tasks', 'route' => 'admin.operations.tasks'],
                    ['label' => 'Workflow Automation', 'route' => 'admin.operations.workflow'],
                    ['label' => 'Priority Queue', 'route' => 'admin.operations.priorities'],
                    ['label' => 'Task Delegation', 'route' => 'admin.operations.assignment'],
                ],
            ],
            [
                'id' => 'finance',
                'label' => 'Commissions & Payouts',
                'icon' => 'wallet',
                'route' => 'admin.commissions',
                'active' => 'admin.commissions*|admin.finance*',
                'badge' => null,
                'children' => [
                    ['label' => 'Partner Commissions', 'route' => 'admin.commissions'],
                    ['label' => 'Disbursement Payouts', 'route' => 'admin.finance.payouts'],
                    ['label' => 'Sanctioned Queue', 'route' => 'admin.finance.sanctions'],
                    ['label' => 'Disbursements', 'route' => 'admin.finance.disbursements'],
                    ['label' => 'Commission Rules', 'route' => 'admin.finance.commission-rules'],
                    ['label' => 'Commission Approvals', 'route' => 'admin.finance.commission-approval'],
                ],
            ],
            [
                'id' => 'staff',
                'label' => 'Staff Directory',
                'icon' => 'briefcase',
                'route' => 'admin.staff.accounts',
                'active' => 'admin.staff*',
                'badge' => null,
                'children' => [
                    ['label' => 'Employee Accounts', 'route' => 'admin.staff.accounts'],
                    ['label' => 'Departments', 'route' => 'admin.staff.departments'],
                    ['label' => 'Performance Tracking', 'route' => 'admin.staff.performance'],
                    ['label' => 'Workload Distribution', 'route' => 'admin.staff.workload'],
                ],
            ],
            [
                'id' => 'reports',
                'label' => 'Analytics & Reports',
                'icon' => 'bar-chart-3',
                'route' => 'admin.reports.financial',
                'active' => 'admin.reports*',
                'badge' => null,
                'children' => [
                    ['label' => 'Financial Reports', 'route' => 'admin.reports.financial'],
                    ['label' => 'Loan Analytics', 'route' => 'admin.reports.loans'],
                    ['label' => 'Partner Performance', 'route' => 'admin.reports.agents'],
                    ['label' => 'Staff Productivity', 'route' => 'admin.reports.staff'],
                    ['label' => 'Data Exports', 'route' => 'admin.reports.exports'],
                ],
            ],
            [
                'id' => 'support',
                'label' => 'Support & Messaging',
                'icon' => 'headphones',
                'route' => 'admin.support.tickets',
                'active' => 'admin.support*',
                'badge' => null,
                'children' => [
                    ['label' => 'Helpdesk Tickets', 'route' => 'admin.support.tickets'],
                    ['label' => 'System Notifications', 'route' => 'admin.support.notifications'],
                    ['label' => 'SMS Gateway Status', 'route' => 'admin.support.messaging-status'],
                ],
            ],

            // 4. Content & Website
            [
                'id' => 'website',
                'label' => 'Website CMS',
                'icon' => 'globe',
                'route' => 'admin.cms.homepage',
                'active' => 'admin.cms*',
                'badge' => null,
                'children' => [
                    ['label' => 'Homepage CMS', 'route' => 'admin.cms.homepage'],
                    ['label' => 'Pages & Articles', 'route' => 'admin.cms.pages'],
                    ['label' => 'Header & Navigation', 'route' => 'admin.cms.navigation'],
                    ['label' => 'Media Library', 'route' => 'admin.cms.media'],
                    ['label' => 'Footer Content', 'route' => 'admin.cms.footer'],
                    ['label' => 'SEO Meta Tags', 'route' => 'admin.cms.seo'],
                    ['label' => 'Global CMS Settings', 'route' => 'admin.cms.settings'],
                ],
            ],

            // 5. Security & System
            [
                'id' => 'users',
                'label' => 'Users & Access',
                'icon' => 'users',
                'route' => 'admin.users',
                'active' => 'admin.users*',
                'badge' => null,
                'children' => [
                    ['label' => 'User Accounts', 'route' => 'admin.users'],
                    ['label' => 'Roles & Permissions', 'route' => 'admin.users.roles'],
                    ['label' => 'User Activity Logs', 'route' => 'admin.users.activity'],
                ],
            ],
            [
                'id' => 'audit',
                'label' => 'Audit & Security',
                'icon' => 'shield-alert',
                'route' => 'admin.audit.admin-actions',
                'active' => 'admin.audit*',
                'badge' => null,
                'children' => [
                    ['label' => 'Admin Activity Logs', 'route' => 'admin.audit.admin-actions'],
                    ['label' => 'Status Change Trail', 'route' => 'admin.audit.status-changes'],
                    ['label' => 'Finance Audit Log', 'route' => 'admin.audit.finance-activity'],
                    ['label' => 'Document Access Trail', 'route' => 'admin.audit.document-access'],
                ],
            ],

            // 6. System Settings
            [
                'id' => 'settings',
                'label' => 'System Settings',
                'icon' => 'settings',
                'route' => 'admin.settings.configuration',
                'active' => 'admin.settings*',
                'badge' => null,
                'children' => [
                    ['label' => 'General Configuration', 'route' => 'admin.settings.configuration'],
                    ['label' => 'Security & Session', 'route' => 'admin.settings.security'],
                    ['label' => 'Authentication Rules', 'route' => 'admin.settings.authentication'],
                    ['label' => 'OTP Gateway', 'route' => 'admin.settings.otp-gateway'],
                    ['label' => 'Franchise Settings', 'route' => 'admin.settings.franchise'],
                    ['label' => 'Document Rules', 'route' => 'admin.settings.upload-rules'],
                    ['label' => 'Backup Diagnostics', 'route' => 'admin.settings.backup-status'],
                    ['label' => 'Backup & Restore', 'route' => 'admin.backup.index'],
                ],
            ],

            // 7. Super Config (ROOT only)
            [
                'id' => 'super_config',
                'label' => 'Super Config',
                'icon' => 'sliders',
                'route' => 'admin.super-config',
                'active' => 'admin.super-config',
                'badge' => 'ROOT',
                'children' => [],
            ],
        ];
    }

    /**
     * Standard Admin gets permissions-filtered navigation.
     */
    protected function getAdminNavigation(User $user): array
    {
        $superNav = $this->getSuperAdminNavigation();
        $filtered = [];

        $modulePermissionMap = [
            'dashboard' => 'dashboard.view',
            'partner_status' => 'agents.view',
            'website' => 'website.view',
            'users' => 'users.view',
            'agents' => 'agents.view',
            'leads' => 'leads.view',
            'loans' => 'loans.view',
            'lenders' => 'lenders.view',
            'operations' => 'operations.view',
            'finance' => 'finance.view',
            'staff' => 'staff.view',
            'reports' => 'reports.view',
            'support' => 'support.view',
            'audit' => 'audit.view',
            'settings' => 'settings.view',
        ];

        foreach ($superNav as $item) {
            // Super Config is strictly restricted to Super Admin
            if ($item['id'] === 'super_config') {
                continue;
            }

            $requiredPerm = $modulePermissionMap[$item['id']] ?? null;
            if (!$requiredPerm || $user->hasPermission($requiredPerm)) {
                // If the user has permission for the module, keep it
                // Also filter sub-items if specific permission checks apply
                if ($item['id'] === 'users') {
                    $item['children'] = array_values(array_filter($item['children'], function($c) use ($user) {
                        if ($c['route'] === 'admin.users.roles') {
                            return $user->hasPermission('users.roles');
                        }
                        return true;
                    }));
                }

                $filtered[] = $item;
            }
        }

        return $filtered;
    }

    /**
     * Employee Navigation.
     */
    protected function getEmployeeNavigation(User $user): array
    {
        $employee = $user->employee;
        $unreadCount = null;
        if (Schema::hasTable('system_notification_recipients')) {
            $c = \App\Models\SystemNotificationRecipient::where('user_id', $user->id)->whereNull('read_at')->count();
            $unreadCount = $c > 0 ? (string)$c : null;
        }

        $pendingTasksCount = null;
        if ($employee && Schema::hasTable('employee_tasks')) {
            $tc = \App\Models\EmployeeTask::where('employee_id', $employee->id)->where('status', 'Pending')->count();
            $pendingTasksCount = $tc > 0 ? (string)$tc : null;
        }

        $pendingDocsCount = null;
        if ($employee && Schema::hasTable('application_documents')) {
            $dc = \App\Models\ApplicationDocument::whereHas('application', function ($q) use ($employee) {
                $q->where('employee_id', $employee->id);
            })->where('verification_status', 'Pending')->count();
            $pendingDocsCount = $dc > 0 ? (string)$dc : null;
        }

        return [
            [
                'id' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => 'layout-dashboard',
                'route' => 'employee.dashboard',
                'active' => 'employee.dashboard',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'leads',
                'label' => 'Assigned Leads',
                'icon' => 'user-plus',
                'route' => 'employee.leads',
                'active' => 'employee.leads*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'applications',
                'label' => 'Loan Applications',
                'icon' => 'file-text',
                'route' => 'employee.applications',
                'active' => 'employee.applications*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'documents',
                'label' => 'Document Desk',
                'icon' => 'file-check',
                'route' => 'employee.documents',
                'active' => 'employee.documents*',
                'badge' => $pendingDocsCount,
                'children' => [],
            ],
            [
                'id' => 'followups',
                'label' => 'Follow-ups',
                'icon' => 'calendar',
                'route' => 'employee.followups',
                'active' => 'employee.followups*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'tasks',
                'label' => 'My Tasks',
                'icon' => 'check-square',
                'route' => 'employee.tasks',
                'active' => 'employee.tasks*',
                'badge' => $pendingTasksCount,
                'children' => [],
            ],
            [
                'id' => 'customers',
                'label' => 'Customer Directory',
                'icon' => 'users',
                'route' => 'employee.customers',
                'active' => 'employee.customers*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'attendance',
                'label' => 'Attendance & Work Log',
                'icon' => 'clock',
                'route' => 'employee.attendance',
                'active' => 'employee.attendance*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'performance',
                'label' => 'Performance & Goals',
                'icon' => 'bar-chart-2',
                'route' => 'employee.performance',
                'active' => 'employee.performance*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'notifications',
                'label' => 'Notifications',
                'icon' => 'bell',
                'route' => 'employee.notifications',
                'active' => 'employee.notifications*',
                'badge' => $unreadCount,
                'children' => [],
            ],
            [
                'id' => 'profile',
                'label' => 'My Profile',
                'icon' => 'user',
                'route' => 'employee.profile',
                'active' => 'employee.profile*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'security',
                'label' => 'Security Settings',
                'icon' => 'shield-check',
                'route' => 'employee.security',
                'active' => 'employee.security*',
                'badge' => null,
                'children' => [],
            ],
        ];
    }

    /**
     * DSA / Partner Navigation.
     */
    protected function getPartnerNavigation(?User $user = null): array
    {
        $unreadCount = null;
        if ($user && Schema::hasTable('system_notification_recipients')) {
            $c = \App\Models\SystemNotificationRecipient::where('user_id', $user->id)->whereNull('read_at')->count();
            $unreadCount = $c > 0 ? (string)$c : null;
        }

        return [
            [
                'id' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => 'layout-dashboard',
                'route' => 'partner.dashboard',
                'active' => 'partner.dashboard',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'leads',
                'label' => 'My Leads',
                'icon' => 'user-plus',
                'route' => 'partner.leads',
                'active' => 'partner.leads*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'applications',
                'label' => 'Loan Applications',
                'icon' => 'file-text',
                'route' => 'partner.applications',
                'active' => 'partner.applications*',
                'badge' => null,
                'children' => [
                    ['label' => 'All Applications', 'route' => 'partner.applications'],
                    ['label' => 'Apply for Customer', 'route' => 'partner.applications.apply'],
                ],
            ],
            [
                'id' => 'followups',
                'label' => 'Follow-ups',
                'icon' => 'calendar-clock',
                'route' => 'partner.followups',
                'active' => 'partner.followups*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'commissions',
                'label' => 'My Commissions',
                'icon' => 'percent',
                'route' => 'partner.commissions',
                'active' => 'partner.commissions*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'payouts',
                'label' => 'Payouts & Earnings',
                'icon' => 'wallet',
                'route' => 'partner.payouts',
                'active' => 'partner.payouts*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'kyc',
                'label' => 'KYC Verification',
                'icon' => 'shield-check',
                'route' => 'partner.kyc',
                'active' => 'partner.kyc*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'agreement',
                'label' => 'Partner Agreement',
                'icon' => 'file-check-2',
                'route' => 'partner.agreement',
                'active' => 'partner.agreement*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'support',
                'label' => 'Help & Support',
                'icon' => 'headphones',
                'route' => 'partner.support',
                'active' => 'partner.support*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'notifications',
                'label' => 'Notifications',
                'icon' => 'bell',
                'route' => 'partner.notifications',
                'active' => 'partner.notifications*',
                'badge' => $unreadCount,
                'children' => [],
            ],
            [
                'id' => 'profile',
                'label' => 'My Partner Profile',
                'icon' => 'user',
                'route' => 'partner.profile',
                'active' => 'partner.profile*',
                'badge' => null,
                'children' => [],
            ],
        ];
    }

    /**
     * Customer Navigation.
     */
    protected function getCustomerNavigation(): array
    {
        return [
            [
                'id' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => 'layout-dashboard',
                'route' => 'customer.dashboard',
                'active' => 'customer.dashboard',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'apply',
                'label' => 'Apply for Loan',
                'icon' => 'plus-circle',
                'route' => 'customer.apply',
                'active' => 'customer.apply*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'applications',
                'label' => 'My Applications',
                'icon' => 'file-text',
                'route' => 'customer.applications.index',
                'active' => 'customer.applications*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'documents',
                'label' => 'My Documents',
                'icon' => 'folder-lock',
                'route' => 'customer.documents',
                'active' => 'customer.documents*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'notifications',
                'label' => 'Notifications',
                'icon' => 'bell',
                'route' => 'customer.notifications',
                'active' => 'customer.notifications*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'support',
                'label' => 'Help & Support',
                'icon' => 'headphones',
                'route' => 'customer.support',
                'active' => 'customer.support*',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'profile',
                'label' => 'My Profile',
                'icon' => 'user',
                'route' => 'customer.profile',
                'active' => 'customer.profile',
                'badge' => null,
                'children' => [],
            ],
            [
                'id' => 'security',
                'label' => 'Security Settings',
                'icon' => 'shield-check',
                'route' => 'customer.security',
                'active' => 'customer.security*',
                'badge' => null,
                'children' => [],
            ],
        ];
    }
}

