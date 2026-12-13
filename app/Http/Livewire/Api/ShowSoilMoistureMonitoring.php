<?php
namespace App\Http\Livewire\Api;
use App\Jobs\SendConfig;
use App\Models\DevicesSoilmoisture;
use App\Models\Hole;
use Livewire\Component;
use Hekmatinasser\Verta\Verta;
use App\Models\Piece;
use Kavoshgaran\Session\SessionManager;
class ShowSoilMoistureMonitoring extends Component
{
    /**
     * دریافت همه سنسورهای رطوبت خاک
     */
//    public function render()
//    {
//        $soils = DevicesSoilmoisture::query()
//            ->whereNotNull('Lat')
//            ->whereNotNull('Lan')
//            ->orderBy('id', 'desc')
//            ->get();
//
//        return view(
//            'livewire.api.show-soil-moisture-monitoring',
//            [
//                'soils' => $soils,
//            ]
//        )->layout('layouts.tailwind-api');
//    }
    public function render()
    {
        $ownerId = SessionManager::getOwnerId();

        $pieceIds = Piece::query()
            ->where('owner_id', $ownerId)
            ->select('id');

        $soils = DevicesSoilmoisture::query()
            ->whereIn('piece_id', $pieceIds)
            ->whereNotNull('Lat')
            ->whereNotNull('Lan')
            ->orderBy('id', 'desc')
            ->get();

        return view(
            'livewire.api.show-soil-moisture-monitoring',
            ['soils' => $soils]
        )->layout('layouts.tailwind-api');
    }
    /**
     * بروزرسانی اطلاعات سنسور انتخاب‌شده
     */
    public function refreshSoil($soilId)
    {
        $soil = DevicesSoilmoisture::query()->findOrFail($soilId);

        $soilmoisture = $soil->GetLastSoilmOisture();

        if (!$soilmoisture) {
            session()->flash(
                'soil_error',
                'اطلاعاتی برای این سنسور دریافت نشد.'
            );

            return;
        }

        session()->flash(
            'soil_success',
            'اطلاعات سنسور بررسی شد.'
        );
    }
}
