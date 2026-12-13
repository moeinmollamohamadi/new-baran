<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataControlPump extends Model
{
    public $timestamps = false;
    protected $table = 'data_control_pump';
    protected $guarded = [];
    public function ControlPump()
    {
        return $this->belongsTo(DevicesControlPump::class, 'device_id');
    }

    public function HoleName()
    {
        $control_pumps=DevicesControlPump::query()->find($this->pump_id);
        
        return $control_pumps->Hole()->Name;
    }

}
