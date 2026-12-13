<?php

namespace App\Console\Commands;

use App\Models\AbPieces;
use App\Models\Hole;
use App\Models\Product;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;

class N2010_Sarmazadegi extends Command
{

   protected $signature = 'baran:2010';
    protected $description = '2010: send prediction Sarmazadegi to owner';

    public function handle()
    {
        foreach (Hole::query()->cursor() as $hole) {
            try {
                if($hole->HasDevice()){
                foreach ($hole->owners as $owner) {
                    $txt = "احتمال سرمازدگی ایستگاه {$hole['Name']} ";

                    $calc = \Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator::calculate($hole, (now()->hour < 6) ? now()->subDay()->toDateString() : now()->toDateString());
                    foreach ($owner->pieces as $key => $piece) {
                        if ($should>=3||$key>=3)break;

                        $percent=$this->calcWaterPercent($piece);
                        try {
                            if($calc->getValue()->getPossibility())
                            {
                                $percentSarmazadegi = $calc->getValue()->getPossibility();
                                $percent=$percent+$percentSarmazadegi;
                                if ($percent >= 98) $percent = 90;
                                $txt .= "\n" . $piece['Name'] . " $percent"."%";
                                $should++;
                            }
                        }
                        catch (Exception $e){ continue;}

                    }

                    if ($should > 0 ) {
                        NotificationMaker::make($owner->user->id, 2010, $txt)->register();
                    }
                }
                }
            } catch (Exception $e) {
                continue;
            }
        }
    }
    function calcWaterPercent($garden)
    {
        if (!empty($garden->last_ab_at)) {
            // اختلاف روزها از آخرین آبیاری تا الان
            $days = Carbon::parse($garden->last_ab_at)->diffInDays(Carbon::now());

            // محاسبه درصد (هر 5 روز = 5 درصد)
            $percent = floor($days / 5) * 5;

            // اگر بالای 100 شد → 90
            if ($percent > 100) {
                $percent = 90;
            }

            return $percent;
        }

        return 0;
    }

}
