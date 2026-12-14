<?php

namespace App\Http\Livewire\Agent;

use App\Jobs\SendConfig;
use App\Models\Agenthole;
use App\Models\DataControlPump;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowManagementHole extends Component
{
    use WithPagination;

    /*    protected $paginationTheme = 'tailwind-links';*/
    public string $search = '';
    public $price;
    public $get_hole_id;
    protected $queryString = ['page'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->get_hole_id=request('hole_id',null);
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

                SendConfig::dispatch($mobile, 'r1on*'.$control_pump->number.'*cp', $hid, 'new', auth()->id());
                session()->flash('success', 'دستور روشن کردن پمپ با موفقیت ارسال شد');


                $this->emit('refresh_sent3',$id);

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

                SendConfig::dispatch($mobile, 'r2on*'.$control_pump->number.'*cp', $hid, 'new', auth()->id());

                session()->flash('success', 'دستور خاموش کردن پمپ با موفقیت ارسال شد');

                $this->emit('refresh_sent3',$id);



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

    public function change_price(Hole $hole)
    {
        $hole->update(['UnitPrice' => $this->price]);
    }

    public function render()
    {
        $hids = Agenthole::query()->where('agent_id', auth()->user()->agent->id)->pluck('hole_id');


        $holes = Hole::query()
            ->whereIn("id", $hids)
            ->orderBy('id', 'desc');

        if ($this->search) {
            $holes->where('Name', 'like', "%$this->search%");
        }
        $control_pumps=DevicesControlPump::query()
            ->whereIn("hole_id", $hids);

        if ($this->get_hole_id) {
            $control_pumps=DevicesControlPump::query()
                ->where("hole_id", $this->get_hole_id);
        }


        return view('livewire.agent.show-management-hole', [

            'holes' => $holes->paginate(12),
            'control_pumps' =>$control_pumps->paginate(12) ,
        ]);

    }
}
