<?php

namespace App\Http\Livewire\Admin;

use App\Models\Notes;
use Livewire\Component;

class ShowNotesAgents extends Component
{
    public $owner;
    public $owner_id;
    public $search;

    public function delete(Notes $note)
    {
        $note->delete();

    }

    public function render()
    {
        $notes=Notes::query()->whereNotNull('agent_id')->orderBy('id','desc');

        if (!empty($this->search)) {
            $notes->where('title', 'like', "%$this->search%")
                ->orWhere('description', 'like', "%$this->search%");
        }
        return view('livewire.admin.show-notes-agents',
            [
                'notes'=>$notes->get()
            ]
        )->layout('layouts.tailwind-admin');
    }
}
