<?php

use App\Http\Livewire\Agent\Forms\AddAdvice;
use App\Http\Livewire\Agent\Forms\AddConversation;
use App\Http\Livewire\Agent\Forms\AddOwner;
use App\Http\Livewire\Agent\Forms\EditAdvice;
use App\Http\Livewire\Agent\Forms\EditConversation;
use App\Http\Livewire\Agent\Forms\EditDateAbOwner;
use Illuminate\Support\Facades\Route;

Route::prefix('agent')
    ->name('nAgent.')
    ->group(function () {

        Route::middleware('AgentDashboard')
            ->group(function () {

                Route::view('/', 'nAgent.dashboard')
                    ->name('dashboard');

                Route::view('profile', 'nAgent.profile')
                    ->name('profile');

                Route::view('user_notification', 'nAgent.user_notification')
                    ->name('user_notification');

                Route::prefix('advices')
                    ->group(function () {

                        Route::view('/', 'nAgent.advices')
                            ->middleware('permissions:agent-view-advices')
                            ->name('advices');

                        Route::get('/create', AddAdvice::class)
                            ->middleware('permissions:agent-add-advices')
                            ->name('add-advice');

                        Route::get('/{advice}/edit', EditAdvice::class)
                            ->middleware('permissions:agent-edit-advices')
                            ->name('edit-advice');

                        Route::get('chart/waters/owners', \App\Http\Livewire\Agent\ShowChartWaterOwners::class)
//            ->middleware('permissions:admin-view-owners')
                            ->name('chart-water-owners');
                    });

                Route::prefix('holes')
                    ->group(function () {

                        Route::view('/', 'nAgent.holes')
                            ->middleware('permissions:agent-view-holes')
                            ->name('holes');

                        Route::view('/{hole}/weather', 'nAgent.weather')
                            ->middleware('permissions:agent-view-holes')
                            ->name('weather-hole');

                        Route::get('/{hole}/owners/add', AddOwner::class)
                            ->middleware('permissions:agent-add-owner')
                            ->name('add-owner');
                    });

                Route::prefix('owners')
                    ->group(function () {

                        Route::view('/', 'nAgent.owners')
                            ->middleware('permissions:agent-view-owners')
                            ->name('owners');


                        Route::view('{owner}/show', 'nAgent.owner')
                            ->middleware('permissions:agent-view-owners')
                            ->name('show-owner');


                        Route::get('{owner}/pieces/add', \App\Http\Livewire\Agent\Forms\AddPiece::class)
                            ->middleware('permissions:agent-add-piece-owners')
                            ->name('add-piece');

                    });

                Route::prefix('pieces')
                    ->group(function () {

                        Route::view('/', 'nAgent.pieces')
                            ->middleware('permissions:agent-view-pieces')
                            ->name('pieces');

                        Route::view('{piece}', 'nAgent.piece')
                            ->middleware('permissions:agent-view-pieces')
                            ->name('show-piece');
                    });


                Route::prefix('online-learnings')
                    ->group(function () {

                        Route::view('/', 'nAgent.online-learnings')
                            ->middleware('permissions:agent-view-online-learnings')
                            ->name('online-learnings');
                    });


                Route::prefix('id-card')
                    ->group(function () {

                        Route::view('/', 'nAgent.id-card')
                            ->name('id-card');
                    });

                Route::view('device-alerts', 'nAgent.device-alerts')
                    ->middleware('permissions:agent-view-device-alerts')
                    ->name('device-alerts');

                Route::view('water-transactions', 'nAgent.water-transactions')
                    ->middleware('permissions:agent-water-transactions')
                    ->name('water-transactions');

                Route::view('pump-events', 'nAgent.pump-events')
                    ->middleware('permissions:agent-pump-events')
                    ->name('pump-events');

                Route::view('electrical-events', 'nAgent.electrical-events')
                    ->middleware('permissions:agent-electrical-events')
                    ->name('electrical-events');

                Route::view('communications', 'nAgent.communications')
                    ->middleware('permissions:agent-communications')
                    ->name('communications');

                Route::get('alarm/holes', \App\Http\Livewire\Agent\ShowAlarmHoles::class)
                    ->middleware('permissions:agent-view-alarm-holes')
                    ->name('alarm-holes');

                Route::prefix('conversations')
                    ->group(function () {

                        Route::view('/', 'nAgent.conversations')
                            ->middleware('permissions:agent-view-conversations')
                            ->name('conversations');

                        Route::get('/create', AddConversation::class)
                            ->middleware('permissions:agent-add-conversations')
                            ->name('add-conversation');

                        Route::get('/{conversation}/edit', EditConversation::class)
                            ->middleware('permissions:agent-edit-conversations')
                            ->name('edit-conversation');
                    });


                Route::prefix('devices')
                    ->group(function () {
                        Route::view('/', 'nAgent.devices')
                            ->middleware('permissions:agent-view-devices')
                            ->name('devices');

                        Route::view('{device}/show', 'nAgent.device')
                            ->middleware('permissions:agent-view-devices')
                            ->name('show-device');
                    });

                Route::prefix('farmers-water-turn')
                    ->group(function () {
                        Route::view('/', 'nAgent.farmers-water-turn')
                            ->middleware('permissions:agent-farmers-water-turn')
                            ->name('farmers-water-turn');
                        Route::get('edit-date-ab/{owner}', EditDateAbOwner::class)
                            ->middleware('permissions:agent-farmers-water-turn')
                            ->name('edit-date-ab');
                    });
                Route::view('Management-Hole', 'nAgent.management-hole')
                    ->middleware('permissions:agent-management-hole')
                    ->name('management-hole');
            });


        Route::view('electricalticket', 'nAgent.electrical-ticket')
            ->middleware('permissions:agent-electrical-ticket')
            ->name('electrical-ticket');

        Route::prefix('nafaghe')
            ->group(function () {
                Route::view('/', 'nAgent.nafaghe')
                    ->middleware('permissions:agent-view-nafaghe')
                    ->name('nafaghe');
                Route::get('/add', \App\Http\Livewire\Agent\Forms\AddNafaghe::class)
                    ->middleware('permissions:agent-view-nafaghe')
                    ->name('add-nafaghe');
            });



    });
