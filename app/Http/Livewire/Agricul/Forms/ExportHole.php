<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Exports\DeviceFullExport;
use App\Exports\Sheets\DeviceFullHumiditySheet;
use App\Exports\Sheets\DeviceFullLightSheet;
use App\Exports\Sheets\DeviceFullPressureSheet;
use App\Exports\Sheets\DeviceFullRainSheet;
use App\Exports\Sheets\DeviceFullTempMaxMinSheet;
use App\Exports\Sheets\DeviceFullTempSheet;
use App\Exports\DeviceGreenwichExport;
use App\Exports\Sheets\DeviceFullWindDirectionSheet;
use App\Exports\Sheets\DeviceFullWindSheet;
use App\Models\DataLight;
use App\Models\DataPressure;
use App\Models\Hole;
use App\Models\HoleRain;
use App\Models\HoleRotobat;
use App\Models\HoleTemp;
use App\Models\HoleWind;
use App\Models\HoleWindDirection;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ExportHole extends Component
{
    public $type = '';

    public $start_date = '';
    public $end_date = '';

    public $hole;
    public $temps;
    public $maxmintemp;
    public $wind;
    public $Humidity;
    public $maxminhumidity;

    public $rain;
    public $light;
    public $pressure;

    public $wind_direction;
    public $greenwich;


    protected $listeners = ['setEndDate', 'setStartDate'];

    public function mount(Hole $hole)
    {
        $this->hole = $hole;
        $this->start_date = today()->toDateString();
        $this->end_date = today()->toDateString();
    }

    public function setStartDate($unix)
    {
        $this->start_date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function setEndDate($unix)
    {
        $this->end_date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        if ($this->type == 'temp') {
            $deviceFullExport = new DeviceFullTempSheet($this->hole->id, $this->start_date, $this->end_date);
        } elseif ($this->type == 'maxmintemp') {
            $deviceFullExport = new DeviceFullTempMaxMinSheet($this->hole->id, $this->start_date, $this->end_date);
        } elseif ($this->type == 'wind') {
            $deviceFullExport = new DeviceFullWindSheet($this->hole->id, $this->start_date, $this->end_date);

        } elseif ($this->type == 'Humidity') {
            $deviceFullExport = new DeviceFullHumiditySheet($this->hole->id, $this->start_date, $this->end_date);
        } elseif ($this->type == 'rain') {
            $deviceFullExport = new DeviceFullRainSheet($this->hole->id, $this->start_date, $this->end_date);

        } elseif ($this->type == 'pressure') {
            $deviceFullExport = new DeviceFullPressureSheet($this->hole->id, $this->start_date, $this->end_date);

        } elseif ($this->type == 'light') {
            $deviceFullExport = new DeviceFullLightSheet($this->hole->id, $this->start_date, $this->end_date);

        } elseif ($this->type == 'wind_direction') {
            $deviceFullExport = new DeviceFullWindDirectionSheet($this->hole->id, $this->start_date, $this->end_date);

        }
         elseif ($this->type == 'greenwich') {
            $deviceFullExport = new DeviceGreenwichExport($this->hole->id, $this->start_date, $this->end_date);

        }
        else {
            $deviceFullExport = new DeviceFullExport($this->hole->id, $this->start_date, $this->end_date);
        }

        $filename = "export-{$this->type}-{$this->start_date}-to-{$this->end_date}.xlsx";

        return Excel::download($deviceFullExport, $filename);
    }

    public function print()
    {
        $this->validate();
        if ($this->type == 'temp') {
            $this->temps = HoleTemp::query()
                ->where('hid', $this->hole->id)
                ->orderBy('id')
                ->select('temp', 'Date', 'Time')
                ->whereDate('Date', '>=', $this->start_date)
                ->whereDate('Date', '<=', $this->end_date)
                ->get();
        } elseif ($this->type == 'maxmintemp') {
            $this->maxmintemp = HoleTemp::query()
                ->orderBy('id')
                ->groupBy('Date')
                ->where('hid', $this->hole->id)
                ->selectRaw('max(temp) as temp_max, min(temp) as temp_min,Date,Time')
                ->whereDate('Date', '>=', $this->start_date)
                ->whereDate('Date', '<=', $this->end_date)
                ->get();
        } elseif ($this->type == 'wind') {
            $this->wind = HoleWind::query()
                ->orderBy('id')
                ->where('hid', $this->hole->id)
                ->select('windspeed', 'Date', 'Time')
                ->whereDate('Date', '>=', $this->start_date)
                ->whereDate('Date', '<=', $this->end_date)
                ->get();

        } elseif ($this->type == 'Humidity') {
            $this->Humidity = HoleRotobat::query()
                ->orderBy('id')
                ->where('hid', $this->hole->id)
                ->select('rotobat', 'Date', 'Time')
                ->whereDate('Date', '>=', $this->start_date)
                ->whereDate('Date', '<=', $this->end_date)
                ->get();

        } elseif ($this->type == 'maxminhumidity') {

            $this->maxminhumidity = HoleRotobat::query()
                ->orderBy('id')
                ->groupBy('Date')
                ->where('hid', $this->hole->id)
                ->selectRaw('
            MAX(rotobat) as humidity_max,
            MIN(rotobat) as humidity_min,
            Date,
            Time
        ')
                ->whereDate('Date', '>=', $this->start_date)
                ->whereDate('Date', '<=', $this->end_date)
                ->get();


        } elseif ($this->type == 'rain') {
            $this->rain = HoleRain::query()
                ->orderBy('id')
                ->where('hole_id', $this->hole->id)
                ->whereBetween('start_rain',[$this->start_date, $this->end_date])
                ->groupby('amount_rain','start_rain','end_rain')
                ->distinct()
                ->get();

        } elseif ($this->type == 'wind_direction') {
            $this->wind_direction = HoleWindDirection::query()
                ->orderBy('id')
                ->where('hole_id', $this->hole->id)
                ->whereBetween('created_at',[$this->start_date, $this->end_date])
                ->distinct()
                ->get();


        } elseif ($this->type == 'light') {
            $this->light = DataLight::query()
                ->orderBy('id')
                ->where('hole_id', $this->hole->id)
                ->whereBetween('created_at',[$this->start_date, $this->end_date])
                ->groupby('value','updated_at')
                ->distinct()
                ->get();

        } elseif ($this->type == 'pressure') {
            $this->pressure = DataPressure::query()
                ->orderBy('id')
                ->where('hole_id', $this->hole->id)
                ->whereBetween('created_at',[$this->start_date, $this->end_date])
                ->groupby('value','updated_at')
                ->distinct()
                ->get();


        }


    }

    public function render()
    {
        return view('livewire.agricul.forms.export-hole', [

        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        return [
            'type' => 'required|string',
            'start_date' => 'required|before:end_date',
            'end_date' => 'required|after:start_date',
        ];
    }

    protected function getValidationAttributes()
    {
        return [
            'type' => 'نوع',
            'start_date' => 'تاریخ شروع',
            'end_date' => 'تاریخ پایان',
        ];
    }
}
