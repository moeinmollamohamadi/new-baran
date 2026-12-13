<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{

    protected $table = "smslogs";

    protected $fillable = ['text', 'to', 'from', 'Date', 'Time'];

    public function getHumanReadableTextAttribute()
    {
        $descriptions = [
            '' => '',
        ];

        return '';
    }
}
