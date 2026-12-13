<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DevicesWaterLevel extends Model
{
    public $timestamps = false;
    protected $table = 'device_water_level';
    protected $guarded = [];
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
    public function CalculateVolume($distance_custom=null)
    {
        $volume=0;
        $distance=($distance_custom!=null)?$distance_custom:0;
        $depth=$this->depth-($distance/100);
        if ($this->type==1){
            $volume=$depth*$this->length*$this->width;

        }elseif($this->type==2){
            $volume=((($this->big_length*$this->big_width)+($this->small_length*$this->small_width)) /2)*$depth;
        }


        ////ضربدر هزار میشود که به لیتر تبدیل شود
        return $volume;
    }
    public function LasteData()
    {
        $data=[
            'update_at'=>'--',
            'saltiness'=>'--',
            'oxygen'=>'--',
            'volume'=>'--',
            'height'=>'--',
        ];

        $last_data_device=DataDeviceWaterLevel::query()
            ->where('device_id',$this->id)
            ->orderBy('id','desc')
            ->first();
        if (isset($last_data_device)){
            $distance_custom=$last_data_device->height-$this->distance;

            $data=[
                'update_at'=>verta($last_data_device->created_at)->format('Y/m/d H:i'),
                'saltiness'=>$last_data_device->saltiness,
                'oxygen'=>$last_data_device->oxygen,
                'height'=>$this->depth-($distance_custom/100),
                'volume'=>$this->CalculateVolume($distance_custom),
            ];
        }

        return $data;

    }
    public function CalculateMinMax()
    {
        $data=[
            'min'=>$this->depth*0.1,
            'max'=>$this->depth*0.9,
        ];


        return $data;
    }
    public function data()
    {
        return $this->hasMany(DataDeviceWaterLevel::class, 'device_id');
    }

    public function getLastWaterLevel()
    {
        return $this->data()->orderByDesc('id')->first();
    }

}
