<?php

namespace App\Console\Commands;

use App\Models\Hole;
use App\Models\HoleTemp;
use App\Models\Notification;
use App\Repository\TempRepository;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;

class N2018_NosanJavi extends Command
{

    protected $signature = 'baran:2018';

    protected $description = '2018: send navasan javi alert to owner';

    public function handle()
    {
        Hole::chunk(100, function ($holes) {

            foreach ($holes as $hole) {

                try {
                    $txt = "هشدار نوسانات جوی {$hole['Name']} ";
                    $txt .= "در24 ساعت گذشته دربیش از 4 باغ دما هوا از استانه حداکثر ";
                    $txt .= "و استانه حداقل ";
                    $txt .= " تجاوز کرد.";

                    foreach ($hole->owners as $owner) {
                        $pieces = $owner->pieces;
                        $should = 0;
                        foreach ($pieces as $key => $piece) {

                            if ($should>=3||$key>=3)break;
                            if (!$piece->level) continue;
                            if ($piece->level->temp_fluctuation_min&&$piece->level->temp_fluctuation_max){
                                try {
                                    $min = HoleTemp::query()
                                        ->whereDate('Date',now()->subDay())
                                        ->where('hid', $hole->id)
                                        ->where('temp', '<=', $piece->level->temp_fluctuation_min)
                                        ->exists();

                                    $max = HoleTemp::query()
                                        ->whereDate('Date',now()->subDay())
                                        ->where('hid', $hole->id)
                                        ->where('temp', '>=', $piece->level->temp_fluctuation_max)
                                        ->exists();

                                    if ($min & $max)
                                    {

                                        $txt .= "\n" . $piece['Name'] ;
                                        $should++;

                                    }
                                } catch (Exception $exception) {
                                    continue;
                                }

                            }
                        }

                        if ($should >= 3) {
                            Log::info($txt);
                            NotificationMaker::make($owner->user->id, 2018, $txt);
                        }
                    }
                } catch (Exception $exception) {
                    continue;
                }
            }
        });
    }

}
