<?php

namespace App\Http\Controllers\Api;

use App\CodeBase\Repositories\Giah\DailyAverageETC;
use App\Http\Controllers\Controller;
use App\Jobs\SendConfig;
use App\Models\DailyAverageETCHistory;
use App\Models\Hole;
use App\Models\HoleRain;
use App\Models\HoleRotobat;
use App\Models\HoleTemp;
use App\Models\HoleWind;
use App\Models\OnlineLearning;
use App\Models\Owner;
use App\Models\Piece;
use App\Repository\TempRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Kavoshgaran\Session\SessionManager;
use function PHPUnit\Framework\isNull;


class HavakavController extends Controller
{

    const APIKEY = 'bs5aih@niu3@vyi4cr@iiuisj@fnrtsi@2323';

    public function holes($key)
    {
        $this->validateAPIKey();

        $columns = [

            'id',
            'Name',
            'LastTemp',
            'LastRotobat',
            'LastWindSpeed',
            'gif_file_id',
            'gif_text',
            'updated_at',
            'township_id',
        ];


        $holes = Hole::query()
            ->select($columns)
            ->where('havakav', 1)
            ->whereNotNull('township_id')
            ->get()
            ->map(function ($hole) {

                return [
                    'gif' => $hole->gif_url ?? null,
                    'gif_text' => $hole->gif_text ?? null,
                    'id' => $hole->id,
                    'name' => $hole->Name,
                    'township_id' => $hole->township_id,
                    'updated_at' => $hole->updated_at,
                    'last_temp' => $hole->LastTemp,
                    'last_wind_speed' => $hole->LastWindSpeed,
                    'last_rotobat' => $hole->LastRotobat,
                    'last_pressure' => $hole->GetLastPressureValue(),
                    'last_light' => $hole->GetLastLightValue(),

                ];
            });

        return response()->json([
            'holes' => $holes
        ], 200);
    }

    public function validateAPIKey()
    {
        if (request('key', '') !== self::APIKEY) abort(403, 'Wrong Api Key');
    }

    public function townshipHoles($key, Request $request)
    {
        $this->validateAPIKey();

        $columns = [

            'id',
            'Name',
            'LastTemp',
            'LastRotobat',
            'LastWindSpeed',
            'gif_file_id',
            'gif_text',
            'updated_at',
            'township_id',
        ];

        $holes = Hole::query()
            ->select($columns)
            ->where('havakav', 1)
            ->where('township_id', $request->township)
            ->get()
            ->map(function ($hole) {

                return [
                    'gif' => $hole->gif_url ?? null,
                    'gif_text' => $hole->gif_text ?? null,
                    'id' => $hole->id,
                    'name' => $hole->Name,
                    'township_id' => $hole->township_id,
                    'updated_at' => $hole->updated_at,
                    'last_temp' => $hole->LastTemp,
                    'last_wind_speed' => $hole->LastWindSpeed,
                    'last_rotobat' => $hole->LastRotobat,
                    'last_pressure' => $hole->GetLastPressureValue(),
                    'last_light' => $hole->GetLastLightValue(),

                ];
            });

        return response()->json([
            'holes' => $holes
        ], 200);
    }

