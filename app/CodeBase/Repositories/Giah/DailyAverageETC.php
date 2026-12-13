<?php


namespace App\CodeBase\Repositories\Giah;


use App\CodeBase\Formulas\Formulas;
use App\Models\DailyAverageETCHistory;
use App\Models\Hole;
use App\Models\HoleRotobat;
use App\Models\HoleTemp;
use App\Models\HoleWind;
use App\Models\Piece;
use App\Models\WeatherDaySummery;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Services\HoleTempService;
use Kavoshgaran\Sun\Sun;
use Kavoshgaran\Timeliner\Timeliner;
use function PHPUnit\Framework\isNull;
class DailyAverageETC
{
    /**
     * @param int $piece_id
     * @param int $hole_id
     * @param string $str_date format Y-m-d
     * @return float|null
     */
//    public static function etc(int $piece_id, int $hole_id, string $str_date): float|null
//    {
//        // HIT CACHE
//        $etc = (float)DailyAverageETCHistory::query()->where('piece_id', $piece_id)->whereDate('created_at', $str_date)->value('etc');
//
//        if ($etc) return $etc;
//        // -----------------------------------------------------------------------------------------------
//
//
//        $should_cache = true;
//
//        $hole = Hole::query()->find($hole_id);
//
//        if (!$hole) return null; // wrong hole id received!
//
//        $date = Carbon::parse($str_date);
//
//        $sunrise_ts = Sun::getSunriseTimeStamp($str_date, $hole->lat, $hole->lon);
//        $sunset_ts = Sun::getSunsetTimeStamp($str_date, $hole->lat, $hole->lon);
//
//
//        $tlr = new Timeliner(60 * 60);
//
//
//        // Temp MAX & MIN
//        $t_max = HoleTempService::maxDate($hole_id, $str_date);
//        $t_min = HoleTempService::minDate($hole_id, $str_date);
//
//        if (empty($t_max) || empty($t_min)) {
//            try {
//                $should_cache = false;
//                $data = WeatherDaySummery::getOrFetch($hole_id, Carbon::parse($str_date)->toDateTimeImmutable());
//
//                if (!$data) throw new Exception();
//
//                if (empty($t_max)){
//                    $t_max = $data['temp_max'];
//                }
//                if (empty($t_min)){
//                    $t_min = $data['temp_min'];
//                }
//            } catch (Exception) {
//                return null;
//            }
//        }
//
//        if (empty($t_max) || empty($t_min)) return null; // no temp for this date!
//        // -----------------------------------------------------------------------------------------------
//
//        // Hourly params
//        $temps = HoleTemp::query()->selectRaw("CONCAT(`Date`,' ', `Time`) as `datetime`, temp")->where('hid', $hole_id)->whereDate('Date', $str_date)->get();
//        $winds = HoleWind::query()->selectRaw("CONCAT(`Date`,' ', `Time`) as `datetime`, windspeed")->where('hid', $hole_id)->whereDate('Date', $str_date)->get();
//        $rhs = HoleRotobat::query()->selectRaw("CONCAT(`Date`,' ', `Time`) as `datetime`, rotobat")->where('hid', $hole_id)->whereDate('Date', $str_date)->get();
//
//        foreach ($temps as $recd) $tlr->addData('temp', Carbon::parse($recd->datetime)->getTimestamp(), (float)$recd->temp);
//        foreach ($winds as $recd) $tlr->addData('windspeed', Carbon::parse($recd->datetime)->getTimestamp(), (float)$recd->windspeed);
//        foreach ($rhs as $recd) $tlr->addData('rotobat', Carbon::parse($recd->datetime)->getTimestamp(), (float)$recd->rotobat);
//
//
//        $diffInDays = $date->diffInDays(now(), false);
//
//        if ($diffInDays == 0 || $diffInDays == -1) {
//
//            $forecast = Hole::query()->where('id', $hole_id)->first()->forecast();
//
//
//            $hourly = $forecast['hourly'] ?? [];
//
//            foreach ($hourly as $hour) {
//                $dt = (int) ($hour['dt'] ?? 0);
//
//                if ($sunrise_ts <= $dt && $dt <= $sunset_ts) {
//                    $should_cache = false;
//
//                    $tlr->addData('temp', $dt, (float) $hour['temp']);
//                    $tlr->addData('windspeed', $dt, (float) $hour['wind_speed']);
//                    $tlr->addData('rotobat', $dt, (float) $hour['humidity']);
//                }
//            }
//        }
//
//        if ($tlr->isInvalid()) return null;
//        // -----------------------------------------------------------------------------------------------
//
//
//        $Tkx = Formulas::celsiusToKelvin($t_max);
//        $Tkn = Formulas::celsiusToKelvin($t_min);
//
//        $timeline = $tlr->finalize($sunrise_ts, $sunset_ts);
//
//        $sum = 0;
//
//        $n = Sun::getSunnyHoursLengthInSeconds($str_date, $hole->lat, $hole->lon); // not real!
//        $N = Sun::getSunnyHoursLengthInSeconds($str_date, $hole->lat, $hole->lon);
//
////        for ($i = 0; $i < min(count($temps), count($winds), count($rhs)); $i++) {
////
////            $sum += Formulas::ETZero2($temps[$i], $winds[$i], $hole->lat, $rhs[$i], $Tkx, $Tkn, $date->month, $date->day, $n / $N);
////            $count += 1;
////        }
//
//        foreach ($timeline->data as $time => $rec) {
//            $sum += Formulas::ETZero2($rec['temp'], $rec['windspeed'], $hole->lat, $rec['rotobat'], $Tkx, $Tkn, $date->month, $date->day, $n / $N);
//        }
//
//        $kc = self::getKC($piece_id, $str_date);
//
//        if ($kc == null) return null;
//
//        $etc = Formulas::Etc2($kc, $sum / $timeline->length());
//
//        // Cache result
//        if($should_cache) DailyAverageETCHistory::query()->create([
//            'piece_id'=> $piece_id,
//            'created_at'=> $str_date,
//            'etc' => $etc,
//        ]);
//        // -----------------------------------------------------------------------------------------------
//
//        return $etc;
//    }
    public static function etc(int $piece_id, int $hole_id, string $str_date): float|null
    {
        $hole = Hole::query()->find($hole_id);
        $piece = Piece::query()->find($piece_id);

        if (!$hole) return null; // wrong hole id received!

        $date = Carbon::parse($str_date);

        $last_etc =DailyAverageETCHistory::query()
            ->where('piece_id', $piece_id)
            ->whereDate('created_at', $str_date)
            ->orderBy('id','desc')
            ->first();

        $start_of_day_ts = strtotime("$str_date 00:00:00"); // شروع روز از ۱۲ شب
        $end_of_day_ts = strtotime("$str_date 23:59:59"); // پایان روز در ۲۳:۵۹:۵۹

        ///اگر برای امروز etc ذخیره شده پس آخرین آنرا از دیتابیس بخوان و از آن زمان به بعد را حساب کن
        if (isset($last_etc->created_at)){

            $start_time = date('H:i:s', strtotime($last_etc->created_at)); // دریافت زمان آخرین etc ثبت شده برای این که از این زمان به بعد حساب شود
            $end_time = date('H:i:s', $start_of_day_ts); // تبدیل  پایان روز به فرمت زمانی

        }
        else{

            $start_time = date('H:i:s', $start_of_day_ts); // تبدیل  شروع روز به فرمت زمانی
            $end_time = date('H:i:s', $end_of_day_ts); // تبدیل  پایان روز به فرمت زمانی

        }

        $temps = HoleTemp::query()
            ->selectRaw("DATE_FORMAT(`Time`, '%H:%i') as time, temp")
            ->where('hid', $hole_id)
            ->whereDate('Date', $str_date)
            ->whereTime('Time', '>=', $start_time)
            ->whereTime('Time', '<=', $end_time)
            ->get()->keyBy('time');

        $winds = HoleWind::query()
            ->selectRaw("DATE_FORMAT(`Time`, '%H:%i') as time, windspeed")
            ->where('hid', $hole_id)
            ->whereDate('Date', $str_date)
            ->whereTime('Time', '>=', $start_time)
            ->whereTime('Time', '<=', $end_time)
            ->get()->keyBy('time');

        $rhs = HoleRotobat::query()
            ->selectRaw("DATE_FORMAT(`Time`, '%H:%i') as time, rotobat")
            ->where('hid', $hole_id)
            ->whereDate('Date', $str_date)
            ->whereTime('Time', '>=', $start_time)
            ->whereTime('Time', '<=', $end_time)
            ->get()->keyBy('time');

// ترکیب داده‌ها
        $combinedData = [];

        $allTimes = $temps->keys()->merge($winds->keys())->merge($rhs->keys())->unique();

        foreach ($allTimes as $time) {
            $temp = $temps->get($time)->temp ?? null;
            $windspeed = $winds->get($time)->windspeed ?? null;
            $rotobat = $rhs->get($time)->rotobat ?? null;

            // بررسی اینکه هر سه مقدار موجود هستند
            if ($temp !== null && $windspeed !== null && $rotobat !== null) {
                $combinedData[$time] = [
                    'time' => $time,
                    'temp' => $temp,
                    'windspeed' => $windspeed,
                    'rotobat' => $rotobat,
                ];
            }
        }

        if (count($combinedData)) {
            // --------------------------------------------شروع محاسبه etc با این داده هاو ذخیره آن---------------------------------------------------

            // دریافت بیشترین و کمترین دما برای محاسبه RN
            $t_max = $temps->max('temp');
            $t_min = $temps->min('temp');

            $sum = 0;
            foreach ($combinedData as  $rec) {
                $sum += Formulas::ETZero2($rec['temp'], $rec['windspeed']/3.6, $hole->lat, $rec['rotobat'], $t_max, $t_min, $date->month, $date->day,$date->year, 1);
            }

            $kc = self::getKC($piece_id, $str_date);


            if ($kc == null) return null;

            $etc0=$sum / count($combinedData);
            $etc = Formulas::Etc2($kc,$etc0 );
            $lastTime = end($combinedData)['time']??date('H:i:s');

            DailyAverageETCHistory::query()->create([
                'piece_id' => $piece_id,
                'hole_id' => $hole_id,
                'created_at' => $str_date.' '.$lastTime,
                'updated_at' => $str_date.' '.$lastTime,
                'kc' => $kc?round($kc,2):0,
                'et0' => $etc0?round($etc0,2):0,
                'etc' => $etc?round($etc,1):0,
                'etcf' => $etc*$piece->area?round($etc*$piece->area,1):0,
            ]);
        }
        // --------------------------------------------پایان محاسبه etc ---------------------------------------------------


        $etces =DailyAverageETCHistory::query()
            ->where('piece_id', $piece_id)
            ->whereDate('created_at', $str_date)
            ->orderBy('id','desc')
            ->get();

        $etc = 0;
        if (!isNull($etces))
        {

            $etc = $etces->sum('etc');
        }
        elseif ( isNull($etces)) {


                    $lastRecord = DailyAverageETCHistory::query()
                        ->where('piece_id', $piece_id)
                        ->whereDate('created_at','<=', $date->format('Y-m-d'))
                        ->orderBy('created_at', 'desc')
                        ->first();

                    if (isset($lastRecord)) {
                                DailyAverageETCHistory::create([
                                    'piece_id' => $piece_id,
                                    'hole_id' => $hole_id,
                                    'created_at' => $date->format('Y-m-d'),
                                    'updated_at' => $date->format('Y-m-d'),
                                    'kc' => $lastRecord->kc?round($lastRecord->kc,2):0,
                                    'et0' => $lastRecord->et0?round($lastRecord->et0,2):0,
                                    'etc' => $lastRecord->etc?round($lastRecord->etc,1):0,
                                    'etcf' => $lastRecord->etcf?round($lastRecord->etcf,1):0,
                                ]);

                            $etc +=$lastRecord->etc;

                    }

        }
        return $etc;
    }
    /**
     * @param int $piece_id
     * @param string $date
     * @return float|null
     */
    public static function getKC(int $piece_id, string $date): float|null
    {
        $key = "kc_piece__$piece_id:$date";

        $kc = Cache::remember($key, 3600 * 24, function () use ($piece_id) {

            $piece = Piece::query()->find($piece_id);

            if (!$piece->level) Log::error("no level for piece: {$piece->id}");

            return $piece->level ? (float)$piece->level->kc : null;
        });

        return $kc;
    }
}
//}

