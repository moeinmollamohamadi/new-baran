<?php

use Illuminate\Support\Facades\Route;

Route::namespace('App\Http\Controllers')
    ->group(function () {

        Route::namespace('Auth')->group(function () {

            Route::get('/AddRegIdApp/{Mobile}/{FcmToken}', 'LoginController@addRegId');
            Route::get('/SendPasswordMob/{UserName}', 'LoginController@sendTempPasswordApp');
            Route::get('/CheckPassword/{UserName}/{PassWord}', 'LoginController@checkPasswordApp');
            Route::get('/CheckPassword/{UserName}/{PassWord}/Session/{token}/{fcm_token}', 'LoginController@checkSessionApp');
        });
    });

Route::namespace('App\Http\Controllers')
    ->group(function () {
        Route::view('/notify/{url?}', 'notification');
    });
