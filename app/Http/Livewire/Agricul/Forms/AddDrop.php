<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Models\DropHole;
use Livewire\Component;
use function auth;

class AddDrop extends Component
{
    public $name = 'پسیل';

    public $holes = [];

    public $start_date = '';
    public $end_date = '';


    protected $listeners = ['setEndDate', 'setStartDate'];

    public function mount()
    {

        $holes = auth()->user()->agricul->getHoles();

        foreach ($holes as $hole) {

            $this->holes[$hole['hid']] = false;
        }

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

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        foreach ($this->holes as $hid => $v) {

            if ($v) {

                DropHole::query()->create([

                    'hid' => $hid,
                    'agid' => auth()->user()->agricul->id,
                    'DropName' => $this->name,
                    'start_date' => $this->start_date,
                    'end_date' => $this->end_date,
                    'Visiable' => 0
                ]);
            }
        }

        $this->redirectRoute('nAgricul.drops');
    }

    public function render()
    {
        return view('livewire.agricul.forms.add-drop', [

            'holeList' => auth()->user()->agricul->getHoles(),
        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        return [
            'name' => 'required|string',
            'holes.*' => 'required',
        ];
    }
}
