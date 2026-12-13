<?php

namespace App\Http\Livewire\Admin;

use App\Models\ApiJson;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class ShowImageContent extends Component
{
    public function GetApiToday($lat, $lon)
    {
        $value = Cache::remember('GetApiToday11' . $lat . $lon, 86400, function () use ($lat, $lon) {
            $api = ApiJson::query()
                ->where('lat', $lat)
                ->where('lon', $lon)
                ->first();

            if (isset($api) && Carbon::parse($api->created_at)->diffInDays() == 0) {

                $daily = json_decode($api->json)->daily[0];

            } else {
                $content = [];
                //$content = Forecast::forecast($lat, $lon)->getObject();

                if (!$content) return '#009ef3';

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

            }
            if (isset($api->today_color)) {
                return $api->today_color;
            } else {
                $api->today_color = $api->GetColor($daily);
                $api->save();
                return $api->today_color;
            }
        });

        return $value;
    }

    public function GetApiTomorrow($lat, $lon)
    {
        $value = Cache::remember('GetApiTomorrow11' . $lat . $lon, 86400, function () use ($lat, $lon) {
            $api = ApiJson::query()
                ->where('lat', $lat)
                ->where('lon', $lon)
                ->first();

            if (isset($api) && Carbon::parse($api->created_at)->diffInDays() == 0) {

                $daily = json_decode($api->json)->daily[1];

            } else {
                $content = Forecast::forecast($lat, $lon)->getObject();

                if (!$content) return '#009ef3';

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

                $daily = $content['daily'][1];

            }
            if (isset($api->tomorrow_color)) {
                return $api->tomorrow_color;
            } else {
                $api->tomorrow_color = $api->GetColor($daily);
                $api->save();
                return $api->tomorrow_color;
            }

        });
        return $value;
    }

    public function GetApiTwoDaysLater($lat, $lon)
    {
        $value = Cache::remember('GetApiTwoDaysLater11' . $lat . $lon, 86400, function () use ($lat, $lon) {
            $api = ApiJson::query()
                ->where('lat', $lat)
                ->where('lon', $lon)
                ->first();

            if (isset($api) && Carbon::parse($api->created_at)->diffInDays() == 0) {

                $daily = json_decode($api->json)->daily[2];

            } else {
                $content = Forecast::forecast($lat, $lon)->getObject();

                if (!$content) return '#009ef3';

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

                $daily = $content['daily'][2];

            }
            if (isset($api->two_days_later_color)) {
                return $api->two_days_later_color;
            } else {
                $api->two_days_later_color = $api->GetColor($daily);
                $api->save();
                return $api->two_days_later_color;
            }
        });
        return $value;
    }

    public function render()
    {
        return view('livewire.admin.show-image-content');
    }
}
