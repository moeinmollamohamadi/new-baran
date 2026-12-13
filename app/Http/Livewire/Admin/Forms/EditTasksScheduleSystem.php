<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\TaskScheduleSystem;
use Carbon\Carbon;
use Livewire\Component;

class EditTasksScheduleSystem extends Component
{
    public string $title = '';
    public $description = '';

    public $start_date = '';
    public $end_date = '';
    public $repetition = '';
    public $task ;
//    protected $listeners = ['setExpireDate', 'setStartDate'];
    public $month_start ;
    public $month_end ;
    public $day_start ;
    public $day_end ;
    public $month =true;


    public function mount(TaskScheduleSystem $task)
    {
//        $this->start_date =Carbon::parse($task->due_start_at)->toDateString();
//        $this->end_date = Carbon::parse($task->due_end_at)->toDateString();
        $this->task = $task;
        $this->repetition = $task->repetition;
        $this->title = $task->title;
        $this->description = $task->description;
        $this->month_end = $task->month_end;
        $this->month_start = $task->month_start;
        $this->day_end = $task->day_end;
        $this->day_start = $task->day_start;
    }

    public function updated()
    {
        $this->validate();
    }

//    public function setStartDate($unix)
//    {
//        $this->start_date = date('Y-m-d', (int)substr($unix, 0, -3));
//    }
//
//    public function setExpireDate($unix)
//    {
//        $this->end_date = date('Y-m-d', (int)substr($unix, 0, -3));
//    }

    public function store()
    {

        $this->validate();
        if ($this->repetition==365){
            $this->validate([
                'month_end' => 'required',
                'month_start' => 'required',
            ]);
        }

        $this->task
            ->update([
                'title' => $this->title,
//                'due_start_at' => $this->start_date,
//                'due_end_at' => $this->end_date,
                'description' => $this->description,
                'repetition' => $this->repetition,
                'month_start' => (int)$this->month_start,
                'month_end' =>(int) $this->month_end,
                'day_end' => (int)$this->day_end,
                'day_start' => (int)$this->day_start,
                'user_id' => auth()->id(),
                'updated_at' => now(),
                'created_at' => now(),
            ]);

        $this->redirectRoute('nAdmin.tasks-schedule-system');
    }
    protected function getRules(): array
    {
        return [
            'title' => 'required|string',
            'repetition' => 'required',
            'day_end' => 'required',
            'day_start' => 'required',

        ];
    }

    public function render()
    {
        return view('livewire.admin.forms.edit-tasks-schedule-system')->layout('layouts.tailwind-admin');
    }
}
