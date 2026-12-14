<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Hole;
use App\Models\HoleRotobat;
use App\Models\HoleTemp;
use App\Models\HoleWind;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AddDataApiHole extends Component
{
    public $hole;
    public $date;
    public $hourlyForecast= [];
    public $existingData = [];
    public function mount(Hole $hole)
    {

        $this->hole = $hole;
        $this->date = en_num(request('date', now()->toDateString()));
        $now=now()->toDateTimeImmutable();
        $this->hourlyForecast=$this->hole->ForecastHourlyBack_weatherApi($now);

        foreach ($this->hourlyForecast as $i => $hourly) {

            $startTime = \Carbon\Carbon::parse($hourly['time'])->startOfHour();
            $endTime = (clone $startTime)->addHour();

            $date = $startTime->format('Y-m-d');
            $startHour = $startTime->format('H:i:s');
            $endHour = $endTime->format('H:i:s');

            $this->existingData[$i] = [
                'temp' => HoleTemp::where('hid', $this->hole->id)
                    ->whereDate('Date', $date)
                    ->whereTime('Time', '>=', $startHour)
                    ->whereTime('Time', '<', $endHour)
                    ->first(),

                'humidity' => HoleRotobat::where('hid', $this->hole->id)
                    ->whereDate('Date', $date)
                    ->whereTime('Time', '>=', $startHour)
                    ->whereTime('Time', '<', $endHour)
                    ->first(),

                'wind_speed' => HoleWind::where('hid', $this->hole->id)
                    ->whereDate('Date', $date)
                    ->whereTime('Time', '>=', $startHour)
                    ->whereTime('Time', '<', $endHour)
                    ->first(),
            ];
        }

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

        \Illuminate\Support\Facades\DB::transaction(function () {

            foreach ($this->hourlyForecast as $hourly) {

                $startTime = \Carbon\Carbon::parse($hourly['time'])->startOfHour();
                $endTime = (clone $startTime)->addHour();

                $date = $startTime->format('Y-m-d');
                $time = \Carbon\Carbon::parse($hourly['time'])->format('H:i:s');

                $startHour = $startTime->format('H:i:s');
                $endHour = $endTime->format('H:i:s');

                // بررسی وجود دما در این بازه یک‌ساعته
                $tempExists = HoleTemp::where('hid', $this->hole->id)
                    ->whereDate('Date', $date)
                    ->where('Time', '>=', $startHour)
                    ->where('Time', '<', $endHour)
                    ->exists();

                if (!$tempExists) {
                    HoleTemp::create([
                        'hid' => $this->hole->id,
                        'Dev_id' => $this->hole->Dev_Id,
                        'temp' => $hourly['temp'],
                        'Date' => $date,
                        'Time' => $time,
                        'is_api' => 1,
                    ]);
                }

                // بررسی وجود رطوبت در این بازه یک‌ساعته
                $humidityExists = HoleRotobat::where('hid', $this->hole->id)
                    ->whereDate('Date', $date)
                    ->where('Time', '>=', $startHour)
                    ->where('Time', '<', $endHour)
                    ->exists();

                if (!$humidityExists) {
                    HoleRotobat::create([
                        'hid' => $this->hole->id,
                        'Dev_id' => $this->hole->Dev_Id,
                        'rotobat' => $hourly['humidity'],
                        'Date' => $date,
                        'Time' => $time,
                        'is_api' => 1,
                    ]);
                }

                // بررسی وجود سرعت باد در این بازه یک‌ساعته
                $windExists = HoleWind::where('hid', $this->hole->id)
                    ->whereDate('Date', $date)
                    ->where('Time', '>=', $startHour)
                    ->where('Time', '<', $endHour)
                    ->exists();

                if (!$windExists) {
                    HoleWind::create([
                        'hid' => $this->hole->id,
                        'Dev_id' => $this->hole->Dev_Id,
                        'windspeed' => $hourly['wind_speed'],
                        'Date' => $date,
                        'Time' => $time,
                        'is_api' => 1,
                    ]);
                }
            }
        });

        $this->redirectRoute('nAdmin.holes-status-support');
    }
    public function render()
    {

        return view('livewire.admin.forms.add-data-api-hole')->layout('layouts.tailwind-admin');
    }
}
