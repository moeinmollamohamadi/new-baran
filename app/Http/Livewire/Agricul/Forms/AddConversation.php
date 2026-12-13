<?php

namespace App\Http\Livewire\Agricul\Forms;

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


        $this->redirectRoute('nAgricul.conversations');
    }

    public function render()
    {
        return view('livewire.agricul.forms.add-conversation', [

        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        return [

        ];
    }
}
