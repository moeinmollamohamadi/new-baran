<?php

namespace App\Models;

use Hekmatinasser\Verta\Facades\Verta;
use Illuminate\Database\Eloquent\Model;

class DevicesControlPump extends Model
{
    public $timestamps = false;
    protected $table = 'devices_control_pump';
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
    public  function GetLastDate()
    {
        $device_date=DataControlPump::query()->where('pump_id',$this->id)
            ->latest()
            ->first();

        return $device_date??null;

    }
    public function GetLastVoltazh()
    {

        $date_control_pump=DataControlPump::query()
            ->where('pump_id',$this->id)
            ->whereNotNull('v1')
            ->whereNotNull('v2')
            ->whereNotNull('v3')
            ->orderBy('id','desc')
            ->first();
        $status_control_pump=$this->GetLastStatus();


        if ($status_control_pump){
            if (isset($date_control_pump)&&!$status_control_pump->status){
                $date_control_pump->v1=0;
                $date_control_pump->v2=0;
                $date_control_pump->v3=0;
            }
        }
        return $date_control_pump?? null;

    }
    public function GetLastStatus()
    {
        $date_control_pump=DataControlPump::query()
            ->where('pump_id',$this->id)
            ->whereNotNull('status')
            ->orderBy('id','desc')
            ->first();

        return $date_control_pump?? null;

    }
    public function GetLastPower()
    {
        $date_control_pump=DataControlPump::query()
            ->where('pump_id',$this->id)
            ->whereNotNull('power')
            ->orderBy('id','desc')
            ->first();
        return $date_control_pump?? null;

    }

    public function GetCountStatusThisMonth()
    {
        $count=DataControlPump::query()
            ->where('pump_id',$this->id)
            ->where('status',0)
            ->where('created_at', '>=', verta()->startMonth()->datetime())
            ->count();

        return $count?? null;

    }
    public function GetCountStatusThisDay()
    {
        $count = DataControlPump::query()
            ->where('pump_id', $this->id)
            ->where('status', 0)
            ->where('created_at', '>=', verta()->startDay()->datetime())
             ->count();
        return $count?? null;

    }
    public function GetCountPowerThisMonth()
    {

        $count=DataControlPump::query()
            ->where('pump_id',$this->id)
            ->where('power',0)
            ->where('created_at', '>=', verta()->startMonth()->datetime())
            ->count();

        return $count?? null;

    }
    public function GetCountPowerThisDay()
    {
        $count = DataControlPump::query()
            ->where('pump_id', $this->id)
            ->where('power', 0)
            ->where('created_at', '>=', verta()->startDay()->datetime())
            ->count();
        return $count?? null;

    }



}
