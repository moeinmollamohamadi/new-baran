<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Pest;
use Livewire\Component;

class AddPest extends Component
{
    public Pest $pest;
    protected $rules = [

        'pest.name' => 'required|string',
    ];

    public function mount()
    {
        $this->pest = new Pest();
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        $this->pest->save();

        $this->redirectRoute('nAdmin.pests');
    }

    public function render()
    {
        return view('livewire.admin.forms.add-pest', [

        ])
            ->layout('layouts.tailwind-admin');
    }
}