    public function hole($key, $hole_id, Request $request)
    {
        $this->validateAPIKey(); // اگه توش از key استفاده می‌کنی، از $request بگیر

        $hole = Hole::find($hole_id);

        if (!$hole) {
            return response()->json(['error' => 'Hole not found'], 404);
        }

        $now=now()->toDateTimeImmutable();
        $current= $hole->ForecastCurrent_weatherApi($now);
        $dailyForecast=$hole->ForecastDaily_weatherApi($now);
        $hourlyForecast=$hole->ForecastHourly_weatherApi($now);


        $rain= \App\Repository\TempRepository::GetSumRainToday($hole->id);
        return response()->json([
            'hole' => [
                'gif' => $hole->gif_url ?? null,
                'gif_text' => $hole->gif_text ?? null,
                'gif_name' => $hole->GetNameGif() ?? null,
                'voice_address' => $hole->getvoiceUrlAttribute() ?? null,
                'id' => $hole->id,
                'name' => $hole->Name,
                'township_id' => $hole->township_id,
                'updated_at' => $hole->getLastTempDateTimeString()??'',
                'last_temp' => ltrim($hole->LastTemp, '+'),
                'last_pressure' => $hole->GetLastPressureValue(),
                'last_light' => $hole->GetLastLightValue(),
                'last_wind_degrees' => $hole->GetLastWindDegreesValue(),
                'last_wind_speed' => round($hole->LastWindSpeed,1),
                'last_rotobat' =>round( $hole->LastRotobat,1),
                'sum_rain_today' =>round($rain,1),
                'sum_rain' =>round(\App\Repository\TempRepository::GetSumRain($hole->id),1) ,
                'max_temp' => DB::table('holetemps')->where("hid", $hole->id)->whereDate('Date', date('Y-m-d'))->max('temp'),
                'min_temp' => DB::table('holetemps')->where("hid", $hole->id)->whereDate('Date', date('Y-m-d'))->min('temp'),
            ],

            'forecast' => [
                'current' => $current,
                'daily' => $dailyForecast,
                'hourly' => $hourlyForecast,
            ]
        ], 200);
    }

    public function st1($key, Hole $hole)
    {
        return cache()->remember("havakav_stl_lock:${hole['id']}", 30 * 60, function () use ($hole) {

            SendConfig::dispatch($hole['HoleMobile'], 'st1?-sf', $hole->id, 'new', auth()->id());

            return response("ok");
        });
    }

    public function educations($key)
    {
        $this->validateAPIKey();

        $onlineLearnings = OnlineLearning::query()
            ->whereNotNull('accepted_at')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($onlineLearnings) {
                $content = [];
                foreach ($onlineLearnings['content'] ?? [] as $i => $c) {
                    $content[$i]['type'] = $c['type'];
                    if ($c['type'] == 'text') {
                        $content[$i]['text'] = $c['text'];
                        $content[$i]['bold'] = $c['bold'];
                        $content[$i]['align'] = $c['align'];
                    } elseif ($c['type'] == 'image') {
                        $content[$i]['align'] = $c['align'];
                        $content[$i]['image'] = \App\Models\File::getFileUrl($c['image']);
                    } elseif ($c['type'] == 'video') {
                        $content[$i]['align'] = $c['align'];
                        $content[$i]['video'] = \App\Models\File::getFileUrl($c['video']);
                    }
                }
                return [
                    'id' => $onlineLearnings->id ?? null,
                    'title' => $onlineLearnings->title ?? null,
                    'content' => $content ?? null,
                    'agricul' =>$onlineLearnings->agricul? $onlineLearnings->agricul->Name . ' ' . $onlineLearnings->agricul->Lname:' ',
                    'created_at' => $onlineLearnings->created_at,
                    'updated_at' => $onlineLearnings->updated_at,
                ];
            });


