<?php

namespace App\Http\Livewire\Agent;

use App\Models\Piece;
use Livewire\Component;

class ShowPiece extends Component
{
    public $piece;

    public function mount(Piece $piece)
    {
        $this->piece = $piece;
    }

    public function render()
    {
        return view('livewire.agent.show-piece');
    }
}
