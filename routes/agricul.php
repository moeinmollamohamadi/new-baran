<?php

use App\Http\Livewire\Agricul\Forms\AddAdvice;
use App\Http\Livewire\Agricul\Forms\AddConversation;
use App\Http\Livewire\Agricul\Forms\AddDrop;
use App\Http\Livewire\Agricul\Forms\AddOnlineLearning;
use App\Http\Livewire\Agricul\Forms\AddPublicForecast;
use App\Http\Livewire\Agricul\Forms\AddTechnicalForecast;
use App\Http\Livewire\Agricul\Forms\EditAdvice;
use App\Http\Livewire\Agricul\Forms\EditConversation;
use App\Http\Livewire\Agricul\Forms\EditDrop;
use App\Http\Livewire\Agricul\Forms\EditOnlineLearning;
use App\Http\Livewire\Agricul\Forms\EditPiece;
use App\Http\Livewire\Agricul\Forms\EditPublicForecast;
use App\Http\Livewire\Agricul\Forms\EditRequest;
use App\Http\Livewire\Agricul\Forms\EditTechnicalForecast;
use App\Http\Livewire\Agricul\Forms\ExportHole;
use App\Models\ProductGrowLevel;
use Illuminate\Support\Facades\Route;
use Kavoshgaran\GDD\GDD;

