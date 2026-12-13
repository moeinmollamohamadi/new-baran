<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Exports\Sheets\DeviceFullWaterLevelSheet;
use App\Models\DataDeviceWaterLevel;
use App\Models\DevicesWaterLevel;
use App\Models\Hole;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ExportDeviceWaterLevel extends Component
{
    public $type = '';

    public $start_date = '';
    public $end_date = '';

    public $hole;
    public $device;
    public $water_levels;
    public $dev_id;
    public $wind_direction;


    protected $listeners = ['setEndDate', 'setStartDate'];

    public function mount()
    {
        $this->dev_id=request('water_level_id');
        $this->device=DevicesWaterLevel::query()->find($this->dev_id);
        if (!$this->device){
            $this->redirectRoute('nAdmin.devices-water-level');
        }else{
            $this->hole = Hole::query()->find($this->device->hole_id);
            $this->start_date = today()->toDateString();
            $this->end_date = today()->toDateString();
        }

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


        $deviceFullExport = new DeviceFullWaterLevelSheet($this->dev_id, $this->start_date, $this->end_date);

        $filename = "export-{$this->type}-{$this->start_date}-to-{$this->end_date}.xlsx";

        return Excel::download($deviceFullExport, $filename);
    }

    public function print()
    {
        $this->validate();
        if ($this->type == 'water_level') {
            $this->water_levels = DataDeviceWaterLevel::query()
                ->orderBy('id')
                ->where('device_id', $this->dev_id)
                ->whereBetween('created_at',[$this->start_date, $this->end_date])
                ->distinct()
                ->get();
        }

    }


    public function render()
    {
        return view('livewire.admin.forms.export-device-water-level')->layout('layouts.tailwind-admin');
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

