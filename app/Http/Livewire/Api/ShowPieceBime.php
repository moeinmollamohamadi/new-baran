<?php

namespace App\Http\Livewire\Api;

use App\Models\Hole;
use Livewire\Component;

class ShowPieceBime extends Component
{
    public $holes;
    public $hid = null;
    public $pieces = [];

    public function mount()
    {
        $this->holes = Hole::all();
    }


    public function updatedHid($value)
    {
        if ($value) {
            $hole = Hole::with(['pieces.owner', 'pieces.product', 'pieces.level'])->find($value);
            $this->pieces = $hole ? $hole->pieces : [];
        } else {
            $this->pieces = [];
        }
    }

    public function render()
    {
        return view('livewire.api.show-piece-bime')->layout('layouts.tailwind-api');
    }
}