Route::prefix('agricul')
    ->name('nAgricul.')
    ->group(function () {

        Route::middleware('AgricultureDashboard')
            ->group(function () {

                Route::view('/', 'nAgricul.dashboard')
                    ->name('dashboard');

                Route::view('profile', 'nAgricul.profile')
                    ->name('profile');

                Route::view('user_notification', 'nAgricul.user_notification')
                    ->name('user_notification');

                Route::view('finance', 'nAgricul.finance')
                    ->name('finance');

                Route::prefix('invoices')
                    ->group(function () {

                        Route::view('{invoice}', 'nAgricul.invoice')
                            ->name('show-invoice');

                        Route::get('{invoice}/print', \App\Http\Livewire\Agricul\ShowInvoicesPrint::class)
                            ->name('show-invoice-print');
                    });

                Route::prefix('online-learnings')
                    ->group(function () {

                        Route::view('/', 'nAgricul.online-learnings')
                            ->middleware('permissions:agricul-view-online-learnings')
                            ->name('online-learnings');

                        Route::get('/create', AddOnlineLearning::class)
                            ->middleware('permissions:agricul-add-online-learnings')
                            ->name('add-online-learning');

                        Route::get('/{id}/edit', EditOnlineLearning::class)
                            ->middleware('permissions:agricul-edit-online-learnings')
                            ->name('edit-online-learning');
                    });

                Route::prefix('conversations')
                    ->group(function () {

                        Route::view('/', 'nAgricul.conversations')
                            ->middleware('permissions:agricul-view-conversations')
                            ->name('conversations');

                        Route::get('/create', AddConversation::class)
                            ->middleware('permissions:agricul-add-conversations')
                            ->name('add-conversation');

                        Route::get('/{conversation}/edit', EditConversation::class)
                            ->middleware('permissions:agricul-edit-conversations')
                            ->name('edit-conversation');
                    });

                Route::prefix('advices')
                    ->group(function () {

                        Route::view('/', 'nAgricul.advices')
                            ->middleware('permissions:agricul-view-advices')
                            ->name('advices');

                        Route::get('/create', AddAdvice::class)
                            ->middleware('permissions:agricul-add-advices')
                            ->name('add-advice');

                        Route::get('/{advice}/edit', EditAdvice::class)
                            ->middleware('permissions:agricul-edit-advices')
                            ->name('edit-advice');
                    });

                Route::prefix('drops')
                    ->group(function () {

                        Route::view('/', 'nAgricul.drops')
                            ->middleware('permissions:agricul-view-drops')
                            ->name('drops');

                        Route::get('/create', AddDrop::class)
                            ->middleware('permissions:agricul-add-drops')
                            ->name('add-drop');

                        Route::get('/{id}/edit', EditDrop::class)
                            ->middleware('permissions:agricul-edit-drops')
                            ->name('edit-drop');
                    });

                Route::prefix('requests')
                    ->group(function () {

                        Route::view('/', 'nAgricul.requests')
                            ->middleware('permissions:agricul-view-requests')
                            ->name('requests');

                        Route::get('/{id}/edit', EditRequest::class)
                            ->middleware('permissions:agricul-edit-requests')
                            ->name('edit-request');
                    });

                Route::prefix('pieces')
                    ->group(function () {

                        Route::view('/', 'nAgricul.pieces')
                            ->middleware('permissions:agricul-view-pieces')
                            ->name('pieces');

                        Route::get('/{piece}/edit', EditPiece::class)
                            ->middleware('permissions:agricul-edit-pieces')
                            ->name('edit-piece');

                        Route::get('/{piece}/export', \App\Http\Livewire\Agricul\ExportPiece::class)
                            ->middleware('permissions:agricul-edit-pieces')
                            ->name('export-piece');
                    });

                Route::prefix('holes')
                    ->group(function () {

                        Route::view('/', 'nAgricul.holes')
                            ->middleware('permissions:agricul-view-holes')
                            ->name('holes');

                        Route::view('/{hole}/weather', 'nAgricul.weather')
                            ->middleware('permissions:agricul-weather-holes')
                            ->name('weather-hole');

                        Route::get('/{hole}/export', ExportHole::class)
                            ->middleware('permissions:agricul-export-holes')
                            ->name('export-hole');

//                        Route::get('/{hole}/edit', EditPiece::class)
//                            ->middleware('permissions:agricul-edit-holes')
//                            ->name('edit-hole');
                    });

                Route::prefix('forecasts')
                    ->group(function () {

                        Route::view('public', 'nAgricul.public-forecasts')
                            ->middleware('permissions:agricul-view-public-forecasts')
                            ->name('public-forecasts');

                        Route::view('technical', 'nAgricul.technical-forecasts')
                            ->middleware('permissions:agricul-view-technical-forecasts')
                            ->name('technical-forecasts');

                        Route::get('public/create', AddPublicForecast::class)
                            ->middleware('permissions:agricul-add-public-forecasts')
                            ->name('add-public-forecast');

                        Route::get('technical/create', AddTechnicalForecast::class)
                            ->middleware('permissions:agricul-add-technical-forecasts')
                            ->name('add-technical-forecast');

                        Route::get('public/{id}/edit', EditPublicForecast::class)
                            ->middleware('permissions:agricul-edit-public-forecasts')
                            ->name('edit-public-forecast');

                        Route::get('technical/{id}/edit', EditTechnicalForecast::class)
                            ->middleware('permissions:agricul-edit-technical-forecasts')
                            ->name('edit-technical-forecast');
                    });

                Route::view('/maps', 'nAgricul.maps')
                    ->name('map-agricul');

                Route::view('/id-card', 'nAgricul.id-card')
                    ->name('id-card');

                Route::get('/textualcontent', \App\Http\Livewire\Agricul\ShowTextualContent::class)
                    ->middleware('permissions:agricul-view-TextualContent')
                    ->name('textual-content');
            });


        /////برای تغییر مرحله رشد تمام باغات
        Route::get('change/level/{id}/{text}',function ($id,$text){


            $pieces=\App\Models\Piece::query()
                ->orderBy('id','desc')
                ->where('hole_id', $id)
                ->get();

            foreach ($pieces as $piece){

                $level=ProductGrowLevel::query()
                    ->where('product_id', $piece->product_id)
                    ->where('title', $text)
                    ->first();

                if ($level){
                    $sum_gdd = ProductGrowLevel::query()->find($level->id)['sum_gdd'] ?? 0;
//                    $piece->update([
//                        'gdd_date' => now(),
//                    ]);

                    if ($sum_gdd){

                        $piece->update([
                            'sum_gdd' => $sum_gdd + 0.0001,
                            'gdd_date' => now(),
                        ]);

                        GDD::updateQuietly($piece);

                    }

                }

            }

            $title='<h1 class="text-center font-bold text-lg">';
            $title.='مرحله رشد ایستگاه های زیر با موفقیت به مرحله ی ';
            $title.=$text;
            $title.=' تغییریافت ';
            $title.='</h1>' ;
            $title.='<br/><ul>';
            foreach ($pieces->pluck('Name') as $es){
                $title.='<li class="text-green-600">';
                $title.=$es;
                $title.='</li>';

            }
            $title.='</ul>';

            return $title;
        });

        /////برای تغییر مرحله رشد تمام باغات
        Route::get('change2/level/{id}/{text}',function ($id,$text){

            $pieces=\App\Models\Piece::query()
                ->orderBy('id','desc')
                ->where('hole_id', $id)
                ->get();

            foreach ($pieces as $piece){

                $level=ProductGrowLevel::query()
                    ->where('product_id', $piece->product_id)
                    ->where('title', $text)
                    ->first();

                if ($level){
                    $sum_gdd = ProductGrowLevel::query()->find($level->id)['sum_gdd'] ?? 0;

                    if ($sum_gdd){

                        $piece->update([
                            'sum_gdd' => $sum_gdd + 0.0001,
                            'gdd_date' => \Hekmatinasser\Verta\Verta::parse('1405/01/01')->DateTime()->format('Y-m-d H:i:s'),
                        ]);

                        GDD::updateQuietly($piece);

                    }

                }

            }

            $title='<h1 class="text-center font-bold text-lg">';
            $title.='مرحله رشد ایستگاه های زیر با موفقیت به مرحله ی ';
            $title.=$text;
            $title.=' تغییریافت ';
            $title.='</h1>' ;
            $title.='<br/><ul>';
            foreach ($pieces->pluck('Name') as $es){
                $title.='<li class="text-green-600">';
                $title.=$es;
                $title.='</li>';

            }
            $title.='</ul>';

            return $title;
        });

    });
