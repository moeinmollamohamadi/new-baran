<?php

namespace App\Http\Livewire\Admin;

use App\Models\Agent;
use App\Models\Agricul;
use App\Models\Notes;
use Livewire\Component;

class ShowNotesAgent extends Component
{
    public $agent;
    public $agent_id;
    public $search;


    public function mount()
    {
        $this->agent = Agent::query()->find(request('agent_id'));
        if (!isset($this->agent)){
            $this->redirect(route('nAdmin.agents'));
        }
    }

    public function delete(Notes $note)
    {
        $note->delete();

    }
    public function render()
    {
        $notes=Notes::query()->where('agent_id',$this->agent->id);

        if (!empty($this->search)) {
            $notes->where('title', 'like', "%$this->search%")
            ->orWhere('description', 'like', "%$this->search%");
        }

        return view('livewire.admin.show-notes-agent',['notes'=>$notes->get()])->layout('layouts.tailwind-admin');
    }
}
