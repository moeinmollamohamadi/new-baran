<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agent;
use App\Models\Agricul;
use Livewire\Component;

class AddNoteAgent extends Component
{
    public $agent;
    public $agent_id;
    public $description;
    public $title;


    public function mount()
    {
        $this->agent = Agent::query()->find(request('agent_id'));
        if (!isset($this->agent)){
            $this->redirect(route('nAdmin.agents'));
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
                'agent_id' => $this->agent->id,
                'description' => $this->description,
                'updated_at' => now(),
                'created_at' => now(),
            ]);
        $this->redirect(route('nAdmin.notes-agent',['agent_id'=>$this->agent->id]));

    }

    public function render()
    {
        return view('livewire.admin.forms.add-note-agent')->layout('layouts.tailwind-admin');
    }
}
