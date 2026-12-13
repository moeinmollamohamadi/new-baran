<?php

namespace App\Models;

use App\Http\Integrations\AccuWeather\AccuWeatherConnector;
use App\Http\Integrations\AccuWeather\Requests\CurrentConditions\CurrentConditionsRequest;
use App\Http\Integrations\AccuWeather\Requests\Forecasts\DailyForecast10DayRequest;
use App\Http\Integrations\AccuWeather\Requests\Forecasts\DailyForecast15DayRequest;
use App\Http\Integrations\AccuWeather\Requests\Forecasts\DailyForecast5DayRequest;
use App\Http\Integrations\AccuWeather\Requests\Forecasts\HourlyForecast120HourRequest;
use App\Http\Integrations\AccuWeather\Requests\Forecasts\HourlyForecast12HourRequest;
use App\Http\Integrations\AccuWeather\Requests\Forecasts\HourlyForecast72HourRequest;
use App\Http\Integrations\WeatherApi\Requests\WeatherApiCurrentRequest;
use App\Http\Integrations\WeatherApi\Requests\WeatherApiForecastRequest;
use App\Http\Integrations\WeatherApi\WeatherApiConnector;
use Carbon\Carbon;
use DateTimeImmutable;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use MatanYadaev\EloquentSpatial\Objects\Point;

