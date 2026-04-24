<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductApiController;
use Illuminate\Support\Facades\Route;

/* |-------------------------------------------------------------------------- | API Routes — Version 1 |-------------------------------------------------------------------------- | | All routes are prefixed with /api/v1 | */
Route::prefix('v1')->group(function () {
    // Authentication
    Route::post('/auth/register', [AuthController::class , 'register']);
    Route::post('/auth/login', [AuthController::class , 'login']);

    // Public product endpoints
    Route::get('/products', [ProductApiController::class , 'index']);
    Route::get('/products/featured', [ProductApiController::class , 'featured']);
    Route::get('/products/{slug}', [ProductApiController::class , 'show']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
            Route::post('/auth/logout', [AuthController::class , 'logout']);
            Route::get('/auth/user', [AuthController::class , 'user']);
        }
        );    });

/* |-------------------------------------------------------------------------- | Rate Limiting |-------------------------------------------------------------------------- | | Configure in RouteServiceProvider or AppServiceProvider: |   RateLimiter::for('api', fn (Request $request) => |       Limit::perMinute(60)->by($request->user()?->id ?: $request->ip())); | */
