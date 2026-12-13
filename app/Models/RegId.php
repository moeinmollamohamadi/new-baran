<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegId extends Model
{
    protected $guarded = [];

    public static function getRegIds(string $mobile): array
    {
        return RegId::query()
            ->where('is_active', 1)
            ->whereNotNull('session_id')
            ->where('Mobile', $mobile)
            ->pluck('reg_id')
            ->toArray();
    }
}
