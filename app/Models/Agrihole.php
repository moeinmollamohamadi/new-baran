<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agrihole extends Model
{
    protected $guarded = ['id'];

    public function agricul()
    {

        return $this->belongsTo(Agricul::class, 'agid', 'id');
    }

    public function hole()
    {

        return $this->belongsTo(Hole::class, 'hid', 'id');
    }

}
