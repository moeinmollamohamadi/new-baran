<?php

namespace App\Http\Livewire\Agricul;

use App\Models\OnlineLearning;
use Livewire\Component;
use Livewire\WithPagination;

class ShowOnlineLearnings extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function delete(OnlineLearning $ol)
    {
        $ol->delete();
    }

    public function render()
    {
        $onlineLearnings = OnlineLearning::query()
            ->orderBy('id', 'desc');

        if ($this->search) {
            $onlineLearnings->where('title', 'like', "%$this->search%");
        }

        return view('livewire.agricul.show-online-learnings', [

            'onlineLearnings' => $onlineLearnings->paginate(12),
        ]);

    }
}
