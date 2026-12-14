<?php

namespace App\Models;

use App\Http\Integrations\AccuWeather\AccuWeatherConnector;
use App\Http\Integrations\AccuWeather\Requests\Locations\GeopositionSearchRequest;
use App\Repository\TempRepository;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use DateTimeImmutable;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;
use ReflectionException;
use Sammyjo20\Saloon\Exceptions\SaloonException;
use Sammyjo20\Saloon\Exceptions\SaloonRequestException;
use function verta;

class
Hole extends Model
{
    use HasSpatial;

    protected $table = 'holes';

    protected $guarded = ['id'];

    protected $casts = [
        'location' => Point::class,
        'is_active' => 'bool',
        'need_refresh' => 'bool',
        'PumpStatus' => 'bool',
        'accuweather_location_data' => 'array',
    ];

    public function device(): HasOne
    {
        return $this->hasOne(Device::class, 'id', 'Dev_Id');
    }

    public function getGifPathAttribute()
    {
        return File::getFilePath($this['gif_file_id']);
    }
    public function getvoicePathAttribute()
    {
        return File::getFilePath($this['voice_file_id']);
    }

    public function getGifUrlAttribute()
    {
        return File::getFileUrl($this['gif_file_id']);
    }
    public function getVoiceUrlAttribute()
    {
        return File::getFileUrl($this['voice_file_id']);
    }

    public function getUidAttribute($value)
    {
        if ($value) return $value;

        $uuid = Str::uuid();
        $this->update(['uid' => $uuid]);

        return $uuid;
    }

    public function getGifDatetimeAttribute()
    {
        return File::query()->where('id', $this['gif_file_id'])->value('updated_at');
    }

    public function agriculs(): HasManyThrough
    {
        return $this->hasManyThrough(Agricul::class, Agrihole::class, 'hid', 'id', 'id', 'agid');
    }

    public function agents(): HasManyThrough
    {
        return $this->hasManyThrough(Agent::class, Agenthole::class, 'hole_id', 'id', 'id', 'agent_id');
    }

    public function owners(): HasMany
    {
        return $this->hasMany(Owner::class, 'hid', 'id');
    }


    public function pieces(): HasManyThrough
    {
        return $this->hasManyThrough(Piece::class, Owner::class, 'hid', 'owner_id', 'id');
    }

    public function township(): BelongsTo
    {
        return $this->belongsTo(Township::class);
    }

    //refactor pointer

    public function getIcon()
    {

        $pirAlert = PIRAlert::query()->where('hid', $this['id'])->where('datetime', '>', now()->subDay())->orderBy('id', 'desc')->count() > 0 ? 1 : 0;
        $device = Device::query()->find($this['Dev_Id']);

        if (!$device) return asset('images/icons/0.png');

        $acStatus = $this['AcStatus'];
        $pumpStatus = $this['PumpStatus'];
        $status = $this['Status'];
        $antennaIsGood = $device['Last_Antena_Percent'] > 40 ? 1 : 0;
        $batteryIsGood = $device['Battry_Charge'] > 2.8 ? 1 : 0;
        $simChargeIsGood = $device['Latest_Sim_Charge'] > 100 ? 1 : 0;
        $listRequest = ListRequest::query()->where('hid', $this['id'])->where('isSeen', 0)->count() > 0 ? 1 : 0;

        $forecast = false;
        $forecast |= ForecastAgriculPublic::query()->where('hole_id', $this['id'])->whereNotNull('accepted_at')->where('created_at', '>', now()->subDay(1))->exists();
        $forecast |= ForecastAgriculTechnical::query()->where('hole_id', $this['id'])->whereNotNull('accepted_at')->where('created_at', '>', now()->subDay(1))->exists();

        if ($acStatus == 0)
            return asset('images/icons/14.png');

        if ($pumpStatus == 1) {

            if ($antennaIsGood == 0) //anten
                return asset('images/icons/1.png');

            if ($batteryIsGood == 0) //battery
                return asset('images/icons/3.png');

            if ($status == 1) //addi
                return asset('images/icons/4.png');

            if ($forecast) // hoshdar havashenasi
                return asset('images/icons/5.png');

            if ($batteryIsGood == 0) //battery
                return asset('images/icons/6.png');

            if ($simChargeIsGood = 0) //hoshdar etebar
                return asset('images/icons/10.png');

            if ($pirAlert) //hoshdar dozdgir chah
                return asset('images/icons/11.png');

            if ($listRequest) //darkhast sabt shod
                return asset('images/icons/12.png');

            if (false) //todo : hoshdar kambood ab
                return asset('images/icons/13.png');

            if (false) //todo : hoshdar ghabz bargh chah
                return asset('images/icons/15.png');

            if (false) //todo : navasanate bargh
                return asset('images/icons/16.png');

        } else {

            if ($antennaIsGood == 0) //anten
                return asset('images/icons/2.png');

            if ($batteryIsGood == 0) //battery
                return asset('images/icons/8.png');

            if ($status == 1)
                return asset('images/icons/7.png');

            if ($simChargeIsGood = 0) //hoshdar etebar
                return asset('images/icons/9.png');

        }

        return asset('images/IconInfo.png');
    }

    public function getLastTempDateTimeText()
    {

        return verta($this->getLastTempDateTimeString())->formatJalaliDatetime();
    }

    public function getLastTempDateTimeString()
    {

        return TempRepository::getLastTempDateTimeString($this->id) ?? date('Y-m-d H:i:s');
    }

    public function getActivationToggleStatusText()
    {
        return !$this->is_active ? 'فعال' : 'غیرفعال';
    }

    public function getVIPToggleStatusText()
    {
        return !$this->need_refresh ? 'VIP' : 'معمولی';
    }


    public function toggleActivation()
    {
        $this->update(['is_active' => !$this->is_active]);
    }

    public function toggleVIP()
    {
        $this->update(['need_refresh' => !$this->need_refresh]);
    }

    public function togglePumpStatus()
    {
        $this->update(['PumpStatus' => !$this->PumpStatus]);
    }

    public function getMaxHabbehAttribute()
    {
        return ($this->Dang ?? 6) * 16;
    }

    public function getIconstate($hole): string
    {


        $pirAlert = PIRAlert::where('hid', $this['hid'])->where('datetime', '>', now()->subDay())->orderBy('id', 'desc')->count() > 0 ? 1 : 0;
//        $hole = $this->hole;

        if (!$hole) return 'ثبت نشده';

        $acStatus = $hole['AcStatus'];
        $pumpStatus = $hole['PumpStatus'];
        $status = $hole['Status'];
        $antennaIsGood = $this['Last_Antena_Percent'] > 40 ? 1 : 0;
        $batteryIsGood = $this['Battry_Charge'] > 2.8 ? 1 : 0;
        $simChargeIsGood = $this['Latest_Sim_Charge'] > 100 ? 1 : 0;
        $listRequest = ListRequest::query()->where('hid', $this['hid'])->where('isSeen', 0)->count() > 0 ? 1 : 0;

        $forecast = false;
        $forecast |= ForecastAgriculPublic::query()->where('hole_id', $this['hid'])->whereNotNull('accepted_at')->where('created_at', '>', now()->subDay())->exists();
        $forecast |= ForecastAgriculTechnical::query()->where('hole_id', $this['hid'])->whereNotNull('accepted_at')->where('created_at', '>', now()->subDay())->exists();

        if ($acStatus == 0)
            return 'قطع - خاموش';

        if ($pumpStatus == 1) {

            if ($antennaIsGood == 0) //anten
                return 'وصل-پمپ روشن-هشدار آنتن دهی';

            if ($batteryIsGood == 0) //battery
                return 'وصل-پمپ روشن-هشدارباطری';

            if ($status == 1) //addi
                return 'وصل-خاموش-هشدارآنتن دهی';

            if ($forecast) // hoshdar havashenasi
                return 'وصل-پمپ روشن-عادی';

            if ($batteryIsGood == 0) //battery
                return 'وصل-خاموش-هشدارباتری';

            if ($simChargeIsGood = 0) //hoshdar etebar
                return 'وصل-پمپ روشن-هشداراعتبار';

            if ($pirAlert) //hoshdar dozdgir chah
                return 'وصل-پمپ روشن-هشداردزدگیر';

            if ($listRequest) //darkhast sabt shod
                return 'وصل-پمپ روشن-درخواست ثبت شد';

//            if (false) //todo : hoshdar kambood ab
//                return asset('images/icons/13.png');
//
//            if (false) //todo : hoshdar ghabz bargh chah
//                return asset('images/icons/15.png');
//
//            if (false) //todo : navasanate bargh
//                return asset('images/icons/16.png');

            return 'وصل-پمپ روشن-هشدارنوسانات برق';

        } else {

            if ($antennaIsGood == 0) //anten
                return 'وصل-پمپ خاموش-هشدارآنتن دهی';

            if ($batteryIsGood == 0) //battery
                return 'وصل-پمپ خاموش-هشدارباطری';

            if ($status == 1)
                return 'وصل-پمپ خاموش-عادی';

            if ($simChargeIsGood = 0) //hoshdar etebar
                return 'وصل-پمپ خاموش-هشداراعتبار';

        }

        return '';
    }
    public function Is_soilmoisture($piece_id=null)
    {
        $count=DevicesSoilmoisture::query()
            ->where('hole_id', $this->id);
        if ($piece_id){
            $count->where('piece_id', $piece_id);
        }

        return $count->count() ?? 0;
    }
    public function Get_soilmoisture($piece_id=null)
    {
        return DevicesSoilmoisture::query()->where('hole_id', $this->id)->where('piece_id', $piece_id)->first() ?? null;
    }

    public function get_data_loger()
    {
        return Device::query()->find($this->Dev_Id) ?? 0;
    }

    public function HasDevice()
    {
        $device = Device::query()->find($this->Dev_Id);
        if (isset($device)) {

            $this->HasDevice = 1;
            $this->save();
            return $this->HasDevice;
        } else {

            $this->HasDevice = 0;
            $this->save();
            return $this->HasDevice;
        }

    }

    /**
     * @throws ReflectionException
     * @throws GuzzleException
     * @throws SaloonException
     * @throws SaloonRequestException
     */
    public function getAccuweatherLocationKeyAttribute($key)
    {
        return null;
        if ($key) return $key;

        $con = new AccuWeatherConnector();
        $req = new GeopositionSearchRequest($this->lat, $this->lon);
        $res = $con->send($req)->throw()->json();

        $this->update(['accuweather_location_key' => $res['Key'], 'accuweather_location_data' => $res]);

        return $res['Key'];
    }

    public function ForecastDaily_Ai( DateTimeImmutable $dt)
    {

        $id = $this->id;
        $lat = $this->lat;
        $lon = $this->lon;

        $cacheKey = "WeatherAi:Daily1:$id:LastCacheReset$lat.$lon";

        $resetKey = "WeatherAi:Daily1:$id:LastCacheReset$lat.$lon"; // کلید برای زمان آخرین پاکسازی
        // بررسی اگر ساعت ۱۲ شب است
        $now = new DateTimeImmutable();
        $currentHour = $now->format('H');

        if ($currentHour === '00' && Cache::get($resetKey) !== $now->format('Y-m-d')) {
            Cache::forget($cacheKey); // پاک کردن کش
            Cache::put($resetKey, $now->format('Y-m-d'), 24 * 3600); // ثبت تاریخ پاکسازی
        }



        $data =Cache::remember($cacheKey, 4*3600, function () use ($id, $dt) {

            return WeatherApi::ForecastDailyAi($id);
        });
        return $data ?: null;

    }

    public function forecastDaily(DateTimeImmutable $dt): array
    {
//        return WeatherForecast::forecastDaily($dt, $this->lat, $this->lon, $this->accuweather_location_key);

        return [];
//        $lat = $this->lat;
//        $lon = $this->lon;
//        $accuweather_location_key = $this->accuweather_location_key;
//        $id = $this->id;
//
//        Cache::remember("WeatherForecast:HoleForecastDaily:$id:Cache", 4 * 60 * 60, function () use ($id, $dt, $lat, $lon, $accuweather_location_key) {
//
//            dispatch(function () use ($id, $dt, $lat, $lon, $accuweather_location_key) {
//                Cache::put("WeatherForecast:HoleForecastDaily:$id:CacheValue", WeatherForecast::forecastDaily($dt, $lat, $lon, $accuweather_location_key));
//            });
//
//            return true;
//        });
//
//        return Cache::get("WeatherForecast:HoleForecastDaily:$id:CacheValue", []);
    }

    public function forecastHourly(DateTimeImmutable $dt): array
    {

//        return WeatherForecast::forecastHourly($dt, $this->lat, $this->lon, $this->accuweather_location_key);

        return [];
//        $lat = $this->lat;
//        $lon = $this->lon;
//        $accuweather_location_key = $this->accuweather_location_key;
//        $id = $this->id;
//
//        Cache::remember("WeatherForecast:HoleForecastHourly:$id:Cache", 4 * 60 * 60, function () use ($id, $dt, $lat, $lon, $accuweather_location_key) {
//
//            dispatch(function () use ($id, $dt, $lat, $lon, $accuweather_location_key) {
//                Cache::put("WeatherForecast:HoleForecastHourly:$id:CacheValue", WeatherForecast::forecastHourly($dt, $lat, $lon, $accuweather_location_key));
//            });
//
//            return true;
//        });
//
//        return Cache::get("WeatherForecast:HoleForecastHourly:$id:CacheValue", []);
    }

    public function currentConditions(): array
    {
        return [];
//        $lat = $this->lat;
//        $lon = $this->lon;
//        $accuweather_location_key = $this->accuweather_location_key;
//        $id = $this->id;
//
//        Cache::remember("WeatherForecast:HoleCurrentCondition:$id:Cache", 4 * 60 * 60, function () use ($id, $lat, $lon, $accuweather_location_key) {
//
//            dispatch(function () use ($id, $lat, $lon, $accuweather_location_key) {
//                Cache::put("WeatherForecast:HoleCurrentCondition:$id:CacheValue", WeatherForecast::currentConditions($lat, $lon, $accuweather_location_key));
//            });
//
//            return true;
//        });
//
//        return Cache::get("WeatherForecast:HoleCurrentCondition:$id:CacheValue", []);
    }
    public function forecastHourly__weatherApi(DateTimeImmutable $dt): array
    {
//        return WeatherForecast::forecastHourly($dt, $this->lat, $this->lon, $this->accuweather_location_key);

        $lat = $this->lat;
        $lon = $this->lon;
        $accuweather_location_key = $this->accuweather_location_key;
        $id = $this->id;

        Cache::remember("WeatherForecast:HoleForecastHourly:$id:Cache", 4 * 60 * 60, function () use ($id, $dt, $lat, $lon, $accuweather_location_key) {

            dispatch(function () use ($id, $dt, $lat, $lon, $accuweather_location_key) {
                Cache::put("WeatherForecast:HoleForecastHourly:$id:CacheValue", WeatherForecast::forecastHourly($dt, $lat, $lon, $accuweather_location_key));
            });

            return true;
        });

        return Cache::get("WeatherForecast:HoleForecastHourly:$id:CacheValue", []);
    }

    public function currentConditions_weatherApi()
    {
        $lat = $this->lat;
        $lon = $this->lon;
        $accuweather_location_key = $this->accuweather_location_key;
        $id = $this->id;

        Cache::remember("WeatherForecast:HoleCurrentCondition:$id:Cache", 4 * 60 * 60, function () use ($id, $lat, $lon, $accuweather_location_key) {

            dispatch(function () use ($id, $lat, $lon, $accuweather_location_key) {
                Cache::put("WeatherForecast:HoleCurrentCondition:$id:CacheValue", WeatherForecast::currentConditions($lat, $lon, $accuweather_location_key));
            });

            return true;
        });

        return Cache::get("WeatherForecast:HoleCurrentCondition:$id:CacheValue", []);
    }

    public function ForecastCurrent_weatherApi(DateTimeImmutable $dt)
    {

        $lat = $this->lat;
        $lon = $this->lon;
        $id = $this->id;

        $cacheKey = "WeatherApi:ForecastCurrent:$id:CacheValue$lat.$lon";

        $defultdata=WeatherApi::filterDataByTimerange(null,'currently');

        $resetKey = "WeatherApi:ForecastCurrent:$id:LastCacheReset$lat.$lon"; // کلید برای زمان آخرین پاکسازی
        // بررسی اگر ساعت ۱۲ شب است
        $now = new DateTimeImmutable();
        $currentHour = $now->format('H');

        if ($currentHour === '00' && Cache::get($resetKey) !== $now->format('Y-m-d')) {
            Cache::forget($cacheKey); // پاک کردن کش
            Cache::put($resetKey, $now->format('Y-m-d'), 24 * 3600); // ثبت تاریخ پاکسازی
        }


        $data= Cache::remember($cacheKey, 3600, function () use ($id, $dt, $lat, $lon) {

            return WeatherApi::ForecastCurrent($id, $dt, $lat, $lon);
        });

        return $data ?: $defultdata;
    }
    public function ForecastPastHourly_weatherApi(DateTimeImmutable $dt)
    {

        $lat = $this->lat;
        $lon = $this->lon;
        $id = $this->id;

        $cacheKey = "WeatherApi:ForecastPastHourly:$id:CacheValue$lat.$lon";

        $defultdata=WeatherApi::filterDataByTimerange(null,'past_hourly');


        $data= Cache::remember($cacheKey, 600, function () use ($id, $dt, $lat, $lon) {

            return WeatherApi::ForecastPastHourly($id, $dt, $lat, $lon);
        });

        return $data ?: $defultdata;
    }
    public function ForecastDaily_weatherApi(DateTimeImmutable $dt)
    {
        $lat = $this->lat;
        $lon = $this->lon;
        $id = $this->id;

        $cacheKey = "WeatherApi:ForecastDaily:$id:CacheValue$lat.$lon";
        $defultdata=WeatherApi::filterDataByTimerange(null,'daily');

        $resetKey = "WeatherApi:ForecastDaily1:$id:LastCacheReset$lat.$lon"; // کلید برای زمان آخرین پاکسازی
        // بررسی اگر ساعت ۱۲ شب است
        $now = new DateTimeImmutable();
        $currentHour = $now->format('H');

        if ($currentHour === '00' && Cache::get($resetKey) !== $now->format('Y-m-d')) {
            Cache::forget($cacheKey); // پاک کردن کش
            Cache::put($resetKey, $now->format('Y-m-d'), 24 * 3600); // ثبت تاریخ پاکسازی
        }


        $data =Cache::remember($cacheKey, 2*3600, function () use ($id, $dt, $lat, $lon) {

            return WeatherApi::ForecastDaily($id, $dt, $lat, $lon);
        });
        return $data ?: $defultdata;
    }

    public function ForecastToday_weatherApi(DateTimeImmutable $dt)
    {
        $lat = $this->lat;
        $lon = $this->lon;
        $id = $this->id;

        $cacheKey = "WeatherApi:Forecasttoday:$id:CacheValue$lat.$lon";
        $defultdata=WeatherApi::filterDataByTimerange(null,'daily');

        $resetKey = "WeatherApi:Forecasttoday:$id:LastCacheReset$lat.$lon"; // کلید برای زمان آخرین پاکسازی
        // بررسی اگر ساعت ۱۲ شب است
        $now = new DateTimeImmutable();
        $currentHour = $now->format('H');

        if ($currentHour === '00' && Cache::get($resetKey) !== $now->format('Y-m-d')) {
            Cache::forget($cacheKey); // پاک کردن کش
            Cache::put($resetKey, $now->format('Y-m-d'), 24 * 3600); // ثبت تاریخ پاکسازی
        }


        $data =Cache::remember($cacheKey, 2*3600, function () use ($id, $dt, $lat, $lon) {

            return WeatherApi::ForecastToday($id, $dt, $lat, $lon);
        });
        return $data ?: $defultdata;
    }

    public function data_hourly($data)
    {
        $currentDateTime = now(); // تاریخ و زمان کنونی
        $currentHour = $currentDateTime->hour; // ساعت کنونی

        $filteredData = [];
        $found = false; // برای مشخص کردن اینکه آیا مقدار معتبر پیدا شده است یا نه


        foreach ($data as $item) {
            if (isset($item['time'])){
                $itemDateTime = \Carbon\Carbon::parse($item['time']);

                // اگر ساعت برابر یا بیشتر از ساعت کنونی باشد
                if ($itemDateTime->hour >= $currentHour) {
                    $found = true; // مقدار معتبر پیدا شد
                }

                // اگر مقدار معتبر پیدا شد، آن را به آرایه جدید اضافه کنید
                if ($found) {
                    $filteredData[] = $item;
                }

            }
        }
        return $filteredData??$data; // بازگشت آرایه فیلتر شده


    }
    public function data_hourly_back($data)
    {

        $currentDateTime = now();

        $filteredData = [];

        foreach ($data as $item) {
            if (isset($item['time'])) {
                $itemDateTime = \Carbon\Carbon::parse($item['time']);

                // فقط مقادیر گذشته تا زمان فعلی
                if ($itemDateTime->lessThanOrEqualTo($currentDateTime)) {
                    $filteredData[] = $item;
                }
            }
        }

        return !empty($filteredData) ? $filteredData : $data;


    }
    public function ForecastHourly_weatherApi(DateTimeImmutable $dt)
    {

        $lat = $this->lat;
        $lon = $this->lon;
        $id = $this->id;

        $defultdata=WeatherApi::filterDataByTimerange(null,'hour');

        $cacheKey = "WeatherApi:Forec1astHourly:$id:CacheValue$lat.$lon";
        $resetKey = "WeatherApi:ForecastHourly:$id:LastCacheReset$lat.$lon"; // کلید برای زمان آخرین پاکسازی


        // بررسی اگر ساعت ۱۲ شب است
        $now = new DateTimeImmutable();
        $currentHour = $now->format('H');

        if ($currentHour === '00' && Cache::get($resetKey) !== $now->format('Y-m-d')) {
            Cache::forget($cacheKey); // پاک کردن کش
            Cache::put($resetKey, $now->format('Y-m-d'), 24 * 3600); // ثبت تاریخ پاکسازی
        }

        $data=Cache::remember($cacheKey, 4*3600, function () use ($id, $dt, $lat, $lon) {

            return WeatherApi::ForecastHourly($id, $dt, $lat, $lon);
        });
        $data_hour=$this->data_hourly($data);
        return $data_hour ?: $defultdata;
    }
    public function ForecastHourlyBack_weatherApi(DateTimeImmutable $dt)
    {

        $lat = $this->lat;
        $lon = $this->lon;
        $id = $this->id;

        $defultdata=WeatherApi::filterDataByTimerange(null,'hour_back');

        $cacheKey = "WeatherApi:Forec1astHourlyBack:$id:CacheValue$lat.$lon";
        $resetKey = "WeatherApi:ForecastHourlyBack:$id:LastCacheReset$lat.$lon"; // کلید برای زمان آخرین پاکسازی


        // بررسی اگر ساعت ۱۲ شب است
        $now = new DateTimeImmutable();
        $currentHour = $now->format('H');

        if ($currentHour === '00' && Cache::get($resetKey) !== $now->format('Y-m-d')) {
            Cache::forget($cacheKey); // پاک کردن کش
            Cache::put($resetKey, $now->format('Y-m-d'), 24 * 3600); // ثبت تاریخ پاکسازی
        }

        $data=Cache::remember($cacheKey, 4*3600, function () use ($id, $dt, $lat, $lon) {

            return WeatherApi::ForecastHourlyBack($id, $dt, $lat, $lon);
        });
        $data_hour=$this->data_hourly_back($data);
        return $data_hour ?: $defultdata;
    }
    public function getLastTempDateTime()
    {
        $rec = HoleTemp::query()
            ->whereHole($this->id)
            ->orderBy('Date', 'desc')
            ->orderBy('Time', 'desc')
            ->first();
        if (!isset($rec)) return null;

        if (!$rec['Date'] || !$rec['Time']) return null;

        return verta($rec['Date'] . ' ' . $rec['Time'])->format('Y/m/d H:i');

    }
    public function GetLastLight($data=null)
    {
        $hour = Carbon::now()->hour;
        if ($hour >= 18 || $hour < 6) {

            return null;
        }
        if ($data) {
            $threeHoursAgo = Carbon::parse($data)->subHours(3);
            $light = DataLight::query()
                ->where('hole_id', $this->id)
                ->whereBetween('created_at', [$threeHoursAgo, $data])
                ->orderBy('id', 'desc')
                ->first();

        } else {
            $light = DataLight::query()->where('hole_id', $this->id)
                ->orderBy('id', 'desc')
                ->first();


        }
        return $light ?? null;
    }

    public function GetLastLightValue($data=null)
    {
        $hour = Carbon::now()->hour;
        if ($hour >= 18 || $hour < 6) {
            return 0;
        }
        if ($data){
            $threeHoursAgo = Carbon::parse($data)->subHours(3);
            $light = DataLight::query()
                ->where('hole_id', $this->id)
                ->whereBetween('created_at', [$threeHoursAgo, $data])
                ->orderBy('id', 'desc')
                ->first();

        }else{
            $light=DataLight::query()->where('hole_id',$this->id)->orderBy('id','desc')->first();

        }
        return isset($light)?$light->value : '';

    }
    public function GetLastWindDegreesValue($data=null)
    {
        $wind_degrees=HoleWindDirection::query()->where('hole_id',$this->id)->orderBy('id','desc')->first();
        return isset($wind_degrees)?$wind_degrees->degreeToDirection($wind_degrees->value) : '';

    }

    public function GetLastPressure()
    {
        $pressure=DataPressure::query()->where('hole_id',$this->id)->orderBy('id','desc')->first();
        return isset($pressure)?$pressure: null;
    }
    public function GetLastPressureValue()
    {
        $pressure=DataPressure::query()->where('hole_id',$this->id)->orderBy('id','desc')->first();
        return isset($pressure)?$pressure->value : '';
    }
    public function GetLastDewPoint()
    {
        $dew_point_val=null;
        $rotobat=$this['LastRotobat'];
        $temp=$this['LastTemp'];

        if ($temp&&$rotobat)
        $dew_point_val = \App\CodeBase\Formulas\Formulas::dewPoint($temp, $rotobat / 100);

        return $dew_point_val?round($dew_point_val,1):'--';
    }
    public function holetemp()
    {
        return $this->belongsTo(HoleTemp::class, 'hid');
    }
    public function GetPadideGhaleb($getwind=true,$getrain=true,$getsarma=true)
    {

        $time=verta()->subHours(24)->format('H:i');
        $timestamp=verta()->subHours(24)->timestamp;

        $padideh=null;
        $wind=null;
        $rain=null;
        $possibility=null;

        if ($getrain) {
            $rain = HoleRain::query()
                ->orderBy('id')
                ->where('hole_id', $this->id)
                ->where('start_rain','>=',date('Y-m-d H:i',$timestamp ))
                ->whereBetween('start_rain', [date('Y-m-d H:i', verta()->subHours(24)->timestamp), date('Y-m-d H:i')])
                ->groupby('amount_rain','start_rain','end_rain')
                ->pluck('amount_rain')
                ->sum();
            if ($rain) {
                $padideh = 'بارش باران ';
                $padideh .= $rain . 'mm' . PHP_EOL;
            }
        }

        if ($getwind) {
            $wind = \App\Models\DeviceAlert::query()
                ->where('hid', $this->id)
                ->orderBy('Date')
                ->orderBy('Time')
                ->whereBetween('Date', [date('Y-m-d', verta()->subHours(24)->timestamp), date('Y-m-d')
                ])
                ->where(function ($query) {
                    $query->whereTime('Time', '>=', verta()->subHours(24)->format('H:i:s'))
                        ->orWhere(function ($query) {
                            $query->whereDate('Date', '=', date('Y-m-d'))
                                ->whereTime('Time', '<=', date('H:i:s'));
                        });
                })
                ->where('Alart_Type', 'MAX_WIND')
                ->pluck('Value')->first();

            if ($wind) {
                if ($padideh) $padideh .= " ، ";

                $padideh .= 'سرعت باد ';
                $padideh .= $wind . 'km/s' . PHP_EOL;
            }
        }


        if ($getsarma) {
            $possibility = EmpiricalFrostbiteHistory::query()
                ->where('hole_id', $this->id)
                ->whereBetween('created_at', [date('Y-m-d H:i', verta()->subHours(24)->timestamp), date('Y-m-d H:i')])

//                ->where('created_at', '>=', date('Y-m-d H:i', $timestamp))
                ->pluck('possibility')->first();

            if ($possibility) {
                if ($padideh) $padideh .= " ، ";

                $padideh .= 'سرمازدگی با ضریب احتمال  ';
                $padideh .= $possibility . '%' . PHP_EOL;
            }
        }

        return $padideh;

    }
    // تعریف رابطه با مدل HoleTemp
    public function temps()
    {
        return $this->hasMany(HoleTemp::class, 'hid', 'id');
    }

    // تعریف رابطه با مدل HoleRotobat
    public function rotobats()
    {
        return $this->hasMany(HoleRotobat::class, 'hid', 'id');
    }

    // تعریف رابطه با مدل HoleWind
    public function winds()
    {
        return $this->hasMany(HoleWind::class, 'hid', 'id');
    }

    // تعریف رابطه با مدل HoleRain
    public function rains()
    {
        return $this->hasMany(HoleRain::class, 'hole_id', 'id');
    }
    public function IsWaterLevel($owner_id)
    {
        $device=null;
        $dev=OwnerWaterLevel::query()->where('owner_id', $owner_id)->first();
        if ($dev)
            $device=DevicesWaterLevel::query()->where('hole_id', $this->id)->where('id', $dev->device_id)->count();

        return $device?? 0;
    }
    public function GetWaterLevel($owner_id)
    {
        $device=null;
        $dev=OwnerWaterLevel::query()->where('owner_id', $owner_id)->first();
        if ($dev)
        $device=DevicesWaterLevel::query()->where('hole_id', $this->id)->where('id', $dev->device_id)->first();
        return $device ;
    }

    public function GetNameGif()
    {
      $user=Admin::query()->find($this->user_id_gif);
      if (isset($user))
          return $user->Name.' '.$user->Lname;
      else
          return '';

    }

//    public function GetPadideGhaleb()
//    {
//
//        $padideh=null;
//        $wind=null;
//        $rain=null;
//        $possibility=null;
//
//        $rain = HoleRain::query()
//            ->orderBy('id')
//            ->where('hole_id', $this->id)
//            ->where('start_rain','>=',date('Y-m-d H:i', verta()->subHours(24)->timestamp))
//            ->groupby('amount_rain','start_rain','end_rain')
//            ->pluck('amount_rain')
//            ->sum();
//
//
//        $wind = \App\Models\DeviceAlert::query()
//            ->where('hid', $this->id)
//            ->orderBy('Date')
//            ->orderBy('Time')
//            ->whereDate('Date',  date('Y-m-d', verta()->subHours(24)->timestamp))
//            ->whereTime('Time', '>=', verta()->subHours(24)->format('H:i'))
//            ->where('Alart_Type','MAX_WIND')
//            ->pluck('Value')->first();
//
//        $possibility=EmpiricalFrostbiteHistory::query()
//            ->where('hole_id', $this->id)
//            ->where('created_at', '>=',date('Y-m-d H:i', verta()->subHours(24)->timestamp))
//            ->pluck('possibility')->first();
//
//        if ($rain)
//        {
//            $padideh = 'بارش باران ';
//            $padideh .= $rain . 'mm' .PHP_EOL;
//        }
//        if ($wind)
//        {
//            if ($padideh) $padideh.=" ، ";
//
//            $padideh .= 'سرعت باد ';
//            $padideh .= $wind . 'km/s' .PHP_EOL;
//        }
//        if ($possibility)
//        {
//            if ($padideh) $padideh.=" ، ";
//
//            $padideh .= 'سرمازدگی با ضریب احتمال  ';
//            $padideh .= $possibility  . '%' .PHP_EOL;
//        }
//
//        return $padideh;
//
//    }

public function PercentSarmazadegi()
{

    $percentSarmazadegi = null;
    $calc = \Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator::calculate($this, (now()->hour < 6) ? now()->subDay()->toDateString() : now()->toDateString());

    try {
        if($calc->hasError()){
            $percentSarmazadegi = "منتظر داده هواشناسی";
        }
        else {
            $percentSarmazadegi = $calc->getValue()->getPossibility() . "%";
        }
    }
    catch (Exception $e){
        $percentSarmazadegi = " خطا ";
    }
    return $percentSarmazadegi;

}
public function NavasanJave($piece)
{
    if (isset($piece->level)&&($piece->level->temp_fluctuation_min&&$piece->level->temp_fluctuation_max)){
            $min = HoleTemp::query()
                ->whereDate('Date',now()->subDay())
                ->where('hid', $this->id)
                ->where('temp', '<=', $piece->level->temp_fluctuation_min)
                ->exists();

            $max = HoleTemp::query()
                ->whereDate('Date',now()->subDay())
                ->where('hid', $this->id)
                ->where('temp', '>=', $piece->level->temp_fluctuation_max)
                ->exists();

            if ($min & $max)
                return 1;
            else
                return 0;
    }
    return 0;
}

}
