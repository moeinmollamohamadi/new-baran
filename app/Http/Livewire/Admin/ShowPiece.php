<?php

namespace App\Http\Livewire\Admin;

use App\Models\Piece;
use Livewire\Component;

class ShowPiece extends Component
{
    public $piece;

    public function mount(Piece $piece)
    {
        $this->piece = $piece;
    }
}
