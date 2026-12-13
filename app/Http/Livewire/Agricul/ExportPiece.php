<?php

namespace App\Http\Livewire\Agricul;

use App\Exports\DeviceFullExport;
use App\Exports\Sheets\DeviceFullHumiditySheet;
use App\Exports\Sheets\DeviceFullLightSheet;
use App\Exports\Sheets\DeviceFullPressureSheet;
use App\Exports\Sheets\DeviceFullRainSheet;
use App\Exports\Sheets\DeviceFullSoilMoistureSheet;
use App\Exports\Sheets\DeviceFullTempMaxMinSheet;
use App\Exports\Sheets\DeviceFullTempSheet;
use App\Exports\Sheets\DeviceFullWaterLevelSheet;
use App\Exports\Sheets\DeviceFullWindSheet;
use App\Models\DataDeviceWaterLevel;
use App\Models\DataLight;
use App\Models\DataPressure;
use App\Models\DataSoilMoisture;
use App\Models\DevicesSoilmoisture;
use App\Models\Hole;
use App\Models\HoleRain;
use App\Models\HoleRotobat;
use App\Models\HoleTemp;
use App\Models\HoleWind;
use App\Models\Piece;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ExportPiece extends Component
{
    public $piece;
    public $date;
    public $level = 0;
    public $type = '';

    public $start_date = '';
    public $end_date = '';

    public $hole;
    public $soilmoistures;
    public $selectedPiece;

    protected $listeners = ['setEndDate', 'setStartDate'];

    public function mount(Piece $piece)
    {
        $this->piece = $piece;
        $this->hole = $piece->hole;

        $this->date = now()->toDateString();
        $this->level = $piece->last_level_id ?? 0;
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

            $devices=DevicesSoilmoisture::query()->where('piece_id',$this->piece->id)->first();

            if (isset($devices)){
                $deviceFullExport = new DeviceFullSoilMoistureSheet($devices->id, $this->start_date, $this->end_date);

            }

        $filename = "export-{$this->type}-{$this->start_date}-to-{$this->end_date}.xlsx";

        return Excel::download($deviceFullExport, $filename);
    }

    public function print()
    {
        $this->validate();
            $devices=DevicesSoilmoisture::query()->where('piece_id',$this->piece->id)->first();

            if (isset($devices)){

                $this->soilmoistures = DataSoilMoisture::query()
                    ->orderBy('id')
                    ->where('sensor_id', $devices->id)
                    ->whereBetween('created_at',[$this->start_date, $this->end_date])
                    ->groupby('value','temp','updated_at')
                    ->distinct()
                    ->get();


            }else{
                session()->flash('error', 'باعرض پوزش شما برای این باغ هیچ دستگاه رطوبت خاکی ثبت نشده است.');

                $this->soilmoistures =null;
            }

    }


    protected function getRules(): array
    {
        return [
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


    public function render()
    {
        return view('livewire.agricul.export-piece')
            ->layout('layouts.tailwind-agricul');
    }
}
