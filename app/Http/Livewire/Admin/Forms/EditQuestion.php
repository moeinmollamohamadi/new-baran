<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Question;
use Livewire\Component;

class EditQuestion extends Component
{
    public $answer = '';
    public $question = '';
    public $questionedit = '';

    public function mount()
    {
        if (request('question_id')) {
            $this->questionedit = Question::query()->find(request('question_id'));
            $this->question = $this->questionedit->question;
            $this->answer = $this->questionedit->answer;
        } else
            $this->redirect(route('nAdmin.questions'));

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

        $this->questionedit->update([
            'question' => $this->question,
            'answer' => $this->answer,
            'updated_at' => now(),
        ]);
        $this->redirect(route('nAdmin.questions'));

    }

    public function render()
    {
        return view('livewire.admin.forms.edit-question')->layout('layouts.tailwind-admin');
    }
}
