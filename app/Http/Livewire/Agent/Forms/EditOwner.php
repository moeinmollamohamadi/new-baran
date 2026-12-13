<?php

namespace App\Http\Livewire\Agent\Forms;

use App\Models\Owner;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditOwner extends Component
{
    use WithFileUploads;

    public $owner;
    public $hole = '';

    public $mobile = '';
    public $national_code = '';
    public $name = '';
    public $last_name = '';
    public $gender = 0;
    public $habbeh = 1;
    public $abiari_period = 20;

    public $abiari_date = '';
    public $abiari_time = '';

    protected $listeners = ['setAbiariDate', 'setAbiariTime',];

    public function mount(Owner $owner)
    {
        $this->owner = $owner->load('hole');
        $this->hole = $owner->hole->id . ' ' . $owner->hole->Name . ' - ' . $owner->hole->township->standard_name;

        $this->gender = $owner->Sex ?? 1;
        $this->national_code = $owner->CodeMelli ?? '';
        $this->mobile = $owner->Mobile1 ?? '';
        $this->habbeh = $owner->Habbeh ?? 1;
        $this->name = $owner->Name ?? '';
        $this->last_name = $owner->Lname ?? '';
        $this->abiari_period = $owner->PriodDay ?? 20;

        $this->abiari_date = Carbon::parse($owner->DateAbBadi)->toDateString();
        $this->abiari_time = Carbon::parse($owner->DateAbBadi)->toTimeString();
    }

    public function updated()
    {
        $this->validate();
        if (!$this->isSumHabbehValid()) $this->addSumHabbehError();
    }

    public function isSumHabbehValid(): bool
    {
        $exists = Owner::query()->where('hid', $this->owner->hole->id)->sum('Habbeh');
        $sum = floatval($exists) + floatval($this->habbeh);

        return $sum <= $this->owner->hole->max_habbeh;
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

        if (!$this->isSumHabbehValid()) {
            $this->addSumHabbehError();
            return;
        }

        $this->owner->update([

            'Name' => $this->name,
            'Lname' => $this->last_name,
            'CodeMelli' => $this->national_code,
            'Mobile1' => $this->mobile,
            'Sex' => $this->gender,
            'Habbeh' => $this->habbeh,
            'PriodDay' => $this->abiari_period,

            'DateAbBadi' => $this->abiari_date . ' ' . $this->abiari_time,
        ]);

        $this->emitSelf('saved');
    }

    protected function getRules()
    {
        return [

            'name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'habbeh' => 'required',

            'mobile' => ['required', 'mobile'],
            'national_code' => ['required', 'national_code'],

            'abiari_date' => ['required', 'date_format:Y-m-d'],
            'abiari_time' => ['required', 'date_format:H:i:s'],
        ];
    }
}
