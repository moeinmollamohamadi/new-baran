<?php

namespace App\Http\Livewire\Api;

use App\Exports\Sheets\DeviceFullTempMaxMinSheet;
use App\Jobs\SendConfig;
use App\Models\Advice;
use App\Models\Agent;
use App\Models\Agenthole;
use App\Models\Agricul;
use App\Models\Agrihole;
use App\Models\CopmpanyHoles;
use App\Models\ForecastAgriculPublic;
use App\Models\ForecastAgriculTechnical;
use App\Models\Hole;
use App\Models\HoleTemp;
use App\Models\Owner;
use App\Models\Piece;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ShowDashboard extends Component
{


    public function render()
    {


        $holes = CopmpanyHoles::query()
            ->where('company_id', auth()->user()->api->id)
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->with(['hole'])
            ->get();


        $selectedHoles = CopmpanyHoles::query()
            ->where('company_id', auth()->user()->api->id)
            ->orderBy('created_at', 'desc')
            ->pluck('hole_id')->toArray();

        $pieces_area=Piece::query()->whereIn('hole_id', $selectedHoles)->sum('area');


        $count_owner=Owner::query()->whereIn('hid', $selectedHoles)->count();
        $count_agent=Agenthole::query()->whereIn('hole_id', $selectedHoles)->count();
        $count_agricul=Agrihole::query()->whereIn('hid', $selectedHoles)->count();


        $advices = Advice::query()
            ->whereDate('expire', '>=', date('Y-m-d'))
            ->whereDate('start', '<=', today())
            ->whereNotNull('agri_id')
            ->orderBy('id', 'desc')
            //privates
            ->whereIn('hole_id', $selectedHoles)
            ->where('is_accept', 1)
            ->get();

        $forecasts_t = ForecastAgriculTechnical::query()
            ->whereIn('hole_id', $selectedHoles)
            ->whereNotNull('accepted_at')
            ->whereDate('date', '=', today())
            ->orderBy('id', 'desc')
            ->get();

        $forecasts_p = ForecastAgriculPublic::query()
            ->whereIn('hole_id', $selectedHoles)
            ->whereNotNull('accepted_at')
            ->whereDate('date', '=', today())
            ->orderBy('id', 'desc')
            ->get();


        return view('livewire.api.show-dashboard', [
            'holes' => $holes,
            'advices' => $advices,
            'forecasts_t' => $forecasts_t,
            'forecasts_p' => $forecasts_p,
            'pieces_area' => $pieces_area,
            'count_owner' => $count_owner,
            'count_agent' => $count_agent,
            'count_agricul' => $count_agricul,
        ]);
    }
}
