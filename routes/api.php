<?php

use App\Http\Controllers\Api\BankManController;
use App\Http\Controllers\Api\BaranController;
use App\Http\Controllers\Api\BimeController;
use App\Http\Controllers\Api\CallController;
use App\Http\Controllers\Api\HavakavController;
use App\Http\Controllers\Api\LumenEventController;
use App\Http\Controllers\Api\LumenSmsCliController;
use App\Models\Config;
use App\Models\DataLight;
use App\Models\HoleWindDirection;
use App\Models\Piece;
use App\Models\TrackCommands;
use App\Models\WaterLevelCommands;
use App\tbasoft\ApiCompany;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Kavoshgaran\Services\PestService;
use App\Http\Controllers\Api\TelegramBot;
use Hekmatinasser\Verta\Verta;
use Carbon\Carbon;
use \App\Http\Controllers\Api\PhoneSms;

Route::get('test', function () {

    $piece = Piece::first();
//    $pest = Pest::first();

    return PestService::getPossibilities($piece);
});
Route::get('/Cache/flush', function () {

    \Illuminate\Support\Facades\Cache::flush();
    return 'Cache flush ';
});

Route::get('notifications/initial/settings/by/command/of/lord/metif12', function () {

    Artisan::call('initial:setting-notifications');

    return 'done.';
});

Route::get('authorization/reset/permissions/by/command/of/lord/metif12', function () {

    Artisan::call('authorization:reset-permissions');

    return 'done.';
});

Route::get('authorization/set/doctor/full/admin/by/command/of/lord/metif12', function () {

    Artisan::call('authorization:set-admin', ['mobile' => '09133922491']);
    Artisan::call('authorization:set-admin', ['mobile' => '09140041352']);
    Artisan::call('authorization:set-admin', ['mobile' => '09217809498']);

    return 'done.';
});

