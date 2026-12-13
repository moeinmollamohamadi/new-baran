<?php

use App\CodeBase\Repositories\Giah\DailyAverageETC;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Livewire\Auth\Login;
use App\Http\Livewire\Auth\Verify;
use App\Models\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Kavoshgaran\SatPlat\SatPlatFiles;

Route::view('/', 'home')->name('home');
Route::view('/register/agriculture', 'register-agriculture')->name('register.agriculture');
Route::get('/questions', \App\Http\Livewire\Questions::class)->name('questions');


Route::middleware('guest')
    ->group(function () {
        Route::get('login', Login::class)->name('login');
        Route::post('verify', Verify::class)->name('verify');
        Route::post('send/pass', [LoginController::class, 'sendTempPass'])->name('send.pass');
    });

Route::middleware('auth')
    ->group(function () {
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');
        Route::view('switch', 'switch')->name('switch');
    });


Route::get('sss', function () {
    $piece = \App\Models\Piece::query()->first();
//    \Kavoshgaran\Services\PestService::addOwnerReportPiece(\App\Models\Pest::query()->find(11), $piece->product, \App\Models\Owner::query()->orderByDesc('id')->first(), $piece, $piece->location->latitude, $piece->location->longitude, now()->format('Y-m-d'));
    $possibilities = \Kavoshgaran\Services\PestService::getPossibilities($piece, now());

    return [
        'possibilities' => $possibilities,
        'piece' => $piece,
    ];
});

Route::get('www', function () {
//    return \App\Models\Hole::first()->currentConditions();
//    return \App\Models\Hole::first()->forecastHourly(new DateTimeImmutable('next hour'));
    return \App\Models\Hole::first()->forecastDaily(new DateTimeImmutable('next day'));
});


Route::get('sat', function () {
    $id = \App\Models\Piece::query()->first()->sat_plat_id;

    dd(\App\Models\SatplatIndex::getIndex($id, new DateTimeImmutable('-2 month'), new DateTimeImmutable(), 'NDWI'));
});

Route::get('ttt', function () {
//    return (string) DailyAverageETC::etc(3,2100, '2006-3-18');
//    return (string) DailyAverageETC::etc(3,2100, '2022-3-18');
//    return (string) DailyAverageETC::etc(3,2100, '2024-3-18');
    return (string)DailyAverageETC::etc(3, 2100, date('Y-m-d'));
});

Route::get('hhh', function () {
    $tlr = new \Kavoshgaran\Timeliner\Timeliner(5);

    $tlr->addData('a', 6, 4);
    $tlr->addData('a', 10, 5);
    $tlr->addData('a', 11, 6);
    $tlr->addData('a', 20, 7);
    $tlr->addData('a', 25, 8);

    $tlr->addData('b', 3, 1);
    $tlr->addData('b', 4, 2);
    $tlr->addData('b', 11, 3);
    $tlr->addData('b', 20, 4);
    $tlr->addData('b', 21, 5);

    $timeline = $tlr->finalize(-6, 34);

    dd($timeline);
});
Route::get('22',function (){
    dd(\App\Models\Config::where('key','token')->first());
});
