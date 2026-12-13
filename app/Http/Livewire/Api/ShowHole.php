<?php

namespace App\Http\Livewire\Api;

use App\amirilidan78\HoleFunctions;
use App\CodeBase\Repositories\Giah\DailyAverageETC;
use App\Models\AbPieces;
use App\Models\DropHole;
use App\Models\DropPublic;
use App\Models\Hole;
use App\Models\Piece;
use Hekmatinasser\Verta\Verta;
use Kavoshgaran\Services\HoleRotobatService;
use Kavoshgaran\Services\HoleTempService;
use Kavoshgaran\Session\SessionManager;
use Kavoshgaran\Sun\Sun;
use Livewire\Component;

class ShowHole extends Component
{
    public $hole;

    public $air;
    public $neediness;
    public $garden;
    public $soilmoisture;
    public $water;

    public function mount(Hole $hole)
    {
        $this->hole = $hole->load('pieces');

        $this->air = request('Air');
        $this->water = request('Water');
        $this->garden = request('Garden');
        $this->soilmoisture = request('soilmoisture');
        $this->neediness = request('Neediness');

    }
//    public function darkApiForecast(Hole $hole)
//    {
//        return $hole->forecast();
//    }


    public function tabkhir($piece_id, $hid, $product)
    {
        if (empty($product)) {
            return "خطا در محاسبه";
        }

        $etc = DailyAverageETC::etc($piece_id, $hid, date('Y-m-d'));

        if ($etc == null) return "خطا در محاسبه";

        return round($etc, 2);
    }

    public function SumAb($piece_id)
    {
        $pieceAb = AbPieces::query()
            ->where('piece_id', $piece_id)
            ->orderBy('date', 'desc')
            ->first();

        return ($pieceAb) ? $pieceAb->sumAb : 0;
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

        if ($dropsHole->count() || $dropsPublic->count()) {
            $array = [];

            if ($dropsHole->count())
                foreach ($dropsHole as $droph)
                    array_push($array, ['DropName' => $droph->DropName, 'dropProb' => $droph->dropProb()]);

            if ($dropsPublic->count())
                foreach ($dropsPublic as $dropP)
                    array_push($array, ['DropName' => $dropP->DropName, 'dropProb' => $dropP->dropProb()]);


            $max = max(array_column($array, 'dropProb'));

            $collect = collect($array);
            $search = $collect->where('dropProb', $max)->first();

            return $search['DropName'] . ' ' . '٪' . $search['dropProb'];
        } else {
            return 'ثبت نشده';
        }
    }

    public function Air()
    {
        if (!isset($this->air))
            $this->redirectRoute('company.details-hole', ['Air' => true, $this->hole ]);
    }
    public function Neediness()
    {
        if (!isset($this->neediness))
            $this->redirectRoute('company.details-hole', ['Neediness' => true, $this->hole ]);
    }
    public function Water()
    {
        if (!isset($this->water))
            $this->redirectRoute('company.details-hole', ['Water' => true, $this->hole]);
    }
    public function SoilMoisture()
    {
        if (!isset($this->soilmoisture))
            $this->redirectRoute('company.details-hole', ['soilmoisture' => true, $this->hole]);
    }

    public function Garden()
    {
        if (!isset($this->garden))
            $this->redirectRoute('company.details-hole', ['Garden' => true, $this->hole]);
    }

    public function dateAbGhabli()
    {
        $selectedPiece = Piece::query()->find(SessionManager::getPieceId());
        if (isset($selectedPiece->last_ab_at)) {

            $vertaDate = new Verta($selectedPiece->last_ab_at);
            $daysDifference = Verta::now()->diffDays($vertaDate);
            return $daysDifference;

        }else{
            return null;
        }

    }

    public function render()
    {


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

        return view('livewire.api.show-hole',[
            'color'=>$color,
            'DateAbGhabli' => $this->dateAbGhabli(),
        ]);
    }
}
