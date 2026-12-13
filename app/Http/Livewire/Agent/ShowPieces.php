<?php

namespace App\Http\Livewire\Agent;

use App\Models\Agenthole;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\Piece;
use App\Models\Product;
use App\Models\SoilType;
use Livewire\Component;
use Livewire\WithPagination;
use geoPHP;
use MatanYadaev\EloquentSpatial\Objects\MultiLineString;
use MatanYadaev\EloquentSpatial\Objects\PointCollection;
use MatanYadaev\EloquentSpatial\Objects\LineString;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Objects\Polygon;


class ShowPieces extends Component
{
    use WithPagination;

    public string $search = '';
    public $oid = null;
    public $hid = null;
    public $name = 'قطعه اتوماتیک';
    protected $queryString = ['page', 'hid', 'oid', 'search'];
    protected $listeners = ['storeKmz'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {}

    public function storeKmz(Owner $owner, array $pieces,$name='قطعه اتوماتیک')
    {
        $soil = SoilType::query()->first();
        $product = Product::first();
        foreach ($pieces as $i => $pieceData) {

            $piece = Piece::create([
                'Name' => $name,
                'owner_id' => $owner->id,
                'hole_id' => $owner->hid,
                'product_id' => $product->id,
                'tree_old' => 5,
                'area' => 0,

                'soil_type_id' => $soil['id'],
                'soil_name' => $soil['name'],
                'factor' => $soil['factor'],
                'soil_heatstroke_effect' => $soil['soil_heatstroke_effect'],
            ]);

            $points = [];

            foreach ($pieceData as $p) {
                $points[] = new Point($p[1], $p[0], $p[2]);
            }

            $lineString = new LineString($points);
            $polygon = new Polygon([$lineString]);

            $piece->field = $polygon;
            $piece->save();

            $polygon = geoPHP::load($polygon->toWkt(), 'wkt');
            $location = $polygon->centroid();

            $piece->location = new Point($location->getY(), $location->getX());
            $piece->save();
        }

        $this->redirect(route('nAdmin.pieces', ['oid' => $owner]));
    }

    public function delete(Piece $piece)
    {
        $piece->delete();
    }

    public function render()
    {
        $pieces = Piece::query()
//            ->valid()
            ->with(['hole', 'owner'])
            ->orderBy('id', 'desc');
        $hids = Agenthole::query()->where('agent_id', auth()->user()->agent->id)->pluck('hole_id');


        $holes = Hole::query()
            ->whereIn("id", $hids)
            ->orderBy('id', 'desc');


        if ($this->oid) $pieces->where('owner_id', $this->oid);
        if ($this->hid) $pieces->where('hole_id', $this->hid);
        if ($this->search) $pieces->where('Name', 'like', "%$this->search%");
        return view('livewire.agent.show-pieces', [

            'pieces' => $pieces->paginate(12),
            'holes' => $holes->get(),
        ]);
    }
}
