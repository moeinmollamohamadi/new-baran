<?php

namespace App\Console\Commands;

use App\Models\Hole;
use App\Models\Product;
use Exception;
use Hekmatinasser\Verta\Verta;
use Illuminate\Console\Command;
use Kavoshgaran\Notification\NotificationMaker;
use Kavoshgaran\Temperature\HeatUnitCalculator;

class N2084_old_GarmaZadegiOwner extends Command
{
    protected $signature = 'baran:2084';
    protected $description = '2084: send damage garma_zadegi report';

    public function handle()
    {
        Hole::chunk(100, function ($holes) {

            foreach ($holes as $hole) {

                try {

                    $heat_unit = HeatUnitCalculator::thisYear($hole->id);

                    $day = Verta::now()->format('%B %d، %Y');

                    foreach ($hole->owners as $owner) {
                        try {
                            $pieces = $owner->pieces;

                            if (!$pieces) continue;

                            $txt = $this->getText($hole['Name'], $pieces, $heat_unit, $day);

                            if ($txt) NotificationMaker::make($owner->user->id, 2084, $txt);
                        } catch (Exception $e) {

                            continue;
                        }
                    }
                } catch (Exception $e) {

                    continue;
                }
            }
        });
    }

    private function getText($hole_name, $pieces, $heat_unit, $day): string
    {

        $products = [];

        $txt = 'با سلام';

        $txt .= "\n" . "احتمال گرمازدگی محصولات شما از ایستگاه $hole_name از تاریخ $day تا امروز به صورت زیر میباشد:";

        $should = false;

        foreach ($pieces as $piece) {

            if (in_array($piece['product_id'], $products)) continue;

            $products[] = $piece['product_id'];

            $product = Product::query()->find($piece['product_id']);

            if (empty($product)) continue;

            $percent = ($heat_unit / $product['garmazadegi']) * 100;
            $percent = intval($percent);

            if ($percent > 100) $percent = 100;

            $txt .= "\n" . $product['Name'] . " " . $product['Type'] . " $percent درصد ";
            $should = true;
        }

        return $should ? $txt : '';
    }
}
