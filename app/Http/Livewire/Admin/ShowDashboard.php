<?php

namespace App\Http\Livewire\Admin;

use App\CodeBase\Repositories\Charge\Kavenegar;
use App\CodeBase\Repositories\Charge\MeliPayamak;
use App\Models\Admin;
use App\Models\Advice;
use App\Models\Agent;
use App\Models\Agricul;
use App\Models\Device;
use App\Models\DeviceAlert;
use App\Models\ForecastAgriculPublic;
use App\Models\ForecastAgriculTechnical;
use App\Models\Hole;
use App\Models\ListRequest;
use App\Models\Owner;
use App\Models\Piece;
use App\Models\TaskUser;
use App\Models\TaskScheduleUser;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class ShowDashboard extends Component
{
    public function render()
    {
//        TaskUser::query()
//            ->orderBy('id')
//            ->limit(30000)
//            ->delete();
        $data = Cache::remember('admin_dashboard_data_cache_457', 60 * 5, function () {

            $count_alerts = DeviceAlert::query()->where('isSeen', 0)->count();
            $count_requests = ListRequest::query()->where('is_anwsered', 0)->count();
            $count_advices = Advice::query()->where('is_accept', 0)->where('is_refused', 0)->count();
            $count_technical_forecasts = ForecastAgriculTechnical::query()->where('accepted_at', null)->count();
            $count_public_forecasts = ForecastAgriculPublic::query()->where('accepted_at', null)->count();

            $melly_charge = MeliPayamak::getCharge();
            $kave_charge = Kavenegar::getCharge();

            $count_owners = Owner::query()->count();
            $count_holes = Hole::query()->count();
            $count_devices = Device::query()->count();
            $count_agents = Agent::query()->count();
            $count_agricultures = Agricul::query()->count();
            $count_admins = Admin::query()->count();
            $pieces_area=Piece::query()->sum('area');


            return [

                'count_alerts' => $count_alerts,
                'pieces_area' => $pieces_area,
                'count_requests' => $count_requests,
                'count_advices' => $count_advices,
                'count_technical_forecasts' => $count_technical_forecasts,
                'count_public_forecasts' => $count_public_forecasts,
                'melly_charge' => $melly_charge,
                'kave_charge' => $kave_charge,
                'count_owners' => $count_owners,
                'count_holes' => $count_holes,
                'count_devices' => $count_devices,
                'count_agents' => $count_agents,
                'count_agricultures' => $count_agricultures,
                'count_admins' => $count_admins,
            ];
        });

        $devices = Device::query();
        return view('livewire.admin.show-dashboard',
            $data,
            [
                'devices' => $devices->get(),
            ]
        )
            ->layout('layouts.tailwind-admin');

    }
}
