<?php

namespace App\Http\Livewire\Agent;

use App\Models\Owner;
use Livewire\Component;

class ShowOwner extends Component
{
    public $owner;

    public function mount(Owner $owner)
    {
        $this->owner = $owner->load(['hole', 'pieces']);
    }

}
