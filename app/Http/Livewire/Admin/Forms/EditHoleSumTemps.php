<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Hole;
use App\Models\HoleSumTemp;
use Hekmatinasser\Verta\Verta;
use Livewire\Component;

class EditHoleSumTemps extends Component
{

    public $hole;
    public $sum_zero = 0;
    public $sum_zero_7 = 0;
    public $sum_high = 0;
    public $start_date;

    public $b_sum_zero = 0;
    public $b_sum_zero_7 = 0;
    public $b_sum_high = 0;

    public $neighbors = [];

    protected $listeners = [
        'setStartDate',
    ];

    public function mount(Hole $hole)
    {
        $this->hole = $hole;


        if (isNimeAvvalSaleJalali()) {
            $this->start_date = Verta::createJalaliDate(jYear() - 1, 9, 1)->datetime();
        } else {
            $this->start_date = Verta::createJalaliDate(null, 9, 1)->datetime();

        }
        $this->start_date = (new Verta($this->start_date))->datetime();
        $this->start_date = \Carbon\Carbon::parse($this->start_date)->toDateString();

        $this->moan();
    }

    public function moan()
    {
        $this->b_sum_high = $this->sum_high = $this->getSumDay('is_high', $this->hole->id);

        $this->b_sum_zero = $this->sum_zero = $this->getSumDay('zir_sefr', $this->hole->id);

        $this->b_sum_zero_7 = $this->sum_zero_7 = $this->getSumDay('sefr_haft', $this->hole->id);


        $ns = Hole::query()->with('township')->whereKeyNot($this->hole->id)->orderByDistance('location', $this->hole->location)->limit(10)->get();

        $this->neighbors = [];

        foreach ($ns as $n) {
            $this->neighbors[] = [
                'name' => $n->Name,
                'place' => $n->township->standard_name,
                'sum_high' => $this->getSumDay('is_high', $n->id),
                'sum_zero' => $this->getSumDay('zir_sefr', $n->id),
                'sum_zero_7' => $this->getSumDay('sefr_haft', $n->id),
            ];
        }
    }

    private function getSumDay($type, $id)
    {
        return HoleSumTemp::query()
            ->where($type, 1)
            ->where('Date', '>=', $this->start_date)
            ->where('hid', $id)
            ->sum('sumday') ?? 0;
    }

    public function setStartDate($unix)
    {
        $this->start_date = date('Y-m-d', (int)substr($unix, 0, -3));
        $this->moan();
    }
    public function sefr()
    {

        HoleSumTemp::query()->where('Date', '>=', $this->start_date)
            ->where('hid',$this->hole->id)->update([
            'sefr_haft'=>0
        ]);

        session()->flash('success', ' مجموع دمای صفرتا هفت چاه '.$this->hole->Name.' باموفقیت صفر شد.');

        $this->b_sum_high = $this->sum_high = $this->getSumDay('is_high', $this->hole->id);

        $this->b_sum_zero = $this->sum_zero = $this->getSumDay('zir_sefr', $this->hole->id);

        $this->b_sum_zero_7 = $this->sum_zero_7 = $this->getSumDay('sefr_haft', $this->hole->id);


        $ns = Hole::query()->with('township')->whereKeyNot($this->hole->id)->orderByDistance('location', $this->hole->location)->limit(10)->get();

        $this->neighbors = [];

        foreach ($ns as $n) {
            $this->neighbors[] = [
                'name' => $n->Name,
                'place' => $n->township->standard_name,
                'sum_high' => $this->getSumDay('is_high', $n->id),
                'sum_zero' => $this->getSumDay('zir_sefr', $n->id),
                'sum_zero_7' => $this->getSumDay('sefr_haft', $n->id),
            ];
        }


    }

    public function getRules()
    {
        return [
            'sum_zero' => 'required',
            'sum_zero_7' => 'required',
            'sum_high' => 'required',
        ];
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        $sum = new HoleSumTemp();

        $sum->sumday = $this->sum_zero - $this->b_sum_zero;
        $sum->hid = $this->hole->id;
        $sum->Date = date('Y-m-d');
        $sum->Time = date('H:i:s');
        $sum->zir_sefr = 1;

        if ($sum->sumday > 0) $sum->save();

        $sum = new HoleSumTemp();

        $sum->sumday = $this->sum_zero_7 - $this->b_sum_zero_7;
        $sum->hid = $this->hole->id;
        $sum->Date = date('Y-m-d');
        $sum->Time = date('H:i:s');
        $sum->sefr_haft = 1;

        if ($sum->sumday > 0) $sum->save();

        $sum = new HoleSumTemp();

        $sum->sumday = $this->sum_high - $this->b_sum_high;
        $sum->hid = $this->hole->id;
        $sum->Date = date('Y-m-d');
        $sum->Time = date('H:i:s');
        $sum->is_High = 1;

        if ($sum->sumday > 0) $sum->save();

        $this->emitSelf('saved');
        $this->redirectRoute('nAdmin.holes');
    }
}
