<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordOTPController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test', function () {
    return response()->json([
        'message' => 'Cinema System API is working'
    ]);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});


// role Admin
Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return response()->json([
            'message' => 'Welcome Admin'
        ]);
    });
});

// // role Staff
// Route::middleware(['auth:sanctum', 'staff'])->group(function () {

//     Route::get('/staff/dashboard', function () {
//         return response()->json([
//             'message' => 'Welcome Staff'
//         ]);
//     });
// });

// // role User
// Route::middleware(['auth:sanctum', 'user'])->group(function () {

//     Route::get('/user/dashboard', function () {
//         return response()->json([
//             'message' => 'Welcome User'
//         ]);
//     });
// });


// otp 
Route::prefix('password')->group(function () {
    Route::post('/otp/send', [PasswordOTPController::class, 'send']);
    Route::post('/otp/verify', [PasswordOTPController::class, 'verify']);
    Route::post('/otp/reset', [PasswordOTPController::class, 'reset']);
});