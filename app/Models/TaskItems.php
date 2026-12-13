<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Hekmatinasser\Verta\Facades\Verta;
class TaskItems extends Model
{
    public $timestamps = false;
    protected $table = 'task_items';
    protected $guarded = [];
}
