<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiWaterLevel extends Model
{
    public $timestamps = false;
    protected $table = 'api_water_level';
    protected $guarded = [];
    public function Hole()
    {
        $hole=Hole::query()->find($this->hole_id);
        return $hole;
    }

}
