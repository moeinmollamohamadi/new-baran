<?php

namespace App\Http\Livewire\Owner;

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

    public function render()
    {

        $onlineLearnings = OnlineLearning::query()
            ->whereNotNull('accepted_at')
            ->orderBy('id', 'desc');

        if ($this->search) {
            $onlineLearnings->where("title", 'like', "%$this->search%");
        }


        return view('livewire.owner.show-online-learnings',
            ['onlineLearnings' => $onlineLearnings->paginate(12)]
        );
    }
}
