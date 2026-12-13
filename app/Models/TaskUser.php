<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskUser extends Model
{
    public $timestamps = false;
    protected $table = 'task_user';
    protected $guarded =   ['id'];
    public static function GetTask($task_id)
    {

        $task=TaskScheduleUser::query()->find($task_id);
        return $task??null;

    }

}
