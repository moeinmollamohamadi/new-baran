<?php

use App\Http\Controllers\Owner\OwnerController;
use App\Http\Livewire\Owner\Forms\AddConversation;
use App\Http\Livewire\Owner\Forms\AddDivisionAb;
use App\Http\Livewire\Owner\Forms\AddNote;
use App\Http\Livewire\Owner\Forms\AddRequest;
use App\Http\Livewire\Owner\Forms\ConfigDevice;
use App\Http\Livewire\Owner\Forms\EditConversation;
use App\Http\Livewire\Owner\Forms\EditNote;
use Illuminate\Support\Facades\Route;

Route::namespace('App\Http\Controllers')
    ->group(function () {

        Route::namespace('Owner')
            ->group(function () {

                Route::view('select/piece', 'nOwner.select-piece')->name('nOwner.select-piece');

                Route::get('PrintCard', 'OwnerController@PrintCard');
                Route::get('generateTempPdf/{date}', 'OwnerController@generateTempPdf')->name('owner.generateTempPdf');
                Route::get('generateTempPdfAvg/{date1}/{date2}', 'OwnerController@generateTempPdfAvg')->name('owner.generateTempPdfAvg');
            });
    });

Route::prefix('owner')
    ->name('nOwner.')
    ->middleware(['OwnerDashboard'])
    ->group(function () {

        Route::get('set-hole/{hole}/{owner}/{piece}', [OwnerController::class, 'SetHole'])
            ->name('setHoleOwnerPiece');

        Route::middleware(['OwnerDashboardSelection'])
            ->group(function () {

                Route::view('/', 'nOwner.dashboard')
                    ->name('dashboard');


                Route::view('profile', 'nOwner.profile')
                    ->name('profile');

                Route::view('user_notification', 'nOwner.user_notification')
                    ->name('user_notification');

                Route::redirect('old', url('OwnerDashborad'))
                    ->name('old-dashboard');

                Route::view('logcall', 'nOwner.logcall')
                    ->name('logcall');

                Route::view('logsms', 'nOwner.logsms')
                    ->name('logsms');
                Route::get('tracker', \App\Http\Livewire\Owner\ShowTracker::class)
                    ->name('tracker');


                Route::prefix('piece')
                    ->group(function () {

                        Route::view('/', 'nOwner.piece')
                            ->name('piece');

                        Route::view('weather', 'nOwner.weather')
                            ->name('weather-piece');
                    });

                Route::get('manage-gardening', \App\Http\Livewire\Owner\ShowManageGardening::class)
                    ->middleware('permissions:owner-view-water-pieces')
                    ->name('manage-gardening');


                Route::view('online-learnings', 'nOwner.online-learnings')
                    ->name('online-learnings');

                Route::view('advices', 'nOwner.advices')
                    ->name('advices');

                Route::prefix('notes')
                    ->group(function () {

                        Route::view('/', 'nOwner.note')
                            ->name('notes');


                        Route::get('create', AddNote::class)
                            ->name('add-note');

                        Route::get('{note}/edit', EditNote::class)
                            ->name('edit-note');


                    });

                Route::view('id-card', 'nOwner.id-card')
                    ->name('id-card');

                Route::view('requests', 'nOwner.requests')
                    ->name('requests');

                Route::view('alert-device', 'nOwner.alert-device')
                    ->name('alert-device');

                Route::view('water-management', 'nOwner.water-management')

                    ->name('water-management');

                Route::prefix('requests')
                    ->group(function () {

                        Route::view('/', 'nOwner.requests')
                            ->name('requests');

                        Route::get('create', AddRequest::class)
                            ->name('add-request');
                    });

                Route::prefix('alert-device')
                    ->group(function () {

                        Route::view('/', 'nOwner.alert-device')
                            ->name('alert-device');

                        Route::get('config', ConfigDevice::class)
                            ->name('config-device');
                    });

                Route::prefix('conversations')
                    ->group(function () {

                        Route::view('/', 'nOwner.conversations')
                            ->name('conversations');

                        Route::get('create', AddConversation::class)
                            ->name('add-conversation');

                        Route::get('{conversation}/edit', EditConversation::class)
                            ->name('edit-conversation');
                    });

                Route::prefix('division_ab')
                    ->group(function () {

                        Route::view('/', 'nOwner.division_ab')
                            ->name('division_ab');

                        Route::get('{ab_histoty}/edit', AddDivisionAb::class)
                            ->name('add-division-ab');

                        Route::get('/add/defulat', \App\Http\Livewire\Owner\Forms\AddDivisionAbDefulat::class)
                            ->name('add-division-ab-defulat');
                    });

                Route::view('water-transactions', 'nOwner.water-transactions')
                    ->name('water-transactions');

                Route::view('calendar-water', 'nOwner.calendar-water')
                    ->name('calendar-water');

                Route::view('specialist-drop', 'nOwner.specialist-drop')
                    ->name('specialist-drop');

                Route::view('report', 'nOwner.report')
                    ->name('report');

                Route::view('pump-events', 'nOwner.pump-events')
//                    ->middleware('permissions:owners-view-pump-events')
                    ->name('pump-events');

                Route::view('electrical-events', 'nOwner.electrical-events')
                    ->name('electrical-events');

                Route::view('show-maps', 'nOwner.map')
                    ->name('maps');

                Route::view('nafaghe', 'nOwner.nafaghe')
                    ->name('nafaghe');

                Route::view('chart_gdd', 'nOwner.chart-gdd')
                    ->name('chart-gdd');

                Route::get('add/illness', \App\Http\Livewire\Owner\Forms\AddIllness::class)
                    ->name('add-illness');

                Route::get('add/report/illness', \App\Http\Livewire\Owner\Forms\AddReportIllness::class)
                    ->name('add-report-illness');


                Route::get('add/export', \App\Http\Livewire\Owner\ShowExport::class)
                    ->name('export');


                Route::get('alert/sarmazadegi', \App\Http\Livewire\Owner\ShowAlertSarmazadegi::class)
                    ->name('alert-sarmazadegi');

                Route::get('alert/colddemand', \App\Http\Livewire\Owner\ShowAlertColdDemand::class)
                    ->name('alert-cold-demand');

                Route::get('ai/weather', \App\Http\Livewire\Owner\ShowAiWeather::class)
                    ->name('ai-weather');

                Route::get('device/water/level', \App\Http\Livewire\Owner\ShowDeviceWaterLevel::class)
                    ->name('water-level');

                Route::get('export/water/level', \App\Http\Livewire\Owner\ExportDeviceWaterLevel::class)
                    ->name('export-device-water-level');


                Route::get('show/water/level', \App\Http\Livewire\Owner\ShowChartWaterLevel::class)
                    ->name('show-chart-water-level');





            });
    });
