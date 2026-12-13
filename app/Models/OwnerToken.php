<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnerToken extends Model
{
    protected $table = 'owner_token';
    protected $primaryKey = 'mobile';
}
