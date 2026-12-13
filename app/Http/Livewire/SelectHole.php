<?php

namespace App\Http\Livewire;

use App\Models\Hole;
use Livewire\Component;

class SelectHole extends Component
{
    public int $hid;
    public $search = '';
    public string $modal;
    public string $event;

    public function mount($modal, $event = 'holeSelected')
    {
        $this->search = '';
        $this->modal = $modal;
        $this->event = $event;
        $this->hid = Hole::first()->id;
    }

    public function getHoleProperty()
    {
        return Hole::select('id', 'Number_Sahrayi', 'Name', 'District', 'township_id')->find($this->hid);
    }

    public function render()
    {
        $holes = Hole::query()
            ->select('id', 'Number_Sahrayi', 'Name', 'District', 'township_id');

        if (!empty($this->search)) {
            $holes = $holes
                ->where('Name', 'like', "%$this->search%")
                ->orWhere('Number_Sahrayi', 'like', "%$this->search%")
                ->orWhere('District', 'like', "%$this->search%");
        }

        return view('livewire.select-hole', [

            'holes' => $holes->limit(5)->get()
        ]);
    }

}
