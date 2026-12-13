<?php

namespace App\Http\Livewire\Admin;

use App\Models\Piece;
use Livewire\Component;

class ShowPieceServices extends Component
{
    public $piece;

    public function mount(Piece $piece)
    {
        $this->piece = $piece;
    }

    public function refreshServices()
    {
        $this->piece->level_services = $this->piece->level->services;
        $this->piece->saveQuietly();
        $this->emitSelf('refreshed');
    }
}
