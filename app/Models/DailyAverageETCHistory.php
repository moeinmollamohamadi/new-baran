<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyAverageETCHistory extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;
    protected $table = 'daily_etc_history';
//    protected $table = 'daily_average_etc_history';
    protected $guarded = ['id'];
}
