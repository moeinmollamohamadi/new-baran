<?php

namespace App\tbasoft;

use App\Models\CopmpanyApi;
use App\Models\CopmpanyHoles;
use App\Models\DataLight;
use App\Models\DataPressure;
use App\Models\Hole;
use App\Models\HoleRain;
use App\Models\HoleRotobat;
use App\Models\HoleTemp;
use App\Models\HoleWind;
use App\Models\HoleWindDirection;
use App\Models\Piece;
use App\Repository\TempRepository;
use Exception;
use Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator;


class ApiCompany
{

    public static function ShowDataApi($key, $Baze)///bazae "0,2" => 0-2
    {

        $json = [];

        $list_holes = ApiCompany::CompanyListHoles($key);


        foreach ($list_holes as $hole_id) {

            $hole = Hole::query()->find($hole_id);

            if (!$hole) throw new Exception('Hole not found');

            $today = $hole->forecastDaily(now()->toDateTimeImmutable());


            if (!$today) throw new Exception("forecast or hole {$hole_id} not found");

            $percentSarmazadegi = EmpiricalFrostbiteCalculator::calculate($hole, date('Y-m-d'));

            $percentSarmazadegi = $percentSarmazadegi->hasError() ? $percentSarmazadegi->getErrorMessage() : $percentSarmazadegi->getValue()->getPossibility();

            array_push($json, [
                'StationId' => $hole_id,
                'StationName' => $hole->Name, //نام چاه
                'StatusCurrent' => ($hole->Status == 1) ? 'روشن' : 'خاموش', //وضعیت چاه
                'PumpStatusCurrent' => ($hole->PumpStatus == 1) ? 'روشن' : 'خاموش', //وضعیت پمپ
                'AcStatusCurrent' => ($hole->AcStatus == 1) ? 'وصل' : 'قطع', //وضعیت برق

                'Location' => [
                    'GpsX' => $hole->GpsX,
                    'GpsY' => $hole->GpsY,
                    'Zone' => $hole->Zone,
                ],

                'CurrentWeatherData' => [
                    'lastTemp' => $hole->LastTemp, //دما
                    'Humidity' => $hole->LastRotobat, //رطوبت
                    'wind' => $hole->LastWindSpeed, //سرعت باد

                    'pressure' => $hole->currentConditions()['extra_accuweather']['Pressure']['Metric']['Value'] ?? '--', //فشار هوا
                    'dew' => $hole->currentConditions()['extra_accuweather']['DewPoint']['Metric']['Value'] ?? '--', //شبنم

                    'rain' => $today['rain_chance'] * 100, //باران
                    'minTemp' => $today['min_temp'], //حداقل دما
//                    'minTempTime' => $forecast->daily[0]->temperatureLowTime, //زمان حداقل دما ???
                    'minTempTime' => now()->setTime(5, 0, 0)->timestamp, // todo
                    'maxTemp' => $today['max_temp'], //حداکثر دما
//                    'maxTempTime' => $forecast->daily[0]->temperatureHighTime, //زمان حداکثر دما ???
                    'maxTempTime' => now()->setTime(15, 0, 0)->timestamp, // todo

                    //'windDirection' => 'شرق به غرب', //جهت باد
                    'windDegree' => $hole->currentConditions()['wind_degrees'] ?? '--',
                    'avgTemp' => (intval($today['min_temp']) + intval($today['max_temp'])) / 2, //میانگین دما
                ],


                'Niaz' => [
                    'sumHour0-7' => intval(TempRepository::sumSefrTaHaftTempInHours($hole_id) / 60), //نیاز سرمایی بین 0 تا 7
                    'sumHourFurther30' => intval(TempRepository::sumHighTempEmsalInHours($hole_id) / 60), //نیاز گرمایی بالای 30
                    'sumHourUnderZeroTemp' => intval(TempRepository::sumZirSefrTempInHours($hole_id) / 60), //دمای زیر 0
                ],

                'PossibilitySarmazadegi' => $percentSarmazadegi,

                'RangeData ' . $Baze => [

                    "Temps" => ApiCompany::HoleTempsBaze($hole_id, $Baze) != null ? ApiCompany::HoleTempsBaze($hole_id, $Baze) : -1,
                    "Winds" => ApiCompany::HoleWindsBaze($hole_id, $Baze) != null ? ApiCompany::HoleWindsBaze($hole_id, $Baze) : -1,
                    "Humidities" => ApiCompany::HoleRotobatsBaze($hole_id, $Baze) != null ? ApiCompany::HoleRotobatsBaze($hole_id, $Baze) : -1,

                ]

            ]);

        }

        return $json;
    }


