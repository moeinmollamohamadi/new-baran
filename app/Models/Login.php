<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Login extends Model
{
    protected $fillable = ['Mobile', 'HashedPassword', 'HashedPassword_admin'];
}
