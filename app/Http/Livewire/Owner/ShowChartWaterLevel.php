<?php

namespace App\Http\Livewire\Owner;

use App\Models\DataDeviceWaterLevel;
use App\Models\DevicesWaterLevel;
use Livewire\Component;
use Carbon\Carbon;


class ShowChartWaterLevel extends Component
{

    public $water_level_id;

    public $chartData = [];

    public $selectedDate;


    protected $queryString = [
        'water_level_id'
    ];



    public function mount()
    {

        $device = DevicesWaterLevel::findOrFail($this->water_level_id);



        // گرفتن آخرین تاریخ ثبت شده دستگاه

        $lastDate = DataDeviceWaterLevel::where('device_id', $device->id)

            ->latest('created_at')

            ->value('created_at');



        if ($lastDate) {


            $this->selectedDate = Carbon::parse($lastDate)

                ->format('Y-m-d');


        } else {


            $this->selectedDate = now()

                ->format('Y-m-d');

        }



        $this->loadChart();

    }


    // وقتی تاریخ از datepicker تغییر کرد

    public function updatedSelectedDate($value)
    {
        $this->selectedDate = $value;

        $this->loadChart();

        $this->dispatchBrowserEvent('chartUpdated',[
            'data'=>$this->chartData
        ]);
    }


    public function loadChart()
    {
        $device = DevicesWaterLevel::findOrFail($this->water_level_id);


        $data = DataDeviceWaterLevel::query()

            ->where('device_id', $device->id)

            ->whereBetween('created_at',[
                $this->selectedDate.' 00:00:00',
                $this->selectedDate.' 23:59:59'
            ])

            ->selectRaw('HOUR(created_at) as hour, MAX(height) as height')

            ->groupBy('hour')

            ->orderBy('hour')

            ->get()
            ->keyBy('hour');



        $this->chartData = [];


        // ساخت 24 ساعت کامل
        for ($i = 0; $i < 24; $i++) {


            if(isset($data[$i])) {


                $level = $device->depth > 0

                    ? round(($data[$i]->height / $device->depth) * 100)

                    : 0;


            } else {


                $level = 0;


            }



            $this->chartData[] = [

                'time' => str_pad($i,2,'0',STR_PAD_LEFT).':00',

                'level' => $level

            ];

        }



        $this->dispatchBrowserEvent('chartUpdated',[

            'data'=>$this->chartData

        ]);

    }

    public function render()
    {

        return view('livewire.owner.show-chart-water-level',[

            'chartData'=>$this->chartData

        ])

            ->layout('layouts.tailwind-owner');

    }


}