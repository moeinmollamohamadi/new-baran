<?php

namespace App\Http\Livewire\Admin;

use App\Models\Agricul;
use App\Models\Notes;
use App\Models\Owner;
use Livewire\Component;

class ShowNotesAgriculture extends Component
{
    public $agrical;
    public $agri_id;
    public $search;


    public function mount()
    {
        $this->agrical = Agricul::query()->find(request('agri_id'));
        if (!isset($this->agrical)){
            $this->redirect(route('nAdmin.agricultures'));
        }
    }

    public function delete(Notes $note)
    {
        $note->delete();

    }
    public function render()
    {
        $notes=Notes::query()->where('agri_id',$this->agrical->id);
        if (!empty($this->search)) {
            $notes->where('title', 'like', "%$this->search%")
                ->orWhere('description', 'like', "%$this->search%");
        }
        return view('livewire.admin.show-notes-agriculture',['notes'=>$notes->get()])->layout('layouts.tailwind-admin');
    }
}
