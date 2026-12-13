<?php

namespace App\Http\Livewire\Admin;

use App\Models\Agricul;
use App\Models\Agrihole;
use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;

class ShowAgricultures extends Component
{
    use WithPagination;

    public $hid = null;
    public string $search = '';
    protected $queryString = ['page', 'hid'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingHid()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->search = '';
    }

    public function toggleActivation(Agricul $agriculture)
    {
        $agriculture->toggleActivation();
    }

    public function delete(Agricul $agriculture)
    {
        $agriculture->delete();
    }

    public function render()
    {
        $agricultures = Agricul::query() ->orderBy('id','desc');

        if ($this->search) {
            $agricultures
                ->where('Name', 'like', "%$this->search%")
                ->orWhere('Lname', 'like', "%$this->search%")
                ->orWhere('Mobile', 'like', "%$this->search%");
        }

        if ($this->hid) {
            $agricultures->whereIn('id', Agrihole::query()->where('hid', $this->hid)->pluck('agid'));
        }

        $holes = Hole::query();

        return view('livewire.admin.show-agricultures', [

            'agriculs' => $agricultures->paginate(30),
            'holes' => $holes->cursor(),
        ])
            ->layout('layouts.tailwind-admin');

    }
}
