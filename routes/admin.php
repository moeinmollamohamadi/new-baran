<?php

use App\Http\Livewire\Admin\Forms\AddAdmin;
use App\Http\Livewire\Admin\Forms\AddAgent;
use App\Http\Livewire\Admin\Forms\AddAgricul;
use App\Http\Livewire\Admin\Forms\AddAPI;
use App\Http\Livewire\Admin\Forms\AddDevice;
use App\Http\Livewire\Admin\Forms\AddGroup;
use App\Http\Livewire\Admin\Forms\AddGrowLevel;
use App\Http\Livewire\Admin\Forms\AddHole;
use App\Http\Livewire\Admin\Forms\AddOwner;
use App\Http\Livewire\Admin\Forms\AddPest;
use App\Http\Livewire\Admin\Forms\AddPestProduct;
use App\Http\Livewire\Admin\Forms\AddPiece;
use App\Http\Livewire\Admin\Forms\AddProduct;
use App\Http\Livewire\Admin\Forms\EditAdmin;
use App\Http\Livewire\Admin\Forms\EditAgent;
use App\Http\Livewire\Admin\Forms\EditAgricul;
use App\Http\Livewire\Admin\Forms\EditAgricultureHoles;
use App\Http\Livewire\Admin\Forms\EditAPI;
use App\Http\Livewire\Admin\Forms\EditAPIHoles;
use App\Http\Livewire\Admin\Forms\EditNotificationSetting;
use App\Http\Livewire\Admin\Forms\EditPestProduct;
use App\Http\Livewire\Admin\Forms\EditProduct;
use App\Http\Livewire\Admin\Forms\EditRequest;
use App\Http\Livewire\Admin\Forms\EditUser;
use App\Http\Livewire\Admin\GroupList;
use App\Http\Livewire\Admin\GroupMembersList;
use App\Http\Livewire\Admin\PermissionMembersList;
use App\Http\Livewire\Admin\ShowAPIs;
use App\Http\Livewire\Admin\ShowDashboard;
use App\Http\Livewire\Admin\ShowGeneralInform;
use App\Http\Livewire\Admin\ShowMonitoring;
use Illuminate\Support\Facades\Route;
use App\Http\Livewire\Admin\ShowPayesh;


Route::prefix('admin')
    ->namespace('App\Http\Controllers')
    ->group(function () {

        Route::get('json/holes', 'Admin\MonitoringController@holes');
        Route::get('json/pieces', 'Admin\MonitoringController@pieces');
        Route::get('json/devices', 'Admin\MonitoringController@devices');
    });

