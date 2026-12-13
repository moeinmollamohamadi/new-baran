<?php

use App\Http\Controllers\Sanctum\Auth\OTPController;
use App\Http\Controllers\Sanctum\Auth\TokenController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::any('ping', function () {
        return 'pong';
    });

    Route::prefix('auth')
        ->group(function () {

            Route::prefix('tokens')
                ->group(function () {
                    Route::post('create/with/password', [TokenController::class, 'createTokenWithPassword']);
                    Route::post('create/with/otp', [TokenController::class, 'createTokenWithMobileOTP']);

                    Route::middleware('auth:sanctum')
                        ->group(function () {
                            Route::post('validate', [TokenController::class, 'validateToken']);
                            Route::post('delete\all', [TokenController::class, 'deleteAllTokens']);
                            Route::post('delete', [TokenController::class, 'deleteToken']);
                        });
                });

            Route::prefix('request')
                ->group(function () {
                    Route::post('mobile/otp', [OTPController::class, 'requestMobileOTP']);
                });
        });

    // no authenticate required routes


    // authenticate required routes
    Route::middleware('auth:sanctum')
        ->group(function () {

        });
});
