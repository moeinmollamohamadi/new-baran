<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Notes;
use App\Models\CopmpanyApi;
use Livewire\Component;

class EditNoteApi extends Component
{
    public $api;
    public $api_company_id;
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
            $this->api_company_id=$this->note->api_company_id;
            $this->api=CopmpanyApi::query()->find($this->api_company_id);

        }else{
            $this->redirect(route('nAdmin.CopmpanyApi'));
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
            'api_company_id' => $this->api_company_id,
            'description' => $this->description,
            'updated_at' => now(),
        ]);
        $this->redirect(route('nAdmin.notes-api',['api_company_id'=>$this->api_company_id]));

    }
    public function render()
    {
        return view('livewire.admin.forms.edit-note-api')->layout('layouts.tailwind-admin');
    }
}
