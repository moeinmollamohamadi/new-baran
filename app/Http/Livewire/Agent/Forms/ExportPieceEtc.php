<?php

namespace App\Http\Livewire\Agent\Forms;

use App\Exports\PieceEtcExport;
use App\Models\Piece;
use Hekmatinasser\Verta\Verta;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ExportPieceEtc extends Component
{
    public $piece;
    public $hole;
    public $year = 1399;
    public $month = 1;

    protected $listeners = [

    ];

    protected $rules = [
        'month' => 'required|integer',
        'year' => 'required|integer',
    ];

    public function mount(Piece $piece)
    {
        $this->hole = $piece->owner->hole;
        $this->piece = $piece;
    }

    public function export()
    {
        $this->validate();

        $this->emitSelf('exported');

        $from = Verta::createJalaliDate($this->year, $this->month, 1)->datetime();
        $to = Verta::createJalaliDate($this->year, $this->month, 30)->datetime();

        $name = mb_substr($this->piece->Name, 0, 15) . "-$this->year-$this->month";
        return Excel::download(new PieceEtcExport($this->piece->id, $this->hole->id, $this->piece->area, $from, $to), $name . '.xlsx');
    }

    public function render()
    {
        return view('livewire.agent.forms.export-piece-etc');
    }
}
