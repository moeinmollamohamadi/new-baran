<?php

namespace App\Http\Livewire\Agricul;

use App\Models\Agrihole;
use App\Models\DropHole;
use App\Models\Hole;
use App\Models\Pest;
use App\Models\PestReport;
use App\Models\Piece;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowDrops extends Component
{
    use WithPagination;

    public string $search = '';
    public $hid = '';
    public $piece_id = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->hid = request('hid');
    }

    public function delete(DropHole $drop)
    {
        $drop->delete();
    }
    public function addAgriculReport($id,$piece)
    {
        $agricul=auth()->user()->agricul;
        $pest=Pest::query()->find($id);
        $product=Product::query()->find($piece['product_id']);
        $piece=Piece::query()->find($piece['id']);
        $lat=$piece->location->latitude;
        $lon=$piece->location->longitude;
        if ($agricul && $pest && $piece && $product && $lat && $lon){
            $data=[
                'piece_id' => $piece->id,
                'agricul_id' => $agricul->id,
                'hole_id' => $piece->hole->id,
            ];

            $liked=\App\Models\PestReport::query()
                ->where('object_type','AGRICUL_REPORT_PIECE')
                ->where('pest_id',$pest->id)
                ->where('object_details',json_encode($data))
                ->first();

            if (!$liked)
            \Kavoshgaran\Services\PestService::addAgriculReportPiece($pest,$product,$agricul,$piece,$lat,$lon,now());

        }


    }
    public function remAgriculReport($id)
    {
        PestReport::query()->find($id)->delete();

    }

    public function render()
    {


        $hids = Agrihole::query()->where('agid', auth()->user()->agricul->id)->pluck('hid');

        $select_pieces = Piece::query()
            ->whereIn("hole_id", $hids)
            ->orderBy('id', 'desc');

        $pieces = Piece::query()
            ->whereIn("hole_id", $hids)
            ->orderBy('id', 'desc');


        if ($this->hid) {
            $pieces->where('hole_id', $this->hid);
            $select_pieces->where('hole_id', $this->hid);
        }else{
            $select_pieces = Piece::query()
                ->whereIn("hole_id", $hids)
                ->orderBy('id', 'desc');

            $pieces = Piece::query()
                ->whereIn("hole_id", $hids)
                ->orderBy('id', 'desc');

        };
        if ($this->piece_id) $pieces->where('id', $this->piece_id);


        return view('livewire.agricul.show-drops', [

            'pieces' =>$pieces->get(),
            'select_pieces' =>$select_pieces->get(),
            'agricul'=>auth()->user()->agricul,
            'holes'=>Hole::query()->whereIn("id", $hids)->orderBy('id', 'desc')->get(),
        ]);

    }
}
