<?php

namespace App\Http\Livewire\Admin;
use App\Models\CopmpanyApi;
use App\Models\Notes;
use Livewire\Component;

class ShowNotesApies extends Component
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
        $notes=Notes::query()->whereNotNull('api_company_id')->orderBy('id','desc');

        if (!empty($this->search)) {
            $notes->where('title', 'like', "%$this->search%")
                ->orWhere('description', 'like', "%$this->search%");
        }

        return view('livewire.admin.show-notes-apies',[
        'notes'=>$notes->get()
            ] )
            ->layout('layouts.tailwind-admin');
    }
}
