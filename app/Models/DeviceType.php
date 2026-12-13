<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceType extends Model
{
    protected $table = 'device_types';

    protected $fillable = [
        'name',
        'mode',
        'Rele1',
        'Rele2',
        'PIR',
        'Solar',
        'Wind',
        'Gps',
        'SHT800',
        'Jahat_Baad',
        'Water_Level',
        'Baran_Sanj'
    ];

    public function devices()
    {
        return $this->hasMany(Device::class);
    }
}
