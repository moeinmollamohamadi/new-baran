<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsersTracker extends Model
{
    public $timestamps = false;
    protected $table = 'users_tracker';
    protected $guarded = [];
    public function getLat()
    {

        return $this->getLLOBJInterface()->getLat();
    }
    public function getLon()
    {

        return $this->getLLOBJInterface()->getLong();
    }
    public function GetUserName()
    {

        if ($this->user_id){
            $user=User::query()->find($this->user_id);
            return $user->getNameAttribute()??'بدون کاربر';

        }else{
            return   'بدون کاربر';
        }

    }

}
