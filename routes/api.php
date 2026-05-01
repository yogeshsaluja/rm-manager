<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BillController;
use App\Http\Controllers\Api\BuildingController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\FlatController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\TenantController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);

    Route::get('/dashboard', DashboardController::class);

    Route::apiResource('buildings', BuildingController::class);
    Route::apiResource('flats', FlatController::class);
    Route::apiResource('tenants', TenantController::class);
    Route::post('/bills/generate-monthly', [BillController::class, 'generateMonthly']);
    Route::apiResource('bills', BillController::class);
    Route::apiResource('payments', PaymentController::class)->except(['update']);

    Route::post('/notifications/bill', [NotificationController::class, 'billReminder']);
});
