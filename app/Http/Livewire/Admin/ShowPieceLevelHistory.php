<?php

namespace App\Http\Livewire\Admin;

use App\Models\GrowLevelHistory;
use App\Models\Piece;
use Livewire\Component;

class ShowPieceLevelHistory extends Component
{
    public $piece;

    public function mount(Piece $piece)
    {
        $this->piece = $piece;
    }

    public function render()
    {
        $grows = GrowLevelHistory::query()
            //todo : add > salekeshavarzi
            ->where('piece_id', $this->piece->id)
            ->orderByDesc('id');

        return view('livewire.admin.show-piece-level-history', [
            'grows' => $grows->get(),
        ]);
    }
}
