<?php

namespace App\Http\Livewire\Owner\Forms;

use App\Models\Owner;
use App\Models\Piece;
use App\Models\TaskUser;
use App\Models\TaskItems;
use App\Models\TaskScheduleUser;
use App\Models\TaskScheduleSystem;
use App\Models\TaskType;
use App\Models\TodoList;
use Illuminate\Support\Facades\Auth;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;

class AddNote extends Component
{
    public string $title = '';
    public string $description = '';

    public $start_date = '';
    public $end_date = '';
    public $repetition ='';
    public $month_start ;
    public $month_end ;
    public $day_start ;
    public $day_end ;
    public $task_type_id ;
    public $task_item_id ;
    public $consumption_amount ;
    public $unit_price ;
    public $total_price ;
    public $time_water_minute ;
    public $time_water_hour ;
    public $task_s_user ;
    public $month =true;

    public $pid = '';
    public $price = '';
    protected $listeners = ['set_water_time'];
    public $piece_name = '';


    public function mount()
    {
        $HourSum=Owner::query()->find(SessionManager::getOwnerId())->HourSum;
        $time=$this->decimalToHoursMinutes($HourSum);
        $this->time_water_hour=$time['hours'];
        $this->time_water_minute=$time['minutes'];

        if (request('task_id')){

            $task_system=TaskScheduleSystem::query()->find(request('task_id'));
            if ($task_system){

                $this->repetition = $task_system->repetition;
                $this->title = $task_system->title;
                $this->description = $task_system->description;
                $this->month_end = $task_system->month_end;
                $this->month_start = $task_system->month_start;
                $this->day_end = $task_system->day_end;
                $this->day_start = $task_system->day_start;

            }

        }
            if (request('task_u_id')){
            $this->task_s_user=TaskScheduleUser::query()->find(request('task_u_id'));
            if ($this->task_s_user){

                [$hour, $minute] = explode(':', $this->task_s_user->time_water);


                $this->repetition = $this->task_s_user->repetition;
                $this->title = $this->task_s_user->title;
                $this->description = $this->task_s_user->description;
                $this->month_end = $this->task_s_user->month_end;
                $this->month_start = $this->task_s_user->month_start;
                $this->day_end = $this->task_s_user->day_end;
                $this->day_start = $this->task_s_user->day_start;
                $this->task_type_id = $this->task_s_user->task_type_id;
                $this->task_item_id = $this->task_s_user->task_item_id;
                $this->consumption_amount = $this->task_s_user->consumption_amount;
                $this->time_water_hour = (int) $hour;
                $this->time_water_minute = (int) $minute;
                $this->unit_price = $this->task_s_user->unit_price;
                $this->total_price = $this->task_s_user->total_price;

            }
        }

    }
    public function set_water_time($unix)
    {

        $this->time_water = date('H:i', (int)substr($unix, 0, -3));
    }


    public function store()
    {

        $this->validate();
        if ($this->repetition==365){
            $this->validate([
                'month_end' => 'required',
                'month_start' => 'required',
            ]);
        }
        $time=null;
        if ($this->task_type_id==3){
            $time= $this->time_water_hour.':'.$this->time_water_minute;
        }
        $selectedPiece = Piece::query()->find(SessionManager::getPieceId());
        if ($this->task_s_user){
            $this->task_s_user->update([
                'title' => $this->title,
                'description' => $this->description??null,
                'repetition' => $this->repetition,
                'month_start' => $this->month_start,
                'month_end' => $this->month_end,
                'day_end' => $this->day_end,
                'day_start' => $this->day_start,
                'task_type_id' => $this->task_type_id??null,
                'task_item_id' => $this->task_item_id??null,
                'time_water' => $time,
                'unit_price' => $this->unit_price??null,
                'total_price' => $this->total_price??null,
                'consumption_amount' => $this->consumption_amount??null,
                'user_id' => auth()->id(),
                'product_id' => $selectedPiece->product_id,
                'updated_at' => now(),
            ]);
        }
        else{
            $task_schedule_user=TaskScheduleUser::query()
                ->create([
                    'title' => $this->title,
                    'description' => $this->description??null,
                    'repetition' => $this->repetition,
                    'month_start' => $this->month_start,
                    'month_end' => $this->month_end,
                    'day_end' => $this->day_end,
                    'day_start' => $this->day_start,
                    'task_type_id' => $this->task_type_id??null,
                    'task_item_id' => $this->task_item_id??null,
                    'time_water' => $time,
                    'unit_price' => $this->unit_price??null,
                    'total_price' => $this->total_price??null,
                    'consumption_amount' => $this->consumption_amount??null,
                    'user_id' => auth()->id(),
                    'product_id' => $selectedPiece->product_id,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]);

            TaskUser::query()
                ->create([
                    'task_id'=>$task_schedule_user->id,
                    'user_id' => auth()->id(),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]);

        }



        $this->redirectRoute('nOwner.notes');
    }
    function decimalToHoursMinutes($decimalHours) {

        if ($decimalHours < 0) {
            return ['hours' => 0, 'minutes' => 0];
        }

        $hours = floor($decimalHours);
        $minutes = floor(($decimalHours - $hours) * 60);

        $minutesDecimal = $minutes / 60;

        return ['hours' => $hours, 'minutes' => $minutes,'second' => round($minutesDecimal,0)];
    }
    public function render()
    {
        if ($this->repetition==365)
        {
            $this->month=true;
        }elseif ($this->repetition==30){
            $this->month=false;
        }
        $tasks_type=TaskType::query()->get();
        $tasks_item=null;
        if ($this->task_type_id){
            $tasks_item=TaskItems::query()->where('task_type_id',$this->task_type_id)->get();
        }

        if ($this->task_type_id==3){
            $this->total_price=$this->unit_price*$this->time_water_hour;
        }else
             $this->total_price=$this->unit_price*$this->consumption_amount;


        return view('livewire.owner.forms.add-note',[
            'tasks_type'=>$tasks_type,
            'tasks_item'=>$tasks_item,
        ])->layout('layouts.tailwind-owner');
    }

    protected function getRules(): array
    {
        return [
            'title' => 'required|string',
            'repetition' => 'required',
            'day_end' => 'required',
            'day_start' => 'required',
            'time_water_hour' => 'min:0',
            'time_water_minute' => 'min:0|max:59',
        ];
    }
}
