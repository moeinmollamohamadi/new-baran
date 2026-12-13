<?php

namespace App\Models;

use App\Http\Integrations\AccuWeather\AccuWeatherConnector;
use App\Http\Integrations\AccuWeather\Requests\Locations\GeopositionSearchRequest;
use App\Http\Integrations\Satplat\Requests\SatplatAddFarm;
use App\Http\Integrations\Satplat\SatplatConnector;
use Carbon\Carbon;
use DateTimeImmutable;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\DateTime\JalaliDateTimeConditionChecker;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Objects\Polygon;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;
use ReflectionException;
use Sammyjo20\Saloon\Exceptions\SaloonException;
use Sammyjo20\Saloon\Exceptions\SaloonRequestException;
use App\Models\TaskUser;


class Piece extends Model
{
    use HasSpatial;

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'bool',
        'location' => Point::class,
        'field' => Polygon::class,
        'accuweather_location_data' => 'array',
    ];

    public static function getAllAvailableLevelServices(): array
    {
        return GrowLevelService::query()->pluck('name')->toArray();
    }

    public function getLevelServicesAttribute($value)
    {
        return json_decode($value, true);
    }

    public function setLevelServicesAttribute($value)
    {
        $this->attributes['level_services'] = json_encode($value);
    }

    public function scopeWhereHasLevelService($query, $service)
    {
        return $query->whereRaw("JSON_CONTAINS(level_services, '[\"$service\"]')");
    }

    public function scopeValid($query)
    {
        return $query
            ->whereNotNull('product_id')
            ->whereNotNull('owner_id')
            ->whereNotNull('gdd_date');
    }

    public function scopeWhereLevel($query, $level_id)
    {
        return $query->where('last_level_id', $level_id);
    }

    public function scopeWhereLevelIn($query, $level_ids)
    {
        return $query->whereIn('last_level_id', $level_ids);
    }

    public function getActivationStatusText()
    {
        return $this->is_active ? 'فعال' : 'غیرفعال';
    }

    public function getActivationToggleStatusText()
    {
        return !$this->is_active ? 'فعال' : 'غیرفعال';
    }

    public function toggleActivation()
    {
        $this->update(['is_active' => !$this->is_active]);
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'pid');
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function hole()
    {
        return $this->belongsTo(Hole::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function level()
    {

        return $this->belongsTo(ProductGrowLevel::class, 'last_level_id');
    }

    public function soil()
    {
        return $this->belongsTo(SoilType::class, 'soil_type_id');
    }

    public function levelhistory()
    {
        return $this->belongsTo(GrowLevelHistory::class, 'piece_id');
    }

    public function pieceab()
    {
        return $this->hasMany(AbPieces::class);
    }

    public function isLevelSet(): bool
    {
        $datetime_condition = (new JalaliDateTimeConditionChecker())
            ->MonthsOfYear([12, 1, 2, 3])
            ->DayOfWeek(7)
            ->check();

        if (!$datetime_condition) return true;

        $finalLevel = ProductGrowLevel::query()->whereProduct($this->product_id)->whereGDD(PHP_INT_MAX)->first();
        $currentLevel = $this->level;

        if (!$finalLevel || !$currentLevel) return true;

        return $finalLevel->id != $currentLevel->id;
    }
    public function tasks_done()
    {
        return $this->hasMany(TaskUser::class, 'piece_id')
            ->where('done_at', 1); // فقط وضعیت انجام شده، بدون فیلتر روی user_id
    }


    public function getSatPlatIdAttribute($id)
    {
//        if (!$id) {
//
//            $con = new SatplatConnector();
//            $req = new SatplatAddFarm("piece:{$this->id}", $this->field->toWkt());
//            $res = $con->send($req)->throw()->json();
//
//            $id = $res['id'];
//
//            $this->update(['sat_plat_id' => $id]);
//        }

        return $id;
    }

    public function GetColor($daily)
    {
//        $temp = $daily->temp->day;
//
//        if ($temp <= 0)
//            return '#3b82f680';
//        elseif ($temp <= 0 && $temp >= 10)
//            return '#27a62499';
//        elseif ($temp < 10 && $temp >= 25)
//            return '#f3ea008a';
//        elseif ($temp > 25)
//            return '#de00149e';
//        else
        return '#009ef3';

    }

    public function GetTempColor($lat, $lon)
    {

        $value = Cache::remember('GetTempColor1' . $lat . $lon, 86400, function () use ($lat, $lon) {
            $api = ApiJson::query()
                ->where('lat', $lat)
                ->where('lon', $lon)
                ->first();

            if (isset($api) && Carbon::parse($api->created_at)->diffInDays() == 0) {
                $daily = json_decode($api->json)->daily[0];
                $color = $this->GetColor($daily);

            } else {
                $content = Forecast::forecast($lat, $lon)->getObject();

                if (!$content) return '';

                if (isset($api)) {
                    $api->delete();
                }

                $api = ApiJson::query()->create([
                    'lat' => $lat,
                    'lon' => $lon,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'json' => json_encode($content)
                ]);

                $daily = $content['daily'][0];
                $color = $this->GetColor($daily);

            }
            return $color;
        });

        return $value;


    }

    public function SoilName()
    {
        $name = SoilType::query()->find($this->soil_type_id);
        return $name->name ?? null;
    }

    public function GrowLevelDay()
    {

        /////دوره مرحله رشد 230 روزه میباشد این تابع محاسبه میکند که روزچندم از مرحله رشد میباشد
        if ($this->level) {
            $growLevels = ProductGrowLevel::query()
                ->where('product_id', $this->product->id)
                ->orderBy('sum_gdd');

            $count = 230 / $growLevels->count();
            $growLevels = $growLevels->get();

            $count_day = 0;
            foreach ($growLevels as $growLevel) {
                if ($growLevel->id == $this->level->id) {
                    break;
                } else {
                    $count_day += $count;
                }
            }

            if ($count_day == 0)
                return $count;
            else if ($count_day > 230)
                return 230;
            else
                return (int)$count_day;

        } else {
            return 'ثبت نشده';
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
//        if ($key) {
//            return $key;
//        }
//
//        try {
//            $con = new AccuWeatherConnector();
//            $req = new GeopositionSearchRequest($this->location->latitude, $this->location->longitude);
//            $res = $con->send($req)->throw()->json();
//
//            $this->update([
//                'accuweather_location_key' => $res['Key'],
//                'accuweather_location_data' => $res
//            ]);
//
//            return $res['Key'];
//        } catch (\Exception $e) {
//            \Log::error('AccuWeather API error: ' . $e->getMessage());
//            return null;
//        }
    }

    public function forecastDaily(DateTimeImmutable $dt): array
    {
        return [];
//        return WeatherForecast::forecastDaily($dt, $this->location->latitude, $this->location->longitude, $this->accuweather_location_key);
    }

    public function forecastHourly(DateTimeImmutable $dt): array
    {
        return [];
//        return WeatherForecast::forecastHourly($dt, $this->location->latitude, $this->location->longitude, $this->accuweather_location_key);
    }

    public function currentConditions(): array
    {
        return [];
//        return WeatherForecast::currentConditions($this->lat, $this->lon, $this->accuweather_location_key);
    }
}
