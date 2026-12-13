<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agricul;
use Livewire\Component;

class EditAgricultureHoles extends Component
{
    public $agriculture;

    protected $listeners = ['holesUpdated'];

    public function mount(Agricul $agriculture)
    {
        $this->agriculture = $agriculture;
    }

    public function holesUpdated($hids = [])
    {
        $this->agriculture->updateHoles($hids);
    }

    public function render()
    {
        return view('livewire.admin.forms.edit-agriculture-holes')
            ->layout('layouts.tailwind-admin');

    }
}
