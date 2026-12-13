<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Hekmatinasser\Verta\Facades\Verta;
class TaskType extends Model
{
    public $timestamps = false;
    protected $table = 'task_types';
    protected $guarded = [];
}
