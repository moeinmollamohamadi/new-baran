<?php

namespace App\Http\Livewire\Admin;



use App\Models\CopmpanyApi;
use App\Models\Notes;
use Livewire\Component;

class ShowNotesApi extends Component
{
    public $api;
    public $api_company_id;
    public $search;
    public function mount()
    {


        $this->api = CopmpanyApi::query()->find(request('api_company_id'));

    }

    public function delete(Notes $note)
    {
        $note->delete();

    }

    public function render()
        {
                $notes=Notes::query()->where('api_company_id',$this->api->id);

                if (!empty($this->search)) {
                    $notes->where('title', 'like', "%$this->search%")
                        ->orWhere('description', 'like', "%$this->search%");
                }

                return view('livewire.admin.show-notes-api',['notes'=>$notes->get()])
        ->layout('layouts.tailwind-admin');
    }
}
