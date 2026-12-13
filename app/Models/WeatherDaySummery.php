<?php

namespace App\Models;

use App\Http\Integrations\OpenWeatherMap\OpenWeatherMapConnector;
use App\Http\Integrations\OpenWeatherMap\Requests\DaySummeryRequest;
use DateTimeImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class WeatherDaySummery extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'weather_day_summery';
    protected $guarded = ['id'];

    public static function getOrFetch(int $hole_id, DateTimeImmutable $date)
    {

        self::query()->raw('SET TRANSACTION ISOLATION LEVEL READ COMMITTED');

        $record = self::query()->where('hole_id', $hole_id)->whereDate('created_at', $date)->first();


        if (!$record) {
            $hole = Hole::query()->select(['lat', 'lon'])->where('id', $hole_id)->first();

            $req = new DaySummeryRequest($hole->lat, $hole->lon, $date);

            $res = $req->send();

            $res->throw();

            $data = $res->json();

            $values = [
                'hole_id' => $hole_id,
                'lat' => $hole->lat,
                'lon' => $hole->lon,

                'tz' => $data['tz'],
                'created_at' => $data['date'],
                'humidity' => $data['humidity']['afternoon'],
                'pressure' => $data['pressure']['afternoon'],
                'cloud_cover' => $data['cloud_cover']['afternoon'],
                'precipitation' => $data['precipitation']['total'],
                'temp_min' => $data['temperature']['min'],
                'temp_max' => $data['temperature']['max'],
                'wind_max_speed' => $data['wind']['max']['speed'],
                'wind_max_dir' => $data['wind']['max']['direction'],
            ];

            self::query()->insert($values);

            $record = self::query()->where('hole_id', $hole_id)->whereDate('created_at', $date)->first();
        }

        return $record;
    }
}
