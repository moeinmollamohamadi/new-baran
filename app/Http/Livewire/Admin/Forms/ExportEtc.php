<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Exports\DeviceFullExport;
use App\Exports\Sheets\DeviceFullEtcSheet;
use App\Exports\Sheets\DeviceFullTempSheet;
use App\Models\DailyAverageETCHistory;
use App\Models\Hole;
use App\Models\Piece;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Kavoshgaran\Services\WaterNeedRepository;
use Illuminate\Support\Facades\Cache;
class ExportEtc extends Component
{

    public $start_date = '';
    public $end_date = '';

    public $hole;
    public $piece;
    public $datas;



    protected $listeners = ['setEndDate', 'setStartDate'];

    public function mount(Piece $piece)
    {

        $this->piece = $piece;
        if ($this->piece->hole_id)
            $this->hole = Hole::query()->find($this->piece->hole_id);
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

        $deviceFullExport = new DeviceFullEtcSheet($this->hole->id,$this->piece->id, $this->start_date, $this->end_date);
        $filename = "export-etc-{$this->start_date}-to-{$this->end_date}.xlsx";
        return Excel::download($deviceFullExport, $filename);
    }

    public function print()
    {
        $this->validate();
        $area = $this->piece->area;
        $last_ab_sum = $this->piece->last_ab_sum;
        $this->datas=DailyAverageETCHistory::query()
            ->orderBy('id')
            ->where('hole_id', $this->hole->id)
            ->where('piece_id', $this->piece->id)
            ->whereBetween('created_at',[$this->start_date, $this->end_date])
            ->distinct()
            ->get()
            ->map(function ($d) use ($area, $last_ab_sum) {
                $d->area = $area;
                $d->waterinput = $last_ab_sum;

                return $d;
            });



    }

    public function WaterNeed($date)
    {
        if (!function_exists('pcntl_signal') ||
            !function_exists('pcntl_alarm') ||
            !function_exists('pcntl_async_signals')) {
            return "درحال محاسبه نیاز آبی";
        }

        try {
            $key = "WaterNeedRepository_hole__{$this->piece->id}_{$date}";

            return Cache::remember($key, 3600, function () use ($date) {
                pcntl_async_signals(true);

                pcntl_signal(SIGALRM, function () {
                    throw new \RuntimeException('Calculation timeout');
                });

                pcntl_alarm(5);

                try {
                    return WaterNeedRepository::niazText(
                        $this->piece,
                        $date
                    );
                } finally {
                    pcntl_alarm(0);
                }
            });
        } catch (\Throwable $e) {
            return null;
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
            'start_date' => 'تاریخ شروع',
            'end_date' => 'تاریخ پایان',
        ];
    }

    public function render()
    {

        return view('livewire.admin.forms.export-etc')->layout('layouts.tailwind-admin');
    }
}
