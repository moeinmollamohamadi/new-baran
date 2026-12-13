<?php

namespace App\Http\Livewire\Admin;

use App\Jobs\SendConfig;
use App\Models\DataDeviceWaterLevel;
use App\Models\DevicesSoilmoisture;
use App\Models\DevicesWaterLevel;
use App\Models\Hole;
use App\Models\SoilMoistureCommands;
use App\Models\TrackCommands;
use App\Models\WaterLevelCommands;
use App\Models\WaterLevelConfigs;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Schema;
class ShowDevicesWaterLevel extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filter = '';
    public $hid = null;
    protected $queryString = ['page', 'search'];
    protected $listeners = ['SendUrlWaterLevel','SendSmslWaterLevel','SendSmsConfigWaterLevel'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->hid = request('hid');
    }
    public function refresh($id)
    {
        $device=DevicesWaterLevel::query()->find($id);
        if (isset($device)){
            $last_data_device=DataDeviceWaterLevel::query()
                ->where('device_id',$id)
                ->orderBy('id','desc')
                ->first();
            if (isset($last_data_device)&&verta($last_data_device->updated_at)->diffMinutes() >= 5||!isset($last_data_device)) {

                SendConfig::dispatch($device->sim_number, '+ST5', $device->hole_id, 'new', auth()->id());
                $text='دستوربروزرسانی داده به دستگاه سطح آب ';
                $text.=$device->name;
                $text.=' با موفقیت ارسال شد.';
                session()->flash('success', $text);
                $this->emit('refresh',$id);

            }else{
                $text='اطلاعات دستگاه سطح آب ';
                $text.=$device->name;
                $text.=' به تازگی بروزرسانی شده است.برای بروزرسانی مجدد چند دقیقه صبر کنید.';

                session()->flash('error', $text);
            }

        }else{
            session()->flash('error', 'دستگاه سطح آب یافت نشد.');
        }
    }


    public function SendUrlWaterLevel(DevicesWaterLevel $device,$command,$num)
    {
        if (!isset($device->sim_number))
            session()->flash('errorWaterLevel', 'این دستگاه فاقد شماره اختصاصی میباشد.');

        if (isset($device)&&$device->sim_number){
            $chek_command=WaterLevelConfigs::query()->first();
            if (isset($chek_command)){
                if (now()->diffInMinutes(Carbon::parse($chek_command->updated_at)) <= 5) {
                    $time=5-now()->diffInMinutes(Carbon::parse($chek_command->updated_at));
                    session()->flash('errorWaterLevel', 'شماره دستگاه به تازگی ست شده لطفا برای تغییر آن '.$time.'دقیقه صبر کنید.');
                }else{
                    $this->emit('timerconnand'.$num.$device->id);
                    session()->flash('success', 'دستگاه با موفقیت کانفیگ شد.');
                    $chek_command->update([
                        'device_id'  =>$device->id,
                        'mobile'  =>$device->sim_number,
                        'lasted_command'  =>$command,
                        'updated_at'  =>now(),
                    ]);
                }
            }else{
                $this->emit('timerconnand'.$num.$device->id);
                session()->flash('success', 'دستگاه با موفقیت کانفیگ شد.');
                WaterLevelConfigs::query()->create([
                    'device_id'  =>$device->id,
                    'mobile'  =>$device->sim_number,
                    'key'  =>'ssfik4fds6f4s5df456842sd6fs',
                    'lasted_command'  =>$command,
                    'updated_at'  =>now(),
                    'created_at'  =>now(),
                ]);
            }
        }

    }
    public function SendSmslWaterLevel(DevicesWaterLevel $device)
    {
        if ($device && $device->sim_number) {


            $cacheKey = 'sms_lock_device_WaterLevel_' . $device->id;

            if (Cache::has($cacheKey)) {
                session()->flash('errorWaterLevel', 'پیامک به تازگی ارسال شده لطفا دقایقی صبر کنید و مجدد تلاش کنید.');
                return back();
            }
            $this->emit('timerconnand2'.$device->id);
            $command = 'sim:9666*' . $device->sim_number . '*00*wl';

            SendConfig::dispatch($device->sim_number, $command, $device->hole_id, 'new', auth()->id());
            session()->flash('success', 'دستور با موفقیت پیامک  شد');

            Cache::put($cacheKey, true, now()->addMinutes(4));

        } else {
            session()->flash('error', 'دستگاه یافت نشد.');
        }


    }
    public function SendSmsConfigWaterLevel(DevicesWaterLevel $device,$num)
    {
        if ($device && $device->sim_number) {


            $cacheKey = 'sms_lock_device_WaterLevel_Config' . $device->id;

            if (Cache::has($cacheKey)) {
                session()->flash('errorWaterLevel', 'پیامک به تازگی ارسال شده لطفا دقایقی صبر کنید و مجدد تلاش کنید.');
                return back();
            }
            $this->emit('timerconnand'.$num.$device->id);
            $command = 'SETID:' . $device->sim_number ;

            SendConfig::dispatch($device->sim_number, $command, $device->hole_id, 'new', auth()->id());
            session()->flash('success', 'دستور با موفقیت پیامک  شد');

            Cache::put($cacheKey, true, now()->addMinutes(4));

        } else {
            session()->flash('error', 'دستگاه یافت نشد.');
        }


    }

    public function SendCommandsWaterLevel(DevicesWaterLevel $device, $command, $int)
    {
        if ($int==1) $this->emit('timerconnand1'.$device->id);
        elseif($int==2) $this->emit('timerconnand2'.$device->id);
        elseif($int==3) $this->emit('timerconnand3'.$device->id);
        elseif($int==4) $this->emit('timerconnand4'.$device->id);

        if (!isset($device) || !$device->sim_number) return;

        $chek_command = WaterLevelCommands::query()
            ->where('mobile',$device->sim_number)
            ->where('lasted_command',$command)
            ->where('created_at', '>=', Carbon::now()->subMinutes(5))
            ->first();

        if (!$chek_command) { 
            session()->flash('success', 'دستور با موفقیت ارسال  شد');
            WaterLevelCommands::query()->create([
                'mobile' => $device->sim_number,
                'key' => 'ssfik4fds6f4s5df456842sd6fs',
                'lasted_command' => $command,
                'updated_at' => now(),
                'created_at' => now(),
            ]);
        }else{
            $time=5-now()->diffInMinutes(Carbon::parse($chek_command->updated_at));
            $text='کامند به تازگی برای دستگاه ارسال شده است لطفا';
            $text.=$time;
            $text.='دقیقه صبر کنید';
            session()->flash('error', $text);
        }
    }

    public function render()
    {
        $devices = DevicesWaterLevel::query()
            ->orderByDesc('id')
            ->where(function ($query) {
                $query->where('name', 'like', "%$this->search%")
                    ->orWhere('type', 'like', "%$this->search%");
            });


        if ($this->hid)
            $devices->where('hole_id', $this->hid);



        $holes = Hole::query();
        return view('livewire.admin.show-devices-water-level', [

            'devices' => $devices->paginate(30),
        ])->with('holes', $holes->cursor())->layout('layouts.tailwind-admin');

    }
}
