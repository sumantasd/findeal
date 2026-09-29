<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Authenticate as Super Admin / Admin
$admin = User::where('role', 'super_admin')->orWhere('role', 'admin')->first();
if (!$admin) {
    echo "No admin user found, creating temporary mock login...\n";
    $admin = User::first();
}

Auth::login($admin);
echo "Logged in as: " . $admin->name . " (ID: {$admin->id}, Role: {$admin->role})\n\n";

$routes = [
    // 1. Dashboard
    'admin.dashboard',
    'admin.dashboard.kpis',
    'admin.dashboard.activities',
    'admin.dashboard.tasks',
    
    // 2. Website Management
    'admin.cms',
    'admin.cms.pages',
    'admin.cms.navigation',
    'admin.cms.media',
    'admin.cms.footer',
    'admin.cms.seo',
    'admin.cms.settings',

    // 3. User & Access
    'admin.users',
    'admin.users.roles',
    'admin.users.activity',

    // 4. Agent / DSA Management
    'admin.agents.registrations',
    'admin.agents.kyc',
    'admin.agents.verification',
    'admin.agents.active',
    'admin.agents.suspended',

    // 5. Leads & Customers
    'admin.leads.website',
    'admin.leads.agent',
    'admin.leads.customers',
    'admin.leads.assignment',
    'admin.leads.followups',

    // 6. Loan Management
    'admin.applications',
    'admin.products',
    'admin.loans.documents',
    'admin.loans.verification',
    'admin.loans.queries',
    'admin.loans.timeline',

    // 7. Bank & NBFC
    'admin.lenders',
    'admin.lenders.schemes',
    'admin.lenders.mapping',
    'admin.lenders.processing',

    // 8. Operations Management
    'admin.operations.assignment',
    'admin.operations.tasks',
    'admin.operations.priorities',
    'admin.operations.workflow',

    // 9. Disbursement & Finance
    'admin.finance.sanctions',
    'admin.finance.disbursements',
    'admin.finance.commission-rules',
    'admin.finance.commission-approval',
    'admin.finance.payouts',

    // 10. Staff Management
    'admin.staff.accounts',
    'admin.staff.departments',
    'admin.staff.workload',
    'admin.staff.performance',

    // 11. Reports & Analytics
    'admin.reports.loans',
    'admin.reports.agents',
    'admin.reports.staff',
    'admin.reports.financial',
    'admin.reports.exports',

    // 12. Notifications & Support
    'admin.support.notifications',
    'admin.support.messaging-status',
    'admin.support.tickets',

    // 13. Audit Logs
    'admin.audit.admin-actions',
    'admin.audit.status-changes',
    'admin.audit.document-access',
    'admin.audit.finance-activity',

    // 14. System Settings
    'admin.settings.security',
    'admin.settings.authentication',
    'admin.settings.upload-rules',
    'admin.settings.backup-status',
    'admin.settings.configuration',
];

$passed = 0;
$failed = 0;

foreach ($routes as $routeName) {
    try {
        if (!Route::has($routeName)) {
            echo "❌ [MISSING ROUTE] {$routeName}\n";
            $failed++;
            continue;
        }

        $url = route($routeName);
        $request = Illuminate\Http\Request::create($url, 'GET');
        $response = $app->handle($request);

        $status = $response->getStatusCode();
        if ($status === 200) {
            echo "✅ [200 OK] {$routeName} -> {$url}\n";
            $passed++;
        } else {
            $content = $response->getContent();
            if ($response->exception) {
                echo "⚠️ [STATUS {$status}] {$routeName} -> {$url} Exception: " . $response->exception->getMessage() . " in " . $response->exception->getFile() . ":" . $response->exception->getLine() . "\n";
            } else {
                echo "⚠️ [STATUS {$status}] {$routeName} -> {$url}\n";
            }
            $failed++;
        }
    } catch (\Throwable $e) {
        echo "❌ [ERROR] {$routeName}: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine() . "\n";
        $failed++;
    }
}

echo "\n=========================================\n";
echo "TOTAL ROUTE TESTS: " . count($routes) . "\n";
echo "PASSED: {$passed}\n";
echo "FAILED: {$failed}\n";
echo "=========================================\n";
