<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataSoilMoisture extends Model
{
    public $timestamps = false;
    protected $table = 'data_soil_moisture';
    protected $guarded = [];
    public function SoilMoisture()
    {
        return $this->belongsTo(DevicesSoilmoisture::class, 'sensor_id');
    }

}
