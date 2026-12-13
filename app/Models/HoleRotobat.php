<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoleRotobat extends Model
{
    protected $table = 'holerotobats';
    protected $guarded = ['updated_at', 'created_at'];
    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hid');
    }
}
