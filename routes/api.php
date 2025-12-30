<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/password/request-reset', [AuthController::class, 'requestReset']);
Route::post('/password/reset', [AuthController::class, 'resetPassword']);
Route::post('/email/resend-verification', [AuthController::class, 'resendVerification'])->middleware('auth:sanctum'); 
