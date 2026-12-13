<?php

namespace App\Http\Livewire\Admin;

use App\Jobs\SendConfig;
use App\Models\ControlpumpCommands;
use App\Models\Device;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use App\Models\DevicesSoilmoisture;
use App\Models\SoilMoistureCommands;
use App\Models\SoilMoistureConfigs;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class ShowDevicesSoilMoisture extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filter = '';
    public $hid = null;
    protected $queryString = ['page', 'search'];
    protected $listeners = ['SendUrlSoilmoisture','SendSmslSoilmoisture'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->hid = request('hid');
    }
    public function SendUrlSoilmoisture(DevicesSoilmoisture $device,$command)
    {
        if (!isset($device->sim_number))
            session()->flash('errorsoilmoisture', 'این دستگاه فاقد شماره اختصاصی میباشد.');

        if (isset($device)&&$device->sim_number){
            $chek_command=SoilMoistureConfigs::query()->first();
            if (isset($chek_command)){
                if (now()->diffInMinutes(Carbon::parse($chek_command->updated_at)) <= 5) {
                    $time=5-now()->diffInMinutes(Carbon::parse($chek_command->updated_at));
                    session()->flash('errorsoilmoisture', 'شماره دستگاه به تازگی ست شده لطفا برای تغییر آن '.$time.'دقیقه صبر کنید.');
                }else{
                    $this->emit('timerconnand'.$device->id);
                    session()->flash('success', 'دستگاه با موفقیت کانفیگ شد.');

                    $chek_command->update([
                        'device_id'  =>$device->id,
                        'mobile'  =>$device->sim_number,
                        'lasted_command'  =>$command,
                        'updated_at'  =>now(),
                    ]);
                }
            }else{
                $this->emit('timerconnand'.$device->id);
                session()->flash('success', 'دستگاه با موفقیت کانفیگ شد.');
                SoilMoistureConfigs::query()->create([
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
    public function SendSmslSoilmoisture(DevicesSoilmoisture $device)
    {
        if ($device && $device->sim_number) {


            $cacheKey = 'sms_lock_device__' . $device->id;

            if (Cache::has($cacheKey)) {
                session()->flash('errorsoilmoisture', 'پیامک به تازگی ارسال شده لطفا دقایقی صبر کنید و مجدد تلاش کنید.');
                return back();
            }
            $this->emit('timerconnand2'.$device->id);
            $command = 'SETID:' . $device->sim_number ;

            SendConfig::dispatch($device->sim_number, $command, $device->hole_id, 'new', auth()->id());
            session()->flash('success', 'دستور با موفقیت پیامک  شد');

            Cache::put($cacheKey, true, now()->addMinutes(4));

        } else {
            session()->flash('error', 'کنترل پمپ یافت نشد.');
        }


    }

    public function render()
    {
        $devices = DevicesSoilmoisture::query()
            ->orderByDesc('id')
            ->where(function ($query) {
                $query->where('name', 'like', "%$this->search%")
                    ->orWhere('type_id', 'like', "%$this->search%");
            });


        if ($this->hid)
            $devices->where('hole_id', $this->hid);



        $holes = Hole::query();
        return view('livewire.admin.show-devices-soil-moisture', [

            'devices' => $devices->paginate(30),
        ])->with('holes', $holes->cursor())->layout('layouts.tailwind-admin');

    }
}
