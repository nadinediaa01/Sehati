<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('api')->group(function (): void {
    Route::get('/csrf-token', [AuthController::class, 'csrf']);

    Route::prefix('auth')->group(function (): void {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::get('/google/redirect', [AuthController::class, 'redirectToGoogle']);
        Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback']);

        Route::middleware('auth')->group(function (): void {
            Route::get('/me', [AuthController::class, 'me']);
            Route::patch('/profile', [AuthController::class, 'updateProfile']);
            Route::delete('/profile-data', [AuthController::class, 'deleteProfileData']);
            Route::delete('/account', [AuthController::class, 'deleteAccount']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });
});
