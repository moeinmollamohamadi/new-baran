<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Exports\Sheets\DeviceFullWaterLevelSheet;
use App\Models\DataDeviceWaterLevel;
use App\Models\Piece;
use App\Models\ProductGDDHistory;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ExportGddPiece extends Component
{
    public $type = '';

    public $start_date = '';
    public $end_date = '';

    public $hole;
    public $gdds;


    protected $listeners = ['setEndDate', 'setStartDate'];

    public $piece;
    public function mount()
    {
        $piece_id=request('piece_id');
        $this->piece=Piece::query()->find($piece_id);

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

    public function print()
    {
        $this->validate();

            $this->gdds = ProductGDDHistory::query()
                ->where('product_id', $this->piece->product->id)
                ->where('hole_id', $this->piece->hole_id)
                ->whereBetween('created_at',[$this->start_date, $this->end_date])
                ->distinct()
                ->get();


    }


    public function render()
    {
        return view('livewire.admin.forms.export-gdd-piece')->layout('layouts.tailwind-admin');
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

}
