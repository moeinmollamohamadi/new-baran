<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\CopmpanyApi;
use Livewire\Component;

class EditAPIHoles extends Component
{
    public $api;

    protected $listeners = ['holesUpdated'];

    public function mount(CopmpanyApi $api)
    {
        $this->api = $api;
    }

    public function holesUpdated($hids = [])
    {
        $this->api->updateHoles($hids);
    }

    public function render()
    {
        return view('livewire.admin.forms.edit-api-holes')
            ->layout('layouts.tailwind-admin');
    }
}
