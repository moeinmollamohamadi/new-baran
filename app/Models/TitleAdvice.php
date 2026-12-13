<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TitleAdvice extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'title_advice';
    protected $guarded = ['id'];


}
