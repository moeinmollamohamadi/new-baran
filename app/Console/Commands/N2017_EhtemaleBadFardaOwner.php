<?php

namespace App\Console\Commands;

use App\Models\Hole;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;

class N2017_EhtemaleBadFardaOwner extends Command
{
    protected $signature = 'baran:2017';

    protected $description = '2017: send ehtemale baran farda';

    public function handle()
    {
        foreach (Hole::query()->cursor() as $hole) {
            try {
                $dt = today()->addDays(1); // تاریخ فردا
                $forecasts = $hole->ForecastDaily_weatherApi($dt->toDateTimeImmutable());
                $text ="";
                // پیدا کردن پیش بینی فردا
                $forecastTomorrow = collect($forecasts)->first(function ($item) use ($dt) {
                    return \Carbon\Carbon::parse($item['updated_at'])->isSameDay($dt);
                });

                // احتمال باد فردا
                $windProbability = $forecastTomorrow['wind_speed'] ?? 0;
                $checkedCount=0;
                foreach ($hole->owners as $owner)
                {
                    foreach ($owner->pieces as $piece) {
                        if ($checkedCount >= 4) break; // حداکثر ۴ باغ بررسی شود
                        if (!$piece->level) continue;

                        if ($piece->level && $piece->level->wind_max && $windProbability >= $piece->level->wind_max) {
                            $text = "$windProbability سرعت وزش باد در ایستگاه " . $hole['Name'] . " در روز آینده می باشد.";
                            $checkedCount++;
                        }

                    }

                    if ($checkedCount > 0) {
                        NotificationMaker::make($owner->user->id, 2017, $text)->register();
                    }
                }


            } catch (Exception $e) {
                continue;
            }
        }
    }
}
