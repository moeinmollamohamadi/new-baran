<?php

namespace App\Http\Livewire\Owner;

use Livewire\Component;

class ShowTracker extends Component
{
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



    public function render()
    {
        return view('livewire.owner.show-tracker') ->layout('layouts.tailwind-owner');
    }
}
