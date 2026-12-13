<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwRequest extends Model
{
    protected $table = 'owrequests';

    public function getOwnerName()
    {
        $owner = Owner::query()->find($this['owid']);

        if ($owner)
            return $owner->Name . " " . $owner->Lname;
        else
            return "یافت نشد";
    }

    public function getHoleName()
    {
        $hole = Hole::query()->find($this['hid']);

        if ($hole)
            return $hole->Name;
        else
            return "یافت نشد";
    }
}
