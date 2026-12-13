<?php

namespace App\Http\Livewire\Agent\Forms;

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


        $this->redirectRoute('nAgent.conversations');
    }

    public function render()
    {
        return view('livewire.agent.forms.add-conversation', [

        ])
            ->layout('layouts.tailwind-agent');
    }

    protected function getRules(): array
    {
        return [

        ];
    }
}
