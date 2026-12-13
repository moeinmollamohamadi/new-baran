<?php

namespace App\Http\Livewire\Admin\Forms;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;
use MatanYadaev\EloquentSpatial\Objects\Point;
use TypeError;

class EditHoleCoordinate extends Component
{
    use WithPagination;

    public $hole;

    public int $x = 401574;
    public int $y = 3363930;

    public float $lat = 0;
    public float $lon = 0;

    public int $zn = 40;
    public string $zl = 'R';

    protected $listeners = [
        'requestDraw',
        'setHoleUtm',
    ];

    public function mount(Hole $hole)
    {
        $this->hole = $hole;

        $this->x = $hole->GpsX;
        $this->y = $hole->GpsY;

        sscanf($hole->Zone, "%d%s", $this->zn, $this->zl);

        $this->lat = $hole->lat;
        $this->lon = $hole->lon;
    }

    public function getRules()
    {
        return [

            'x' => 'required|numeric',
            'y' => 'required|numeric',
            'zn' => 'required|numeric',
            'zl' => 'required|string',
        ];
    }

    public function setHoleUtm($x, $y, $zl, $zn)
    {
        $this->x = $x;
        $this->y = $y;
        $this->zl = $zl;
        $this->zn = $zn;

        $this->validate();
        $this->requestDraw();
    }

    public function requestDraw($sender = '')
    {
        try {

            $ll = UTMtoLLConverter::convert($this->x, $this->y, $this->zn, $this->zl);

            $this->lat = $ll->getLat();
            $this->lon = $ll->getLong();

            $this->emit('reDrawMap', [

                'lat' => $ll->getLat(),
                'lon' => $ll->getLong(),
            ]);
        } catch (TypeError $e) {
        }
    }

    public function updated()
    {
        $this->validate();
        $this->requestDraw();
    }

    public function store()
    {
        $this->validate();

        try {

            $ll = UTMtoLLConverter::convert($this->x, $this->y, $this->zn, $this->zl);

            $this->lat = $ll->getLat();
            $this->lon = $ll->getLong();

        } catch (TypeError $e) {
        }

        $this->hole->update([

            'GpsX' => $this->x,
            'GpsY' => $this->y,
            'Zone' => $this->zn . $this->zl,

            'lat' => $this->lat,
            'lon' => $this->lon,

            'location' => new Point($this->lat, $this->lon)
        ]);

        $this->emitSelf('saved');
    }
}
