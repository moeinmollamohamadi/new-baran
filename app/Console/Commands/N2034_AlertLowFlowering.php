<?php

namespace App\Console\Commands;

use App\Models\Hole;
use App\Models\Notification;
use App\Models\Product;
use App\Repository\TempRepository;
use Exception;
use Hekmatinasser\Verta\Verta;
use Illuminate\Console\Command;
use Kavoshgaran\Notification\NotificationMaker;

class N2034_AlertLowFlowering extends Command
{

    protected $signature = 'baran:2034';

    protected $description = '2034: send kahesh goldehi';

    public function handle()
    {

        $products = [];

        foreach (Hole::query()->cursor() as $hole) {
            try {
                $sarma = TempRepository::sumSefrTaHaftTempInHours($hole->id);

                foreach ($hole->owners as $owner) {
                    $txt = "هشدار خسارت گلدهی مجموع نیاز سرمایی ".$sarma. "ساعت  ";

                    $should = 0;

                    foreach ($owner->pieces as $piece) {
                        $percent=0;
                        $product = ($products[$piece['product_id']] ??= Product::query()->find($piece['product_id']));

                        if (!$product) continue;

                        if (isset($product)&&$product['cool_need']) {
                            $percent = intval($sarma / $product['cool_need']) * 100;

                            if ($percent >= 100) $percent = 90;

                            if ($percent<=70) {
                                $txt .= "\n". " باغ " . $piece['Name'] . " " . $percent. "%";
                                $should++;
                            }
                        }
                    }

                    if ($should >= 4) NotificationMaker::make($owner->user->id, 2031, $txt)->register();
                }
            } catch (Exception $e) {
                continue;
            }
        }
    }

}
