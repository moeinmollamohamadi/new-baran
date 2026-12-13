<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PIRAlert extends Model
{
    protected $table = 'device_pir_alerts';

    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hid');
    }


}