Route::any('test/lu',function (){

    $hole=\App\Models\Hole::query()->first();
    $key=Config::query()->where('key', 'token')->value('value');

//    $client = new Client();
//    $url = 'http://127.0.0.1:8000/api/lumen/v1/events/publish/send/sms/HelloWorld';
//    $response = $client->request('GET', $url, [
//        'timeout' => 50, // زمان انتظار در ثانیه
//    ]);
//    ; SMS_SEND=false
//    ; MAKE_CALL=false
//    ; SEND_PUSH=false
//    ; SMS_TO_DATABASE=false
//    ; SMS_TO_LOG=true
//    ; CALL_TO_LOG=true
//    ; PUSH_TO_LOG=true

    dd($key) ;

});
// lumen
Route::prefix('lumen/v1')
    //->middleware('lumen')
    ->group(function () {
        Route::prefix('events/publish/')
            ->group(function () {
                Route::any('{key}/{mobile}/{text}/send/sms', [LumenEventController::class, 'sendSMS']);
                ////checked
                Route::any('{key}/{hole_id}/battery/charge/min', [LumenEventController::class, 'minBatteryCharge']);
                Route::any('{key}/{hole_id}/wind/max', [LumenEventController::class, 'maxWind']);
                Route::any('{key}/{hole_id}/wind/direction/changed', [LumenEventController::class, 'ChangeDirectionWind']);
                Route::any('{key}/{hole_id}/temp/max/{temp}', [LumenEventController::class, 'maxTemp']);
                Route::any('{key}/{hole_id}/temp/under_zero', [LumenEventController::class, 'underZeroTemp']);
                Route::any('{key}/{hole_id}/temp/between_zero_and_seven/{temp}', [LumenEventController::class, 'BetWeen0to7Temp']);
                Route::any('{key}/{hole_id}/rotobat/max/{rotobat}', [LumenEventController::class, 'maxRotobat']);
                Route::any('{key}/{hole_id}/pressure/max/{pressure}', [LumenEventController::class, 'maxPressure']);
                Route::any('{key}/{hole_id}/light/max/{light}', [LumenEventController::class, 'maxLight']);
                Route::any('{key}/{hole_id}/rain/begin/{started_at}', [LumenEventController::class, 'rainBegin']);
                Route::any('{key}/{hole_id}/rain/end/{started_at}/{finished_at}/{mm}', [LumenEventController::class, 'rainEnd']);
                Route::any('{key}/{hole_id}/radiation/max/{radiation}', [LumenEventController::class, 'maxRadiation']);
                Route::any('{key}/{hole_id}/ac/off', [LumenEventController::class, 'acOff']);
                Route::any('{key}/{hole_id}/ac/on', [LumenEventController::class, 'acOn']);

                Route::any('{key}/{hole_id}/{dev_id}/soil/humidity/min/{rotobat}', [LumenEventController::class, 'minSoilHumidity']);
                Route::any('{key}/{hole_id}/{dev_id}/soil/temp/under_zero/{temp}', [LumenEventController::class, 'underZeroTempSoil']);
                Route::any('{key}/{hole_id}/{dev_id}/low/waterlevel', [LumenEventController::class, 'lowWaterLevel']);
                Route::any('{key}/{hole_id}/{dev_id}/low/waterlevel', [LumenEventController::class, 'lowWaterLevel']);
                Route::any('{key}/{hole_id}/{dev_id}/full/waterlevel', [LumenEventController::class, 'FullWaterLevel']);

                ///pump
                Route::any('{key}/{hole_id}/pump/off', [LumenEventController::class, 'pompOff']);
                Route::any('{key}/{hole_id}/pump/on', [LumenEventController::class, 'pompOn']);
                Route::any('{key}/{hole_id}/pump/ac/off', [LumenEventController::class, 'acpompOff']);
                Route::any('{key}/{hole_id}/pump/ac/on', [LumenEventController::class, 'acpompOn']);
                Route::any('{key}/{hole_id}/pomp/ac/swing', [LumenEventController::class, 'acPompSwing']);
                Route::any('{key}/{hole_id}/pump/battery/charge/min', [LumenEventController::class, 'minBatteryChargePump']);
                /////endpump
                Route::any('{key}/{hole_id}/entry/unauthorized', [LumenEventController::class, 'unauthorizedEntry']);
                Route::any('{key}/{hole_id}/sim/credit/min/{remain}', [LumenEventController::class, 'minSimCredit']);


//                Route::any('ac/swing', [LumenEventController::class, 'acSwing']);
                Route::any('{key}/{hole_id}/repair/off', [LumenEventController::class, 'repairOff']);
                Route::any('{key}/{hole_id}/repair/on', [LumenEventController::class, 'repairOn']);
            });

        Route::prefix('sms/{key}/{mobile}')
            ->group(function () {
                Route::any('help', [LumenSmsCliController::class, 'help']);
                Route::any('alert/off/all', [LumenSmsCliController::class, 'offAllAlert']);
                Route::any('alert/on/all', [LumenSmsCliController::class, 'onAllAlert']);
                Route::any('piece', [LumenSmsCliController::class, 'piece']);
                Route::any('water', [LumenSmsCliController::class, 'water']);
                Route::any('weather', [LumenSmsCliController::class, 'weather']);
                Route::any('pump', [LumenSmsCliController::class, 'pump']);
            });
    });

// baran
Route::post('/Electricity/Ticket/Create', [BaranController::class, 'createElectricityTicket']);
Route::prefix('baran/v1/{key}')
    ->group(function () {
        Route::any('pieces/{piece}', [BaranController::class, 'piece']);
    });

// bime
Route::prefix('bime')
    ->group(function () {

        Route::prefix('v1')
            ->group(function () {
                Route::any('states', [BimeController::class, 'states']);
                Route::any('townships', [BimeController::class, 'townships']);
                Route::any('holes', [BimeController::class, 'holes']);
                Route::any('holes/{hole}/{date}', [BimeController::class, 'date']);
                Route::any('holes/{hole}', [BimeController::class, 'hole']);
                Route::any('holes/{hole}/township', [BimeController::class, 'holeTownships']);
                Route::any('pieces/{hole}', [BimeController::class, 'pieces']);
                Route::any('owners/{hole}', [BimeController::class, 'owners']);
                Route::any('temp/{hole}/{date}', [BimeController::class, 'temp']);
                Route::any('wind/{hole}/{date}', [BimeController::class, 'wind']);
                Route::any('rotobat/{hole}/{date}', [BimeController::class, 'rotobat']);
            });
    });

//townships/47/stations
// bankeman
Route::prefix('bankeman/v1')
    ->group(function () {
        Route::any('states', [BankManController::class, 'states']);
        Route::any('states/{state}', [BankManController::class, 'townships']);
        Route::any('townships/{township}/stations', [BankManController::class, 'townshipStations']);//skip&limit
        Route::any('stations/{uid}', [BankManController::class, 'station']);
        Route::any('stations/{uid}/all', [BankManController::class, 'all']);
        Route::any('stations/{uid}/params', [BankManController::class, 'params']);
        Route::any('stations/{uid}/forecast', [BankManController::class, 'forecast']);

    });

