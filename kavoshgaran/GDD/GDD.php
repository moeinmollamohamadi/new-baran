<?php

namespace Kavoshgaran\GDD;

use App\Events\GrowLevelChangedEvent;
use App\Models\Hole;
use App\Models\HoleTemp;
use App\Models\Piece;
use App\Models\Product;
use App\Models\ProductGDDHistory;
use App\Models\ProductGrowLevel;
use Carbon\Carbon;
use Exception;

class GDD
{
    public static function gdd(float $t_max, float $t_min, float $t_limit, float $t_base): float
    {

        $t_avg = ($t_max + $t_min) / 2;

        if ($t_avg > $t_limit) {

            return $t_limit - $t_base;
        }

        if ($t_avg < $t_base) {

            return 0;
        }

        return $t_avg - $t_base;
    }

    /**
     * @throws Exception
     */
    public static function update(Piece $piece): void
    {
        $gdd_date = $piece['gdd_date'];
        $hole = $piece->hole;
        $product = $piece->product;

        if (!$gdd_date || !$hole || !$product) throw new Exception('GDD parameters not valid!');

        $new_sum_gdd = floatval($piece['sum_gdd']) + self::calculatePastDaysSumGDD($hole, $product, $gdd_date);

        self::updateLevel($piece, $product, $new_sum_gdd);
    }

    /**
     * @throws Exception
     */
    public static function updateQuietly(Piece $piece): void
    {
        $gdd_date = $piece['gdd_date'];
        $hole = $piece->hole;
        $product = $piece->product;

        if (!$gdd_date || !$hole || !$product) throw new Exception('GDD parameters not valid!');

        $new_sum_gdd = floatval($piece['sum_gdd']) + self::calculatePastDaysSumGDD($hole, $product, $gdd_date);

        self::updateLevelQuietly($piece, $product, $new_sum_gdd);
    }


    public static function calculatePastDaysSumGDD(Hole $hole, Product $product, string $gdd_date): float
    {
        $sum_gdd = 0;
        $gdd_date = Carbon::parse($gdd_date);

        while ($gdd_date->diffInDays(now(), false) > 0) {
            //try gdd cache
            $cached_gdd = ProductGDDHistory::query()
                ->where('hole_id', $hole['id'])
                ->where('product_id', $product['id'])
                ->whereDate('date', $gdd_date->format('Y-m-d'))
                ->value('gdd');

            // use cache if available
            if ($cached_gdd) {
                $sum_gdd += floatval($cached_gdd);
                continue;
            }

            $max = HoleTemp::getDateHoleMaxTemp($hole['id'], $gdd_date->format('Y-m-d'));
            $min = HoleTemp::getDateHoleMinTemp($hole['id'], $gdd_date->format('Y-m-d'));

            $day_gdd = $product->calculateGDD($max, $min) ?? 0;

            $sum_gdd += $day_gdd;

            //write gdd to cache
            ProductGDDHistory::query()
                ->create([
                    'hole_id' => $hole['id'],
                    'product_id' => $product['id'],
                    'gdd' => $day_gdd,
                    'date' => $gdd_date->format('Y-m-d'),
                    'created_at' => now(),
                ]);

            $gdd_date->addDay();
        }

        return $sum_gdd;
    }

    public static function calculateDayGDD(Piece $piece, string $gdd_date): float
    {
        $hole = $piece->hole;
        $product = $piece->product;

        $cached_gdd = ProductGDDHistory::query()
            ->where('hole_id', $hole['id'])
            ->where('product_id', $product['id'])
            ->whereDate('date', $gdd_date)
            ->value('gdd');

        // use cache if available
        if ($cached_gdd) return $cached_gdd;

        $max = HoleTemp::getDateHoleMaxTemp($hole['id'], $gdd_date);
        $min = HoleTemp::getDateHoleMinTemp($hole['id'], $gdd_date);

        return $product->calculateGDD($max, $min) ?? 0;
    }

    /**
     * @param Piece $piece
     * @param Product $product
     * @param float $new_sum_gdd
     */
    private static function updateLevel(Piece $piece, Product $product, float $new_sum_gdd): void
    {
        $beforeLevel = $piece->level;
        $afterLevel = self::getLevelByGDD($product, $new_sum_gdd);

        //check if level has changed
        if ($beforeLevel && $afterLevel && $beforeLevel['id'] != $afterLevel['id']) {
            event(new GrowLevelChangedEvent($piece, $afterLevel['id']));
        }

        if (!$beforeLevel && $afterLevel) {
            event(new GrowLevelChangedEvent($piece, $afterLevel['id']));
        }

        self::updateLevelQuietly($piece, $product, $new_sum_gdd);
    }

    private static function updateLevelQuietly(Piece $piece, Product $product, float $new_sum_gdd): void
    {
        $afterLevel = self::getLevelByGDD($product, $new_sum_gdd);

        self::updateGdd($piece, $afterLevel, $new_sum_gdd);
    }

    /**
     * @param Piece $piece
     * @param ProductGrowLevel $level
     * @param float $sum_gdd
     */
    private static function updateGdd(Piece $piece, ProductGrowLevel $level, float $sum_gdd = 0): void
    {
        $piece->update(['sum_gdd' => $sum_gdd, 'gdd_date' => date('Y-m-d'), 'last_level_id' => $level['id']]);
    }

    public static function getLevelByGDD(Product $product, float $sum_gdd)
    {
        return ProductGrowLevel::query()->whereProduct($product)->whereGDD($sum_gdd)->orderBy('sum_gdd', 'desc')->first();
    }

    public static function isHarvestTime(Piece $piece)
    {
        return $piece->level['is_harvest'] ?? false == true;
    }

    public static function isHarvestTimeByGDD(Product $product, $sum_gdd)
    {
        return self::getLevelByGDD($product, $sum_gdd)['is_harvest'] ?? false == true;
    }
}
