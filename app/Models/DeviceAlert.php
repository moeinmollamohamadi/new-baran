<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceAlert extends Model
{

    public $timestamps = false;
    protected $table = 'device_alerts';
    protected $guarded = ['id'];

    public function device()
    {
        return $this->belongsTo(Device::class, 'Dev_id');
    }

    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hid');
    }

    public function getTypeNameAttribute()
    {
        return Device::ALERTS[$this['Alart_Type']] ?? $this['Alart_Type'];
    }
}
