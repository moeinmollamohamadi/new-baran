<?php

namespace App\Http\Livewire\Owner;

use App\CodeBase\Formulas\Formulas;
use App\Models\Hole;
use App\Models\HoleTemp;
use App\Models\Piece;
use App\Models\ProductGrowLevel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;

class ShowChartGdd extends Component
{
    public function render()
    {
        $piece = Piece::query()
            ->whereNotNull('product_id')
            ->whereNotNull('owner_id')
            ->where('id', SessionManager::getPieceId())
            ->with(['owner', 'product'])
            ->first();

        $product = $piece->product;

        $carbon = Carbon::parse($piece->product->sale_keshavarzi)->year(date('Y'));
        $date_start = $carbon;
        $date_end = now();

        $t_limit = $product['gdd_temp_limit'];
        $t_base = $product['gdd_temp_base'];


        $hole = Hole::query()->find(SessionManager::getHoleId());
        $hole_id = $hole->id;
        $gdd = [];
        $gddSum = [];
        $dates = [];
        $sum = 0;
        $level = $this->getLevelTitle($piece->product_id, 0);
        $levels = [];

        while ($date_start->diffInDays($date_end, false) >= 0) {


            $t_max = HoleTemp::getDateHoleMaxTemp($hole_id, $date_start->toDateString());
            $t_min = HoleTemp::getDateHoleMinTemp($hole_id, $date_start->toDateString());

            $gdd_day = Formulas::gdd($t_max, $t_min, $t_limit, $t_base);
            $sum += $gdd_day;

            if ($level != ($newLevel = $this->getLevelTitle($piece->product_id, $sum))) {
                $levels[] = [
                    'date' => verta($date_start)->format('d %B Y'),
                    'level' => $newLevel,
                ];
                $level = $newLevel;
            }

            array_push($dates, verta($date_start)->format('d %B Y'));
            array_push($gdd, $gdd_day);
            array_push($gddSum, $sum);

            $date_start->addDay();
        }


        return view('livewire.owner.show-chart-gdd'
            ,
            [
                'gddSum' => $gddSum,
                'dates' => $dates,
                'gdd' => $gdd,
                'levels' => $levels,
                'piece' => $piece,
            ]
        );
    }

    public function getLevelTitle($product_id, $sum): string
    {
        return ProductGrowLevel::query()->where('product_id', $product_id)->where('sum_gdd', '<=', $sum)->orderBy('sum_gdd', 'desc')->value('title') ?? 'خطا! مرحله رشد برای محصول مورد نظر یافت نشد!';
    }
}
