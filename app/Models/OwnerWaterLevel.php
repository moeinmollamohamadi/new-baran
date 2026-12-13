<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnerWaterLevel extends Model
{
    public $timestamps = false;
    protected $table = 'owner_water_level';
    protected $guarded = [];
    public function Hole()
    {
        $hole=Hole::query()->find($this->hole_id);
        return $hole;
    }

}
