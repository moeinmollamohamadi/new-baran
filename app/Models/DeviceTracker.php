<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceTracker extends Model
{
    public $timestamps = false;
    protected $table = 'device_tracker';
    protected $guarded = [];
    public function getLat()
    {

        return $this->getLLOBJInterface()->getLat();
    }
    public function getLon()
    {

        return $this->getLLOBJInterface()->getLong();
    }
    public function GetLastStatus()
    {

        $date=DataTracker::query()
            ->where('device_id',$this->id)
            ->orderBy('id','desc')
            ->first();

        return $date?? null;

    }
    public function GetUserName()
    {

        $user_dev=UsersTracker::query()->where('device_id',$this->id)->first();
        if ($user_dev){
            return $user_dev->GetUserName()??'بدون کاربر';

        }else{
            return   'بدون کاربر';
        }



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

//        $last_data_device=DataDeviceWaterLevel::query()
//            ->where('device_id',$this->id)
//            ->orderBy('id','desc')
//            ->first();
//        if (isset($last_data_device)){
//            $distance_custom=$last_data_device->height-$this->distance;
//
//            $data=[
//                'update_at'=>verta($last_data_device->created_at)->format('Y/m/d H:i'),
//                'saltiness'=>$last_data_device->saltiness,
//                'oxygen'=>$last_data_device->oxygen,
//                'height'=>$this->depth-($distance_custom/100),
//                'volume'=>$this->CalculateVolume($distance_custom),
//            ];
//        }

        return $data;

    }


}
