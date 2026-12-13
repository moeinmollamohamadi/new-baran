<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agripermition extends Model
{
    protected $table = 'agripermitions';

    public static function hasAny($level, $per_array)
    {
        return self::query()->where('level', $level)
                ->whereIn('permition', $per_array)
                ->count() > 0;
    }
}
