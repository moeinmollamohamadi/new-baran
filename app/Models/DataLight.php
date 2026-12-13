<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataLight extends Model
{

    public $timestamps = false;
    protected $table = 'data_light';
    protected $guarded = ['id'];


    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hole_id');
    }
}