    public static function CompanyListHoles($key)
    {

        $company_id = CopmpanyApi::query()->where('key', $key)->value('id');

        if (!$company_id) return [];

        return CopmpanyHoles::query()->where('company_id', $company_id)->pluck('hole_id')->toArray();
    }


    public static function HoleTempsBaze($hole_id, $Baze)
    {

        $time1 = ApiCompany::BazeToTime($Baze)[0];
        $time2 = ApiCompany::BazeToTime($Baze)[1];

        $list = HoleTemp::query()->where('hid', $hole_id)->where('Time', ">=", $time1)->where('Time', "<=", $time2)->whereDate('Date', date("Y-m-d"))->get(['temp', 'Time'])->toArray();

        return $list;

    }

    public static function BazeToTime($Baze)
    {

        $times = explode(',', $Baze);

        return $times;

    }

    public static function HoleWindsBaze($hole_id, $Baze)
    {
        $time1 = ApiCompany::BazeToTime($Baze)[0];
        $time2 = ApiCompany::BazeToTime($Baze)[1];
        return HoleWind::query()->where('hid', $hole_id)->where('Time', ">=", $time1)->where('Time', "<=", $time2)->whereDate('Date', date("Y-m-d"))->get(['windspeed', 'Time'])->toArray();


    }

    public static function HoleRotobatsBaze($hole_id, $Baze)
    {
        $time1 = ApiCompany::BazeToTime($Baze)[0];
        $time2 = ApiCompany::BazeToTime($Baze)[1];
        return HoleRotobat::query()->where('hid', $hole_id)->where('Time', ">=", $time1)->where('Time', "<=", $time2)->whereDate('Date', date("Y-m-d"))->get(['rotobat', 'Time'])->toArray();

    }

