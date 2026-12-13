<?php

namespace App\Http\Livewire\Admin;

use App\Jobs\SendConfig;
use App\Models\DataSoilMoisture;
use App\Models\Device;
use App\Models\DeviceLogerCommands;
use App\Models\DeviceLogerConfigs;
use App\Models\DevicesControlPump;
use App\Models\DevicesSoilmoisture;
use App\Models\Hole;
use App\Models\SoilMoistureCommands;
use App\Models\SoilType;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class ShowDevices extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filter = '';
    public $hid = null;
    public $hid_all_devices = null;
    public $soile_moistures = null;
    public $control_pumps = null;
    protected $queryString = ['page', 'search'];
    protected $listeners = ['SendUrlDataloger','SendSmslDataloger'];


    public function updatingSearch()
    {
        $this->resetPage();

    }

    public function updated()
    {
        $this->soile_moistures=null;
        $this->control_pumps=null;
        $this->hid_all_devices=null;
    }

    public function mount()
    {
        $this->hid = request('hid');
        $this->hid_all_devices = request('hid');
    }
    public function SendUrlDataloger(Device $device)
    {
        if ($device->hole){
            $mobile=$device->hole->HoleMobile;
            if (!isset($mobile))
                session()->flash('errorDataloger', 'این دستگاه فاقد شماره  موبایل اختصاصی میباشد.');

            if (isset($device)&&$mobile){
                $command='sim:'.$mobile.'end';
                $chek_command=DeviceLogerConfigs::query()->first();
                if (isset($chek_command)){
                    if (now()->diffInMinutes(Carbon::parse($chek_command->updated_at)) <= 5) {
                        $time=5-now()->diffInMinutes(Carbon::parse($chek_command->updated_at));
                        session()->flash('errorDataloger', 'شماره دستگاه به تازگی ست شده لطفا برای تغییر آن '.$time.'دقیقه صبر کنید.');
                    }else{
                        $this->emit('timerconnand'.$device->id);
                        session()->flash('success', 'دستگاه با موفقیت کانفیگ شد.');
                        $chek_command->update([
                            'device_id'  =>$device->id,
                            'mobile'  =>$mobile,
                            'lasted_command'  =>$command,
                            'updated_at'  =>now(),
                        ]);
                    }
                }else{
                    $this->emit('timerconnand'.$device->id);
                    session()->flash('success', 'دستگاه با موفقیت کانفیگ شد.');
                    DeviceLogerConfigs::query()->create([
                        'device_id'  =>$device->id,
                        'mobile'  =>$mobile,
                        'key'  =>'ssfik4fds6f4s5df456842sd6fs',
                        'lasted_command'  =>$command,
                        'updated_at'  =>now(),
                        'created_at'  =>now(),
                    ]);
                }
            }
        }
        else{
            session()->flash('errorDataloger', 'این دستگاه فاقد چاه اختصاصی میباشد.');
        }

    }
    public function SendSmslDataloger(Device $device)
    {

        if ($device && $device->sim_number) {


            $cacheKey = 'sms_lock_device__' . $device->id;

            if (Cache::has($cacheKey)) {
                session()->flash('errorDataloger', 'پیامک به تازگی ارسال شده لطفا دقایقی صبر کنید و مجدد تلاش کنید.');
                return back();
            }
            $this->emit('timerconnand2'.$device->id);
            $command = 'sim:9666*' . $device->sim_number . '*00*sl';

            SendConfig::dispatch($device->sim_number, $command, $device->hole_id, 'new', auth()->id());
            session()->flash('success', 'دستور با موفقیت پیامک  شد');

            Cache::put($cacheKey, true, now()->addMinutes(4));

        } else {
            session()->flash('error', 'کنترل پمپ یافت نشد.');
        }


    }

    public function render()
    {
        $devices = Device::query()
            ->orderByDesc('id')
            ->where(function ($query) {
                $query->where('Serial', 'like', "%$this->search%")
                    ->orWhere('code', 'like', "%$this->search%");
            });


        if ($this->hid_all_devices){
            $this->soile_moistures=DevicesSoilmoisture::query()->where('hole_id',$this->hid_all_devices)->get();
            $this->control_pumps=DevicesControlPump::query()->where('hole_id',$this->hid_all_devices)->get();

        }

        if ($this->hid)
        {
            $devices->whereIn('id', Hole::query()->where('id', $this->hid)->pluck('Dev_Id'));

        }

        if ($this->filter == 4)
            $devices->where('IsConfiged', 1);
        elseif ($this->filter == 5)
            $devices->where('Is_Startup', 1)->where('IsConfiged', 0);
        elseif ($this->filter == 1)
            $devices->whereIn('id', Hole::query()->where('AcStatus', 0)->pluck('Dev_Id'));


        $holes = Hole::query();
        return view('livewire.admin.show-devices', [

            'devices' => $devices->paginate(30),
        ])->with('holes', $holes->cursor());

    }
}
