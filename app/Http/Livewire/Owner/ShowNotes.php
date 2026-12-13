<?php

namespace App\Http\Livewire\Owner;

use App\Http\Livewire\Admin\TasksScheduleSystem;
use App\Models\Note;
use App\Models\Owner;
use App\Models\Piece;
use App\Models\TaskUser;
use App\Models\TaskScheduleUser;
use App\Models\TaskScheduleSystem;
use Hekmatinasser\Verta\Facades\Verta;
use Illuminate\Support\Facades\Auth;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Livewire\WithPagination;

class ShowNotes extends Component
{
    use WithPagination;

    public $pid = '';
    public string $search = '';
    public string $title = '';
    public string $description = '';
    public $start_date = '';
    public $end_date = '';
    public $repetition = '';
    protected $queryString = ['page', 'search'];
    protected $listeners = ['delete_task_user','done_task_user','delete_task_schedule','toggle_Task_user'];


    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete_task_user(TaskUser $task)
    {
        $task_done_user=$task->GetTask($task->task_id);
        if (now()->diffInDays($task->created_at) >= 7) {
            $text = 'بیش از ۷ روز از انجام عملیات «';
            $text .= $task_done_user->title;
            $text .= '» گذشته است؛ بنابراین امکان حذف آن وجود ندارد.';
            session()->flash('error_delete_task_user', $text);
        }else{
            $text='عملیات ';
            $text.=$task->title;
            $task->delete();
            $text.=' باموفقیت از تعمیرات انجام شده حذف شد. ';
            session()->flash('success_delete_task_user', $text);
        }

    }
    public function delete_task_schedule(TaskScheduleUser $task)
    {
        $check_task=TaskUser::query()
            ->where('user_id', auth()->id())
            ->where('task_id',$task->id)
            ->first();
        if (isset($check_task)){
            $text='عملیات ';
            $text.=$task->title;
            $text.=' جز کارهای انجام شده در تاریخ  ';
            $text.=\verta($check_task->created_at)->format('H:i Y/m/d ');
            $text.=' میباشد لذا امکان حذف آن وجود ندارد. ';
            session()->flash('error', $text);
        }else{
            $text='عملیات ';
            $text.=$task->title;
            //$task->delete();
            $text.=' باموفقیت حذف شد. ';
            session()->flash('success', $text);
        }

    }
    public function done_task_user(TaskScheduleUser $task)
    {
        TaskUser::query()
            ->create([
                'task_id'=>$task->id,
                'user_id' => auth()->id(),
                'updated_at' => now(),
                'created_at' => now(),
            ]);

    }

    public function toggle_Task_user(TaskScheduleUser $task)
    {
        $task->update([
            'is_active' => !$task->is_active
        ]);

        $message = $task->is_active
            ? 'عملیات «' . $task->title . '» با موفقیت فعال شد.'
            : 'عملیات «' . $task->title . '» با موفقیت غیرفعال شد.';

        session()->flash('success', $message);
    }

    public function render()
    {

        $tasks_done_user = TaskUser::query()
            ->where('user_id', auth()->id())
            ->orderBy('id', 'desc')
            ->get();

        $selectedPiece = Piece::query()->find(SessionManager::getPieceId());
        $tasks_system = TaskScheduleSystem::getTodayTasks($selectedPiece->product_id);
        $tasks_user = TaskScheduleUser::getTodayTasks();


        return view('livewire.owner.show-notes', [
            'tasks_system' => $tasks_system,
            'tasks_done_user' => $tasks_done_user,
            'tasks_user' => $tasks_user,
        ]);

    }

}
