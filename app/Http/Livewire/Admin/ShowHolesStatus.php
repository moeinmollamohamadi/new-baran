<?php

namespace App\Http\Livewire\Admin;

use App\Exports\DeviceFullExport;
use App\Exports\Sheets\DeviceFullHumiditySheet;
use App\Exports\Sheets\DeviceFullTempMaxMinSheet;
use App\Exports\Sheets\DeviceFullTempSheet;
use App\Exports\Sheets\DeviceFullWindSheet;
use App\Models\Hole;
use App\Models\Township;
use Illuminate\Support\Facades\Date;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class ShowHolesStatus extends Component
{
    use WithPagination;

    public string $search = '';
    public string $state = '';
    public string $township = '';
    public $townships ;
    public $name_township ;
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingState()
    {
        $this->township=0;
        $this->name_township='همه';
    }

    public function mount()
    {


    }
    public function ActiveApi(Hole $hole)
    {

        $hole->get_api = $hole->get_api == 1 ? 0 : 1;
        $hole->save();

        $status = $hole->get_api == 1 ? 'فعال' : 'غیرفعال';

        session()->flash(
            'api_status',
            "دریافت خودکار اطلاعات برای ایستگاه {$hole->Name} {$status} شد."
        );
    }


    public function toggleActivation(Hole $hole)
    {
        $hole->toggleActivation();
    }




    public function render()
    {

        $holes = Hole::query()
            ->orderBy('id','desc')
            ->where('HasDevice', 1)
            ->where('is_active', 1)
            ->where(function ($query) {
                $query

                    ->where('Name', 'like', "%$this->search%")
                    ->orWhere('Number_Sahrayi', 'like', "%$this->search%")
                    ->orWhere('HoleMobile', 'like', "%$this->search%")
                    ->orWhere('id', 'like', "%$this->search%");
            });




        if ( $this->state ) {
            $this->townships= \App\Models\Township::query()->where('state', $this->state)->get();

            $t = Township::query()
                ->where('state', $this->state)
                ->pluck('id');

            $holes->whereIn('township_id', $t);
        }

        if ( $this->state && $this->township)  {
            $this->name_township=\App\Models\Township::query()->find($this->township)->name;

            $holes->where('township_id', $this->township);
        }
        $date=date('Y-m-d');
        $list_holes=$holes->pluck('id')->toArray();
        $holeTemps = \App\Models\HoleTemp::query()
            ->whereIn('hid', $list_holes)
            ->whereDate('Date',$date )
            ->orderby('id','desc')
            ->get();


        $holeWinds = \App\Models\HoleWind::query()
            ->whereIn('hid', $list_holes)
            ->whereDate('Date', $date)
            ->orderby('id','desc')
            ->get();

        $holeRotobats = \App\Models\HoleRotobat::query()
            ->whereIn('hid',$list_holes )
            ->whereDate('Date', $date)
            ->orderby('id','desc')
            ->get();

        return view('livewire.admin.show-holes-status', [

            'holes' => $holes->get(),
            'holeTemps' => $holeTemps,
            'holeWinds' => $holeWinds,
            'holeRotobats' => $holeRotobats,
        ])->layout('layouts.tailwind-admin');
    }
}
