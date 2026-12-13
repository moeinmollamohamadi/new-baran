<?php

namespace App\Http\Livewire\Admin;

use App\Models\OnlineLearning;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class ShowOnlineLearnings extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmAccept = null;
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->search = '';
    }

    public function accept(OnlineLearning $onlinelearning)
    {
        $onlinelearning->accept();
        Cache::forget('agricul_dashboard');
        $onlinelearning->refresh();
    }

    public function reject(OnlineLearning $onlinelearning)
    {
        $onlinelearning->reject();
        Cache::forget('agricul_dashboard');
        $onlinelearning->refresh();
    }

    public function delete(OnlineLearning $onlinelearning)
    {
        Cache::forget('agricul_dashboard');
        $onlinelearning->delete();
    }

    public function render()
    {
        $onlinelearnings = OnlineLearning::query()
            ->orderBy('created_at', 'desc')
            ->with(['agricul']);


        if ($this->search) {
            $onlinelearnings
                ->where('title', 'like', "%$this->search%")
                ->orWhere('content', 'like', "%$this->search%");
        }

        return view('livewire.admin.show-online-learnings', [
            'onlineLearnings' => $onlinelearnings->paginate(30),
        ])
            ->layout('layouts.tailwind-admin');

    }
}
