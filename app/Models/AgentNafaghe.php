<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentNafaghe extends Model
{
    public $timestamps = false;
    protected $table = "agentnafaghe";
    protected $guarded = ['id'];


    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hid');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agid');
    }

}
