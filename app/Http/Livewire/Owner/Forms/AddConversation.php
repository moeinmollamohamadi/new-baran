<?php

namespace App\Http\Livewire\Owner\Forms;

use Livewire\Component;

class AddConversation extends Component
{
    public function mount()
    {
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();


        $this->redirectRoute('nOwner.conversations');
    }

    public function render()
    {
        return view('livewire.owner.forms.add-conversation')->layout('layouts.tailwind-owner');
    }

    protected function getRules(): array
    {
        return [

        ];
    }
}
