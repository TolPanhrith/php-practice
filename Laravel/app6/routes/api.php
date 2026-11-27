<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordOTPController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Password reset
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/logout', [AuthController::class, 'logout']);
});

// Admin routes
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/admin/dashboard', function(){
        return response()->json([
            'success' => true,
            'message' => 'Admin dashboard accessed successfully.'
        ]);
    });
});


// OTP 
Route::prefix('password')->group(function () {
    Route::post('/otp/send', [PasswordOTPController::class, 'send']);
    Route::post('/otp/verify', [PasswordOTPController::class, 'verify']);
    Route::post('/otp/reset', [PasswordOTPController::class, 'reset']);
});