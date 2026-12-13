<?php

namespace App\Console\Commands;

use App\Models\Hole;
use App\Models\Product;
use App\Repository\TempRepository;
use Exception;
use Illuminate\Console\Command;
use Kavoshgaran\Notification\NotificationMaker;

class N2031_AlertPookiOwner extends Command
{

    protected $signature = 'baran:2031';

    protected $description = '2031: send alert_pooki_owner';

    public function handle()
    {
        $products = [];

        foreach (Hole::query()->cursor() as $hole) {
            try {
                $sumHighTempInHours = TempRepository::sumHighTempEmsalInHours($hole->id);

                foreach ($hole->owners as $owner) {
                    $txt = "نیاز گرمایی آستانه پوکی باغ های ایستگاه {$hole['Name']}:";

                    $should = 0;

                    foreach ($owner->pieces as $piece) {
                        $product = ($products[$piece['product_id']] ??= Product::query()->find($piece['product_id']));

                        if (!$product) continue;

                        if ($sumHighTempInHours>=$product['pooki']) {
                            $txt .= "\n". " باغ " . $piece['Name'] . " ";
                            $should++;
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