class WeatherForecast extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $table = "weather_forecasts";
    protected $guarded = ['id'];
    protected $casts = [
        'location' => Point::class,
        'extra' => 'array',
    ];

    public function scopeBridge($q)
    {
        return $q->where('provider', 'bridge');
    }

    public function scopeAccuweather($q)
    {
        return $q->where('provider', 'accuweather');
    }

    public function scopeWeatherApi($q)
    {
        return $q->where('provider', 'weather-api');
    }

    public function scopeWindy($q)
    {
        return $q->where('provider', 'windy');
    }

    public function scopeAccuweatherLocation($q, $location_key)
    {
        return $q->where('accuweather_location_key', $location_key);
    }

    public function scopeNear($q, $lat, $lng)
    {
        return $q->distance($lat, $lng, 5000);
    }

    public function scopeDistance($q, $lat, $lng, $distance)
    {
        return $q->whereRaw("ST_Distance( {$this->table}.location, POINT($lng, $lat) ) <= {$distance}");
    }

    public function scopeMinAccuracy($q, $dt, $accuracy = 600)
    {
        return $q->whereRaw('ABS(? - `created_at`) <= ?', [$dt->getTimestamp(), $accuracy]);
    }

    public function scopeMaxAge($q, $dt, $maxAge = 3600)
    {
        return $q->whereRaw('(? - `created_at`) <= ?', [$dt->getTimestamp(), $maxAge]);
    }

    public function scopeOrderByAgeAndAccuracy($q, $dt)
    {
        return $q->orderByDesc('created_at')
            ->orderBy('accuracy')->orderBy('age');
    }

    /**
     * @param DateTimeImmutable $dt
     * @param float $lat
     * @param float $lng
     * @param string $accuweather_location_key
     * @return array
     * @throws Exception
     */
    public static function forecastDaily(DateTimeImmutable $dt, float $lat, float $lng, string $accuweather_location_key): array
    {
        $now = now()->toDateTimeImmutable();

        if (now()->diffInDays($dt) > 5) throw new Exception('forecasting more than 5 days is not supported!');

        $query = self::query()
            ->selectRaw("`min_temp`, `max_temp`, `wind_speed`, `wind_degrees`, `rain_chance`, `snow_chance`, `extra`, ({$now->getTimestamp()} - `created_at`) as `age`, ABS({$dt->getTimestamp()} - `effective_at`) as `accuracy`")
            ->bridge()
            ->near($lat, $lng)
            ->where('timerange', "daily")
            ->maxAge($now, 12 * 60 * 60)
            ->orderByAgeAndAccuracy($dt);

        $last = $query
            ->first();

        if (!$last) $last = self::forecastBridgeDaily($query, $lat, $lng, $accuweather_location_key,$dt);

        if (!$last) return [];

        return [
            'min_temp' => $last->min_temp,
            'max_temp' => $last->max_temp,
            'wind_speed' => $last->wind_speed,
            'wind_degrees' => $last->wind_degrees,
            'rain_chance' => $last->rain_chance,
            'snow_chance' => $last->snow_chance,

            'extra_accuweather' => $last->extra['extra_accuweather'],
            'extra_weatherapi' => $last->extra['extra_weatherapi'],
        ];
    }

    /**
     * @param DateTimeImmutable $dt
     * @param float $lat
     * @param float $lng
     * @param string $accuweather_location_key
     * @return array
     * @throws Exception
     */
    public static function forecastHourly(DateTimeImmutable $dt, float $lat, float $lng, string $accuweather_location_key)
    {
        return null;
        $now = now()->toDateTimeImmutable();

        if (now()->diffInHours($dt) > 12) throw new Exception('forecasting more than 12 hours is not supported!');
        if (now()->diffInHours($dt) <= 1 && now()->hour == $dt->format('H')) throw new Exception('forecasting current time is not supported!');

        $query = self::query()
            ->selectRaw("`min_temp`, `max_temp`, `wind_speed`, `wind_degrees`, `rain_chance`, `snow_chance`, `extra`, ({$now->getTimestamp()} - `created_at`) as `age`, ABS({$dt->getTimestamp()} - `effective_at`) as `accuracy`")
            ->bridge()
            ->near($lat, $lng)
            ->where('timerange', "hourly")
            ->maxAge($now, 1 * 60 * 60)
            ->orderByAgeAndAccuracy($dt);

        $last = $query
            ->first();

        if (!$last) $last = self::forecastBridgeHourly($query, $lat, $lng, $accuweather_location_key,$dt);

        if (!$last) return [];

        return [
            'min_temp' => $last->min_temp,
            'max_temp' => $last->max_temp,
            'wind_speed' => $last->wind_speed,
            'wind_degrees' => $last->wind_degrees,
            'rain_chance' => $last->rain_chance,
            'snow_chance' => $last->snow_chance,

            'extra_accuweather' => $last->extra['extra_accuweather'],
            'extra_weatherapi' => $last->extra['extra_weatherapi'],
        ];
    }

    /**
     * @param float $lat
     * @param float $lng
     * @param string $accuweather_location_key
     * @return array
     * @throws Exception
     */
    public static function currentConditions(float $lat, float $lng, string $accuweather_location_key)
    {
return null;

        $now = now()->toDateTimeImmutable();

        $query = self::query()
            ->selectRaw("`min_temp`, `max_temp`, `wind_speed`, `wind_degrees`, `rain_chance`, `snow_chance`, `extra`, ({$now->getTimestamp()} - `created_at`) as `age`, ABS({$now->getTimestamp()} - `effective_at`) as `accuracy`")
            ->bridge()
            ->near($lat, $lng)
            ->where('timerange', "currently")
            ->maxAge($now, 2 * 60 * 60)
            ->orderByAgeAndAccuracy($now);

        $last = $query
            ->first();

        if (!$last) $last = self::forecastBridgeCurrent($query, $lat, $lng, $accuweather_location_key);

        if (!$last) return [];

        return [
            'min_temp' => $last->min_temp,
            'max_temp' => $last->max_temp,
            'wind_speed' => $last->wind_speed,
            'wind_degrees' => $last->wind_degrees,
            'rain_chance' => $last->rain_chance,
            'snow_chance' => $last->snow_chance,

            'extra_accuweather' => $last->extra['extra_accuweather'],
            'extra_weatherapi' => $last->extra['extra_weatherapi'],
        ];
    }

    public static function forecastBridgeDaily($query, $lat, $lng, $accuweather_location_key,$dt)
    {
        return null;

        $json = Http::get("http://new.kavoshgaran.org/daily?lat={$lat}&lng={$lng}&location={$accuweather_location_key}&time={$dt->format('c')}")
            ->throw()->json();

        self::query()
            ->create([
                'location' => new Point($lat, $lng),
                'provider' => 'bridge',
                'timerange' => 'daily',
                'created_at' => now(),
                'effective_at' => Carbon::parse($json['effective_at'])->format('Y-m-d 0:0:0'),

                'rain_chance' => $json['rain_chance'],
                'snow_chance' => $json['snow_chance'],
                'min_temp' => $json['min_temp'], // c
                'max_temp' => $json['max_temp'], // c
                'wind_speed' => $json['wind_speed'], // km/h
                'wind_degrees' => $json['wind_degrees'], // degree

                'extra' => ['extra_accuweather' => $json['extra_accuweather'], 'extra_weatherapi' => $json['extra_weatherapi']],
            ]);

        return $query? $query->first():null;
    }

    public static function forecastBridgeHourly($query, $lat, $lng, $accuweather_location_key, $dt)
    {
        return null;

        $json = Http::get("http://new.kavoshgaran.org/hourly?lat={$lat}&lng={$lng}&location={$accuweather_location_key}&time={$dt->format('c')}")
            ->throw()->json();

        self::query()
            ->create([
                'location' => new Point($lat, $lng),
                'provider' => 'bridge',
                'timerange' => 'hourly',
                'created_at' => now(),
                'effective_at' =>isset($json['effective_at'])? Carbon::parse($json['effective_at']):[],

                'rain_chance' =>isset($json['rain_chance'])? $json['rain_chance']:null,
                'snow_chance' =>isset($json['snow_chance'])? $json['snow_chance']:null,
                'min_temp' => isset($json['min_temp'])? $json['min_temp']:null, // c
                'max_temp' =>isset($json['max_temp'])? $json['max_temp']:null, // c
                'wind_speed' =>isset($json['wind_speed'])? $json['wind_speed']:null, // km/h
                'wind_degrees' =>isset($json['wind_degrees'])? $json['wind_degrees']:null, // degree

                'extra' => ['extra_accuweather' =>isset($json['extra_accuweather'])? $json['extra_accuweather']:null, 'extra_weatherapi' =>isset($json['extra_accuweather'])?  $json['extra_weatherapi']:null],
            ]);

        return $query? $query->first():null;
    }

    public static function forecastBridgeCurrent($query, $lat, $lng, $accuweather_location_key)
    {

        $json = Http::get("http://new.kavoshgaran.org/current?lat={$lat}&lng={$lng}&location={$accuweather_location_key}")
            ->throw()->json();

        self::query()
            ->create([
                'location' => new Point($lat, $lng),
                'provider' => 'bridge',
                'timerange' => 'currently',
                'created_at' => now(),
                'effective_at' =>$json['effective_at']? Carbon::parse($json['effective_at'])->format('Y-m-d H:i:s'):[],

                'rain_chance' => $json['rain_chance'],
                'snow_chance' => $json['snow_chance'],
                'min_temp' => $json['min_temp'], // c
                'max_temp' => $json['max_temp'], // c
                'wind_speed' => $json['wind_speed'], // km/h
                'wind_degrees' => $json['wind_degrees'], // degree

                'extra' => ['extra_accuweather' => $json['extra_accuweather'], 'extra_weatherapi' => $json['extra_weatherapi']],
            ]);

        return $query? $query->first():null;
    }

    /**
     * @throws Exception
     */
    public static function random(): float
    {
        return (random_int(0, 14) - 7) / 10.0;
    }
}
