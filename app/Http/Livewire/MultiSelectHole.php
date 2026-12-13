<?php

namespace App\Http\Livewire;

use App\Models\Hole;
use Livewire\Component;

class MultiSelectHole extends Component
{
    public string $modal;
    public int $hid;
    public array $hids;
    public $search = '';
    public string $event;

    protected $listeners = ['holeSelected'];

    public function mount($modal, $event = 'holesUpdated', $hids = [])
    {
        $this->hids = $hids;
        $this->search = '';
        $this->show = false;
        $this->hid = Hole::first()->id;

        $this->modal = $modal;
        $this->event = $event;

    }

    public function getHoleProperty()
    {
        return Hole::select('id', 'Number_Sahrayi', 'Name', 'township_id', 'District')->find($this->hid);
    }

    public function resetFilters()
    {
        $this->reset('search');
    }

    public function render()
    {
        $holes = Hole::query()
            ->whereIn('id', $this->hids)
            ->select('id', 'Number_Sahrayi', 'Name', 'township_id', 'District');

        if (!empty($this->search)) {
            $holes = $holes
                ->where('Name', 'like', "%$this->search%")
                ->orWhere('Number_Sahrayi', 'like', "%$this->search%")
                ->orWhere('District', 'like', "%$this->search%");
        }

        return view('livewire.multi-select-hole', [

            'holes' => $holes->get()
        ]);
    }

    public function clearSearch()
    {
        $this->search = '';
    }

    public function holeSelected($hid)
    {
        if (!in_array($hid, $this->hids))
            $this->hids[] = $hid;

        $this->emit('holesUpdated', $this->hids);
    }

    public function remove($hid)
    {
        $this->hids = array_filter($this->hids, function ($h) use ($hid) {

            return $h != $hid['id'];
        });

        $this->emit('holesUpdated', $this->hids);
    }
}
