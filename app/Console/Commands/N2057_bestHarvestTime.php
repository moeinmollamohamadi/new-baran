<?php

namespace App\Console\Commands;

use App\Models\Notification;
use App\Models\Piece;
use Exception;
use Illuminate\Console\Command;
use Kavoshgaran\GDD\GDD;
use Kavoshgaran\Notification\NotificationMaker;

class N2057_bestHarvestTime extends Command
{
    protected $signature = 'baran:2057';

    protected $description = '2057: check is harvest time';

    public function handle()
    {
        Piece::query()
            ->with(['owner', 'product'])
            ->chunk(100, function ($pieces) {
                foreach ($pieces as $piece) {

                    try {
                        if (GDD::isHarvestTimeByGDD($piece->product, $piece['sum_gdd'])) {

                            $owner = $piece->owner;
                            $product = $piece->product;

                            $text = " بهترین زمان برداشت محصول ";
                            $text .= "{$product['Name']} ";
                            $text .= "باغ ";
                            $text .= "{$piece['Name']} ";
                            $text .= "فرارسیده است.";

                            NotificationMaker::make($owner->user->id,2057, $text);
                        }
                    } catch (Exception $exception) {
                        continue;
                    }
                }
            });

    }
}
