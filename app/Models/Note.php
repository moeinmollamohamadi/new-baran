<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    public $timestamps = false;
    protected $table = "note";
    protected $guarded = [];

    public function getNamepiece($pid)
    {
        $piece = Piece::query()->where('id', $pid)->first();
        return $piece ? $piece->Name : 'ثبت نشده';
    }

}
