<?php

namespace App\Http\Livewire\Admin\Components\Forms;

use App\Models\Group;
use Illuminate\Support\Str;
use Livewire\Component;

class AddGroup extends Component
{
    public string $newGroupName;
    public string $newGroupDesc;

    protected $rules = [

        'newGroupName' => 'required|string|min:3|max:200|unique:groups,slug',
        'newGroupDesc' => 'nullable|string|min:3|max:200',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }


    public function mount()
    {
        $this->newGroupName = '';
        $this->newGroupDesc = '';
    }

    public function insert()
    {
        Group::query()->create([

            'name' => $this->newGroupName,
            'slug' => Str::slug($this->newGroupName),
            'description' => $this->newGroupDesc,
        ]);

        $this->newGroupName = '';
        $this->newGroupDesc = '';

        $this->redirectRoute('nAdmin.groups');
    }

    public function render()
    {
        return view('livewire.admin.components.forms.add-group');
    }
}
