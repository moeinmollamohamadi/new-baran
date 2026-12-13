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

class OldWeatherForecast extends Model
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

    public function scopeEffectiveAt($q, $dt, $accuracy = 10)
    {
        return $q->whereRaw('ABS(TIMESTAMPDIFF(MINUTE,effective_at, ?)) <= ?', [$dt->format('Y-m-d H:i:s'), $accuracy]);
    }

    public function scopeMaxDataAge($q, $maxAge = 120)
    {
        return $q->whereRaw('ABS(TIMESTAMPDIFF(MINUTE,created_at, ?)) <= ?', [now()->format('Y-m-d H:i:s'), $maxAge]);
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
        if (now()->diffInDays($dt) > 5) throw new Exception('forecasting more than 5 days is not supported!');

        $query = OldWeatherForecast::query()
            ->selectRaw("*, ({$dt->getTimestamp()} - `created_at`) as age, ({$dt->getTimestamp()} - `effective_at`) as accuracy")
            ->bridge()
            ->near($lat, $lng)
            ->where('timerange', "daily")
//            ->whereDate("effective_at", $dt->format('Y-m-d'))
//            ->maxDataAge(13 * 60)
            ->orderByAgeAndAccuracy($dt);

        $last = $query
            ->first();

        if (!$last) $last = self::forecastBridgeDaily($query, $lat, $lng, $accuweather_location_key);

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


        $query = OldWeatherForecast::query()
            ->accuweather()
            ->near($lat, $lng)
            ->where('timerange', "daily")
            ->whereDate("effective_at", $dt->format('Y-m-d'))
//            ->maxDataAge(13 * 60)
            ->orderByAgeAndAccuracy($dt);

        $lastAccu = $query
            ->first();

        if (!$lastAccu) $lastAccu = self::forecastAccuweatherDaily($query, $lat, $lng, $accuweather_location_key);

        $query = OldWeatherForecast::query()
            ->weatherApi()
            ->near($lat, $lng)
            ->where('timerange', "daily")
            ->whereDate("effective_at", $dt->format('Y-m-d'))
//            ->maxDataAge(13 * 60)
            ->orderByAgeAndAccuracy($dt);

        $lastWeatherApi = $query
            ->first();

        if (!$lastWeatherApi) $lastWeatherApi = self::forecastWeatherApi($query, $lat, $lng);


        if (!$lastAccu || !$lastWeatherApi) return [];

        return [
            'min_temp' => ($lastWeatherApi->min_temp + $lastAccu->min_temp) / 2,
            'max_temp' => ($lastWeatherApi->max_temp + $lastAccu->max_temp) / 2,
            'wind_speed' => ($lastWeatherApi->wind_speed + $lastAccu->wind_speed) / 2,
            'wind_degrees' => ($lastWeatherApi->wind_degrees + $lastAccu->wind_degrees) / 2,
            'rain_chance' => ($lastWeatherApi->rain_chance + $lastAccu->rain_chance) / 2,
            'snow_chance' => ($lastWeatherApi->snow_chance + $lastAccu->snow_chance) / 2,

            'extra_accuweather' => $lastAccu->extra,
            'extra_weather_api' => $lastWeatherApi->extra,
        ];

        return [
            'min_temp' => ($lastAccu->min_temp + $lastAccu->min_temp) / 2,
            'max_temp' => ($lastAccu->max_temp + $lastAccu->max_temp) / 2,
            'wind_speed' => ($lastAccu->wind_speed + $lastAccu->wind_speed) / 2,
            'wind_degrees' => ($lastAccu->wind_degrees + $lastAccu->wind_degrees) / 2,
            'rain_chance' => ($lastAccu->rain_chance + $lastAccu->rain_chance) / 2,
            'snow_chance' => ($lastAccu->snow_chance + $lastAccu->snow_chance) / 2,

            'extra_accuweather' => $lastAccu->extra,
//            'extra_windy' => $lastWindy->extra,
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
    public static function forecastHourly(DateTimeImmutable $dt, float $lat, float $lng, string $accuweather_location_key): array
    {
        if (now()->diffInHours($dt) > 12) throw new Exception('forecasting more than 12 hours is not supported!');
        if (now()->diffInHours($dt) <= 1 && now()->hour == $dt->format('H')) throw new Exception('forecasting current time is not supported!');

        $query = OldWeatherForecast::query()
            ->selectRaw("*, ({$dt->getTimestamp()} - `created_at`) as age, ({$dt->getTimestamp()} - `effective_at`) as accuracy")
            ->bridge()
            ->near($lat, $lng)
            ->where('timerange', "hourly")
//            ->whereDate("effective_at", $dt->format('Y-m-d'))
//            ->where("effective_at", 'like', $dt->format('Y-m-d H:%'))
            //            ->maxDataAge(6 * 60)
            ->orderByAgeAndAccuracy($dt);

        $last = $query
            ->first();

        if (!$last) $last = self::forecastBridgeDaily($query, $lat, $lng, $accuweather_location_key);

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


        $query = OldWeatherForecast::query()
            ->accuweather()
            ->near($lat, $lng)
            ->where('timerange', "hourly")
            ->whereDate("effective_at", $dt->format('Y-m-d'))
            ->where("effective_at", 'like', $dt->format('Y-m-d H:%'))
            //            ->maxDataAge(6 * 60)
            ->orderByAgeAndAccuracy($dt);

        $lastAccu = $query
            ->first();

        if (!$lastAccu) $lastAccu = self::forecastAccuweatherHourly($query, $lat, $lng, $accuweather_location_key);

        $query = OldWeatherForecast::query()
            ->weatherApi()
            ->near($lat, $lng)
            ->where('timerange', "hourly")
            ->whereDate("effective_at", $dt->format('Y-m-d'))
            ->where("effective_at", 'like', $dt->format('Y-m-d H:%'))
//            ->maxDataAge(6 * 60)
            ->orderByAgeAndAccuracy($dt);

        $lastWeatherApi = $query
            ->first();

        if (!$lastWeatherApi) $lastWeatherApi = self::forecastWeatherApi($query, $lat, $lng);

        if (!$lastAccu || !$lastWeatherApi) return [];

        return [
            'min_temp' => ($lastWeatherApi->min_temp + $lastAccu->min_temp) / 2,
            'max_temp' => ($lastWeatherApi->max_temp + $lastAccu->max_temp) / 2,
            'wind_speed' => ($lastWeatherApi->wind_speed + $lastAccu->wind_speed) / 2,
            'wind_degrees' => ($lastWeatherApi->wind_degrees + $lastAccu->wind_degrees) / 2,
            'rain_chance' => ($lastWeatherApi->rain_chance + $lastAccu->rain_chance) / 2,
            'snow_chance' => ($lastWeatherApi->snow_chance + $lastAccu->snow_chance) / 2,

            'extra_accuweather' => $lastAccu->extra,
            'extra_weather_api' => $lastWeatherApi->extra,
        ];

        return [
            'min_temp' => ($lastAccu->min_temp + $lastAccu->min_temp) / 2,
            'max_temp' => ($lastAccu->max_temp + $lastAccu->max_temp) / 2,
            'wind_speed' => ($lastAccu->wind_speed + $lastAccu->wind_speed) / 2,
            'wind_degrees' => ($lastAccu->wind_degrees + $lastAccu->wind_degrees) / 2,
            'rain_chance' => ($lastAccu->rain_chance + $lastAccu->rain_chance) / 2,
            'snow_chance' => ($lastAccu->snow_chance + $lastAccu->snow_chance) / 2,

            'extra_accuweather' => $lastAccu->extra,
//            'extra_windy' => $lastWindy->extra,
        ];
    }

    /**
     * @param float $lat
     * @param float $lng
     * @param string $accuweather_location_key
     * @return array
     * @throws Exception
     */
    public static function currentConditions(float $lat, float $lng, string $accuweather_location_key): array
    {
        $now = now()->toDateTimeImmutable();

        $query = OldWeatherForecast::query()
            ->selectRaw("*, ({$now->getTimestamp()} - `created_at`) as age, ({$now->getTimestamp()} - `effective_at`) as accuracy")
            ->bridge()
            ->near($lat, $lng)
            ->where('timerange', "currently")
//            ->effectiveAt($now, 60)
//            ->maxDataAge(6 * 60)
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


        $query = OldWeatherForecast::query()
            ->accuweather()
            ->near($lat, $lng)
            ->where('timerange', "currently")
            ->effectiveAt($now, 60)
//            ->maxDataAge(6 * 60)
            ->orderByAgeAndAccuracy($now);

        $lastAccu = $query
            ->first();

        if (!$lastAccu) $lastAccu = self::currentConditionsAccuweather($query, $lat, $lng, $accuweather_location_key);

        $query = OldWeatherForecast::query()
            ->weatherApi()
            ->near($lat, $lng)
            ->where('timerange', "currently")
            ->effectiveAt($now, 60)
//            ->maxDataAge(6 * 60)
            ->orderByAgeAndAccuracy($now);

        $lastWeatherApi = $query
            ->first();

        if (!$lastWeatherApi) $lastWeatherApi = self::currentConditionsWeatherApi($query, $lat, $lng);

        if (!$lastAccu || !$lastWeatherApi) return [];

        return [
            'min_temp' => ($lastWeatherApi->min_temp + $lastAccu->min_temp) / 2,
            'max_temp' => ($lastWeatherApi->max_temp + $lastAccu->max_temp) / 2,
            'wind_speed' => ($lastWeatherApi->wind_speed + $lastAccu->wind_speed) / 2,
            'wind_degrees' => ($lastWeatherApi->wind_degrees + $lastAccu->wind_degrees) / 2,
            'rain_chance' => ($lastWeatherApi->rain_chance + $lastAccu->rain_chance) / 2,
            'snow_chance' => ($lastWeatherApi->snow_chance + $lastAccu->snow_chance) / 2,

            'extra_accuweather' => $lastAccu->extra,
            'extra_weather_api' => $lastWeatherApi->extra,
        ];

        return [
            'min_temp' => ($lastAccu->min_temp + $lastAccu->min_temp) / 2,
            'max_temp' => ($lastAccu->max_temp + $lastAccu->max_temp) / 2,
            'wind_speed' => ($lastAccu->wind_speed + $lastAccu->wind_speed) / 2,
            'wind_degrees' => ($lastAccu->wind_degrees + $lastAccu->wind_degrees) / 2,
            'rain_chance' => ($lastAccu->rain_chance + $lastAccu->rain_chance) / 2,
            'snow_chance' => ($lastAccu->snow_chance + $lastAccu->snow_chance) / 2,

            'extra_accuweather' => $lastAccu->extra,
//            'extra_windy' => $lastWindy->extra,
        ];
    }

    public static function currentConditionsAccuweather($query, $lat, $lng, $accuweather_location_key)
    {
        $con = new AccuWeatherConnector();

        $req = new CurrentConditionsRequest($accuweather_location_key);

        try {
            $data = $con->send($req)->throw()->json();

            foreach ($data as $d) {

                OldWeatherForecast::query()
                    ->create([
                        'location' => new Point($lat, $lng),
                        'provider' => 'accuweather',
                        'timerange' => 'currently',
                        'created_at' => now(),
                        'effective_at' => Carbon::parse($d['LocalObservationDateTime'])->format('Y-m-d H:i:s'),

                        'rain_chance' => in_array($d['PrecipitationType'], ["Rain", "Mixed"]) ? 1 : 0, // mm
                        'snow_chance' => in_array($d['PrecipitationType'], ["Rain", "Mixed"]) ? 0 : 1, // cm
                        'min_temp' => $d['Temperature']['Metric']['Value'] + self::random(), // c
                        'max_temp' => $d['Temperature']['Metric']['Value'] + self::random(), // c
                        'wind_speed' => $d['Wind']['Speed']['Metric']['Value'], // km/h
                        'wind_degrees' => $d['Wind']['Direction']['Degrees'], // degree

                        'extra' => $d,
                    ]);
            }
        } catch (Exception) {
        }

        return $query->first();
    }

    public static function currentConditionsWeatherApi($query, $lat, $lng)
    {
        $con = new WeatherApiConnector();

        $req = new WeatherApiCurrentRequest("$lat,$lng");

        try {
            $data = $con->send($req)->throw()->json();


            OldWeatherForecast::query()
                ->create([
                    'location' => new Point($lat, $lng),
                    'provider' => 'weather-api',
                    'timerange' => 'currently',
                    'created_at' => now(),
                    'effective_at' => Carbon::parse($data['current']['last_updated'])->format('Y-m-d H:i:s'),

                    'rain_chance' => ($data['current']['precip_mm'] ?? 0) > 0 ? 1 : 0,
                    'snow_chance' => ($data['current']['precip_mm'] ?? 0) > 0 ? 1 : 0,
                    'min_temp' => $data['current']['temp_c'] ?? 0, // c
                    'max_temp' => $data['current']['temp_c'] ?? 0, // c
                    'wind_speed' => $data['current']['wind_kph'], // km/h
                    'wind_degrees' => $data['current']['wind_degree'], // degree

                    'extra' => $data,
                ]);

        } catch (Exception) {
        }

        return $query->first();
    }

    public static function forecastAccuweatherHourly($query, $lat, $lng, $accuweather_location_key)
    {
        $con = new AccuWeatherConnector();

        $req = new HourlyForecast12HourRequest($accuweather_location_key);

        try {
            $data = $con->send($req)->throw()->json();

            foreach ($data as $d) {

                OldWeatherForecast::query()
                    ->create([
                        'location' => new Point($lat, $lng),
                        'provider' => 'accuweather',
                        'timerange' => 'hourly',
                        'created_at' => now(),
                        'effective_at' => Carbon::parse($d['DateTime'])->format('Y-m-d H:i:0'),

                        'rain_chance' => ((int)$d['RainProbability']) / 100,
                        'snow_chance' => ((int)$d['SnowProbability']) / 100,
                        'min_temp' => $d['Temperature']['Value'] + self::random(), // c
                        'max_temp' => $d['Temperature']['Value'] + self::random(), // c
                        'wind_speed' => $d['Wind']['Speed']['Value'], // km/h
                        'wind_degrees' => $d['Wind']['Direction']['Degrees'], // degree

                        'extra' => $d,
                    ]);
            }
        } catch (Exception) {
        }

        return $query->first();
    }

    public static function forecastWeatherApi($query, $lat, $lng)
    {
        $con = new WeatherApiConnector();

        $req = new WeatherApiForecastRequest("$lat,$lng");

        try {
            $data = $con->send($req)->throw()->json();

            foreach ($data['forecast']['forecastday'] as $day) {

                OldWeatherForecast::query()
                    ->create([
                        'location' => new Point($lat, $lng),
                        'provider' => 'weather-api',
                        'timerange' => 'daily',
                        'created_at' => now(),
                        'effective_at' => Carbon::parse($day['date'])->format('Y-m-d 0:0:0'),

                        'rain_chance' => $day['daily_chance_of_rain'],
                        'snow_chance' => $day['daily_chance_of_snow'],

                        'min_temp' => $day['mintemp_c'], // c
                        'max_temp' => $day['maxtemp_c'], // c

                        'wind_speed' => $day['maxwind_kph'], // km/h
                        'wind_degrees' => null, // degree

                        'extra' => $day,
                    ]);

                foreach ($day['hour'] as $d) {

                    OldWeatherForecast::query()
                        ->create([
                            'location' => new Point($lat, $lng),
                            'provider' => 'waetherapi',
                            'timerange' => 'hourly',
                            'created_at' => now(),
                            'effective_at' => Carbon::parse($d['time'])->format('Y-m-d H:i:0'),

                            'rain_chance' => $d['chance_of_rain'],
                            'snow_chance' => $d['chance_of_snow'],
                            'min_temp' => $d['temp_c'], // c
                            'max_temp' => $d['temp_c'], // c
                            'wind_speed' => $d['wind_kph'], // km/h
                            'wind_degrees' => $d['wind_degree'], // degree

                            'extra' => $d,
                        ]);
                }
            }
        } catch (Exception) {
        }

        return $query->first();
    }

    public static function forecastBridgeDaily($query, $lat, $lng, $accuweather_location_key)
    {
        $json = Http::get("http://new.kavoshgaran.org/daily?lat={$lat}&lng={$lng}&location={$accuweather_location_key}")
            ->throw()->json();

        OldWeatherForecast::query()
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

        return $query->first();
    }

    public static function forecastBridgeHourly($query, $lat, $lng, $accuweather_location_key)
    {
        $json = Http::get("http://new.kavoshgaran.org/hourly?lat={$lat}&lng={$lng}&location={$accuweather_location_key}")
            ->throw()->json();

        OldWeatherForecast::query()
            ->create([
                'location' => new Point($lat, $lng),
                'provider' => 'bridge',
                'timerange' => 'hourly',
                'created_at' => now(),
                'effective_at' => Carbon::parse($json['effective_at']),

                'rain_chance' => $json['rain_chance'],
                'snow_chance' => $json['snow_chance'],
                'min_temp' => $json['min_temp'], // c
                'max_temp' => $json['max_temp'], // c
                'wind_speed' => $json['wind_speed'], // km/h
                'wind_degrees' => $json['wind_degrees'], // degree

                'extra' => ['extra_accuweather' => $json['extra_accuweather'], 'extra_weatherapi' => $json['extra_weatherapi']],
            ]);

        return $query->first();
    }

    public static function forecastBridgeCurrent($query, $lat, $lng, $accuweather_location_key)
    {
        $json = Http::get("http://new.kavoshgaran.org/current?lat={$lat}&lng={$lng}&location={$accuweather_location_key}")
            ->throw()->json();

        OldWeatherForecast::query()
            ->create([
                'location' => new Point($lat, $lng),
                'provider' => 'bridge',
                'timerange' => 'currently',
                'created_at' => now(),
                'effective_at' => Carbon::parse($json['effective_at'])->format('Y-m-d H:i:s'),

                'rain_chance' => $json['rain_chance'],
                'snow_chance' => $json['snow_chance'],
                'min_temp' => $json['min_temp'], // c
                'max_temp' => $json['max_temp'], // c
                'wind_speed' => $json['wind_speed'], // km/h
                'wind_degrees' => $json['wind_degrees'], // degree

                'extra' => ['extra_accuweather' => $json['extra_accuweather'], 'extra_weatherapi' => $json['extra_weatherapi']],
            ]);

        return $query->first();
    }

    public static function forecastAccuweatherDaily($query, $lat, $lng, $accuweather_location_key)
    {
        $con = new AccuWeatherConnector();

        $req = new DailyForecast5DayRequest($accuweather_location_key);

        try {
            $data = $con->send($req)->throw()->json();

            foreach ($data['DailyForecasts'] as $d) {

                OldWeatherForecast::query()
                    ->create([
                        'location' => new Point($lat, $lng),
                        'provider' => 'accuweather',
                        'timerange' => 'daily',
                        'created_at' => now(),
                        'effective_at' => Carbon::parse($d['Date'])->format('Y-m-d 0:0:0'),

                        'rain_chance' => max(((int)$d['Day']['RainProbability']) / 100, ((int)$d['Night']['RainProbability']) / 100),
                        'snow_chance' => max(((int)$d['Day']['SnowProbability']) / 100, ((int)$d['Night']['SnowProbability']) / 100),
                        'min_temp' => $d['Temperature']['Minimum']['Value'] + self::random(), // c
                        'max_temp' => $d['Temperature']['Maximum']['Value'] + self::random(), // c
                        'wind_speed' => max((float)$d['Day']['Wind']['Speed']['Value'], (float)$d['Night']['Wind']['Speed']['Value']), // km/h
                        'wind_degrees' => max((float)$d['Day']['Wind']['Direction']['Degrees'], (float)$d['Night']['Wind']['Direction']['Degrees']), // degree

                        'extra' => $d,
                    ]);

            }
        } catch (Exception) {
        }

        return $query->first();
    }

//    public function forecastWindyHourly($query, $lat, $lng, $accuweather_location_key)
//    {
//        $con = new AccuWeatherConnector();
//
//        $req = new HourlyForecast12HourRequest($accuweather_location_key);
//
//        $data = $con->send($req)->throw()->json();
//
//        foreach ($data as $d) {
//            WeatherForecast::query()
//                ->create([
//                    'location' => new Point($lat, $lng),
//                    'provider' => 'accuweather',
//                    'timerange' => 'hourly',
//                    'created_at' => now(),
//                    'effective_at' => Carbon::parse($d['DateTime']),
//
//                    'rain_chance' => $d['Rain']['Value'], // mm
//                    'snow_chance' => $d['Snow']['Value'], // cm
//                    'min_temp' => $d['Temperature']['value'], // c
//                    'max_temp' => $d['Temperature']['value'], // c
//                    'wind_speed' => $d['Wind']['Speed']['Value'], // km/h
//                    'wind_degrees' => $d['Wind']['Direction']['Degrees'], // degree
//
//                    'extra' => $d,
//                ]);
//        }
//
//        return $query->first();
//    }

    /**
     * @throws Exception
     */
    public static function random(): float
    {
        return (random_int(0, 14) - 7) / 10.0;
    }
}
