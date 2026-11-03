<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;

/*
|--------------------------------------------------------------------------
| API Routes for FINDEAL Platform & Mobile Apps
|--------------------------------------------------------------------------
|
| Version 1.0 RESTful API Endpoints
|
*/

Route::prefix('v1')->group(function () {

    // Public Authentication API
    Route::post('/auth/login', [ApiController::class, 'login']);

    // Public Products & Lenders API
    Route::get('/categories', [ApiController::class, 'categories']);
    Route::get('/products', [ApiController::class, 'products']);
    Route::get('/products/{slug}', [ApiController::class, 'productDetail']);
    Route::get('/lenders', [ApiController::class, 'lenders']);

    // Protected API Routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user/profile', [ApiController::class, 'userProfile']);
        
        // Customer Endpoints
        Route::get('/customer/dashboard', [ApiController::class, 'customerDashboard']);
        Route::post('/customer/applications', [ApiController::class, 'submitApplication']);

        // Partner / DSA Endpoints
        Route::get('/partner/dashboard', [ApiController::class, 'partnerDashboard']);
        Route::post('/partner/leads', [ApiController::class, 'submitLead']);

        // Notifications API
        Route::get('/notifications', [ApiController::class, 'notifications']);
    });
});
