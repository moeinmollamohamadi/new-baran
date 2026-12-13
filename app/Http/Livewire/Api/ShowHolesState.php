<?php

namespace App\Http\Livewire\Api;

use App\Jobs\SendConfig;
use App\Models\CopmpanyHoles;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use Livewire\Component;

class ShowHolesState extends Component
{
    public function togglePumpStatus(Hole $hole)
    {
        $hole->togglePumpStatus();
        $hole->refresh();
    }
    public function turnonPumpStatus( $id)
    {
        $control_pump=DevicesControlPump::query()->find($id);
        if($control_pump)
        {
            $date_control_pump=$control_pump->GetLastStatus();
            if (isset($date_control_pump)&&verta($date_control_pump->updated_at)->diffMinutes() >= 4&&!$date_control_pump->status) {


                if ($control_pump->sim_number)
                {
                    $mobile=$control_pump->sim_number;
                }
                else
                {
                    $mobile=$control_pump->Hole()->HoleMobile;
                }

                $hid=$control_pump->hole_id;

                SendConfig::dispatch($mobile, 'r1on'.$control_pump->number.'*cp', $hid, 'new', auth()->id());
                session()->flash('success', 'دستور روشن کردن پمپ با موفقیت ارسال شد');


                $this->emit('refresh_sent',$id);

            }
            else{
                session()->flash('error', 'اطلاعات به تازگی بروزرسانی شده اند.');
            }

        }else{
            session()->flash('error', 'کنترل پمپ یافت نشد.');

        }
    }
    public function turnoffPumpStatus( $id)
    {
        $control_pump=DevicesControlPump::query()->find($id);
        if($control_pump)
        {
            $date_control_pump=$control_pump->GetLastStatus();
            if (isset($date_control_pump)&&verta($date_control_pump->updated_at)->diffMinutes() >= 4&&$date_control_pump->status) {


                if ($control_pump->sim_number)
                {
                    $mobile=$control_pump->sim_number;
                }
                else
                {
                    $mobile=$control_pump->Hole()->HoleMobile;
                }

                $hid=$control_pump->hole_id;

                SendConfig::dispatch($mobile, 'r2on'.$control_pump->number.'*cp', $hid, 'new', auth()->id());

                session()->flash('success', 'دستور خاموش کردن پمپ با موفقیت ارسال شد');

                $this->emit('refresh_sent',$id);



            }
            else{
                session()->flash('error', 'اطلاعات به تازگی بروزرسانی شده اند.');
            }

        }else{
            session()->flash('error', 'کنترل پمپ یافت نشد.');

        }

//        $hole->togglePumpStatus();
//        $hole->refresh();
    }



    public function render()
    {
        $holes = CopmpanyHoles::query()
            ->where('company_id', auth()->user()->api->id)
            ->orderBy('updated_at', 'desc')
            ->with(['hole']);
        $hids=$holes->pluck('hole_id');

        $control_pumps=DevicesControlPump::query()
            ->whereIn("hole_id", $hids)->get();




        return view('livewire.api.show-holes-state',[
            'holes'=> $holes->get(),
            'control_pumps'=> $control_pumps,
        ])->layout('layouts.tailwind-api');
    }
}
