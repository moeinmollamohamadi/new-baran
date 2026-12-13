<?php

namespace App\Http\Livewire\Agent;

use App\Models\Piece;
use App\Models\ProductGDDHistory;
use Livewire\Component;

class ShowPieceGddChart extends Component
{
    public $piece;

    public function mount(Piece $piece)
    {
        $this->piece = $piece;
    }

    public function render()
    {

        $hole_id = $this->piece->owner->hid;
        $product_id = $this->piece->product->id;

        $date_start = verta($this->piece->product->sale_keshavarzi)->year(verta()->year);

        if (isNimeAvvalSaleJalali()) $date_start->addYear(-1);

        $hist = ProductGDDHistory::query()
            ->where('product_id', $product_id)
            ->where('hole_id', $hole_id)
            ->whereDate('created_at', '>=', $date_start->formatGregorian('Y-m-d'))
            ->get();

        $gdd = [];
        $gddSum = [];
        $dates = [];
        $sum = 0;

        foreach ($hist as $h) {

            $sum += floatval($h['gdd']);

            array_push($dates, verta($h['created_at'])->formatJalaliDate());
            array_push($gdd, $h['gdd']);
            array_push($gddSum, $sum);
        }

        $data = [
            'date_start' => $date_start->formatJalaliDate(),
            'gdd' => $gdd,
            'gddSum' => $gddSum,
            'dates' => $dates,
        ];

        return view('livewire.agent.show-piece-gdd-chart', $data);
    }
}
