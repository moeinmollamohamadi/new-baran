<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agricul;
use App\Models\Notes;
use App\Models\Owner;
use Livewire\Component;

class EditNoteOwner extends Component
{
    public $owner;
    public $owner_id;
    public $description;
    public $title;
    public $note_id;
    public $note;


    public function mount()
    {
        $this->note = Notes::query()->find(request('note_id'));
        if (isset($this->note)){
            $this->title=$this->note->title;
            $this->description=$this->note->description;
            $this->owner_id=$this->note->owner_id;
            $this->owner=Owner::query()->find($this->owner_id);

        }else{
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

        $this->note->update([
                'title' => $this->title,
                'owner_id' => $this->owner_id,
                'description' => $this->description,
                'updated_at' => now(),
            ]);
        $this->redirect(route('nAdmin.notes-owner',['owner_id'=>$this->owner_id]));

    }
    public function render()
    {
        return view('livewire.admin.forms.edit-note-owner')->layout('layouts.tailwind-admin');
    }
}
