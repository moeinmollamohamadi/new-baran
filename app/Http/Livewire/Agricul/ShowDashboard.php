<?php

namespace App\Http\Livewire\Agricul;

use App\Jobs\SendConfig;
use App\Models\Advice;
use App\Models\Agrihole;
use App\Models\ForecastAgriculPublic;
use App\Models\ForecastAgriculTechnical;
use App\Models\Hole;
use App\Models\OnlineLearning;
use App\Repository\TempRepository;
use Illuminate\Support\Facades\Cache;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use function auth;

class ShowDashboard extends Component
{
    public $advice_accept = '';
    public $advice_wait = '';
    public $advice_refused = '';

    public $learnings_accept = '';
    public $learnings_wait = '';
    public $learnings_refused = '';

    public $pforecasts_accept = '';
    public $pforecasts_wait = '';
    public $pforecasts_refused = '';

    public $tforecasts_accept = '';
    public $tforecasts_wait = '';
    public $tforecasts_refused = '';
    public $now_update = '';


    public function refresh(Hole $hole)
    {
        if (verta($hole->updated_at)->diffMinutes() <= 5) {
            $this->now_update = 'به تازگی بروزرسانی شده . بعدا تلاش کنید';
            return;
        }

        $this->sendCommand('st1?-sf', $hole);
        $this->now_update = 'درحال بروز رسانی';
        $this->emit('refresh_sent-' . $hole->id);
    }

    private function sendCommand($command, $hole)
    {
        SendConfig::dispatch($hole->HoleMobile, $command, $hole->id, 'new', auth()->id());
    }

    public function render()
    {



        $hids = Agrihole::query()->where('agid', auth()->user()->agricul->id)->pluck('hid');

        $holes = Hole::query()
            ->whereIn("id", $hids)
            ->orderBy('updated_at', 'desc')->take(5);

        $value = Cache::remember('agricul_dashboard' . auth()->user()->agricul->id, 86400, function () {


            /////count advices
            $this->advice_accept = Advice::query()
                ->where("agri_id", auth()->user()->agricul->id)
                ->where("is_accept", 1)
                /*->whereDate('expire', '>=', today())*/
                ->count();

            $this->advice_wait = Advice::query()
                ->where("agri_id", auth()->user()->agricul->id)
                ->where("is_accept", 0)
                ->where("is_refused", 0)
                /*->whereDate('expire', '>=', today())*/
                ->count();

            $this->advice_refused = Advice::query()
                ->where("agri_id", auth()->user()->agricul->id)
                ->where("is_refused", 1)
                /*                ->whereDate('expire', '>=', today())*/
                ->count();

            /////count onlineLearnings
            $this->learnings_accept = OnlineLearning::query()
                ->where("agricul_id", auth()->user()->agricul->id)
                ->whereNotNull("accepted_at")
                ->count();

            $this->learnings_refused = OnlineLearning::query()
                ->where("agricul_id", auth()->user()->agricul->id)
                ->whereNotNull("rejected_at")
                ->count();

            $this->learnings_wait = OnlineLearning::query()
                ->where("agricul_id", auth()->user()->agricul->id)
                ->whereNull("accepted_at")
                ->whereNull("rejected_at")
                ->count();

            /////count public forecasts
            $this->pforecasts_accept = ForecastAgriculPublic::query()
                ->with('hole')
                ->where("agricul_id", auth()->user()->agricul->id)
                /*                ->whereDate('date', '>=', today())*/
                ->whereNotNull("accepted_at")
                ->count();

            $this->pforecasts_refused = ForecastAgriculPublic::query()
                ->with('hole')
                ->where("agricul_id", auth()->user()->agricul->id)
                /*                ->whereDate('date', '>=', today())*/
                ->whereNotNull("rejected_at")
                ->count();

            $this->pforecasts_wait = ForecastAgriculPublic::query()
                ->with('hole')
                ->where("agricul_id", auth()->user()->agricul->id)
                /*                ->whereDate('date', '>=', today())*/
                ->whereNull("accepted_at")
                ->whereNull("rejected_at")
                ->count();


            /////count technical forecasts
            $this->tforecasts_accept = ForecastAgriculTechnical::query()
                ->with('hole')
                ->where("agricul_id", auth()->user()->agricul->id)
                ->whereDate('date', '>=', today())
                ->whereNotNull("accepted_at")
                ->count();

            $this->tforecasts_refused = ForecastAgriculTechnical::query()
                ->with('hole')
                ->where("agricul_id", auth()->user()->agricul->id)
                ->whereDate('date', '>=', today())
                ->whereNotNull("rejected_at")
                ->count();

            $this->tforecasts_wait = ForecastAgriculTechnical::query()
                ->with('hole')
                ->where("agricul_id", auth()->user()->agricul->id)
                ->whereDate('date', '>=', today())
                ->whereNull("accepted_at")
                ->whereNull("rejected_at")
                ->count();

            return
                [
                    'tforecasts_wait' => $this->tforecasts_wait,
                    'tforecasts_refused' => $this->tforecasts_refused,
                    'tforecasts_accept' => $this->tforecasts_accept,

                    'pforecasts_wait' => $this->pforecasts_wait,
                    'pforecasts_refused' => $this->pforecasts_refused,
                    'pforecasts_accept' => $this->pforecasts_accept,

                    'learnings_accept' => $this->learnings_accept,
                    'learnings_refused' => $this->learnings_refused,
                    'learnings_wait' => $this->learnings_wait,

                    'advice_accept' => $this->advice_accept,
                    'advice_wait' => $this->advice_wait,
                    'advice_refused' => $this->advice_refused,
                ];

        });

        if ($value) {
            $this->tforecasts_wait = $value['tforecasts_wait'];
            $this->tforecasts_refused = $value['tforecasts_refused'];
            $this->tforecasts_accept = $value['tforecasts_accept'];

            $this->pforecasts_wait = $value['pforecasts_wait'];
            $this->pforecasts_refused = $value['pforecasts_refused'];
            $this->pforecasts_accept = $value['pforecasts_accept'];

            $this->learnings_accept = $value['learnings_accept'];
            $this->learnings_refused = $value['learnings_refused'];
            $this->learnings_wait = $value['learnings_wait'];

            $this->advice_accept = $value['advice_accept'];
            $this->advice_wait = $value['advice_wait'];
            $this->advice_refused = $value['advice_refused'];
        }


        $hids = Agrihole::query()->where('agid', auth()->user()->agricul->id)->pluck('hid');

        /*        $pieces = Piece::query()
                    ->whereIn("hole_id", $hids)
                    ->get();*/


        /*        $selectedHole = Hole::query()->find(2100);
                $selectedPiece =Piece::query()->find(3);

                $mapPieces = Map::getPiecePoints($selectedHole, LoginManager::get_agriculture(), $selectedPiece);*/


        return view('livewire.agricul.show-dashboard', [
            'holes' => $holes->get(),




            /*            'pieces_points' => $mapPieces ?? [],*/
        ]);
    }

    public function withdraw()
    {
        auth()->user()->withdraw();
        $this->emitSelf('withdraw');
    }
}
