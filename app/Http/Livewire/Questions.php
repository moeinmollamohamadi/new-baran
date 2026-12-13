<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Questions extends Component
{
    public function render()
    {
        $questions = \App\Models\Question::query()->orderBy('id', 'desc')->get();

        return view('livewire.questions',
            [
                'questions' => $questions,
            ]
        )->layout('layouts.tailwind-base');
    }
}
