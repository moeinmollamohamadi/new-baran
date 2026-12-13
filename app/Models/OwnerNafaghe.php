<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnerNafaghe extends Model
{
    public $timestamps = false;
    protected $table = "ownernafaghe";
    protected $guarded = ['id'];

    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hole_id');
    }

    public function owner()
    {

        return $this->belongsTo(Owner::class, 'oid');
    }

    public function Nafaghe()
    {

        return $this->belongsTo(AgentNafaghe::class, 'Nafaghe_id');
    }
}
