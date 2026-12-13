<?php

namespace App\Http\Livewire\Admin\Forms;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\Piece;
use App\Models\Product;
use App\Models\SoilType;
use geoPHP;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use MatanYadaev\EloquentSpatial\Objects\LineString;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Objects\Polygon;
use PHPCoord\LatLng;
use PHPCoord\RefEll;

class EditPieceParams extends Component
{

    public $owner;
    public $piece;
    public $hole;

    public $polygon;
    public $area;
    public $tree_old;
    public $product_id;
    public $name;
    public $soil;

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

    public function mount(Piece $piece)
    {
        $this->owner = $piece->owner;
        $this->hole = $piece->owner->hole;

        $this->piece = $piece;

        $this->product_id = $piece->product_id;

        foreach ($piece->field->getGeometries()[0]->getGeometries() as $p) {

            $LatLng = new LatLng($p->latitude, $p->longitude, 0, RefEll::wgs84());
            $UTMRef = $LatLng->toUTMRef();

            $this->polygon[] = [

                'x' => $UTMRef->getX(),
                'y' => $UTMRef->getY(),
                'band' => $UTMRef->getLatZone(),
                'zone' => $UTMRef->getLngZone(),
                'southHemi' => $UTMRef->getH()
            ];
        }

        $this->area = $piece->area;
        $this->tree_old = $piece->tree_old;
        $this->name = $piece->Name;

        $this->soil = $piece->soil_type_id;
    }

    public function getProductTitleProperty()
    {
        return Product::query()->find($this->product_id)['full-name'] ?? '';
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

    public function productSelected($pro)
    {
        $this->product_id = $pro;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedPolygon($value)
    {
        $this->emit('polygonStored', $this->polygon);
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

        DB::beginTransaction();

        $soil = SoilType::query()->find($this->soil);

        $this->piece->update([

            'Name' => $this->name,
            'product_id' => $this->product_id,
            'tree_old' => $this->tree_old,

            'area' => $this->area,

            'soil_type_id' => $soil['id'],
            'soil_name' => $soil['name'],
            'factor' => $soil['factor'],
            'soil_heatstroke_effect' => $soil['soil_heatstroke_effect'],
        ]);

        if (count($this->polygon) >= 2) {

            foreach ($this->polygon as $p) {

                $point = UTMtoLLConverter::convert($p['x'], $p['y'], $p['zone'], $p['band']);
                $lineString[] = new Point($point->getLat(), $point->getLong());
            }

            $lineString[] = $lineString[0];

            $polygon = new Polygon([new LineString($lineString)]);

            $this->piece->field = $polygon;
            $this->piece->save();

            $polygon = geoPHP::load($polygon->toWkt(), 'wkt');
            $location = $polygon->centroid();

            $this->piece->location = new Point($location->getY(), $location->getX());
            $this->piece->save();
        }

        $this->piece->save();

        DB::commit();
        $this->redirect(route('nAdmin.pieces', ['oid'=>$this->owner->id,'hid'=>$this->owner->hid]));

//        $this->redirect(route('nAdmin.show-owner', $this->owner));
    }

    public function render()
    {
        return view('livewire.admin.forms.edit-piece-params');
    }
}
