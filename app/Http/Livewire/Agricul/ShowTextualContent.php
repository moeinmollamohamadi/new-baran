<?php

namespace App\Http\Livewire\Agricul;

use App\CodeBase\Repositories\SarmaZadegi\FrostbiteCalculator;
use App\Models\Agrihole;
use App\Models\Hole;
use App\Models\HoleTemp;
use Illuminate\Support\Carbon;
use Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator;
use Kavoshgaran\Services\HoleTempService;
use Kavoshgaran\Sun\Sun;
use Livewire\Component;

class ShowTextualContent extends Component
{
    public $date = '';
    public $start_date = '';
    public $end_date = '';

    public function mount()
    {
        /*        $this->date = '2020-3-17';*/
        $this->date = en_num(now()->subDay()->toDateString());
        $this->start_date = today()->toDateString();
        $this->end_date = today()->toDateString();
    }

    public function darkApiForecast(Hole $hole)
    {
        return $hole->forecast();
    }

    public function getTempSarmaZadegi($hole): string
    {
        $dateSarmaZadegi = (now()->hour < 6) ? now()->subDay()->toDateString() : now()->toDateString();
        $sunsetTimeStamp = Sun::getSunsetTimeStamp($dateSarmaZadegi, $hole->lat, $hole->lon);
        $tempSarmaZadegi = HoleTempService::inexactDateTime($this->hole->id, $sunsetTimeStamp + 3600 + 3600, 45*60);

        if (isset($tempSarmaZadegi)) return $tempSarmaZadegi;
        else return 'خطا';

    }

    public function getSarmaZadegiMessage($hole_id, $dateSarmaZadegi): string
    {
        try {
            $percentSarmazadegi = EmpiricalFrostbiteCalculator::calculate(Hole::find($hole_id), $dateSarmaZadegi);
            $percentSarmazadegi = $percentSarmazadegi->hasError() ? $percentSarmazadegi->getErrorMessage() : $percentSarmazadegi->getValue()->getPossibility();
            return $percentSarmazadegi;
        } catch (Throwable $e) {
            return "خطا";
        }
    }

    public function getEhtemealSarmaZadegiMessage($hole_id, $maxTemp, $dewPiont): string
    {
        try {
            $percentSarmazadegi = FrostbiteCalculator::frostbitePossibilityPercentByDevPointAndMaxTemp($hole_id, $maxTemp, $dewPiont);
            $percentSarmazadegi = round($percentSarmazadegi, 1);
            return $percentSarmazadegi;
        } catch (Throwable $e) {
            return "خطا";
        }
    }


    public function render()
    {
        $hids = Agrihole::query()->where('agid', auth()->user()->agricul->id)->pluck('hid');


        $holes = Hole::query()
            ->where('textual_content', 1)
            ->whereIn("id", $hids)
            ->orderBy('id', 'desc')
            ->get();

        $list_holes=$holes->pluck('id')->toArray();
        $temps_max = \App\Models\HoleTemp::query()
            ->whereIn('hid', $list_holes)
            ->whereBetween('Date', [date('Y-m-d', verta()->subHours(24)->timestamp), date('Y-m-d')
            ])
            ->where(function ($query) {
                $query->whereTime('Time', '>=', verta()->subHours(24)->format('H:i:s'))
                    ->orWhere(function ($query) {
                        $query->whereDate('Date', '=', date('Y-m-d'))
                            ->whereTime('Time', '<=', date('H:i:s'));
                    });
            })
            ->get();

        $temps_min = \App\Models\HoleTemp::query()
            ->whereIn('hid', $list_holes)
            ->whereBetween('Date', [date('Y-m-d', verta()->subHours(24)->timestamp), date('Y-m-d')
            ])
            ->where(function ($query) {
                $query->whereTime('Time', '>=', verta()->subHours(24)->format('H:i:s'))
                    ->orWhere(function ($query) {
                        $query->whereDate('Date', '=', date('Y-m-d'))
                            ->whereTime('Time', '<=', date('H:i:s'));
                    });
            })
            ->get();

        return view('livewire.agricul.show-textual-content', [
            'holes' => $holes,
            'temps_max' => $temps_max,
            'temps_min' => $temps_min,
        ])
            ->layout('layouts.tailwind-agricul');
    }
}
