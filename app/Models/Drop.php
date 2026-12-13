<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drop extends Model
{

    public $timestamps = null;

    public function rt1()
    {
        return 1;
    }

    public function getAgriName()
    {
        $a = Agricul::query()->find($this['AcceptBy']);
        if ($a != null) {
            return ($a->Name + $a->Lname);
        } else {
            return 'نا مشخص';
        }
    }

    /* public function Show_Start_Date_For_History(){
         $date_exp=explode($this->startDate,'-');
         $Start_Day=$date_exp[0];
         $Month_Number=$date_exp[1];
         $key=array('فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند');
         $Month_Name=$key[$Month_Number];

         return $Start_Day." ".$Month_Name;

     }

     public function Show_End_Date_For_History(){
         $date_exp=explode($this->endDate,'-');
         $end_Day=$date_exp[0];
         $Month_Number=$date_exp[1];
         $key=array('فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند');
         $Month_Name=$key[$Month_Number];

         return $end_Day." ".$Month_Name;

     }*/

}