// api company
Route::any('hole/{key}/{Baze}', function ($key, $Baze) {

    return response()->json(ApiCompany::ShowDataApi($key, $Baze), 200);
});

Route::any('hole2/{key}/{Baze}', function ($key, $Baze) {
    return response()->json(ApiCompany::ShowDataForApi($key, $Baze), 200);
});

Route::any('holeslist/{key}', function ($key) {
    return response()->json(ApiCompany::GetHole($key), 200);
});

Route::any('pieces/{key}/{hole_id}', function ($key,$hole_id) {
    return response()->json(ApiCompany::GetPieces($key,$hole_id), 200);
});

Route::any('hole/exportlimited/{key}/{Baze}', function ($key, $Baze) {

    $data = json_decode(ApiCompany::ApiLimited($key, $Baze));

    return response()->json($data, 200);
});

// telephone 1861
Route::any('/call/{key}', [CallController::class, 'index']);

// havakav
Route::prefix('havakav/v1/{key}')
    ->group(function () {
        Route::any("township/{township}/holes", [HavakavController::class, 'townshipHoles']);
        Route::any("holes", [HavakavController::class, 'holes']);
        Route::any("holes/{hole_id}", [HavakavController::class, 'hole']);
        Route::any("st1/{hole}", [HavakavController::class, 'st1']);
        Route::any("educations", [HavakavController::class, 'educations']);
    });


// water division
Route::prefix('waterdivision/{key}')
    ->group(function () {
        Route::any("holes", [HavakavController::class, 'GetHoles']);
    });

// api map
Route::prefix('holes/{key}')
    ->group(function () {
        Route::any("/map", [HavakavController::class, 'GetLocationHoles']);
        Route::any("/niyazsarmayi", [HavakavController::class, 'GetNiyazsarmayiHoles']);
    });
// api telegram bot
Route::post('/telegram/bot', [TelegramBot::class, 'Bot']);
Route::post('/telegram/get-owner', [TelegramBot::class, 'getFarmerByPhone']);
Route::post('/telegram/get-hole', [TelegramBot::class, 'getHole']);
Route::post('/telegram/weather-next', [TelegramBot::class, 'WeatherNext']);
Route::post('/telegram/weather-last', [TelegramBot::class, 'WeatherLast']);
Route::post('/telegram/weather-now', [TelegramBot::class, 'WeatherNow']);
Route::post('/telegram/pump-control', [TelegramBot::class, 'pumpControl']);
Route::post('/telegram/irrigation/hole', [TelegramBot::class, 'Irrigation']);
Route::post('/telegram/garden', [TelegramBot::class, 'Garden']);

