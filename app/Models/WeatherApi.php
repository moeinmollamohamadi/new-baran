<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use DateTimeImmutable;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use MatanYadaev\EloquentSpatial\Objects\Point;
class WeatherApi extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $table = "weather_api";
    protected $guarded = ['id'];
    protected $casts = [
        'location' => Point::class,
        'extra' => 'array',
    ];


    private static function buildApiUrl($timerange, $lat, $lng)
    {
        $baseUrl = "https://api.open-meteo.com/v1/forecast";
        $timezone = "auto";
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $fiveDaysLater = date('Y-m-d', strtotime('+7 days')); // امروز + 6 روز

        if ($timerange === 'currently') {
            return "$baseUrl?latitude=$lat&longitude=$lng"
                . "&current=temperature_2m,weathercode,relative_humidity_2m,dew_point_2m,apparent_temperature,precipitation,rain,showers,snowfall,cloud_cover,pressure_msl,surface_pressure,wind_speed_10m,wind_direction_10m,wind_gusts_10m,uv_index"
                . "&timezone=$timezone";

        }elseif ($timerange === 'past_hourly') {

            $targetTime = Carbon::parse(now()->toDateTimeImmutable())
                ->startOfHour()
                ->subHour();

            $hour = $targetTime->format('Y-m-d\TH:i');

            return "$baseUrl?latitude=$lat&longitude=$lng"
                . "&hourly=temperature_2m,weather_code,relative_humidity_2m,dew_point_2m,apparent_temperature,precipitation,rain,snowfall,cloud_cover,pressure_msl,surface_pressure,wind_speed_10m,wind_direction_10m,wind_gusts_10m,uv_index"
                . "&start_hour=$hour"
                . "&end_hour=$hour"
                . "&timezone=auto";
        }
        elseif ($timerange === 'daily') {
            return "$baseUrl?latitude=$lat&longitude=$lng"
                . "&daily=temperature_2m_max,temperature_2m_min,precipitation_probability_max,snowfall_sum,windspeed_10m_max,weathercode"
                . "&timezone=$timezone"
                . "&start_date=$tomorrow&end_date=$fiveDaysLater";

        } elseif ($timerange === 'today') {
            return "$baseUrl?latitude=$lat&longitude=$lng"
                . "&daily=temperature_2m_max,temperature_2m_min,precipitation_probability_max,snowfall_sum,windspeed_10m_max,weathercode"
                . "&timezone=$timezone"
                . "&start_date=$today&end_date=$today";

        } elseif ($timerange === 'hourly') {
            $today = date('Y-m-d');
            $tomorrow = date('Y-m-d', strtotime('+1 day'));

            return "$baseUrl?latitude=$lat&longitude=$lng"
                . "&hourly=temperature_2m,wind_speed_10m,cloud_cover,dew_point_2m,weathercode,relative_humidity_2m"
                . "&timezone=$timezone"
                . "&start_date=$today&end_date=$tomorrow";
        }

        return null;
    }

    public static function filterDataByTimerange($query, $timerange)
    {
        if ($timerange === 'currently') {
            return [
                'hole_id'      => $query->hole_id ?? null,
                'updated_at'   => $query->updated_at ?? null,
                'wind_speed'   => $query->wind_speed ?? null,        // km/h
                'wind_degrees' => $query->wind_degrees ?? null,      // degree
                'rain_chance'  => $query->rain_chance ?? null,       // mm یا %
                'snow_chance'  => ($query->snow_chance ?? 0)*100,       // mm یا %
                'temp'         => $query->temp ?? null,              // c
                'dewpoint'     => $query->dewpoint ?? null,          // c
                'pressure'     => $query->pressure ?? null,          // millibars
                'uv'           => $query->uv ?? null,
                'humidity'     => $query->humidity ?? null,          // %
                'cloud_cover'  => $query->cloud_cover ?? null,       // %
                'icon'         => $query->icon ?? null,              // weathercode
            ];
        } elseif ($timerange === 'daily') {
            return [
                'hole_id' => $query->hole_id ?? null,
                'updated_at' => $query->updated_at ?? null,
                'wind_speed' => $query->wind_speed ?? null,       // km/h
                'rain_chance' => $query->rain_chance ?? null,     // %
                'snow_chance' => ($query->snow_chance ?? 0)*100,     // %
                'max_temp' => $query->max_temp ?? null,           // c
                'min_temp' => $query->min_temp ?? null,           // c
                'humidity' => $query->humidity ?? null,           // %
                'icon' => $query->icon ?? null,
            ];
        } elseif ($timerange === 'today') {
            return [
                'hole_id' => $query->hole_id ?? null,
                'updated_at' => $query->updated_at ?? null,
                'wind_speed' => $query->wind_speed ?? null,       // km/h
                'rain_chance' => $query->rain_chance ?? null,     // %
                'snow_chance' => ($query->snow_chance ?? 0) * 100,     // %
                'max_temp' => $query->max_temp ?? null,           // c
                'min_temp' => $query->min_temp ?? null,           // c
                'humidity' => $query->humidity ?? null,           // %
                'icon' => $query->icon ?? null,
            ];
        }
        elseif ($timerange === 'hour') {
            $filteredData = [];

            if (isset($query->extra['time'])) {
                $times = $query->extra['time'];
                $now = Carbon::now();
                $end = Carbon::now()->addHours(24);

                foreach ($times as $index => $timeStr) {
                    $time = Carbon::parse($timeStr);

                    // فقط ۲۴ ساعت آینده رو بگیر
                    if ($time >= $now && $time <= $end) {
                        $filteredData[] = [
                            'time'       => $timeStr,
                            'temp'       => $query->extra['temperature_2m'][$index] ?? null,
                            'wind_speed' => $query->extra['wind_speed_10m'][$index] ?? null,
                            'cloud'      => $query->extra['cloud_cover'][$index] ?? null,
                            'dewpoint'   => $query->extra['dew_point_2m'][$index] ?? null,
                            'icon'       => $query->extra['weathercode'][$index] ?? null,
                            'humidity'   => $query->extra['relative_humidity_2m'][$index] ?? null,
                        ];
                    }
                }

                return $filteredData;
            } else {
                return [[
                    'temp' => null,
                    'wind_speed' => null,
                    'time' => null,
                    'cloud' => null,
                    'dewpoint' => null,
                    'icon' => null,
                    'humidity' => null,
                ]];
            }
        }

        elseif ($timerange === 'hour_back') {

            $filteredData = [];

            if (isset($query->extra['time'])) {
                $times = $query->extra['time'];
                $now = Carbon::now();
                $start = Carbon::now()->subHours(24);

                foreach ($times as $index => $timeStr) {
                    $time = Carbon::parse($timeStr);

                    // فقط داده‌های ۲۴ ساعت گذشته تا الان
                    if ($time >= $start && $time <= $now) {
                        $filteredData[] = [
                            'time'       => $timeStr,
                            'temp'       => $query->extra['temperature_2m'][$index] ?? null,
                            'wind_speed' => $query->extra['wind_speed_10m'][$index] ?? null,
                            'cloud'      => $query->extra['cloud_cover'][$index] ?? null,
                            'dewpoint'   => $query->extra['dew_point_2m'][$index] ?? null,
                            'icon'       => $query->extra['weathercode'][$index] ?? null,
                            'humidity'   => $query->extra['relative_humidity_2m'][$index] ?? null,
                        ];
                    }
                }

                return $filteredData;
            } else {
                return [[
                    'temp'       => null,
                    'wind_speed' => null,
                    'time'       => null,
                    'cloud'      => null,
                    'dewpoint'   => null,
                    'icon'       => null,
                    'humidity'   => null,
                ]];
            }
        }
        elseif ($timerange === 'past_hourly') {

            if (isset($query->extra['time'])) {

                $times = $query->extra['time'];

                // اگر ساعت فعلی 11:30 باشد، زمان موردنظر 10:00 می‌شود
                $targetTime = Carbon::now()
                    ->startOfHour()
                    ->subHour();

                $filteredData = [];

                foreach ($times as $index => $timeStr) {

                    $time = Carbon::parse($timeStr);

                    // فقط اطلاعات دقیق ساعت قبل
                    if ($time->equalTo($targetTime)) {

                        $filteredData[] = [
                            'time'       => $timeStr,
                            'temp'       => $query->extra['temperature_2m'][$index] ?? null,
                            'wind_speed' => $query->extra['wind_speed_10m'][$index] ?? null,
                            'cloud'      => $query->extra['cloud_cover'][$index] ?? null,
                            'dewpoint'   => $query->extra['dew_point_2m'][$index] ?? null,
                            'icon'       => $query->extra['weather_code'][$index] ?? null,
                            'humidity'   => $query->extra['relative_humidity_2m'][$index] ?? null,
                        ];

                        break;
                    }
                }

                return $filteredData;
            }

            return [];
        }        else {

            return [[
                'temp'       => null,
                'wind_speed' => null,
                'time'       => null,
                'cloud'      => null,
                'dewpoint'   => null,
                'icon'       => null,
                'humidity'   => null,
            ]];
        }

    }

    private static function storeApiData($api, $timerange,$id,$lat, $lng)
    {
        $data=null;
        if ($timerange === 'currently') {
            $data = [
                'hole_id'    => $id,
                'location'   => new Point($lat, $lng),
                'timerange'  => 'currently',
                'created_at' => now(),
                'updated_at' => now(), // یا اگر api['time'] داشته باشه از اون استفاده کن

                'temp'        => $api['temperature_2m'] ?? null,
                'dewpoint'    => $api['dew_point_2m'] ?? null,
                'humidity'    => $api['relative_humidity_2m'] ?? null,
                'pressure'    => $api['pressure_msl'] ?? null,
                'wind_speed'  => $api['wind_speed_10m'] ?? null,
                'wind_degrees'=> $api['wind_direction_10m'] ?? null,
                'uv'          => $api['uv_index'] ?? null,
                'rain_chance' => $api['rain'] ?? null,
                'snow_chance' => ($api['snowfall'] ?? 0)*100,
                'cloud_cover' => $api['cloud_cover'] ?? null,
                'icon'        => $api['weathercode'] ?? null, // اگر استفاده می‌کنی برای نمایش آیکون
                'extra'       => $api ?? null, // ذخیره کل پاسخ
            ];
        }
        elseif ($timerange === 'daily') {
            $data = [
                'hole_id' => $id,
                'location' => new Point($lat, $lng),
                'timerange' => 'daily',
                'created_at' => now(),
                'updated_at' => isset($api['date']) ? $api['date'] : null,

                'max_temp' => $api['day']['maxtemp_c'] ?? null,
                'min_temp' => $api['day']['mintemp_c'] ?? null,
                'wind_speed' => $api['day']['maxwind_kph'] ?? null,
                'rain_chance' => $api['day']['daily_chance_of_rain'] ?? null,
                'snow_chance' => ($api['day']['daily_chance_of_snow'] ?? 0)*100,
                'uv' => null, // Open-Meteo روزانه UV نمی‌دهد (در hourly هست)
                'icon' => $api['day']['condition']['code'] ?? null,
                'humidity' => $api['humidity'] ?? null,

                'extra' => $api ?? null,
            ];
        }
        elseif ($timerange === 'today') {
            $data = [
                'hole_id' => $id,
                'location' => new Point($lat, $lng),
                'timerange' => 'daily',
                'created_at' => now(),
                'updated_at' => isset($api['date']) ? $api['date'] : null,

                'max_temp' => $api['day']['maxtemp_c'] ?? null,
                'min_temp' => $api['day']['mintemp_c'] ?? null,
                'wind_speed' => $api['day']['maxwind_kph'] ?? null,
                'rain_chance' => $api['day']['daily_chance_of_rain'] ?? null,
                'snow_chance' =>( $api['day']['daily_chance_of_snow'] ?? 0)*100,
                'uv' => null, // Open-Meteo روزانه UV نمی‌دهد (در hourly هست)
                'icon' => $api['day']['condition']['code'] ?? null,
                'humidity' => $api['humidity'] ?? null,

                'extra' => $api ?? null,
            ];
        }
        elseif ($timerange === 'hour') {
            // اینجا کل آرایه‌ها را ذخیره می‌کنیم و بعداً در فیلتر فقط ۲۴ ساعت بعد را جدا می‌کنیم
            $data = [
                'hole_id'      => $id,
                'location'     => new Point($lat, $lng),
                'timerange'    => 'hour',
                'created_at'   => now(),
                'updated_at'   => now(), // اختیاری: می‌تونی مثلاً اولین زمان hourly را بزاری

                'extra'        => $api ?? null,
            ];
        }
        elseif ($timerange === 'past_hourly') {
            $data = [
                'hole_id'    => $id,
                'location'   => new Point($lat, $lng),
                'timerange'  => 'past_hourly',
                'created_at' => now(),
                'updated_at' => now(),
                'extra'      => $api ?? null,
            ];
        }

        if ($data){
            $q= self::query()->create($data);
            return $q;

        }
        return null;
    }
    private static function GetData($dt,$id, $timerange)
    {
        $data=null;
        $dt = CarbonImmutable::instance($dt); // تبدیل به CarbonImmutable

        $startOfDay = $dt->startOfDay();
        $endOfDay = $dt->endOfDay();

        if ($timerange === 'currently') {
            $data = self::query()
                ->where('timerange', "currently")
                ->where('hole_id', $id)
//                ->where('updated_at',  $dt->format('Y/m/d'))
                ->where('created_at', '>=', $dt->modify('-1 hours'))
                ->where('created_at', '<=', $dt->modify('+5 minute'))
                ->orderBy('id','desc')->first();
        } elseif ($timerange === 'daily') {
            $data = self::query()
                ->where('timerange', "daily")
                ->where('hole_id', $id)
//                ->where('updated_at',  $dt->format('Y/m/d'))
                ->where('created_at', '>=', $dt->modify('-4 hours'))
                ->where('created_at', '<=', $dt->modify('+5 minute'))

                ->orderBy('id',)->first();

        } elseif ($timerange === 'today') {
            $data = self::query()
                ->where('timerange', "today")
                ->where('hole_id', $id)
//                ->where('updated_at',  $dt->format('Y/m/d'))
                ->where('created_at', '>=', $dt->modify('-2 hours'))
                ->where('created_at', '<=', $dt->modify('+5 minute'))

                ->orderBy('id','desc')->first();

        } elseif ($timerange === 'hour') {
            $data = self::query()
                ->where('timerange', "hour")
                ->where('hole_id', $id)
                ->whereBetween('updated_at', [$startOfDay, $endOfDay])
                ->where('created_at', '>=', $dt->modify('-4 hours'))
                ->where('created_at', '<=', $dt->modify('+5 minute'))
                ->orderBy('id','desc')->first();

        }elseif ($timerange === 'past_hourly') {

            $data = self::query()
                ->where('timerange', 'past_hourly')
                ->where('hole_id', $id)
                ->where('created_at', '>=', $dt->modify('-1 hour'))
                ->where('created_at', '<=', $dt->modify('+5 minute'))
                ->orderBy('id', 'desc')
                ->first();
        }
        return $data;
    }

    public static function ForecastCurrent($id,$dt, $lat, $lng)
    {
        $query=self::GetData($dt,$id,'currently');

        if (isset($query)){

            $data=self::filterDataByTimerange($query,'currently');
            return $data;
        }else{
            $data=self::filterDataByTimerange(null,'currently');
            $url = self::buildApiUrl('currently', $lat, $lng);

            // بررسی معتبر بودن URL
            if (!filter_var($url, FILTER_VALIDATE_URL)) {

                return $data; // در صورت نامعتبر بودن URL
            }

            try {

                // ارسال درخواست به URL
                $response = Http::timeout(10) // حداکثر زمان انتظار ۱۰ ثانیه
                ->retry(2, 1000)           // تا ۲ بار تلاش مجدد با فاصله ۱ ثانیه
                ->get($url);


                // بررسی وضعیت پاسخ
                if ($response->successful()) {

                    $json = $response->throw()->json();

                    if (isset($json['current'])){

                        $api= $json['current'];
                        $q=self::storeApiData($api,'currently',$id,$lat, $lng);
                        $data=self::filterDataByTimerange($q,'currently');

                    }
                    return $data; // برگرداندن داده‌ها در صورت موفقیت

                } else {
                    return $data; // برگرداندن null در صورت عدم موفقیت
                }
            } catch (\Exception $e) {

                return $data; // برگرداندن  در صورت بروز خطا
            }

        }

    }
    public static function ForecastPastHourly($id, $dt, $lat, $lng)
    {
        // ابتدا بررسی می‌کنیم که اطلاعات این ایستگاه قبلاً ذخیره شده است یا خیر
        $query = self::GetData($dt, $id, 'past_hourly');

        if ($query) {
            return self::filterDataByTimerange($query, 'past_hourly');
        }

        // مقدار پیش‌فرض در صورت نبود اطلاعات یا بروز خطا
        $data = self::filterDataByTimerange(null, 'past_hourly');

        // ساخت آدرس درخواست API
        $url = self::buildApiUrl('past_hourly', $lat, $lng);

        // بررسی معتبر بودن URL
        if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
            return $data;
        }

        try {

            // ارسال درخواست به Open-Meteo
            $response = Http::timeout(10)
                ->retry(2, 1000)
                ->get($url);

            // بررسی موفقیت درخواست
            if (!$response->successful()) {
                return $data;
            }

            $json = $response->json();


            // اطلاعات ساعتی در کلید hourly قرار دارد
            if (isset($json['hourly']) && is_array($json['hourly'])) {

                $api = $json['hourly'];

                // ذخیره اطلاعات دریافتی
                $q = self::storeApiData(
                    $api,
                    'past_hourly',
                    $id,
                    $lat,
                    $lng
                );

                // استخراج اطلاعات موردنیاز از داده ذخیره‌شده
                if ($q) {
                    $data = self::filterDataByTimerange($q, 'past_hourly');
                }
            }

            return $data;

        } catch (\Throwable $e) {

            return $data;
        }
    }

    public static function ForecastDaily($id,$dt, $lat, $lng)
    {


        $data = [];

        $query = self::GetData($dt, $id, 'daily');

        if (isset($query)){

            //$data[0] = self::filterDataByTimerange($query, 'daily');

            for ($i = 1; $i <= 7; $i++) {

                $query = self::query()
                    ->where('timerange', "daily")
                    ->where('hole_id', $id)
                    ->whereDate('updated_at', $dt->modify($i . 'days')->format('Y/m/d'))
                    ->where('created_at', '>=', $dt->modify('-4 hours'))
                    ->where('created_at', '<=', $dt->modify('+5 minute'))

                    ->orderBy('id','desc')->first();


                if (isset($query)) {


                    $array = self::filterDataByTimerange($query, 'daily');

                    array_push($data, $array);


                }
            }
            return $data;
        }
        else{

            $url = self::buildApiUrl('daily', $lat, $lng);

            // بررسی معتبر بودن URL
            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                $data[0]=self::filterDataByTimerange(null,'daily');

                return $data; // در صورت نامعتبر بودن URL
            }
            else
            {

                try {
                    $data=[];
                    $response = Http::timeout(10) // حداکثر زمان انتظار ۱۰ ثانیه
                    ->retry(2, 1000)           // تا ۲ بار تلاش مجدد با فاصله ۱ ثانیه
                    ->get($url);
                    // بررسی وضعیت پاسخ
                    if ($response->successful()) {


                        $json = $response->throw()->json();
                        if (isset($json['daily'])) {
                            $daily = $json['daily'];
                            $count = count($daily['time']); // تعداد روزها

                            for ($i = 0; $i < $count; $i++) {
                                $api = [
                                    'date' => $daily['time'][$i] ?? null,
                                    'day' => [
                                        'maxtemp_c' => $daily['temperature_2m_max'][$i] ?? null,
                                        'mintemp_c' => $daily['temperature_2m_min'][$i] ?? null,
                                        'maxwind_kph' => $daily['windspeed_10m_max'][$i] ?? null,
                                        'daily_chance_of_rain' => $daily['precipitation_probability_max'][$i] ?? null,
                                        'daily_chance_of_snow' => $daily['snowfall_sum'][$i] ?? null,
                                        'condition' => [
                                            'code' => $daily['weathercode'][$i] ?? null,
                                        ],
                                    ],
                                    'humidity' => $daily['relative_humidity_2m_max'][$i] ?? null,
                                ];



                                $q = self::storeApiData($api, 'daily', $id, $lat, $lng);

                                $array = self::filterDataByTimerange($q, 'daily');


                                array_push($data, $array);
                            }
                        }
                        return $data;

                    } else {
                        return $data; // برگرداندن null در صورت عدم موفقیت
                    }
                }
                catch (\Exception $e) {

                    return $data; // برگرداندن  در صورت بروز خطا
                }
            }
        }

    }
    public static function ForecastToday($id,$dt, $lat, $lng)
    {

        $data = [];

        $query = self::GetData($dt, $id, 'today');



        if (isset($query)){
            $data = self::filterDataByTimerange($query, 'today');

            return $data;
        }
        else{
            $data=self::filterDataByTimerange(null,'today');

            $url = self::buildApiUrl('today', $lat, $lng);

            // بررسی معتبر بودن URL
            if (!filter_var($url, FILTER_VALIDATE_URL)) {

                return $data; // در صورت نامعتبر بودن URL
            }
            else
            {
                try {
                    $response = Http::timeout(10) // حداکثر زمان انتظار ۱۰ ثانیه
                    ->retry(2, 1000)           // تا ۲ بار تلاش مجدد با فاصله ۱ ثانیه
                    ->get($url);
                    // بررسی وضعیت پاسخ
                    if ($response->successful()) {


                        $json = $response->throw()->json();

                        if (isset($json['daily'])) {
                            $daily = $json['daily'];


                                $api = [
                                    'date' => $daily['time'][0] ?? null,
                                    'day' => [
                                        'maxtemp_c' => $daily['temperature_2m_max'][0] ?? null,
                                        'mintemp_c' => $daily['temperature_2m_min'][0] ?? null,
                                        'maxwind_kph' => $daily['windspeed_10m_max'][0] ?? null,
                                        'daily_chance_of_rain' => $daily['precipitation_probability_max'][0] ?? null,
                                        'daily_chance_of_snow' => $daily['snowfall_sum'][0] ?? null,
                                        'condition' => [
                                            'code' => $daily['weathercode'][0] ?? null,
                                        ],
                                    ],
                                    'humidity' => $daily['relative_humidity_2m_max'][0] ?? null,
                                ];

                                $q = self::storeApiData($api, 'today', $id, $lat, $lng);

                            $data = self::filterDataByTimerange($q, 'today');

                        }
                        return $data;

                    } else {
                        return $data; // برگرداندن null در صورت عدم موفقیت
                    }
                }
                catch (\Exception $e) {

                    return $data; // برگرداندن  در صورت بروز خطا
                }
            }
        }

    }
    public static function ForecastHourly($id,$dt, $lat, $lng)
    {

        $query=self::GetData($dt,$id,'hour');


        if (isset($query)){

            $data=self::filterDataByTimerange($query,'hour');

            return $data;

        }else{

            $data = self::filterDataByTimerange(null,'hour');

            $url = self::buildApiUrl('hourly', $lat, $lng);


            // بررسی معتبر بودن URL
            if (!filter_var($url, FILTER_VALIDATE_URL)) {

                return $data; // در صورت نامعتبر بودن URL
            }

            try {
                // ارسال درخواست به URL
                $response = Http::get($url);
                // بررسی وضعیت پاسخ
                if ($response->successful()) {

                    $json = $response->throw()->json();


                    if (isset($json['hourly']))
                    {
                        $apis = $json['hourly'];

                        // فقط یکبار ذخیره کل اطلاعات هارلی
                        self::storeApiData($apis, 'hour', $id, $lat, $lng);
                    }

                    $query_horly=self::GetData($dt,$id,'hour');

                    $data=self::filterDataByTimerange($query_horly,'hour');

                    return $data; // برگرداندن داده‌ها در صورت موفقیت

                } else {
                    return $data; // برگرداندن null در صورت عدم موفقیت
                }
            } catch (\Exception $e) {

                return $data; // برگرداندن  در صورت بروز خطا
            }

        }

    }
    public static function ForecastHourlyBack($id,$dt, $lat, $lng)
    {

        $query=self::GetData($dt,$id,'hour');


        if (isset($query)){

            $data=self::filterDataByTimerange($query,'hour_back');

            return $data;

        }else{

            $data = self::filterDataByTimerange(null,'hour_back');

            $url = self::buildApiUrl('hourly', $lat, $lng);


            // بررسی معتبر بودن URL
            if (!filter_var($url, FILTER_VALIDATE_URL)) {

                return $data; // در صورت نامعتبر بودن URL
            }

            try {
                // ارسال درخواست به URL
                $response = Http::get($url);
                // بررسی وضعیت پاسخ
                if ($response->successful()) {

                    $json = $response->throw()->json();


                    if (isset($json['hourly']))
                    {
                        $apis = $json['hourly'];

                        // فقط یکبار ذخیره کل اطلاعات هارلی
                        self::storeApiData($apis, 'hour', $id, $lat, $lng);
                    }

                    $query_horly=self::GetData($dt,$id,'hour');

                    $data=self::filterDataByTimerange($query_horly,'hour_back');

                    return $data; // برگرداندن داده‌ها در صورت موفقیت

                } else {
                    return $data; // برگرداندن null در صورت عدم موفقیت
                }
            } catch (\Exception $e) {

                return $data; // برگرداندن  در صورت بروز خطا
            }

        }

    }

    public static function ForecastDailyAi($id)
    {
        $hole=Hole::query()->find($id);

        $default = [[
            'date'       =>  null,
            'day'        =>  null,
            'max_temp'   =>  null,
            'min_temp'   =>  null,
            'max_hum'    =>  null,
            'min_hum'    =>  null,
            'sum_rain'   =>  null,
            'mean_wind'  =>  null,
        ]];
        if (!isset($hole))
            return $default;
        $lat = $hole->lat;
        $lon = $hole->lon;


//        $url = 'http://193.186.32.159:8004/forecast?code=' . $id;
        $url = 'http://193.186.32.159:8000/dailyforecast?latitude='.$lat.'&longitude='.$lon;

        try {
            $response = Http::timeout(10)->get($url);


            if ($response->successful()) {
                $json = $response->json();
                //dd($json);

                // بررسی ساختار داده دریافتی
                if (is_array($json) && count($json) > 0) {
                    $data = [];
                    foreach ($json as $day) {

                        $data[] = [
                            'date'       => $day['date'] ?? null,
                            'day'        => $day['day'] ?? null,
                            'max_temp'   => $day['Temp-max'] ?? null,
                            'min_temp'   => $day['Temp-min'] ?? null,
                            'max_hum'    => $day['Hum-max'] ?? null,
                            'min_hum'    => $day['Hum-min'] ?? null,
                            'sum_rain'   => $day['Rain'] ?? null,
                            'mean_wind'  => $day['Wind-max'] ?? null,
                        ];
                    }
                    return $data;
                }
            }
        } catch (\Exception $e) {
            // Log::error("API Error: " . $e->getMessage());
        }

        // در صورت خطا یا خالی بودن داده‌ها
        return $default;
    }

}
