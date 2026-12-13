<?php

namespace App\Console\Commands;

use App\Models\Hole;
use App\Repository\TempRepository;
use Exception;
use Illuminate\Console\Command;
use Kavoshgaran\Notification\NotificationMaker;

class N2085_old_NiazSarmayiOwner extends Command
{

    protected $signature = 'baran:2085';

    protected $description = '2085: send niaz_sarmayi_owner report';

    public function handle()
    {
        foreach (Hole::query()->cursor() as $hole) {
            try {
                $sarma = TempRepository::sumZirSefrTempInHours($hole->id);

                foreach ($hole->owners as $owner) {
                    $txt = "نیاز سرمایی زیرصفر تامین شده باغ های ایستگاه {$hole['Name']}:";

                    $should = 0;

                    foreach ($owner->pieces as $piece) {
                        $txt .= "\n" . $piece['Name'] . " $sarma ساعت";
                        $should++;
                    }

                    if ($should > 0 && $should < 6) NotificationMaker::make($owner->user->id, 2085, $txt)->register();
                }
            } catch (Exception $e) {
                continue;
            }
        }
    }
}
