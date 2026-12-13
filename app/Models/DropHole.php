<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Kavoshgaran\Session\SessionManager;

class DropHole extends Model
{
    protected $table = 'dropholes';

    protected $guarded = ['id'];

    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hid');
    }

    public function getAgri()
    {
        $agri = Agricul::query()->find($this['agid']);
        if ($agri != null)
            return "{$agri->Name} {$agri->Lname}";
        else
            return 'نا مشخص';
    }

    public function ownerAccepted()
    {

        return DropHoleOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('drop_id', $this->id)->count() == 1;
    }

    public function dropProb()
    {

        $count = $this->ownerAccepts()->count();
        $sum = 5 * $count;

        if ($sum + 50 > 90)
            return 90;
        else
            return $sum + 50;

    }

    public function ownerAccepts()
    {

        return $this->hasMany(DropHoleOwnerAccept::class, 'drop_id', 'id');
    }

}
