<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CopmpanyApi;
use App\Models\Hole;
use App\Models\HoleTemp;
use App\Models\State;
use App\Models\Township;
use App\Repository\TempRepository;
use App\tbasoft\ApiCompany;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class BankManController extends Controller
{
    public function states()
    {
        if (!$this->validateKey()) return $this->error('unauthorized_access', 'access denied!', 403);

        $key = "bankeman_states_api_cache_key_568";

        $data = Cache::remember($key, 60 * 60 * 2, function () {

            $data = [];

            $states = State::query()->get()->toArray();

            foreach ($states as $state) {

                $township_ids = Township::query()->where('state', $state['name'])->pluck('id');
                $state['count_stations'] = Hole::query()->whereIn('township_id', $township_ids)->count();
                $data['states'][] = $state;
            }

            return $this->addSuccessTrue($data);
        });

        return response()->json($data);
    }

    protected function validateKey(): bool
    {
        return CopmpanyApi::query()->where('key', $this->getKey())->exists();
    }

    /**
     * @return string
     */
    protected function getKey(): string
    {
        return request()->header('Authorization', 'invalid');
    }

    protected function error($title, $message, $code): JsonResponse
    {
        $data = [
            'error' => [
                'title' => $title,
                'message' => $message,
            ]
        ];

        $data = $this->addSuccessFalse($data);

        return response()->json($data, $code);
    }

    protected function addSuccessFalse(array $data): array
    {
        $data['success'] = false;
        return $data;
    }

    protected function addSuccessTrue(array $data): array
    {
        $data['success'] = true;
        return $data;
    }

    public function townships($state_name)
    {
        if (!$this->validateKey()) return $this->error('unauthorized_access', 'access denied!', 403);

        $key_state_name = "bankeman_townships_api_state_name_cache_71225";

        $state_name = Cache::get($key_state_name, State::query()->where('id', $state_name)->value('name'));

        if (!$state_name) return $this->error('not_found', 'state not found!', 404);

        $key_townships = "bankeman_townships_api_townships_list_cache_71225";

        $data = Cache::remember($key_townships, 60 * 60 * 2, function () use ($state_name) {

            $data = [];

            $townships = Township::query()->where('state', $state_name)->get();

            foreach ($townships as $township) {

                $count_stations = Hole::query()->where('township_id', $township['id'])->count();
                $township_data = $township->toArray();
                $township_data['count_stations'] = $count_stations;
                $data['townships'][] = $township_data;
            }

            return $this->addSuccessTrue($data);
        });

        return response()
            ->json($data);
    }

    public function townshipStations($township)
    {
        if (!$this->validateKey()) return $this->error('unauthorized_access', 'access denied!', 403);

        $township = Township::query()->find($township);

        if (!$township) return $this->error('not_found', 'township not found!', 404);

        $query = $township->holes();

        $company_holes_id = $this->getCompanyHolesId();

        $query = $query->whereIn('holes.id', $company_holes_id);

        $query = $this->setSkipLimit($query);

        $holes = $query->get();

        $data = ['holes' => []];

        foreach ($holes as $hole) $data['holes'][] = $this->mapHoleAttrs($hole);

        $data = $this->addSuccessTrue($data);

        return response()->json($data);
    }

    /**
     * @return array
     */
    protected function getCompanyHolesId(): array
    {
        $key = $this->getKey();

        return ApiCompany::CompanyListHoles($key);
    }

    protected function setSkipLimit($query)
    {
        $query = $query->skip(request('skip', 0));
        $query = $query->limit(request('limit', 25));

        return $query;
    }

    /**
     * @param Hole $hole
     * @return array
     */
    protected function mapHoleAttrs(Hole $hole): array
    {
        $hole->load('township');

        return [
            'uid' => $hole['uid'],
            'name' => $hole['Name'],
            'township' => $hole['township'],
            'utm_x' => $hole['GpsX'],
            'utm_y' => $hole['GpsY'],
            'zone' => $hole['Zone'],
            'lat' => $hole['lat'],
            'lon' => $hole['lon'],
            'district' => $hole['District'],
            'temperature' => round($hole['LastTemp'], 2),
            'humidity' => round($hole['LastRotobat'], 2),
            'wind_speed' => round($hole['LastWindSpeed'], 2),
            'gif_url' => $hole->gif_url ?? null,
            'gif_description' => $hole->gif_text ?? null,
            'last_update' => $hole['updated_at'],
        ];
    }

    public function all($uid)
    {
        if (!$this->validateKey()) return $this->error('unauthorized_access', 'access denied!', 404);

        $hole = Hole::query()->where('uid', $uid)->first();

        if (!$hole) return $this->error('not_found', 'station not found!', 404);

        if (!$this->validateHoleOwnerShip($hole['id'])) return $this->error('unauthorized_access', 'station is forbidden!', 403);

        $data = $this->mapHoleAttrs($hole);

//        $data['forecast'] = $this->holeForecast($hole);
//        $data['params'] = $this->holePastParams($hole);

        $data = $this->addSuccessTrue($data);

        return response()->json($data);
    }

    protected function validateHoleOwnerShip($hole_id): bool
    {
        return in_array($hole_id, $this->getCompanyHolesId());
    }

    protected function holeForecast(Hole $hole): array
    {
//        $forecast = LocalForecast::getData($hole['id']);

//        $daily = [];

//        $days = $forecast['daily']['data'] ?? [];
//
//        foreach ($days as $day) $daily[] = [
//
//            'time' => $day['dt'] ?? null,
//            'sunrise_time' => $day['sunrise'] ?? null,
//            'sunset_time' => $day['sunset'] ?? null,
//            'summery' => $day['weather']['description'] ?? null,
//            'icon' => $day['icon'] ?? null,
//            'temperature_max' => $day['temp']['max'] ? round($day['temp']['max'], 2) : null,
//            'temperature_min' => $day['temp']['min'] ? round($day['temp']['min'], 2) : null,
//            'humidity' => $day['humidity'] ? round($day['humidity'], 2) : null,
//            'dew_point' => $day['dew_point'] ? round($day['dew_point'], 2) : null,
//            'pressure' => $day['pressure'] ? round($day['pressure'], 2) : null,
//            'wind_speed' => $day['wind_speed'] ? round($day['wind_speed'], 2) : null,
//            'cloud_cover' => $day['clouds'] ?? null,
//        ];

//        $hourly = [];

//        $hours = $forecast['hourly']['data'] ?? [];
//
//        foreach ($hours as $hour) $hourly[] = [
//
//            'time' => $day['time'] ?? null,
//            'summery' => $hour['weather']['description'] ?? null,
//            'icon' => $hour['icon'] ?? null,
//            'temperature' => $hour['temp'] ? round($hour['temp'], 2) : null,
//            'humidity' => $hour['humidity'] ? round($hour['humidity'], 2) : null,
//            'dew_point' => $hour['dew_point'] ? round($hour['dew_point'], 2) : null,
//            'pressure' => $hour['pressure'] ? round($hour['pressure'], 2) : null,
//            'wind_speed' => $hour['wind_speed'] ? round($hour['wind_speed'], 2) : null,
//            'cloud_cover' => $hour['clouds'] ?? null,
//        ];

//        $current = $forecast['currently'];
//
//        $currently = [
//            'summery' => $current['weather']['description'] ?? null,
//            'icon' => $current['icon'] ?? null,
//            'temperature' => $current['temp'] ? round($current['temp'], 2) : null,
//            'humidity' => $current['humidity'] ? round($current['humidity'], 2) : null,
//            'dew_point' => $current['dew_point'] ? round($current['dew_point'], 2) : null,
//            'pressure' => $current['pressure'] ? round($current['pressure'], 2) : null,
//            'wind_speed' => $current['wind_speed'] ? round($current['wind_speed'], 2) : null,
//            'cloud_cover' => $current['clouds'] ?? null,
//        ];

//        return [
//            'hourly' => $hourly,
//            'daily' => $daily,
//            'currently' => $currently,
//        ];

        return [];
    }

    protected function holePastParams(Hole $hole): array
    {
        $params = [];

        $date_instance = now()->subMonths(2);

        for ($i = 0; $i < 7; $i++) {

            $param = [];

            $date_str = $date_instance->toDateString();

            $temp_query = HoleTemp::query()->where('hid', $hole['id'])->whereDate('Date', $date_str);

            $temp_min_record = $temp_query->orderBy('temp')->first();
            $temp_max_record = $temp_query->orderByDesc('temp')->first();

            $param['sum_temperature_low'] = TempRepository::sumNiazSarmaieTempInMinutes($hole['id']);
            $param['sum_temperature_0to7'] = TempRepository::sumSefrTaHaftTempInMinutes($hole['id']);
            $param['sum_temperature_high'] = TempRepository::sumHighTempEmsalInMinutes($hole['id']);
            $param['temperature_min'] = $temp_min_record ? round($temp_min_record['temp'], 2) : null;
            $param['temperature_max'] = $temp_max_record ? round($temp_max_record['temp'], 2) : null;
            $param['temperature_min_time'] = $temp_min_record ? $temp_min_record['Time'] : null;
            $param['temperature_max_time'] = $temp_max_record ? $temp_max_record['Time'] : null;
            $param['date'] = $date_str;

            $params[] = $param;
            $date_instance->subDay();
        }

        return $params;
    }

    public function station($uid)
    {
        if (!$this->validateKey()) return $this->error('unauthorized_access', 'access denied!', 404);

        $hole = Hole::query()->where('uid', $uid)->first();

        if (!$hole) return $this->error('not_found', 'station not found!', 404);

        if (!$this->validateHoleOwnerShip($hole['id'])) return $this->error('unauthorized_access', 'station is forbidden!', 403);

        $data = $this->mapHoleAttrs($hole);

        $data = $this->addSuccessTrue($data);

        return response()->json($data);
    }

    public function params($uid)
    {
        if (!$this->validateKey()) return $this->error('unauthorized_access', 'access denied!', 404);

        $hole = Hole::query()->where('uid', $uid)->first();

        if (!$hole) return $this->error('not_found', 'station not found!', 404);

        if (!$this->validateHoleOwnerShip($hole['id'])) return $this->error('unauthorized_access', 'station is forbidden!', 403);

        $holeParams['params'] = $this->holePastParams($hole);

        $data = $this->addSuccessTrue($holeParams);

        return response()->json($data);
    }

    public function forecast($uid)
    {
//        if (!$this->validateKey()) return $this->error('unauthorized_access', 'access denied!', 404);
//
//        $hole = Hole::query()->where('uid', $uid)->first();
//
//        if (!$hole) return $this->error('not_found', 'station not found!', 404);
//
//        if (!$this->validateHoleOwnerShip($hole['id'])) return $this->error('unauthorized_access', 'station is forbidden!', 403);
//
//        $holeForecast['forecast'] = $this->holeForecast($hole);
//
//        $data = $this->addSuccessTrue($holeForecast);
//
//        return response()->json($data);

        return 'ok';
    }
}
