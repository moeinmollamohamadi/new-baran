<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Owner;
use Livewire\Component;

class AddNoteOwner extends Component
{
    public $owner;
    public $owner_id;
    public $description;
    public $title;


    public function mount()
    {
        $this->owner = Owner::query()->find(request('owner_id'));
        if (!isset($this->owner)){
            $this->redirect(route('nAdmin.owners'));
        }
    }
    protected function getRules(): array
    {
        $rules = [
            'title' => 'required|string|max:499',
            'description' => 'required|string|max:1000',

        ];
        return $rules;
    }

    public function store()
    {
        $this->validate();

        \App\Models\Notes::query()
            ->create([
                'title' => $this->title,
                'owner_id' => $this->owner->id,
                'description' => $this->description,
                'updated_at' => now(),
                'created_at' => now(),
            ]);
        $this->redirect(route('nAdmin.notes-owner',['owner_id'=>$this->owner->id]));

    }
    public function render()
    {
        return view('livewire.admin.forms.add-note-owner')->layout('layouts.tailwind-admin');
    }
}
