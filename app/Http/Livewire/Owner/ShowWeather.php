<?php

namespace App\Http\Livewire\Owner;

use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;

class ShowWeather extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function darkApiForecast(Hole $hole)
    {
        return $hole->forecast(false);
    }

    public function render()
    {
        return view('livewire.owner.show-weather');
    }
}

