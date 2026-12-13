<?php

namespace App\Http\Livewire\Owner;

use App\Models\Piece;
use App\Repository\TempRepository;
use Hekmatinasser\Verta\Verta;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;

class ShowReport extends Component
{
    public $year;

    public function mount()
    {

        $this->year = request('year', Verta::instance()->year);


    }

    public function updatedyear($year)
    {
        $this->redirectRoute('nOwner.report', ['year' => $year]);
    }

    public function render()
    {
        $piece = Piece::query()
            ->valid()
            ->where('id', SessionManager::getPieceId())
            ->with(['owner', 'product'])
            ->first();

        return view('livewire.owner.show-report',
            [
                'piece' => $piece,
                'sum_high_temp' => TempRepository::sumHighTempEmsalInTimeString(SessionManager::getHoleId()),
                'sum_under_zero' => TempRepository::sumTempZirSefrTimeString(SessionManager::getHoleId()),
                'sum_zero_to_7' => TempRepository::sumNiazSarmaieTempInTimeString(SessionManager::getHoleId()),
            ]
        );
    }
}
