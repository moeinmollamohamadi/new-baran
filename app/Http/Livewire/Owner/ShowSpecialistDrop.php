<?php

namespace App\Http\Livewire\Owner;

use App\Models\Owner;
use App\Models\Pest;
use App\Models\PestProduct;
use App\Models\PestReport;
use App\Models\Piece;
use App\Models\Product;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;

class ShowSpecialistDrop extends Component
{
    public $owners;
    public $pieces = [];
    protected $listeners = ['getNamePeice'];

    public function getNamePeice($id)
    {
        $pieces_owner = [];
        foreach ($this->owners as $owner)
            foreach ($owner->pieces as $piece)
                if ($piece->product_id == $id) {
                    array_push($pieces_owner, $piece->Name);
                }
        return $pieces_owner;

    }
    public function addOwnerReport($id,$piece)
    {
        $owner = Owner::query()->find(SessionManager::getOwnerId());
        $pest=Pest::query()->find($id);
        $product=Product::query()->find($piece['product_id']);
        $piece=Piece::query()->find($piece['id']);
        $lat=$piece->location->latitude;
        $lon=$piece->location->longitude;
        if ($owner && $pest && $piece && $product && $lat && $lon){
            $data=[
                'piece_id' => $piece->id,
                'owner_id' => $owner->id,
                'hole_id' => $piece->hole->id,
            ];

            $liked=\App\Models\PestReport::query()
                ->where('object_type','OWNER_REPORT_PIECE')
                ->where('pest_id',$pest->id)
                ->where('object_details',json_encode($data))
                ->first();

            if (!$liked)
                \Kavoshgaran\Services\PestService::addOwnerReportPiece($pest,$product,$owner,$piece,$lat,$lon,now());

        }


    }
    public function remOwnerReport($id)
    {
        PestReport::query()->find($id)->delete();

    }

    public function render()
    {


        $this->owners = auth()->user()->owners->load('hole');

        foreach ($this->owners as $owner)
            foreach ($owner->pieces as $piece)
                array_push($this->pieces, $piece->product_id);

//        $pests = PestProduct::query()->whereIn('product_id', $this->pieces)->get();

        $piece = Piece::query()->find(SessionManager::getPieceId());
        if ($piece)
        $pests=\Kavoshgaran\Services\PestService::getPossibilities($piece,now());
        else
            $pests =[];

        return view('livewire.owner.show-specialist-drop', [
                'pests' => $pests,
                'piece' => $piece,
                'owner' => Owner::query()->find(SessionManager::getOwnerId()),
            ]
        );
    }


}
