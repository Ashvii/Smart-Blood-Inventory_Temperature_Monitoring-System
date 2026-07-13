<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BloodBagController;
use App\Http\Controllers\Api\BloodBankController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\RefrigeratorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Smart Blood Inventory & Temperature Monitoring API',
        'docs' => url('/api/documentation'),
        'health' => url('/up'),
        'endpoints' => [
            'POST /api/auth/login',
            'POST /api/auth/logout',
            'GET  /api/auth/me',
            'GET  /api/dashboard',
            'GET  /api/blood-bags',
            'GET  /api/refrigerators',
            'GET  /api/blood-banks',
            'GET  /api/alerts',
        ],
        'demo_login' => [
            'email' => 'admin@bloodbank.test',
            'password' => 'password',
        ],
    ]);
});

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::get('tokens', [AuthController::class, 'tokens']);
        Route::delete('tokens/{tokenId}', [AuthController::class, 'revokeToken']);
        Route::post('tokens/revoke-others', [AuthController::class, 'revokeOtherTokens']);
        Route::post('2fa/enable', [AuthController::class, 'enableTwoFactor']);
        Route::post('2fa/confirm', [AuthController::class, 'confirmTwoFactor']);
        Route::post('2fa/disable', [AuthController::class, 'disableTwoFactor']);
        Route::post('2fa/verify', [AuthController::class, 'verifyTwoFactor']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index']);
    Route::get('dashboard/live', [DashboardController::class, 'live']);
    Route::get('analytics/expiry/within-24h', [DashboardController::class, 'expiringSoon']);
    Route::get('analytics/expiry/expired', [DashboardController::class, 'expired']);
    Route::get('analytics/expiry/near-risk', [DashboardController::class, 'nearRisk']);
    Route::get('alerts', [DashboardController::class, 'alerts']);
    Route::post('alerts/{alert}/resolve', [DashboardController::class, 'resolveAlert'])
        ->middleware('role:admin,staff');

    Route::get('blood-banks', [BloodBankController::class, 'index']);
    Route::get('blood-banks/{blood_bank}', [BloodBankController::class, 'show']);
    Route::post('blood-banks', [BloodBankController::class, 'store'])->middleware('role:admin');
    Route::put('blood-banks/{blood_bank}', [BloodBankController::class, 'update'])->middleware('role:admin');
    Route::delete('blood-banks/{blood_bank}', [BloodBankController::class, 'destroy'])->middleware('role:admin');

    Route::get('refrigerators', [RefrigeratorController::class, 'index']);
    Route::get('refrigerators/{refrigerator}', [RefrigeratorController::class, 'show']);
    Route::post('refrigerators', [RefrigeratorController::class, 'store'])->middleware('role:admin,staff');
    Route::put('refrigerators/{refrigerator}', [RefrigeratorController::class, 'update'])->middleware('role:admin,staff');
    Route::delete('refrigerators/{refrigerator}', [RefrigeratorController::class, 'destroy'])->middleware('role:admin');
    Route::post('refrigerators/{refrigerator}/temperature-logs', [RefrigeratorController::class, 'storeTemperatureLog'])
        ->middleware('role:admin,staff');
    Route::get('refrigerators/{refrigerator}/temperature-logs', [RefrigeratorController::class, 'temperatureLogs']);
    Route::get('refrigerators/{refrigerator}/risk-analysis', [RefrigeratorController::class, 'riskAnalysis']);

    Route::get('blood-bags', [BloodBagController::class, 'index']);
    Route::get('blood-bags/{blood_bag}', [BloodBagController::class, 'show']);
    Route::post('blood-bags', [BloodBagController::class, 'store'])->middleware('role:admin,staff');
    Route::put('blood-bags/{blood_bag}', [BloodBagController::class, 'update'])->middleware('role:admin,staff');
    Route::delete('blood-bags/{blood_bag}', [BloodBagController::class, 'destroy'])->middleware('role:admin,staff');
});
