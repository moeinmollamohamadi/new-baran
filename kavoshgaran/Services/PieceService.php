<?php

namespace Kavoshgaran\Services;

use App\Models\Pest;
use App\Models\Piece;
use Illuminate\Support\Facades\DB;

class PieceService
{
    public static function getActivePests(Piece $piece)
    {
        $sum_gdd = $piece->sum_gdd;

        $pest_ids = DB::table('pest_product')
            ->where('product_id', $piece->product_id)
            ->where('sum_gdd', '<=', $sum_gdd)
            ->whereDate('census_start', '<=', now())
            ->whereDate('census_end', '>', now())
            ->pluck('pest_id');

        return Pest::query()
            ->find($pest_ids)
            ->map(function ($pest) use ($piece) {

                $pest['possibility'] = 0.30 + (PestService::reportAlpha($pest, $piece) * 0.65);

                return $pest;
            })
            ->sortBy('possibility');
    }
}
