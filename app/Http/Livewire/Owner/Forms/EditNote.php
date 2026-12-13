<?php

namespace App\Http\Livewire\Owner\Forms;

use App\Models\Note;
use Livewire\Component;

class EditNote extends Component
{
    public string $title = '';
    public string $body = '';
    public $pid = '';
    public $owner_id = '';
    public $Created_at = '';
    public Note $note;

    public function mount(Note $note)
    {
        $this->title = $note->title;
        $this->body = $note->body;
        $this->owner_id = $note->owner_id;
        $this->pid = $note->pid;
        $this->Created_at = $note->Created_at;

        $this->note = $note;
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();


        $this->note->title = $this->title;
        $this->note->body = $this->body;
        $this->note->owner_id = $this->owner_id;
        $this->note->pid = $this->pid;
        $this->note->Updated_at = now();
        $this->note->Created_at = $this->Created_at;
        $this->note->save();
        $this->redirectRoute('nOwner.notes');
        return null;
    }

    public function render()
    {
        /*        $pieces=Owner::query()->find(LoginManager::get_owner()->id)->pieces;*/
        return view('livewire.owner.forms.edit-note')->layout('layouts.tailwind-owner');
    }

    protected function getRules(): array
    {
        return [
            'title' => 'required|string',
            'body' => 'required|string',
            /*            'pid' => 'required',*/
        ];
    }
}
