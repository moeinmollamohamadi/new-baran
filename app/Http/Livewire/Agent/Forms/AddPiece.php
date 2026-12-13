<?php

namespace App\Http\Livewire\Agent\Forms;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\Owner;
use App\Models\Piece;
use App\Models\Product;
use App\Models\SoilType;
use Livewire\Component;
use geoPHP;

use MatanYadaev\EloquentSpatial\Objects\MultiLineString;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Objects\PointCollection;
use MatanYadaev\EloquentSpatial\Objects\LineString;
use MatanYadaev\EloquentSpatial\Objects\Polygon;


class AddPiece extends Component
{
    public $owner;
    public $polygon;
    public $area;
    public $tree_old;
    public $product_id;
    public $name;
    public $soil;

    public $hole;

    protected $listeners = [
        'areaUpdated',
        'polygonUpdated',
        'productSelected',
    ];

    protected $rules = [
        'area' => 'required',
        'product_id' => 'required',
        'soil' => 'required',
        'name' => 'required|min:3',
        'tree_old' => 'required|integer',
        'polygon' => 'required|array',
    ];

    public function mount(Owner $owner)
    {
        $this->owner = $owner;
        $this->hole = $owner->hole;
        $this->product_id = Product::first()->id;
        $this->polygon = [];
        $this->area = "0";
        $this->tree_old = 5;
        $pc = $owner->pieces()->count();
        $this->name = "قطعه $pc";

        $this->soil = SoilType::query()->value('id');
    }

    public function getProductTitleProperty()
    {
        return Product::query()->find($this->product_id)['full_name'] ?? '';
    }

    public function areaUpdated($area)
    {
        $this->area = $area;
    }

    public function polygonUpdated($polygon)
    {
        $this->polygon = $polygon;
        $this->emit('polygonStored', $polygon);
    }

    public function updatedPolygon($value)
    {
        $this->emit('polygonStored', $this->polygon);
    }

    public function productSelected($pro)
    {
        $this->product_id = $pro;
    }

    public function updated()
    {
        $this->validate();
    }


    public function addPoint()
    {
        sscanf($this->owner->hole->Zone, "%d%s", $ZoneNumber, $ZoneLetter);

        $this->polygon[] = [

            'zone' => $ZoneNumber,
            'band' => $ZoneLetter,
            'x' => $this->owner->hole->GpsX + random_int(-100, 100),
            'y' => $this->owner->hole->GpsY + random_int(-100, 100),
        ];

        $this->emit('polygonStored', $this->polygon);
    }

    public function store()
    {
        $this->validate();

        if (count($this->polygon) >= 2) {

            $soil = SoilType::query()->find($this->soil);

            $piece = Piece::create([

                'Name' => $this->name,
                'owner_id' => $this->owner->id,
                'hole_id' => $this->owner->hid,
                'product_id' => $this->product_id,
                'tree_old' => $this->tree_old,
                'area' => $this->area,

                'soil_type_id' => $soil['id'],
                'soil_name' => $soil['name'],
                'factor' => $soil['factor'],
                'soil_heatstroke_effect' => $soil['soil_heatstroke_effect'],
            ]);

            $lineString = [];

            foreach ($this->polygon as $p) {

                $point = UTMtoLLConverter::convert($p['x'], $p['y'], $p['zone'], $p['band']);
                $lineString[] = new Point($point->getLat(), $point->getLong());
            }

            $lineString[] = $lineString[0];

            $polygon = new Polygon([new LineString($lineString)]);

            $piece->field = $polygon;
            $piece->save();

            $polygon = geoPHP::load($polygon->toWkt(), 'wkt');
            $location = $polygon->centroid();

            $piece->location = new Point($location->getY(), $location->getX());
            $piece->save();

            $this->redirect(route('nAgent.pieces'));
        }
    }


    public function render()
    {
        return view('livewire.agent.forms.add-piece')->layout('layouts.tailwind-agent');
    }
}
