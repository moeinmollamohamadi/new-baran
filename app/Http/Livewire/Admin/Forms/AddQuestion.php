<?php

namespace App\Http\Livewire\Admin\Forms;

use Livewire\Component;

class AddQuestion extends Component
{
    public $answer = '';
    public $question = '';

    public function mount()
    {
    }

    protected function getRules(): array
    {
        $rules = [
            'answer' => 'required|string',
            'question' => 'required|string',
        ];
        return $rules;
    }


    public function store()
    {
        $this->validate();

        \App\Models\Question::query()
            ->create([
                'question' => $this->question,
                'answer' => $this->answer,
                'updated_at' => now(),
                'created_at' => now(),
            ]);
        $this->redirect(route('nAdmin.questions'));

    }

    public function render()
    {
        return view('livewire.admin.forms.add-question')->layout('layouts.tailwind-admin');
    }
}