Route::prefix('admin')
    ->name('nAdmin.')
    ->group(function () {

        Route::middleware('AdminDashboard')
            ->group(function () {

                Route::redirect('geo', 'http://geo2.kavoshgaran.org/~geo/login')
                    ->name('geo');

                Route::get('/', ShowDashboard::class)
                    ->name('dashboard');

                Route::get('monitoring', ShowMonitoring::class)
                    ->middleware('permissions:admin-view-monitoring')
                    ->name('monitoring');

                Route::get('payesh', ShowPayesh::class)
//                    ->middleware('permissions:admin-view-payesh')
                    ->name('payesh');



                Route::view('TextualContent', 'nAdmin.Textual-content')
                    ->middleware('permissions:admin-view-TextualContent')
                    ->name('Textual-content');

                Route::get('general-inform', ShowGeneralInform::class)
                    ->middleware('permissions:admin-general-inform')
                    ->name('general-inform');

                Route::view('advices', 'nAdmin.advices')
                    ->middleware('permissions:admin-view-advices')
                    ->name('advices');

                Route::get('advices/{advice}/reject', \App\Http\Livewire\Admin\Forms\RejectAdvice::class)
                    ->middleware('permissions:admin-view-advices')
                    ->name('reject-advices');

                Route::view('finance', 'nAdmin.finance')
                    ->middleware('permissions:admin-view-finance')
                    ->name('finance');

                Route::view('profile', 'nAdmin.profile')
                    ->name('profile');

                Route::view('user_notification', 'nAdmin.user_notification')
                    ->name('user_notification');

                Route::view('forecasts/public', 'nAdmin.public-forecasts')
                    ->middleware('permissions:admin-view-public-forecasts')
                    ->name('forecasts.public');

                Route::view('forecasts/technical', 'nAdmin.technical-forecasts')
                    ->middleware('permissions:admin-view-technical-forecasts')
                    ->name('forecasts.technical');


                Route::get('ai/weather', \App\Http\Livewire\Admin\ShowAiWeather::class)
                    ->name('ai-weather');



                Route::prefix('notification-settings')
                    ->group(function () {

                        Route::view('/', 'nAdmin.notification-settings')
                            ->middleware('permissions:admin-view-notification-settings')
                            ->name('notification-settings');

                        Route::get('/{code}/edit', EditNotificationSetting::class)
                            ->middleware('permissions:admin-edit-notification-settings')
                            ->name('edit-notification-setting');




                    });

                Route::prefix('users')
                    ->group(function () {

                        Route::view('/', 'nAdmin.users')
                            ->middleware('permissions:admin-view-users')
                            ->name('users');

                        Route::get('/{user}/edit', EditUser::class)
                            ->middleware('permissions:admin-edit-users')
                            ->name('edit-user');
                    });

                Route::prefix('invoices')
                    ->group(function () {

                        Route::view('not/{user}', 'nAdmin.not-invoice')
                            ->middleware('permissions:admin-view-finance')
                            ->name('show-not-invoice');

                        Route::view('{invoice}', 'nAdmin.invoice')
                            ->middleware('permissions:admin-view-finance')
                            ->name('show-invoice');
                    });

                Route::prefix('holes')
                    ->group(function () {

                        Route::view('/', 'nAdmin.holes')
                            ->middleware('permissions:admin-view-holes')
                            ->name('holes');

                        Route::get('create', AddHole::class)
                            ->middleware('permissions:admin-add-holes')
                            ->name('add-hole');

                        Route::view('{hole}', 'nAdmin.hole')
                            ->middleware('permissions:admin-edit-holes')
                            ->name('show-hole');

                        Route::view('{hole}/edit/media', 'nAdmin.hole-media')
                            ->middleware('permissions:admin-edit-holes-media')
                            ->name('edit-hole-media');

                        Route::view('{hole}/edit/sumtmps', 'nAdmin.hole-sumtemps')
                            ->middleware('permissions:admin-edit-holes-sumtemps')
                            ->name('edit-hole-sumtemps');

                        Route::get('{hole}/owners/add', AddOwner::class)
                            ->middleware('permissions:admin-add-owner')
                            ->name('add-owner');

                        Route::view('/{hole}/weather', 'nAdmin.weather')
                            ->middleware('permissions:admin-view-holes')
                            ->name('weather-hole');

                        Route::get('/{hole}/export', \App\Http\Livewire\Admin\Forms\ExportHole::class)
                            ->middleware('permissions:admin-export-hole')
                            ->name('export-hole');

                    });

                Route::prefix('requests')
                    ->group(function () {

                        Route::view('/', 'nAdmin.requests')
                            ->middleware('permissions:admin-view-requests')
                            ->name('requests');

                        Route::get('/{id}/edit', EditRequest::class)
                            ->middleware('permissions:admin-edit-requests')
                            ->name('edit-request');
                    });

                Route::prefix('groups')
                    ->group(function () {

                        Route::get('/', GroupList::class)
                            ->middleware('permissions:admin-view-groups')
                            ->name('groups');

                        Route::get('/create', AddGroup::class)
                            ->middleware('permissions:admin-view-groups')
                            ->name('add-group');

                        Route::get('/{group}/members', GroupMembersList::class)
                            ->middleware('permissions:admin-view-groups')
                            ->name('group-members');
                    });

                Route::prefix('permissions')
                    ->group(function () {

                        Route::view('/', 'nAdmin.permissions')
                            ->middleware('permissions:admin-view-permissions')
                            ->name('permissions');

                        Route::get('/{permission}/members', PermissionMembersList::class)
                            ->middleware('permissions:admin-view-permissions')
                            ->name('permission-members');
                    });

                Route::prefix('agents')
                    ->group(function () {

                        Route::view('/', 'nAdmin.agents')
                            ->middleware('permissions:admin-view-agents')
                            ->name('agents');

                        Route::get('/add', AddAgent::class)
                            ->middleware('permissions:admin-add-agent')
                            ->name('add-agent');

                        Route::get('/{agent}/edit', EditAgent::class)
                            ->middleware('permissions:admin-edit-agent')
                            ->name('edit-agent');
                    });

                Route::prefix('alerts')
                    ->group(function () {

                        Route::view('/', 'nAdmin.alerts')
                            ->middleware('permissions:admin-view-alerts')
                            ->name('alerts');
                    });

                Route::prefix('products')
                    ->group(function () {

                        Route::view('/', 'nAdmin.products')
                            ->middleware('permissions:admin-view-products')
                            ->name('products');

                        Route::get('add', AddProduct::class)
                            ->middleware('permissions:admin-add-products')
                            ->name('add-product');

                        Route::prefix('{product}')
                            ->group(function () {

                                Route::get('edit', EditProduct::class)
                                    ->middleware('permissions:admin-edit-product')
                                    ->name('edit-product');

                                Route::prefix('grow-levels')
                                    ->group(function () {

                                        Route::get('add', AddGrowLevel::class)
                                            ->middleware('permissions:admin-add-grow-level')
                                            ->name('add-grow-level');

                                        Route::view('{level}', 'nAdmin.grow-level')
                                            ->middleware('permissions:admin-show-grow-level')
                                            ->name('show-grow-level');
                                    });
                            });
                    });

                Route::prefix('apis')
                    ->group(function () {

                        Route::get('/', ShowAPIs::class)
                            ->middleware('permissions:admin-view-apis')
                            ->name('apis');

                        Route::get('add', AddAPI::class)
                            ->middleware('permissions:admin-add-api')
                            ->name('add-api');

                        Route::get('{api}/edit/holes', EditAPIHoles::class)
                            ->middleware('permissions:admin-edit-api-holes')
                            ->name('edit-api-holes');

                        Route::get('{api}/edit', EditAPI::class)
                            ->middleware('permissions:admin-edit-api')
                            ->name('edit-api');
                    });

                Route::prefix('pieces')
                    ->group(function () {

                        Route::view('/', 'nAdmin.pieces')
                            ->middleware('permissions:admin-view-pieces')
                            ->name('pieces');

                        Route::view('{piece}', 'nAdmin.piece')
                            ->middleware('permissions:admin-view-pieces')
                            ->name('show-piece');
                    });

                Route::prefix('devices')
                    ->group(function () {

                        Route::view('/', 'nAdmin.devices')
                            ->middleware('permissions:admin-view-devices')
                            ->name('devices');

                        Route::get('devices/add', AddDevice::class)
                            ->middleware('permissions:admin-add-device')
                            ->name('add-device');

                        Route::view('{device}/show', 'nAdmin.device')
                            ->middleware('permissions:admin-edit-devices')
                            ->name('show-device');
                    });

                Route::prefix('owners')
                    ->group(function () {

                        Route::view('/', 'nAdmin.owners')
                            ->middleware('permissions:admin-view-owners')
                            ->name('owners');

                        Route::view('{owner}/show', 'nAdmin.owner')
                            ->middleware('permissions:admin-view-owners')
                            ->name('show-owner');

                        Route::get('{owner}/pieces/add', AddPiece::class)
                            ->middleware('permissions:admin-add-piece-owners')
                            ->name('add-piece');
                    });

                Route::prefix('sms')
                    ->group(function () {

                        Route::view('i', 'nAdmin.i-sms')
                            ->middleware('permissions:admin-view-i-sms')
                            ->name('i-sms');

                        Route::view('o', 'nAdmin.o-sms')
                            ->middleware('permissions:admin-view-o-sms')
                            ->name('o-sms');
                    });

                Route::prefix('calls')
                    ->group(function () {

                        Route::view('o', 'nAdmin.o-calls')
                            ->middleware('permissions:admin-view-o-calls')
                            ->name('o-calls');
                    });

                Route::prefix('admins')
                    ->group(function () {

                        Route::view('/', 'nAdmin.admins')
                            ->middleware('permissions:admin-view-admins')
                            ->name('admins');

                        Route::get('add', AddAdmin::class)
                            ->middleware('permissions:admin-add-admin')
                            ->name('add-admin');

                        Route::get('{admin}/edit', EditAdmin::class)
                            ->middleware('permissions:admin-edit-admin')
                            ->name('edit-admin');
                    });

                Route::prefix('pests')
                    ->group(function () {

                        Route::view('/', 'nAdmin.pests')
                            ->middleware('permissions:admin-view-pests')
                            ->name('pests');

                        Route::get('add', AddPest::class)
                            ->middleware('permissions:admin-add-pest')
                            ->name('add-pest');

                        Route::view('{pest}', 'nAdmin.pest')
                            ->middleware('permissions:admin-view-pests')
                            ->name('show-pest');

                        Route::get('{pest}/add', AddPestProduct::class)
                            ->middleware('permissions:admin-edit-pest')
                            ->name('add-pest-product');

                        Route::get('{pest}/edit/{product}', EditPestProduct::class)
                            ->middleware('permissions:admin-edit-pest')
                            ->name('edit-pest-product');
                    });

                Route::prefix('onlinelearnings')
                    ->group(function () {

                        Route::view('/', 'nAdmin.online-learnings')
                            ->middleware('permissions:admin-view-online-learnings')
                            ->name('online-learnings');
                    });

                Route::prefix('agricultures')
                    ->group(function () {

                        Route::view('/', 'nAdmin.agriculs')
                            ->middleware('permissions:admin-view-agricultures')
                            ->name('agricultures');

                        Route::get('add', AddAgricul::class)
                            ->middleware('permissions:admin-add-agricul')
                            ->name('add-agricul');

                        Route::get('appointment', \App\Http\Livewire\Admin\Forms\AddAppointmentAgricul::class)
                            ->middleware('permissions:admin-add-agricul')
                            ->name('appointment-agricul');

                        Route::get('registration', \App\Http\Livewire\Admin\RegisterAgricul::class)
                            ->middleware('permissions:admin-registration-agricul')
                            ->name('registration-agricul');

                        Route::get('/{agricul}/edit', EditAgricul::class)
                            ->middleware('permissions:admin-edit-agricul')
                            ->name('edit-agricul');

                        Route::get('{agriculture}/edit/holes', EditAgricultureHoles::class)
                            ->middleware('permissions:admin-edit-agriculture-holes')
                            ->name('edit-agriculture-holes');

                        Route::get('{agriculture}/show/cart/agricul', \App\Http\Livewire\Admin\ShowCartAgricul::class)
                            ->name('show-cart-agricul');

                        Route::get('{owner}/show/cart/owner', \App\Http\Livewire\Admin\ShowCartOwner::class)
                            ->name('show-cart-owner');

                        Route::get('{agent}/show/cart/agent', \App\Http\Livewire\Admin\ShowCartAgent::class)
                            ->name('show-cart-agent');

                    });

                Route::prefix('conversations')
                    ->group(function () {

                        Route::view('/', 'nAdmin.conversations')
                            ->middleware('permissions:admin-view-conversations')
                            ->name('conversations');

                        Route::get('create', \App\Http\Livewire\Admin\Forms\AddConversation::class)
                            ->middleware('permissions:admin-add-conversations')
                            ->name('add-conversation');

                        Route::get('{conversation}/edit', \App\Http\Livewire\Admin\Forms\EditConversation::class)
                            ->middleware('permissions:admin-edit-conversations')
                            ->name('edit-conversation');
                    });

                Route::get('water/management/agent', \App\Http\Livewire\Admin\ShowWaterManagementAgent::class)
                    ->middleware('permissions:admin-view-water-management-agent')
                    ->name('show-water-management-agent');


                Route::view('image/content', 'nAdmin.img-content')
                    ->middleware('permissions:admin-view-ImgContent')
                    ->name('img-content');

                Route::get('weather/graphics', \App\Http\Livewire\Admin\ShowWeatherGraphics::class)
                    ->middleware('permissions:admin-view-weather-graphics')
                    ->name('weather-graphics');

                Route::prefix('question')
                    ->group(function () {


                        Route::get('/', \App\Http\Livewire\Admin\ShowQuestion::class)
                            ->middleware('permissions:admin-view-question')
                            ->name('questions');

                        Route::get('add', \App\Http\Livewire\Admin\Forms\AddQuestion::class)
                            ->middleware('permissions:admin-view-question')
                            ->name('add-question');

                        Route::get('edit', \App\Http\Livewire\Admin\Forms\EditQuestion::class)
                            ->middleware('permissions:admin-view-question')
                            ->name('edit-question');
                    });


                Route::prefix('watertest')
                    ->group(function () {


                        Route::get('/', \App\Http\Livewire\Admin\ShowWaterTests::class)
                            ->middleware('permissions:admin-view-water-test')
                            ->name('water-test');

                        Route::get('/print', \App\Http\Livewire\Admin\PrintWaterTest::class)
                            ->middleware('permissions:admin-view-water-test')
                            ->name('print-water-test');

                        Route::get('/add', \App\Http\Livewire\Admin\Forms\AddWaterTest::class)
                            ->middleware('permissions:admin-add-water-test')
                            ->name('add-water-test');

                        Route::get('/edit', \App\Http\Livewire\Admin\Forms\EditWaterTest::class)
                            ->middleware('permissions:admin-edit-water-test')
                            ->name('edit-water-test');
                    });

                Route::prefix('owner')
                    ->group(function () {

                        Route::get('/notes', \App\Http\Livewire\Admin\ShowNotesOwner::class)
                            ->middleware('permissions:admin-view-notes-owner')
                            ->name('notes-owner');

                        Route::get('/all/notes', \App\Http\Livewire\Admin\ShowNotesOwners::class)
                            ->middleware('permissions:admin-view-notes-owner')
                            ->name('show-notes-owners');


                        Route::get('note/add', \App\Http\Livewire\Admin\Forms\AddNoteOwner::class)
                            ->middleware('permissions:admin-add-note-owner')
                            ->name('add-note-owner');

                        Route::get('note/edit', \App\Http\Livewire\Admin\Forms\EditNoteOwner::class)
                            ->middleware('permissions:admin-edit-note-owner')
                            ->name('edit-note-owner');

                        Route::get('chart/waters', \App\Http\Livewire\Admin\ShowChartWaterOwners::class)
                            ->middleware('permissions:admin-view-owners')
                            ->name('chart-water-owners');
                    });

                Route::prefix('agent')
                    ->group(function () {

                        Route::get('/notes', \App\Http\Livewire\Admin\ShowNotesAgent::class)
                            ->middleware('permissions:admin-view-notes-agent')
                            ->name('notes-agent');

                        Route::get('/all/notes', \App\Http\Livewire\Admin\ShowNotesAgents::class)
                            ->middleware('permissions:admin-view-notes-agent')
                            ->name('show-notes-agents');


                        Route::get('note/add', \App\Http\Livewire\Admin\Forms\AddNoteAgent::class)
                            ->middleware('permissions:admin-add-note-agent')
                            ->name('add-note-agent');

                        Route::get('note/edit', \App\Http\Livewire\Admin\Forms\EditNoteAgent::class)
                            ->middleware('permissions:admin-edit-note-agent')
                            ->name('edit-note-agent');
                    });

                Route::prefix('agriculture')
                    ->group(function () {

                        Route::get('/notes', \App\Http\Livewire\Admin\ShowNotesAgriculture::class)
                            ->middleware('permissions:admin-view-notes-agriculture')
                            ->name('notes-agriculture');

                        Route::get('/all/notes', \App\Http\Livewire\Admin\ShowNotesAgriculs::class)
                            ->middleware('permissions:admin-view-notes-agriculture')
                            ->name('show-notes-agriculs');


                        Route::get('note/add', \App\Http\Livewire\Admin\Forms\AddNoteAgriculture::class)
                            ->middleware('permissions:admin-add-note-agriculture')
                            ->name('add-note-agriculture');

                        Route::get('note/edit', \App\Http\Livewire\Admin\Forms\EditNoteAgriculture::class)
                            ->middleware('permissions:admin-edit-note-agriculture')
                            ->name('edit-note-agriculture');
                    });

                Route::prefix('api')
                    ->group(function () {

                        Route::get('/notes', \App\Http\Livewire\Admin\ShowNotesApi::class)
//                            ->middleware('permissions:admin-view-notes-api')
                            ->name('notes-api');

                        Route::get('/all/notes', \App\Http\Livewire\Admin\ShowNotesApies::class)
//                            ->middleware('permissions:admin-view-notes-api')
                            ->name('show-notes-apies');


                        Route::get('note/add', \App\Http\Livewire\Admin\Forms\AddNoteApi::class)
//                            ->middleware('permissions:admin-add-note-api')
                            ->name('add-note-api');

                        Route::get('note/edit', \App\Http\Livewire\Admin\Forms\EditNoteApi::class)
//                            ->middleware('permissions:admin-edit-note-api')
                            ->name('edit-note-api');
                    });
                Route::prefix('devices')
                    ->group(function () {
                        Route::get('/soilmoisture', \App\Http\Livewire\Admin\ShowDevicesSoilMoisture::class)
                            ->middleware('permissions:admin-view-devices-soil-moisture')
                            ->name('devices-soil-moisture');

                        Route::get('/add/soilmoisture', \App\Http\Livewire\Admin\Forms\AddSoilMoisture::class)
                            ->middleware('permissions:admin-add-devices-soil-moisture')
                            ->name('add-soil-moisture');

                        Route::get('/support/soilmoisture', \App\Http\Livewire\Admin\ShowSupportSoilMoisture::class)
                            ->middleware('permissions:admin-view-devices-soil-moisture')
                            ->name('support-soil-moisture');

                        Route::get('/edit/soilmoisture', \App\Http\Livewire\Admin\Forms\EditSoilMoisture::class)
                            ->middleware('permissions:admin-add-devices-soil-moisture')
                            ->name('edit-soil-moisture');

                        Route::get('/controlpump', \App\Http\Livewire\Admin\ShowDevicesPumpControl::class)
                            ->middleware('permissions:admin-view-devices-control-pump')
                            ->name('devices-control-pump');

                        Route::get('/add/controlpump', \App\Http\Livewire\Admin\Forms\AddDeviceControlPump::class)
                            ->middleware('permissions:admin-add-devices-control-pump')
                            ->name('add-control-pump');

                        Route::get('/edit/controlpump', \App\Http\Livewire\Admin\Forms\EditDeviceControlPump::class)
                            ->middleware('permissions:admin-add-devices-control-pump')
                            ->name('edit-control-pump');

                        Route::get('/support/controlpump', \App\Http\Livewire\Admin\ShowSupportControlPump::class)
                            ->middleware('permissions:admin-view-devices-control-pump')
                            ->name('support-controlpump');



                        Route::get('/watering/systems', \App\Http\Livewire\Admin\ShowDevicesWateringSystems::class)
                            ->name('devices-watering-systems');

                        Route::get('/water/level', \App\Http\Livewire\Admin\ShowDevicesWaterLevel::class)
                            ->middleware('permissions:admin-view-devices-water-level')
                            ->name('devices-water-level');

                        Route::get('add/water/level', \App\Http\Livewire\Admin\Forms\AddDeviceWaterLevel::class)
                            ->middleware('permissions:admin-add-device-water-level')
                            ->name('add-device-water-level');

                        Route::get('edit/water/level', \App\Http\Livewire\Admin\Forms\EditDeviceWaterLevel::class)
                            ->middleware('permissions:admin-add-device-water-level')
                            ->name('edit-device-water-level');




                        Route::get('add/owner/water/level', \App\Http\Livewire\Admin\Forms\AddOwnerDeviceWaterLevel::class)
                            ->middleware('permissions:admin-add-device-water-level')
                            ->name('add-owner-device-water-level');

                        Route::get('owners/water/level', \App\Http\Livewire\Admin\ShowOwnersDeviceWaterLevel::class)
                            ->middleware('permissions:admin-view-devices-water-level')
                            ->name('owners-device-water-level');

                        Route::get('add/api/water/level', \App\Http\Livewire\Admin\Forms\AddApiDeviceWaterLevel::class)
                            ->middleware('permissions:admin-add-device-water-level')
                            ->name('add-api-device-water-level');

                        Route::get('apis/water/level', \App\Http\Livewire\Admin\ShowApisDeviceWaterLevel::class)
                            ->middleware('permissions:admin-view-devices-water-level')
                            ->name('apis-device-water-level');

                        Route::get('export/water/level', \App\Http\Livewire\Admin\Forms\ExportDeviceWaterLevel::class)
                            ->middleware('permissions:admin-view-devices-water-level')
                            ->name('export-device-water-level');

                        Route::get('/support/water/levels', \App\Http\Livewire\Admin\ShowSupportWaterLevels::class)
                            ->middleware('permissions:admin-view-devices-water-level')
                            ->name('support-water-levels');

                        ///gps
                        Route::get('/gps', \App\Http\Livewire\Admin\ShowDevicesGps::class)
                            ->middleware('permissions:admin-view-devices-gps')
                            ->name('devices-gps');

                        Route::get('add/gps', \App\Http\Livewire\Admin\Forms\AddGps::class)
                            ->middleware('permissions:admin-add-device-gps')
                            ->name('add-device-gps');

                        Route::get('edit/gps', \App\Http\Livewire\Admin\Forms\EditGps::class)
                            ->middleware('permissions:admin-add-device-gps')
                            ->name('edit-device-gps');

                        Route::get('/support/gps', \App\Http\Livewire\Admin\ShowSupportGps::class)
                            ->middleware('permissions:admin-support-devices-gps')
                            ->name('support-gps');

                        Route::get('/user/add/gps', \App\Http\Livewire\Admin\Forms\AddOwnerGps::class)
                            ->middleware('permissions:admin-add-user-gps')
                            ->name('add-user-gps');
                    });

                Route::get('last/holes/status', \App\Http\Livewire\Admin\ShowHolesStatus::class)
                    ->middleware('permissions:admin-view-holes-status')
                    ->name('holes-status-support');

                Route::get('exportholes/status', \App\Http\Livewire\Admin\ShowExportHoles::class)
                    ->middleware('permissions:admin-view-holes-status')
                    ->name('holes-last-status');
                Route::get('export/holes/rain', \App\Http\Livewire\Admin\ShowExportHolesRain::class)
//                    ->middleware('permissions:admin-view-holes-status')
                    ->name('export-holes-rain');

                Route::get('agriculture/climate/engine', \App\Http\Livewire\Admin\ShowAgricultureClimateEngine::class)
                    ->name('agriculture-climate-engine');

                Route::get('/members/havakav', \App\Http\Livewire\Admin\ShowMembersHavakav::class)
                    ->middleware('permissions:admin-members-havakav')
                    ->name('members-havakav');

                Route::get('/add/rain', \App\Http\Livewire\Admin\Forms\AddRain::class)
                    ->middleware('permissions:admin-add-rain')
                    ->name('add-rain');

                Route::get('/export/GDD/piece', \App\Http\Livewire\Admin\Forms\ExportGddPiece::class)
                    ->middleware('permissions:admin-view-pieces')
                    ->name('export-gdd-piece');

                Route::get('/edit/grow/level/hole', \App\Http\Livewire\Admin\Forms\EditGrowLevelHole::class)
                    ->middleware('permissions:admin-show-grow-level')
                    ->name('edit-grow-level-hole');

                Route::get('{piece}/export/etc', \App\Http\Livewire\Admin\Forms\ExportEtc::class)
                    ->middleware('permissions:admin-export-hole')
                    ->name('export-etc');

                Route::prefix('tasks/schedule/system')
                    ->group(function () {
                        Route::get('', \App\Http\Livewire\Admin\TasksScheduleSystem::class)
                            ->middleware('permissions:admin-view-tasks-schedule-system')
                            ->name('tasks-schedule-system');

                        Route::get('/add', \App\Http\Livewire\Admin\Forms\AddTasksScheduleSystem::class)
                            ->middleware('permissions:admin-view-tasks-schedule-system')
                            ->name('add-tasks-schedule-system');

                        Route::get('{task}/edit', \App\Http\Livewire\Admin\Forms\EditTasksScheduleSystem::class)
                            ->middleware('permissions:admin-view-tasks-schedule-system')
                            ->name('edit-tasks-schedule-system');

                        Route::get('{task}/add/products', \App\Http\Livewire\Admin\Forms\AddProductsTasksScheduleSystem::class)
                            ->middleware('permissions:admin-view-tasks-schedule-system')
                            ->name('add-products-tasks-schedule-system');
                    });
                Route::get('/add/data/api/{hole}/hole', \App\Http\Livewire\Admin\Forms\AddDataApiHole::class)
                    ->middleware('permissions:admin-add-data-api-hole')
                    ->name('add-data-api-hole');

                Route::get('{owner}/owner/add/date/ab', \App\Http\Livewire\Admin\Forms\AddDateAbOwner::class)
                    ->middleware('permissions:admin-add-owner')
                    ->name('add-date-ab-owner');

                Route::get('{owner}/owner/export/date/ab', \App\Http\Livewire\Admin\ShowExportDateWaterOwner::class)
                    ->middleware('permissions:admin-add-owner')
                    ->name('export-date-ab-owner');

                Route::get('{device}/edit/device/operation', \App\Http\Livewire\Admin\Forms\EditDeviceOperation::class)
                    ->middleware('permissions:admin-edit-devices')
                    ->name('edit-device-operation');

            });

    });
