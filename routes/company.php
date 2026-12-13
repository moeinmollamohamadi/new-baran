<?php

use App\Http\Livewire\Api\Forms\ExportHole;
use Illuminate\Support\Facades\Route;

Route::prefix('company')
    ->name('company.')
    ->group(function () {

        Route::view('profile', 'company.profile')
            ->name('profile');

        Route::view('user_notification', 'company.user_notification')
            ->name('user_notification');

        Route::middleware('CompanyDashboard')
            ->group(function () {

                Route::view('/', 'company.dashboard')
                    ->name('dashboard');

                Route::view('/holes', 'company.holes')
                    ->middleware('permissions:api-management-holes')
                    ->name('holes');

                Route::get('/monitoring', \App\Http\Livewire\Api\ShowMonitoring::class)
                    ->middleware('permissions:api-management-holes')
                    ->name('monitoring');
                Route::get('soil-moisture/monitoring', \App\Http\Livewire\Api\ShowSoilMoistureMonitoring::class)
                    ->name('soil-moisture-monitoring');

                Route::get('/weatherstation', \App\Http\Livewire\Api\ShowWeatherStation::class)
                    ->name('weather-station');

                Route::view('holes/{hole}/weather', 'company.weather')
                    ->middleware('permissions:api-weather')
                    ->name('weather-hole');

                Route::view('holes/{hole}/details', 'company.hole')
                    ->middleware('permissions:api-details-hole')
                    ->name('details-hole');

                Route::get('holes/{hole}/export', ExportHole::class)
                    ->middleware('permissions:api-export-hole')
                    ->name('export-hole');

                Route::get('holes/status', \App\Http\Livewire\Api\ShowHolesState::class)
                    ->middleware('permissions:api-management-pump')
                    ->name('holes-status');
                Route::get('pump/events', \App\Http\Livewire\Api\ShowPumpEvents::class)
                    ->middleware('permissions:api-management-pump')
                    ->name('pump-events');
                Route::get('electrical/events', \App\Http\Livewire\Api\ShowElectricalEvents::class)
                    ->middleware('permissions:api-management-pump')
                    ->name('electrical-events');


                Route::get('device/water/level', \App\Http\Livewire\Api\ShowDeviceWaterLevel::class)
                    ->middleware('permissions:api-view-device-water-level')
                    ->name('water-level');

                Route::get('export/water/level', \App\Http\Livewire\Api\ExportDeviceWaterLevel::class)
                    ->middleware('permissions:api-view-device-water-level')
                    ->name('export-device-water-level');

                Route::get('pieces/bime', \App\Http\Livewire\Api\ShowPieceBime::class)
                    // ->middleware('permissions:api-view-device-water-level')
                    ->name('pieces-bime');


            });
    });


