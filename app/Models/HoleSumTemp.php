<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoleSumTemp extends Model
{
    protected $table = 'holesumtemps';

    protected $guarded = ['id'];

    public function scopeWhereIsZirSefr($query)
    {

        return $query->where('zir_sefr', '1');
    }

    public function scopeWhereIsSefrTaHaft($query)
    {

        return $query->where('sefr_haft', '1');
    }

    public function scopeWhereIsHigh($query)
    {

        return $query->where('is_High', '1');
    }

    public function scopeWhereHole($query, $hole_id)
    {

        return $query->where('hid', $hole_id);
    }
}
