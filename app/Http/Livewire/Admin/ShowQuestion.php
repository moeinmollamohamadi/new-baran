<?php

namespace App\Http\Livewire\Admin;

use App\Models\Question;
use App\Models\Questions;
use Livewire\Component;
use Livewire\WithPagination;

class ShowQuestion extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['search'];

    public function delete(Question $id)
    {
        $id->delete();
    }

    public function render()
    {
        $questions = Question::query()->orderBy('id', 'desc');
        if ($this->search) {
            $questions
                ->where('question', 'like', "%$this->search%")
                ->orWhere('answer', 'like', "%$this->search%");
        }


        return view('livewire.admin.show-question',
            [
                'questions' => $questions->get(),
            ]
        )->layout('layouts.tailwind-admin');
    }
}
