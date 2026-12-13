<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Hole;
use App\Models\HoleRotobat;
use App\Models\HoleTemp;
use App\Models\HoleWind;
use Livewire\Component;

class AddDataApiHole extends Component
{
    public $hole;
    public $date;
    public $hourlyForecast= [];
    public function mount(Hole $hole)
    {
        $this->hole = $hole;
        $this->date = en_num(request('date', now()->toDateString()));
        $now=now()->toDateTimeImmutable();
        $this->hourlyForecast=$this->hole->ForecastHourlyBack_weatherApi($now);

    }
    public function Remjob($i)
    {
        array_splice($this->hourlyForecast,$i,1);
    }

    protected function getRules(): array
    {
        foreach($this->hourlyForecast as $i => $hourly){
            $rules["hourlyForecast.$i.temp"] = 'required';
            $rules["hourlyForecast.$i.humidity"] = 'required';
            $rules["hourlyForecast.$i.wind_speed"] = 'required';
        }

        return $rules;
    }

    public function store()
    {
        $this->validate();


        foreach ($this->hourlyForecast as $hourly) {

            $date = \Carbon\Carbon::parse($hourly['time'])->format('Y-m-d');
            $time = \Carbon\Carbon::parse($hourly['time'])->format('H:i');

            HoleTemp::query()->create([
                'hid' => $this->hole->id,
                'Dev_id' => $this->hole->Dev_Id,
                'temp' => $hourly['temp'],
                'Date' => $date,
                'Time' => $time,
                'is_api' => 1,
            ]);

            HoleRotobat::query()->create([
                'hid' => $this->hole->id,
                'Dev_id' => $this->hole->Dev_Id,
                'rotobat' => $hourly['humidity'],
                'Date' => $date,
                'Time' => $time,
                'is_api' => 1,
            ]);

            HoleWind::query()->create([
                'hid' => $this->hole->id,
                'Dev_id' => $this->hole->Dev_Id,
                'windspeed' => $hourly['wind_speed'],
                'Date' => $date,
                'Time' => $time,
                'is_api' => 1,
            ]);
        }


        $this->redirectRoute('nAdmin.export-hole', $this->hole);

    }

    public function render()
    {

        return view('livewire.admin.forms.add-data-api-hole')->layout('layouts.tailwind-admin');
    }
}
