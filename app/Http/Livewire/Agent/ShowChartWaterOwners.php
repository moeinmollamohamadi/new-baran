<?php

namespace App\Http\Livewire\Agent;

use App\Models\Hole;
use App\Models\Owner;
use Livewire\Component;
use Carbon\Carbon;
use Carbon\CarbonInterval;
class ShowChartWaterOwners extends Component
{
    public string $search = '';
    public $hid = '';


    public $hole_id;
    public $hole;
    public $owners;
    public $abiari_period;
    public $habbeh;
//    public function mount()
//    {
//        $this->hole_id = request('hole_id');
//        if ($this->hole_id) {
//            $this->hole = Hole::find($this->hole_id);
//            if ($this->hole) {
//                $this->owners = Owner::where('hid', $this->hole_id)->orderBy('DateAbBadi')->get();
//            }
//        } else {
//            // هیچ ریدایرکتی نکن. صبر کن تا کاربر انتخاب کند
//            $this->owners = collect();
//            $this->hole = null;
//        }
//    }
    public function mount()
    {
        $this->hole_id = request('hole_id');

        if ($this->hole_id) {

            $this->hole = Hole::find($this->hole_id);

            if ($this->hole) {

                $this->owners = Owner::where('hid', $this->hole_id)
                    ->orderBy('DateAbBadi')
                    ->get();

                // اضافه شود
                $this->emit('updateChart', $this->getChartData());
            }

        } else {

            // اضافه شود
            $firstHole = Hole::query()
                ->whereIn('id', auth()->user()->agent->getHoleIds())
                ->first();

            if ($firstHole) {

                $this->hid = $firstHole->id;
                $this->hole_id = $firstHole->id;
                $this->hole = $firstHole;

                $this->owners = Owner::where('hid', $firstHole->id)
                    ->orderBy('DateAbBadi')
                    ->get();

                // اضافه شود
                $this->emit('updateChart', $this->getChartData());

            } else {

                $this->owners = collect();
                $this->hole = null;
            }
        }
    }

    public function updatedHid($value)
    {

        if ($value && $value != 0) {
            $this->hole_id = $value;
            $this->hole = Hole::find($value);
            $this->owners = Owner::where('hid', $value)->orderBy('DateAbBadi')->get();


            $this->emit('updateChart', $this->getChartData());
        } else {
            $this->hole = null;
            $this->owners = collect();
            $this->emit('updateChart', ['labels' => [], 'data' => [], 'owners' => []]);
        }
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

    public function getChartData()
    {
        $labels = [];
        $data = [];
        $ownersData = [];

        foreach ($this->owners as $owner) {
            $labels[] = $owner->getFullNameAttribute() . ($owner->HourSum ? ' (' . $owner->HourSum . ' ساعت)' : ' (ساعت آبیاری ثبت نشده)');
            $data[] = $owner->HourSum;
            $ownersData[] = [
                'name' => $owner->getFullNameAttribute(),
                'startDate' => $owner->DateAbBadi ? verta($owner->DateAbBadi)->format('H:i Y/m/d') : '',
                'endDate' => $owner->DateAbBadi ? verta($owner->DateAbBadi)->addHours($owner->HourSum)->format('H:i Y/m/d') : '',
                'hours' => $owner->HourSum,
            ];
        }

        return [
            'labels' => $labels,
            'data' => $data,
            'owners' => $ownersData,
        ];
    }



   public function render()
    {
        $holes = Hole::query()
            ->whereIn('id', auth()->user()->agent->getHoleIds());



        return view('livewire.agent.show-chart-water-owners',[
            'holes' => $holes->get(),
        ])->layout('layouts.tailwind-agent');
    }
}
