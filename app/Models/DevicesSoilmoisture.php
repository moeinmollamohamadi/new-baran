<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DevicesSoilmoisture extends Model
{
    public $timestamps = false;
    protected $table = 'devices_soilmoisture';
    protected $guarded = [];
    public function type()
    {
        return $this->belongsTo(DeviceType::class, 'type_id');
    }
    public function getLat()
    {

        return $this->getLLOBJInterface()->getLat();
    }
    public function getLon()
    {

        return $this->getLLOBJInterface()->getLong();
    }
    public function Hole()
    {
        $hole=Hole::query()->find($this->hole_id);
        return $hole;
    }
    public function Piece()
    {
        $piece=Piece::query()->find($this->piece_id);
        return $piece;
    }
    public  function GetLastSoilmOisture()
    {
        $soilmoisture=DataSoilMoisture::query()
            ->where('sensor_id',$this->id)
            ->orderBy('id','desc')
            ->first();

        return $soilmoisture??null;

    }

}
