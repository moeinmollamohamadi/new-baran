<?php

namespace App\Console\Commands;

use App\Models\Hole;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;

class N2016_EhtemaleBaranFardaOwner extends Command
{

    protected $signature = 'baran:2016';

    protected $description = '2016: send ehtemale baran farda';

    public function handle()
    {
        foreach (Hole::query()->cursor() as $hole) {
            try {
                $dt = today()->addDays(1); // تاریخ فردا
                $forecasts = $hole->ForecastDaily_weatherApi($dt->toDateTimeImmutable());

                    // پیدا کردن پیش بینی فردا
                $forecastTomorrow = collect($forecasts)->first(function ($item) use ($dt) {
                    return \Carbon\Carbon::parse($item['updated_at'])->isSameDay($dt);
                });

                // احتمال بارش فردا
                $rainProbability = $forecastTomorrow['rain_chance'] ?? 0;

                if ($rainProbability >= 10){
                    $text = "در ایستگاه {$hole['Name']}، احتمال بارش باران در روز آینده {$rainProbability}% پیش‌بینی شده است.";
                    foreach ($hole->owners as $owner) {
                        NotificationMaker::make($owner->user->id, 2016, $text)->register();
                    }
                }

            } catch (Exception $e) {
                continue;
            }
        }
    }
}
