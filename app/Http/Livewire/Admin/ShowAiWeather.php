<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;

class ShowAiWeather extends Component
{
    public function render()
    {
        return view('livewire.admin.show-ai-weather')->layout('layouts.tailwind-admin');
    }
}
