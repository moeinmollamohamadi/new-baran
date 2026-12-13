<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;

class EditHoleGiah extends Component
{
    use WithPagination;

    public $hole;

    public int $ghatrea = 5;
    public int $zirsathi = 5;
    public int $gharghabi = 5;
    public string $product = '';
    public string $subproduct = '';
    public string $afat = '';


    public function mount(Hole $hole)
    {
        $this->hole = $hole;

        $this->gharghabi = $hole->Ab_Gharghabi ?? 5;
        $this->ghatrea = $hole->Ab_Ghatre_ie ?? 5;
        $this->zirsathi = $hole->Ab_ZirSathi ?? 5;

        $this->product = $hole->Type_Product ?? 'پسته';
        $this->subproduct = $hole->Sub_Type_Product ?? 'احمد آقایی';
        $this->afat = $hole->Afat_Rayej_hole ?? '';
    }

    public function getRules()
    {
        return [

            'afat' => 'nullable|string',
            'product' => 'nullable|string',
            'subproduct' => 'nullable|string',

            'ghatrea' => 'nullable|integer',
            'zirsathi' => 'nullable|integer',
            'gharghabi' => 'nullable|integer',
        ];
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        $this->hole->update([

            'Ab_ZirSathi' => $this->zirsathi,
            'Ab_Ghatre_ie' => $this->ghatrea,
            'Ab_Gharghabi' => $this->gharghabi,

            'Type_Product' => $this->product,
            'Sub_Type_Product' => $this->subproduct,
            'Afat_Rayej_hole' => $this->afat,

        ]);

        $this->emitSelf('saved');
    }
}
