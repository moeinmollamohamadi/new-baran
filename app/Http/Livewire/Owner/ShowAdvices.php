<?php

namespace App\Http\Livewire\Owner;

use App\Models\Advice;
use App\Models\AdviceOwnerAccept;
use App\Models\ForecastAgriculPublic;
use App\Models\ForecastAgriculTechnical;
use App\Models\ForecastPublicOwnerAccept;
use App\Models\ForecastTechnicalOwnerAccept;
use App\Models\Hole;
use Carbon\Carbon;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Livewire\WithPagination;

class ShowAdvices extends Component
{

    use WithPagination;

    protected $listeners = ['like_forecast_technical', 'Dis_like_forecast_technical', 'Delete_like_forecast_technical', 'like_forecast_public', 'Dis_like_forecast_public', 'Dis_like_advice', 'like_advice', 'Delete_like_advice', 'Delete_like_forecast_public'];

    public function like_forecast_technical(ForecastAgriculTechnical $id)
    {
        $ad = ForecastTechnicalOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('forecast_t_id', $id->id)->first();
        if (isset($ad)) {
            $ad->like = 1;
            $ad->save();
        } else {
            ForecastTechnicalOwnerAccept::create([
                'owner_id' => SessionManager::getOwnerId(),
                'forecast_t_id' => $id->id,
                'like' => 1,
                'Created_at' => now(),
                'Updated_at' => now(),

            ]);
        }
    }

    public function Dis_like_forecast_technical(ForecastAgriculTechnical $id)
    {
        $ad = ForecastTechnicalOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('forecast_t_id', $id->id)->first();
        if (isset($ad)) {
            $ad->like = 0;
            $ad->save();
        } else {
            ForecastTechnicalOwnerAccept::create([
                'owner_id' => SessionManager::getOwnerId(),
                'forecast_t_id' => $id->id,
                'like' => 0,
                'Created_at' => now(),
                'Updated_at' => now(),

            ]);
        }

    }

    public function Delete_like_forecast_technical(ForecastAgriculTechnical $id)
    {
        ForecastTechnicalOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('forecast_t_id', $id->id)->delete();
    }


    public function like_forecast_public(ForecastAgriculPublic $id)
    {
        $ad = ForecastPublicOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('forecast_p_id', $id->id)->first();
        if (isset($ad)) {
            $ad->like = 1;
            $ad->save();
        } else {
            ForecastPublicOwnerAccept::query()->create([
                'owner_id' => SessionManager::getOwnerId(),
                'forecast_p_id' => $id->id,
                'like' => 1,
                'Created_at' => now(),
                'Updated_at' => now(),

            ]);
        }
    }

    public function Dis_like_forecast_public(ForecastAgriculPublic $id)
    {

        $ad = ForecastPublicOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('forecast_p_id', $id->id)->first();
        if (isset($ad)) {
            $ad->like = 0;
            $ad->save();
        } else {
            ForecastPublicOwnerAccept::query()->create([
                'owner_id' => SessionManager::getOwnerId(),
                'forecast_p_id' => $id->id,
                'like' => 0,
                'Created_at' => now(),
                'Updated_at' => now(),

            ]);
        }

    }

    public function Delete_like_forecast_public(ForecastAgriculPublic $id)
    {
        ForecastPublicOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('forecast_p_id', $id->id)->delete();
    }


    public function like_advice(Advice $id)
    {
        $ad = AdviceOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('advice_id', $id->id)->first();
        if (isset($ad)) {
            $ad->like = 1;
            $ad->save();
        } else {
            AdviceOwnerAccept::query()->create([
                'owner_id' => SessionManager::getOwnerId(),
                'advice_id' => $id->id,
                'like' => 1,
                'Created_at' => now(),
                'Updated_at' => now(),

            ]);
        }
    }

    public function Dis_like_advice(Advice $id)
    {
        $ad = AdviceOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('advice_id', $id->id)->first();
        if (isset($ad)) {
            $ad->like = 0;
            $ad->save();
        } else {
            AdviceOwnerAccept::query()->create([
                'owner_id' => SessionManager::getOwnerId(),
                'advice_id' => $id->id,
                'like' => 0,
                'Created_at' => now(),
                'Updated_at' => now(),

            ]);
        }

    }

    public function Delete_like_advice(Advice $id)
    {
        $ad = AdviceOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('advice_id', $id->id)->delete();

    }


    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function render()
    {

        $selectedHole = Hole::query()->find(SessionManager::getHoleId());

        //=============== end hole available advices ===================//
        $advices = Advice::query()
//            ->whereDate('expire', '>=', date('Y-m-d'))
//            ->whereDate('start', '<=', today())
//            ->wheredate('created_at', '>=', new Carbon('last month'))
            ->orderBy('id', 'desc')
            //privates
            ->where('hole_id', $selectedHole->id)
            ->where('is_accept', 1)
            //publics
            ->orWhere(function ($query) {
                $query
                    ->where('hole_id', null)
                    ->where('City', $this->HoleAtribPrint()['City'])
                    ->where('Ostan', $this->HoleAtribPrint()['Ostan'])
                    ->whereDate('expire', '>=', date('Y-m-d'))
                    ->whereDate('start', '<=', today())
                    ->wheredate('created_at', '>=', new Carbon('last month'))
                    ->orderBy('id', 'desc');
            })
            ->get();
        //=============== end hole available advices ===================//

        $forecastsPublic = ForecastAgriculPublic::query()
            ->with('hole')
            ->where("hole_id", $selectedHole->id)
            ->whereNotNull("accepted_at")
            ->whereDate('date', '>=', today())
            ->orderBy('id', 'desc')
            ->get();

        $forecastsTechnical = ForecastAgriculTechnical::query()
            ->with('hole')
            ->where("hole_id", $selectedHole->id)
            ->whereNotNull("accepted_at")
            ->whereDate('date', '>=', today())
            ->orderBy('id', 'desc')
            ->get();


        return view('livewire.owner.show-advices', [
            'advices' => $advices,
            'forecastsTechnical' => $forecastsTechnical,
            'forecastsPublic' => $forecastsPublic,
        ]);

    }

    public function HoleAtribPrint()
    {
        return $HoleAtribs = Hole::query()->where('id', SessionManager::getHoleId())->first()->toArray();
    }
}

