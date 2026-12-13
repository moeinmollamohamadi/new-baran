<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellWater extends Model
{
    protected $table = "sellwater";


    public function OwnerName()
    {

        return ($owner = Owner::query()->find($this['owid'])) ? $owner->full_name : 'یافت نشد!';
    }

    public function OwnerMobile()
    {

        return ($owner = Owner::query()->find($this['owid'])) ? $owner->Mobile1 : 'یافت نشد!';

    }

    public function HoleName($hid)
    {
        if ($hole = Hole::query()->find($hid))
            return $hole->Name;
        return 'یافت نشد';

    }


}
