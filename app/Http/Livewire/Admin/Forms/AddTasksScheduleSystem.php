<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\TaskScheduleSystem;
use Livewire\Component;

class AddTasksScheduleSystem extends Component
{
    public string $title = '';
    public string $description = '';

    public $start_date = '';
    public $end_date = '';
    public $repetition ;
    public $month_start ;
    public $month_end ;
    public $day_start ;
    public $day_end ;
    public $month =true;
//    protected $listeners = ['setExpireDate', 'setStartDate'];


    public function mount()
    {
//        $this->start_date = today()->toDateString();
//        $this->end_date = today()->addDay()->toDateString();
        $this->repetition = 365;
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


        TaskScheduleSystem::query()
            ->create([
                'title' => $this->title,
//                'due_start_at' => $this->start_date,
//                'due_end_at' => $this->end_date,
                'description' => $this->description,
                'repetition' => $this->repetition,
                'month_start' => $this->month_start,
                'month_end' => $this->month_end,
                'day_end' => $this->day_end,
                'day_start' => $this->day_start,
                'user_id' => auth()->id(),
                'updated_at' => now(),
                'created_at' => now(),
            ]);

        $this->redirectRoute('nAdmin.tasks-schedule-system');
    }

    public function render()
    {
        if ($this->repetition==365)
        {
            $this->month=true;
        }elseif ($this->repetition==30){
            $this->month=false;
        }


        return view('livewire.admin.forms.add-tasks-schedule-system')->layout('layouts.tailwind-admin');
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
}

