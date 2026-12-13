<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Events\PublicForecast\PublicForecastAdded;
use App\Models\ForecastAgriculPublic;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use function auth;

class AddPublicForecast extends Component
{
    public string $text = '';

    public $holes = [];

    public $date = '';

    protected $listeners = ['setDate',];

    public function mount()
    {

        $holes = auth()->user()->agricul->getHoles();

        foreach ($holes as $hole) {

            $this->holes[$hole['hid']] = false;
        }

        $this->date = today()->toDateString();
    }

    public function setDate($unix)
    {
        $this->date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function updated()
    {
        $this->validate();
    }

    public function AllHole()
    {
        foreach ($this->holes as $hid => $v)
        {
            $this->holes[$hid]=!$this->holes[$hid];
        }

    }

    public function store()
    {

        $this->validate();

        $agid = auth()->user()->agricul->id;

        $data = [
            'agricul_id' => $agid,
            'date' => $this->date,
            'text' => $this->text,
        ];

        $forecasts_data = [];

        foreach ($this->holes as $hid => $v) {
            if ($v) $forecasts_data[] = array_merge($data, [
                'hole_id' => $hid,
            ]);
        }

        dispatch(function () use ($forecasts_data) {
            foreach ($forecasts_data as $data) {
                $forecaste = ForecastAgriculPublic::create($data);

                event(new PublicForecastAdded($forecaste->id));
            }
        });

        Cache::forget('agricul_dashboard' . $agid);

        $this->redirectRoute('nAgricul.public-forecasts');
    }

    public function render()
    {
        return view('livewire.agricul.forms.add-public-forecast', [

            'holeList' => auth()->user()->agricul->getHoles(),
        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        return [
            'text' => 'required|string',
            'holes.*' => 'required',
        ];
    }
}
