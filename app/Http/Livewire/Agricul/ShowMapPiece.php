<?php
//
//namespace App\Http\Livewire\Agricul;
//
//use App\CodeBase\Repositories\Giah\DailyAverageETC;
//use App\Models\AbPieces;
//use App\Models\Agrihole;
//use App\Models\DropHole;
//use App\Models\DropPublic;
//use App\Models\Hole;
//use App\Models\HoleStatus;
//use App\Models\Piece;
//use Livewire\Component;
//use function auth;
//
//class ShowMapPiece extends Component
//{
//    public $holes;
//    public $hid;
//
//
//
//    public $air;
//    public $pump;
//    public $garden;
//    public $water;
//    public $radar;
//
//    public $hole;
//    public $soilmoisture;
//    public function mount(Hole $hole)
//    {
//
//        $def_hid = Agrihole::query()->where('agid', auth()->user()->agricul->id)->value('hid');
//
//        $this->hid = request('hid', $def_hid);
//        $this->air = request('Air');
//        $this->pump = request('Pump');
//        $this->soilmoisture = request('SoilMoisture');
//        $this->water = request('Water');
//        $this->garden = request('Garden');
//        $this->radar = request('radar');
//        $this->hole = Hole::query()->find($this->hid);
//    }
//
//    public function updated()
//    {
//        $this->redirectRoute('nAgricul.map-agricul', ['hid' => $this->hid]);
//    }
//
//
//    public function Air()
//    {
//        if (!isset($this->air))
//            $this->redirectRoute('nAgricul.map-agricul', ['Air' => true, 'hid' => $this->hid]);
//    }
//
//    public function Radar()
//    {
//        if (!isset($this->radar))
//            $this->redirectRoute('nAgricul.map-agricul', ['radar' => true, 'Garden' => false, 'hid' => $this->hid]);
//
//    }
//
//    public function Pump()
//    {
//        if (!isset($this->pump))
//            $this->redirectRoute('nAgricul.map-agricul', ['Pump' => true, 'hid' => $this->hid]);
//    }
//
//    public function SoilMoisture()
//    {
//        if (!isset($this->soilmoisture)) {
//            $this->redirectRoute('nAgricul.map-agricul', [
//                'SoilMoisture' => true,
//                $this->hole
//            ]);
//        }
//    }
//
//
//
//    public function Water()
//    {
//        if (!isset($this->water))
//            $this->redirectRoute('nAgricul.map-agricul', ['Water' => true, 'hid' => $this->hid]);
//    }
//
//    public function Garden()
//    {
//        if (!isset($this->garden))
//            $this->redirectRoute('nAgricul.map-agricul', ['Garden' => true, 'hid' => $this->hid]);
//    }
//
//    public function count_ac_off(Hole $hole)
//    {
//        return count(HoleStatus::query()->where('hid', $hole['id'])->where('Status', 'OFF')->where('created_at', '>=', now()->startOfMonth())->get());
//    }
//
//    public function count_pump_off(Hole $hole)
//    {
//        return count(HoleStatus::query()->where('hid', $hole['id'])->where('Status', 'OFF')->wheredate('created_at', '>=', now()->startOfMonth())->get());
//    }
//
//    public function tabkhir($piece_id, $hid, $product)
//    {
//        if (empty($product)) {
//            return "خطا در محاسبه";
//        }
//
//        $etc = DailyAverageETC::etc($piece_id, $hid, date('Y-m-d'));
//
//        if ($etc == null) return "خطا در محاسبه";
//
//        return round($etc, 2);
//    }
//
//    public function SumAb($piece_id)
//    {
//        $pieceAb = AbPieces::query()
//            ->where('piece_id', $piece_id)
//            ->orderBy('date', 'desc')
//            ->first();
//
//        return ($pieceAb) ? $pieceAb->sumAb : 0;
//    }
//
//    public function darkApiForecast(Hole $hole)
//    {
//        return $hole->forecast();
//    }
//
//    public function Drop(Hole $hole)
//    {
//        $dropsHole = DropHole::query()
//            ->where('hid', $hole->id)
//            ->whereNotNull('start_date')
//            ->whereNotNull('end_date')
//            ->where('start_date', '<=', date('Y-m-d'))
//            ->where('end_date', '>=', date('Y-m-d'))
//            ->where('Visiable', 1)
//            ->get();
//
//        $dropsPublic = DropPublic::query()
//            ->where('active', 1)
//            ->where('city', $hole->City)
//            ->where('ostan', $hole->Ostan)
//            ->get();
//
//        if ($dropsHole->count() || $dropsPublic->count()) {
//            $array = [];
//
//            if ($dropsHole->count())
//                foreach ($dropsHole as $droph)
//                    array_push($array, ['DropName' => $droph->DropName, 'dropProb' => $droph->dropProb()]);
//
//            if ($dropsPublic->count())
//                foreach ($dropsPublic as $dropP)
//                    array_push($array, ['DropName' => $dropP->DropName, 'dropProb' => $dropP->dropProb()]);
//
//
//            $max = max(array_column($array, 'dropProb'));
//
//            $collect = collect($array);
//            $search = $collect->where('dropProb', $max)->first();
//
//            return $search['DropName'] . ' ' . '٪' . $search['dropProb'];
//        } else {
//            return 'ثبت نشده';
//        }
//    }
//
//
//    public function render()
//    {
//        $hids = Agrihole::query()->where('agid', auth()->user()->agricul->id)->pluck('hid');
//
//        $this->holes = Hole::query()->whereIn("id", $hids)->get();
//
//        if (isset($this->hid)) {
//            $pieces = Piece::query()
//                ->where("hole_id", $this->hid)
//                ->get();
//        }
//        if (!isset($this->water) && !isset($this->garden) && !isset($this->pump) && !isset($this->air))
//            $this->garden = true;
//
//
//
//        return view('livewire.agricul.show-map-piece', [
//            'pieces' => $pieces ?? [],
//        ]);
//
//    }
//}


