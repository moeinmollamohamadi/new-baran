<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Exports\DeviceFullExport;
use App\Exports\DeviceGDDExport;
use App\Models\Device;
use App\Models\Piece;
use DateTime;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ExportDevice extends Component
{
    public $device;

    public $export_from = '';
    public $export_to = '';
    public $piece_id = 0;
    public $owner_ids = [];

    protected $listeners = ['setExportTo', 'setExportFrom'];

    public function mount(Device $device)
    {
        $this->device = $device;

        $this->export_from = now()->toDateString();
        $this->export_to = now()->toDateString();

        if ($device->hole) {
            $this->owner_ids = $device->hole->owners()->pluck('id');
            $this->piece_id = Piece::whereIn('owner_id', $this->owner_ids)->value('id');
        }

    }

    public function updated()
    {
        $this->validate();
    }

    public function setExportFrom($unix)
    {
        $this->export_from = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function setExportTo($unix)
    {
        $this->export_to = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function exportWeather()
    {
        return Excel::download(new DeviceFullExport($this->device->hole->id, $this->export_from, $this->export_to), "dev-{$this->device->id}-weather-{$this->export_from}-{$this->export_to}.xlsx");
    }

    public function exportGDD()
    {
        return Excel::download(new DeviceGDDExport(new DateTime($this->export_from), new DateTime($this->export_to), Piece::find($this->piece_id)), "dev-{$this->device->id}-gdd-{$this->export_from}-{$this->export_to}.xlsx");
    }

    public function render()
    {
        $pieces = Piece::whereIn('owner_id', $this->owner_ids);

        return view('livewire.admin.forms.export-device', [

            'pieces' => $pieces->get(),
        ]);
    }

    protected function getRules()
    {
        return [
            'export_from' => ['required', 'date_format:Y-m-d', 'before:export_to'],
            'export_to' => ['required', 'date_format:Y-m-d', 'after:export_from'],
        ];
    }
}
