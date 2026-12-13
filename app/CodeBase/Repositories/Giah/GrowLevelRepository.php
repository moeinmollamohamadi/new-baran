<?php


namespace App\CodeBase\Repositories\Giah;

use App\Models\ProductGrowLevel;

class GrowLevelRepository
{
    public static function getLevelTitle($product_id, $sum_gdd): string
    {
        $level = ProductGrowLevel::query()->where('product_id', $product_id)->where('sum_gdd', '<=', $sum_gdd)->orderBy('sum_gdd', 'desc')->first();
        return $level['title'] ?? 'خطا! مرحله رشد برای محصول مورد نظر یافت نشد!';
    }
}
