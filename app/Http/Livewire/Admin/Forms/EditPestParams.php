<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Pest;
use Livewire\Component;

class EditPestParams extends Component
{
    public Pest $pest;

    public function getRules()
    {
        return [
            'pest.name' => 'required|string',
        ];
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();
        $this->pest->save();

        $this->emitSelf('saved');
    }

    public function render()
    {
        return view('livewire.admin.forms.edit-pest-params');
    }
}
