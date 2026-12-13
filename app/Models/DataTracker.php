<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataTracker extends Model
{
    public $timestamps = false;
    protected $table = 'data_tracker';
    protected $guarded = [];
    public function getLat()
    {

        return $this->getLLOBJInterface()->getLat();
    }
    public function getLon()
    {

        return $this->getLLOBJInterface()->getLong();
    }

}
