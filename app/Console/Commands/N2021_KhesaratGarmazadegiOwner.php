<?php

namespace App\Console\Commands;

use App\Models\Hole;
use App\Models\Product;
use App\Repository\TempRepository;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;

class N2021_KhesaratGarmazadegiOwner extends Command
{

    protected $signature = 'baran:2021';

    protected $description = '2021: send Khesarat Garmazadegi Owner report';

    public function handle()
    {

        foreach (Hole::query()->cursor() as $hole) {
            try {
                $garma = TempRepository::sumHighTempEmsalInHours($hole->id);

                foreach ($hole->owners as  $owner) {
                    $should = 0;
                    $txt = "مجموع دمای بیشتراز 37 درجه ";
                    $txt .= "تاامروز {$garma} ساعت گزارش شده است احتمال خسارت گرمازدگی ";

                    foreach ($owner->pieces as $key=> $piece) {
                        $percent=0;
                        if ($should>=3||$key>=3)break;
                        $product = Product::query()->find($piece['product_id']);

                        if (!$product) continue;

                        if (!empty($piece->last_ab_at))
                            $percent=$this->calcWaterPercent($piece);

                        $percent = $percent+(intval($garma / $product['heat_need']) * 100);

                        if ($percent >= 100) $percent = 90;

                        $txt .= "\n" . $piece['Name'] . " $percent % ";

                        $should++;
                    }

                    if ($should > 0 ) {
                        NotificationMaker::make($owner->user->id, 2021, $txt)->register();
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
