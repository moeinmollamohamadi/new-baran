<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPressure extends Model
{

    public $timestamps = false;
    protected $table = 'data_pressure';
    protected $guarded = ['id'];


    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hole_id');
    }
}
