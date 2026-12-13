<?php

namespace App\Http\Livewire\Admin;
use App\Exports\DeviceFullExport;
use App\Exports\Sheets\DeviceFullHumiditySheet;
use App\Exports\Sheets\DeviceFullTempMaxMinSheet;
use App\Exports\Sheets\DeviceFullTempSheet;
use App\Exports\Sheets\DeviceFullWindSheet;
use App\Models\Hole;
use App\Models\Township;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use App\Repository\TempRepository;



class ShowExportHolesRain extends Component
{
    use WithPagination;

    public string $search = '';
    public string $state = '';
    public string $township = '';
    public $townships ;
    public $holes_select=[] ;
    public $holes_select_id=[] ;
    public $name_township ;
    protected $queryString = ['page', 'search'];
    protected $listeners = ['setEndDate', 'setStartDate'];

    public $start_date = '';
    public $end_date = '';
    public $hour=1;

    public $humidity_check=1;
    public $temp_check=1;
    public $wind_check=1;
    public $sarma_check=1;
    public $dewpoint_check=1;
    public $cloudcover_check=1;
    public $rain_check = 1;
    public $total_rain_by_hole = [];
    public $total_niaz_sarmayi_by_hole = []; // مجموع نیاز سرمایی برای هر چاه
    public $niazSarmayi_check = 1;
    public $niazSarmayiHour = 1;
    public $total_sarma_by_hole = [];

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
        array_push($this->holes_select_id, $id);

    }
    public function calculateRainForSelectedHoles()
    {
        $this->total_niaz_sarmayi_by_hole = []; // اضافه شد
        $this->total_rain_by_hole = [];

        foreach ($this->holes_select as $hole) {
            $total = \App\Models\HoleRain::query()
                ->where('hole_id', $hole->id)   // ستون درست
                ->whereDate('start_rain', '>=', $this->start_date)
                ->whereDate('end_rain', '<=', $this->end_date)
                ->sum('amount_rain');

            $this->total_rain_by_hole[$hole->id] = $total;
            $totalSarma = TempRepository::getSumTempNiazSarmaieTimeString(
                $hole->id,
                $this->start_date,
                $this->end_date
            );
            $this->total_sarma_by_hole[$hole->id] = $totalSarma;
        }
    }



    public function store()
    {
        $this->holes_select = Hole::query()
            ->whereIn('id', $this->holes_select_id)
            ->get();

        $this->holes_select_id = [];

        $this->calculateRainForSelectedHoles();

    }

    public function render()
    {
        $holes = [];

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

        return view('livewire.admin.show-export-holes-rain', [

            'holes' => $holes?$holes->get():$holes,
            'total_rain_by_hole' => $this->total_rain_by_hole,
            'total_niaz_sarmayi_by_hole' => $this->total_niaz_sarmayi_by_hole,

        ])->layout('layouts.tailwind-admin');
    }
}
