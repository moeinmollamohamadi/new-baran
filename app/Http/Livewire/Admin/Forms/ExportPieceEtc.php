<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Exports\PieceEtcExport;
use App\Models\Piece;
use Hekmatinasser\Verta\Verta;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EtcExport;


class ExportPieceEtc extends Component
{

    public $piece;
    protected  $export;
    public $hole;
    public $data_etc;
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
        $this->year=\verta()->format('Y');
        $this->hole = $piece->owner->hole;
        $this->piece = $piece;

    }

    public function export()
    {
        $this->validate();

        $this->emitSelf('exported');

        $from = Verta::createJalaliDate($this->year, $this->month, 1)->datetime();
        $to = Verta::createJalaliDate($this->year, $this->month, 30)->datetime();
        $this->export=new PieceEtcExport($this->piece->id, $this->hole->id, $this->piece->area, $from, $to);
        $this->data_etc=$this->export->collection();

    }

    public function download()
    {


        $this->validate();
        $this->emitSelf('exported');
        $name = mb_substr($this->piece->Name, 0, 20) . "-$this->year-$this->month". '.xlsx';
        if (!$this->export){
            $from = Verta::createJalaliDate($this->year, $this->month, 1)->datetime();
            $to = Verta::createJalaliDate($this->year, $this->month, 30)->datetime();
            $this->export=new PieceEtcExport($this->piece->id, $this->hole->id, $this->piece->area, $from, $to);
        }

        return Excel::download($this->export, $name);
    }

    public function render()
    {
        return view('livewire.admin.forms.export-piece-etc');
    }
}
