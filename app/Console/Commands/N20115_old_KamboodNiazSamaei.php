<?php

namespace App\Console\Commands;

use App\Models\Hole;
use App\Models\Notification;
use App\Repository\TempRepository;
use Exception;
use Illuminate\Console\Command;
use Kavoshgaran\Notification\NotificationMaker;

class N20115_old_KamboodNiazSamaei extends Command
{

    protected $signature = 'baran:2023';

    protected $description = '2023: send kambood niaz sarmaie report';

    public function handle()
    {
        Hole::chunk(100, function ($holes) {

            foreach ($holes as $hole) {

                try {
                    $sarma = TempRepository::sumSefrTaHaftTempInHours($hole->id);

                    foreach ($hole->owners as $owner) {

                        $pieces = $owner->pieces;

                        foreach ($pieces as $piece) {

                            try {
                                if (($sarma / $piece->product->coolNeed) > 0.9) {

                                    $txt = $this->getText($hole['Name'], $piece->Name, $sarma);

                                    NotificationMaker::make($owner->user->id,2023,$txt);
                                }
                            } catch (Exception $exception) {
                                continue;
                            }
                        }
                    }
                } catch (Exception $exception) {
                    continue;
                }
            }
        });
    }

    private function getText($hname, $pname, $hour): string
    {

        $text = "با سلام\n";
        $text .= "نیاز سرمایی قطعه $pname از ایستگاه $hname به میزان $hour ساعت تامین شده است.";

        return $text;
    }
}