        return $onlineLearnings;
    }

    public function GetHoles($key)
    {


        $this->validateAPIKey();

        $columns = [];

        $hole = Hole::query()
            ->find(2172);
//            ->whereNotNull('township_id')
//            ->orderBy('updated_at','desc')
//            ->take(3)
//            ->first();

//        foreach ($holes as $hole) {

//            foreach ($hole->owners as $hole->owner) {
        $pieces = Piece::query()
            ->where('owner_id', 141)
//                    ->where('owner_id', 428)
            ->get();

        $HourSum = Owner::query()->find(141)->HourSum;
        $owner = Owner::query()->find(141);
        $sumrain = \App\Repository\TempRepository::GetSumRain($hole->id);

        $column = [
            'hole_id' => $hole->id ?? null,
            'owner_id' => 428 ?? null,
            'count_pieces' => $pieces->count() ?? null,

            'sumrain' => $sumrain ?? null,
            'hoursum' => $HourSum ?? null,
            'volume_water' => ($HourSum * $hole->AbdehiParvaneh * 60 * 60) / 1000 ?? 0,
            'water_salinity' => $hole->Quality ?? null,
        ];

        foreach ($pieces as $piece) {

            $etc = DailyAverageETCHistory::query()
                ->where('piece_id', $piece->id)
                ->whereDate('created_at', date('Y-m-d'))
                ->value('etc');

            if (!$etc) {

                $piece_id = $piece->id;
                $hole_id = $hole->id;

                // use closure syntax instead of making jobs

                $this->dispatch(function () use ($piece_id, $hole_id) {

                    $etc = DailyAverageETC::etc($piece_id, $hole_id, date('Y-m-d'));

                    if ($etc) DailyAverageETCHistory::query()
                        ->create([
                            'etc' => $etc,
                            'piece_id' => $piece_id,
                            'created_at' => date('Y-m-d'),
                        ]);
                });
            }

            if (!$piece->soil_name)
                $soil_name = $piece->SoilName();
            else
                $soil_name = $piece->soil_name;

            $level_grow = null;
            if ($piece->level) {
                if ($piece->level->GetState() != 'ثبت نشده')
                    $level_grow = $piece->level->GetState();
            }


            $piece_arry = [
                'area' => $piece->area ?? null,
                'last_ab_at' => $owner->DateAbGhabli ?? null,
                'piece_id' => $piece->id ?? null,
                'piece_name' => $piece->Name ?? null,
                'level_grow' => $level_grow ?? 'مرحله پایانی',
                'level_grow_day' => $piece->GrowLevelDay(),
                'water_required_product' => $piece->product->estimated_liter_for_kg ?? 2000,
                'soil_name' => $soil_name ?? 'شنی',
                'tree_old' => $piece->tree_old ?? 25,
                'Etc_daily' => round($etc, 1) ?? 0.2,
            ];

            array_push($column, $piece_arry);

        }
        array_push($columns, $column);

//            }

//        };

        return response()->json([
            'holes' => $columns
        ], 200);
    }
