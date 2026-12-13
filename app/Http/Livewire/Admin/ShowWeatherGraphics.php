<?php

namespace App\Http\Livewire\Admin;

use App\Models\Piece;
use Livewire\Component;
use Livewire\WithPagination;

class ShowWeatherGraphics extends Component
{
    use WithPagination;

    public string $search = '';
    public $oid = null;
    public $filter;
    public $piece;
    public $piece_id;

    public function mount()
    {
        $this->piece_id = request('piece_id');
        $this->filter = request('filter', 1);
        if (isset($this->piece_id)) {
            $this->piece = Piece::query()
                ->valid()
                ->with(['hole', 'owner'])
                ->find($this->piece_id);
        } else {
            $this->piece = Piece::query()
                ->valid()
                ->with(['hole', 'owner'])
                ->first();

        }

    }

    public function updated()
    {
        $this->redirectRoute('nAdmin.weather-graphics',
            [
                'piece_id' => $this->piece_id,
                'filter' => $this->filter,
            ]
        );
    }

    public function Filter($id)
    {
        $this->filter = $id;
        $this->redirectRoute('nAdmin.weather-graphics',
            [
                'piece_id' => $this->piece_id,
                'filter' => $this->filter,
            ]
        );
    }


    public function render()
    {
        $pieces = Piece::query()
            ->valid()
            ->with(['hole', 'owner'])
            ->where(function ($query) {
                $query->where('Name', 'like', "%$this->search%");
            });


        return view('livewire.admin.show-weather-graphics',
            [
                'pieces' => $pieces->get()
            ]
        )->layout('layouts.tailwind-admin');
    }
}
