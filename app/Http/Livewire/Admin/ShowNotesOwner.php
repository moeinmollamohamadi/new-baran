<?php

namespace App\Http\Livewire\Admin;

use App\Models\Notes;
use App\Models\Owner;
use Livewire\Component;

class ShowNotesOwner extends Component
{
    public $owner;
    public $owner_id;
    public $search;


    public function mount()
    {
        $this->owner = Owner::query()->find(request('owner_id'));
        if (!isset($this->owner)){
            $this->redirect(route('nAdmin.owners'));
        }
    }

    public function delete(Notes $note)
    {
        $note->delete();

    }
    public function render()
    {
        $notes=Notes::query()->where('owner_id',$this->owner->id);

        if (!empty($this->search)) {
            $notes->where('title', 'like', "%$this->search%")
                ->orWhere('description', 'like', "%$this->search%");
        }
        return view('livewire.admin.show-notes-owner',
            [
                'notes'=>$notes->get()
            ]
        )->layout('layouts.tailwind-admin');
    }
}
