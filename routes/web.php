<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\EligibilityController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\PartnerAgreementController;
use App\Http\Controllers\PartnerFranchiseController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\DeveloperAuthController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\PartnerPortalController;
use App\Http\Controllers\EmployeePortalController;
use App\Http\Controllers\AdminPortalController;
use App\Http\Controllers\AdminOtpSettingsController;
use App\Http\Controllers\AdminFranchiseController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DeveloperControlCenterController;
use App\Http\Controllers\DocumentAccessController;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsurePermission;
use App\Http\Middleware\EnsurePartnerApproved;
use App\Http\Middleware\HideAdminFromGuests;

// SECURE PRIVATE FILE PREVIEW & DOWNLOAD ROUTES
Route::middleware(['auth'])->group(function () {
    Route::get('/documents/customer/{id}', [DocumentAccessController::class, 'downloadCustomerDocument'])->name('documents.customer.download');
    Route::get('/documents/customer/{id}/preview', [DocumentAccessController::class, 'previewCustomerDocument'])->name('documents.customer.preview');
    
    Route::get('/documents/application/{id}', [DocumentAccessController::class, 'downloadApplicationDocument'])->name('documents.application.download');
    Route::get('/documents/application/{id}/preview', [DocumentAccessController::class, 'previewApplicationDocument'])->name('documents.application.preview');
    Route::get('/documents/application/{id}/info', [DocumentAccessController::class, 'infoApplicationDocument'])->name('documents.application.info');
    
    Route::get('/documents/partner-kyc/{id}', [DocumentAccessController::class, 'downloadPartnerKycDocument'])->name('documents.partner-kyc.download');
    Route::get('/documents/partner-kyc/{id}/preview', [DocumentAccessController::class, 'previewPartnerKycDocument'])->name('documents.partner-kyc.preview');
    Route::get('/documents/partner-kyc/{id}/info', [DocumentAccessController::class, 'infoPartnerKycDocument'])->name('documents.partner-kyc.info');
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
Route::get('/partner-franchise', [PartnerFranchiseController::class, 'landing'])->name('partner.franchise.landing');
Route::get('/partner-franchise/apply', [PartnerFranchiseController::class, 'showApply'])->name('partner.franchise.apply');
Route::post('/partner-franchise/apply/details', [PartnerFranchiseController::class, 'saveDetails'])->name('partner.franchise.details.save');
Route::post('/partner-franchise/apply/category', [PartnerFranchiseController::class, 'saveCategory'])->name('partner.franchise.category.save');
Route::post('/partner-franchise/apply/registration-otp/send', [PartnerFranchiseController::class, 'sendRegistrationOtp'])->middleware('throttle:15,1')->name('partner.franchise.registration-otp.send');
Route::post('/partner-franchise/apply/registration-otp/verify', [PartnerFranchiseController::class, 'verifyRegistrationOtp'])->middleware('throttle:15,1')->name('partner.franchise.registration-otp.verify');
Route::post('/partner-franchise/apply/kyc', [PartnerFranchiseController::class, 'uploadKyc'])->name('partner.franchise.kyc.upload');
Route::get('/partner-franchise/apply/kyc/{docType}/preview', [PartnerFranchiseController::class, 'previewKycDoc'])->name('partner.franchise.kyc.preview');
Route::delete('/partner-franchise/apply/kyc/{docType}', [PartnerFranchiseController::class, 'deleteKycDoc'])->name('partner.franchise.kyc.delete');
Route::post('/partner-franchise/apply/agreement/send-otp', [PartnerFranchiseController::class, 'sendAgreementOtp'])->middleware('throttle:15,1')->name('partner.franchise.agreement.send-otp');
Route::post('/partner-franchise/apply/agreement/verify', [PartnerFranchiseController::class, 'verifyAgreementOtp'])->middleware('throttle:15,1')->name('partner.franchise.agreement.verify');
Route::post('/partner-franchise/apply/agreement/leegality/initiate', [PartnerFranchiseController::class, 'initiateLeegalityEsign'])->middleware('throttle:15,1')->name('partner.franchise.agreement.leegality.initiate');
Route::match(['get', 'post'], '/partner-franchise/apply/agreement/leegality/verify', [PartnerFranchiseController::class, 'verifyLeegalityEsign'])->middleware('throttle:20,1')->name('partner.franchise.agreement.leegality.verify');
Route::post('/webhooks/leegality/franchise', [PartnerFranchiseController::class, 'leegalityWebhook'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('partner.franchise.leegality.webhook');
Route::post('/partner-franchise/apply/agreement/retry-email/{applicationNo?}', [PartnerFranchiseController::class, 'retryAgreementEmail'])->middleware('throttle:10,1')->name('partner.franchise.agreement.retry-email');
Route::get('/partner-franchise/agreement/download/{applicationNo?}', [PartnerFranchiseController::class, 'downloadAgreement'])->name('partner.franchise.agreement.download');
Route::post('/partner-franchise/apply/payment/order', [PartnerFranchiseController::class, 'createPaymentOrder'])->middleware('throttle:20,1')->name('partner.franchise.payment.order');
Route::post('/partner-franchise/apply/payment/verify', [PartnerFranchiseController::class, 'verifyPayment'])->middleware('throttle:20,1')->name('partner.franchise.payment.verify');
Route::post('/partner-franchise/apply/payment/cancel', [PartnerFranchiseController::class, 'cancelPayment'])->middleware('throttle:20,1')->name('partner.franchise.payment.cancel');
Route::post('/webhooks/razorpay/franchise', [PartnerFranchiseController::class, 'webhook'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('partner.franchise.webhook');
Route::post('/partner-franchise/apply/submit', [PartnerFranchiseController::class, 'submitFinal'])->name('partner.franchise.submit');
Route::get('/partner-franchise/success/{applicationNo}', [PartnerFranchiseController::class, 'success'])->name('partner.franchise.success');
Route::get('/partner-franchise/receipt/{applicationNo}', [PartnerFranchiseController::class, 'downloadReceipt'])->name('partner.franchise.receipt');
Route::get('/contact', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/contact', [PublicController::class, 'submitContact'])->middleware('throttle:15,1')->name('public.contact.submit');
Route::post('/submit-lead', [PublicController::class, 'submitLead'])->name('public.submit-lead');
Route::post('/eligibility/check', [EligibilityController::class, 'submit'])->middleware('throttle:20,1')->name('public.eligibility.submit');

// 2. AUTHENTICATION ROUTES
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/login/otp', [AuthController::class, 'loginWithOtp'])->middleware('throttle:15,1')->name('login.otp');
Route::post('/otp/send', [OtpController::class, 'send'])->middleware('throttle:15,1')->name('otp.send');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/register/customer', [AuthController::class, 'showCustomerRegisterForm'])->name('register.customer');
Route::post('/register/customer/verify-otp', [AuthController::class, 'verifyCustomerRegistrationOtp'])->middleware('throttle:15,1')->name('register.customer.verify-otp');
Route::post('/register/customer/reset', [AuthController::class, 'resetCustomerRegistrationStep'])->name('register.customer.reset');
Route::post('/register/customer', [AuthController::class, 'registerCustomer'])->name('register.customer.store');
Route::get('/register/partner', [AuthController::class, 'showPartnerRegisterForm'])->name('register.partner');
Route::post('/register/partner', [AuthController::class, 'registerPartner'])->name('register.partner.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public User Password Reset (Customers & DSA Partners)
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Dedicated Separate Admin Authentication Routes (Non-guessable path from ADMIN_ACCESS_PATH)
$adminAccessPath = trim((string) config('developer.admin_access_path'), '/');
if ($adminAccessPath !== '') {
    Route::get('/' . $adminAccessPath, [AuthController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('/' . $adminAccessPath, [AuthController::class, 'adminLogin'])->middleware('throttle:10,1');
    Route::get('/' . $adminAccessPath . '/forgot-password', [AuthController::class, 'showAdminForgotPasswordForm'])->name('admin.password.request');
    Route::post('/' . $adminAccessPath . '/forgot-password', [AuthController::class, 'sendAdminResetLinkEmail'])->middleware('throttle:10,1')->name('admin.password.email');
    Route::get('/' . $adminAccessPath . '/reset-password/{token}', [AuthController::class, 'showAdminResetPasswordForm'])->name('admin.password.reset');
    Route::post('/' . $adminAccessPath . '/reset-password', [AuthController::class, 'adminResetPassword'])->name('admin.password.update');
}

// Dedicated Separate Developer Authentication Routes (Non-guessable path from DEVELOPER_ACCESS_PATH)
$developerAccessPath = trim((string) config('developer.developer_access_path'), '/');
if ($developerAccessPath !== '') {
    Route::get('/' . $developerAccessPath, [DeveloperAuthController::class, 'showLoginForm'])->name('developer.login');
    Route::post('/' . $developerAccessPath, [DeveloperAuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/' . $developerAccessPath . '/logout', [DeveloperAuthController::class, 'logout'])->middleware('auth')->name('developer.logout');
}

// 3. CUSTOMER PORTAL (CUSTOMER ROLE)
Route::middleware(['auth', EnsureRole::class . ':customer'])->prefix('customer')->name('customer.')->group(function () {
    // Module 1: Dashboard
    Route::get('/dashboard', [CustomerPortalController::class, 'dashboard'])->name('dashboard');

    // Module 2: Apply for Loan
    Route::get('/apply', [CustomerPortalController::class, 'showApplyForm'])->name('apply');
    Route::post('/apply', [CustomerPortalController::class, 'storeApplication'])->name('apply.store');

    // Module 3 & 4: My Applications & Tracking
    Route::get('/applications', [CustomerPortalController::class, 'applications'])->name('applications.index');
    Route::get('/applications/{id}', [CustomerPortalController::class, 'showApplication'])->name('applications.show');
    Route::post('/applications/{id}/respond-query', [CustomerPortalController::class, 'respondToQuery'])->name('applications.respond-query');

    // Module 5: My Documents
    Route::get('/documents', [CustomerPortalController::class, 'documents'])->name('documents');
    Route::post('/documents', [CustomerPortalController::class, 'storeDocument'])->name('documents.store');
    Route::post('/documents/{id}/replace', [CustomerPortalController::class, 'replaceDocument'])->name('documents.replace');
    Route::delete('/documents/{id}', [CustomerPortalController::class, 'destroyDocument'])->name('documents.destroy');

    // Module 6: Repayment Schedule
    Route::get('/repayments', [CustomerPortalController::class, 'repayments'])->name('repayments');

    // Module 7: Notifications
    Route::get('/notifications', [CustomerPortalController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{id}/read', [CustomerPortalController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [CustomerPortalController::class, 'markAllNotificationsRead'])->name('notifications.mark-all-read');

    // Module 8: Help & Support
    Route::get('/support', [CustomerPortalController::class, 'support'])->name('support');
    Route::post('/support', [CustomerPortalController::class, 'createTicket'])->name('support.store');
    Route::get('/support/{id}', [CustomerPortalController::class, 'showTicket'])->name('support.show');
    Route::post('/support/{id}/reply', [CustomerPortalController::class, 'replyTicket'])->name('support.reply');
    Route::post('/support/{id}/close', [CustomerPortalController::class, 'closeTicket'])->name('support.close');

    // Module 9: My Profile
    Route::get('/profile', [CustomerPortalController::class, 'profile'])->name('profile');
    Route::post('/profile', [CustomerPortalController::class, 'updateProfile'])->name('profile.update');

    // Module 10: Security Settings
    Route::get('/security', [CustomerPortalController::class, 'security'])->name('security');
    Route::post('/security/password', [CustomerPortalController::class, 'updatePassword'])->name('security.password');
    Route::post('/security/logout-others', [CustomerPortalController::class, 'logoutOtherSessions'])->name('security.logout-others');
});

// 4. DSA / PARTNER PORTAL (PARTNER ROLE)
Route::middleware(['auth', EnsureRole::class . ':partner'])->prefix('partner')->name('partner.')->group(function () {
    // Pending Application Status (accessible to all authenticated partners)
    Route::get('/application-status', [PartnerPortalController::class, 'applicationStatus'])->name('application-status');

    // Operational Partner Routes (Locked until Admin approves Franchise & activates Partner Code)
    Route::middleware([EnsurePartnerApproved::class])->group(function () {
        // Dashboard
        Route::get('/dashboard', [PartnerPortalController::class, 'dashboard'])->name('dashboard');
        // Partner KYC
        Route::get('/kyc', [PartnerPortalController::class, 'kyc'])->name('kyc');
        Route::post('/kyc', [PartnerPortalController::class, 'updateKyc'])->name('kyc.update');
        // Leads Management
        Route::get('/leads', [PartnerPortalController::class, 'leads'])->name('leads');
        Route::get('/leads/export', [PartnerPortalController::class, 'exportLeads'])->name('leads.export');
        Route::post('/leads', [PartnerPortalController::class, 'storeLead'])->name('leads.store');
        Route::get('/leads/{id}', [PartnerPortalController::class, 'showLead'])->name('leads.show');
        Route::get('/leads/{id}/edit', [PartnerPortalController::class, 'editLead'])->name('leads.edit');
        Route::post('/leads/{id}/update', [PartnerPortalController::class, 'updateLead'])->name('leads.update');
        Route::post('/leads/{id}/status', [PartnerPortalController::class, 'updateLeadStatus'])->name('leads.status');
        Route::post('/leads/{id}/follow-up', [PartnerPortalController::class, 'storeLeadFollowUp'])->name('leads.followup');
        Route::post('/leads/{id}/convert-customer', [PartnerPortalController::class, 'convertLeadToCustomer'])->name('leads.convert-customer');

        // Loan Applications
        Route::get('/applications', [PartnerPortalController::class, 'applications'])->name('applications');
        Route::get('/applications/export', [PartnerPortalController::class, 'exportApplications'])->name('applications.export');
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
        Route::post('/follow-ups/{id}/reschedule', [PartnerPortalController::class, 'rescheduleFollowUp'])->name('followups.reschedule');

        // Earnings & Payouts
        Route::get('/commissions', [PartnerPortalController::class, 'commissions'])->name('commissions');
        Route::get('/commissions/export', [PartnerPortalController::class, 'exportCommissions'])->name('commissions.export');
        Route::get('/payouts', [PartnerPortalController::class, 'payouts'])->name('payouts');
        Route::get('/payouts/export', [PartnerPortalController::class, 'exportPayouts'])->name('payouts.export');
        Route::post('/payouts/request', [PartnerPortalController::class, 'requestPayout'])->name('payouts.request');
    });

    // Profile & Agreement
    Route::get('/profile', [PartnerPortalController::class, 'profile'])->name('profile');
    Route::post('/profile', [PartnerPortalController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [PartnerPortalController::class, 'updatePassword'])->name('profile.password');
    Route::get('/agreement', [PartnerAgreementController::class, 'index'])->name('agreement');
    Route::post('/agreement/send-otp', [PartnerAgreementController::class, 'sendOtp'])->middleware('throttle:15,1')->name('agreement.send-otp');
    Route::post('/agreement/confirm', [PartnerAgreementController::class, 'confirm'])->middleware('throttle:15,1')->name('agreement.confirm');

    // Support & Notifications
    Route::get('/support', [PartnerPortalController::class, 'support'])->name('support');
    Route::post('/support', [PartnerPortalController::class, 'storeTicket'])->name('support.store');
    Route::get('/support/{id}', [PartnerPortalController::class, 'showTicket'])->name('support.show');
    Route::post('/support/{id}/reply', [PartnerPortalController::class, 'replyTicket'])->name('support.reply');
    Route::get('/notifications', [PartnerPortalController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{id}/read', [PartnerPortalController::class, 'markNotificationAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [PartnerPortalController::class, 'markAllNotificationsAsRead'])->name('notifications.mark-all-read');
});

// 5. EMPLOYEE PORTAL (EMPLOYEE ROLE)
Route::middleware(['auth', EnsureRole::class . ':employee'])->prefix('employee')->name('employee.')->group(function () {
    // 1. Dashboard / Workspace
    Route::get('/dashboard', [EmployeePortalController::class, 'dashboard'])->name('dashboard');

    // 2. Lead Management
    Route::get('/leads', [EmployeePortalController::class, 'leads'])->name('leads');
    Route::get('/leads/{id}', [EmployeePortalController::class, 'showLead'])->name('leads.show');
    Route::post('/leads/{id}', [EmployeePortalController::class, 'updateLead'])->name('leads.update');

    // 3. Loan Application Processing
    Route::get('/applications', [EmployeePortalController::class, 'applications'])->name('applications');
    Route::get('/applications/{id}', [EmployeePortalController::class, 'showApplication'])->name('applications.show');
    Route::post('/applications/{id}/status', [EmployeePortalController::class, 'updateApplicationStatus'])->name('applications.status');
    Route::post('/applications/{id}/note', [EmployeePortalController::class, 'addNote'])->name('applications.note');

    // 4. Follow-up Management
    Route::get('/followups', [EmployeePortalController::class, 'followups'])->name('followups');
    Route::post('/followups', [EmployeePortalController::class, 'storeFollowup'])->name('followups.store');
    Route::post('/followups/{id}/complete', [EmployeePortalController::class, 'completeFollowup'])->name('followups.complete');
    Route::post('/followups/{id}/reschedule', [EmployeePortalController::class, 'rescheduleFollowup'])->name('followups.reschedule');

    // 5. Document Verification Desk
    Route::get('/documents', [EmployeePortalController::class, 'documents'])->name('documents');
    Route::post('/documents/{id}/verify', [EmployeePortalController::class, 'verifyDocument'])->name('documents.verify');

    // 6. Customer Management
    Route::get('/customers', [EmployeePortalController::class, 'customers'])->name('customers');
    Route::get('/customers/{id}', [EmployeePortalController::class, 'showCustomer'])->name('customers.show');

    // 7. Task Management
    Route::get('/tasks', [EmployeePortalController::class, 'tasks'])->name('tasks');
    Route::post('/tasks', [EmployeePortalController::class, 'storeTask'])->name('tasks.store');
    Route::post('/tasks/{id}/status', [EmployeePortalController::class, 'updateTaskStatus'])->name('tasks.status');

    // 8. Attendance & Work Log
    Route::get('/attendance', [EmployeePortalController::class, 'attendance'])->name('attendance');
    Route::post('/attendance/check-in', [EmployeePortalController::class, 'checkIn'])->name('attendance.checkin');
    Route::post('/attendance/check-out', [EmployeePortalController::class, 'checkOut'])->name('attendance.checkout');
    Route::post('/attendance/work-log', [EmployeePortalController::class, 'storeWorkLog'])->name('attendance.worklog');

    // 9. Performance Tracking
    Route::get('/performance', [EmployeePortalController::class, 'performance'])->name('performance');

    // 10. Notifications
    Route::get('/notifications', [EmployeePortalController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{id}/read', [EmployeePortalController::class, 'markNotificationAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [EmployeePortalController::class, 'markAllNotificationsAsRead'])->name('notifications.mark-all-read');

    // 11. Profile Management
    Route::get('/profile', [EmployeePortalController::class, 'profile'])->name('profile');
    Route::post('/profile', [EmployeePortalController::class, 'updateProfile'])->name('profile.update');

    // 12. Security Settings
    Route::get('/security', [EmployeePortalController::class, 'security'])->name('security');
    Route::post('/security/password', [EmployeePortalController::class, 'updatePassword'])->name('security.password');
});

// 6. ADMIN PANEL & SUPER ADMIN (ADMIN / SUPER ADMIN ROLE)
Route::middleware([HideAdminFromGuests::class, EnsureRole::class . ':admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {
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
        Route::get('/franchise/applications', [AdminFranchiseController::class, 'index'])->name('franchise.index');
        Route::get('/franchise/applications/export', [AdminFranchiseController::class, 'export'])->middleware(EnsurePermission::class . ':agents.export')->name('franchise.export');
        Route::get('/franchise/applications/{id}', [AdminFranchiseController::class, 'show'])->name('franchise.show');
        Route::get('/franchise/applications/{id}/document/{docType}', [AdminFranchiseController::class, 'document'])->name('franchise.document');
        Route::post('/franchise/applications/{id}/approve', [AdminFranchiseController::class, 'approve'])->middleware(EnsurePermission::class . ':agents.approve')->name('franchise.approve');
        Route::post('/franchise/applications/{id}/reject', [AdminFranchiseController::class, 'reject'])->middleware(EnsurePermission::class . ':agents.reject')->name('franchise.reject');
        Route::post('/franchise/applications/{id}/correction', [AdminFranchiseController::class, 'requestCorrection'])->middleware(EnsurePermission::class . ':agents.reject')->name('franchise.correction');
        Route::get('/franchise/payments', [AdminFranchiseController::class, 'payments'])->name('franchise.payments');
        Route::post('/franchise/payments/{paymentId}/refund', [AdminFranchiseController::class, 'refund'])->middleware(EnsurePermission::class . ':finance.process_payout')->name('franchise.refund');
    });

    // 5. Leads & Customers
    Route::middleware(EnsurePermission::class . ':leads.view')->group(function () {
        Route::get('/leads', [AdminPortalController::class, 'leads'])->name('leads');
        Route::post('/leads', [AdminPortalController::class, 'storeLead'])->name('leads.store');
        Route::put('/leads/{id}', [AdminPortalController::class, 'updateLead'])->name('leads.update');
        Route::post('/leads/bulk-assign', [AdminPortalController::class, 'bulkAssignLeads'])->name('leads.bulk-assign');
        Route::post('/leads/{id}/convert', [AdminPortalController::class, 'convertLeadToApplication'])->name('leads.convert');
        Route::get('/leads/website', [AdminPortalController::class, 'websiteLeads'])->name('leads.website');
        Route::get('/leads/agent', [AdminPortalController::class, 'agentLeads'])->name('leads.agent');
        Route::get('/leads/customers', [AdminPortalController::class, 'customersIndex'])->name('leads.customers');
        Route::post('/leads/customers', [AdminPortalController::class, 'storeCustomer'])->name('customers.store');
        Route::put('/leads/customers/{id}', [AdminPortalController::class, 'updateCustomer'])->name('customers.update');
        Route::post('/leads/customers/{id}/toggle-status', [AdminPortalController::class, 'toggleCustomerStatus'])->name('customers.toggle-status');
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
        Route::post('/loans/documents/{id}/request-reupload', [AdminPortalController::class, 'requestReuploadLoanDocument'])->name('loans.documents.request-reupload');
        Route::get('/loans/verification', [AdminPortalController::class, 'loanVerification'])->name('loans.verification');
        Route::get('/loans/queries', [AdminPortalController::class, 'loanQueries'])->name('loans.queries');
        Route::post('/loans/queries', [AdminPortalController::class, 'storeLoanQuery'])->name('loans.queries.store');
        Route::post('/loans/queries/{id}/reply', [AdminPortalController::class, 'replyLoanQuery'])->name('loans.queries.reply');
        Route::post('/loans/queries/{id}/status', [AdminPortalController::class, 'updateLoanQueryStatus'])->name('loans.queries.status');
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
        Route::post('/operations/assignment/delegate', [AdminPortalController::class, 'delegateAssignment'])->name('operations.assignment.delegate');
        Route::post('/operations/assignment/{id}/status', [AdminPortalController::class, 'statusAssignment'])->name('operations.assignment.status');
        Route::get('/operations/tasks', [AdminPortalController::class, 'operationsTasks'])->name('operations.tasks');
        Route::post('/operations/tasks', [AdminPortalController::class, 'storeTask'])->name('operations.tasks.store');
        Route::put('/operations/tasks/{id}', [AdminPortalController::class, 'updateTask'])->name('operations.tasks.update');
        Route::post('/operations/tasks/{id}/status', [AdminPortalController::class, 'changeTaskStatus'])->name('operations.tasks.status');
        Route::get('/operations/priorities', [AdminPortalController::class, 'operationsPriorities'])->name('operations.priorities');
        Route::post('/operations/priorities/{id}/escalate', [AdminPortalController::class, 'escalatePriority'])->name('operations.priorities.escalate');
        Route::post('/operations/priorities/{id}/reassign', [AdminPortalController::class, 'reassignPriority'])->name('operations.priorities.reassign');
        Route::post('/operations/priorities/{id}/resolve', [AdminPortalController::class, 'resolvePriority'])->name('operations.priorities.resolve');
        Route::get('/operations/workflow', [AdminPortalController::class, 'operationsWorkflow'])->name('operations.workflow');
        Route::post('/operations/workflow/{id}/toggle', [AdminPortalController::class, 'toggleWorkflow'])->name('operations.workflow.toggle');
        Route::post('/operations/workflow/{id}/test', [AdminPortalController::class, 'testWorkflow'])->name('operations.workflow.test');
    });

    // 9. Disbursement & Finance
    Route::middleware(EnsurePermission::class . ':finance.view')->group(function () {
        Route::get('/commissions', [AdminPortalController::class, 'commissions'])->name('commissions');
        Route::post('/commissions/calculate', [AdminPortalController::class, 'calculateCommission'])->name('commissions.calculate');
        Route::post('/commissions/{id}/approve', [AdminPortalController::class, 'approveCommission'])->name('commissions.approve');
        Route::get('/finance/sanctions', [AdminPortalController::class, 'financeSanctions'])->name('finance.sanctions');
        Route::post('/finance/sanctions', [AdminPortalController::class, 'storeSanction'])->name('finance.sanctions.store');
        Route::put('/finance/sanctions/{id}', [AdminPortalController::class, 'updateSanction'])->name('finance.sanctions.update');
        Route::get('/finance/disbursements', [AdminPortalController::class, 'financeDisbursements'])->name('finance.disbursements');
        Route::post('/finance/disbursements', [AdminPortalController::class, 'storeDisbursement'])->name('finance.disbursements.store');
        Route::post('/finance/disbursements/{id}/verify', [AdminPortalController::class, 'verifyDisbursement'])->name('finance.disbursements.verify');
        Route::post('/finance/disbursements/{id}/reverse', [AdminPortalController::class, 'reverseDisbursement'])->name('finance.disbursements.reverse');
        Route::get('/finance/commission-rules', [AdminPortalController::class, 'financeCommissionRules'])->name('finance.commission-rules');
        Route::post('/finance/commission-rules', [AdminPortalController::class, 'storeCommissionRule'])->name('finance.commission-rules.store');
        Route::put('/finance/commission-rules/{id}', [AdminPortalController::class, 'updateCommissionRule'])->name('finance.commission-rules.update');
        Route::delete('/finance/commission-rules/{id}', [AdminPortalController::class, 'destroyCommissionRule'])->name('finance.commission-rules.destroy');
        Route::get('/finance/commission-approval', [AdminPortalController::class, 'financeCommissionApproval'])->name('finance.commission-approval');
        Route::post('/finance/commission-approval/bulk', [AdminPortalController::class, 'bulkApproveCommissions'])->name('finance.commission-approval.bulk');
        Route::post('/finance/commission-approval/{id}/reject', [AdminPortalController::class, 'rejectCommission'])->name('finance.commission-approval.reject');
        Route::get('/finance/payouts', [AdminPortalController::class, 'financePayouts'])->name('finance.payouts');
        Route::post('/finance/payouts/{id}/approve', [AdminPortalController::class, 'approvePayout'])->name('finance.payouts.approve');
        Route::post('/finance/payouts/{id}/process', [AdminPortalController::class, 'processPayout'])->name('finance.payouts.process');
        Route::post('/finance/payouts/{id}/reject', [AdminPortalController::class, 'rejectPayout'])->name('finance.payouts.reject');
    });

    // 10. Staff Management
    Route::middleware(EnsurePermission::class . ':staff.view')->group(function () {
        Route::get('/staff/accounts', [AdminPortalController::class, 'staffAccounts'])->name('staff.accounts');
        Route::post('/staff/accounts', [AdminPortalController::class, 'storeStaffAccount'])->name('staff.accounts.store');
        Route::put('/staff/accounts/{id}', [AdminPortalController::class, 'updateStaffAccount'])->name('staff.accounts.update');
        Route::post('/staff/accounts/{id}/toggle-status', [AdminPortalController::class, 'toggleStaffAccountStatus'])->name('staff.accounts.toggle-status');
        Route::delete('/staff/accounts/{id}', [AdminPortalController::class, 'destroyStaffAccount'])->name('staff.accounts.destroy');

        Route::get('/staff/departments', [AdminPortalController::class, 'staffDepartments'])->name('staff.departments');
        Route::post('/staff/departments', [AdminPortalController::class, 'storeDepartment'])->name('staff.departments.store');
        Route::put('/staff/departments/{id}', [AdminPortalController::class, 'updateDepartment'])->name('staff.departments.update');
        Route::delete('/staff/departments/{id}', [AdminPortalController::class, 'destroyDepartment'])->name('staff.departments.destroy');

        Route::get('/staff/workload', [AdminPortalController::class, 'staffWorkload'])->name('staff.workload');
        Route::post('/staff/workload/reassign', [AdminPortalController::class, 'reassignStaffTasks'])->name('staff.workload.reassign');

        Route::get('/staff/performance', [AdminPortalController::class, 'staffPerformance'])->name('staff.performance');
        Route::post('/staff/performance', [AdminPortalController::class, 'storePerformanceReview'])->name('staff.performance.store');
        Route::post('/staff/performance/{id}/approve', [AdminPortalController::class, 'approvePerformanceReview'])->name('staff.performance.approve');
    });

    // 11. Reports & Analytics
    Route::middleware(EnsurePermission::class . ':reports.view')->group(function () {
        Route::get('/reports/loans', [AdminPortalController::class, 'reportsLoans'])->name('reports.loans');
        Route::get('/reports/agents', [AdminPortalController::class, 'reportsAgents'])->name('reports.agents');
        Route::get('/reports/staff', [AdminPortalController::class, 'reportsStaff'])->name('reports.staff');
        Route::get('/reports/financial', [AdminPortalController::class, 'reportsFinancial'])->name('reports.financial');
        Route::get('/reports/exports', [AdminPortalController::class, 'reportsExports'])->name('reports.exports');
        Route::post('/reports/exports/generate', [AdminPortalController::class, 'generateReportExport'])->name('reports.exports.generate');
        Route::get('/reports/exports/download/{id}', [AdminPortalController::class, 'downloadExportFile'])->name('reports.exports.download');
        Route::get('/reports/exports/applications', [AdminPortalController::class, 'exportApplicationsCsv'])->name('reports.exports.applications');
        Route::get('/reports/exports/agents', [AdminPortalController::class, 'exportAgentsCsv'])->name('reports.exports.agents');
        Route::get('/reports/exports/audit-logs', [AdminPortalController::class, 'exportAuditLogsCsv'])->name('reports.exports.audit-logs');
        Route::get('/reports/exports/financials', [AdminPortalController::class, 'exportFinancialsCsv'])->name('reports.exports.financials');
    });

    // 12. Notifications & Support
    Route::middleware(EnsurePermission::class . ':support.view')->group(function () {
        Route::get('/support/notifications', [AdminPortalController::class, 'supportNotifications'])->name('support.notifications');
        Route::post('/support/notifications', [AdminPortalController::class, 'storeNotification'])->name('support.notifications.store');
        Route::post('/support/notifications/{id}/cancel', [AdminPortalController::class, 'cancelNotification'])->name('support.notifications.cancel');
        Route::get('/support/messaging-status', [AdminPortalController::class, 'supportMessagingStatus'])->name('support.messaging-status');
        Route::post('/support/messaging-status/test', [AdminPortalController::class, 'testMessagingGateway'])->name('support.messaging-status.test');
        Route::get('/support/tickets', [AdminPortalController::class, 'supportTickets'])->name('support.tickets');
        Route::post('/support/tickets', [AdminPortalController::class, 'storeSupportTicket'])->name('support.tickets.store');
        Route::post('/support/tickets/{id}/reply', [AdminPortalController::class, 'replySupportTicket'])->name('support.tickets.reply');
        Route::post('/support/tickets/{id}/status', [AdminPortalController::class, 'updateSupportTicketStatus'])->name('support.tickets.status');
        Route::post('/support/tickets/{id}/assign', [AdminPortalController::class, 'assignSupportTicket'])->name('support.tickets.assign');
    });

    // 13. Audit Logs
    Route::middleware(EnsurePermission::class . ':audit.view')->group(function () {
        Route::get('/audit/admin-actions', [AdminPortalController::class, 'auditAdminActions'])->name('audit.admin-actions');
        Route::get('/audit/admin-actions/export', [AdminPortalController::class, 'exportActivityLogs'])->name('audit.admin-actions.export');
        Route::get('/audit/status-changes', [AdminPortalController::class, 'auditStatusChanges'])->name('audit.status-changes');
        Route::get('/audit/status-changes/export', [AdminPortalController::class, 'exportStatusChanges'])->name('audit.status-changes.export');
        Route::get('/audit/document-access', [AdminPortalController::class, 'auditDocumentAccess'])->name('audit.document-access');
        Route::get('/audit/document-access/export', [AdminPortalController::class, 'exportDocumentAccess'])->name('audit.document-access.export');
        Route::get('/audit/finance-activity', [AdminPortalController::class, 'auditFinanceActivity'])->name('audit.finance-activity');
        Route::get('/audit/finance-activity/export', [AdminPortalController::class, 'exportFinanceActivity'])->name('audit.finance-activity.export');
    });

    // 14. System Settings
    Route::middleware(EnsurePermission::class . ':settings.view')->group(function () {
        Route::get('/settings/configuration', [AdminPortalController::class, 'settingsConfiguration'])->name('settings.configuration');
        Route::post('/settings/configuration', [AdminPortalController::class, 'saveSettingsConfiguration'])->name('settings.configuration.save');
        Route::get('/settings/security', [AdminPortalController::class, 'settingsSecurity'])->name('settings.security');
        Route::post('/settings/security/password', [AdminPortalController::class, 'updatePassword'])->name('settings.security.password');
        Route::post('/settings/security/session/revoke', [AdminPortalController::class, 'revokeSession'])->name('settings.security.session.revoke');
        Route::post('/settings/security/policy', [AdminPortalController::class, 'saveSecurityPolicy'])->name('settings.security.policy');
        Route::post('/settings/security/force-logout', [AdminPortalController::class, 'forceLogoutAccount'])->name('settings.security.force-logout');
        Route::get('/settings/authentication', [AdminPortalController::class, 'settingsAuthentication'])->name('settings.authentication');
        Route::post('/settings/authentication', [AdminPortalController::class, 'saveSettingsAuthentication'])->name('settings.authentication.save');
        Route::get('/settings/otp-gateway', [AdminOtpSettingsController::class, 'index'])->name('settings.otp-gateway');
        Route::post('/settings/otp-gateway', [AdminOtpSettingsController::class, 'save'])->name('settings.otp-gateway.save');
        Route::post('/settings/otp-gateway/test', [AdminOtpSettingsController::class, 'testConnection'])->name('settings.otp-gateway.test');
        Route::get('/settings/franchise', [AdminFranchiseController::class, 'settings'])->name('settings.franchise');
        Route::post('/settings/franchise', [AdminFranchiseController::class, 'saveSettings'])->middleware(EnsurePermission::class . ':settings.edit')->name('settings.franchise.save');
        Route::get('/settings/upload-rules', [AdminPortalController::class, 'settingsUploadRules'])->name('settings.upload-rules');
        Route::post('/settings/upload-rules', [AdminPortalController::class, 'saveSettingsUploadRules'])->name('settings.upload-rules.save');
        Route::get('/settings/backup-status', [AdminPortalController::class, 'settingsBackupStatus'])->name('settings.backup-status');
        Route::post('/settings/backup/create', [AdminPortalController::class, 'createBackup'])->name('settings.backup.create');
        Route::get('/settings/backup/download/{id}', [AdminPortalController::class, 'downloadBackup'])->name('settings.backup.download');
        Route::delete('/settings/backup/{id}', [AdminPortalController::class, 'deleteBackup'])
            ->middleware([EnsurePermission::class . ':settings.edit', 'throttle:5,1'])
            ->name('settings.backup.delete');
        Route::get('/settings/tds', [AdminPortalController::class, 'settingsTds'])->name('settings.tds');
        Route::post('/settings/tds', [AdminPortalController::class, 'storeTdsSetting'])->name('settings.tds.store');
        Route::post('/settings/tds/{id}/approve', [AdminPortalController::class, 'approveTdsSetting'])->name('settings.tds.approve');
        Route::post('/settings/update-group', [AdminPortalController::class, 'updateSettingsGroup'])->name('settings.update-group');
        Route::post('/settings/update', [AdminPortalController::class, 'updateSettingsGroup'])->name('settings.update');
    });

    // 15. Admin Profile
    Route::get('/profile', [AdminPortalController::class, 'profile'])->name('profile');
    Route::post('/profile', [AdminPortalController::class, 'updateProfile'])->name('profile.update');

    // 16. Super Config (ROOT Authority)
    Route::get('/super-config', [AdminPortalController::class, 'superAdminConfig'])->name('super-config');
    Route::post('/super-config/update', [AdminPortalController::class, 'updateSuperConfig'])->name('super-config.update');
    Route::post('/super-config/clear-cache', [AdminPortalController::class, 'clearPlatformCache'])->name('super-config.clear-cache');
    Route::post('/super-config/purge-jobs', [AdminPortalController::class, 'purgeFailedJobs'])->name('super-config.purge-jobs');

    // 17. Backup & Restore Center
    Route::prefix('backup')->name('backup.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])->middleware(EnsurePermission::class . ':settings.view')->name('index');
        Route::post('/create', [BackupController::class, 'create'])->middleware(EnsurePermission::class . ':settings.edit')->name('create');
        Route::post('/{id}/verify', [BackupController::class, 'verify'])->middleware(EnsurePermission::class . ':settings.view')->name('verify');
        Route::get('/{id}/download', [BackupController::class, 'download'])->middleware(EnsurePermission::class . ':settings.view')->name('download');
        Route::post('/{id}/restore', [BackupController::class, 'restore'])->middleware(['developer', 'throttle:5,1'])->name('restore');
        Route::delete('/{id}', [BackupController::class, 'destroy'])->middleware(['developer', 'throttle:5,1'])->name('delete');
    });

});

// 18. Developer Control Center (Strictly Developer-Only & Hidden Under DEVELOPER_ACCESS_PATH)
if ($developerAccessPath !== '') {
    Route::prefix($developerAccessPath . '/console')
        ->name('admin.developer.')
        ->middleware(['auth', 'active', 'developer'])
        ->group(function () {
            Route::get('/', [DeveloperControlCenterController::class, 'dashboard'])->name('dashboard');
            Route::get('/demo-cleanup', [DeveloperControlCenterController::class, 'demoCleanupIndex'])->name('demo-cleanup');
            Route::post('/demo-cleanup', [DeveloperControlCenterController::class, 'executeDemoCleanup'])->middleware('throttle:5,1')->name('demo-cleanup.execute');

            Route::get('/customers', [DeveloperControlCenterController::class, 'customersIndex'])->name('customers');
            Route::get('/customers/{id}', [DeveloperControlCenterController::class, 'showCustomer'])->name('customers.show');
            Route::post('/customers/{id}/trash', [DeveloperControlCenterController::class, 'trashCustomer'])->name('customers.trash');

            Route::get('/partners', [DeveloperControlCenterController::class, 'partnersIndex'])->name('partners');
            Route::get('/partners/{id}', [DeveloperControlCenterController::class, 'showPartner'])->name('partners.show');
            Route::post('/partners/{id}/trash', [DeveloperControlCenterController::class, 'trashPartner'])->name('partners.trash');

            Route::get('/trash', [DeveloperControlCenterController::class, 'trashIndex'])->name('trash');
            Route::post('/trash/customers/{id}/restore', [DeveloperControlCenterController::class, 'restoreCustomer'])->name('trash.customers.restore');
            Route::post('/trash/partners/{id}/restore', [DeveloperControlCenterController::class, 'restorePartner'])->name('trash.partners.restore');
            Route::get('/trash/{type}/{id}/permanent-delete', [DeveloperControlCenterController::class, 'permanentDeletePreview'])->name('trash.permanent-delete');
            Route::post('/trash/{type}/{id}/permanent-delete', [DeveloperControlCenterController::class, 'executePermanentDelete'])->middleware('throttle:5,1')->name('trash.permanent-delete.execute');

            Route::get('/full-reset', [DeveloperControlCenterController::class, 'fullResetIndex'])->name('full-reset');
            Route::post('/full-reset/preview', [DeveloperControlCenterController::class, 'fullResetPreview'])->name('full-reset.preview');
            Route::post('/full-reset/backups', [DeveloperControlCenterController::class, 'fullResetCreateBackups'])->middleware('throttle:5,1')->name('full-reset.backups');
            Route::post('/full-reset/execute', [DeveloperControlCenterController::class, 'fullResetExecute'])->middleware('throttle:3,1')->name('full-reset.execute');

            Route::get('/audit-logs', [DeveloperControlCenterController::class, 'auditLogs'])->name('audit-logs');
        });
}
