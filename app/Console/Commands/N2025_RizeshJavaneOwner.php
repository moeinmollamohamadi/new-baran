<?php

namespace App\Console\Commands;

use App\Models\Hole;
use App\Models\Owner;
use App\Models\PieceDailyParameter;
use App\Models\Product;
use App\Repository\TempRepository;
use Exception;
use Illuminate\Console\Command;
use Kavoshgaran\Notification\NotificationMaker;

class N2025_RizeshJavaneOwner extends Command
{
    protected $signature = 'baran:2086';

    protected $description = '2025: send rizesh_owner report';

    public function handle()
    {
        foreach (Hole::query()->cursor() as $hole) {
            try {
                $sarma = TempRepository::sumZirSefrTempInHours($hole->id);

                foreach ($hole->owners as $owner) {
                    $txt = "هشدار ریزش محصول با کمبود نیاز سرمایی:";

                    $should = 0;

                    foreach ($owner->pieces as $piece) {
                        $product =  Product::query()->find($piece['product_id']);

                        if ($product&&$product['rizesh']) {
                            $percent = intval($sarma / $product['rizesh']) * 100;

                            if ($percent > 100) $percent = 100;

                            PieceDailyParameter::query()
                                ->where('piece_id', $piece->id)
                                ->where('product_id', $piece->product_id)
                                ->where('date', date('Y-m-d'))
                                ->update([
                                    'rizesh_javane_probability' => $percent,
                                ]);

                            if ($sarma>=$product['rizesh']) {
                                $txt .= "\n". " باغ " . $piece['Name'] . " ";
                                $should++;
                            }

                        }

                    }

                    if ($should >= 4) {
                        NotificationMaker::make($owner->user->id, 2025, $txt)->register();
                    }
                }
            } catch (Exception $e) {
                continue;
            }
        }

//        Owner::query()
//            ->with(['piece', 'hole'])
//            ->chunk(25, function ($owners) {
//                foreach ($owners as $owner) {
//
//                    $txt = "هشدار ریزش محصول با کمبود نیاز سرمایی باغ های ایستگاه {$owner->hole->Name}:";
//
//                    $should = 0;
//
//                    foreach ($owner->pieces as $piece) {
//
//                        $percent = PieceDailyParameter::query()
//                            ->where('piece_id', $piece->id)
//                            ->where('product_id', $piece->product_id)
//                            ->where('date', date('Y-m-d'))
//                            ->value('rizesh_javane_probability');
//
//                        if (!$percent) continue;
//
//                        $txt .= "\n" . $piece['Name'] . " $percent درصد ";
//
//                        $should++;
//                    }
//
//                    if ($should > 0 && $should < 6) {
//                        NotificationMaker::make($owner->user->id, 2086, $txt)->register();
//                    }
//                }
//            });

//        $products = [];

    }
}
