<?php

namespace App\Console\Commands;

use App\Models\AbPieces;
use App\Models\Hole;
use App\Models\Product;
use Carbon\Carbon;
use Exception;
use Hekmatinasser\Verta\Verta;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;

class N2011_Sarmazadegi_AI extends Command
{

    protected $signature = 'baran:2011';
    protected $description = '2011: send prediction Sarmazadegi Ai to owner';

    public function handle()
    {
        foreach (Hole::query()->cursor() as $hole) {
            try {

                $now=now()->toDateTimeImmutable();

                $dt = today()->addDays(2)->toDateString(); // پس‌فردا

                $daily_ai = $hole->ForecastDaily_Ai($now); // آرایه

                $tomorrowData = collect($daily_ai)->firstWhere('date', $dt);
                $txt= "احتمال سرمازدگی ایستگاه {$hole['Name']} بر اساس مدل هوش مصنوعی و داده ماهواره برای تاریخ";
                $txt.= Verta($dt)->format('Y/m/d');
                $txt.= " پیش بینی می شود. ";

                if ($tomorrowData){
                    $minTemp = $tomorrowData['min_temp'];
                    foreach ($hole->owners as $owner) {

                        $should = 0;

                        foreach ($owner->pieces as $key => $piece) {
                            if ($should >= 3 || $key >= 3) break;
                            if (!$piece->level) continue;

                            if ($minTemp <= $piece->level->sarmazadegi_temp)
                                $should++;
                            break;
                        }

                }
                    if ($should > 0 ) {
                        NotificationMaker::make($owner->user->id, 2011, $txt)->register();
                    }
                }
            } catch (Exception $e) {
                continue;
            }
        }
    }
}
