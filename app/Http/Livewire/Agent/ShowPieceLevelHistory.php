<?php

namespace App\Http\Livewire\Agent;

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

        return view('livewire.agent.show-piece-level-history', [
            'grows' => $grows->get(),
        ]);
    }
}
