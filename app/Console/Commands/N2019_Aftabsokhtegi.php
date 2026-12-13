<?php

namespace App\Console\Commands;

use App\Models\DataLight;
use App\Models\Hole;
use App\Models\HoleTemp;
use App\Models\Notification;
use App\Repository\TempRepository;
use Exception;
use Illuminate\Console\Command;
use Kavoshgaran\Notification\NotificationMaker;

class N2019_Aftabsokhtegi extends Command
{

    protected $signature = 'baran:2019';

    protected $description = '2019: send aftabsokhtegi alert to owner';

    public function handle()
    {
        Hole::chunk(100, function ($holes) {

            foreach ($holes as $hole) {

                try {///60min

                    foreach ($hole->owners as $owner) {

                        $pieces = $owner->pieces;

                        $txt = "آفتاب سوختگی در باغ های ایستگاه {$hole['Name']}:";

                        $should = 0;

                        foreach ($pieces as $piece) {

                            try {

                                $max_temp = HoleTemp::query()
                                    ->whereDate('Date',now()->subDay())
                                    ->where('hid', $hole->id)
                                    ->where('temp', '>=', $piece->level->temp_fluctuation_max)
                                    ->exists();


                                $light_max = DataLight::query()
                                    ->whereDate('Date',now()->subDay())
                                    ->where('hole_id', $hole->id)
                                    ->where('temp', '>=', $piece->level->light_max)
                                    ->exists();

                                ////%

                                if ($max_temp && $light_max) {

                                    $txt .= "\n" . $piece['Name'] ;

                                    $should++;

                                }
                            } catch (Exception $exception) {
                                continue;
                            }
                        }

                        if ($should > 0 && $should < 6) {

                            NotificationMaker::make($owner->user->id, 2019, $txt);
                        }
                    }
                } catch (Exception $exception) {
                    continue;
                }
            }
        });
    }
}