    public static function ApiLimited($key, $Baze)
    {
        $time1 = ApiCompany::BazeToTime($Baze)[0];
        $time2 = ApiCompany::BazeToTime($Baze)[1];

        $json = [];

        $list_holes = ApiCompany::CompanyListHoles($key);


        foreach ($list_holes as $hole_id) {

            $hole = Hole::query()->find($hole_id);

            if (!$hole) throw new Exception('Hole not found');

            $temp = \App\Models\HoleTemp::query()
                ->where('hid', $hole->id)
                ->whereDate('Date', date('Y-m-d'))
                ->whereTime('Time', '>=', $time1)
                ->whereTime('Time', '<=', $time2)
                ->orderBy('Time', 'desc')
                ->pluck('temp')
                ->first();
            $wind = \App\Models\HoleWind::query()
                ->where('hid', $hole->id)
                ->whereDate('Date', date('Y-m-d'))
                ->whereTime('Time', '>=', $time1)
                ->whereTime('Time', '<=', $time2)
                ->orderBy('Time', 'desc')
                ->pluck('windspeed')
                ->first();

            $rotobat = \App\Models\HoleRotobat::query()
                ->where('hid', $hole->id)
                ->whereDate('Date', date('Y-m-d'))
                ->whereTime('Time', '>=', $time1)
                ->whereTime('Time', '<=', $time2)
                ->orderBy('Time', 'desc')
                ->pluck('rotobat')
                ->first();
            $rain = HoleRain::query()
                ->orderBy('id')
                ->where('hole_id', $hole->id)
                ->whereBetween('start_rain', [date('Y-m-d') . ' ' . $time1, date('Y-m-d') . ' ' . $time2])
                ->whereBetween('end_rain', [date('Y-m-d') . ' ' . $time1, date('Y-m-d') . ' ' . $time2])
                ->groupby('amount_rain', 'start_rain', 'end_rain')
                ->pluck('amount_rain')
                ->sum();


            array_push($json,
                [
                    'hole_name' => $hole->Name, //نام چاه
                    'hole_id' => $hole->id, //نام چاه
                    'date' => verta(date('Y-m-d'))->format('Y-m-d'), //تاریخ
                    'time' => $time1 . '-' . $time2, //ساعت
                    'temp' => $temp, //دما
                    'wind' => $wind, //سرعت باد
                    'rotobat' => $rotobat, //رطوبت
                    'rain' => $rain, //بارش
                ]);

        }


        return json_encode($json);


    }
    public static function ShowDataForApi($key, $Baze)///bazae "0,2" => 0-2
    {

        $time1 = ApiCompany::BazeToTime($Baze)[0];
        $time2 = ApiCompany::BazeToTime($Baze)[1];

        $json = [];

        $list_holes = ApiCompany::CompanyListHoles($key);
        $date=date('Y-m-d');


//        $holes = Hole::with( 'holetemp')->findMany($list_holes);
//        dd($holes);


        $holeTemps = \App\Models\HoleTemp::query()
            ->whereIn('hid', $list_holes)
            ->whereDate('Date', $date)
            ->whereTime('Time', '>=', $time1)
            ->whereTime('Time', '<=', $time2)
            ->get();


        $holeWinds = \App\Models\HoleWind::query()
            ->whereIn('hid', $list_holes)
            ->whereDate('Date', $date)
            ->whereTime('Time', '>=', $time1)
            ->whereTime('Time', '<=', $time2)
            ->get();

        $holeRotobats = \App\Models\HoleRotobat::query()
            ->whereIn('hid', $list_holes)
            ->whereDate('Date', $date)
            ->whereTime('Time', '>=', $time1)
            ->whereTime('Time', '<=', $time2)
            ->get();

        $holerain = HoleRain::query()
            ->whereIn('hole_id', $list_holes)
            ->whereBetween('start_rain', [$date . ' ' . $time1, $date . ' ' . $time2])
            ->whereBetween('end_rain', [$date . ' ' . $time1, $date . ' ' . $time2])
            ->get();

        $holelight = DataLight::query()
            ->whereIn('hole_id', $list_holes)
            ->whereBetween('updated_at', [$date . ' ' . $time1, $date . ' ' . $time2])
            ->get();
        $holepressure = DataPressure::query()
            ->whereIn('hole_id', $list_holes)
            ->whereBetween('updated_at', [$date . ' ' . $time1, $date . ' ' . $time2])
            ->get();
        $holewindDegree = HoleWindDirection::query()
            ->whereIn('hole_id', $list_holes)
            ->whereBetween('updated_at', [$date . ' ' . $time1, $date . ' ' . $time2])
            ->get();

        foreach ($list_holes as $hole_id) {



            $hole = Hole::query()->find($hole_id);

            if (!$hole) throw new Exception('Hole not found');

            $holeTempData = $holeTemps->where('hid', $hole_id);
            $temp = $holeTempData->first()->temp ?? null;
            $max_temp = $holeTempData->max('temp');
            $min_temp = $holeTempData->min('temp');

            $holeWindData = $holeWinds->where('hid', $hole_id);
            $wind = $holeWindData->first()->windspeed ?? null;

            $holeRotobatData = $holeRotobats->where('hid', $hole_id);
            $rotobat = $holeRotobatData->first()->rotobat ?? null;

            $holelightData = $holelight->where('hole_id', $hole_id);
            $light = $holelightData->first()->value ?? null;

            $holepressureData = $holepressure->where('hole_id', $hole_id);
            $pressure = $holepressureData->first()->value ?? null;

            $holewindDegreeData = $holewindDegree->where('hole_id', $hole_id);
            $windDegree = $holewindDegreeData->first() ?? null;

            $holerainData = $holerain->where('hole_id', $hole_id);
            $rain = $holerainData->sum('value') ?? null;


            $percentSarmazadegi1 = EmpiricalFrostbiteCalculator::calculate($hole, $date);

            $percentSarmazadegi = $percentSarmazadegi1->hasError() ? '--' : $percentSarmazadegi1->getValue()->getPossibility();

            $dew_point_val=null;
            $storm=null;
            $flood=null;
            if ($temp&&$rotobat)
            {
                if ($temp&&$rotobat)
                    $dew_point_val = \App\CodeBase\Formulas\Formulas::dewPoint($temp, $rotobat / 100);
            }
            if ($rain) $flood=10;
            else $flood=0;

            if ($wind) $storm=10;
            else $storm=0;

            array_push($json, [
                'holeId' => $hole->id, //نام چاه
                'holeName' => $hole->Name, //نام چاه
                //'hole_id' => $hole->id, //نام چاه
                    'Temp' => $temp, //دما
                    'max_temp' => $max_temp, //بیشترین دما
                    'min_temp' => $min_temp, //کمترین دما
                    'Humidity' => $rotobat, //رطوبت
                    'wind' => $wind, //سرعت باد
                    'rain' => $rain , //باران
                    'light' => $light,//شدت نور
                    'windDegree_text' =>$windDegree? $windDegree->degreeToDirection($windDegree->value):  '--',//جهت باد
                    'windDegree' =>$windDegree? $windDegree->value:  '--',//جهت باد
                    'pressure' => $pressure, //فشار هوا
                     'PossibilitySarmazadegi' => $percentSarmazadegi,//احتمال سرمازدگی
                    'dew' => $dew_point_val ?round($dew_point_val,1): '--', //شبنم
                    'PossibilityGarmazadegi' => 0,//احتمال سرمازدگی
                    'flood' => $flood,//احتمال سیل
                    'storm' => $storm,//احتمال طوفان

                    'uv' => 0 , //uv
                    'cloud_cover' => 0, //ابرناکی
                'Niaz' => [
                    'sumHour0-7' => intval(TempRepository::sumSefrTaHaftTempInHours($hole_id) / 60), //نیاز سرمایی بین 0 تا 7
                    'sumHourFurther30' => intval(TempRepository::sumHighTempEmsalInHours($hole_id) / 60), //نیاز گرمایی بالای 30
                    'sumHourUnderZeroTemp' => 0, //دمای زیر 0
//                    'sumHourUnderZeroTemp' => intval(TempRepository::sumZirSefrTempInHours($hole_id) / 60), //دمای زیر 0
                ]]);

        }


        return $json;
    }
    public static function GetHole($key)
    {
        $list_holes = ApiCompany::CompanyListHoles($key);
        $json = [];


        foreach ($list_holes as $hole_id) {

            $hole = Hole::query()->find($hole_id);

            if (!$hole) throw new Exception('Hole not found');

            array_push($json, [
                'holeId' => $hole->id, //نام چاه
                'holeName' => $hole->Name, //نام چاه
                ]);

        }

        return $json;
    }
    public static function GetPieces($key,$hole_id)
    {
        $company_id = CopmpanyApi::query()->where('key', $key)->first();

        if (!$company_id) return [];

        $json = [];
        $pieces=Piece::query()->where('hole_id',$hole_id)->get();

        foreach ($pieces as $piece) {
           

            if (!$piece) throw new Exception('Hole not piece');

            array_push($json, [
                'pieceId' => $piece->id, //نام چاه
                'pieceName' => $piece->Name, //نام چاه
                'area' => $piece->area, //نام چاه
                'owner' =>$piece->owner? $piece->owner->getFullNameAttribute():'--', //نام چاه
                'soil_name' => $piece->soil_name, //نام چاه
                'tree_old' => $piece->tree_old, //نام چاه
                'location' => $piece->field, //نام چاه
                ]);

        }

        return $json;
    }

}
