<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingNotification extends Model
{
    use HasFactory;

    public const CREATED_AT = null;
    public const UPDATED_AT = null;

    protected $table = 'setting_notifications';
    protected $guarded = ['id'];
    protected $casts = [
        'disabled' => 'boolean',
    ];

}