Route::get('/kavoshgaran/{key}/{start}/{end}/{hole_id}', function ($key,$start, $end, $hole_id) {
    if (request('key', '') !== 'ps5a57h@ni589TTu3@vi4cr@uuiij@f77nrtsi@') abort(403, 'Wrong Api Key');
    try {
        // 🟢 تاریخ‌های شمسی ورودی کاربر → تبدیل به Carbon
        $startCarbon = Carbon::instance(Verta::parse($start)->datetime());
        $endCarbon   = Carbon::instance(Verta::parse($end)->datetime());

        // 🟢 بررسی اختلاف ماه‌ها
        $diffInMonths = $startCarbon->diffInMonths($endCarbon);
        if ($diffInMonths > 1) {
            return response()->json([
                'valid'   => false,
                'message' => '❌ فاصله تاریخ‌ها بیشتر از یک ماه است.'
            ]);
        }

        // 🟢 گرفتن لیست دماها بین این بازه
        $temps = \App\Models\HoleTemp::query()
            ->where('hid', $hole_id)
            ->orderBy('id')
            ->select('temp', 'Date', 'Time')
            ->whereDate('Date', '>=', $startCarbon->toDateString())
            ->whereDate('Date', '<=', $endCarbon->toDateString())
            ->get();
        // 🟢 گرفتن لیست رطوبت ها بین این بازه
        $rotobats = \App\Models\HoleRotobat::query()
            ->where('hid', $hole_id)
            ->orderBy('id')
            ->select('rotobat', 'Date', 'Time')
            ->whereDate('Date', '>=', $startCarbon->toDateString())
            ->whereDate('Date', '<=', $endCarbon->toDateString())
            ->get();
        // 🟢 گرفتن لیست سرعت باد ها بین این بازه
        $winds = \App\Models\HoleWind::query()
            ->where('hid', $hole_id)
            ->orderBy('id')
            ->select('windspeed', 'Date', 'Time')
            ->whereDate('Date', '>=', $startCarbon->toDateString())
            ->whereDate('Date', '<=', $endCarbon->toDateString())
            ->get();
        $rains = \App\Models\HoleRain::query()
                ->where('hole_id', $hole_id)
                ->select('amount_rain', 'created_at')
                ->where('start_rain', '>=', $startCarbon->format('Y-m-d H:i'))
                ->where('end_rain', '<=', $endCarbon->format('Y-m-d H:i'))
                ->get();
            $wind_directions = HoleWindDirection::query()
                ->orderBy('id')
                ->select('value', 'created_at')
                ->where('hole_id', $hole_id)
                ->whereBetween('created_at',[$startCarbon->format('Y-m-d H:i'), $endCarbon->format('Y-m-d H:i')])
                ->get();

            $lights = DataLight::query()
                ->orderBy('id')
                ->select('value', 'created_at')
                ->where('hole_id', $hole_id)
                ->whereBetween('created_at',[$startCarbon->format('Y-m-d H:i'), $endCarbon->format('Y-m-d H:i')])
                ->get();

        $hole=\App\Models\Hole::query()->find($hole_id);

        // 🟢 برگرداندن خروجی JSON
        return response()->json([
            'valid'      => true,
            'message'    => '✅ فاصله تاریخ‌ها مجاز است.',
            'hole_id'    => $hole_id,
            'hole_name'    =>$hole? $hole->Name:'--',
            'start_date' => $start,
            'end_date'   => $end,
            'diff_days'  => $startCarbon->diffInDays($endCarbon),
            'temps'      => $temps,
            'winds'      => $winds,
            'wind_directions'      => $wind_directions,
            'lights'      => $lights,
            'rotobats'      => $rotobats,
            'rains'      => $rains,
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'valid'   => false,
            'message' => '⚠️ لطفاً تاریخ شمسی معتبر وارد کنید. (فرمت: YYYY-MM-DD)',
            'error'   => $e->getMessage()
        ], 400);
    }
});

// havakav
Route::prefix('phone/v1/{key}')
    ->group(function () {
        Route::any("water", [PhoneSms::class, 'Irrigation']);
        Route::any("pumpcontrol", [PhoneSms::class, 'pumpControl']);
        Route::any("garden", [PhoneSms::class, 'Garden']);
        Route::any("weather", [PhoneSms::class, 'WeatherNow']);
    });

// waterlevel
Route::any('/startup/wl', function () {

    $command = null;
    $commandquery = \App\Models\WaterLevelConfigs::query()->first();

    if (isset($commandquery)) {

        if ($commandquery->updated_at->diffInSeconds(Carbon::now()) <= 300) {
            $command = $commandquery->lasted_command;
        }
    }

    return $command;
});
// controlpump
Route::any('/startup/setid', function () {

    $command = null;
    $commandquery = \App\Models\ControlpumpConfiges::query()->first();

    if (isset($commandquery)) {

        if ($commandquery->updated_at->diffInSeconds(Carbon::now()) <= 300) {
            $command = $commandquery->lasted_command;
        }
    }

    return $command;
});
// soilmoisture
Route::any('/startup/hm', function () {

    $command = null;
    $commandquery = \App\Models\SoilMoistureConfigs::query()->first();

    if (isset($commandquery)) {

        if ($commandquery->updated_at->diffInSeconds(Carbon::now()) <= 300) {
            $command = $commandquery->lasted_command;
        }
    }

    return $command;
});
// data loger
Route::any('/startup/sf', function () {

    $command = null;
    $commandquery = \App\Models\DeviceLogerConfigs::query()->first();

    if (isset($commandquery)) {

        if ($commandquery->updated_at->diffInSeconds(Carbon::now()) <= 300) {
            $command = $commandquery->lasted_command;
        }
    }

    return $command;
});

Route::any('/waterlevel/{mobile}/lastedcommands', function () {

    $command = null;
    $commandquery = WaterLevelCommands::query()->orderBy('id','desc')->first();

    if ($commandquery) {
        // بررسی اختلاف زمانی
        if ($commandquery->updated_at->diffInSeconds(Carbon::now()) <= 300) {
            $command = $commandquery->lasted_command;
        }
    }

    return $command;
});

Route::any('/startup/NTP', function () {

    $str = 't&d:' . now()->format('H:i:s') . '*' . \verta()->format('y/m/d') . '*sf';
    return $str;
});

