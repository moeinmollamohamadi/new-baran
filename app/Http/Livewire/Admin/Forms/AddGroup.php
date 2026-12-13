<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Group;
use Illuminate\Support\Str;
use Livewire\Component;

class AddGroup extends Component
{
    public string $name = '';

    public function updated()
    {
        $this->validate();
    }

    public function storeGroup()
    {
        $this->validate();

        if (Group::query()->where('name', $this->name)->exists())
            $this->addError('name', "already exists!");


        $group = Group::query()->create([
            'name' => $this->name,
            'slug' => Str::slug($this->name, '-', 'fa'),
        ]);

        $this->redirectRoute('nAdmin.group-members', $group);
    }

    public function render()
    {
        return view('livewire.admin.forms.add-group')
            ->layout('layouts.tailwind-admin');
    }

    protected function getRules(): array
    {
        return [
//            'name' => 'required|string|unique:groups,name'
            'name' => 'required|string'
        ];
    }
}
