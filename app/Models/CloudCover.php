<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CloudCover extends Model
{
    public $timestamps = false;
    protected $table = 'cloudcover';
    protected $guarded = ['id'];


}