//    public function GetLocationHoles($key)
//    {
//
//        $this->validateAPIKey();
//
//        $holes = Hole::query()
//            ->where('havakav', 1)
//            ->get()
//            ->map(function ($hole) {
//
//                $temps = \App\Models\HoleTemp::query()
//                    ->where('hid', $hole->id)
//                    ->where('Date', '>=', date('Y-m-d', verta()->subHours(24)->timestamp)) // تاریخ بزرگتر از 24 ساعت قبل
//                    ->where(function ($query) {
//                        $query->where(function ($subQuery) {
//                            // تاریخ و زمان بین حالا و 24 ساعت گذشته
//                            $subQuery->whereDate('Date', '=', date('Y-m-d', verta()->subHours(24)->timestamp))
//                                ->whereTime('Time', '>=', verta()->subHours(24)->format('H:i:s'));
//                        })->orWhere(function ($subQuery) {
//                            // دماهای امروز تا لحظه حالا
//                            $subQuery->whereDate('Date', '=', date('Y-m-d'))
//                                ->whereTime('Time', '<=', date('H:i:s'));
//                        });
//                    })
//                    ->get();
//
//                $rotobats = \App\Models\HoleRotobat::query()
//                    ->where('hid', $hole->id)
//                    ->where('Date', '>=', date('Y-m-d', verta()->subHours(24)->timestamp)) // تاریخ بزرگتر از 24 ساعت قبل
//                    ->where(function ($query) {
//                        $query->where(function ($subQuery) {
//                            // تاریخ و زمان بین حالا و 24 ساعت گذشته
//                            $subQuery->whereDate('Date', '=', date('Y-m-d', verta()->subHours(24)->timestamp))
//                                ->whereTime('Time', '>=', verta()->subHours(24)->format('H:i:s'));
//                        })->orWhere(function ($subQuery) {
//                            // دماهای امروز تا لحظه حالا
//                            $subQuery->whereDate('Date', '=', date('Y-m-d'))
//                                ->whereTime('Time', '<=', date('H:i:s'));
//                        });
//                    })
//                    ->get();
//
//
//                $winds = \App\Models\HoleWind::query()
//                    ->where('hid', $hole->id)
//                    ->where('Date', '>=', date('Y-m-d', verta()->subHours(24)->timestamp)) // تاریخ بزرگتر از 24 ساعت قبل
//                    ->where(function ($query) {
//                        $query->where(function ($subQuery) {
//                            // تاریخ و زمان بین حالا و 24 ساعت گذشته
//                            $subQuery->whereDate('Date', '=', date('Y-m-d', verta()->subHours(24)->timestamp))
//                                ->whereTime('Time', '>=', verta()->subHours(24)->format('H:i:s'));
//                        })->orWhere(function ($subQuery) {
//                            // دماهای امروز تا لحظه حالا
//                            $subQuery->whereDate('Date', '=', date('Y-m-d'))
//                                ->whereTime('Time', '<=', date('H:i:s'));
//                        });
//                    })
//                    ->get();
//
//
//                $rains = \App\Models\HoleRain::query()
//                    ->where('hole_id', $hole->id)
//                    ->where('start_rain', '>=', date('Y-m-d H:i', verta()->subHours(24)->timestamp)) // تاریخ بزرگتر از 24 ساعت قبل
//                    ->where('end_rain', '<=', date('Y-m-d H:i')) // تاریخ بزرگتر از 24 ساعت قبل
//                    ->get();
//
//
//
//                if (count($temps)||count($rotobats)||count($winds)||count($rains)){
//                    // ایجاد آرایه برای ذخیره میانگین دماها بر اساس تاریخ و ساعت
//                    $dateHourTemps = [];
//                    $dateHourrotobat = [];
//                    $dateHourwind = [];
//                    $dateHourrain = [];
//
//                    // گروهبندی دماها بر اساس تاریخ و ساعت
//                    foreach ($temps as $temp) {
//                        $date = verta(date('Y-m-d', strtotime($temp->Date)))->format('Y-m-d'); // استخراج تاریخ
//                        $hour = date('H', strtotime($temp->Time)); // استخراج ساعت
//
//                        // بررسی و ایجاد آرایه برای تاریخ و ساعت در صورت عدم وجود
//                        if (!isset($dateHourTemps[$date][$hour])) {
//                            $dateHourTemps[$date][$hour] = [];
//                        }
//                        $dateHourTemps[$date][$hour][] = $temp->temp; // ذخیره دما در تاریخ-ساعت مربوطه
//                    }
//
//                    // گروهبندی دماها بر اساس تاریخ و ساعت
//                    foreach ($rotobats as $rotobat) {
//                        $date2 = verta(date('Y-m-d', strtotime($rotobat->Date)))->format('Y-m-d'); // استخراج تاریخ
//                        $hour2 = date('H', strtotime($rotobat->Time)); // استخراج ساعت
//
//                        // بررسی و ایجاد آرایه برای تاریخ و ساعت در صورت عدم وجود
//                        if (!isset($dateHourrotobat[$date2][$hour2])) {
//                            $dateHourrotobat[$date2][$hour2] = [];
//                        }
//                        $dateHourrotobat[$date2][$hour2][] = $rotobat->rotobat; // ذخیره دما در تاریخ-ساعت مربوطه
//                    }
//
//                    foreach ($winds as $wind) {
//                        $date3 = verta(date('Y-m-d', strtotime($wind->Date)))->format('Y-m-d'); // استخراج تاریخ
//                        $hour3 = date('H', strtotime($wind->Time)); // استخراج ساعت
//
//                        // بررسی و ایجاد آرایه برای تاریخ و ساعت در صورت عدم وجود
//                        if (!isset($dateHourwind[$date3][$hour3])) {
//                            $dateHourwind[$date3][$hour3] = [];
//                        }
//                        $dateHourwind[$date3][$hour3][] = $wind->windspeed; // ذخیره دما در تاریخ-ساعت مربوطه
//                    }
//
//                    foreach ($rains as $rain) {
//                        $date4 = verta(date('Y-m-d', strtotime($rain->start_rain)))->format('Y-m-d'); // استخراج تاریخ
//                        $hour4 = date('H', strtotime($rain->start_rain)); // استخراج ساعت
//
//                        // بررسی و ایجاد آرایه برای تاریخ و ساعت در صورت عدم وجود
//                        if (!isset($dateHourrain[$date4][$hour4])) {
//                            $dateHourrain[$date4][$hour4] = [];
//                        }
//                        $dateHourrain[$date4][$hour4][] = $rain->amount_rain; // ذخیره دما در تاریخ-ساعت مربوطه
//                    }
//
//                    // محاسبه میانگین دماها برای هر تاریخ-ساعت
//                    $finalTemps = [];
//                    $start = verta()->subHours(24);
//
//                    for ($i = 0; $i < 24; $i++) {
//                        $currentDate = $start->addHour()->format('Y-m-d'); // استخراج تاریخ مربوط به هر ساعت
//                        $currentHour = $start->format('H'); // استخراج ساعت
//
//                        // تنظیم آرایه برای نگهداری تاریخ و ساعت به همراه دما
//                        $tempData = [
//                            'date' => $currentDate,
//                            'hour' => $currentHour,
//                            'temp' => null, // پیش فرض مقدار null اگر داده‌ای نباشد
//                            'rotobat' => null, // پیش فرض مقدار null اگر داده‌ای نباشد
//                            'wind' => null, // پیش فرض مقدار null اگر داده‌ای نباشد
//                            'rain' => null, // پیش فرض مقدار null اگر داده‌ای نباشد
//                        ];
//
//                        // بررسی و محاسبه میانگین دماها
//                        if (isset($dateHourTemps[$currentDate][$currentHour])) {
//                            $tempData['temp'] = array_sum($dateHourTemps[$currentDate][$currentHour]) / count($dateHourTemps[$currentDate][$currentHour]); // میانگین دماها
//                        }
//                        if (isset($dateHourrotobat[$currentDate][$currentHour])) {
//                            $tempData['rotobat'] = array_sum($dateHourrotobat[$currentDate][$currentHour]) / count($dateHourrotobat[$currentDate][$currentHour]); // میانگین دماها
//                        }
//
//                        if (isset($dateHourwind[$currentDate][$currentHour])) {
//                            $tempData['wind'] = array_sum($dateHourwind[$currentDate][$currentHour]) / count($dateHourwind[$currentDate][$currentHour]); // میانگین دماها
//                        }
//
//                        if (isset($dateHourrain[$currentDate][$currentHour])) {
//                            $tempData['rain'] = array_sum($dateHourrain[$currentDate][$currentHour]); // میانگین دماها
//                        }
//
//                        $finalTemps[] = $tempData; // افزودن داده به آرایه نهایی
//                    }
//
//
//
//                    return [
//                        'id' => $hole->id,
//                        'name' => $hole->Name,
//                        'township' => $hole->township->standard_name,
//                        'lat' => $hole->lat,
//                        'lon' => $hole->lon,
//                        'temps' => $finalTemps // دماهای نهایی به همراه تاریخ و ساعت
//                    ];
//
//                }
//
//            })->filter();
//
//        return response()->json([
//            'holes'=>$holes
//
//        ]);
//    }
    function roundIfNotNull($value, $precision = 1)
    {
        return $value !== null ? round($value, $precision) : null;
    }

