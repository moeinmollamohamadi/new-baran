<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\File;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\User;
use Kavoshgaran\Services\NotificationService;
use Kavoshgaran\Validators\Mobile;
use Livewire\Component;
use Livewire\WithFileUploads;

class AddOwner extends Component
{

    use WithFileUploads;

    public $hole;

    public string $mobile = '';
    public string $national_code = '';
    public string $name = '';
    public string $last_name = '';
    public $gender;
    public $habbeh;
    public $nafaghe;
    public $abiari_period;
    public $max_habbehe;

    public string $abiari_date = '';
    public string $abiari_time = '';

    protected $listeners = ['setAbiariDate','setAbiariTime'];

    protected $rules = [

        'name' => 'required|min:2',
        'abiari_period' => 'required',
        'last_name' => 'required|min:2',
        'nafaghe' => 'nullable|image|max:10240',
        'habbeh' => 'required|min:0|max:100',
        'mobile' => ['required', 'mobile'],
        'national_code' => [ 'national_code'],

        'abiari_date' => ['required', 'date_format:Y-m-d'],
        'abiari_time' => ['required', 'date_format:H:i:s'],
    ];

    public function mount(Hole $hole)
    {
        $this->hole = $hole;

        $this->gender = '1';
        $this->habbeh = '1.5';
        $this->abiari_period = $hole->Dang;

        $this->Habbehe_owners=Owner::query()->where('hid',$this->hole->id)->sum('Habbeh');
        $this->max_habbehe=($this->hole->Dang*16)-$this->Habbehe_owners;

        $this->abiari_date = now()->toDateString();
        $this->abiari_time = now()->toTimeString();
    }

    public function updated()
    {
        $this->validate();
        if (!$this->isSumHabbehValid()) $this->addSumHabbehError();
    }

    public function isSumHabbehValid(): bool
    {
        if (Owner::query()->where('hid', $this->hole->id)->sum('Habbeh') + $this->habbeh > $this->hole->max_habbeh) return false;
        return true;
    }

    public function addSumHabbehError()
    {
        $this->addError('habbeh', 'مجموع حبه های کشاورزان این ایستگاه از مقدار مجاز تجاوز می کند!');
    }

    public function setAbiariDate($unix)
    {
        $this->abiari_date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function setAbiariTime($unix)
    {

        $this->abiari_time = date('H:i:s', (int)substr($unix, 0, -3));
    }

    public function storeOwner()
    {
        $this->validate();

        $date_ab_badi=$this->abiari_date . ' ' . $this->abiari_time;
        $hour_sum=$this->habbeh * (1.5) * (($this->abiari_period) / doubleval($this->hole->Dang));


        $o=Owner::hasTimeOverlap($date_ab_badi, $hour_sum,$this->hole->id);
        if (isset($o)) {
            $name=$o->getFullNameAttribute();
            $text='ساعت و تاریخ آبیاری با ';
            $text.=$name;
            $text.='  تداخل دارد.که این آبیاری درزمان';
            $text.=$o->DateAbBadi ? verta($o->DateAbBadi)->addHours($o->HourSum)->format('H:i Y/m/d') : '';
            $text.='به پایان میرسد.';
            session()->flash('error', $text);
            $this->addError('abiari_date',$text);

            return;
        };


        if (!$this->isSumHabbehValid()) {
            $this->addSumHabbehError();
            return;
        }
        if ($this->habbeh<=$this->max_habbehe){
            $fileId = null;

            if ($this->nafaghe) $fileId = File::addFile('nafaghe', $this->nafaghe->path());

            $mobile = Mobile::refactor(en_num($this->mobile));

            $owner = Owner::query()->create([

                'hid' => $this->hole->id,
                'Name' => $this->name,
                'Lname' => $this->last_name,
                'Mobile1' => $mobile,
                'CodeMelli' => en_num($this->national_code),
                'Sex' => $this->gender,
                'Habbeh' => $this->habbeh,
                'PriodDay' => $this->abiari_period,
                'nafaghe_file_id' => $fileId,
                'HourSum' => $this->habbeh * (1.5) * (($this->abiari_period) / doubleval($this->hole->Dang)),
                'DateAbBadi' => $this->abiari_date . ' ' . $this->abiari_time,

            ]);

            $user = User::getOrCreateUserRecord($mobile);

            NotificationService::welcomeNewUser($user);
            NotificationService::loginInfo($user);

            NotificationService::informAdminAboutNewOwner($owner, $this->hole);

            $this->redirect(route('nAdmin.add-date-ab-owner', $owner));
        }else{
            session()->flash('error', 'حبه وارد شده بیش از حد مجاز میباشد.');
        }

    }

    public function render()
    {

        return view('livewire.admin.forms.add-owner')
            ->layout('layouts.tailwind-admin');
    }
}
