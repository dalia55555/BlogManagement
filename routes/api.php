<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\PaymentController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('posts', PostController::class);

    
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/payments/initiate', [PaymentController::class, 'initiate']);
        Route::get('/payments', [PaymentController::class, 'index']);
        Route::get('/payments/{payment}', [PaymentController::class, 'show']);
    });

    Route::get('/payments/fake-redirect', [PaymentController::class, 'fakeRedirect'])
        ->name('api.payments.fake-qr');

    Route::post('/payments/webhook', [PaymentController::class, 'webhook']);

});

