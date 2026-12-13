<?php

namespace App\Console\Commands;

use App\Models\AbPieces;
use App\Models\Hole;
use App\Models\Product;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;

class N2006_EstimateProduct extends Command
{

    protected $signature = 'baran:2006';
    protected $description = '2006: send estimate product to owner';

    public function handle()
    {
        $products = [];

        foreach (Hole::query()->cursor() as $hole) {
            try {

                foreach ($hole->owners as $owner) {
                    $txt = "انتظار محصول(مبنای آبیاری) باغ های ایستگاه {$hole['Name']}:";

                    $should = 0;

                    foreach ($owner->pieces as $piece) {

                        $product = ($products[$piece['product_id']] ??= Product::query()->find($piece['product_id']));

                        if (!$product) continue;

                        $start_date = Carbon::parse($product->sale_keshavarzi)->year(date('Y'));

                        $ab_yesterday = AbPieces::query()
                            ->where('piece_id', $piece['id'])
                            ->where('date', date('Y-m-d', strtotime('yesterday')))
                            ->first();

                        if (!$ab_yesterday) continue;

                        $sum_ab = AbPieces::query()
                            ->where('piece_id', $piece['id'])
                            ->where('start_date', '>=', $start_date)
                            ->sum('sumAb');

                        $estimate = (int)(intval($sum_ab) / intval($product['estimated_liter_for_kg']));

                        $txt .= "\n" . $piece['Name'] . " $estimate کیلوگرم ";


                        $should++;
                    }
                    if ($should > 0 && $should < 6) {
                        NotificationMaker::make($owner->user->id, 2006, $txt)->register();
                    }
                }
            } catch (Exception $e) {
                continue;
            }
        }
    }
}
