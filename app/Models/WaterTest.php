<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaterTest extends Model
{
    public $timestamps = false;
    protected $table = 'water_test';
    protected $guarded = [];
    public function GetHoleName(){
        $hole=Hole::query()->find($this->hid);
        if (isset($hole))
        return $hole->Name;
        else
            return 'نام چاه یافت نشد';
    }
}
