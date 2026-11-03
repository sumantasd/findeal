<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\PartnerPortalController;
use App\Http\Controllers\EmployeePortalController;
use App\Http\Controllers\AdminPortalController;
use App\Http\Controllers\DocumentAccessController;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsurePermission;

// SECURE PRIVATE FILE DOWNLOAD ROUTES
Route::middleware(['auth'])->group(function () {
    Route::get('/documents/customer/{id}', [DocumentAccessController::class, 'downloadCustomerDocument'])->name('documents.customer.download');
    Route::get('/documents/application/{id}', [DocumentAccessController::class, 'downloadApplicationDocument'])->name('documents.application.download');
    Route::get('/documents/partner-kyc/{id}', [DocumentAccessController::class, 'downloadPartnerKycDocument'])->name('documents.partner-kyc.download');
});

// 1. PUBLIC WEBSITE ROUTES
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/loans/{slug}', [PublicController::class, 'productPage'])->name('public.product');
Route::get('/compare-loans', [PublicController::class, 'compareLoans'])->name('public.compare');

// Credit Cards Routes
Route::get('/credit-cards', [PublicController::class, 'creditCardsIndex'])->name('public.credit-cards');
Route::get('/credit-cards/offers', [PublicController::class, 'creditCardOffers'])->name('public.credit-cards.offers');
Route::get('/credit-cards/eligibility', [PublicController::class, 'creditCardEligibility'])->name('public.credit-cards.eligibility');
Route::get('/compare-credit-cards', [PublicController::class, 'compareCreditCards'])->name('public.compare-credit-cards');
Route::get('/credit-cards/{category}', [PublicController::class, 'creditCardCategory'])->name('public.credit-cards.category');

// Insurance Routes
Route::get('/insurance', [PublicController::class, 'insuranceIndex'])->name('public.insurance');
Route::get('/insurance/{category}', [PublicController::class, 'insuranceCategory'])->name('public.insurance.category');

// Calculators & Resources Routes
Route::get('/calculators/{type?}', [PublicController::class, 'calculators'])->name('public.calculators');
Route::get('/resources/{type?}', [PublicController::class, 'resources'])->name('public.resources');
Route::get('/blog/{slug}', [PublicController::class, 'blogDetail'])->name('public.blog');

// Company Routes
Route::get('/about-us', [PublicController::class, 'aboutUs'])->name('public.about-us');
Route::get('/mission-vision', [PublicController::class, 'missionVision'])->name('public.mission-vision');
Route::get('/team', [PublicController::class, 'team'])->name('public.team');
Route::get('/why-choose-us', [PublicController::class, 'whyChooseUs'])->name('public.why-choose-us');
Route::get('/lending-partners', [PublicController::class, 'lendingPartners'])->name('public.lending-partners');
Route::get('/business-enquiry', [PublicController::class, 'businessEnquiry'])->name('public.business-enquiry');
Route::get('/careers', [PublicController::class, 'careers'])->name('public.careers');
Route::get('/media-press', [PublicController::class, 'mediaPress'])->name('public.media-press');
Route::get('/become-loan-dsa', [PublicController::class, 'becomeLoanDsa'])->name('public.become-loan-dsa');
Route::get('/become-loan-agent', [PublicController::class, 'becomeLoanAgent'])->name('public.become-loan-agent');
Route::get('/news-updates', [PublicController::class, 'newsUpdates'])->name('public.news-updates');

// Legal & Policy Routes
Route::get('/privacy-policy', [PublicController::class, 'privacyPolicy'])->name('public.privacy-policy');
Route::get('/terms-conditions', [PublicController::class, 'termsConditions'])->name('public.terms-conditions');
Route::get('/disclaimer', [PublicController::class, 'disclaimer'])->name('public.disclaimer');

