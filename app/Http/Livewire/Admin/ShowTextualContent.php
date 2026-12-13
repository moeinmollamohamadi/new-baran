<?php

namespace App\Http\Livewire\Admin;

use App\CodeBase\Repositories\SarmaZadegi\FrostbiteCalculator;
use App\Models\Hole;
use App\Models\HoleTemp;
use App\Models\Township;
use Illuminate\Support\Carbon;
use Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator;
use Kavoshgaran\Services\HoleTempService;
use Kavoshgaran\Sun\Sun;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

class ShowTextualContent extends Component
{
    use WithPagination;

    public $date = '';
    public $start_date = '';
    public $end_date = '';
    public string $state = '';
    public string $township = '';
    public $townships ;
    public $name_township ;
    public $search ;
    public $niyaz=1 ;
    public $rain_padideh=true ;
    public $wind_padideh=true ;
    public $sarma_padideh=true ;

    public $holes_select=[] ;
    public $holes_select_id=[] ;
    protected $queryString = ['page', 'search'];
    protected $listeners = ['setEndDate', 'setStartDate'];
    public $hour=1;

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

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingState()
    {
        $this->township=0;
        $this->name_township='همه';
    }

    public function mount()
    {
        $this->start_date = today()->toDateString();
        $this->end_date = today()->toDateString();
        $this->date = en_num(verta()->subHours(24)->format('y-m-d'));
        //$this->date = en_num(now()->subDay()->toDateString());

    }


    public function setStartDate($unix)
    {
        $this->start_date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function setEndDate($unix)
    {
        $this->end_date = date('Y-m-d', (int)substr($unix, 0, -3));
    }


    public function toggleActivation(Hole $hole)
    {
        $hole->toggleActivation();
    }


    public function HolesSelect($id)
    {
        $key = array_search($id, $this->holes_select_id);
        if ($key !== false) {
            unset($this->holes_select_id[$key]);
        } else {
            array_push($this->holes_select_id, $id);
        }

        // بازسازی اندیس‌ها برای جلوگیری از ایجاد اندیس‌های پراکنده
        $this->holes_select_id = array_values($this->holes_select_id);
    }
    public function store()
    {
        $this->holes_select=Hole::query()
            ->whereIn('id',$this->holes_select_id)
            ->get();

        //$this->holes_select_id=[];
    }

    public function render()
    {
        $holes = [];

        $holes = Hole::query()
            ->orderBy('id','desc')
            ->where(function ($query) {
                $query->where('Name', 'like', "%$this->search%")
                    ->orWhere('Number_Sahrayi', 'like', "%$this->search%")
                    ->orWhere('HoleMobile', 'like', "%$this->search%")
                    ->orWhere('id', 'like', "%$this->search%");
            });

        if ( $this->state ) {
            $this->townships= \App\Models\Township::query()->where('state', $this->state)->get();

            $t = Township::query()
                ->where('state', $this->state)
                ->pluck('id');

            $holes = Hole::query()
                ->orderBy('id','desc')
                ->where(function ($query) {
                    $query->where('Name', 'like', "%$this->search%")
                        ->orWhere('Number_Sahrayi', 'like', "%$this->search%")
                        ->orWhere('HoleMobile', 'like', "%$this->search%")
                        ->orWhere('id', 'like', "%$this->search%");
                })
                ->whereIn('township_id', $t);


        }

        if ( $this->state && $this->township)  {

            $this->name_township=\App\Models\Township::query()->find($this->township)->name;

            $holes = Hole::query()
                ->orderBy('id','desc')
                ->where(function ($query) {
                    $query->where('Name', 'like', "%$this->search%")
                        ->orWhere('Number_Sahrayi', 'like', "%$this->search%")
                        ->orWhere('HoleMobile', 'like', "%$this->search%")
                        ->orWhere('id', 'like', "%$this->search%");
                })
                ->where('township_id', $this->township);

        }

        $temps_max=null;
        $temps_min=null;

        if ($this->holes_select){
            $list_holes=$this->holes_select->pluck('id')->toArray();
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


        }


        return view('livewire.admin.show-textual-content', [
            'holes' => $holes?$holes->get():$holes,
            'temps_max'=>$temps_max,
            'temps_min'=> $temps_min,

        ])
            ->layout('layouts.tailwind-admin');
    }
}
