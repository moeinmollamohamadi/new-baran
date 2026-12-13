<?php

namespace App\Http\Livewire\Agent\Forms;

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
    public $gender = 1;
    public $habbeh = 1;
    public $nafaghe;
    public $abiari_period = 20;

    public string $abiari_date = '';
    public string $abiari_time = '';

    protected $listeners = ['setAbiariDate', 'setAbiariTime',];

    protected $rules = [

        'name' => 'required|min:3',
        'last_name' => 'required|min:3',
        'nafaghe' => 'nullable|image|max:10240',
        'habbeh' => 'required|min:0|max:100',
        'mobile' => ['required', 'mobile'],
        'national_code' => ['required', 'national_code'],

        'abiari_date' => ['required', 'date_format:Y-m-d'],
        'abiari_time' => ['required', 'date_format:H:i:s'],
    ];

    public function mount(Hole $hole)
    {
        $this->hole = $hole;

        $this->gender = '1';
        $this->habbeh = '1.5';
        $this->abiari_period = 20;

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

    public function store()
    {
        $this->validate();

        if (!$this->isSumHabbehValid()) {
            $this->addSumHabbehError();
            return;
        }

        $fileId = null;

        if ($this->nafaghe) $fileId = File::addFile('nafaghe', $this->nafaghe->path());

        $mobile = Mobile::refactor(en_num($this->mobile));

        $owner = Owner::query()->create([

            'hid' => $this->hole->id,
            'Name' => $this->name,
            'Lname' => $this->last_name,
            'Mobile1' => $mobile,
            'CodeMelli' => $this->national_code,
            'Sex' => $this->gender,
            'Habbeh' => $this->habbeh,
            'PriodDay' => $this->abiari_period,
            'nafaghe_file_id' => $fileId,

            'DateAbBadi' => $this->abiari_date . ' ' . $this->abiari_time,
        ]);

        $user = User::getOrCreateUserRecord($mobile);

        NotificationService::welcomeNewUser($user);
        NotificationService::loginInfo($user);

        NotificationService::informAdminAboutNewOwner($owner, $this->hole);

        $this->redirectRoute('nAgent.owners');
    }

    public function render()
    {
        return view('livewire.agent.forms.add-owner')
            ->layout('layouts.tailwind-agent');
    }
}
