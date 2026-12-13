<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Models\DropHole;
use Livewire\Component;
use function auth;

class EditDrop extends Component
{
    public $name = 'پسیل';

    public $start_date = '';
    public $end_date = '';

    public $hole = null;
    public $drop;

    protected $listeners = ['setEndDate', 'setStartDate'];

    public function mount(DropHole $id)
    {
        $this->name = $id->DropName;
        $this->start_date = $id->start_date;
        $this->end_date = $id->end_date;

        $this->hole = $id->hole;
        $this->drop = $id;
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


        $this->drop->DropName = $this->name;
        $this->drop->start_date = $this->start_date;
        $this->drop->end_date = $this->end_date;
        $this->drop->save();

        $this->redirectRoute('nAgricul.drops');
    }

    public function render()
    {
        return view('livewire.agricul.forms.edit-drop', [

            'holeList' => auth()->user()->agricul->getHoles(),
        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        return [
            'name' => 'required|string',
        ];
    }
}
