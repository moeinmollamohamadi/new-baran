<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Models\Piece;
use App\Models\ProductGrowLevel;
use Kavoshgaran\GDD\GDD;
use Livewire\Component;

class EditPiece extends Component
{
    public $piece;
    public $date;
    public $level = 0;

    protected $listeners = ['setDate',];

    public function mount(Piece $piece)
    {
        $this->piece = $piece;
        $this->date = now()->toDateString();
        $this->level = $piece->last_level_id ?? 0;
    }

    public function setDate($unix)
    {
        $this->date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        $sum_gdd = ProductGrowLevel::query()->find($this->level)['sum_gdd'] ?? 0;

        $this->piece->update([
            'sum_gdd' => $sum_gdd + 0.0001,
            'gdd_date' => $this->date,
        ]);

        GDD::updateQuietly($this->piece);

        $this->redirectRoute('nAgricul.pieces');
    }

    public function render()
    {
        return view('livewire.agricul.forms.edit-piece', [

            'levels' => ProductGrowLevel::query()->where('product_id', $this->piece->product_id)->get(),
        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        return [
            'date' => 'required',
            'level' => 'required',
        ];
    }
}
