<?php

namespace App\Http\Livewire;

use App\Models\City;
use Livewire\Component;

class SelectCity extends Component
{
    public $city_id;
    public $search = '';

    public $modal;

    public function mount($modal)
    {
        $this->search = '';
        $this->show = false;
        $this->modal = $modal;
    }

    public function getNameProperty()
    {
        return City::query()->find($this->city_id)->getFullName();
    }

    public function resetFilters()
    {
        $this->reset('search');
    }

    public function render()
    {
        $cites = City::query();

        if (!empty($this->search)) {
            $cites = $cites
                ->where('Name', 'like', "%$this->search%");
        }

        return view('livewire.select-city', [

            'cities' => $cites->limit(5)->get()
        ]);
    }

    public function clearSearch()
    {
        $this->search = '';
    }

    public function select($city_id)
    {
        $this->city_id = $city_id;

        $this->emitUp('citySelected', $city_id);
    }
}
