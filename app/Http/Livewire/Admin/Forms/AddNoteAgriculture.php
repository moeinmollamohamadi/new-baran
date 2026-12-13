<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agricul;
use Livewire\Component;

class AddNoteAgriculture extends Component
{
    public $agricul;
    public $agri_id;
    public $description;
    public $title;


    public function mount()
    {
        $this->agricul = Agricul::query()->find(request('agri_id'));
        if (!isset($this->agricul)){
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

        \App\Models\Notes::query()
            ->create([
                'title' => $this->title,
                'agri_id' => $this->agricul->id,
                'description' => $this->description,
                'updated_at' => now(),
                'created_at' => now(),
            ]);
        $this->redirect(route('nAdmin.notes-agriculture',['agri_id'=>$this->agricul->id]));

    }

    public function render()
    {
        return view('livewire.admin.forms.add-note-agriculture')->layout('layouts.tailwind-admin');
    }
}
