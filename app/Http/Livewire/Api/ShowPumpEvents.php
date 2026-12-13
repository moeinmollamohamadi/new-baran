<?php

namespace App\Http\Livewire\Api;

use App\Models\DataControlPump;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use App\Models\HoleStatus;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowPumpEvents extends Component
{
    use WithPagination;

    public string $search = '';
    public $hid;
    protected $queryString = ['page', 'hid', 'search'];

    public function updatingHid()
    {
        $this->resetPage();
    }


    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {


        $this->hid = request('hid', 0);

    }

    public function render()
    {
        $holes_agent = auth()->user()->agent->getHoleIds();

        $holes = Hole::query()->whereIn('id', auth()->user()->agent->getHoleIds());


        $control_pumps_id=DevicesControlPump::query()->whereIn("hole_id", $holes_agent);


        if ($this->hid) {
            $control_pumps_id->where('hole_id', $this->hid);
        }



        $logs = DataControlPump::query()
            ->whereIn('pump_id', $control_pumps_id->pluck('id'))
            ->whereIn('status', [0, 1])   // فقط صفر و یک
            ->orderBy('created_at', 'desc')
        ;


//        $logs = HoleStatus::query()
//            ->whereIn('hid', $holes_agent)
//            ->orWhereIn('pump_id',$control_pumps)
//            ->orderBy('created_at', 'desc')
//        ;


        return view('livewire.api.show-pump-events', [
        'logs' => $logs->paginate(500),
            'holes' => $holes->get(),
        ])->layout('layouts.tailwind-api');
    }
}
