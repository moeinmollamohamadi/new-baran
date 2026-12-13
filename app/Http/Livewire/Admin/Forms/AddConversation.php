<?php

namespace App\Http\Livewire\Admin\Forms;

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


        $this->redirectRoute('nAdmin.conversations');
    }

    public function render()
    {
        return view('livewire.admin.forms.add-conversation')->layout('layouts.tailwind-admin');
    }
}
