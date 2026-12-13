<?php

namespace App\Http\Livewire;

use App\Models\Agent;
use Livewire\Component;

class IdCardAgent extends Component
{


    public $agent;

    public function mount()
    {
        $this->agent = Agent::query()->where('Mobile', auth()->user()->mobile)->first();
    }

    public function render()
    {
        return view('livewire.id-card-agent');
    }

}
