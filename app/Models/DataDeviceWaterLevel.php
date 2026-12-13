<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataDeviceWaterLevel extends Model
{
    public $timestamps = false;
    protected $table = 'data_device_water_level';
    protected $guarded = [];
    public function Hole()
    {
        $hole=Hole::query()->find($this->hole_id);
        return $hole;
    }

}
