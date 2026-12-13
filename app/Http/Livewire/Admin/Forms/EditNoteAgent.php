<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agent;
use App\Models\Agricul;
use App\Models\Notes;
use Livewire\Component;

class EditNoteAgent extends Component
{
    public $agent;
    public $agent_id;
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
            $this->agent_id=$this->note->agent_id;
            $this->agent=Agent::query()->find($this->agent_id);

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
            'agent_id' => $this->agent_id,
            'description' => $this->description,
            'updated_at' => now(),
        ]);
        $this->redirect(route('nAdmin.notes-agent',['agent_id'=>$this->agent_id]));

    }
    public function render()
    {
        return view('livewire.admin.forms.edit-note-agent')->layout('layouts.tailwind-admin');
    }
}
