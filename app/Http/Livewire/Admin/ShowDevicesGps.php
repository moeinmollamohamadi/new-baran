<?php

namespace App\Http\Livewire\Admin;

use App\Jobs\SendConfig;
use App\Models\ControlpumpConfiges;
use App\Models\DeviceTracker;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class ShowDevicesGps extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filter = '';
    public $hid = null;
    protected $queryString = ['page', 'search'];
    protected $listeners = ['SendUrlGps','SendSmsGps','SendConfigGps'];


    public function SendUrlGps(DeviceTracker $device,$command)
    {
        if (isset($device)&&$device->sim_number){
            $chek_command=ControlpumpConfiges::query()->first();
            if (isset($chek_command)){
                if (now()->diffInMinutes(Carbon::parse($chek_command->updated_at)) <= 5) {
                    $time=5-now()->diffInMinutes(Carbon::parse($chek_command->updated_at));
                    session()->flash('errorcontrolpump', 'شماره دستگاه به تازگی ست شده لطفا برای تغییر آن '.$time.'دقیقه صبر کنید.');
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

                ControlpumpConfiges::query()->create([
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
    public function SendSmsGps(DeviceTracker $device)
    {
        if ($device && $device->mobile) {


            $cacheKey = 'sms_lock_device_update_Gps' . $device->id;

            if (Cache::has($cacheKey)) {
                session()->flash('errorGps', 'پیامک بروزرسانی داده به تازگی ارسال شده لطفا دقایقی صبر کنید و مجدد تلاش کنید.');
                return back();
            }
            $this->emit('timerconnand2'.$device->id);
            $command = '+ST5';

            sendSMS($device->mobile, $command);
            session()->flash('success', 'دستور بروزرسانی داده ها برای ردیاب '.$device->name.' با موفقیت پیامک  شد');

            Cache::put($cacheKey, true, now()->addMinutes(4));

        } else {
            session()->flash('error', 'ردیاب یافت نشد.');
        }


    }
    public function SendConfigGps(DeviceTracker $device)
    {
        if ($device && $device->mobile) {


            $cacheKey = 'sms_lock_device_Config_Gps' . $device->id;

            if (Cache::has($cacheKey)) {
                session()->flash('errorGps', 'پیامک  تنظیم شماره موبایل دستگاه به تازگی ارسال شده لطفا دقایقی صبر کنید و مجدد تلاش کنید.');
                return back();
            }
            $this->emit('timerconnand3'.$device->id);
            $command = 'sim:'.$device->mobile;

            sendSMS($device->mobile, $command);
            session()->flash('success', 'دستور تنظیم شماره موبایل برای ردیاب '.$device->name.' با موفقیت پیامک  شد');

            Cache::put($cacheKey, true, now()->addMinutes(4));

        } else {
            session()->flash('error', 'ردیاب یافت نشد.');
        }


    }

    public function render()
    {
        $devices = DeviceTracker::query()
            ->orderByDesc('id')
            ->where(function ($query) {
                $query->where('name', 'like', "%$this->search%");
            });

        return view('livewire.admin.show-devices-gps',[
            'devices' => $devices->paginate(30),
        ])->layout('layouts.tailwind-admin');
    }
}
