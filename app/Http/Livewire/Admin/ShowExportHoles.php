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

class ShowExportHoles extends Component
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
    public function store()
    {
        $this->holes_select=Hole::query()
            ->whereIn('id',$this->holes_select_id)
            ->get();

        $this->holes_select_id=[];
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

        return view('livewire.admin.show-export-holes', [

            'holes' => $holes?$holes->get():$holes,
        ])->layout('layouts.tailwind-admin');
    }
}