//    public function GetLocationHoles($key)
//    {
//        // اعتبارسنجی کلید API
//        $this->validateAPIKey();
//
//        // تنظیم زمان شروع (24 ساعت گذشته) به صورت میلادی
//        $startDateTime = Carbon::now()->subMonths(3)->subHours(24);
//        $now = Carbon::now()->subMonths(3);
//        $startDateTime = Carbon::now()->subHours(48); // تاریخ و زمان میلادی 24 ساعت قبل
//        $now = Carbon::now(); // تاریخ و زمان میلادی فعلی
//
//        // دریافت چاه هایی که نیاز داریم
//        $holes = Hole::where('havakav', 1)->get();
//
//        $result = $holes->map(function ($hole) use ($startDateTime, $now) {
//            // کوئری برای دریافت داده‌های دما
//            $temps = \App\Models\HoleTemp::query()
//                ->where('hid', $hole->id)
//                ->where(function ($query) use ($startDateTime, $now) {
//                    $query->where(function ($subQuery) use ($startDateTime) {
//                        // تاریخ و زمان شروع 24 ساعت گذشته
//                        $subQuery->whereDate('Date', '=', $startDateTime->format('Y-m-d'))
//                            ->whereTime('Time', '>=', $startDateTime->format('H:i'));
//                    })->orWhere(function ($subQuery) use ($now) {
//                        // تاریخ و زمان فعلی
//                        $subQuery->whereDate('Date', '=', $now->format('Y-m-d'))
//                            ->whereTime('Time', '<=', $now->format('H:i'));
//                    });
//                })
//                ->get();
//
//            // کوئری برای دریافت داده‌های رطوبت
//            $rotobats = \App\Models\HoleRotobat::query()
//                ->where('hid', $hole->id)
//                ->where(function ($query) use ($startDateTime, $now) {
//                    $query->where(function ($subQuery) use ($startDateTime) {
//                        // تاریخ و زمان شروع 24 ساعت گذشته
//                        $subQuery->whereDate('Date', '=', $startDateTime->format('Y-m-d'))
//                            ->whereTime('Time', '>=', $startDateTime->format('H:i'));
//                    })->orWhere(function ($subQuery) use ($now) {
//                        // تاریخ و زمان فعلی
//                        $subQuery->whereDate('Date', '=', $now->format('Y-m-d'))
//                            ->whereTime('Time', '<=', $now->format('H:i'));
//                    });
//                })
//                ->get();
//
//            // کوئری برای دریافت داده‌های سرعت باد
//            $winds = \App\Models\HoleWind::query()
//                ->where('hid', $hole->id)
//                ->where(function ($query) use ($startDateTime, $now) {
//                    $query->where(function ($subQuery) use ($startDateTime) {
//                        // تاریخ و زمان شروع 24 ساعت گذشته
//                        $subQuery->whereDate('Date', '=', $startDateTime->format('Y-m-d'))
//                            ->whereTime('Time', '>=', $startDateTime->format('H:i'));
//                    })->orWhere(function ($subQuery) use ($now) {
//                        // تاریخ و زمان فعلی
//                        $subQuery->whereDate('Date', '=', $now->format('Y-m-d'))
//                            ->whereTime('Time', '<=', $now->format('H:i'));
//                    });
//                })
//                ->get();
//
//            // کوئری برای دریافت داده‌های بارش
//            $rains = \App\Models\HoleRain::query()
//                ->where('hole_id', $hole->id)
//                ->where('start_rain', '>=', $startDateTime->format('Y-m-d H:i'))
//                ->where('end_rain', '<=', $now->format('Y-m-d H:i'))
//                ->get();
//
//            // اگر هیچ داده‌ای وجود نداشت، این سوراخ را نادیده بگیر
//            if ($temps->isEmpty() && $rotobats->isEmpty() && $winds->isEmpty() && $rains->isEmpty()) {
//                return null;
//            }
//
//            // پردازش داده‌ها و محاسبه میانگین‌ها
//            $finalTemps = [];
//            $currentDateTime = $startDateTime->copy(); // کپی برای حفظ مقدار اصلی
//
//            for ($i = 0; $i < 24; $i++) {
//                $hour = $currentDateTime->format('H');
//                $date = $currentDateTime->format('Y-m-d');
//
//                // محاسبه شروع و پایان ساعت
//                $startOfHour = (clone $currentDateTime)->setTime($hour, 0, 0); // شروع ساعت
//                $endOfHour = (clone $currentDateTime)->setTime($hour, 59, 59); // پایان ساعت
//
//
//
//                // محاسبه داده‌ها برای این ساعت
//                $tempData = [
//                    'date' => $date,
//                    'hour' => $hour,
//                    'temp' => $this->roundIfNotNull(
//                        $temps->where('Date', $date)->whereBetween('Time', [
//                            $startOfHour->format('H:i'),
//                            $endOfHour->format('H:i'),
//                        ])->avg('temp')
//                    ),
//                    'rotobat' => $this->roundIfNotNull(
//                        $rotobats->where('Date', $date)->whereBetween('Time', [
//                            $startOfHour->format('H:i'),
//                            $endOfHour->format('H:i'),
//                        ])->avg('rotobat')
//                    ),
//                    'wind' => $this->roundIfNotNull(
//                        $winds->where('Date', $date)->whereBetween('Time', [
//                            $startOfHour->format('H:i'),
//                            $endOfHour->format('H:i'),
//                        ])->avg('windspeed')
//                    ),
//                    'rain' => $this->roundIfNotNull(
//                        $rains->whereBetween('start_rain', [
//                            $startOfHour->format('Y-m-d H:i'),
//                            $endOfHour->format('Y-m-d H:i'),
//                        ])->sum('amount_rain')
//                    ),
//                ];
//
//                // افزودن داده‌های محاسبه‌شده به آرایه نهایی
//                $finalTemps[] = $tempData;
//
//                // افزایش یک ساعت به زمان فعلی
//                $currentDateTime->addHour();
//
//            }
//
//            // بازگرداندن اطلاعات سوراخ
//            return [
//                'id' => $hole->id,
//                'name' => $hole->Name,
//                'township' => $hole->township->standard_name,
//                'lat' => $hole->lat,
//                'lon' => $hole->lon,
//                'data' => $finalTemps,
//            ];
//        })->filter();
//
//        // بازگرداندن پاسخ نهایی به صورت JSON
//        return response()->json(['holes' => $result->values()]);
//    }
    public function GetLocationHoles($key)
    {
        // 1) API KEY validation
        $this->validateAPIKey();

        // 2) Time Range
        $startDateTime = Carbon::now()->subHours(48); // تاریخ و زمان میلادی 24 ساعت قبل
        $now = Carbon::now(); // تاریخ و زمان میلادی فعلی

        $startStr = $startDateTime->format('Y-m-d H:i');
        $endStr   = $now->format('Y-m-d H:i');

        // 3) Get all holes
        $holes = Hole::where('havakav', 1)->get();

        $holeIds = $holes->pluck('id')->toArray();

        // ---------------------------------------
        // 4) Fetch ALL sensors data in 4 queries
        // ---------------------------------------

        // TEMP data
        $temps = HoleTemp::whereIn('hid', $holeIds)
            ->whereBetween(DB::raw("CONCAT(Date, ' ', Time)"), [$startStr, $endStr])
            ->get()
            ->groupBy('hid');

        // Rotobat
        $rotobats = HoleRotobat::whereIn('hid', $holeIds)
            ->whereBetween(DB::raw("CONCAT(Date, ' ', Time)"), [$startStr, $endStr])
            ->get()
            ->groupBy('hid');

        // Wind
        $winds = HoleWind::whereIn('hid', $holeIds)
            ->whereBetween(DB::raw("CONCAT(Date, ' ', Time)"), [$startStr, $endStr])
            ->get()
            ->groupBy('hid');

        // Rain
        $rains = HoleRain::whereIn('hole_id', $holeIds)
            ->whereBetween('start_rain', [$startStr, $endStr])
            ->get()
            ->groupBy('hole_id');

        // -------------------------
        // 5) Build the final result
        // -------------------------

        $result = $holes->map(function ($hole) use ($temps, $rotobats, $winds, $rains, $startDateTime) {

            // sensor data for this hole
            $myTemps    = $temps[$hole->id] ?? collect();
            $myRotobats = $rotobats[$hole->id] ?? collect();
            $myWinds    = $winds[$hole->id] ?? collect();
            $myRains    = $rains[$hole->id] ?? collect();

            // If all empty → skip hole
            if ($myTemps->isEmpty() && $myRotobats->isEmpty() &&
                $myWinds->isEmpty() && $myRains->isEmpty()) {
                return null;
            }

            $final = [];
            $current = $startDateTime->copy();

            for ($i = 0; $i < 24; $i++) {

                $date = $current->format('Y-m-d');
                $hour = $current->format('H');

                $startOfHour = $current->copy()->setTime($hour, 0, 0);
                $endOfHour   = $current->copy()->setTime($hour, 59, 59);

                // temp
                $tempVal = $myTemps
                    ->where('Date', $date)
                    ->whereBetween('Time', [
                        $startOfHour->format('H:i'),
                        $endOfHour->format('H:i'),
                    ])
                    ->avg('temp');

                // rotobat
                $rotoVal = $myRotobats
                    ->where('Date', $date)
                    ->whereBetween('Time', [
                        $startOfHour->format('H:i'),
                        $endOfHour->format('H:i'),
                    ])
                    ->avg('rotobat');

                // wind
                $windVal = $myWinds
                    ->where('Date', $date)
                    ->whereBetween('Time', [
                        $startOfHour->format('H:i'),
                        $endOfHour->format('H:i'),
                    ])
                    ->avg('windspeed');

                // rain
                $rainVal = $myRains
                    ->whereBetween('start_rain', [
                        $startOfHour->format('Y-m-d H:i'),
                        $endOfHour->format('Y-m-d H:i'),
                    ])
                    ->sum('amount_rain');

                // build item
                $final[] = [
                    'date' => $date,
                    'hour' => $hour,
                    'temp' => $this->roundIfNotNull($tempVal),
                    'rotobat' => $this->roundIfNotNull($rotoVal),
                    'wind' => $this->roundIfNotNull($windVal),
                    'rain' => $this->roundIfNotNull($rainVal),
                ];

                $current->addHour();
            }

            return [
                'id' => $hole->id,
                'name' => $hole->Name,
                'township' => $hole->township->standard_name,
                'lat' => $hole->lat,
                'lon' => $hole->lon,
                'data' => $final,
            ];
        })->filter()->values();

        return response()->json(['holes' => $result]);
    }


    public function GetNiyazsarmayiHoles($key)
    {
        // اعتبارسنجی کلید API
        $this->validateAPIKey();

        $holes = Hole::where('havakav', 1)->get();

        $result = $holes->map(function ($hole)  {


            $niyaz=TempRepository::sumNiazSarmaieTempInHours($hole->id);

            return [
                'id' => $hole->id,
                'name' => $hole->Name,
                'township' => $hole->township->standard_name,
                'lat' => $hole->lat,
                'lon' => $hole->lon,
                'niyazsarmayi(Hour)' => $niyaz,
            ];
        })->filter();

        // بازگرداندن پاسخ نهایی به صورت JSON
        return response()->json(['holes' => $result->values()]);
    }

}
