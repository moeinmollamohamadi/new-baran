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

class N2009_warningSarmazadegi extends Command
{

    protected $signature = 'baran:2009';
    protected $description = '2009: send warning Sarmazadegi to owner';

    public function handle()
    {
        $products = [];

        foreach (Hole::query()->cursor() as $hole) {
            try {
                if($hole->HasDevice()){
                    foreach ($hole->owners as $owner) {
                        $txt = "هشدارسرمازدگی ";
                        $should = 0;

                        $temp = isset($hole->LastTemp) ? round($hole->LastTemp, 1) : null;
                        $wind = isset($hole->LastWindSpeed) ? round($hole->LastWindSpeed, 1) : null;

                        foreach ($owner->pieces as $key=> $piece)
                        {
                            if ($should>=3||$key>=3)break;
                            if (!$piece->level) continue;


                            if ($wind==0&&$temp<=$piece->level->sarmazadegi_temp){
                                $hname = $piece->Name ?? '---';
                                $txt .= "باغ $hname ";

                                $txt .= "هم اکنون سرعت باد صفر و دمای هوا ";
                                $txt .= $temp;
                                $txt .= " میباشد.";
                                $should++;
                                break;
                            }

                        }


                        if ($should > 0 ) {
                            NotificationMaker::make($owner->user->id, 2009, $txt)->register();
                        }
                    }
                }
            } catch (Exception $e) {
                continue;
            }
        }
    }
}
