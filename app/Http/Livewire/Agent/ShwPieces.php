<?php

namespace App\Http\Livewire\Agent;

use App\Models\Piece;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShwPieces extends Component
{
    use WithPagination;

    public string $search = '';
    public $oid = null;
    public $hid = null;
    protected $queryString = ['page', 'hid', 'oid', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function delete(Piece $piece)
    {
        $piece->delete();
    }

    public function render()
    {
        $pieces = Piece::query()
            ->whereIn('hole_id', auth()->user()->agent->getHoleIds())
            ->with(['hole', 'owner'])
            ->where(function ($query) {
                $query->where('Name', 'like', "%$this->search%");
            });

        if ($this->oid) $pieces->where('owner_id', $this->oid);
        if ($this->hid) $pieces->where('hole_id', $this->hid);

        return view('livewire.agent.pieces-list', [

            'pieces' => $pieces->paginate(12),
        ]);

    }
}
