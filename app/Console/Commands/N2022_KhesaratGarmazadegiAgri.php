<?php

namespace App\Console\Commands;

use App\Models\Agricul;
use App\Models\Agrihole;
use App\Models\Hole;
use App\Models\Product;
use App\Models\User;
use App\Repository\TempRepository;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;

class N2022_KhesaratGarmazadegiAgri extends Command
{

    protected $signature = 'baran:2022';

    protected $description = '2022: send Khesarat Garmazadegi agricul report';

    public function handle()
    {

        foreach (Hole::query()->cursor() as $hole) {
            try {
                $garma = TempRepository::sumHighTempEmsalInHours($hole->id);


                    $should = 0;
                    $txt = "برای ایستگاه {$hole['Name']} ";
                    $txt .= "مجموع دمای بیشتراز37";
                    $txt .= "تاامروز {$garma} ساعت گزارش شده است احتمال خسارت گرمازدگی ";
                    $pieces = $hole
                        ->pieces()
                        ->valid()
                        ->cursor();


                foreach ($pieces as $key=> $piece) {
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
                $agri_ids = Agrihole::query()->where('hid', $hole->id)->pluck('agid');
                $agri_mobs = Agricul::query()->find($agri_ids)->pluck('Mobile');
                $user_ids = User::query()->whereIn('mobile', $agri_mobs)->pluck('id');

                if ($should > 0 ) {
                    foreach ($user_ids as $id) NotificationMaker::make($id, 2022, $txt)->register();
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
