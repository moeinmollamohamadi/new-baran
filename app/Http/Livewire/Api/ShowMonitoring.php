<?php

namespace App\Http\Livewire\Api;

use App\Jobs\SendConfig;
use App\Models\Advice;
use App\Models\CopmpanyHoles;
use App\Models\ForecastAgriculPublic;
use App\Models\ForecastAgriculTechnical;
use App\Models\Hole;
use App\Models\HoleTemp;
use Livewire\Component;

class ShowMonitoring extends Component
{
    public $now_update = '';

    public function refresh($hole)
    {

        if (verta($hole['updated_at'])->diffMinutes() <= 5) {
            $this->now_update = 'به تازگی بروزرسانی شده . بعدا تلاش کنید';
            return;
        }

        $this->sendCommand('st1?-sf', $hole);
        $this->now_update = 'درحال بروز رسانی';
        $this->emit('refresh_sent-' . $hole['id']);
    }

    private function sendCommand($command, $hole)
    {
        SendConfig::dispatch($hole['HoleMobile'], $command, $hole['id'], 'new', auth()->id());
    }

    public function rainPercent(Hole $hole)
    {
//        $dt = now()->setTime(0, 0);
//        return (float)$hole->forecastDaily($dt->toDateTimeImmutable())['rain_chance'];
    }


    public function MaxMinTempDevice(int $hid)
    {

        $maxmintemp = HoleTemp::query()
            ->orderBy('id')
            ->groupBy('Date')
            ->where('hid', $hid)
            ->selectRaw('max(temp) as temp_max, min(temp) as temp_min,Date,Time')
            ->whereDate('Date', '>=', now())
            ->whereDate('Date', '<=', now()->addDay(1))
            ->first();

        return $maxmintemp;
    }
    public function render()
    {

        $startTime = microtime(true);
        $timeoutInSeconds = 15; // مثلاً 15 ثانیه مهلت

        $rawHoles = CopmpanyHoles::query()
            ->where('company_id', auth()->user()->api->id)
            ->where('is_active', 1)
            ->with('hole')
            ->orderBy('created_at', 'desc')
            ->get();

        $selectedHoles = $rawHoles->pluck('hole_id')->unique()->toArray();

        $holes = collect();
        foreach ($rawHoles as $hole) {
            // اگر تایم‌اوت رسید، بقیه رو پردازش نمی‌کنیم
            if ((microtime(true) - $startTime) > $timeoutInSeconds) {
                break;
            }

            try {
                $now = now()->toDateTimeImmutable();

                $holes->push([
                    'holes' => $hole,
                    'dailyForecast' => $hole->hole->ForecastDaily_weatherApi($now),
                    'today' => null,
                    'dailyAi' => $hole->hole->ForecastDaily_Ai($now),
                ]);
            } catch (\Throwable $e) {
                // اگر مشکلی بود، فقط رد کن
                continue;
            }
        }

        $advices = Advice::query()
            ->whereDate('expire', '>=', today())
            ->whereDate('start', '<=', today())
            ->whereNotNull('agri_id')
            ->whereIn('hole_id', $selectedHoles)
            ->where('is_accept', 1)
            ->orderByDesc('id')
            ->get();

        $forecasts_t = ForecastAgriculTechnical::query()
            ->whereIn('hole_id', $selectedHoles)
            ->whereNotNull('accepted_at')
            ->whereDate('date', today())
            ->orderByDesc('id')
            ->get();

        $forecasts_p = ForecastAgriculPublic::query()
            ->whereIn('hole_id', $selectedHoles)
            ->whereNotNull('accepted_at')
            ->whereDate('date', today())
            ->orderByDesc('id')
            ->get();

        return view('livewire.api.show-monitoring', [
            'holes_chunk' => $holes,
            'advices' => $advices,
            'forecasts_t' => $forecasts_t,
            'forecasts_p' => $forecasts_p,
        ])->layout('layouts.tailwind-api');
    }


//    public function render()
//    {
//
//        $holes = CopmpanyHoles::query()
//            ->where('company_id', auth()->user()->api->id)
//            ->where('is_active', 1)
//            ->orderBy('created_at', 'desc')
//            ->with(['hole'])
////            ->take(4)
//            ->get()
//            ->map(function ($holes) {
//                $now=now()->toDateTimeImmutable();
//                $today=null;
////                $today= $holes->hole->ForecastToday_weatherApi($now);
//                $dailyForecast=$holes->hole->ForecastDaily_weatherApi($now);
//                $dailyAi=$holes->hole->ForecastDaily_Ai($now);
//
//
//                return [
//                    'holes' => $holes,
//                    'dailyForecast' => $dailyForecast,
//                    'today' => $today,
//                    'dailyAi' => $dailyAi,
//                ];
//            });
//
//
//        $selectedHoles = CopmpanyHoles::query()
//            ->where('company_id', auth()->user()->api->id)
//            ->orderBy('created_at', 'desc')
//            ->pluck('hole_id')->toArray();
//
//
//        $advices = Advice::query()
//            ->whereDate('expire', '>=', date('Y-m-d'))
//            ->whereDate('start', '<=', today())
//            ->whereNotNull('agri_id')
//            ->orderBy('id', 'desc')
//            //privates
//            ->whereIn('hole_id', $selectedHoles)
//            ->where('is_accept', 1)
//            ->get();
//
//        $forecasts_t = ForecastAgriculTechnical::query()
//            ->whereIn('hole_id', $selectedHoles)
//            ->whereNotNull('accepted_at')
//            ->whereDate('date', '=', today())
//            ->orderBy('id', 'desc')
//            ->get();
//
//        $forecasts_p = ForecastAgriculPublic::query()
//            ->whereIn('hole_id', $selectedHoles)
//            ->whereNotNull('accepted_at')
//            ->whereDate('date', '=', today())
//            ->orderBy('id', 'desc')
//            ->get();
//
//        return view('livewire.api.show-monitoring', [
//            'holes_chunk' => $holes,
//            'advices' => $advices,
//            'forecasts_t' => $forecasts_t,
//            'forecasts_p' => $forecasts_p,
//        ])->layout('layouts.tailwind-api');
//    }
}
