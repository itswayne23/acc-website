<?php

use App\Http\Controllers\Api\AdminInquiryController;
use App\Http\Controllers\Api\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/home-data', [SiteController::class, 'homeData']);
Route::get('/plans', [SiteController::class, 'plans']);
Route::post('/inquiries', [SiteController::class, 'storeInquiry'])->middleware('throttle:10,1');
Route::get('/health', [SiteController::class, 'health']);

Route::prefix('admin')->middleware('web')->group(function () {
    Route::post('/login', [AdminInquiryController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/logout', [AdminInquiryController::class, 'logout']);
    Route::get('/me', [AdminInquiryController::class, 'me']);

    Route::middleware('auth:web')->group(function () {
        Route::get('/inquiries', [AdminInquiryController::class, 'index']);
        Route::patch('/inquiries/{inquiry}', [AdminInquiryController::class, 'updateStatus']);
    });
});
