<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;

class EditHoleDetails extends Component
{
    use WithPagination;

    public $hole;

    public $havakav = 0;
    public $textual_content = 0;
    public $vip = 0;
    public $active = 0;

    public function mount(Hole $hole)
    {
        $this->hole = $hole;
        $this->textual_content = $hole->textual_content ? 1 : 0;
        $this->havakav = $hole->havakav ? 1 : 0;
        $this->vip = $hole->need_refresh ? 1 : 0;
        $this->active = $hole->is_active ? 1 : 0;
    }

    public function getRules()
    {
        return [
            'textual_content' => 'required',
            'havakav' => 'required',
            'active' => 'required',
            'vip' => 'required',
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

            'textual_content' => $this->textual_content,
            'havakav' => $this->havakav,
            'need_refresh' => $this->vip,
            'is_active' => $this->active,

        ]);

        $this->emitSelf('saved');
    }
}
