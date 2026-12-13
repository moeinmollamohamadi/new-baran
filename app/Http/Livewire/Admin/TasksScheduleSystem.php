<?php

namespace App\Http\Livewire\Admin;

use App\Models\TaskScheduleSystem;
use Livewire\Component;
use Livewire\WithPagination;

class TasksScheduleSystem extends Component
{
    use WithPagination;
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function render()
    {
        $tasks=TaskScheduleSystem::query()->orderBy('id','desc')->paginate(50);
        return view('livewire.admin.tasks-schedule-system',
        ['tasks'=>$tasks]
        )->layout('layouts.tailwind-admin');
    }
}
