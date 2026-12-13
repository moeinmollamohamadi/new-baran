<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\GrowLevelService;
use App\Models\Product;
use App\Models\ProductGrowLevel;
use Livewire\Component;

class EditGrowLevelServices extends Component
{
    public Product $product;
    public ProductGrowLevel $level;
    public string $selected_service = '';

    public function mount()
    {
        if ($this->level->services){
            $this->selected_service = GrowLevelService::query()
                    ->whereNotIn('name', $this->level->services)
                    ->value('name') ?? '';
        }
    }

    public function store()
    {
        if (!GrowLevelService::query()->where('name', $this->selected_service)->whereNotIn('name', $this->level->services)->exists()) return;

        $this->level->services = array_merge($this->level->services ?? [], [$this->selected_service]);
        $this->level->save();
    }

    public function remove($service)
    {
        $this->level->services = array_filter($this->level->services, fn($v) => $v != $service);
        $this->level->save();
    }

    public function render()
    {
        $availableServices=[];
        if ($this->level->services)
        $availableServices=GrowLevelService::query()->whereNotIn('name', $this->level->services)->pluck('name');


        return view('livewire.admin.forms.edit-grow-level-services', [
            'availableServices' => $availableServices??[],
        ]);
    }
}
