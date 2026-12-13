<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kavoshgaran\GDD\GDD;

class Pest extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function calculateGDD($product_id, float $tmax, float $tmin)
    {
        $pp = PestProduct::query()
            ->where('product_id', $product_id)
            ->where('pest_id', $this->id)
            ->get();

        $limit = $pp['gdd_temp_limit'];
        $base = $pp['gdd_temp_base'];

        if (is_null($limit) || is_null($base)) return 0;

        $gdd = GDD::gdd(
            $tmax,
            $tmin,
            $limit,
            $base
        );

        if ($gdd > 0) return $gdd;

        return 0;
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)
            ->withPivot(['census_start', 'census_end', 'gdd_temp_limit', 'gdd_temp_base', 'peak_1', 'peak_2', 'peak_3', 'peak_4'])
            ->withTimestamps();
    }
}
