<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Hole;
use App\Models\HoleRain;
use App\Models\Piece;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;

class AddRain extends Component
{
    public $end_date;
    public $value;
    public $start_date;
    public $hole;
    public $starttime;
    public $endtime;

    protected $listeners = ['setEndDate', 'setStartDate','StartTime', 'EndTime'];

    public function mount()
    {

        $this->hole = Hole::query()->find(request('hole_id'));
        if (!isset($this->hole)){
            $this->redirect(route('nAdmin.holes'));
        }


    }
    public function StartTime($unix)
    {
        $this->starttime = date('H:i:s', (int)substr($unix, 0, -3));
    }

    public function EndTime($unix)
    {
        $this->endtime = date('H:i:s', (int)substr($unix, 0, -3));
    }

    public function setStartDate($unix)
    {
        $this->start_date = date('Y-m-d', (int)substr($unix, 0, -3));

    }

    public function setEndDate($unix)
    {
        $this->end_date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    protected $rules = [

        'value' => 'required|numeric',
        'end_date' => 'required|date',
        'start_date' => 'required|date',
//        'starttime' => 'required|time',
//        'endtime' => 'required|time',


    ];

    public function store()
    {
        $this->validate();


        $x=HoleRain::query()->create([
           'amount_rain'=>$this->value,
           'hole_id'=>$this->hole->id,
           'start_rain'=>$this->start_date.' '.$this->starttime,
           'end_rain'=>$this->end_date.' '.$this->endtime,
           'updated_at'=>now(),
           'created_at'=>now(),
        ]);
        $this->redirect(route('nAdmin.holes'));
    }
    public function render()
    {

        return view('livewire.admin.forms.add-rain')->layout('layouts.tailwind-admin');
    }
}