//class DailyAverageETC
//{
//    /**
//     * @param int $piece_id
//     * @param int $hole_id
//     * @param string $str_date format Y-m-d
//     * @return float|null
//     */
////    public static function etc(int $piece_id, int $hole_id, string $str_date): float|null
////    {
////        // HIT CACHE
////        $etc = (float)DailyAverageETCHistory::query()->where('piece_id', $piece_id)->whereDate('created_at', $str_date)->value('etc');
////
////        if ($etc) return $etc;
////        // -----------------------------------------------------------------------------------------------
////
////
////        $should_cache = true;
////
////        $hole = Hole::query()->find($hole_id);
////
////        if (!$hole) return null; // wrong hole id received!
////
////        $date = Carbon::parse($str_date);
////
////        $sunrise_ts = Sun::getSunriseTimeStamp($str_date, $hole->lat, $hole->lon);
////        $sunset_ts = Sun::getSunsetTimeStamp($str_date, $hole->lat, $hole->lon);
////
////
////        $tlr = new Timeliner(60 * 60);
////
////
////        // Temp MAX & MIN
////        $t_max = HoleTempService::maxDate($hole_id, $str_date);
////        $t_min = HoleTempService::minDate($hole_id, $str_date);
////
////        if (empty($t_max) || empty($t_min)) {
////            try {
////                $should_cache = false;
////                $data = WeatherDaySummery::getOrFetch($hole_id, Carbon::parse($str_date)->toDateTimeImmutable());
////
////                if (!$data) throw new Exception();
////
////                if (empty($t_max)){
////                    $t_max = $data['temp_max'];
////                }
////                if (empty($t_min)){
////                    $t_min = $data['temp_min'];
////                }
////            } catch (Exception) {
////                return null;
////            }
////        }
////
////        if (empty($t_max) || empty($t_min)) return null; // no temp for this date!
////        // -----------------------------------------------------------------------------------------------
////
////        // Hourly params
////        $temps = HoleTemp::query()->selectRaw("CONCAT(`Date`,' ', `Time`) as `datetime`, temp")->where('hid', $hole_id)->whereDate('Date', $str_date)->get();
////        $winds = HoleWind::query()->selectRaw("CONCAT(`Date`,' ', `Time`) as `datetime`, windspeed")->where('hid', $hole_id)->whereDate('Date', $str_date)->get();
////        $rhs = HoleRotobat::query()->selectRaw("CONCAT(`Date`,' ', `Time`) as `datetime`, rotobat")->where('hid', $hole_id)->whereDate('Date', $str_date)->get();
////
////        foreach ($temps as $recd) $tlr->addData('temp', Carbon::parse($recd->datetime)->getTimestamp(), (float)$recd->temp);
////        foreach ($winds as $recd) $tlr->addData('windspeed', Carbon::parse($recd->datetime)->getTimestamp(), (float)$recd->windspeed);
////        foreach ($rhs as $recd) $tlr->addData('rotobat', Carbon::parse($recd->datetime)->getTimestamp(), (float)$recd->rotobat);
////
////
////        $diffInDays = $date->diffInDays(now(), false);
////
////        if ($diffInDays == 0 || $diffInDays == -1) {
////
////            $forecast = Hole::query()->where('id', $hole_id)->first()->forecast();
////
////
////            $hourly = $forecast['hourly'] ?? [];
////
////            foreach ($hourly as $hour) {
////                $dt = (int) ($hour['dt'] ?? 0);
////
////                if ($sunrise_ts <= $dt && $dt <= $sunset_ts) {
////                    $should_cache = false;
////
////                    $tlr->addData('temp', $dt, (float) $hour['temp']);
////                    $tlr->addData('windspeed', $dt, (float) $hour['wind_speed']);
////                    $tlr->addData('rotobat', $dt, (float) $hour['humidity']);
////                }
////            }
////        }
////
////        if ($tlr->isInvalid()) return null;
////        // -----------------------------------------------------------------------------------------------
////
////
////        $Tkx = Formulas::celsiusToKelvin($t_max);
////        $Tkn = Formulas::celsiusToKelvin($t_min);
////
////        $timeline = $tlr->finalize($sunrise_ts, $sunset_ts);
////
////        $sum = 0;
////
////        $n = Sun::getSunnyHoursLengthInSeconds($str_date, $hole->lat, $hole->lon); // not real!
////        $N = Sun::getSunnyHoursLengthInSeconds($str_date, $hole->lat, $hole->lon);
////
//////        for ($i = 0; $i < min(count($temps), count($winds), count($rhs)); $i++) {
//////
//////            $sum += Formulas::ETZero2($temps[$i], $winds[$i], $hole->lat, $rhs[$i], $Tkx, $Tkn, $date->month, $date->day, $n / $N);
//////            $count += 1;
//////        }
////
////        foreach ($timeline->data as $time => $rec) {
////            $sum += Formulas::ETZero2($rec['temp'], $rec['windspeed'], $hole->lat, $rec['rotobat'], $Tkx, $Tkn, $date->month, $date->day, $n / $N);
////        }
////
////        $kc = self::getKC($piece_id, $str_date);
////
////        if ($kc == null) return null;
////
////        $etc = Formulas::Etc2($kc, $sum / $timeline->length());
////
////        // Cache result
////        if($should_cache) DailyAverageETCHistory::query()->create([
////            'piece_id'=> $piece_id,
////            'created_at'=> $str_date,
////            'etc' => $etc,
////        ]);
////        // -----------------------------------------------------------------------------------------------
////
////        return $etc;
////    }
//    public static function etc(int $piece_id, int $hole_id, string $str_date): float|null
//    {
//
//
//        $hole = Hole::query()->find($hole_id);
//        $piece = Piece::query()->find($piece_id);
//
//        if (!$hole) return null; // wrong hole id received!
//
//        //$str_date='2024-08-28';
//        $date = Carbon::parse($str_date);
//
//
//
//        $last_etc =DailyAverageETCHistory::query()
//            ->where('piece_id', $piece_id)
//            ->whereDate('created_at', $str_date)
//            ->orderBy('id','desc')
//            ->first();
//
//        //دریاقت تایم استمپ طلوع و غروب خورشید
//        $sunrise_ts = Sun::getSunriseTimeStamp($str_date, $hole->lat, $hole->lon);
//        $sunset_ts = Sun::getSunsetTimeStamp($str_date, $hole->lat, $hole->lon);
//
//
//        ///اگر برای امروز etc ذخیره شده پس آخرین آنرا از دیتابیس بخوان و از آن زمان به بعد را حساب کن
//        if (isset($last_etc->created_at)){
//
//
//            $start_time = date('H:i:s', strtotime($last_etc->created_at)); // دریافت زمان آخرین etc ثبت شده برای این که از این زمان به بعد حساب شود
//            $end_time = date('H:i:s', $sunset_ts); // تبدیل زمان غروب به فرمت زمانی
//
//        }
//        else{
//
//            $start_time = date('H:i:s', $sunrise_ts); // تبدیل زمان طلوع به فرمت زمانی
//            $end_time = date('H:i:s', $sunset_ts); // تبدیل زمان غروب به فرمت زمانی
//
//        }
//
//        $temps = HoleTemp::query()
//            ->selectRaw("DATE_FORMAT(`Time`, '%H:%i') as time, temp")
//            ->where('hid', $hole_id)
//            ->whereDate('Date', $str_date)
//            ->whereTime('Time', '>=', $start_time)
//            ->whereTime('Time', '<=', $end_time)
//            ->get()->keyBy('time');
//
//
//        $winds = HoleWind::query()
//            ->selectRaw("DATE_FORMAT(`Time`, '%H:%i') as time, windspeed")
//            ->where('hid', $hole_id)
//            ->whereDate('Date', $str_date)
//            ->whereTime('Time', '>=', $start_time)
//            ->whereTime('Time', '<=', $end_time)
//            ->get()->keyBy('time');
//
//        $rhs = HoleRotobat::query()
//            ->selectRaw("DATE_FORMAT(`Time`, '%H:%i') as time, rotobat")
//            ->where('hid', $hole_id)
//            ->whereDate('Date', $str_date)
//            ->whereTime('Time', '>=', $start_time)
//            ->whereTime('Time', '<=', $end_time)
//            ->get()->keyBy('time');
//
//// ترکیب داده‌ها
//        $combinedData = [];
//
//        $allTimes = $temps->keys()->merge($winds->keys())->merge($rhs->keys())->unique();
//
//        foreach ($allTimes as $time) {
//            $temp = $temps->get($time)->temp ?? null;
//            $windspeed = $winds->get($time)->windspeed ?? null;
//            $rotobat = $rhs->get($time)->rotobat ?? null;
//
//            // بررسی اینکه هر سه مقدار موجود هستند
//            if ($temp !== null && $windspeed !== null && $rotobat !== null) {
//                $combinedData[$time] = [
//                    'time' => $time,
//                    'temp' => $temp,
//                    'windspeed' => $windspeed,
//                    'rotobat' => $rotobat,
//                ];
//            }
//        }
//
//        if (count($combinedData)) {
//            // --------------------------------------------شروع محاسبه etc با این داده هاو ذخیره آن---------------------------------------------------
//
//            // دریافت بیشترین و کمترین دما برای محاسبه RN
//            $t_max = $temps->max('temp');
//            $t_min = $temps->min('temp');
//
//            $sum = 0;
//            // تبدیل دما به کلوین
////            $Tkx = Formulas::celsiusToKelvin($t_max);
////            $Tkn = Formulas::celsiusToKelvin($t_min);
//
////            $n = Sun::getSunnyHoursLengthInSeconds($str_date, $hole->lat, $hole->lon); // not real!
////            $N = Sun::getSunnyHoursLengthInSeconds($str_date, $hole->lat, $hole->lon);
////
//            ///// نسبت ساعت آفتابی به روشنایی
//            ///       $n / $N
//            foreach ($combinedData as  $rec) {
//
//                $sum += Formulas::ETZero2($rec['temp'], $rec['windspeed']/3.6, $hole->lat, $rec['rotobat'], $t_max, $t_min, $date->month, $date->day,$date->year, 1);
//
//                //dd($sum,$rec['temp'], $rec['windspeed'], $hole->lat, $rec['rotobat'], $t_max, $t_min, $date->month, $date->day, 1);
//            }
//
//
//
//            $kc = self::getKC($piece_id, $str_date);
//
//
//
//            if ($kc == null) return null;
//
//            $etc = Formulas::Etc2($kc, $sum / count($combinedData));
//            $lastTime = end($combinedData)['time']??date('H:i:s');
//
//            DailyAverageETCHistory::query()->create([
//                'piece_id' => $piece_id,
//                'created_at' => $str_date.' '.$lastTime,
//                'etc' => $etc*$piece->area,
//            ]);
//        }
//        // --------------------------------------------پایان محاسبه etc ---------------------------------------------------
//
//        $current_ts = time(); // گرفتن زمان فعلی به صورت تایم‌استمپ
//
//
//        $etces =DailyAverageETCHistory::query()
//            ->where('piece_id', $piece_id)
//            ->whereDate('created_at', $str_date)
//            ->orderBy('id','desc')
//            ->get();
//
//        $etc = 0;
//        if (!isNull($etces))
//        {
//
//            $etc = $etces->sum('etc');
//        }
//        elseif ($current_ts >= $sunset_ts && isNull($etces))
//        {
//
//
//                    $lastRecord = DailyAverageETCHistory::query()
//                        ->where('piece_id', $piece_id)
//                        ->whereDate('created_at','<=', $date->format('Y-m-d'))
//                        ->orderBy('created_at', 'desc')
//                        ->first();
//
//                    if (isset($lastRecord)) {
//
//                        $lastEtc = $lastRecord->etc;
//                        $startDate = Carbon::parse($date);
//                        //$startDate = Carbon::parse($lastRecord->created_at);
//
//
//                        while ($startDate->isPast()) {
//
//
//
//                            $startDate->addDay();
//
//                            $exists = DailyAverageETCHistory::query()
//                                ->where('piece_id', $piece_id)
//                                ->whereDate('created_at', $startDate->format('Y-m-d'))
//                                ->first();
//
//                            if (!$exists) {
//                                DailyAverageETCHistory::create([
//                                    'piece_id' => $piece_id,
//                                    'etc' => $lastEtc,
//                                    'created_at' => $startDate->format('Y-m-d'),
//                                ]);
//
//                            }else{
//                                $lastEtc = $exists->etc;
//                            }
//                            $etc +=$lastEtc;
//
//                        }
//
//                    }
//
//        }
//
//        return $etc;
//    }
//    /**
//     * @param int $piece_id
//     * @param string $date
//     * @return float|null
//     */
//    public static function getKC(int $piece_id, string $date): float|null
//    {
//        $key = "kc_piece__$piece_id:$date";
//
//        $kc = Cache::remember($key, 3600 * 24, function () use ($piece_id) {
//
//            $piece = Piece::query()->find($piece_id);
//
//            if (!$piece->level) Log::error("no level for piece: {$piece->id}");
//
//            return $piece->level ? (float)$piece->level->kc : null;
//        });
//
//        return $kc;
//    }
//}
