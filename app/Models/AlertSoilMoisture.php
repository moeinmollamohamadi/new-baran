<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertSoilMoisture extends Model
{
    public $timestamps = false;
    protected $table = 'alert_soil_moisture';
    protected $guarded = [];
    public function SoilMoisture()
    {
        return $this->belongsTo(DevicesSoilmoisture::class, 'sensor_id');
    }

}
