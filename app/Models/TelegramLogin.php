<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegramLogin extends Model
{

    protected $table = 'telegram_logins';

    protected $guarded = ['id'];
}
