<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Events\TechnicalForecast\TechnicalForecastAdded;
use App\Models\ForecastAgriculTechnical;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use function auth;

class AddTechnicalForecast extends Component
{
    public string $category = 'باد';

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
            'type' => $this->category,
        ];

        $forecasts_data = [];

        foreach ($this->holes as $hid => $v) {
            if ($v) $forecasts_data[] = array_merge($data, [
                'hole_id' => $hid,
            ]);
        }

        dispatch(function () use ($forecasts_data) {
            foreach ($forecasts_data as $data) {
                $forecast = ForecastAgriculTechnical::create($data);

                event(new TechnicalForecastAdded($forecast->id));
            }
        });

        Cache::forget('agricul_dashboard' . $agid);

        $this->redirectRoute('nAgricul.technical-forecasts');
    }

    public function render()
    {
        return view('livewire.agricul.forms.add-technical-forecast', [

            'holeList' => auth()->user()->agricul->getHoles(),
        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        $rules = [
            'category' => 'required|string',
            'holes.*' => 'required',
        ];

        return $rules;
    }
}
