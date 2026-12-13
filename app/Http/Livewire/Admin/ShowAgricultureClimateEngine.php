<?php

namespace App\Http\Livewire\Admin;

use App\Models\Hole;
use App\Models\Township;
use Livewire\Component;
use Livewire\WithPagination;
use App\Repository\TempRepository;
use Illuminate\Support\Facades\Cache;

class ShowAgricultureClimateEngine extends Component
{
    use WithPagination;

    public string $search = '';
    public string $state = '';
    public string $township = '';
    public $townships ;
    public $holes_select=[] ;
    public $holes_select_id = null;
    public $name_township ;
    protected $queryString = ['page', 'search'];
    protected $listeners = ['setEndDate', 'setStartDate'];

    public $start_date = '';
    public $end_date = '';
    public $hour=1;

//    public $humidity_check=0;
//    public $temp_check=0;
//    public $wind_check=0;
//    public $sarma_check=0;
//    public $dewpoint_check=0;
//    public $cloudcover_check=0;
    public $analysis_type = null;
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
//        array_push($this->holes_select_id, $id);
//       $this->holes_select_id = $id;

    }

    public function store()
    {
//        $this->holes_select=Hole::query()
//            ->whereIn('id',$this->holes_select_id)
//            ->get();
        $this->holes_select = Hole::query()
            ->where('id', $this->holes_select_id)
            ->get();
        $this->holes_select_id = null;
    }
    public function render()
    {
        $holes = [];
        $sum_high_temp = [];
        $sum_zero_temp = [];
        $sum_zero_to_7 = [];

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

            $this->name_township = \App\Models\Township::query()->find($this->township)?->name;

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
        $holesCollection = $holes ? $holes->get() : collect();

        foreach ($holesCollection as $hole) {

            $sum_high_temp[$hole->id] = Cache::remember(
                "high40_{$hole->id}_{$this->start_date}_{$this->end_date}",
                now()->addHours(6),
                fn () => TempRepository::sumHighTempEmsalInMinutes($hole->id)
            );

            $sum_zero_temp[$hole->id] = Cache::remember(
                "zero_{$hole->id}_{$this->start_date}_{$this->end_date}",
                now()->addHours(6),
                fn () => TempRepository::sumZirSefrTempInMinutes($hole->id)
            );

            $sum_zero_to_7[$hole->id] = Cache::remember(
                "zero_to7_{$hole->id}_{$this->start_date}_{$this->end_date}",
                now()->addHours(6),
                fn () => TempRepository::sumSefrTaHaftTempInMinutes($hole->id)
            );
        }
        return view('livewire.admin.show-agriculture-climate-engine', [
            'holes' => $holes ? $holes->get() : $holes,

            'sum_high_temp' => $sum_high_temp,
            'sum_zero_temp' => $sum_zero_temp,
            'sum_zero_to_7' => $sum_zero_to_7,

        ])->layout('layouts.tailwind-admin');
    }
}