namespace App\Http\Livewire\Agricul;

use App\CodeBase\Repositories\Giah\DailyAverageETC;
use App\Models\AbPieces;
use App\Models\Agrihole;
use App\Models\DropHole;
use App\Models\DropPublic;
use App\Models\Hole;
use App\Models\HoleStatus;
use App\Models\Piece;
use App\Models\DevicesControlPump;

use Livewire\Component;

use function auth;

class ShowMapPiece extends Component
{
    public $holes;
    public $hid;

    public $air;
    public $pump;
    public $garden;
    public $water;
    public $radar;

    public $hole;
    public $soilmoisture;

    protected $queryString = [
        'hid' => ['except' => ''],
        'air' => ['except' => false],
        'pump' => ['except' => false],
        'water' => ['except' => false],
        'garden' => ['except' => false],
        'soilmoisture' => ['except' => false],
        'radar' => ['except' => false],
    ];

    public function mount(Hole $hole)
    {
        $def_hid = Agrihole::query()
            ->where('agid', auth()->user()->agricul->id)
            ->value('hid');

        $this->hid = request('hid', $def_hid);
        $this->air = request('Air');
        $this->pump = request('Pump');
        $this->soilmoisture = request('SoilMoisture');
        $this->water = request('Water');
        $this->garden = request('Garden');
        $this->radar = request('radar');
        $this->hole = Hole::find($this->hid);
    }

    public function updatedHid($value)
    {
        $this->hole = Hole::find($value);
        $this->emit('holeChanged', $value); // اطلاع JS
    }



    public function Air()
    {
        $this->redirectWithHid(['Air' => true]);
    }

    public function Radar()
    {
        $this->redirectWithHid(['radar' => true, 'Garden' => false]);
    }

    public function Pump()
    {
        $this->redirectWithHid(['Pump' => true]);
    }

    public function SoilMoisture()
    {
        $this->soilmoisture = true;
        $this->garden = $this->water = $this->pump = $this->air = $this->radar = false;

        $this->redirectWithHid(['SoilMoisture' => true]);
    }


    public function Water()
    {
        $this->redirectWithHid(['Water' => true]);
    }

