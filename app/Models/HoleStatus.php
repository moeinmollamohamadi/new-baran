<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoleStatus extends Model
{
    protected $table = 'holestatus';
    protected $casts = [
        'created_at' => 'datetime'
    ];

    public function HoleName()
    {
        if ($hole = Hole::query()->find($this->hid))
            return $hole->Name;
        return 'یافت نشد';
    }

//    public function StatusPump()
//    {
//        if ($this->Status == 'PUMPOFF'){
//
//            return'پمپ خاموش';
//
//        }elseif ($this->Status == 'PUMPON'){
//
//            return'پمپ روشن';
//
//        }else{
//
//            return'وضعیت نامشخص';
//        }
//    }
    public function StatusPump()
    {
        if ($this->Status == 'ACOFF'){

            return'پمپ و برق خاموش';

        }elseif ($this->Status == 'ACON'){

            return'برق روشن';

        }elseif ($this->Status == 'PUMPOFF'){

            return'پمپ خاموش';

        }elseif ($this->Status == 'PUMPON'){

            return'پمپ روشن';

        }elseif ($this->Status == 'ON'){

            return' روشن';

        }elseif ($this->Status == 'OFF'){

            return'خاموش';

        }else{

            return'وضعیت نامشخص';
        }
    }
}

