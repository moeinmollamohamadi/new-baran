<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\DeviceTracker;
use App\Models\Owner;
use App\Models\User;
use App\Models\UsersTracker;
use Livewire\Component;

class AddOwnerGps extends Component
{
    public $device_id;
    public $device;
    public $search = '';

    protected $queryString = ['search'];


    public function mount()
    {

        $this->device_id = request('device_id');
        $this->device=DeviceTracker::query()->find($this->device_id);
        if (!$this->device)
            $this->redirectRoute('nAdmin.devices-gps');
    }

    public function store( $id)
    {

        $user=User::query()->find($id);
        $user_dev=UsersTracker::query()->where('device_id',$this->device_id)->first();
        if ($user_dev){
            $user_dev->update([
                'user_id'=>$user->id,
                'updated_at' => now() ,

            ]);
            $text=' عملیات انتصاب ';
            $text.=$user->getNameAttribute();
            $text.='به ردیاب ';
            $text.=$this->device->name;
            $text.='با موفقیت انجام شد.';
            session()->flash('accepted', $text);

        }else{
            UsersTracker::query()->create([
                'device_id'=>$this->device_id,
                'user_id'=>$user->id,
                'updated_at' => now() ,
                'created_at' => now() ,
            ]);
            $text=' عملیات انتصاب ';
            $text.=$user->getNameAttribute();
            $text.='به ردیاب ';
            $text.=$this->device->name;
            $text.='با موفقیت انجام شد.';
            session()->flash('accepted', $text);

        }
    }
    public function render()
    {


        $users = User::query() ->orderBy('id','desc');

        if ($this->search) {
            $users
                ->where('first_name', 'like', "%$this->search%")
                ->orWhere('last_name', 'like', "%$this->search%")
                ->orWhere('mobile', 'like', "%$this->search%");
        }

        return view('livewire.admin.forms.add-owner-gps',[
            'devices'=>DeviceTracker::query()->get(),
            'users'=>$users->get(),
        ])
            ->layout('layouts.tailwind-admin');
    }
}