    public function Garden()
    {
        $this->redirectWithHid(['Garden' => true]);
    }

    private function redirectWithHid(array $params)
    {
        $params['hid'] = $this->hid;
        $this->redirectRoute('nAgricul.map-agricul', $params);
    }

    public function count_ac_off(Hole $hole)
    {
        return HoleStatus::query()
            ->where('hid', $hole->id)
            ->where('Status', 'OFF')
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();
    }

    public function count_pump_off(Hole $hole)
    {
        return HoleStatus::query()
            ->where('hid', $hole->id)
            ->where('Status', 'OFF')
            ->whereDate('created_at', '>=', now()->startOfMonth())
            ->count();
    }

    public function tabkhir($piece_id, $hid, $product)
    {
        if (empty($product)) return "خطا در محاسبه";

        $etc = DailyAverageETC::etc($piece_id, $hid, date('Y-m-d'));
        return $etc === null ? "خطا در محاسبه" : round($etc, 2);
    }

    public function SumAb($piece_id)
    {
        $pieceAb = AbPieces::query()
            ->where('piece_id', $piece_id)
            ->orderBy('date', 'desc')
            ->first();

        return $pieceAb ? $pieceAb->sumAb : 0;
    }

    public function Drop(Hole $hole)
    {
        $dropsHole = DropHole::query()
            ->where('hid', $hole->id)
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->where('start_date', '<=', date('Y-m-d'))
            ->where('end_date', '>=', date('Y-m-d'))
            ->where('Visiable', 1)
            ->get();

        $dropsPublic = DropPublic::query()
            ->where('active', 1)
            ->where('city', $hole->City)
            ->where('ostan', $hole->Ostan)
            ->get();

        $array = [];

        foreach ($dropsHole as $droph) $array[] = ['DropName' => $droph->DropName, 'dropProb' => $droph->dropProb()];
        foreach ($dropsPublic as $dropP) $array[] = ['DropName' => $dropP->DropName, 'dropProb' => $dropP->dropProb()];

        if (count($array)) {
            $max = max(array_column($array, 'dropProb'));
            $collect = collect($array);
            $search = $collect->where('dropProb', $max)->first();
            return $search['DropName'] . ' ' . '٪' . $search['dropProb'];
        }

        return 'ثبت نشده';
    }

    public function render()
    {
        $hids = Agrihole::query()->where('agid', auth()->user()->agricul->id)->pluck('hid');
        $this->holes = Hole::whereIn('id', $hids)->get();

        $pieces = isset($this->hid) ? Piece::where('hole_id', $this->hid)->get() : collect();


        if (
            !$this->water &&
            !$this->garden &&
            !$this->pump &&
            !$this->air &&
            !$this->soilmoisture &&
            !$this->radar
        ) {
            $this->garden = true;
        }

        $percentSarmazadegi = "";
        $calc = \Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator::calculate($this->hole, (now()->hour < 6) ? now()->subDay()->toDateString() : now()->toDateString());

        try {
            if($calc->hasError()){
                $percentSarmazadegi = "";
            }
            else {
                $percentSarmazadegi = $calc->getValue()->getPossibility() ;
            }
        }
        catch (Exception $e){
            $percentSarmazadegi = "";
        }


//        $dateSarmaZadegi = (now()->hour < 6) ? now()->subDay()->toDateString() : now()->toDateString();
//        $sunsetTimeStamp = Sun::getSunsetTimeStamp($dateSarmaZadegi, $this->hole->lat, $this->hole->lon);
//        $tempSarmaZadegi = HoleTempService::inexactDateTime($this->hole->id, $sunsetTimeStamp+3600+3600, 45*60);

        if($percentSarmazadegi){
            if ($percentSarmazadegi>=45)
                $color='#D21312';
            elseif($percentSarmazadegi>5 && $percentSarmazadegi<45)
                $color='#f58888';
            else
                $color='#27a624';
        }
        else
            $color='#27a624';


        return view('livewire.agricul.show-map-piece', [
            'pieces' => $pieces,
            'color'=>$color,
        ]);
    }


}
