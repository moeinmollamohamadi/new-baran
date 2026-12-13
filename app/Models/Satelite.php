<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Satelite extends Model
{
    protected $table = 'satelite';
    protected $primaryKey = 'id';
    protected $fillable = ['Mobile', 'City', 'Ostan', 'Name', 'Lname', 'Sex', 'role_id'];
}
