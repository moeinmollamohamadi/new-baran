<?php

namespace App\Console\Commands;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\Hole;
use Illuminate\Console\Command;
use MatanYadaev\EloquentSpatial\Objects\Point;

class FillHoleLocations extends Command
{
    protected $signature = 'fill:hole_locations';
    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        foreach (Hole::query()->cursor() as $hole) {
            $llobj = UTMtoLLConverter::convert($hole->GpsX, $hole->GpsY, $hole->Zone);

            $hole->lat = $llobj->getLat();
            $hole->lon = $llobj->getLong();
            $hole->location = new Point($llobj->getLat(), $llobj->getLong());
            $hole->save();
        }

        $this->info('done.');

        return 0;
    }
}