// Company & Lead Submission
Route::get('/partner-with-us', [PublicController::class, 'partnerWithUs'])->name('public.partner-with-us');
Route::get('/contact', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/submit-lead', [PublicController::class, 'submitLead'])->name('public.submit-lead');

// 2. AUTHENTICATION ROUTES
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public User Password Reset (Customers & DSA Partners)
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Dedicated Separate Admin Authentication Routes
Route::get('/admin/login', [AuthController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin']);
Route::get('/admin/forgot-password', [AuthController::class, 'showAdminForgotPasswordForm'])->name('admin.password.request');
Route::post('/admin/forgot-password', [AuthController::class, 'sendAdminResetLinkEmail'])->name('admin.password.email');
Route::get('/admin/reset-password/{token}', [AuthController::class, 'showAdminResetPasswordForm'])->name('admin.password.reset');
Route::post('/admin/reset-password', [AuthController::class, 'adminResetPassword'])->name('admin.password.update');

// 3. CUSTOMER PORTAL (CUSTOMER ROLE)
Route::middleware(['auth', EnsureRole::class . ':customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/apply', [CustomerPortalController::class, 'showApplyForm'])->name('apply');
    Route::post('/apply', [CustomerPortalController::class, 'storeApplication'])->name('apply.store');
    Route::get('/applications/{id}', [CustomerPortalController::class, 'showApplication'])->name('applications.show');
    Route::get('/documents', [CustomerPortalController::class, 'documents'])->name('documents');
    Route::post('/documents', [CustomerPortalController::class, 'storeDocument'])->name('documents.store');
    Route::get('/support', [CustomerPortalController::class, 'support'])->name('support');
    Route::post('/support', [CustomerPortalController::class, 'createTicket'])->name('support.store');
    Route::get('/profile', [CustomerPortalController::class, 'profile'])->name('profile');
    Route::post('/profile', [CustomerPortalController::class, 'updateProfile'])->name('profile.update');
});

// 4. DSA / PARTNER PORTAL (PARTNER ROLE)
Route::middleware(['auth', EnsureRole::class . ':partner'])->prefix('partner')->name('partner.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [PartnerPortalController::class, 'dashboard'])->name('dashboard');

    // Leads Management
    Route::get('/leads', [PartnerPortalController::class, 'leads'])->name('leads');
    Route::post('/leads', [PartnerPortalController::class, 'storeLead'])->name('leads.store');
    Route::get('/leads/{id}', [PartnerPortalController::class, 'showLead'])->name('leads.show');
    Route::get('/leads/{id}/edit', [PartnerPortalController::class, 'editLead'])->name('leads.edit');
    Route::post('/leads/{id}/update', [PartnerPortalController::class, 'updateLead'])->name('leads.update');
    Route::post('/leads/{id}/status', [PartnerPortalController::class, 'updateLeadStatus'])->name('leads.status');
    Route::post('/leads/{id}/follow-up', [PartnerPortalController::class, 'storeLeadFollowUp'])->name('leads.followup');
    Route::post('/leads/{id}/convert-customer', [PartnerPortalController::class, 'convertLeadToCustomer'])->name('leads.convert-customer');

    // Loan Applications
    Route::get('/applications', [PartnerPortalController::class, 'applications'])->name('applications');
    Route::get('/applications/apply', [PartnerPortalController::class, 'showApplyForm'])->name('applications.apply');
    Route::post('/applications/apply', [PartnerPortalController::class, 'storeApplication'])->name('applications.store');
    Route::get('/applications/{id}', [PartnerPortalController::class, 'showApplication'])->name('applications.show');
    Route::post('/applications/{id}/submit', [PartnerPortalController::class, 'submitDraftApplication'])->name('applications.submit');
    Route::post('/applications/{id}/documents/upload', [PartnerPortalController::class, 'uploadDocument'])->name('applications.documents.upload');
    Route::post('/applications/{id}/queries/reply', [PartnerPortalController::class, 'replyQuery'])->name('applications.queries.reply');

    // Scheduled Follow-ups
    Route::get('/follow-ups', [PartnerPortalController::class, 'followUps'])->name('followups');
    Route::post('/follow-ups', [PartnerPortalController::class, 'storeFollowUp'])->name('followups.store');
    Route::post('/follow-ups/{id}/status', [PartnerPortalController::class, 'updateFollowUpStatus'])->name('followups.status');

    // Earnings & Payouts
    Route::get('/commissions', [PartnerPortalController::class, 'commissions'])->name('commissions');
    Route::get('/payouts', [PartnerPortalController::class, 'payouts'])->name('payouts');
    Route::post('/payouts/request', [PartnerPortalController::class, 'requestPayout'])->name('payouts.request');

    // Profile & KYC
    Route::get('/profile', [PartnerPortalController::class, 'profile'])->name('profile');
    Route::post('/profile', [PartnerPortalController::class, 'updateProfile'])->name('profile.update');
    Route::get('/kyc', [PartnerPortalController::class, 'kyc'])->name('kyc');
    Route::post('/kyc', [PartnerPortalController::class, 'updateKyc'])->name('kyc.update');

    // Support & Notifications
    Route::get('/support', [PartnerPortalController::class, 'support'])->name('support');
    Route::post('/support', [PartnerPortalController::class, 'storeTicket'])->name('support.store');
    Route::get('/support/{id}', [PartnerPortalController::class, 'showTicket'])->name('support.show');
    Route::post('/support/{id}/reply', [PartnerPortalController::class, 'replyTicket'])->name('support.reply');
    Route::get('/notifications', [PartnerPortalController::class, 'notifications'])->name('notifications');
});

// 5. EMPLOYEE PORTAL (EMPLOYEE ROLE)
Route::middleware(['auth', EnsureRole::class . ':employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeePortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/leads', [EmployeePortalController::class, 'leads'])->name('leads');
    Route::post('/leads/{id}', [EmployeePortalController::class, 'updateLead'])->name('leads.update');
    Route::get('/applications', [EmployeePortalController::class, 'applications'])->name('applications');
    Route::get('/applications/{id}', [EmployeePortalController::class, 'showApplication'])->name('applications.show');
    Route::post('/applications/{id}/status', [EmployeePortalController::class, 'updateApplicationStatus'])->name('applications.status');
    Route::post('/applications/{id}/note', [EmployeePortalController::class, 'addNote'])->name('applications.note');
    Route::post('/documents/{id}/verify', [EmployeePortalController::class, 'verifyDocument'])->name('documents.verify');
});

