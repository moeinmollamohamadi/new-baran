<?php

namespace App\Http\Livewire\Owner;

use App\CodeBase\Repositories\SarmaZadegi\FrostbiteCalculator;
use App\Models\CloudCover;
use App\Models\Hole;
use App\Models\HoleRotobat;
use App\Models\HoleTemp;
use App\Models\HoleWind;
use App\Models\Piece;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator;
use Kavoshgaran\Services\HoleTempService;
use Kavoshgaran\Session\SessionManager;
use Kavoshgaran\Sun\Sun;
use Livewire\Component;
use Throwable;

class ShowWeatherPiece extends Component
{
    public $hole;
    public $date = '';
    public $piece = '';
    public $index = '';
    public $future = false;
    public $old = false;

    protected $queryString = ['date'];
    protected $listeners = ['setDate'];

    public function mount()
    {

        $this->index = request('index');
        $this->future = request('future', false);
        $this->old = request('old', false);
//        dd($this->old);
        $this->hole = Hole::query()->find(SessionManager::getHoleId());
        $this->date = en_num(request('date', now()->toDateString()));
        $this->piece = Piece::query()->find(SessionManager::getPieceId());
    }

    public function setDate($unix)
    {
        $this->date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function getSarmaZadegiMessage($tempSarmaZadegi, $dateSarmaZadegi): string
    {
        try {
            $percentSarmazadegi = EmpiricalFrostbiteCalculator::calculate($this->hole, $dateSarmaZadegi);

            if ($percentSarmazadegi->hasError()) return $percentSarmazadegi->getErrorMessage();

            $percentSarmazadegi = $percentSarmazadegi->getValue()->getPossibility();

            if ($percentSarmazadegi <= 50)
                return "احتمال سرمازدگی کم ($percentSarmazadegi%) می باشد.";
            else
                return "احتمال سرمازدگی زیاد ($percentSarmazadegi%) می باشد.";
        } catch (Throwable $e) {
            return "متاسفانه خطایی در محاسبه میزان سرمازدگی بوجود امد :(";
        }
    }

    public function getEhtemealSarmaZadegiMessage($maxTemp, $dewPiont): string
    {
        try {
            $percentSarmazadegi = FrostbiteCalculator::frostbitePossibilityPercentByDevPointAndMaxTemp($this->hole->id, $maxTemp, $dewPiont);
            $percentSarmazadegi = round($percentSarmazadegi, 1);
            if ($percentSarmazadegi <= 50)
                return "احتمال سرمازدگی کم ($percentSarmazadegi%) می باشد.";
            else
                return "احتمال سرمازدگی زیاد ($percentSarmazadegi%) می باشد.";
        } catch (Throwable $e) {
            return "متاسفانه خطایی در محاسبه میزان سرمازدگی بوجود امد :(";
        }
    }

    public function render()
    {
        $dateSarmaZadegi = (now()->hour < 6) ? now()->subDay()->toDateString() : now()->toDateString();
        $sunsetTimeStamp = Sun::getSunsetTimeStamp($dateSarmaZadegi, $this->hole->lat, $this->hole->lon);
        $timeSarmaZadegi = Carbon::createFromTimestamp($sunsetTimeStamp)->addHours(2)->format('H:i:00');
        $tempSarmaZadegi = HoleTempService::inexactDateTime($this->hole->id, $sunsetTimeStamp + 3600 + 3600, 45*60);

        $winds = HoleWind::query()
            ->where('hid', $this->hole->id)
            ->orderBy('Date')
            ->orderBy('Time')
            ->where(
                fn($q) => $q->where(fn($q) => $q->where('Date', '=', en_num($this->date))->where('Time', '>=', '00:00:00'))
                    ->orWhere(fn($q) => $q->where('Date', '=', \Carbon\Carbon::parse(en_num($this->date)))
                        ->where('Time', '<=', '23:59:59'))
            )
            ->get();

        $rotobats = HoleRotobat::query()
            ->where('hid', $this->hole->id)
            ->orderBy('Date')
            ->orderBy('Time')
            ->where(
                fn($q) => $q->where(fn($q) => $q->where('Date', '=', en_num($this->date))->where('Time', '>=', '00:00:00'))
                    ->orWhere(fn($q) => $q->where('Date', '=', \Carbon\Carbon::parse(en_num($this->date)))
                        ->where('Time', '<=', '23:59:59'))
            )
            ->get();

        $temps = HoleTemp::query()
            ->where('hid', $this->hole->id)
            ->orderBy('Date')
            ->orderBy('Time')
            ->where(
                fn($q) => $q->where(fn($q) => $q->where('Date', '=', en_num($this->date))->where('Time', '>=', '00:00:00'))
                    ->orWhere(fn($q) => $q->where('Date', '=', \Carbon\Carbon::parse(en_num($this->date)))
                        ->where('Time', '<=', '23:59:59'))
            )
            ->get();

        $now=now()->toDateTimeImmutable();
//        \Illuminate\Support\Facades\Cache::flush();
        $current= $this->hole->ForecastCurrent_weatherApi($now);
        $dailyForecast=$this->hole->ForecastDaily_weatherApi($now);
        $hourlyForecast=$this->hole->ForecastHourly_weatherApi($now);

        $max = DB::table('holetemps')->where("hid", $this->hole->id)->whereDate('Date', date('Y-m-d'))->max('temp');
        $min = DB::table('holetemps')->where("hid", $this->hole->id)->whereDate('Date', date('Y-m-d'))->min('temp');


        return view('livewire.owner.show-weather-piece', [
            'dailyForecast' => $dailyForecast,
            'hourlyForecast' => $hourlyForecast,
            'current' => $current,
            'today' => isset($dailyForecast[0])?$dailyForecast[0]:null,
            'max' => $max,
            'min' => $min,

            'dateSarmaZadegi' => $dateSarmaZadegi,
            'timeSarmaZadegi' => $timeSarmaZadegi,
            'tempSarmaZadegi' => $tempSarmaZadegi,
            'cloudcovers' => CloudCover::query()->where('hole_id', $this->hole->id)->orderBy('id', 'Desc')->get(),

            'winds' => $winds,
            'rotobats' => $rotobats,
            'temps' => $temps,

        ]);

    }

}
