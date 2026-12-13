<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoleWind extends Model
{
    protected $table = "holewinds";
    protected $guarded = ['updated_at', 'created_at'];
    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hid');
    }
}
