<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agricul;
use App\Models\Notes;
use App\Models\Owner;
use Livewire\Component;

class EditNoteAgriculture extends Component
{
    public $agricul;
    public $agri_id;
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
            $this->agri_id=$this->note->agri_id;
            $this->agricul=Agricul::query()->find($this->agri_id);

        }else{
            $this->redirect(route('nAdmin.agricultures'));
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
            'agri_id' => $this->agri_id,
            'description' => $this->description,
            'updated_at' => now(),
        ]);
        $this->redirect(route('nAdmin.notes-agriculture',['agri_id'=>$this->agri_id]));

    }
    public function render()
    {
        return view('livewire.admin.forms.edit-note-agriculture')->layout('layouts.tailwind-admin');
    }
}
