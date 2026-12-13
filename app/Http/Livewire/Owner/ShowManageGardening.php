<?php

namespace App\Http\Livewire\Owner;

use Livewire\Component;
use App\Models\Piece;
use App\Models\Owner;
use App\Models\ab_histoty;
use App\Models\AbPieces;
use App\Models\DropHole;
use App\Models\DropPublic;
use App\CodeBase\Repositories\Giah\DailyAverageETC;
use Kavoshgaran\Services\WaterNeedRepository;
use Kavoshgaran\Session\SessionManager;
use Hekmatinasser\Verta\Verta;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class ShowManageGardening extends Component
{
    public $piece;
    public $hole;
    public $owner;

    public function mount()
    {
        $this->owner = Owner::query()->find(SessionManager::getOwnerId());
        $this->hole = \App\Models\Hole::query()->find(SessionManager::getHoleId());
        $this->piece = Piece::query()->find(SessionManager::getPieceId());
    }

    public function render()
    {
        // دریافت آخرین دوتا آبیاری (قبلی و بعدی)
        $abs = [];
        $ow = $this->owner->toArray();
        $ab = [
            'DateAb' => $this->piece->last_ab_at ?? null,
            'sumAb'  => $this->piece->last_ab_sum ?? 0,
        ];
        $abs[] = $ab;
        $ab2 = [
            'DateAb' => $ow['DateAbBadi'] ?? null,
            'sumAb'  => $this->piece->last_ab_sum ?? 0,
        ];
        $abs[] = $ab2;

        // محاسبه تبخیر تجمعی
        $tabkhir = 0;
        $tabkhirValues = [];
        try {
            if ($ab['DateAb']) {
                $startDate = Carbon::parse($ab['DateAb']);
                if ($startDate->diffInDays(Carbon::now()) < 70) {
                    $iteration = 0;
                    $timeLimitInSeconds = 35;
                    $startTime = microtime(true);

                    while ($startDate->isPast() && $iteration < 10) {
                        if ((microtime(true) - $startTime) > $timeLimitInSeconds) {
                            break;
                        }
                        $endDate = $startDate->copy()->addDays(5);
                        for ($date = $startDate->copy(); $date->lessThan($endDate) && $date->isPast(); $date->addDay()) {
                            $daily = DailyAverageETC::etc(
                                $this->piece->id,
                                $this->piece->owner->hid,
                                $date->format('Y-m-d')
                            );
                            $tabkhir += round($daily, 2);
                            if ($tabkhir >= $ab['sumAb']) {
                                $tabkhir = $ab['sumAb'];
                                break 2;
                            }
                        }
                        $tabkhirValues[$endDate->format('Y-m-d')] = round($tabkhir, 1);
                        $startDate->addDays(5);
                        $iteration++;
                    }
                } else {
                    $tabkhirValues[] = $ab['sumAb'];
                }
                if ($tabkhir > $ab['sumAb']) {
                    $tabkhir = $ab['sumAb'];
                }
            }
        } catch (Exception $e) {
            $tabkhir = "خطا در محاسبه";
        }

        // نیاز آبی
        try {
            $water_need = WaterNeedRepository::niazText($this->piece, date('Y-m-d'));
        } catch (Exception $e) {
            $water_need = "خطا در محاسبه";
        }

        // محاسبات فاصله‌زمان نسبت به آبیاری قبلی و بعدی
        $DateAbGhabli = isset($ab['DateAb']) ? Verta::instance(Carbon::parse($ab['DateAb']))->diffDays(Verta::now()) : null;
        $remain = isset($ab2['DateAb']) ? Verta::instance(Carbon::parse($ab2['DateAb']))->diffDays(Verta::now()) : null;

        return view('livewire.owner.show-manage-gardening', [
            'abs' => $abs,
            'tabkhir' => $tabkhir,
            'tabkhirValues' => $tabkhirValues,
            'water_need' => $water_need,
            'DateAbGhabli' => $DateAbGhabli,
            'remain' => $remain,
            'piece' => $this->piece,
            'hole' => $this->hole,
            'owner' => $this->owner,
        ])->layout('layouts.tailwind-owner');
    }
}
