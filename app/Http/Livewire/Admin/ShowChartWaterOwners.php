<?php

namespace App\Http\Livewire\Admin;

use App\Models\Hole;
use App\Models\Owner;
use Livewire\Component;
use Carbon\Carbon;
use Carbon\CarbonInterval;
class ShowChartWaterOwners extends Component
{
    public $hole_id;
    public $hole;
    public $owners;
    public $abiari_period;
    public $habbeh;
    public function mount()
    {
        $this->hole_id = request('hole_id');
        $this->hole=Hole::query()->find($this->hole_id);

        if ($this->hole_id&&$this->hole)
            $this->owners=Owner::query()->where('hid',$this->hole_id)->orderBy('DateAbBadi')->get();
        else
            $this->redirectRoute('nAdmin.owners');

    }
    public function calculateDate()
    {

        $this->validate([
            'abiari_period' => 'required',
            'habbeh' => 'required',
        ]);


        $endOfLastBusyPeriod =null;
        $durationInHours = $this->habbeh * (1.5) * (($this->abiari_period) / doubleval( $this->hole->Dang));
        $busyPeriods = [];

        foreach ($this->owners as $owner) {
            $startTime = Carbon::parse($owner->DateAbBadi);
            $endTime = $startTime->copy()->addHours($owner->HourSum);

            $busyPeriods[] = ['start' => $startTime, 'end' => $endTime];
        }


        // مرتب کردن بازه‌های زمانی شلوغ
        usort($busyPeriods, function ($a, $b) {
            return $a['start']->lt($b['start']) ? -1 : 1;
        });

        $currentTime = Carbon::now();

        foreach ($busyPeriods as $period) {
            $endOfLastBusyPeriod = $currentTime;

            if ($endOfLastBusyPeriod->lt($period['start'])) {
                $proposedStartTime = $endOfLastBusyPeriod;
                $proposedEndTime = $proposedStartTime->copy()->addHours($durationInHours);

                if ($proposedEndTime->lte($period['start'])) {
                    break;
                }
            }

            $endOfLastBusyPeriod = $period['end'];
        }

        // در صورت عدم پیدا کردن زمان مناسب، زمان پیشنهادی را به آینده می‌بریم
        $proposedStartTime = $endOfLastBusyPeriod;

        //$proposedEndTime = $proposedStartTime->copy()->addHours($durationInHours);
        $text='بازه زمانی پیشنهادی برای شما ';
        $text.=verta($proposedStartTime)->format('H:i Y/m/d ');
        $text.=' میباشد. ';
        session()->flash('success', $text);

    }

    public function render()
    {



        return view('livewire.admin.show-chart-water-owners')->layout('layouts.tailwind-admin');
    }
}