// 6. ADMIN PANEL & SUPER ADMIN (ADMIN / SUPER ADMIN ROLE)
Route::middleware(['auth', EnsureRole::class . ':admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {
    // 1. Dashboard
    Route::get('/dashboard', [AdminPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/kpis', [AdminPortalController::class, 'dashboardKpis'])->name('dashboard.kpis');
    Route::get('/dashboard/activities', [AdminPortalController::class, 'dashboardActivities'])->name('dashboard.activities');
    Route::get('/dashboard/tasks', [AdminPortalController::class, 'dashboardTasks'])->name('dashboard.tasks');

    // 2. Website Management & CMS Sub-system
    Route::middleware(EnsurePermission::class . ':website.view')->group(function () {
        Route::get('/cms', [AdminPortalController::class, 'cms'])->name('cms');
        Route::get('/cms/homepage', [AdminPortalController::class, 'homepageIndex'])->name('cms.homepage');
        Route::post('/cms/homepage', [AdminPortalController::class, 'updateHomepage'])->name('cms.homepage.update');
        Route::get('/cms/pages', [AdminPortalController::class, 'pagesIndex'])->name('cms.pages');
        Route::get('/cms/pages/{id}/edit', [AdminPortalController::class, 'editPage'])->name('cms.pages.edit');
        Route::post('/cms/pages/{id}', [AdminPortalController::class, 'updatePage'])->name('cms.pages.update');
        Route::get('/cms/navigation', [AdminPortalController::class, 'navigationIndex'])->name('cms.navigation');
        Route::post('/cms/navigation', [AdminPortalController::class, 'updateNavigation'])->name('cms.navigation.update');
        Route::get('/cms/media', [AdminPortalController::class, 'mediaIndex'])->name('cms.media');
        Route::post('/cms/media', [AdminPortalController::class, 'storeMedia'])->name('cms.media.store');
        Route::delete('/cms/media/{id}', [AdminPortalController::class, 'destroyMedia'])->name('cms.media.destroy');
        Route::get('/cms/footer', [AdminPortalController::class, 'footerIndex'])->name('cms.footer');
        Route::post('/cms/footer', [AdminPortalController::class, 'updateFooter'])->name('cms.footer.update');
        Route::get('/cms/seo', [AdminPortalController::class, 'seoIndex'])->name('cms.seo');
        Route::post('/cms/seo', [AdminPortalController::class, 'updateSeo'])->name('cms.seo.update');
        Route::get('/cms/settings', [AdminPortalController::class, 'settingsIndex'])->name('cms.settings');
        Route::post('/cms/settings', [AdminPortalController::class, 'updateSettings'])->name('cms.settings.update');
        Route::post('/cms/faqs', [AdminPortalController::class, 'storeFaq'])->name('cms.faqs.store');
        Route::post('/cms/faqs/{id}', [AdminPortalController::class, 'updateFaq'])->name('cms.faqs.update');
        Route::delete('/cms/faqs/{id}', [AdminPortalController::class, 'destroyFaq'])->name('cms.faqs.destroy');
        Route::post('/cms/blogs', [AdminPortalController::class, 'storeBlog'])->name('cms.blogs.store');
        Route::post('/cms/blogs/{id}', [AdminPortalController::class, 'updateBlog'])->name('cms.blogs.update');
        Route::delete('/cms/blogs/{id}', [AdminPortalController::class, 'destroyBlog'])->name('cms.blogs.destroy');
    });

    // 3. User & Access Management
    Route::middleware(EnsurePermission::class . ':users.view')->group(function () {
        Route::get('/users', [AdminPortalController::class, 'users'])->name('users');
        Route::post('/users', [AdminPortalController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{id}', [AdminPortalController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{id}', [AdminPortalController::class, 'destroyUser'])->name('users.destroy');
        Route::get('/users/roles', [AdminPortalController::class, 'userRoles'])->name('users.roles');
        Route::post('/users/roles', [AdminPortalController::class, 'storeRole'])->name('users.roles.store');
        Route::put('/users/roles/{id}', [AdminPortalController::class, 'updateRole'])->name('users.roles.update');
        Route::post('/users/roles/{id}/permissions', [AdminPortalController::class, 'updateRolePermissions'])->name('users.roles.permissions');
        Route::delete('/users/roles/{id}', [AdminPortalController::class, 'destroyRole'])->name('users.roles.destroy');
        Route::get('/users/activity', [AdminPortalController::class, 'userActivity'])->name('users.activity');
        Route::post('/users/{id}/toggle-status', [AdminPortalController::class, 'toggleUserStatus'])->name('users.toggle-status');
    });

    // 4. Agent / DSA Management
    Route::middleware(EnsurePermission::class . ':agents.view')->group(function () {
        Route::get('/agents/registrations', [AdminPortalController::class, 'agentRegistrations'])->name('agents.registrations');
        Route::post('/agents', [AdminPortalController::class, 'storePartner'])->name('agents.store');
        Route::get('/agents/kyc', [AdminPortalController::class, 'agentKyc'])->name('agents.kyc');
        Route::post('/agents/kyc/{id}/approve', [AdminPortalController::class, 'approveAgentKyc'])->name('agents.kyc.approve');
        Route::post('/agents/kyc/{id}/reject', [AdminPortalController::class, 'rejectAgentKyc'])->name('agents.kyc.reject');
        Route::get('/agents/verification', [AdminPortalController::class, 'agentVerification'])->name('agents.verification');
        Route::get('/agents/active', [AdminPortalController::class, 'agentActive'])->name('agents.active');
        Route::get('/agents/suspended', [AdminPortalController::class, 'agentSuspended'])->name('agents.suspended');
        Route::post('/agents/{id}/status', [AdminPortalController::class, 'updateAgentStatus'])->name('agents.status');
    });

    // 5. Leads & Customers
    Route::middleware(EnsurePermission::class . ':leads.view')->group(function () {
        Route::get('/leads', [AdminPortalController::class, 'leads'])->name('leads');
        Route::post('/leads', [AdminPortalController::class, 'storeLead'])->name('leads.store');
        Route::put('/leads/{id}', [AdminPortalController::class, 'updateLead'])->name('leads.update');
        Route::post('/leads/{id}/convert', [AdminPortalController::class, 'convertLeadToApplication'])->name('leads.convert');
        Route::get('/leads/website', [AdminPortalController::class, 'websiteLeads'])->name('leads.website');
        Route::get('/leads/agent', [AdminPortalController::class, 'agentLeads'])->name('leads.agent');
        Route::get('/leads/customers', [AdminPortalController::class, 'customersIndex'])->name('leads.customers');
        Route::get('/leads/assignment', [AdminPortalController::class, 'leadAssignment'])->name('leads.assignment');
        Route::post('/leads/{id}/assign', [AdminPortalController::class, 'assignLead'])->name('leads.assign');
        Route::get('/leads/followups', [AdminPortalController::class, 'leadFollowups'])->name('leads.followups');
        Route::post('/leads/followups', [AdminPortalController::class, 'storeFollowup'])->name('leads.followups.store');
    });

    // 6. Loan Management
    Route::middleware(EnsurePermission::class . ':loans.view')->group(function () {
        Route::get('/applications', [AdminPortalController::class, 'applications'])->name('applications');
        Route::get('/loans/applications', [AdminPortalController::class, 'applications'])->name('loans.applications');
        Route::post('/loans/applications', [AdminPortalController::class, 'storeApplication'])->name('loans.applications.store');
        Route::get('/products', [AdminPortalController::class, 'products'])->name('products');
        Route::post('/products', [AdminPortalController::class, 'storeProduct'])->name('products.store');
        Route::put('/products/{id}', [AdminPortalController::class, 'updateProduct'])->name('products.update');
        Route::delete('/products/{id}', [AdminPortalController::class, 'destroyProduct'])->name('products.destroy');
        Route::get('/loans/documents', [AdminPortalController::class, 'loanDocuments'])->name('loans.documents');
        Route::post('/loans/documents/{id}/verify', [AdminPortalController::class, 'verifyLoanDocument'])->name('loans.documents.verify');
        Route::post('/loans/documents/{id}/reject', [AdminPortalController::class, 'rejectLoanDocument'])->name('loans.documents.reject');
        Route::get('/loans/verification', [AdminPortalController::class, 'loanVerification'])->name('loans.verification');
        Route::get('/loans/queries', [AdminPortalController::class, 'loanQueries'])->name('loans.queries');
        Route::get('/loans/timeline', [AdminPortalController::class, 'loanTimeline'])->name('loans.timeline');
        Route::post('/loans/applications/{id}/status', [AdminPortalController::class, 'updateApplicationStatus'])->name('loans.applications.status');
    });

    // 7. Bank & NBFC Management
    Route::middleware(EnsurePermission::class . ':lenders.view')->group(function () {
        Route::get('/lenders', [AdminPortalController::class, 'lenders'])->name('lenders');
        Route::post('/lenders', [AdminPortalController::class, 'storeLender'])->name('lenders.store');
        Route::put('/lenders/{id}', [AdminPortalController::class, 'updateLender'])->name('lenders.update');
        Route::delete('/lenders/{id}', [AdminPortalController::class, 'destroyLender'])->name('lenders.destroy');
        Route::get('/lenders/schemes', [AdminPortalController::class, 'lenderSchemes'])->name('lenders.schemes');
        Route::post('/lenders/schemes', [AdminPortalController::class, 'storeLenderScheme'])->name('lenders.schemes.store');
        Route::put('/lenders/schemes/{id}', [AdminPortalController::class, 'updateLenderScheme'])->name('lenders.schemes.update');
        Route::delete('/lenders/schemes/{id}', [AdminPortalController::class, 'destroyLenderScheme'])->name('lenders.schemes.destroy');
        Route::get('/lenders/mapping', [AdminPortalController::class, 'lenderMapping'])->name('lenders.mapping');
        Route::get('/lenders/processing', [AdminPortalController::class, 'lenderProcessing'])->name('lenders.processing');
    });

    // 8. Operations Management
    Route::middleware(EnsurePermission::class . ':operations.view')->group(function () {
        Route::get('/operations/assignment', [AdminPortalController::class, 'operationsAssignment'])->name('operations.assignment');
        Route::get('/operations/tasks', [AdminPortalController::class, 'operationsTasks'])->name('operations.tasks');
        Route::get('/operations/priorities', [AdminPortalController::class, 'operationsPriorities'])->name('operations.priorities');
        Route::get('/operations/workflow', [AdminPortalController::class, 'operationsWorkflow'])->name('operations.workflow');
    });

    // 9. Disbursement & Finance
    Route::middleware(EnsurePermission::class . ':finance.view')->group(function () {
        Route::get('/commissions', [AdminPortalController::class, 'commissions'])->name('commissions');
        Route::post('/commissions/{id}/approve', [AdminPortalController::class, 'approveCommission'])->name('commissions.approve');
        Route::get('/finance/sanctions', [AdminPortalController::class, 'financeSanctions'])->name('finance.sanctions');
        Route::get('/finance/disbursements', [AdminPortalController::class, 'financeDisbursements'])->name('finance.disbursements');
        Route::get('/finance/commission-rules', [AdminPortalController::class, 'financeCommissionRules'])->name('finance.commission-rules');
        Route::post('/finance/commission-rules', [AdminPortalController::class, 'storeCommissionRule'])->name('finance.commission-rules.store');
        Route::get('/finance/commission-approval', [AdminPortalController::class, 'financeCommissionApproval'])->name('finance.commission-approval');
        Route::get('/finance/payouts', [AdminPortalController::class, 'financePayouts'])->name('finance.payouts');
        Route::post('/finance/payouts/{id}/process', [AdminPortalController::class, 'processPayout'])->name('finance.payouts.process');
        Route::post('/finance/payouts/{id}/reject', [AdminPortalController::class, 'rejectPayout'])->name('finance.payouts.reject');
    });

    // 10. Staff Management
    Route::middleware(EnsurePermission::class . ':staff.view')->group(function () {
        Route::get('/staff/accounts', [AdminPortalController::class, 'staffAccounts'])->name('staff.accounts');
        Route::post('/staff/accounts', [AdminPortalController::class, 'storeStaffAccount'])->name('staff.accounts.store');
        Route::put('/staff/accounts/{id}', [AdminPortalController::class, 'updateStaffAccount'])->name('staff.accounts.update');
        Route::delete('/staff/accounts/{id}', [AdminPortalController::class, 'destroyStaffAccount'])->name('staff.accounts.destroy');
        Route::get('/staff/departments', [AdminPortalController::class, 'staffDepartments'])->name('staff.departments');
        Route::get('/staff/workload', [AdminPortalController::class, 'staffWorkload'])->name('staff.workload');
        Route::get('/staff/performance', [AdminPortalController::class, 'staffPerformance'])->name('staff.performance');
    });

    // 11. Reports & Analytics
    Route::middleware(EnsurePermission::class . ':reports.view')->group(function () {
        Route::get('/reports/loans', [AdminPortalController::class, 'reportsLoans'])->name('reports.loans');
        Route::get('/reports/agents', [AdminPortalController::class, 'reportsAgents'])->name('reports.agents');
        Route::get('/reports/staff', [AdminPortalController::class, 'reportsStaff'])->name('reports.staff');
        Route::get('/reports/financial', [AdminPortalController::class, 'reportsFinancial'])->name('reports.financial');
        Route::get('/reports/exports', [AdminPortalController::class, 'reportsExports'])->name('reports.exports');
        Route::get('/reports/exports/applications', [AdminPortalController::class, 'exportApplicationsCsv'])->name('reports.exports.applications');
        Route::get('/reports/exports/agents', [AdminPortalController::class, 'exportAgentsCsv'])->name('reports.exports.agents');
        Route::get('/reports/exports/audit-logs', [AdminPortalController::class, 'exportAuditLogsCsv'])->name('reports.exports.audit-logs');
        Route::get('/reports/exports/financials', [AdminPortalController::class, 'exportFinancialsCsv'])->name('reports.exports.financials');
    });

    // 12. Notifications & Support
    Route::middleware(EnsurePermission::class . ':support.view')->group(function () {
        Route::get('/support/notifications', [AdminPortalController::class, 'supportNotifications'])->name('support.notifications');
        Route::post('/support/notifications', [AdminPortalController::class, 'storeNotification'])->name('support.notifications.store');
        Route::get('/support/messaging-status', [AdminPortalController::class, 'supportMessagingStatus'])->name('support.messaging-status');
        Route::get('/support/tickets', [AdminPortalController::class, 'supportTickets'])->name('support.tickets');
        Route::post('/support/tickets/{id}/reply', [AdminPortalController::class, 'replySupportTicket'])->name('support.tickets.reply');
    });

    // 13. Audit Logs
    Route::middleware(EnsurePermission::class . ':audit.view')->group(function () {
        Route::get('/audit/admin-actions', [AdminPortalController::class, 'auditAdminActions'])->name('audit.admin-actions');
        Route::get('/audit/status-changes', [AdminPortalController::class, 'auditStatusChanges'])->name('audit.status-changes');
        Route::get('/audit/document-access', [AdminPortalController::class, 'auditDocumentAccess'])->name('audit.document-access');
        Route::get('/audit/finance-activity', [AdminPortalController::class, 'auditFinanceActivity'])->name('audit.finance-activity');
    });

    // 14. System Settings
    Route::middleware(EnsurePermission::class . ':settings.view')->group(function () {
        Route::get('/settings/security', [AdminPortalController::class, 'settingsSecurity'])->name('settings.security');
        Route::get('/settings/authentication', [AdminPortalController::class, 'settingsAuthentication'])->name('settings.authentication');
        Route::get('/settings/upload-rules', [AdminPortalController::class, 'settingsUploadRules'])->name('settings.upload-rules');
        Route::get('/settings/backup-status', [AdminPortalController::class, 'settingsBackupStatus'])->name('settings.backup-status');
        Route::get('/settings/configuration', [AdminPortalController::class, 'settingsConfiguration'])->name('settings.configuration');
        Route::post('/settings/update-group', [AdminPortalController::class, 'updateSettingsGroup'])->name('settings.update-group');
        Route::post('/settings/update', [AdminPortalController::class, 'updateSettingsGroup'])->name('settings.update');
    });

    Route::get('/super-config', [AdminPortalController::class, 'superAdminConfig'])->name('super-config');
});
