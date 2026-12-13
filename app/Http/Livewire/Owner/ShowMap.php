<?php

namespace App\Http\Livewire\Owner;

use App\CodeBase\Repositories\Giah\DailyAverageETC;
use App\Models\AbPieces;
use App\Models\Agrihole;
use App\Models\DropHole;
use App\Models\DropPublic;
use App\Models\Hole;
use App\Models\HoleStatus;
use App\Models\IllnessReport;
use App\Models\Piece;
use App\Models\SatplatIndex;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use function auth;

class ShowMap extends Component
{
    public $holes;
    public $hid;


    public $ndvi;
    public $ndwi;

    public $air;
    public $pump;
    public $garden;
    public $water;

    public $MahvareMap;
    public $BaghMap;
    public $RadarMap;
    public $barg;


    public function mount()
    {
        $this->hid = request('hid');

        $this->ndvi = request('NDVI');
        $this->ndwi = request('NDWI');

        $this->air = request('Air');
        $this->pump = request('Pump');
        $this->water = request('Water');
        $this->garden = request('Garden');

        $this->MahvareMap = request('MahvareMap');
        $this->BaghMap = request('BaghMap');
        $this->RadarMap = request('RadarMap');
        $this->barg = request('barg');
        if (!isset($this->MahvareMap) && !isset($this->RadarMap) && !isset($this->BaghMap) && !isset($this->barg))
            $this->BaghMap = true;
    }

    public function updated()
    {
        $this->redirectRoute('nOwner.maps', ['hid' => $this->hid]);
    }

    public function NDVI()
    {
        if (!isset($this->ndvi))
            $this->redirectRoute('nOwner.maps', ['MahvareMap' => true, 'NDVI' => true, 'hid' => $this->hid]);
    }

    public function NDWI()
    {
        if (!isset($this->ndwi))
            $this->redirectRoute('nOwner.maps', ['MahvareMap' => true, 'NDWI' => true, 'hid' => $this->hid]);
    }


    public function Air()
    {
        if (!isset($this->air))
            $this->redirectRoute('nOwner.maps', ['Air' => true, 'hid' => $this->hid]);
    }

    public function Pump()
    {
        if (!isset($this->pump))
            $this->redirectRoute('nOwner.maps', ['Pump' => true, 'hid' => $this->hid]);
    }

    public function Water()
    {
        if (!isset($this->water))
            $this->redirectRoute('nOwner.maps', ['Water' => true, 'hid' => $this->hid]);
    }

    public function Garden()
    {
        if (!isset($this->garden))
            $this->redirectRoute('nOwner.maps', ['Garden' => true, 'hid' => $this->hid]);
    }

    public function MahvareMap()
    {
        if (!isset($this->MahvareMap))
            $this->redirectRoute('nOwner.maps', ['Garden' => true, 'MahvareMap' => true]);
    }

    public function Barg()
    {
        if (!isset($this->barg))
            $this->redirectRoute('nOwner.maps', ['barg' => true]);
    }

    public function BaghMap()
    {
        if (!isset($this->BaghMap))
            $this->redirectRoute('nOwner.maps', ['Garden' => true, 'BaghMap' => true]);
    }

    public function RadarMap()
    {
        if (!isset($this->RadarMap))
            $this->redirectRoute('nOwner.maps', ['Garden' => true, 'RadarMap' => true]);
    }



    public function count_ac_off(Hole $hole)
    {
        return count(HoleStatus::where('hid', $hole['id'])->where('Status', 'OFF')->where('created_at', '>=', now()->startOfMonth())->get());
    }

    public function count_pump_off(Hole $hole)
    {
        return count(HoleStatus::where('hid', $hole['id'])->where('Status', 'OFF')->wheredate('created_at', '>=', now()->startOfMonth())->get());
    }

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


    public function render()
    {
        $hids = Agrihole::where('agid', SessionManager::getHoleId())->pluck('hid');

        $this->holes = Hole::query()->whereIn("id", $hids)->get();

        $piece = Piece::query()
            ->where('id', SessionManager::getPieceId())
            ->where("hole_id", SessionManager::getHoleId())
            ->first();

        if (!isset($this->water) && !isset($this->garden) && !isset($this->pump) && !isset($this->air))
            $this->garden = true;

        if (!isset($this->ndvi) && !isset($this->ndwi))
            $this->ndwi = true;

        $illnessreports=IllnessReport::query()->orderBy('id','desc')->get();
        return view('livewire.owner.show-map', [
            'piece' => $piece ?? [],
            'illnessreports' => $illnessreports,
            'latest_ndvi' => SatplatIndex::query()->where('farm_id', $piece->sat_plat_id)->where('type', SatplatIndex::NDVI_INDEX)->orderByDesc('id')->first(),
            'latest_ndwi' => SatplatIndex::query()->where('farm_id', $piece->sat_plat_id)->where('type', SatplatIndex::NDWI_INDEX)->orderByDesc('id')->first(),
        ]);
    }
}
