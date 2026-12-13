<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenthole extends Model
{
    protected $guarded = ['id'];

    public function hole()
    {
        return $this->belongsTo(Hole::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

}
